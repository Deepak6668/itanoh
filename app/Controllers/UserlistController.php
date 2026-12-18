<?php

namespace App\Controllers;

use App\Models\SignupModel;
use App\Models\ChatModel;
use App\Models\CommentModel;
use Config\Services;
use Stripe;

class UserlistController extends BaseController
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

    public function index()
    {
        return view('welcome_message');
    }
    public function user_list()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $sql = "SELECT * FROM users WHERE account_status!='2'";
        $query = $db->query($sql);
        if(!empty($sql))
        {
            $result = $query->getResult();
        }
        $data['user_list'] = $result;

        return view('admin/user-list',$data);
    }
    public function user_post($id)
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $data['id'] = $id;
        return view('admin/user-post',$data);
    }

    public function load_more_post()
    {
        $limit = 5; 
        extract($_GET);

        $user_id = $id;
        $page = $limit * $this->request->getVar('page');
        $data['post'] = $this->fetchpostData($limit,$page,$user_id);
        
        foreach($data['post'] as $post)
        {
            $post_id = $post->p_id;
            $group_id = $post->g_id;
            $event_id = $post->e_id;
            $u_id = $post->u_id;
            $db = db_connect();
            date_default_timezone_set('Canada/Central');
            if(isset($post->e_id) && $post->e_id!="")
            {
                $sq = "SELECT * FROM events WHERE id ='".$event_id."'";
                $que = $db->query($sq);
                $res = $que->getRow();
                if(!empty($res))
                {
                    $post->event = $res;
                }
            }
            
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
            if($group_id!="")
            {
                $post->group_id=$group_id;
                $sql3 = "SELECT * FROM `groups` WHERE group_id='".$group_id."'";
                $query3 = $db->query($sql3);
                $row3 = $query3->getRow();
                $post->group_name=$row3->group_name;
                $group_admin = $row3->group_admin;
                if($group_admin==$user_id)
                {
                    $post->admin="yes";
                }

                $sql4 = "SELECT * FROM group_members WHERE group_id='".$group_id."' AND user_id='".$user_id."'";
                $query4 = $db->query($sql4);
                $row4 = $query4->getRow();
                if(!empty($row4))
                {
                    $post->editor="yes";
                }
            }
            elseif($u_id==$user_id)
            {
                $post->editor="yes";
            }
        }
        return view('load_admin_post', $data);
    }

    function fetchpostData($limit,$offset = '',$user_id){
        $db = db_connect();
        $post = "SELECT posts.post_id as p_id,posts.event_id as e_id,posts.group_id as g_id ,users.user_id as u_id ,posts.post_content as p_content ,posts.post_added as p_added,users.name as u_name,users.username as u_username,users.profile_pic u_profile,post_like.val as l_val,posts.post_img as p_img,post_like.user_id as like_user_id,post_like.post_id as like_post_id,posts.user_id as p_u_id,SUM(post_like.val) as count_l_id FROM posts INNER JOIN users ON posts.user_id=users.user_id LEFT JOIN post_like ON posts.post_id=post_like.post_id WHERE posts.user_id='".$user_id."' GROUP BY posts.post_id ORDER BY posts.post_id DESC LIMIT $limit OFFSET $offset";
       
        $frndquery1 = $db->query($post);
        return $frndquery1->getResult();
        
    }

    public function delete_post()
    {
        extract($_GET);
        $session = session();
        $user_id = $this->session->id;
        $db = db_connect();

        $post = "SELECT * FROM posts WHERE post_id='".$post_id."'";
        $query = $db->query($post);
        $val = $query->getRow();
        if(!empty($val))
        {
            $msg = "Your post has been removed by admin due to ".$reason;
            $sql1 = "INSERT INTO `notification`(`sender_id`,`user_id`,`type_of_notification`,`reason`) VALUES ('".$user_id."','".$val->user_id."','Post Delete','".$msg."')";
            $queryPost1 = $db->query($sql1);
            $sql2 = "DELETE FROM posts WHERE post_id='".$post_id."'";
            $query2 = $db->query($sql2);
            return true;
        }
        
    }
    
    function delete_user()
    {
        extract($_POST);
        $session = session();
        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $update_login = "UPDATE users SET account_status='2' WHERE user_id='".$user_id."'";
        $query = $db->query($update_login);
        
        $sql2 = "DELETE FROM video_page_comment WHERE user_id='".$user_id."'";
        $query2 = $db->query($sql2);
        
        $sql = "DELETE FROM video_comment WHERE user_id='".$user_id."'";
        $query = $db->query($sql);
        echo '1';
    }

    public function comment_from_ajax()
    {
        extract($_GET);
        $session = session();
        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $SignupModel = model(SignupModel::class);
        $db = db_connect();
        $user_id = $this->session->id;
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
        $html = '';
        $img = '';
        $path = '';
        $na = '';
        $pic = '';
        $uname = '';

        $sql = "SELECT * FROM posts INNER JOIN users ON posts.user_id=users.user_id WHERE posts.post_id='".$id."'";
        $query = $db->query($sql);
        if(!empty($query))
        {
            $data = $query->getRow();
            $sqlCount = "SELECT count(id) as post_comment_count FROM post_comment WHERE post_id='".$id."'";
            $queryCount = $db->query($sqlCount);
            $resultCount = $queryCount->getRow();
            $sql1 = "SELECT * FROM post_comment INNER JOIN posts ON post_comment.post_id=posts.post_id INNER JOIN users ON post_comment.user_id=users.user_id WHERE post_comment.post_id='".$id."'";
            
            $query1 = $db->query($sql1);
            $result1 = $query1->getResult();

            // $sql2 = "SELECT SUM(val) as like_sum FROM post_like WHERE post_id='".$id."' AND user_id='".$user_id."'";
            $sql2 = "SELECT SUM(val) as like_sum FROM post_like WHERE post_id='".$id."'";
            $query2 = $db->query($sql2);
            $result2 = $query2->getRow();

            if(isset($data->post_img) && $data->post_img != '' && $data->post_img != null)
            {
                $path = rtrim($data->post_img, ',');

                $extension = strrchr($path, '.');
                $v = base_url().'/'.$data->post_img;
                if($extension == '.mp4')
                {
                  $img = '<div class="post-img">
                            <video width="596" height="240" controls>
                                <source src="'.$v.'" type="video/mp4">
                            </video>
                          </div>';
                }
                else
                {
                  $img = '<div class="post-img"><img src="'.base_url() . '/' . $path .'" alt="" class="img-fluid w-100"></div>';
                }
                
            }
            if(isset($data->name) && $data->name != '' && $data->name != null)
            {
               $na = $data->name;
            }
            if(isset($data->profile_pic) && $data->profile_pic != '' && $data->profile_pic != null)
            {
              $pic = $data->profile_pic;
            }
            if(isset($data->username) && $data->username != '' && $data->username != null)
            {
               $uname = $data->username;
            }

            $html .= '<div class="modal fade modal1 commentModal" id="commentModal'.$id.'" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                  <div class="modal-dialog posts-box modal-dialog-centered modal-dialog-scrollable" style="display: block; max-width: 1199px;">
                    <div class="modal-content">
                      <div class="modal-header">';
            $html .= ' <h5 class="modal-title text-center w-100" id="exampleModalLabel">'.$na.'s Post</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body scrollbar py-0 px-0 px-lg-3">
                    <div class="row gx-0">
                        <div class="col-lg-6 col-12">
                            <div class="post-header">
                               <div class="d-flex profile">
                                  <div class="me-3">
                                     <div class="img1">
                                        <a href="'.base_url().'"/profile>
                                        <img src="'.base_url(). '/' . $pic .'" alt="" class="img-fluid 22">
                                        </a>
                                     </div>
                                  </div>
                                  <div class="w-100">
                                     <h5 class="mb-1 fs-6"><a href="'.base_url(). '/profile' . '">Test</a></h5>
                                     <a href="'.base_url(). '/profile' . '">
                                        <p class="text-muted fs-12 mb-0">
                                        </p>
                                     </a>
                                  </div>
                                </div>
                            </div>
                            '.$img.'
                        </div>
                        <div class="col-lg-6 col-12">
                            <div class="post-body">
                               <div class="d-flex">
                                  <div class="me-2 w-50">
                                     <p class="mb-0 text-muted"><button class="bg-transparent link showCommBox like_ajax" value="'.$id.'" id="like_id'.$id.'" href="javascript:void(0);" onclick="like_from_ajax('.$id .');" fdprocessedid="szx6fh"><i class="fas fa-thumbs-up me-1"></i> Like</button>(<span class="ms-1 text-black" id="text_like'.$id.'">'.$result2->like_sum.'</span> )</p>
                                  </div>
                                  <div class="me-2 text-center w-50">
                                     <p class="mb-0 text-muted"><button class="bg-transparent link showCommBox" fdprocessedid="y9b23b"><i class="fa-regular fa-message me-1"></i> Comment</button>(<span class="text-black" id="text_commen'.$id.'">'.$resultCount->post_comment_count.'</span>)</p>
                                  </div>
                               </div>
                            </div>

                            <div class="scrollbar cmt-scroll">
                                <div class="post-body">';


            foreach($result1 as $val)
            {

                if(isset($val->name) && $val->name != '' && $val->name != null)
                {
                   $na = $val->name;
                }
                if(isset($val->profile_pic) && $val->profile_pic != '' && $val->profile_pic != null)
                {
                   $pic = $val->profile_pic;
                }
                if(isset($val->username) && $val->username != '' && $val->username != null)
                {
                   $uname = $val->username;
                }

                $html .= '<div class="d-flex mb-2 post-comment_bx">
                              <div class="img1 me-2">
                                 <a href="'.base_url() . '/' . $uname .'">
                                 <img src="'.base_url() . '/' . $pic .'" alt="" class="img-fluid">
                                 </a>
                              </div>
                              <div class="w-100">
                                 <div class="comment-text">
                                    <a href="'.base_url() . '/profile' .'">
                                       <h5 class="mb-1 fs-6 fw-500">'.$na.'</h5>
                                    </a>
                                    <p class="text-muted fs-11 mb-1">
                                       '.$val->comment_date.'  
                                    </p>
                                    <p class="mb-0">'.$val->post_comment.'</p>
                                 </div>
                              </div>
                           </div>';
            }

            $html .= '<div id="show_comm1'.$id.'"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>';
        }
        else
        {
            echo "0";
        }

        echo $html;
    }

    public function user_detail($id)
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $sql = "SELECT * FROM users WHERE user_id='".$id."'";
        $query = $db->query($sql);
        if(!empty($sql))
        {
            $result = $query->getRow();

        }
        $data['user_list'] = $result;

        return view('admin/user-view',$data);
    }
    public function userstatus()
    {
        extract($_POST);

        //print_r($_POST);

        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $sql = "UPDATE users SET login_status='".$userstatus."' WHERE user_id='".$userid."'";
        $query = $db->query($sql);
        if(!empty($sql))
        {
            echo "1";
        }
    }
}