<?php

namespace App\Controllers;

use App\Models\SignupModel;
use App\Models\ChatModel;
use App\Models\CommentModel;
use Config\Services;

class GroupController extends BaseController
{
    protected $security;
    protected $ChatModel;
    protected $db;
    public function __construct()
    {
        $ChatModel = model(ChatModel::class);
        $this->session = \Config\Services::session();
        $session = $this->session->start();
        $db = db_connect();

    }

    public function friend_list()
    {
        $session = session();
        $SignupModel = model(SignupModel::class);
            $db = db_connect();
            $user_id = $this->session->id;
        $sql = "SELECT * FROM friend_request Where request_by='".$user_id."' OR request_to='".$user_id."'";
        $query = $db->query($sql);
        $result = $query->getResult();
        foreach($result as $val)
        {
            $request_status = $val->request_status;
            if($request_status == 1)
            {
                $frndlist = "SELECT * FROM users INNER JOIN friend_request ON users.user_id=friend_request.request_by OR users.user_id=friend_request.request_to Where friend_request.request_status='".$request_status."' AND users.account_status='1' AND users.user_id!='".$user_id."' AND (friend_request.request_to='".$user_id."' OR friend_request.request_by='".$user_id."') ORDER BY logout_time<last_logi DESC";
                $frndquery = $db->query($frndlist);
                $resultfrnd = $frndquery->getResult();
                if(!empty($resultfrnd))
                {
                    return $resultfrnd;
                }
            }
        }
    }
    public function group()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect('login');
        }

        $SignupModel = model(SignupModel::class);
        $db = db_connect();
        $user_id = (int) $this->session->id;

        $data['detail'] = $SignupModel->where('user_id', $user_id)->first();
        $data['read_msg'] = $db->table('notification')
            ->where(['user_id' => $user_id, 'read_msg' => 0])
            ->countAllResults() >= 1 ? 1 : 0;
        $data['friend_list'] = $this->friend_list();

        $requested = $db->query("SELECT group_id FROM group_members WHERE user_id='".$user_id."' AND status='2'")->getResult();
        $data['requested'] = $requested;
        $data['requested_ids'] = array_map(static function ($r) {
            return (int) $r->group_id;
        }, $requested ?: []);

        $mine = $this->itanohGroupsQuery($user_id, 'mine', 0, 11);
        $data['mygroups_more'] = count($mine) > 10 ? 1 : 0;
        if ($data['mygroups_more']) {
            array_pop($mine);
        }
        $data['mygroups'] = $mine;

        $joined = $this->itanohGroupsQuery($user_id, 'joined', 0, 11);
        $data['joined_more'] = count($joined) > 10 ? 1 : 0;
        if ($data['joined_more']) {
            array_pop($joined);
        }
        $data['joined'] = $joined;

        $suggest = $this->itanohGroupsQuery($user_id, 'suggest', 0, 11);
        $data['suggest_more'] = count($suggest) > 10 ? 1 : 0;
        if ($data['suggest_more']) {
            array_pop($suggest);
        }
        $data['group'] = $suggest;
        $data['page_url'] = 'group';

        return view('group', $data);
    }

    public function mygroup($user_id)
    {
        return $this->itanohGroupsQuery((int) $user_id, 'mine', 0, 500);
    }

    public function load_more_group()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return $this->response->setStatusCode(401)->setBody('');
        }
        $user_id = (int) $this->session->id;
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }

        $type = $this->request->getGet('type') ?: 'suggest';
        if (!in_array($type, ['suggest', 'mine', 'joined'], true)) {
            $type = 'suggest';
        }
        $page = max(0, (int) ($this->request->getGet('page') ?? 0));
        $limit = 10;
        $offset = $page * $limit;
        $rows = $this->itanohGroupsQuery($user_id, $type, $offset, $limit + 1);
        $more = count($rows) > $limit;
        if ($more) {
            array_pop($rows);
        }

        $requested = db_connect()->query("SELECT group_id FROM group_members WHERE user_id='".$user_id."' AND status='2'")->getResult();
        $requestedIds = array_map(static function ($r) {
            return (int) $r->group_id;
        }, $requested ?: []);

        return view('group_cards', [
            'rows' => $rows,
            'type' => $type,
            'more' => $more ? 1 : 0,
            'next' => $page + 1,
            'ajax' => 1,
            'requestedIds' => $requestedIds,
        ]);
    }

    private function itanohGroupsQuery(int $user_id, string $type, int $offset, int $limit): array
    {
        $db = db_connect();
        $limit = max(1, (int) $limit);
        $offset = max(0, (int) $offset);

        if ($type === 'mine') {
            $rows = $db->table('groups')
                ->where('group_admin', $user_id)
                ->orderBy('group_id', 'DESC')
                ->limit($limit, $offset)
                ->get()
                ->getResultArray();
            foreach ($rows as &$val) {
                $val['members_count'] = $this->itanohGroupMembersCount((int) $val['group_id']);
            }
            unset($val);
            return $rows;
        }

        if ($type === 'joined') {
            $sql = "SELECT g.*, gm.group_id AS member_group_id
                FROM group_members gm
                INNER JOIN `groups` g ON g.group_id = gm.group_id
                WHERE gm.user_id = ".$user_id."
                AND gm.status = '1'
                AND g.group_admin != ".$user_id."
                ORDER BY gm.member_id DESC
                LIMIT ".$limit." OFFSET ".$offset;
            $rows = $db->query($sql)->getResult();
            $out = [];
            foreach ($rows as $row) {
                $row->group = $row;
                $row->members_count = $this->itanohGroupMembersCount((int) $row->group_id);
                $out[] = $row;
            }
            return $out;
        }

        // suggest
        $sql = "SELECT g.*
            FROM `groups` g
            WHERE g.group_admin != ".$user_id."
            AND g.group_id NOT IN (
                SELECT gm.group_id FROM group_members gm
                WHERE gm.user_id = ".$user_id." AND gm.status IN ('1','2')
            )
            ORDER BY g.group_id DESC
            LIMIT ".$limit." OFFSET ".$offset;
        $rows = $db->query($sql)->getResultArray();
        foreach ($rows as &$val) {
            $val['members_count'] = $this->itanohGroupMembersCount((int) $val['group_id']);
        }
        unset($val);
        return $rows;
    }

    private function itanohGroupMembersCount(int $groupId): int
    {
        $db = db_connect();
        $count = $db->table('group_members')
            ->where(['group_id' => $groupId, 'status' => '1'])
            ->countAllResults();
        return $count + 1;
    }

    function fetchData($limit, $offset = '')
    {
        $user_id = (int) $this->session->id;
        return $this->itanohGroupsQuery($user_id, 'suggest', (int) $offset, (int) $limit);
    }

    public function load_more_group_post()
    {
        $limit = 2; 
        $session = session();
        $user_id = $this->session->id;
        
        $db = db_connect();
        $sqluser = "SELECT * FROM users Where user_id='".$user_id."'";
        $queryuser = $db->query($sqluser);
        $data['user_detail'] = $queryuser->getRow();
        $data['user_id'] = $user_id;
        
        extract($_GET);
        $page = $limit * $this->request->getVar('page');
        $data['post'] = $this->fetchpostData($limit,$page,$group_id);
        foreach($data['post'] as $post)
        {
            $post_id = $post->post_id;
            $group_id = $post->group_id;
            $event_id = $post->event_id;
            $video_id = $post->video_id;
            $u_id = $post->user_id;
            $db = db_connect();
            date_default_timezone_set('Canada/Central');
            if(isset($post->event_id) && $post->event_id!="")
            {
                $sq = "SELECT * FROM events WHERE id ='".$event_id."'";
                $que = $db->query($sq);
                $res = $que->getRow();
                if(!empty($res))
                {
                    $post->event = $res;
                }
            }

            if(isset($post->video_id) && $post->video_id!="")
            {
                $sq = "SELECT * FROM video WHERE id ='".$video_id."'";
                $que = $db->query($sq);
                $res = $que->getRow();
                if(!empty($res))
                {
                    $post->video = $res;
                }
            }
            
            
            $post_id = $post->post_id;
            $db = db_connect();
            date_default_timezone_set('Canada/Central');
            $sql = "SELECT * FROM post_comment INNER JOIN users ON post_comment.user_id=users.user_id Where post_id='".$post_id."' ORDER BY post_comment.id DESC";
            $query = $db->query($sql);
            $result = $query->getResult();
            $count = count($result);
            $post->comment_count = $count;
            $post->comments = $result;

            $sql1 = "SELECT * FROM post_like WHERE post_id='".$post_id."' AND val='1'";
            $query1 = $db->query($sql1);
            $result1 = $query1->getResult();
            $likecount = count($result1);
            $post->like_count = $likecount;

            $sql2 = "SELECT * FROM post_like WHERE post_id='".$post_id."' AND user_id='".$user_id."'";
            $query2 = $db->query($sql2);
            $result2 = $query2->getRow();
            if(!empty($result2))
            {
                $post->liked = 'yes';
            }
            else{
                $post->liked = 'no';  
            }

            $post->editor = 'no';
            $post->admin = 'no';

            $sql3 = "SELECT * FROM `groups` WHERE `group_id`='".$group_id."'";
            $query3 = $db->query($sql3);
            $row3 = $query3->getRow();
            $group_admin = $row3->group_admin;
            if($group_admin==$user_id)
            {
                $post->admin="yes";
            }

            $sql4 = "SELECT * FROM `group_members` WHERE group_id='".$group_id."' AND user_id='".$user_id."'";
            $query4 = $db->query($sql4);
            $row4 = $query4->getRow();
            if(!empty($row4))
            {
                $post->editor="yes";
            }
        }
        return view('load_more_post', $data);
    }

    public function get_group_post_detail()
    {
        $session = session();
        $user_id = $this->session->id;
        $db = db_connect();
        extract($_POST);
        if(isset($group_id) && $group_id != "")
        {
            $post = "SELECT posts.post_id as p_id ,users.user_id as u_id ,posts.post_content as p_content ,posts.post_added as p_added,users.name as u_name,users.username as u_username,users.profile_pic u_profile,post_like.val as l_val,posts.post_img as p_img,post_like.user_id as like_user_id,post_like.post_id as like_post_id,posts.user_id as p_u_id,SUM(post_like.val) as count_l_id FROM posts INNER JOIN users ON posts.user_id=users.user_id LEFT JOIN post_like ON posts.post_id=post_like.post_id WHERE posts.post_id = '".$group_id."' GROUP BY posts.post_id ORDER BY posts.post_id DESC";

            $frndquery1 = $db->query($post);
            $data['postV'] = $frndquery1->getRow();
            return view('edit-post-modal',$data);
        }
    }

    function fetchpostData($limit, $offset = '',$group_id=''){
        $session = session();
        $user_id = $this->session->id;
        $db = db_connect();
        if($group_id != "")
        {
            $sql = "SELECT * FROM posts INNER JOIN users ON posts.user_id =users.user_id WHERE posts.group_id='".$group_id."' ORDER BY posts.post_id DESC LIMIT ".$limit." OFFSET ".$offset;
            $query = $db->query($sql);
        }
        else
        {
            $sql = "SELECT * FROM posts JOIN users ON posts.user_id =users.user_id WHERE posts.user_id='".$user_id."' ORDER BY posts.post_id DESC LIMIT ".$limit." OFFSET ".$offset; 
            $query = $db->query($sql);
        }
        return $query->getResult();
    }


    public function group_media($group_id)
    {

        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return redirect('login');
        }
        if(!isset($group_id) || $group_id=='')
        {
            return redirect('groups'); 
        }
        $db = db_connect();
        $user_id = $this->session->id;
        $data['friend_list'] = $this->friend_list();
        $sql1 = "SELECT * FROM `groups` WHERE `group_id`='".$group_id."'";
        $query1 = $db->query($sql1);
        $data['group'] = $query1->getRow();

        $sql = "SELECT * FROM posts WHERE group_id='".$group_id."' AND post_img!='' limit 6";
        $query = $db->query($sql);
        $data['posts'] = $query->getResult();

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
        return view('group-media',$data);
    }

    public function create_group()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return redirect('login');
        }
        else
        {
            $SignupModel = model(SignupModel::class);
            $db = db_connect();
            $user_id = $this->session->id;

            $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
            $post = "SELECT * FROM `notification` WHERE user_id='".$user_id."' AND read_msg=0";
            $querypost = $db->query($post);
            $count = $querypost->getNumRows();
            if($count >= 1)
            {
                $data['read_msg'] = 1; //not read all
            }
            else
            {
                $data['read_msg'] = 0; //read all
            }
            /*notification*/
            /*friend list*/
            $sql = "SELECT * FROM `friend_request` Where `request_by`='".$user_id."' OR `request_to`='".$user_id."'";
            $query = $db->query($sql);
            $result = $query->getResult();
            foreach($result as $val)
            {
                $request_status = $val->request_status;
                if($request_status == 1)
                {
                    $frndlist = "SELECT * FROM users INNER JOIN friend_request ON users.user_id=friend_request.request_by OR users.user_id=friend_request.request_to Where friend_request.request_status='".$request_status."' AND users.user_id!='".$user_id."' AND (friend_request.request_to='".$user_id."' OR friend_request.request_by='".$user_id."') ORDER BY logout_time<last_logi DESC";
                    $frndquery = $db->query($frndlist);
                    $resultfrnd = $frndquery->getResult();
                    if(!empty($resultfrnd))
                    {
                        $data['friend_list'] = $resultfrnd;
                    }
                    foreach($resultfrnd as $val)
                    {
                        $sql = "SELECT * FROM `chats` INNER JOIN messge ON chats.id=messge.chat_id INNER JOIN users ON chats.sender_id=users.user_id WHERE chats.sender_id='".$val->user_id."' GROUP BY messge.id ORDER BY messge.id DESC LIMIT 1";
                        $query = $db->query($sql);
                        if(!empty($query))
                        {
                            $result = $query->getResult();
                            $data['chat_data'] = $result;
                        }
                    }
                }
            }
            /*friend list*/
            /*post content list home page*/
            $frd_list = "SELECT * FROM users INNER JOIN friend_request ON users.user_id=friend_request.request_by OR users.user_id=friend_request.request_to Where friend_request.request_status='1' AND (friend_request.request_to='".$user_id."' OR friend_request.request_by='".$user_id."') GROUP BY user_id";
            $frndquery = $db->query($frd_list);
            if(!empty($frndquery))
            {
                $resultfrnd = $frndquery->getResult();
                $ids = array();
                $idsImplode = '';
                $commquery = array();
                foreach($resultfrnd as $post_list)
                {
                    $ids[] = $post_list->user_id;
                    $comm = "SELECT * FROM post_comment INNER JOIN users ON post_comment.user_id=users.user_id WHERE post_comment.user_id='".$post_list->user_id."'";
                    $commquery1 = $db->query($comm);
                    $commquery[] = $commquery1->getResult();
                }
                if($ids == null)
                {}
                else
                {
                    $idsImplode = implode(',',$ids);
                    $post = "SELECT posts.post_id as p_id ,users.user_id as u_id ,posts.post_content as p_content ,posts.post_added as p_added,users.name as u_name,users.username as u_username,users.profile_pic u_profile,post_like.val as l_val,posts.post_img as p_img,post_like.user_id as like_user_id,post_like.post_id as like_post_id,posts.user_id as p_u_id,SUM(post_like.val) as count_l_id FROM posts INNER JOIN users ON posts.user_id=users.user_id LEFT JOIN post_like ON posts.post_id=post_like.post_id WHERE posts.user_id IN ({$idsImplode}) GROUP BY posts.post_id ORDER BY posts.post_id DESC";
                    $frndquery1 = $db->query($post);
                    $resultfrnd1[] = $frndquery1->getResult();
                    $post_like = "SELECT * FROM post_like WHERE user_id='".$user_id."' AND val='1'";
                    $sql_like = $db->query($post_like);
                    $result_like = $sql_like->getResult();
                    $data['post_likes'] = $result_like;
                    $data['post_contnt'] = $resultfrnd1;
                    $data['comm_content'] = $commquery;
                }
                $sql_count = "SELECT count(id) as comm_count_id,id,post_id FROM post_comment";
                $query_count = $db->query($sql_count);
                $result_count[] = $query_count->getResult();
                $data['comm_count'] = $result_count;
            }
            else
            {
                $data['post_contnt'] = 'No posts found!';
            }
            return view('new-group',$data);
        }
    }

    public function add_group()
    {
        $db = db_connect();
        $session = session();
        $user_id = $this->session->id;
        extract($_POST);
        $created_at = date('y-m-d H:i:s');
        $description = addslashes($description);
        $sql = "INSERT INTO `groups`(`group_admin`, `group_name`, `group_description`, `created_at`,`group_type`,`can_post`) VALUES ('".$user_id."','".$group_name."','".$description."','".$created_at."','".$group_type."','".$post."')";
        $query = $db->query($sql);
        $last_chat_id = $db->insertID();

        //cover image
        $folder_name1 = 'group'.$last_chat_id;
        $folder_name =  'imgs/'.$folder_name1;
        $file = $this->request->getFile('cover');
        if($file->isValid() && ! $file->hasMoved())
        {
            $imageName = $file->getRandomName();
            $path = $file->move($folder_name,$imageName);
            $filePath =  $folder_name . '/' . $imageName;
            $update = "UPDATE `groups` SET group_cover='".$filePath."' WHERE group_id='".$last_chat_id."'";
            $query1 = $db->query($update);
        }

        //group member
        if(isset($invite) && !empty($invite))
        {
            $invite_count = count($invite);
            if($invite_count>0)
            {
                for($i=0; $i < $invite_count; $i++) 
                { 
                    $user = $invite[$i];
                    $sql1 = "INSERT INTO `group_members`(`user_id`, `group_id`, `join_date`) VALUES ('".$user."','".$last_chat_id."','".$created_at."')";
                    $query1 = $db->query($sql1);

                    /*----invite notification----*/
                    $sql2 = "INSERT INTO `notification`(`sender_id`,`user_id`,`type_of_notification`,`group_id`) VALUES ('".$user_id."','".$user."','Invite','".$last_chat_id."')";
                    $queryPost = $db->query($sql2);
                } 
            }
        }

        /*---new group notification-----*/
        $sql3 = "SELECT * FROM `friend_request` Where request_by='".$user_id."' OR request_to='".$user_id."'";
        $query3 = $db->query($sql3);
        $result3 = $query3->getResult();
        $frndsarray = [];
        foreach($result3 as $val)
        {
            $request_status = $val->request_status;
            if($request_status == 1)
            {
                if($val->request_by == $user_id)
                {
                    $fid = $val->request_to;
                }
                else
                {
                    $fid = $val->request_by;
                }
                array_push($frndsarray,$fid);
            }
        }
        if(count($frndsarray)>0)
        {
            for($j=0;$j<count($frndsarray);$j++)
            {
                $frnd_id = $frndsarray[$j];
                if(isset($invite) && in_array($frnd_id, $invite))
                {
                }
                else
                {
                    $sql_not = "INSERT INTO `notification`(`sender_id`,`user_id`,`type_of_notification`,`group_id`) VALUES ('".$user_id."','".$frnd_id."','New Group','".$last_chat_id."')";
                    $query_not = $db->query($sql_not);
                }
            }
        }
        return redirect()->to(base_url().'/group-info/'.$last_chat_id);
    }

    public function group_detail($id=null)
    {
        $db = db_connect();
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return redirect('login');
        }
        else
        {
            if($id=="")
            {
                return redirect()->to(base_url().'/group');
            }
            $user_id = $this->session->id;
            
            $group_sql = "SELECT * FROM `groups` INNER JOIN users ON `groups`.group_admin=users.user_id WHERE group_id ='".$id."'";
            $group_query = $db->query($group_sql);
            $data['group'] = $group_query->getRow();
            if(empty($data['group']))
            {
                return redirect('home');
            }
            $invited = $this->invited($id);
            if($invited=="invited")
            {
                $data['invited'] = 'yes';
            }
            elseif($invited=="joined")
            {
                $data['invited'] = $invited;
            }
            elseif($invited=="requested")
            {
                $data['invited'] = $invited;
            }
            else
            {
                $data['invited'] = 'Join';
            }
            
            $group_member = "SELECT * FROM `group_members` WHERE group_members.group_id ='".$id."' AND group_members.status ='1'";
            $group_member_query_count = $db->query($group_member);
            $group_member_query_count_result = $group_member_query_count->getResult();
            $data['member_count'] =count($group_member_query_count_result);
            
            $group_member_sql = "SELECT * FROM `group_members` INNER JOIN users ON group_members.user_id=users.user_id WHERE group_members.group_id ='".$id."' AND group_members.status ='1'";
            $group_member_query = $db->query($group_member_sql);
            $data['group_members'] = $group_member_query->getResult();
            $SignupModel = model(SignupModel::class);
            $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
            $sql = "SELECT * FROM friend_request Where request_by='".$user_id."' OR request_to='".$user_id."'";
            $query = $db->query($sql);
            $result = $query->getResult();
            if(!empty($result))
            {
                foreach($result as $val)
                {
                    $request_status = $val->request_status;
                    if($request_status == 1)
                    {
                        $frndlist = "SELECT * FROM users INNER JOIN friend_request ON users.user_id=friend_request.request_by OR users.user_id=friend_request.request_to Where friend_request.request_status='".$request_status."' AND users.user_id!='".$user_id."' AND (friend_request.request_to='".$user_id."' OR friend_request.request_by='".$user_id."') ORDER BY logout_time<last_logi DESC";
                        $frndquery = $db->query($frndlist);
                        $resultfrnd = $frndquery->getResult();
                        if(!empty($resultfrnd))
                        {
                            $data['friend_list'] = $resultfrnd;
                        }
                    }
                }
            }
            
            $group_sql3 = "SELECT * FROM `groups` WHERE `group_id` !='".$id."'";
            $group_query3 = $db->query($group_sql3);
            $groups_count = count($group_query3->getResult());

            $q = "SELECT * FROM `group_members` Where user_id='".$user_id."'";

            $querycheck = $db->query($q);

            $queryresult = $querycheck->getResult();

            $arr = array();
            foreach($queryresult as $val)
            {
                array_push($arr,"'".$val->group_id."'");                
            }
             $imp = implode(',',$arr);
            if($imp !="")
            {
                $group_sql2 = "SELECT * FROM `groups` WHERE `group_id` NOT IN (".$imp.") ORDER BY '".rand(1,$groups_count)."' limit 2";
            }
            else
            {
                $group_sql2 = "SELECT * FROM `groups` WHERE `group_id` NOT IN (".$id.") limit 2";
            }
            
            $group_query2 = $db->query($group_sql2);
            $data['suggestions'] = $group_query2->getResult();

            $group_member_sql2 = "SELECT * FROM `group_members` WHERE group_members.group_id ='".$id."' AND group_members.status ='1'";
            $group_member_query2 = $db->query($group_member_sql2);
            $suggestion_group_members = $group_member_query2->getResult();

            $sql = "SELECT * FROM `posts` WHERE group_id='".$id."' AND post_img!='' limit 10";
            $query = $db->query($sql);
            $data['posts'] = $query->getResult();
            
            $sql_media = "SELECT * FROM `posts` WHERE group_id='".$id."' AND post_img!=''";
            $query_media = $db->query($sql_media);
            $data['media_count'] = count($query_media->getResult());
            
            $sql_post = "SELECT * FROM `posts` WHERE group_id='".$id."'";
            $query_post = $db->query($sql_post);
            $data['post_count'] = count($query_post->getResult());
            
            $event_sql = "SELECT * FROM `events` order by RAND() limit 2";
            $event_query = $db->query($event_sql);
            $data['event'] = $event_query->getResult();
            
            $sql8 = "SELECT * FROM `posts` WHERE group_id='".$id."'";
            $query8 = $db->query($sql8);
            $data['group_post_count'] = count($query8->getResult());

            $data['suggestion_group_members'] = count($suggestion_group_members);
            return view('group-detail',$data);
        }
    }

    public function update_group_setting()
    {
        extract($_POST);
        $db = db_connect();
        $session = session();
        $user_id = $this->session->id;
        // $group_id = $_GET['group_id'];
        $sql1 = "UPDATE `groups` SET group_type='".$group_type."',can_post='".$can_post."' Where group_id='".$group_id."'";
        $query1 = $db->query($sql1);
        return true;
    }

    public function join_group()
    {
        $db = db_connect();
        $session = session();
        $user_id = $this->session->id;
        $group_id = $_GET['group_id'];

        $q = "SELECT * FROM `groups` WHERE `group_id`='".$group_id."'";
        $query2 = $db->query($q);
        $que = $query2->getRow();

        if($que->group_admin!=$user_id)
        {
            $sql1 = "SELECT * FROM `group_members` Where group_id='".$group_id."' AND user_id='".$user_id."'";
            $query1 = $db->query($sql1);
            $group_member = $query1->getRow();
            if(!empty($group_member))
            {
                echo '0';
            }
            else
            {
                $sql = "INSERT INTO `group_members`(`group_id`, `user_id`, `status`) VALUES ('".$group_id."','".$user_id."','2')";

                $query = $db->query($sql);
    
                if(!empty($query))
                {
                    echo "1";
                }
                else
                {
                    echo "0";
                }   
            }
            
        }
        //return true;
    }

    public function reject_invitation()
    {
        $db = db_connect();
        $session = session();
        $user_id = $this->session->id;
        $group_id = $_GET['group_id'];
        $sql1 = "DELETE FROM group_members Where group_id='".$group_id."' AND user_id='".$user_id."'";
        $query1 = $db->query($sql1);
        return true;
    }

    public function accept_invitation()
    {
        $db = db_connect();
        $session = session();
        $user_id = $this->session->id;
        $group_id = $_GET['group_id'];
        $date = date('Y-m-d H:i:s');
        $sql1 = "UPDATE group_members SET status='1',join_date='".$date."' Where group_id='".$group_id."' AND user_id='".$user_id."'";
        $query1 = $db->query($sql1);
        return true;
    }

    public function accept_group_request()
    {
        $db = db_connect();
        
        $group_id = $_GET['group_id'];
        $user_id = $_GET['user_id'];
        $date = date('Y-m-d H:i:s');
        $sql1 = "UPDATE group_members SET status='1',join_date='".$date."' Where group_id='".$group_id."' AND user_id='".$user_id."'";
        $query1 = $db->query($sql1);
        return true;
    }

    public function reject_group_request()
    {
        $db = db_connect();
        $group_id = $_GET['group_id'];
        $user_id = $_GET['user_id'];
        $sql1 = "DELETE FROM group_members Where group_id='".$group_id."' AND user_id='".$user_id."'";
        $query1 = $db->query($sql1);
        return true;
    }

    public function invited($group_id)
    {
        $db = db_connect();
        $session = session();
        $user_id = $this->session->id;
        $group_member_sql = "SELECT * FROM group_members WHERE group_id='".$group_id."' AND user_id='".$user_id."'";
        $group_member_query = $db->query($group_member_sql);
        $group_members = $group_member_query->getRow();
        if($group_members)
        {
            $status = $group_members->status;
            if($status == 0)
            {
                return 'invited';
            }
            if($status == 1)
            {
                return 'joined';
            }
            if($status == 2)
            {
                return 'requested';
            }
        }
        else
        {
            return false;
        }
    }

    public function creategroup()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        else
        {
            $SignupModel = model(SignupModel::class);
            $db = db_connect();
            $user_id = $this->session->id;

            $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
            $post = "SELECT * FROM notification WHERE user_id='".$user_id."' AND read_msg=0";
            $querypost = $db->query($post);
            $count = $querypost->getNumRows();
            if($count >= 1)
            {
                $data['read_msg'] = 1; //not read all
            }
            else
            {
                $data['read_msg'] = 0; //read all
            }
            /*notification*/
            /*friend list*/
            $sql = "SELECT * FROM friend_request Where request_by='".$user_id."' OR request_to='".$user_id."'";
            $query = $db->query($sql);
            $result = $query->getResult();
            foreach($result as $val)
            {
                $request_status = $val->request_status;
                if($request_status == 1)
                {
                    /*$frndlist = "SELECT * FROM users INNER JOIN friend_request ON users.user_id=friend_request.request_by OR users.user_id=friend_request.request_to Where friend_request.request_status='".$request_status."' AND users.user_id!='".$user_id."' AND (friend_request.request_to='".$user_id."' OR friend_request.request_by='".$user_id."') ORDER BY logout_time<last_logi DESC";
                    $frndquery = $db->query($frndlist);
                    $resultfrnd = $frndquery->getResult();
                    if(!empty($resultfrnd))
                    {
                        $data['friend_list'] = $resultfrnd;
                    }*/
                    $data['friend_list'] = $this->friend_list();
                    foreach($data['friend_list'] as $val)
                    {
                        $sql = "SELECT * FROM `chats` INNER JOIN messge ON chats.id=messge.chat_id INNER JOIN users ON chats.sender_id=users.user_id WHERE chats.sender_id='".$val->user_id."' GROUP BY messge.id ORDER BY messge.id DESC LIMIT 1";
                        $query = $db->query($sql);
                        if(!empty($query))
                        {
                            $result = $query->getResult();
                            $data['chat_data'] = $result;
                        }
                    }
                }
            }
            /*friend list*/
            /*post content list home page*/
            $frd_list = "SELECT * FROM users INNER JOIN friend_request ON users.user_id=friend_request.request_by OR users.user_id=friend_request.request_to Where friend_request.request_status='1' AND users.account_status='1' AND (friend_request.request_to='".$user_id."' OR friend_request.request_by='".$user_id."') GROUP BY user_id";
            $frndquery = $db->query($frd_list);
            if(!empty($frndquery))
            {
                $resultfrnd = $frndquery->getResult();
                $ids = array();
                $idsImplode = '';
                $commquery = array();
                foreach($resultfrnd as $post_list)
                {
                    $ids[] = $post_list->user_id;
                    $comm = "SELECT * FROM post_comment INNER JOIN users ON post_comment.user_id=users.user_id WHERE post_comment.user_id='".$post_list->user_id."'";
                    $commquery1 = $db->query($comm);
                    $commquery[] = $commquery1->getResult();
                }
                if($ids == null)
                {}
                else
                {
                    $idsImplode = implode(',',$ids);
                    $post = "SELECT posts.post_id as p_id ,users.user_id as u_id ,posts.post_content as p_content ,posts.post_added as p_added,users.name as u_name,users.username as u_username,users.profile_pic u_profile,post_like.val as l_val,posts.post_img as p_img,post_like.user_id as like_user_id,post_like.post_id as like_post_id,posts.user_id as p_u_id,SUM(post_like.val) as count_l_id FROM posts INNER JOIN users ON posts.user_id=users.user_id LEFT JOIN post_like ON posts.post_id=post_like.post_id WHERE posts.user_id IN ({$idsImplode}) GROUP BY posts.post_id ORDER BY posts.post_id DESC";
                    $frndquery1 = $db->query($post);
                    $resultfrnd1[] = $frndquery1->getResult();
                    $post_like = "SELECT * FROM post_like WHERE user_id='".$user_id."' AND val='1'";
                    $sql_like = $db->query($post_like);
                    $result_like = $sql_like->getResult();
                    $data['post_likes'] = $result_like;
                    $data['post_contnt'] = $resultfrnd1;
                    $data['comm_content'] = $commquery;
                }
                $sql_count = "SELECT count(id) as comm_count_id,id,post_id FROM post_comment";
                $query_count = $db->query($sql_count);
                $result_count[] = $query_count->getResult();
                $data['comm_count'] = $result_count;
            }
            else
            {
                $data['post_contnt'] = 'No posts found!';
            }
            return view('creategroup',$data);
        }
    }

    public function update_group_cover()
    {
        $user_id = $this->session->id;
        $db = db_connect();
        extract($_POST);
        $sqluser = "SELECT * FROM `groups` Where `group_id`='".$group_id."'";
        $queryuser = $db->query($sqluser);
        $result = $queryuser->getRow();

        $folder_name =  'imgs/group'.$group_id;


        $file = $this->request->getFile('file');

        if($file->isValid() && ! $file->hasMoved())

        {

            $imageName = $file->getRandomName();

            $path = $file->move($folder_name,$imageName);
            $filePath =  $folder_name . '/' . $imageName;

            $sqlupdate = "UPDATE `groups` SET `cover`='".$filePath."' WHERE `group_id`='".$group_id."'";

            $query = $db->query($sqlupdate);

            echo base_url() . '/' . $filePath;

        }
    }

    public function get_group_detail()
    {
        $session = session();
        $user_id = $this->session->id;
        $db = db_connect();
        extract($_POST);
        $sqluser = "SELECT * FROM `groups` Where `group_id`='".$group_id."'";
        $queryuser = $db->query($sqluser);
        $row = $queryuser->getRow();

        $array['description'] = $row->group_description;
        if($row->group_cover!="")
        {
            $array['logo'] = base_url().'/'.$row->group_cover;
        }
        else
        {
             $array['logo']="";
        }
    
        echo json_encode($array);
    }

    public function update_group_detail()
    {
        $session = session();
        $user_id = $this->session->id;
        $db = db_connect();
        extract($_POST);
       /* echo json_encode($_POST);
        die();*/
        $folder_name =  'imgs/group'.$group_id;
        if(isset($_FILES['file']))
        {
            $file = $this->request->getFile('file');
            if($file->isValid() && ! $file->hasMoved())
            {
                $imageName = $file->getRandomName();
                $path = $file->move($folder_name,$imageName);
                $filePath =  $folder_name . '/' . $imageName;
                $sqlupdate = "UPDATE `groups` SET `group_cover`='".$filePath."' WHERE group_id='".$group_id."'";
                $query = $db->query($sqlupdate);
                $arr['logo'] = base_url() . '/' . $filePath;
            }
        }
        else
        {
            $arr['logo'] = '';
        }
        $description1 = addslashes($description);
        $sqlupdate1 = "UPDATE `groups` SET group_description='".$description1."' WHERE group_id='".$group_id."'";
        $query1 = $db->query($sqlupdate1);
        $arr['description'] = $description;

        echo json_encode($arr);
    }

    public function get_members_list()
    {
        extract($_GET);
        $db = db_connect();
        $sql = "SELECT * FROM `groups` INNER JOIN users ON users.user_id=`groups`.group_admin Where `groups`.group_id='".$group_id."'";
        $query = $db->query($sql);
        $data['row'] = $query->getRow();

        $sql1 = "SELECT * FROM `group_members` INNER JOIN users ON users.user_id=group_members.user_id Where group_members.group_id='".$group_id."' AND group_members.status='1'";
        $query1 = $db->query($sql1);
        $data['result'] = $query1->getResult();

        $group_memberrequest_sql2 = "SELECT * FROM `group_members` INNER JOIN users ON users.user_id=group_members.user_id WHERE group_members.group_id ='".$group_id."' AND group_members.status ='2'";
        $group_member_request_query2 = $db->query($group_memberrequest_sql2);
        $data['request'] = $group_member_request_query2->getResult();
        return view('member-list',$data);
    }

/*===========================================================================================*/
/*===========================================================================================*/
/*===========================================================================================*/
/*===========================================================================================*/
/*===========================================================================================*/
/*===========================================================================================*/
/*===========================================================================================*/
    public function chat_message()
    {
        //echo "sds"; die;
        $session = session();
        //print_r($session); die;
        //echo $session->get('isLoggedIn'); die;
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $PostModel = model(PostModel::class);

        $db = db_connect();
        $user_id = $this->session->id;

        extract($_POST);
        //print_r($_GET); die;
        $sql = "SELECT * FROM users WHERE user_id='".$id."'";
        $query = $db->query($sql);
        
        if(!empty($query))
        {
            $html_to_append = '';
            $sql1 = "SELECT name,user_id,profile_pic,username,msg, chats.sender_id as sendMsg,img, chats.receiver_id as receMsg FROM `chats` INNER JOIN messge ON chats.id=messge.chat_id INNER JOIN users ON chats.sender_id=users.user_id  WHERE (chats.sender_id='".$id."' AND chats.receiver_id='".$user_id."') OR (chats.sender_id='".$user_id."' AND chats.receiver_id='".$id."') GROUP BY messge.id";

            $query1 = $db->query($sql1);
            $count = $query1->getNumRows();
            $img = '';
            $tag_txt = '';
            $txt = '';
            if($count != 0)
            {
                $result1 = $query1->getResult();
                $result = $query->getRow();
                foreach($result1 as $val)
                {
                    if($result->profile_pic == null)
                    {
                        $img = base_url() . '/assets/images/user.jpg';
                    }
                    else
                    {
                        $img = $result->profile_pic;
                    }
                    if($val->sendMsg == $user_id)
                    {
                        $tag_txt = '<p class="sendMsg">';
                    }
                    elseif($val->receMsg == $user_id)
                    {
                        $tag_txt = '<p class="receMsg">';
                    }

                    if($val->img == null)
                    {
                        if($val->msg == null)
                        {}
                        else{
                            $txt .= $tag_txt.$val->msg.'</p>';
                        }
                    }
                    else
                    {
                        $txt .= $tag_txt.'<img src="'.$val->img.'" class="img-fluid">';
                    }

                    $html_to_append = '<div class="wrapper '.$result->user_id.'" id="remove_div'.$result->user_id.'">
                        <div class="chat-box" id="live_chat'.$result->user_id.'">
                            <div class="chat-head align-items-center d-flex">
                                <div class="align-items-center d-flex profile w-100">
                                    <div class="me-2">
                                        <div class="img1">
                                            <img src="'.$img.'" title="Expand Arrow" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="w-100">
                                        <h5 class="fs-6 fw-500 mb-0">'.$result->name.'</h5>
                                    </div>
                                </div>
                                <div class="ms-2 d-flex">
                                    <a href="javascript:void(0);" onclick="close_dash('.$result->user_id.');" class="right-icons link"><i class="fa-solid fa-minus"></i></a>
                                    <a href="javascript:void(0);" onclick="close_div('.$result->user_id.');" class="right-icons link ms-3"><i class="fa-solid fa-times"></i></a>
                                </div>
                                
                            </div>

                            <div class="chat-body scrollbar" id="chat_body'.$result->user_id.'">
                                <div class="msg-insert">
                                <div class="add_chat">
                                    '.$txt.'
                                    </div>
                                    <div class="new_chat" id="new_chat'.$result->user_id.'"></div>
                                    <button type="hidden" class="new_chat_id" id="new_chat_ids'.$result->user_id.'" value="'.$result->user_id.'"></button>
                                </div>
                            </div>
                                
                            <div class="chat-text">
                                <textarea class="'.$result->user_id.'" onkeydown="submit_text(this)" placeholder="Send"></textarea>
                            </div>
                        </div>
                    </div>';
                }
                echo $html_to_append;
            }
            elseif($count == 0)
            {
                $result = $query->getRow();

                $html_to_append = '';
                $msgg = '';
                
                if($result->profile_pic == null)
                {
                    $img = base_url() . '/assets/images/user.jpg';
                }
                else
                {
                    $img = $result->profile_pic;
                }
                if(isset($result->msg) && $result->msg != '' && $result->msg != null)
                {
                    $msgg = $result->msg;
                }
                else
                {
                    $msgg = '';
                }
                $html_to_append = '<div class="wrapper" id="live_chat'.$result->user_id.'">
                    <div class="chat-box">
                        <div class="chat-head align-items-center d-flex">
                            <div class="align-items-center d-flex profile w-100">
                                <div class="me-2">
                                    <div class="img1">
                                        <img src="'.$img.'" title="Expand Arrow" class="img-fluid">
                                    </div>
                                </div>
                                <div class="w-100">
                                    <h5 class="fs-6 fw-500 mb-0">'.$result->name.'</h5>
                                </div>
                            </div>
                            <div class="ms-2 d-flex">
                                <a href="javascript:void(0);" onclick="close_dash('.$result->user_id.');" class="right-icons link"><i class="fa-solid fa-minus"></i></a>
                                <a href="javascript:void(0);" onclick="close_div('.$result->user_id.');" class="right-icons link ms-3"><i class="fa-solid fa-times"></i></a>
                            </div>
                            
                        </div>

                        <div class="chat-body scrollbar" id="chat_body'.$result->user_id.'">
                            <div class="msg-insert">
                                <p class="text-muted">'.$msgg .'</p>
                                <div id="new_chat"></div>
                            </div>
                        </div>

                        <div class="chat-text">
                            <textarea class="'.$result->user_id.'" onkeydown="submit_text(this)" placeholder="Send"></textarea>
                        </div>
                    </div>
                </div>';
                echo $html_to_append;
            }
               
            //}
        }
        else
        {
            echo "0"; die;
        }
    }
    public function show_chat()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $PostModel = model(PostModel::class);

        $db = db_connect();
        $user_id = $this->session->id;

        extract($_POST);
       
        if(isset($id) && $id != '')
        {
        /*$sql = "SELECT name,user_id,profile_pic,username,msg, chats.sender_id as sendMsg, chats.receiver_id as receMsg,img FROM `chats` INNER JOIN messge ON chats.id=messge.chat_id INNER JOIN users ON chats.sender_id=users.user_id WHERE (chats.sender_id='".$id."' AND chats.receiver_id='".$user_id."') OR (chats.sender_id='".$user_id."' AND chats.receiver_id='".$id."') AND submit_date >= timestamp(CURRENT_DATE()) AND submit_date < timestamp(DATE_ADD(CURRENT_DATE(), INTERVAL 5 SECOND)) GROUP BY messge.id ORDER BY messge.id ASC";*/

        $sql = "SELECT name,user_id,profile_pic,username,msg, chats.sender_id as sendMsg, chats.receiver_id as receMsg,img FROM `chats` INNER JOIN messge ON chats.id=messge.chat_id INNER JOIN users ON chats.sender_id=users.user_id WHERE (chats.sender_id='".$id."' AND chats.receiver_id='".$user_id."') OR (chats.sender_id='".$user_id."' AND chats.receiver_id='".$id."')  GROUP BY messge.id ORDER BY messge.id ASC";

        $query = $db->query($sql);
        $result = $query->getResult();
        //print_r($result); die;

        $html_to_append = '';

        $link = '';
        $img = '';
        $tag_txt = '';
        foreach($result as $val)
        {

            if($val->user_id == $user_id)
            {
                $link = base_url() . '/profile';
            }
            else
            {
                $link = base_url() . '/' . $val->username;
            }

            if($val->profile_pic == null)
            {
                $img = 'assets/images/user.jpg';
            }
            else
            {
                $img = $val->profile_pic;
            }
            if($val->sendMsg == $user_id)
            {
                $tag_txt = '<div class="response_div '.$id.'"><p class="sendMsg">';
            }
            elseif($val->receMsg == $user_id)
            {
                $tag_txt = '<p class="receMsg">';
            }
            //$return_id = $val->user_id;

            if($val->img == null)
            {
                if($val->msg == null)
                {}
                else{
                $html_to_append .= $tag_txt .$val->msg.'</p>
                    </div>';
                }
            }
            else
            {
                $html_to_append .= $tag_txt . '<img src="'.$val->img.'" class="img-fluid"></p>
                    </div>';
            }
        }
        echo json_encode(array('html'=>$html_to_append,'id'=>$id));
    }
        //echo $html_to_append;
        

    }
    public function add_chat()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $PostModel = model(PostModel::class);

        $db = db_connect();
        $user_id = $this->session->id;

        extract($_POST);

        $sql = "SELECT * FROM users WHERE user_id='".$id."'";
        $query = $db->query($sql);
        if(!empty($query))
        {
            $sql = "INSERT INTO `chats`(`sender_id`, `receiver_id`) VALUES ('".$user_id."','".$id."')";
            $query = $db->query($sql);
            $last_chat_id = $db->insertID();

            if(!empty($query))
            {
                $sql = "INSERT INTO `messge`(`chat_id`, `sender_id`, `msg`) VALUES ('".$last_chat_id."','".$user_id."','".$chat_txt."')";
                $query = $db->query($sql);

                $html_to_append = '';

                if(!empty($query))
                {
                    $sql = "SELECT name,user_id,profile_pic,username,msg, chats.sender_id as sendMsg, chats.receiver_id as receMsg FROM `chats` INNER JOIN messge ON chats.id=messge.chat_id INNER JOIN users ON chats.sender_id=users.user_id WHERE (chats.sender_id='".$id."' AND chats.receiver_id='".$user_id."') OR (chats.sender_id='".$user_id."' AND chats.receiver_id='".$id."') GROUP BY messge.id ORDER BY messge.id DESC";
                    $query = $db->query($sql);
                    $val = $query->getRow();

                        if($val->user_id == $user_id)
                        {
                            $link = base_url() . '/profile';
                        }
                        else
                        {
                            $link = base_url() . '/' . $val->username;
                        }

                        if($val->profile_pic == null)
                        {
                            $img = 'assets/images/user.jpg';
                        }
                        else
                        {
                            $img = $val->profile_pic;
                        }

                        if($val->sendMsg == $user_id)
                        {
                            $tag_txt = '<p class="sendMsg">';
                        }
                        elseif($val->receMsg == $user_id)
                        {
                            $tag_txt = '<p class="receMsg">';
                        }

                        $txt = $val->msg.'</p>';
                        $html_to_append .= $tag_txt.$txt.'
                                    <div id="new_chat"></div>';
                                echo json_encode(array('html'=>$html_to_append,'id'=>$id));
                        //echo $html_to_append;
                }
            }
        }
    }

    public function user_chat()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $PostModel = model(PostModel::class);

        $db = db_connect();
        $user_id = $this->session->id;

        extract($_POST);

        $sql = "SELECT * FROM users WHERE user_id='".$id."'";
        $query = $db->query($sql);
        if(!empty($query))
        {
            $sql = "INSERT INTO `chats`(`sender_id`, `receiver_id`) VALUES ('".$user_id."','".$id."')";
            $query = $db->query($sql);
            $last_chat_id = $db->insertID();

            if(!empty($query))
            {
                $sql = "INSERT INTO `messge`(`chat_id`, `sender_id`, `msg`) VALUES ('".$last_chat_id."','".$user_id."','".$chat_txt."')";
                $query = $db->query($sql);

                $html_to_append = '';

                if(!empty($query))
                {
                    $sql = "SELECT name,user_id,profile_pic,username,msg, chats.sender_id as sendMsg, chats.receiver_id as receMsg FROM `chats` INNER JOIN messge ON chats.id=messge.chat_id INNER JOIN users ON chats.sender_id=users.user_id WHERE (chats.sender_id='".$id."' AND chats.receiver_id='".$user_id."') OR (chats.sender_id='".$user_id."' AND chats.receiver_id='".$id."') GROUP BY messge.id ORDER BY messge.id DESC";
                    $query = $db->query($sql);
                    $val = $query->getRow();

                        if($val->user_id == $user_id)
                        {
                            $link = base_url() . '/profile';
                        }
                        else
                        {
                            $link = base_url() . '/' . $val->username;
                        }

                        if($val->profile_pic == null)
                        {
                            $img = 'assets/images/user.jpg';
                        }
                        else
                        {
                            $img = $val->profile_pic;
                        }

                        if($val->sendMsg == $user_id)
                        {
                            $tag_txt = '<div class="sendMsg">';
                        }
                        elseif($val->receMsg == $user_id)
                        {
                            $tag_txt = '<div class="receMsg>';
                        }
                        
                        $html_to_append .= $tag_txt . '<p class="in mb-0">'.$val->msg.'</p>
                                </div>';
                        echo $html_to_append;
                }
            }
        }
    }
    public function all_chats()
    {
        $session = session();
        $SignupModel = model(SignupModel::class);
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $PostModel = model(PostModel::class);

        $db = db_connect();
        $user_id = $this->session->id;

        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        /*friend list*/
        $sql = "SELECT * FROM friend_request Where request_by='".$user_id."' OR request_to='".$user_id."'";
        $query = $db->query($sql);
        $result = $query->getResult();

        foreach($result as $val)
        {
            $request_status = $val->request_status;
            if($request_status == 1)
            {
                /*$frndlist = "SELECT * FROM users INNER JOIN friend_request ON users.user_id=friend_request.request_by OR users.user_id=friend_request.request_to INNER JOIN messge Where (messge.sender_id=friend_request.request_by OR messge.sender_id=friend_request.request_to) AND friend_request.request_status='1' AND users.user_id!='".$user_id."' AND (friend_request.request_to='".$user_id."' OR friend_request.request_by='".$user_id."') GROUP BY user_id ORDER BY messge.id DESC";

                $frndquery = $db->query($frndlist);
                $resultfrnd = $frndquery->getResult();
                if(!empty($resultfrnd))
                {
                    $data['friend_list'] = $resultfrnd;
                }*/
                
                $data['friend_list'] = $this->friend_list();
            }
        }
        /*friend list*/

        $sql = "SELECT * FROM cart WHERE user_id='".$user_id."' AND status='0'";
        $query = $db->query($sql);
        $count = $query->getNumRows();
        if($count == 0)
        {
            $data['cart_empty'] = '';
        }
        return view('chats',$data);
    }
    public function chat_page()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $PostModel = model(PostModel::class);

        $db = db_connect();
        $user_id = $this->session->id;

        extract($_POST);

        /*submit_date >= timestamp(CURRENT_DATE()) AND
    submit_date < timestamp(DATE_ADD(CURRENT_DATE(), INTERVAL 1 DAY))*/
        
        $sql = "SELECT name,user_id,username,profile_pic,msg,chats.sender_id as sendMsg, chats.receiver_id as receMsg,img FROM chats INNER JOIN messge ON chats.id=messge.chat_id INNER JOIN users ON chats.receiver_id=users.user_id WHERE (chats.sender_id='".$id."' AND chats.receiver_id='".$user_id."') OR (chats.sender_id='".$user_id."' AND chats.receiver_id='".$id."') GROUP BY messge.id ORDER BY messge.id ASC";
        $query = $db->query($sql);

        $result1 = $query->getRow();
        if($result1->profile_pic == null)
        {
            $img = base_url() . '/assets/images/user.jpg';
        }
        else
        {
            $img = $result1->profile_pic;
        }

        $html_to_append = '';
        $html_to_append .= '<div class="card-header">
                    <div class="profile d-flex align-items-center">
                        <div class="img1">
                            <img src="'.$img.'" class="img-fluid" alt="">      
                        </div>
                        <div class="">
                            <h5 class="fs-6 mb-0">'.ucwords(strtolower($result1->name)).'</h5>
                        </div>
                    </div>
                </div>

                <div class="card-body pb-0 scrollbar">';

        $result = $query->getResult();
       
        //echo "<pre>";
        //print_r($result);
        foreach($result as $val)
        {
            //echo $val->receMsg;
            //echo " id " .$id;
            //echo " user_id " .$user_id;

            if($val->sendMsg == $user_id)
            {
                $tag_txt = '<div class="sendMsg">';
            }
            elseif($val->receMsg == $user_id)
            {
                $tag_txt = '<div class="receMsg">';
            }



            if($val->img == null)
            {
                if($val->msg == null)
                {}
                else{
                $html_to_append .= $tag_txt . '<p class="in mb-0">'.$val->msg.'</p>
                    </div>';
                }
            }
            else
            {
                $html_to_append .= $tag_txt . '<p class="in mb-0"><img src="'.$val->img.'" class="img-fluid"></p>
                    </div>';
            }
           
            /*$html_to_append .= $tag_txt . '<p class="in mb-0">'.$val->msg.'</p>
                    </div>';*/
        }
        
        $html_to_append .= '<div id="chat_text"></div>';
        $html_to_append .='</div>

                </div></div>';

        $profile = '<div class="img1">
                    
                    <img src="'.$img.'" class="img-fluid img1" alt="">

                    <div class="text-center">

                        <h5 class="fs-18 mb-1">'.$result1->name.'</h5>
                        <p class="text-muted">'.$result1->username.'</p>
                        <hr class="hr1">
                        <div>
                            <a href="'.$result1->username.'" class="btn btn1 mx-1 mt-2">Profile</a>
              </div>          </div>
                    </div>
                </div>';

        echo json_encode(array('html'=>$html_to_append,'profile'=>$profile,'id'=>$id));
        //echo $html_to_append;
    }
    public function default_chat()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $PostModel = model(PostModel::class);

        $db = db_connect();
        $user_id = $this->session->id;

        extract($_POST);


        $frd_list = "SELECT * FROM users INNER JOIN friend_request ON users.user_id=friend_request.request_by OR users.user_id=friend_request.request_to Where friend_request.request_status='1' AND (friend_request.request_to='".$user_id."' OR friend_request.request_by='".$user_id."') GROUP BY user_id";
        $frndquery = $db->query($frd_list);

        if(!empty($frndquery))
        {
            $resultfrnd = $frndquery->getResult();
            foreach($resultfrnd as $post_list)
            {
                $ids[] = $post_list->user_id;

                $comm = "SELECT * FROM post_comment INNER JOIN users ON post_comment.user_id=users.user_id WHERE post_comment.user_id='".$post_list->user_id."'";
                $commquery1 = $db->query($comm);
                $commquery[] = $commquery1->getResult();
            }
            if($ids == null)
            {}
            else
            {
                $idsImplode = implode(',',$ids); 
            }
        }

        $lastsql = "SELECT * FROM chats WHERE sender_id IN ({$idsImplode}) AND receiver_id IN ({$idsImplode}) GROUP BY id ORDER BY id DESC LIMIT 1";
        $lastquery = $db->query($lastsql);
        $lastres = $lastquery->getRow();

        $sender = $lastres->sender_id;
        $receiver = $lastres->receiver_id;
        
        $sql = "SELECT name,user_id,username,profile_pic,msg,chats.sender_id as sendMsg, chats.receiver_id as receMsg FROM chats INNER JOIN messge ON chats.id=messge.chat_id INNER JOIN users ON chats.receiver_id=users.user_id OR chats.sender_id=users.user_id WHERE (chats.sender_id='".$sender."' AND chats.receiver_id='".$receiver."') OR (chats.sender_id='".$receiver."' AND chats.receiver_id='".$sender."') AND users.user_id IN ({$idsImplode}) GROUP BY messge.id ORDER BY messge.id ASC";
        $query = $db->query($sql);

        $result1 = $query->getRow();
        if($result1->profile_pic == null)
        {
            $img = base_url() . '/assets/images/user.jpg';
        }
        else
        {
            $img = $result1->profile_pic;
        }

        $html_to_append = '';
        $html_to_append .= '<div class="card-header">
                    <div class="profile d-flex align-items-center">
                        <div class="img1">
                            <img src="'.$img.'" class="img-fluid user" alt="">      
                        </div>
                        <div class="">
                            <h5 class="fs-6 mb-0">'.ucwords(strtolower($result1->name)).'</h5>
                        </div>
                    </div>
                </div>

                <div class="card-body pb-0 scrollbar">';

        $result = $query->getResult();
       
        //echo "<pre>";
        //print_r($result);
        foreach($result as $val)
        {
            //echo $val->receMsg;
            //echo " id " .$id;
            //echo " user_id " .$user_id;

            if($val->sendMsg == $user_id)
            {
                $tag_txt = '<div class="sendMsg">';
            }
            elseif($val->receMsg == $user_id)
            {
                $tag_txt = '<div class="receMsg>';
            }
            
            $html_to_append .= $tag_txt . '<p class="in mb-0">'.$val->msg.'</p>
                    </div>';
        }

        $html_to_append .='<div id="chat_text"></div></div>

                <div class="card-footer border-top-0">
                    <div class="position-relative send-input">
                    <div data-emojiarea data-type="unicode" data-global-picker="false">
                            <div class="emoji-button">&#x1f604;</div>
                        
                        <input class="form-control chat_textarea" id="'.$result1->user_id.'" onkeydown="submit_chaat(this)" placeholder="Send">
                    </div>
                        <div class="icon"><i class="fa-regular fa-images"></i></div>
                        
                    </div>
                </div>';
        echo $html_to_append;
    }
    public function chat_image()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $PostModel = model(PostModel::class);

        $db = db_connect();
        $user_id = $this->session->id;


        $sqluser = "SELECT * FROM users Where user_id='".$user_id."'";
        $queryuser = $db->query($sqluser);
        $result = $queryuser->getRow();

        $username = $result->username;
        $folder_name1 = str_replace('.','_',$username);

        $folder_name =  'imgs/'.$folder_name1 . '/';


        extract($_FILES);
        extract($_POST);

        $files = $this->request->getFiles();

        $post_imgpath = '';
        foreach($files['chat_img'] as $imgs)
        {            
            if($imgs->isValid() && ! $imgs->hasMoved())
            {
                $imageName = $imgs->getRandomName();
                if($imgs->move($folder_name,$imageName))
                {
                    $post_imgpath .= $folder_name . $imageName . ',';
                }
            }
        }
        $post_imgpath1 = rtrim($post_imgpath, ',');
        $sql = "INSERT INTO `chats`(`sender_id`, `receiver_id`) VALUES ('".$user_id."','".$us_id."')";
        $query = $db->query($sql);
        $last_chat_id = $db->insertID();

        if(!empty($query))
        {
            $sql = "INSERT INTO `messge`(`chat_id`,`sender_id`,`img`) VALUES ('".$last_chat_id."','".$user_id."','".$post_imgpath1."')";
            $query = $db->query($sql);
            if(!empty($query))
            {
                $sql = "SELECT * FROM messge Where chat_id='".$last_chat_id."' AND sender_id='".$user_id."'";
                $query = $db->query($sql);
                $result = $query->getRow();
                echo '<div class="sendMsg"><p class="in mb-0"><img src="'.$result->img.'" class="img-fluid"></p></div>'; die;
            }
            else
            {
                echo 0; die;
            }
        }
        
        //echo "123"; die;
    }
    
    public function get_timezone()
    {
        $ip = $_SERVER['REMOTE_ADDR']; //"189.240.194.147"; 
        $ipInfo = file_get_contents('http://ip-api.com/json/' . $ip);
        $ipInfo = json_decode($ipInfo);
        $timezone = $ipInfo->timezone;
        date_default_timezone_set($timezone);
        echo date_default_timezone_get();
        echo "<br>";
        echo date('Y/m/d H:i:s');
    }
  
    public function checkout()
    {
        return view('checkout');
    }
    public function cart()
    {
        return view('cart');
    }
    public function leave_group()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $PostModel = model(PostModel::class);

        $db = db_connect();
        $user_id = $this->session->id;

        extract($_GET);

        //print_r($_GET);

        $sql = "UPDATE group_members SET status='3' WHERE group_id='".$group_id."' AND user_id='".$user_id."'";

        $query = $db->query($sql);

        if(!empty($query))
        {
            echo "1";
        }
        else
        {
            echo "0";
        }
    }
}
?>