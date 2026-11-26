<?php

namespace App\Controllers;

use App\Models\PostModel;
use App\Models\CommentModel;
use Config\Services;


class PhotoController extends BaseController
{
    protected $security;
    protected $PostModel;
    protected $db;
    public function __construct()
    {
        $PostModel = model(PostModel::class);
        $this->session = \Config\Services::session();
        $session = $this->session->start();
        $db = db_connect();
    }

    public function index()
    {
        return view('welcome_message');
    }
    public function photos()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $PostModel = model(PostModel::class);

        $db = db_connect();
        $user_id = $this->session->id;

        $SignupModel = model(SignupModel::class);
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
                $frndlist = "SELECT * FROM users INNER JOIN friend_request ON users.user_id=friend_request.request_by OR users.user_id=friend_request.request_to Where friend_request.request_status='".$request_status."' AND users.user_id!='".$user_id."' AND users.account_status='1' AND (friend_request.request_to='".$user_id."' OR friend_request.request_by='".$user_id."') ORDER BY logout_time<last_logi DESC";

                $frndquery = $db->query($frndlist);
                $resultfrnd = $frndquery->getResult();
                if(!empty($resultfrnd))
                {
                    $data['friend_list'] = $resultfrnd;
                }
            }
        }
        /*friend list*/


        $sqluser = "SELECT * FROM users Where user_id='".$user_id."'";
        $queryuser = $db->query($sqluser);
        if(!empty($queryuser))
        {
            $result = $queryuser->getRow();

            $username = $result->username;
            $folder_name1 = str_replace('.','_',$username);

            $folder_name =  'imgs/'.$folder_name1;

            $img = array();
            $ids = array();
            $type = array();
            $post_id = array();
            $img[] = $result->profile_pic;
            $ids[] = $user_id;
            $post_id[] = 0;
            $type[] = 'profile_pic'; 
            $img[] = $result->cover_pic;
            $ids[] = $user_id;
            $type[] = 'cover_pic'; 
            $post_id[] = 0;

            $sql1 = "SELECT * FROM posts WHERE user_id = '".$user_id."'";
            $query1 = $db->query($sql1);

            $count1 = $query1->getNumRows();

            if($count1 >= 1)
            {
                $result1 = $query1->getResult();

                foreach($result1 as $val)
                {
                    $img[] = $val->post_img;
                    $ids[] = $user_id;
                    $type[] = 'post_img';
                    $post_id[] = $val->post_id;
                }
            }

            $sql2 = "SELECT * FROM messge WHERE sender_id = '".$user_id."'";
            $query2 = $db->query($sql2);

            $count2 = $query1->getNumRows();

            if($count2 >= 1)
            {
                $result2 = $query2->getResult();

                foreach($result2 as $val)
                {
                    $img[] = $val->img;
                    $ids[] = $user_id;
                    $type[] = 'msg_img';
                    $post_id[] = 0;
                }
            }
        }

        $data['users_imgs'] = $img;
        $data['type'] = $type;
        $data['ids'] = $ids;
        $data['post_id'] = $post_id;
        return view('photos',$data);
    }
   
}