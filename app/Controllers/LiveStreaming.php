<?php

namespace App\Controllers;

use App\Models\PostModel;
use App\Models\CommentModel;
use Config\Services;

class LiveStreaming extends BaseController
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

    public function navdynamic()
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        $db = db_connect();
        $sql = "SELECT * FROM live_stream WHERE live_status='live' AND live_status_button='0'";
        $query = $db->query($sql);
        $count = $query->getNumRows();
        if($count == 0)
        {
            $html = '<a href="javascript:void(0);" class="links live" style="background-color: #0062FF"><i class="fas fa-circle"></i> Offline</a>';
        }
        else
        {
            $html = '<a href="'.base_url().'/live-streaming" class="links live"><i class="fas fa-circle"></i> Live</a>';
        }
        
        echo $html;
    }

    public function livestream_comment()
    {
        //print_r($_POST); die;
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $db = db_connect();

        extract($_POST);

        $html_to_append = '';

        $sql = "INSERT INTO `stream_comment`(`user_id`,`stream_id`, `stream_comment`) VALUES ('".$user_id."','".$stream."','".$video_comment."')";

        $query = $db->query($sql);
        
        if(!empty($query))
        {
            $last_post_id = $db->insertID();
            $sql = "SELECT * FROM stream_comment INNER JOIN users ON stream_comment.user_id=users.user_id WHERE stream_comment.user_id='".$user_id."' AND stream_comment.id='".$last_post_id."'";

            $query = $db->query($sql);

            if(!empty($query))
            {
                $result = $query->getResult();
                foreach($result as $val)
                {

                    if($val->profile_pic == '')
                    {
                        $img = '<img src="'.base_url().'/assets/images/user.jpg" class="img-fluid rounded-circle user-img">';
                    }
                    else
                    {
                        $img = '<img src="'.$val->profile_pic.'" class="img-fluid rounded-circle user-img">';
                    }
                    $html_to_append .= '<div class="box d-flex mb-3">
                                    <div class="me-3">
                                        '.$img.'
                                    </div>
                                    <div>
                                        <p class="fw-500 mb-0 text-black">'.$val->name.'</p>
                                        <p class="mb-0">
                                           '.$val->stream_comment.'
                                        </p>
                                    </div>
                                </div><input type="hidden" id="'.$val->id.'" value="'.$val->id.'">';
                }
            }
        }

        echo $html_to_append; die;
    }
    public function live_streaming()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $db = db_connect();

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        $sql = "SELECT * FROM live_stream WHERE live_stream.live_status='Live' AND live_status_button='0'";

        $query = $db->query($sql);
        $count = $query->getNumRows();
        if($count != 0)
        {

            $sql1 = "SELECT * FROM live_stream WHERE live_stream.live_status='Live' AND live_status_button='0'";

            $query1 = $db->query($sql1);
            
            $result1 = $query1->getRow();
            $count = $query1->getNumRows();
            if($count != 0)
            {
                $data['stream_id'] = $result1;
            }

            $sql2 = "SELECT * FROM live_stream INNER JOIN livestream_like ON live_stream.id=livestream_like.stream_id WHERE likes='1'";
            $query2 = $db->query($sql2);

            $result2 = $query2->getRow();

            $count_like = $query2->getNumRows();

            $data['like_data'] = $result2;
            $data['count_like'] = $count_like;

            //print_r($result2); die;

            $result = $query->getRow();

            $sql = "SELECT *,stream_comment.id as video_comment_id FROM stream_comment INNER JOIN users ON stream_comment.user_id=users.user_id INNER JOIN live_stream ON live_stream.id= stream_comment.stream_id WHERE live_stream.id='".$result->id."'";
            //echo $sql; die;
            $query = $db->query($sql);
            $count =$query->getNumRows($sql);
            $result = $query->getResult();
            if($count != 0)
            {
                
                $data['comments'] = $result;
                $sqlcount = "SELECT count(stream_comment.id) as count_id FROM stream_comment INNER JOIN users ON stream_comment.user_id=users.user_id INNER JOIN live_stream ON live_stream.id= stream_comment.stream_id WHERE live_stream.live_status='live'";

                $querycount = $db->query($sqlcount);
                $result_count = $querycount->getRow();
                $data['count_result'] = $result_count->count_id;
            }

            foreach($result as $val)
            {
                $sql = "SELECT * FROM viewer_list WHERE user_id='".$user_id."' AND stream_id='".$val->id."'";
                $query = $db->query($sql);
                $count = $query->getNumRows();

                if($count == 0)
                {
                    $sql = "INSERT INTO `viewer_list`(`user_id`, `stream_id`) VALUES ('".$user_id."','".$val->id."')";
                    $query = $db->query($sql);
                    $data['comments'] = $result;
                }
            }
        
            $sql1 = "SELECT * FROM live_stream WHERE live_stream.live_status='Live'";

            $query1 = $db->query($sql1);
            
            $result1 = $query1->getRow();
            $count = $query1->getNumRows();
            if($count != 0)
            {
                
                $data['stream_id'] = $result1;
                
            }
        }
        else
        {
            $data['stream_id'] = '';
        }

        //print_r($result1); die;
        return view('live-streaming',$data);
    }
    public function go_live()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        extract($_GET);
        
        //print_r($_GET);
        
        

        $checkLive = "SELECT * FROM live_stream WHERE live_status_button = '0'";
        $queryLive = $db->query($checkLive);
        $result = $queryLive->getResult();
        
        //echo count($result); //die;
        
        //if(count($result) <= 0)
        //{
            $sql1 = "UPDATE live_stream SET live_status = 'Go Live',live_status_button='1'";
            $query1 = $db->query($sql1);
            
            $sql = "UPDATE live_stream SET live_status = 'Live',live_status_button='0' WHERE id='".$id."'";
            $query = $db->query($sql);

            echo "0";
        //}
        
    }
    public function go_liveview()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        extract($_GET);
        
        //print_r($_GET);
        

        $sql1 = "UPDATE live_stream SET live_status_button='".$val."' WHERE live_status = 'Live'";
        $query1 = $db->query($sql1);
        

        /*$checkLive = "SELECT * FROM live_stream WHERE live_status_button = '0'";
        $queryLive = $db->query($checkLive);
        $result = $queryLive->getResult();*/
        
        //echo count($result); //die;
        
        //if(count($result) <= 0)
        //{
            /*$sql1 = "UPDATE live_stream SET live_status = 'Go Live',live_status_button='1'";
            $query1 = $db->query($sql1);
            
            $sql = "UPDATE live_stream SET live_status = 'Live',live_status_button='0' WHERE id='".$id."'";
            $query = $db->query($sql);*/

            echo "0";
        //}
        
    }
    public function streaming()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        return view('admin/streaming');
    }
    public function livestreaming()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
          return redirect('admin');
        }
        $db = db_connect();


        $sqlcomment = "SELECT *,count(stream_comment.stream_id) as count_comment,stream_comment.stream_id as stream_id FROM live_stream INNER JOIN stream_comment ON live_stream.id=stream_comment.stream_id GROUP BY stream_comment.stream_id ORDER BY live_stream.id DESC";
        $querycomment = $db->query($sqlcomment);

        $resultcomment = $querycomment->getResult();

        $all_data = '';

        $sql1 = "SELECT * FROM live_stream ORDER BY id DESC";
        $query1 = $db->query($sql1);
        $result1 = $query1->getResult();
        $data['live_status'] = $result1;

        $data1 = array_merge($result1,$resultcomment);

        $data['stream_list'] = $data1;
        

        $sql2 = "SELECT * FROM `live_stream` WHERE `live_status`='Live'";
        $query2 = $db->query($sql2);
        $result2 = $query2->getRow();

        $data['live_view'] = $result2;

        //echo "<pre>";
        //print_r($result1);die;
        return view('admin/livestreaming',$data);
    }
    public function add_agora_live_streaming()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        extract($_GET);

        $sql = "SELECT * FROM agora_stream WHERE id=1";
        $query = $db->query($sql);
        $result = $query->getRow();

        if(!empty($query))
        {
            $sql1 = "UPDATE live_stream SET live_status='Session Expire', live_status_button='' WHERE live_status='live'";
            
            $query1 = $db->query($sql1);

            if(!empty($query1))
            {
                $sql = "INSERT INTO `live_stream`(`title`, `token`, `app_id`, `live_type`, `live_status`,`live_status_button`) VALUES ('EULOGE VIDEO TEST','".$result->token."','".$result->app_id."','agora','live','1')";

                $query = $db->query($sql);

                $last_post_id = $db->insertID();
                if(!empty($query))
                {
                    echo $last_post_id; die;
                }
                else
                {
                    echo "no"; die;
                }
            }
        }
        
    }
    public function stream_comment()
    {
        /*echo "<pre>";
        print_r($_POST); die;*/

        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        extract($_POST);

        $html_to_append = '';

        $sql = "INSERT INTO `stream_comment`(`user_id`, `stream_id`, `stream_comment`) VALUES ('28','".$stream_id."','".$video_comment."')";


        $query = $db->query($sql);

        if(!empty($query))
        {
            $last_post_id = $db->insertID();
            $sql = "SELECT * FROM stream_comment INNER JOIN live_stream ON live_stream.id=stream_comment.stream_id WHERE live_stream.live_status='live' AND live_status_button='0' AND live_stream.id='".$stream_id."'";

            //echo $sql; die;
            $query = $db->query($sql);

            if(!empty($query))
            {
                $result = $query->getResult();

                //print_r($result); die;

                foreach($result as $val)
                {
                    /*echo "<pre>";
                    print_r($result); die;*/
                    
                    
                    if($val->user_id == $user_id)
                    {
                        $html_to_append .= '<div class="resmsg">
                                            <div class="msg-box">
                                                <p class="mb-0">'.$val->stream_comment.'</p>
                                            </div>
                                        </div>';
                    }
                    else
                    {
                        $html_to_append .= '<div class="sendmsg">
                                            <div class="msg-box">
                                                <p class="mb-0">'.$val->stream_comment.'</p>
                                            </div>
                                        </div>';
                    }
                }
            }
        }

        echo $html_to_append; die;
    }
    public function get_viewer_list()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        extract($_GET);

        $html_to_append = '';

        $sql1 = "SELECT * FROM live_stream WHERE live_stream.live_status='live' AND live_status_button='1'";

        echo $sql1; die;
        $query1 = $db->query($sql1);
        
        $count = $query1->getNumRows();
        if($count != 0)
        {
            $result1 = $query1->getRow();

            $sql = "SELECT * FROM viewer_list INNER JOIN users ON users.user_id=viewer_list.user_id WHERE stream_id='".$result1->id."'";

            
            $query = $db->query($sql);

            if(!empty($sql))
            {
                $result = $query->getResult();


                foreach($result as $val)
                {
                    if($val->profile_pic == '')
                    {
                        $img = '<img src="'.base_url().'/assets/images/user.jpg" class="img-fluid rounded-circle22 user-img">';
                    }
                    else
                    {
                        $img = '<img src="'.base_url().'/'.$val->profile_pic.'" class="img-fluid rounded-circle22 user-img">';
                    }

                    $html_to_append .= '<div class="box d-flex mb-3">
                                        <div class="me-3">
                                            '.$img.'
                                        </div>
                                        <div>
                                            <p class="fw-500 mb-0 text-white">'.$val->name.'</p>
                                        </div>
                                    </div>';
                }
            }
        }
        

        echo $html_to_append; die;
    }
    public function get_streaming_comment()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $db = db_connect();

        extract($_GET);

        $id = '';

        $id = $comment_id;

        $html_to_append = '';

        $sql = "SELECT stream_comment.id as video_comment_id,name,profile_pic,stream_comment.user_id as user_id,stream_comment FROM stream_comment INNER JOIN live_stream INNER JOIN users ON users.user_id=stream_comment.user_id WHERE live_stream.live_status='live' AND stream_id='".$stream_id."' AND stream_comment.id > '".$id."' ORDER BY stream_comment.id DESC";

        //echo $sql; die;
        $query = $db->query($sql);
        $count = $query->getNumRows();
        if($count != 0)
        {
            $result = $query->getResult();

            foreach($result as $val) {

                if($val->profile_pic == '')
                {
                    $img = '<img src="'.base_url().'/assets/images/user.jpg" class="img-fluid rounded-circle user-img">';
                }
                else
                {
                    $img = '<img src="'.$val->profile_pic.'" class="img-fluid rounded-circle user-img">';
                }

                if($val->user_id != $user_id)
                {
                    /*$html_to_append .= '<p class="fw-500 mb-0 text-black">'.$val->name.'</p>
                                        <p class="mb-0">
                                           '.$val->stream_comment.'
                                           
                                        </p><input type="hidden" id="'.$val->video_comment_id.'" value="'.$val->video_comment_id.'">';*/

                    $html_to_append .= '<div class="box d-flex mb-3">
                                        <div class="me-3">
                                            
                                                    '.$img.'
                                                                                        </div>
                                        <div>
                                            <p class="fw-500 mb-0 text-black">'.$val->name.'</p>
                                            <p class="mb-0">
                                                '.$val->stream_comment.'                                           
                                            </p>
                                        </div>
                                    </div><input type="hidden" id="'.$val->video_comment_id.'" value="'.$val->video_comment_id.'">';
                }/*
                else
                {
                    $html_to_append .= '<p class="fw-500 mb-0 text-black 22">'.$val->name.'</p>
                                        <p class="mb-0">
                                           '.$val->stream_comment.'
                                           
                                        </p><input type="hidden" id="'.$val->video_comment_id.'" value="'.$val->video_comment_id.'">';
                }
*/            }
            echo $html_to_append; die;
        }

        
    }

    public function admin_get_streaming_comment()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        extract($_GET);

        $id = '';

        $id = $comment_id;

        $html_to_append = '';

        $sql = "SELECT FROM stream_comment INNER JOIN live_stream INNER JOIN users ON users.user_id=stream_comment.user_id WHERE live_stream.live_status='live' AND stream_id='".$stream_id."' AND stream_comment.id > '".$id."' ORDER BY stream_comment.id DESC";

        //echo $sql; die;

        $query = $db->query($sql);
        $count = $query->getNumRows();
        if($count != 0)
        {
            $result = $query->getResult();

            foreach($result as $val)
            {
                /*if($val->profile_pic == '')
                {
                    $img = '<img src="'.base_url().'/assets/images/user.jpg" class="img-fluid rounded-circle user-img" height="50px" width="50px">';
                }
                else
                {
                    $img = '<img src="'.base_url().'/'.$val->profile_pic.'" class="img-fluid rounded-circle user-img" height="50px" width="50px">';
                }*/

                $html_to_append .= '<div class="box d-flex mb-3">
                                        <div class="me-3">
                                            '.$img.'
                                        </div>
                                        <div>
                                            <p class="fw-500 mb-0 text-white">'.$val->name.'</p>
                                            <p class="mb-0 text-white">
                                            '.$val->stream_comment.'
                                            </p>
                                        </div>
                                    </div><input type="hidden" id="'.$val->video_comment_id.'" value="'.$val->video_comment_id.'">';
            }

            echo $html_to_append; die;   
        }
    }
    public function like_streaming()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $db = db_connect();

        extract($_POST);

        /*print_r($_POST);
        die;*/

        $sql = "SELECT * FROM livestream_like WHERE user_id='".$user_id."' AND stream_id='".$stream_id."'";
        $query = $db->query($sql);

        $count = $query->getNumRows();


        

        //echo $count; die;
        if($count == 0)
        {
            //echo "aa ";
            $sql = "INSERT INTO `livestream_like`(`user_id`, `stream_id`, `likes`) VALUES ('".$user_id."','".$stream_id."','1')";
            $query = $db->query($sql);

            $sql = "UPDATE `livestream_like` SET `likes`='1' WHERE `user_id`='".$user_id."',`stream_id`='".$stream_id."'";
            $query = $db->query($sql);


            /*if(!empty($query))
            {
                $sql = "SELECT count(likes) as likes FROM livestream_like WHERE user_id='".$user_id."' AND stream_id='".$stream_id."'";
                $query = $db->query($sql);
                $result = $query->getRow();
                echo $result->likes; die;
            }*/
        }
        else
        {
            $result = $query->getRow();

            //print_r($result); die;

            if($result->likes == 1)
            {
                $sql = "UPDATE `livestream_like` SET `likes`='0' WHERE `user_id`='".$user_id."' AND `stream_id`='".$stream_id."'";
                //echo $sql; die;
                $query = $db->query($sql);

                /*if(!empty($query))
                {
                    $sql = "SELECT count(likes) as likes FROM livestream_like WHERE user_id='".$user_id."' AND stream_id='".$stream_id."'";
                    $query = $db->query($sql);
                    $result = $query->getRow();
                    print_r($result); die;
                    echo $result->likes; die;
                }*/
            }
            if($result->likes == 0)
            {
                $sql = "UPDATE `livestream_like` SET `likes`='1' WHERE `user_id`='".$user_id."' AND `stream_id`='".$stream_id."'";
                $query = $db->query($sql);

                
                /*if(!empty($query))
                {
                    $sql = "SELECT count(likes) as likes FROM livestream_like WHERE user_id='".$user_id."' AND stream_id='".$stream_id."'";
                    $query = $db->query($sql);
                    $result = $query->getRow();
                    echo $result->likes; die;
                }*/
            }
        }

        $sqlLike = "SELECT * FROM livestream_like WHERE likes='1' AND stream_id='".$stream_id."'";
        $queryLike = $db->query($sqlLike);

        $likeCount = $queryLike->getNumRows();
        echo $likeCount; die;
        
    }
    public function get_streaming_view()
    {

        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $db = db_connect();

        $sql = "SELECT * FROM `viewer_list` INNER JOIN live_stream ON viewer_list.stream_id=live_stream.id WHERE live_stream.live_status='live'";

        $query = $db->query($sql);

        $count = $query->getNumRows();
        if($count != 0)
        {
            echo $count;
        }
    }
    public function go_live_status()
    {
        $db = db_connect();
        extract($_GET);
        if($go_live_status == 1)
        {
            $sql = "UPDATE live_stream SET live_status_button='1' WHERE live_status='Live'";
            $query = $db->query($sql);
        }
        else
        {
            $sql = "UPDATE live_stream SET live_status_button='0' WHERE live_status='Live'";
            $query = $db->query($sql);
        }
    }
    public function edit_livestream($id)
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }

        $db = db_connect();

        $sql = "SELECT * FROM live_stream WHERE id='".$id."'";
        $query = $db->query($sql);

        $result = $query->getRow();

        $data['stream_data'] = $result;

        return view('admin/edit-livestream',$data);
    }
    public function edit_stream()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }

        $db = db_connect();
        extract($_POST);

        if(isset($title))
        {
            $sql = "UPDATE `live_stream` SET `title`='".$title."' WHERE id='".$stream_id."'";
            $query = $db->query($sql);

            if(!empty($query))
            {
                $sql = "SELECT * FROM live_stream ORDER BY id DESC";
                $query = $db->query($sql);

                $result = $query->getResult();

                $data['stream_list'] = $result;
            }
            return redirect()->route('admin/livestreaming',$data);
        }
        else
        {
            $sql = "SELECT * FROM live_stream ORDER BY id DESC";
            $query = $db->query($sql);

            $result = $query->getResult();

            $data['stream_list'] = $result;

            return redirect()->route('admin/livestreaming',$data);
        }
    }
    public function delete_livestream()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        extract($_GET);

        $db = db_connect();

        $sql = "DELETE FROM live_stream WHERE id='".$id."'";

        $query = $db->query($sql);

        echo "1";

        /*if(!empty($query))
        {
            $sql = "SELECT * FROM live_stream ORDER BY id DESC";
            $query = $db->query($sql);

            $result = $query->getResult();

            $data['stream_list'] = $result;
        }*/


        //return redirect()->route('admin/livestreaming',$data);
    }
    public function add_streaming()
    {
        return view('admin/add-streaming');
    }
    public function do_add_restream()
    {
        //print_r($_POST); die;

        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }

        $db = db_connect();
        extract($_FILES);
        extract($_POST);
        
        $file = $this->request->getFile('Image');
        $image = \Config\Services::image();

        $path = '';
        $filePath = '';

        $audioFile = $this->request->getFile('Video');
        $audio = \Config\Services::image();

        $pathFile = '';
        $audioPath = '';
        
        if($file->isValid() && ! $file->hasMoved())
        {
            $imageName = $file->getRandomName();
            $path = $file->move('stream_video/',$imageName);
            $filePath = 'stream_video/'.$imageName;
        }
        elseif($audioFile->isValid() && ! $audioFile->hasMoved())
        {
            $imageName = $audioFile->getRandomName();
            $pathFile = $audioFile->move('stream_video/',$imageName);
            $audioPath = 'stream_video/'.$imageName;
        }
        
        if(isset($iframe))
        {
            $sql = "INSERT INTO `live_stream`(`iframe`,`image`, `title`,`start_time`,`file`,`live_type`,`live_status`,`live_status_button`) VALUES ('".$iframe."','".$filePath."','".$title."','".$start_time."','".$audioPath."','stream','Live','1')";

            $query = $db->query($sql);
            $last_post_id = $db->insertID();
        }
        else
        {
            $sql = "INSERT INTO `live_stream`(`image`, `title`,`start_time`,`file`,`live_type`,`live_status`,`live_status_button`) VALUES ('".$filePath."','".$title."','".$start_time."','".$audioPath."','stream','Live','1')";

            $query = $db->query($sql);
            $last_post_id = $db->insertID();
        }

        

        $sql = "UPDATE live_stream SET live_status='Go Live',live_status_button=1 WHERE id!='".$last_post_id."'";
        $query = $db->query($sql);


        $sql1 = "SELECT * FROM live_stream ORDER BY id DESC";
        $query1 = $db->query($sql1);
        $result1 = $query1->getRow();
        $data['live_status'] = $result1;

        $data['stream_list'] = $data;

        
        return redirect('admin/livestreaming',$data);
    }
    public function update_add_restream()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }

        $db = db_connect();
        extract($_FILES);
        extract($_POST);
        
        $file = $this->request->getFile('Image');
        $image = \Config\Services::image();

        $path = '';
        $filePath = '';

        $audioFile = $this->request->getFile('Video');
        $audio = \Config\Services::image();

        $pathFile = '';
        $audioPath = '';
        
        if($file->isValid() && ! $file->hasMoved())
        {
            $imageName = $file->getRandomName();
            $path = $file->move('stream_video/',$imageName);
            $filePath = 'stream_video/'.$imageName;
        }
        if($audioFile->isValid() && ! $audioFile->hasMoved())
        {
            $imageName = $audioFile->getRandomName();
            $pathFile = $audioFile->move('stream_video/',$imageName);
            $audioPath = 'stream_video/'.$imageName;
        }
        
        if(isset($iframe))
        {
            $sql = "UPDATE live_stream SET iframe='".$iframe."',image='".$filePath."',title='".$title."',start_time='".$start_time."' WHERE id='".$stream_id."'";
            $query = $db->query($sql);
        }
        else
        {
            $sql = "UPDATE live_stream SET image='".$filePath."',title='".$title."',start_time='".$start_time."',file='".$audioPath."' WHERE id='".$stream_id."'";
            $query = $db->query($sql);
        }
        
        /*$sql1 = "SELECT * FROM live_stream WHERE live_status='live' ORDER BY id DESC";
        $query1 = $db->query($sql1);
        $result1 = $query1->getRow();
        $data['live_status'] = $result1;

        $data['stream_list'] = $data;
        return view('admin/livestreaming',$data);*/
        return redirect('admin/livestreaming');
    }
    public function restream_live($id)
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }

        $db = db_connect();

        $sql = "SELECT * FROM live_stream WHERE id='".$id."'";
        $query = $db->query($sql);
        $result = $query->getRow();
        $data['stream_id'] = $result;        

        $sql1 = "SELECT * FROM live_stream INNER JOIN stream_comment ON live_stream.id=stream_comment.stream_id WHERE live_stream.id='".$id."'";
        $query1 = $db->query($sql1);
        $result1 = $query1->getResult();
        $data['stream_comment'] = $result1;
        $data['user_id'] = $user_id;        

        $sql2 = "UPDATE live_stream SET live_status='Go Live',live_status_button=1";
        $query2 = $db->query($sql2);

        $sql3 = "UPDATE live_stream SET live_status='Live',live_status_button=0 WHERE id='".$id."'";
        $query3 = $db->query($sql3);

        return view('admin/restream-live',$data);
    }
}