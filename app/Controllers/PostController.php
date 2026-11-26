<?php



namespace App\Controllers;



use App\Models\PostModel;

use App\Models\CommentModel;

use Config\Services;
use DOMDocument;

use App\Services\VimeoService;
use Vimeo\Vimeo;
use Vimeo\Exceptions\VimeoRequestException;


class PostController extends BaseController

{

    protected $security;

    protected $PostModel;

    protected $db;

    public function __construct()

    {
        $this->vimeoService = new VimeoService();
        $PostModel = model(PostModel::class);

        $this->session = \Config\Services::session();

        $session = $this->session->start();

        $db = db_connect();

    }



    public function index()

    {

        return view('welcome_message');

    }

    public function share_event()
    {
        date_default_timezone_set('Canada/Central');
        extract($_GET);
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $db = db_connect();
        $user_id = $this->session->id;
        $typography = \Config\Services::typography();
        $content = $typography->autoTypography($content);
        $date = date('Y-m-d H:i:s');
        $token = csrf_token();
        $frndlist = "SELECT * FROM users INNER JOIN friend_request ON users.user_id=friend_request.request_by OR users.user_id=friend_request.request_to Where friend_request.request_status='1' AND users.user_id!='".$user_id."' AND (friend_request.request_to='".$user_id."' OR friend_request.request_by='".$user_id."') ORDER BY logout_time<last_logi DESC";
        $queryList = $db->query($frndlist);
        $result = $queryList->getResult();
        if(isset($event_id) && $event_id!="")
        {
            $sql = "INSERT INTO `posts`(`user_id`,`post_type`,`post_content`,`post_added`,`event_id`) VALUES ('".$user_id."','event','".$content."','".$date."','".$event_id."')";
            
            $queryPost = $db->query($sql);
            $last_post_id = $db->insertID();
            
            if(isset($event_id))
            {
                foreach($result as $val)
                {
                    $sql1 = "INSERT INTO `notification`(`sender_id`,`user_id`,`type_of_notification`,`event_id`) VALUES ('".$user_id."','".$val->user_id."','Event Share','".$event_id."')";
                    $queryPost1 = $db->query($sql1);
                }
            }
            
            $array = ['status'=>'added','token'=>$token];
            echo json_encode($array);
            // echo $token;
        }
        else
        {
            $array = ['status'=>'not','token'=>$token];
            echo json_encode($array);
        }
    }

    public function share_video()
    {
        date_default_timezone_set('Canada/Central');
        extract($_GET);
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $db = db_connect();
        $user_id = $this->session->id;
        $typography = \Config\Services::typography();
        $content = $typography->autoTypography($content);
        $date = date('Y-m-d H:i:s');
        $token = csrf_token();
        $frndlist = "SELECT * FROM users INNER JOIN friend_request ON users.user_id=friend_request.request_by OR users.user_id=friend_request.request_to Where friend_request.request_status='1' AND users.user_id!='".$user_id."' AND (friend_request.request_to='".$user_id."' OR friend_request.request_by='".$user_id."') ORDER BY logout_time<last_logi DESC";
        $queryList = $db->query($frndlist);
        $result = $queryList->getResult();
        if(isset($id) && $id!="")
        {
            $sql = "INSERT INTO `posts`(`user_id`,`post_type`,`post_content`,`post_added`,`video_id`) VALUES ('".$user_id."','video','".$content."','".$date."','".$id."')";
            
            $queryPost = $db->query($sql);
            $last_post_id = $db->insertID();
            
            if(isset($id))
            {
                foreach($result as $val)
                {
                    $sql1 = "INSERT INTO `notification`(`sender_id`,`user_id`,`type_of_notification`,`video_id`) VALUES ('".$user_id."','".$val->user_id."','Video Share','".$id."')";
                    $queryPost1 = $db->query($sql1);
                }
            }
            
            $array = ['status'=>'added','token'=>$token];
            echo json_encode($array);
            // echo $token;
        }
        else
        {
            $array = ['status'=>'not','token'=>$token];
            echo json_encode($array);
        }
    }

    public function test_img_upload()
    {
        date_default_timezone_set('Canada/Central');
        extract($_FILES);
        extract($_POST);
        $PostModel = model(PostModel::class);
        $db = db_connect();
        $folder_name =  'test_img/';
        $content = '';
        $result = '';
        $post_imgpath = '';
        $post_imgpath1 = '';
        $last_post_id = '';
        $result = '';
        $typography = '';
        $content = '';
        $link = '';
        $files = array();
        $files = $this->request->getFiles();
        foreach($files['post_img'] as $imgs)
        {            
            $x_file = $imgs;
            $imgInfo = getimagesize($imgs);
            $image = \Config\Services::image()
                  ->withFile($x_file)
                  ->fit($imgInfo[0], $imgInfo[1], 'center')
                  ->resize($imgInfo[0], 600, true, 'height')
                  ->save(FCPATH .'/test_img/'. $x_file->getRandomName());

            $x_file->move(WRITEPATH . 'uploads');

            $fileData = [
                  'name' =>  $x_file->getName(),
                  'type'  => $x_file->getClientMimeType()
            ];
            print_r($fileData);
            // $store = $db->insert($fileData);
            print_r('Image resized and stored.');

            die();
        }
    }
    
    public function add_post()
    {
        date_default_timezone_set('Canada/Central');
        extract($_FILES);
        extract($_POST);
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        $PostModel = model(PostModel::class);
        $db = db_connect();
        $user_id = $this->session->id;
        $sqluser = "SELECT * FROM users Where user_id='".$user_id."'";
        $queryuser = $db->query($sqluser);
        $result = $queryuser->getRow();
        $username = $result->username;
        $folder_name1 = str_replace('.','_',$username);
        if(isset($group_id))
        {
            $folder_name =  'imgs/group' .$group_id . '/';
        }
        else
        {
            if (!file_exists('imgs/'.$folder_name1)) {
                mkdir('imgs/'.$folder_name1, 0777, true);
            }
            $folder_name =  'imgs/'.$folder_name1 . '/';
        }
        $content = '';
        $result = '';
        $post_imgpath = '';
        $post_imgpath1 = '';
        $last_post_id = '';
        $result = '';
        $typography = '';
        $content = '';
        $link = '';
        $post_imgpath_mlt = '';
        $files = array();
        $vimeo_res = array();
        $imag_con = '';
        $files = $this->request->getFiles();
        $hasUpload = false;
        if (isset($files['post_img']) && is_array($files['post_img'])) {
            foreach ($files['post_img'] as $checkFile) {
                if ($checkFile->isValid() && $checkFile->getSize() > 0) {
                    $hasUpload = true;
                    break;
                }
            }
        }
        if(((isset($post_content) && $post_content != '') || $hasUpload) && isset($files) && !empty($files))
        {
            if (!isset($post_content)) {
                $post_content = '';
            }
            $imag_con = '';
            foreach($files['post_img'] as $imgs)
            {   
                $x_file = $imgs;
                $imgName = time().$x_file->getRandomName();
                $type = strtolower(pathinfo($imgName, PATHINFO_EXTENSION));
                
                if($imgs->isValid() && ! $imgs->hasMoved())
                {
                    $imageName = $imgs->getRandomName();
                    if($imgs->move('post_pic/',$imageName))
                    {
                        $post_imgpath .= 'post_pic/' . $imageName . ',';
                    }
                }
                $imag_con = 'image content';
            }
            
            if(!empty($post_imgpath_mlt))
            {
                $post_imgpath1 = rtrim($post_imgpath_mlt, ',');
            }

            $typography = \Config\Services::typography();
            $content = $typography->autoTypography($post_content);
            $date = date('Y-m-d H:i:s');
            
            if($imag_con == 'image content')
            {
                $post_imgpath1 = rtrim($post_imgpath, ',');
                
                
                $sql = "INSERT INTO `posts`(`user_id`,`post_img`,`post_content`) VALUES ('".$user_id."','". $post_imgpath1."','".$content."')";

            }
            elseif(isset($group_id))
            {
                if(isset($vimeo_res))
                {
                    $sql = "INSERT INTO `posts`(`user_id`,`post_img`,`post_content`,`post_type`,`group_id`,`video_id`) VALUES ('".$user_id."','". $post_imgpath1."','".$content."','groups','". $group_id."','".$vimeo_res."')";
                }
                else
                {
                    $sql = "INSERT INTO `posts`(`user_id`,`post_img`,`post_content`,`post_type`,`group_id`,`post_added`) VALUES ('".$user_id."','". $post_imgpath1."','".$content."','groups','".$group_id."','".$date."')";
                }
            }
            else
            {
                if(isset($vimeo_res))
                {
                    $sql = "INSERT INTO `posts`(`user_id`,`post_img`,`post_content`,`video_id`) VALUES ('".$user_id."','". $post_imgpath1."','".$content."','".$vimeo_res."')";
                    //echo $sql; die;
                }
                else
                {
                    $sql = "INSERT INTO `posts`(`user_id`,`post_img`,`post_content`,`post_added`) VALUES ('".$user_id."','". $post_imgpath1."','".$content."','".$date."')";
                }
            }
            
        
            
            $queryPost = $db->query($sql);
            $last_post_id = $db->insertID();


            /*move video on vimeo in folder*/
            $sql_vimeo = "SELECT * FROM `posts` WHERE post_id='".$last_post_id."'";
            $query_viemo = $db->query($sql_vimeo);
            $result_result = $query_viemo->getRow();
            
            if($result_result && !empty($result_result->video_id))
            {
                $exp = explode(',',$result_result->video_id);
                $video_file_del = explode(',',$result_result->post_img);
                
                //print_r($exp); die;

                $expCon = count($exp);
                
                for($i=0;$i<$expCon;$i++)
                {
                    $ch = curl_init();

                    //echo "aa";
                    //echo $exp[$i]; die;
                    
                    $link = 'https://api.vimeo.com/me/projects/21483889/videos/'.$exp[$i];
                
                    curl_setopt($ch, CURLOPT_URL, $link);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
                    curl_setopt($ch, CURLOPT_TIMEOUT, 8);
                    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
                    
                    $headers = array();
                    $headers[] = 'Authorization: Bearer ed5eb6f3535f39bd497dbe0961668349';
                    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                    
                    $result_api = curl_exec($ch);
                    if (curl_errno($ch)) {
                        echo 'Error:' . curl_error($ch);
                    }
                    curl_close($ch);
                    
                    
                    /*delete file from folder*/
                    $extension = strrchr($video_file_del[$i], '.');
                    if(isset($video_file_del[$i]) && $extension == ".mp4")
                    {
                        unlink($video_file_del[$i]);

                        $img_link = str_replace($result_result->post_img,$video_file_del[$i],"");

                        $update_posts = "UPDATE `posts` SET post_img='".$img_link."' WHERE post_id='".$result_result->post_id."'";

                        $posts_query = $db->query($update_posts);
                    }
                    /*delete file from folder*/
                    
                    
                    
                    //echo $update_posts; die;
                }
            }
            /*move video on vimeo in folder*/

        }
        elseif(isset($post_content) && $post_content != '')
        {
            $typography = \Config\Services::typography();
            $newStr = preg_replace('!(http|ftp|scp)(s)?:\/\/[a-zA-Z0-9.?&_/-]+!', '<u style="color:blue"><a href=\"\\0\">\\0</a></u>',$post_content);
            $content1 = $typography->autoTypography($post_content);
            $content = str_replace($post_content,$newStr, $content1);
            if(isset($group_id))
            {
                $sql = "INSERT INTO `posts`(`user_id`,`post_content`,`post_type`,`group_id`) VALUES ('".$user_id."','".$content."','groups','".$group_id."')";
            }
            else
            {
                $sql = "INSERT INTO `posts`(`user_id`,`post_content`) VALUES ('".$user_id."','".$content."')";
            }
            $queryPost = $db->query($sql);
            $last_post_id = $db->insertID();
            $frndlist = "SELECT * FROM users INNER JOIN friend_request ON users.user_id=friend_request.request_by OR users.user_id=friend_request.request_to Where friend_request.request_status='1' AND users.user_id!='".$user_id."' AND (friend_request.request_to='".$user_id."' OR friend_request.request_by='".$user_id."') ORDER BY logout_time<last_logi DESC";
            $queryList = $db->query($frndlist);
            $result = $queryList->getResult();
            if(isset($group_id))
            {
                $group = "SELECT * FROM `groups` WHERE group_id='".$group_id."'";
                $querygroup = $db->query($group);
                $group_detail = $querygroup->getRow();
                $sqls = "INSERT INTO `notification`(`sender_id`,`user_id`,`type_of_notification`) VALUES ('".$user_id."','".$group_detail->group_admin."','Group Post')";
                $queryPosts = $db->query($sqls);
            }
            elseif(isset($event_id))
            {
                foreach($result as $val)
                {
                    $sql = "INSERT INTO `notification`(`sender_id`,`user_id`,`type_of_notification`,`event_id`) VALUES ('".$user_id."','".$val->user_id."','Event Share','".$event_id."')";
                    $queryPost = $db->query($sql);
                }
            }
            else
            {
                foreach($result as $val)
                {
                    $sql = "INSERT INTO `notification`(`sender_id`,`user_id`,`type_of_notification`) VALUES ('".$user_id."','".$val->user_id."','Post')";
                    $queryPost = $db->query($sql);
                }
            }

        }
        elseif(isset($files))
        {
            foreach($files['post_img'] as $imgs)
            {
                $x_file = $imgs;
                $imgName = time().$x_file->getRandomName();
                $type =  substr($imgName, strpos($imgName,".") + 1);
                if($type=='mp4')
                {
                    if($imgs->isValid() && ! $imgs->hasMoved())
                    {
                        $imageName = $imgs->getRandomName();

                        if($imgs->move(WRITEPATH . '/uploads/',$imageName))
                        {
                            $post_imgpath =  WRITEPATH . 'uploads/' . $imageName;
                            $result_vimeo = $this->vimeoService->uploadVideo($post_imgpath);
                            $vimeo_result[] = $result_vimeo;

                            $post_imgpath_mlt .= $post_imgpath .',';
                            /*vimeo id*/
                            $vimeo_res1 =  str_replace("https://vimeo.com/", "",$vimeo_result);
                            $vimeo_res = implode(',',$vimeo_res1);
                            /*vimeo id*/
                        }
                    }
                }
                else
                {   
                    $imgInfo = getimagesize($imgs);
                    // $imgName = time().$x_file->getRandomName();
                   
                    $image = \Config\Services::image()
                          ->withFile($x_file)
                          ->fit($imgInfo[0], $imgInfo[1], 'center')
                          ->resize($imgInfo[0], 600, true, 'height')
                          ->save(FCPATH .'/'.$folder_name.'/'.$imgName);
    
                    $x_file->move(WRITEPATH . 'uploads');
    
                    $fileData = [
                          'name' =>  $x_file->getName(),
                          'type'  => $x_file->getClientMimeType()
                    ];
                    $post_imgpath .= $folder_name.'/'.$imgName.',';
                }
            }

            if($post_imgpath_mlt != '')
            {
                $post_imgpath1 = rtrim($post_imgpath_mlt, ',');
            }
            else
            {
                $post_imgpath1 = rtrim($post_imgpath, ',');
                $imag_con = 'image content';
            }
            
            if($imag_con == 'image content')
            {
                $sql = "INSERT INTO `posts`(`user_id`,`post_img`) VALUES ('".$user_id."','". $post_imgpath1."')";
            }
            elseif(isset($group_id))
            {
                if(isset($vimeo_res))
                {
                    $sql = "INSERT INTO `posts`(`user_id`,`post_img`,`post_content`,`post_type`,`group_id`,`video_id`) VALUES ('".$user_id."','". $post_imgpath1."','','groups','". $group_id."','".$vimeo_res."')";
                }
                else
                {
                    $sql = "INSERT INTO `posts`(`user_id`,`post_img`,`post_content`,`post_type`,`group_id`) VALUES ('".$user_id."','". $post_imgpath1."','','groups','". $group_id."')";
                }
            }
            else
            {
                if(isset($vimeo_res))
                {
                    $sql = "INSERT INTO `posts`(`user_id`,`post_img`,`post_content`,`video_id`) VALUES ('".$user_id."','". $post_imgpath1."','','".$vimeo_res."')";
                }
                else
                {
                    $sql = "INSERT INTO `posts`(`user_id`,`post_img`,`post_content`) VALUES ('".$user_id."','". $post_imgpath1."','')";
                }
                
            }
            
            $queryPost = $db->query($sql);
            $last_post_id = $db->insertID();
        }


        /*move video on vimeo in folder*/
        $sql_vimeo = "SELECT * FROM `posts` WHERE post_id='".$last_post_id."'";
        $query_viemo = $db->query($sql_vimeo);
        $result_result = $query_viemo->getRow();
        
        if($result_result && !empty($result_result->video_id))
        {
            $exp = explode(',',$result_result->video_id);
            $video_file_del = explode(',',$result_result->post_img);
            $expCon = count($exp);
            
            for($i=0;$i<$expCon;$i++)
            {
                $ch = curl_init();
                
                $link = 'https://api.vimeo.com/me/projects/21483889/videos/'.$exp[$i];
            
                curl_setopt($ch, CURLOPT_URL, $link);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
                curl_setopt($ch, CURLOPT_TIMEOUT, 8);
                curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
                
                $headers = array();
                $headers[] = 'Authorization: Bearer ed5eb6f3535f39bd497dbe0961668349';
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                
                $result_api = curl_exec($ch);
                if (curl_errno($ch)) {
                    echo 'Error:' . curl_error($ch);
                }
                curl_close($ch);
                
                
                /*delete file from folder*/
                $extension = strrchr($video_file_del[$i], '.');
                if(isset($video_file_del[$i]) && $extension == ".mp4")
                {
                    unlink($video_file_del[$i]);

                    $img_link = str_replace($result_result->post_img,$video_file_del[$i],"");

                    $update_posts = "UPDATE `posts` SET post_img='".$img_link."' WHERE post_id='".$result_result->post_id."'";

                    $posts_query = $db->query($update_posts);
                }
            }
        }
        /*move video on vimeo in folder*/

        $post = "SELECT name,post_id,posts.user_id,post_img,post_content,post_added,profile_pic,username,video_id FROM posts INNER JOIN users ON posts.user_id=users.user_id AND post_id='".$last_post_id."' ORDER BY post_id DESC";

        $queryPost = $db->query($post);
        $result = $queryPost->getResult();
        if(!empty($queryPost))
        {
            $html_to_append= '';
            $img = '';
            $img1 = '';
            $ex = array();
            $coun = '';
            $date = '';
            $time = '';
            $date_show = '';
            $i = 0;
            $extension = '';
            foreach($result as $val)
            {
                $s = $val->post_added;
                $time=strtotime($s);
                $SECOND = 1;
                $MINUTE = 60 * $SECOND;
                $HOUR = 60 * $MINUTE;
                $DAY = 24 * $HOUR;
                $MONTH = 30 * $DAY;
                $before = time() - $time;
                if ($before <=0 && $before == 0)
                {
                    $date_show = $SECOND . " sec ago";
                }  
                if ($before > 0 && $before <=1 * $MINUTE)
                {
                    $date_show = $before . " sec ago";
                }
                if ($before > 1 && $before <= 2 * $MINUTE)
                {
                    $date_show = "1 min ago";
                }
                if ($before > 2 && $before < 45 * $MINUTE)
                {
                    $date_show = floor($before / 60) . " min ago";
                }
                if ($before > 45 * $MINUTE && $before < 90 * $MINUTE)
                {
                    $date_show = "1 hour ago";
                }
                if ($before > 90 * $MINUTE && $before < 24 * $HOUR)
                {
                    $date_show = floor($before / 60 / 60). " hour";
                }
                if ($before > 24 * $HOUR && $before < 48 * $HOUR)
                {
                    $date_show = "1 day ago";
                }
                if ($before > 48 * $HOUR && $before < 30 * $DAY)
                {
                    $date_show = floor($before / 60 / 60 / 24) . " day ago";
                }
                if ($before > 30 * $DAY && $before < 12 * $MONTH)
                {
                    $months = floor($before / 60 / 60 / 24 / 30);
                    $date_show = $months <= 1 ? "1 month" : $months . " month ago";
                }
                elseif($before > 12 * $MONTH)
                {
                    $years = floor  ($before / 60 / 60 / 24 / 30 / 12);
                    $date_show = $years <= 1 ? "1 year ago" : $years." years ago";
                }
                

                if($val->profile_pic == null)
                {
                    $img = base_url() . '/assets/images/user.jpg';
                }
                else
                {
                    $img = base_url().'/'.$val->profile_pic;
                }
                $ex = explode(',',$val->post_img);
                $coun = count($ex);
                $extension = strrchr($ex[0], '.');
                $videoExt = strtolower((string) $extension);

                if(in_array($videoExt, ['.mp4','.webm','.mov','.m4v','.ogg']))
                {
                    $imgg = base_url().'/'.$ex[0];
                    $img1 = '<div class="post-img"><div class="itanoh-video-card"><video src="'.$imgg.'" playsinline preload="metadata"></video><button type="button" class="itanoh-play" aria-label="Play"><i class="bi bi-play-fill itanoh-ico-play"></i><i class="bi bi-pause-fill itanoh-ico-pause"></i></button><span class="itanoh-duration">0:00</span><span class="itanoh-video-progress"><i></i></span></div></div>';
                }
                elseif(!empty($val->video_id))
                {
                    //print_r($val->video_id); die;
                    $exp = explode(',',$val->video_id);
                    $count_vimeo = count($exp);
                   
                    if($count_vimeo == 1)
                    {   
                        $img1 .= '<div class="post-img">';
                        $img1 .= '<iframe src="https://player.vimeo.com/video/'.$exp[0].'"
                                                frameborder="0" 
                                                allow="autoplay; fullscreen; picture-in-picture"
                                                title="YouTube video player"
                                                allowfullscreen
                                                style="background: #000;
                                                height: 220px;
                                                width: 100%;
                                                max-width: 350px;">
                                            </iframe>';
                        $img1 .= '</div>';
                    }
                    else
                    {
                        $img1 .= '<div class="post-img">';
                        for($i=0;$i<$count_vimeo;$i++)
                        {
                            if(isset($exp[$i]))
                            {
                                $img1 .= '<iframe src="https://player.vimeo.com/video/'.$exp[$i].'"
                                            frameborder="0" 
                                            allow="autoplay; fullscreen; picture-in-picture"
                                            title="YouTube video player"
                                            allowfullscreen
                                            style="background: #000;
                                            height: 220px;
                                            width: 100%;
                                            max-width: 350px;">
                                        </iframe>';
                            }
                        }
                        $img1 .= '</div>';
                    }
                }
                elseif($val->post_img != null && $extension != '.mp4' && $coun <= 1)
                {
                   
                    $imgg = base_url().'/'.$val->post_img;
                    $img1 = '<div class="post-img">
                                <img src="'.$imgg.'" alt="" class="img-fluid w-100">
                            </div>';
                }
                elseif($extension != '.mp4' && $coun >= 1)
                {
                    
                    $img1 .= '<div class="swiper swiper-post worksSlider"><div class="swiper-wrapper">';
                    for($i=0;$i<$coun;$i++)
                    {
                        if($extension == '.png' || $extension == '.jpg' || $extension == '.gif' || $extension == '.jpeg')
                        {
                            $imgg = base_url().'/'.$ex[$i];
                            $img1 .= '<div class="swiper-slide"><img src="'.$imgg.'" alt="" class="img-fluid w-100"></div>';
                        }
                    }
                    $img1 .= '</div><div class="swiper-pagination"></div></div>';
                }

                $link = htmlspecialchars_decode($val->post_content);
                if(strpos($link, "https://"))
                {
                    $link_text = html_entity_decode(strip_tags($val->post_content));
                    
                    $ch = curl_init(); 
                    curl_setopt($ch, CURLOPT_HEADER, 0); 
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1); 
                    curl_setopt($ch, CURLOPT_URL, $link_text); 
                    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1); 
                     
                    $data = curl_exec($ch); 
                    curl_close($ch); 
                     
                    // Load HTML to DOM object 
                    $dom = new DOMDocument(); 
                    @$dom->loadHTML($data); 
                     
                    // Parse DOM to get Title data 
                    $nodes = $dom->getElementsByTagName('title');

                    $title = $nodes->item(0)->nodeValue; 
                     
                    // Parse DOM to get meta data 
                    $metas = $dom->getElementsByTagName('meta');


                    $description = $keywords = ''; 
                    for($i=0; $i<$metas->length; $i++){ 
                        $meta = $metas->item($i); 

                        if($meta->getAttribute('property') == 'og:title'){ 
                            $title = $meta->getAttribute('content');
                        }

                        $sourceUrl = parse_url($link_text);
                       
                        if($meta->getAttribute('property') == 'og:image'){ 
                            $keywords = $meta->getAttribute('content');
                            
                            $p_content = '<p class="text-main"><a href="'.$link_text.'" target="_blank">'.$link_text.'</a></p>
                                            <div class="meta-links text-main">
                                            
                                                <a href="'.$link_text.'" target="_blank"><img src="'.$keywords.'" height="200" width="350">
                                            
                                            <div class="meta-texts text-main">
                                                    '.$title.'
                                                    <p>' .$sourceUrl = $sourceUrl['host'] . '</p>
                                            </div>
                                            </a>
                                            </div>';
                        }
                        elseif($meta->getAttribute('property') == 'image'){ 
                            $keywords = $meta->getAttribute('content');
                            
                            $p_content = $keywords;
                        }
                    }
                }
                else
                {
                    $p_content = htmlspecialchars_decode($val->post_content);
                }

                if($val->profile_pic == '')
                {
                    $userProfile = '<img src="'.base_url().'/assets/images/user.jpg" alt="" class="img-fluid">';
                }
                else
                {
                    $userProfile = '<img src="'.base_url().'/'.$val->profile_pic.'" alt="" class="img-fluid">';
                }

                $html_to_append .= '<div class="new-post posts-box">
                                <div class="post-header">
                                    <div class="d-flex profile">
                                        <div class="me-3">
                                            <div class="img1">
                                                <img src="'.$img.'" alt="" class="img-fluid">
                                            </div>
                                        </div>
                                        <div class="w-100">
                                            <h5 class="mb-1 fs-6">'.ucwords(strtolower($val->name)).'</h5>
                                            <p class="text-muted fs-12 mb-0 itanoh-post-meta">'.$date_show.' <span class="itanoh-public"><i class="bi bi-globe"></i> Public</span></p>
                                        </div>
                                        <div class="me-3">
                                            <div class="dropdown dropdown1">
                                                <button class="btn" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="bi bi-three-dots"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                                    <li>
                                                        <button class="dropdown-item" id="myBtn" data-bs-toggle="modal" data-bs-target="#myModal'.$val->post_id.'">Edit Post</button>
                                                    </li>
                                                    <li><button class="dropdown-item delete_post"value="'.$val->post_id.'">Delete Post</button></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="post-txt">
                                    <p class="text-muted"></p>
                                    '.$p_content.'</div>'.$img1.'
                                <div class="itanoh-post-foot">
                                    <div class="itanoh-post-stats">
                                        <span class="itanoh-reacts">
                                            <i class="bi bi-hand-thumbs-up-fill itanoh-r-like"></i>
                                            <i class="bi bi-heart-fill itanoh-r-love"></i>
                                            <i class="bi bi-emoji-smile-fill itanoh-r-wow"></i>
                                            <span id="text_black'.$val->post_id.'">0</span>
                                        </span>
                                        <button type="button" class="itanoh-stat-comments showCommBox" id="showCommBox'.$val->post_id.'count">
                                            <span id="text_comment'.$val->post_id.'">0</span> Comments
                                        </button>
                                    </div>
                                    <div class="itanoh-post-actions">
                                        <button class="itanoh-action like_clic" id="like_id'.$val->post_id.'" value="'.$val->post_id.'" type="group">
                                            <i class="bi bi-heart"></i> Like
                                        </button>
                                        <button type="button" class="itanoh-action showCommBox" id="showCommBox'.$val->post_id.'">
                                            <i class="bi bi-chat"></i> Comment
                                        </button>
                                        <button type="button" class="itanoh-action">
                                            <i class="bi bi-send"></i> Share
                                        </button>
                                    </div>
                                    <div id="show_comm_box'.$val->post_id.'"></div>
                                    <div id="show_comm'.$val->post_id.'" class="d-none"></div>
                                </div>
                            </div>';
            }

            

            echo $html_to_append; die;
        }
    }

    public function load_more_post()
    {
        $limit = 4; 
        $session = session();
        $user_id = $this->session->id;
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        $db = db_connect();
        $sqluser = "SELECT * FROM users Where user_id='".$user_id."'";
        $queryuser = $db->query($sqluser);
        $data['user_detail'] = $queryuser->getRow();
        extract($_GET);

        $page = $limit * $this->request->getVar('page');
        $data['post'] = $this->fetchpostData($limit,$page);
        $data['user_id'] = $user_id;
        foreach($data['post'] as $post)
        {
            $post_id = $post->p_id;
            $group_id = $post->g_id;
            $event_id = $post->e_id;
            $video_id = $post->v_id;
            $u_id = $post->u_id;
            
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

            if(isset($post->v_id) && $post->v_id!="")
            {
                $sq = "SELECT * FROM video WHERE id ='".$video_id."'";
                $que = $db->query($sq);
                $res = $que->getRow();
                if(!empty($res))
                {
                    $post->video = $res;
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

        return view('load_more_page_post', $data);
    }
    
    function submit_report()
    {
        extract($_POST);
        $db = db_connect();
        // echo $postId;
        $session = session();
        $report_by = $this->session->id;
        $date = date('Y-m-d');
        $sql = "INSERT INTO `reported_post`(`postId`,`reported_by`,`report_date`,`reason`) VALUES ('".$postId."','".$report_by."','".$date."','".$reason."')";
        $queryPost = $db->query($sql);
        echo "1";
    }
    
    function load_more_profile_post()
    {
        extract($_GET);
        $limit = 5; 
        $user_id = $profile_id;
        $db = db_connect();
        $sqluser = "SELECT * FROM users Where user_id='".$user_id."'";
        $queryuser = $db->query($sqluser);
        $data['user_detail'] = $queryuser->getRow();
        // extract($_GET);
        $session = session();
        $data['login_user_id'] = $this->session->id;
        $page = $limit * $this->request->getVar('page');
        $data['post'] = $this->fetchprofilepostData($user_id,$limit,$page);
        $data['user_id'] = $user_id;
        if(isset($data['post']) && !empty($data['post']))
        {
            foreach($data['post'] as $post)
            {
                $post_id = $post->p_id;
                $group_id = $post->g_id;
                $event_id = $post->e_id;
                $video_id = $post->v_id;
                $u_id = $post->u_id;
                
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
    
                if(isset($post->v_id) && $post->v_id!="")
                {
                    $sq = "SELECT * FROM video WHERE id ='".$video_id."'";
                    $que = $db->query($sq);
                    $res = $que->getRow();
                    if(!empty($res))
                    {
                        $post->video = $res;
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
                elseif($u_id==$data['login_user_id'])
                {
                    $post->editor="yes";
                }
            }  
        }
        return view('load_more_page_post', $data);
    }
    
    function fetchprofilepostData($user_id,$limit,$offset = '')
    {
        $user_id = $user_id;
        $db = db_connect();
        $post = "SELECT posts.video_id as v_id,posts.post_id as p_id,posts.event_id as e_id,posts.group_id as g_id ,users.user_id as u_id ,posts.post_content as p_content ,posts.post_added as p_added,users.name as u_name,users.username as u_username,users.profile_pic as u_profile,post_like.val as l_val,posts.post_img as p_img,post_like.user_id as like_user_id,post_like.post_id as like_post_id,posts.user_id as p_u_id,SUM(post_like.val) as count_l_id FROM posts INNER JOIN users ON posts.user_id=users.user_id LEFT JOIN post_like ON posts.post_id=post_like.post_id WHERE posts.user_id=$user_id GROUP BY posts.post_id ORDER BY posts.post_id DESC LIMIT $limit OFFSET $offset";
        $frndquery1 = $db->query($post);
        return $frndquery1->getResult();
    
    }

    function fetchpostData($limit, $offset = ''){
        $session = session();
        $user_id = $this->session->id;
        $db = db_connect();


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
            }
        }

        if(!empty($ids))
        {
            $idsImplode = implode(',',$ids);
            $post = "SELECT posts.video_id as v_id,posts.post_id as p_id,posts.event_id as e_id,posts.group_id as g_id ,users.user_id as u_id ,posts.post_content as p_content ,posts.post_added as p_added,users.name as u_name,users.username as u_username,users.profile_pic u_profile,post_like.val as l_val,posts.post_img as p_img,post_like.user_id as like_user_id,post_like.post_id as like_post_id,posts.user_id as p_u_id,SUM(post_like.val) as count_l_id FROM posts INNER JOIN users ON posts.user_id=users.user_id LEFT JOIN post_like ON posts.post_id=post_like.post_id WHERE posts.user_id IN ({$idsImplode}) GROUP BY posts.post_id ORDER BY posts.post_id DESC LIMIT $limit OFFSET $offset";
           
            $frndquery1 = $db->query($post);
            return $frndquery1->getResult();
        }
    }

    public function add_like()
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
        $like_id = $like_val;
        $sqlCheck = "SELECT * FROM post_like WHERE post_id='".$like_id."' AND user_id='".$user_id."'";
        $query = $db->query($sqlCheck);
        $count = $query->getNumRows();
        if($count == 1)
        {
            $resultlike = $query->getResult();
            foreach($resultlike as $like)
            {
                if($like->val == 1)
                {
                    $sql ="UPDATE post_like SET val = '0' WHERE post_id='".$like_id."' AND user_id='". $user_id."'";
                    $queryLike = $db->query($sql);
                    if(!empty($queryLike))
                    {
                        $sql = "SELECT * FROM posts WHERE post_id='".$like_id."'";
                        $query = $db->query($sql);
                        $result = $query->getResult();
                        echo "0"; die;
                    }
                }
                elseif($like->val == 0)
                {
                    $sql ="UPDATE post_like SET val = '1' WHERE post_id='".$like_id."' AND user_id='". $user_id."'";
                    $queryLike = $db->query($sql);
                    if(!empty($queryLike))
                    {
                        $sql = "SELECT * FROM posts WHERE post_id='".$like_id."'";
                        $query = $db->query($sql);
                        $result = $query->getRow();
                        $sql = "INSERT INTO `notification`(`sender_id`,`user_id`,`type_of_notification`,`flash`) VALUES ('".$user_id."','".$result->user_id."','Liked','1')";
                        $queryPost = $db->query($sql);
                        echo "1"; die;
                    }
                }
            }
        }
        else
        {
            $sql = "INSERT INTO `post_like`(`post_id`,`user_id`,`val`) VALUES ('".$like_id."','". $user_id."','1')";
            $queryLike = $db->query($sql);
            if(!empty($queryLike))
            {
                $sql = "SELECT * FROM posts WHERE post_id='".$like_id."'";
                $query = $db->query($sql);
                $result = $query->getRow();
                foreach($result as $val)
                {
                    $sql = "INSERT INTO `notification`(`sender_id`,`user_id`,`type_of_notification`,`flash`) VALUES ('".$user_id."','".$result->user_id."','Liked','1')";
                    $queryPost = $db->query($sql);
                }
                echo "1"; die;
            }
            else
            {
                echo "00"; die;
            } 
        }
    }

    public function delete_img()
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
        $sql = "SELECT * FROM posts WHERE post_id='".$ed_val."'";
        $query = $db->query($sql);
        if(!empty($query))
        {
            $result = $query->getRow();
            $img = $result->post_img;
            $imgarray = explode(',',$img);
            $ed_p_img1 = rtrim($ed_p_img,',');
           
            $replaced = str_replace($ed_p_img1,'',$img);
            $updatePost = "UPDATE posts SET post_img='".$replaced."' WHERE post_id='".$ed_val."'";
            $query = $db->query($updatePost);
            if(!empty($query))
            {
                $sql1 = "SELECT * FROM posts WHERE post_id='".$ed_val."'";
                $query1 = $db->query($sql1);
                $row = $query1->getRow();
                if($row->post_img=="" && $row->post_content=="")
                {
                    $sql2 = "DELETE FROM posts WHERE post_id='".$ed_val."'";
                    $query2 = $db->query($sql2);
                }
                echo "1";
            }
            else
            {
                echo "0";
            }
        }
    }

    public function edit_group_post()
    {
        extract($_FILES);
        extract($_POST);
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

        $sqlpost = "SELECT * FROM posts Where post_id='".$ed_p_id."'";
        $querypost = $db->query($sqlpost);
        $postresult = $querypost->getRow();
        $postImages = $postresult->post_img;
        $img_array = explode(',',$postImages);
        if($postresult->group_id!="")
        {
            $group_id = $postresult->group_id;
            $folder_name =  'imgs/group'.$postresult->group_id.'/';
        }
        else
        {
            $folder_name1 = str_replace('.','_',$username);
            $folder_name =  'imgs/'.$folder_name1 . '/';
        }
       
        
        $content = '';
        $imageName = '';
        $post_imgpath = '';
        $post_imgpath1 = '';
        $typography = '';
        $i = '';
        if(isset($post_content) && $post_content != '' && isset($post_img1) && $post_img1  == 'image_not_selected')
        {
            $typography = \Config\Services::typography();
            $newStr = preg_replace('!(http|ftp|scp)(s)?:\/\/[a-zA-Z0-9.?&_/-]+!', '<u style="color:blue"><a href=\"\\0\">\\0</a></u>',$post_content);
            $content1 = $typography->autoTypography($post_content);
            $content = str_replace($post_content,$newStr, $content1);
            $sql = "UPDATE posts SET post_content='".$content."' WHERE post_id='".$ed_p_id."'";
            $queryPost = $db->query($sql);
            if(isset($group_id))
            {
                return redirect()->to(base_url().'/group-info/'.$group_id);
            }
            else
            {
                return redirect()->to(base_url().'/home');
            }
        }
        elseif($image_selected == 'image_selected' && isset($image_selected))
        {

            $files = $this->request->getFiles();
            foreach($files['post_img'] as $imgs)
            {            
                if($imgs->isValid() && ! $imgs->hasMoved())
                {
                    $imageName = $imgs->getRandomName();
                    if($imgs->move($folder_name,$imageName))
                    {
                        $img = $folder_name . $imageName;
                        array_push($img_array, $img);
                        $post_imgpath .= $folder_name . $imageName . ',';
                    }
                }
            }
            $post_imgpath1 = rtrim($post_imgpath, ',');
            $typography = \Config\Services::typography();
            $content = $typography->autoTypography($post_content);
            $imgs = implode(',',$img_array);
            $sql = "UPDATE posts SET post_content='".$content."',post_img='".$imgs."' WHERE post_id='".$ed_p_id."'";
            $queryPost = $db->query($sql);
           
        }
        $sqlpost1 = "SELECT * FROM posts Where post_id='".$ed_p_id."'";
        $querypost1 = $db->query($sqlpost1);
        $postresult1 = $querypost1->getRow();
        if($postresult1->post_img =="" && $postresult1->post_content =="")
        {
            $sql2 = "DELETE FROM posts WHERE post_id='".$ed_p_id."'";
            $querypost2 = $db->query($sql2);
        }
        if(isset($group_id))
        {
            return redirect()->to(base_url().'/group-info/'.$group_id);
        }
        else
        {
            return redirect()->to(base_url().'/home');
        }
        
    }

    public function edit_post()
    {

        extract($_FILES);

        extract($_POST);



        //print_r($_POST); die;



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



        $typography = '';

        $content = '';

        $imageName = '';

        $post_imgpath = '';

        $post_imgpath1 = '';

        $img1 = '';



        $html_to_append= '';

        $img = '';

        $img1 = '';

        $ex = array();

        $coun = '';

        $date = '';

        $time = '';

        $date_show = '';

        $i = '';

        //$files = array();



        if(isset($post_content) && $post_content != '' && isset($post_img1) && $post_img1  == 'image_not_selected')

        {

            $typography = \Config\Services::typography();

            

            $newStr = preg_replace('!(http|ftp|scp)(s)?:\/\/[a-zA-Z0-9.?&_/-]+!', '<u style="color:blue"><a href=\"\\0\">\\0</a></u>',$post_content);



            

            $content1 = $typography->autoTypography($post_content);



            $content = str_replace($post_content,$newStr, $content1);



            $sql = "UPDATE posts SET post_content='".$content."' WHERE post_id='".$ed_id."'";

            $queryPost = $db->query($sql);

            if(!empty($queryPost))

            {

                echo $content;

            }

            else

            {

                echo "0";

            }

        }

        elseif($image_selected == 'image_selected' && isset($image_selected))

        {

            //echo "fs-12"; die;

            $files = $this->request->getFiles();



            foreach($files['post_img'] as $imgs)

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



            $typography = '';

            $content = '';

            $date = '';

            $date_show = '';

            $time = '';

            $img = '';



            $typography = \Config\Services::typography();

            $content = $typography->autoTypography($post_content);



            $sql = "UPDATE posts SET post_content='".$content."',post_img='".$post_imgpath1."' WHERE post_id='".$ed_p_id."'";

            $queryPost = $db->query($sql);



            if(!empty($queryPost))

            {

                $sql = "SELECT * FROM posts INNER JOIN users ON posts.user_id=users.user_id WHERE post_id='".$ed_p_id."'";



                //echo $sql; die;

                $queryPost = $db->query($sql);

                $result = $queryPost->getResult();



                $html_to_append= '';

                $img1 = '';

                $extension = array();

                $i = '';

                foreach($result as $val)

                {

                    /*$date = $val->post_added;

                    $time = strtotime($date);

                    $date_show =  date("d", strtotime($date)) . " " . date("F", strtotime($date)) . " at " . date('H:i', $time);*/



                    $s = $val->post_added;

                        

                        $time=strtotime($s);



                        $SECOND = 1;

                        $MINUTE = 60 * $SECOND;

                        $HOUR = 60 * $MINUTE;

                        $DAY = 24 * $HOUR;

                        $MONTH = 30 * $DAY;

                        $before = time() - $time;

                        

                        if ($before < 0 && $before == 0)

                        {

                            $date_show = "not yet";

                        }



                        if ($before < 1 * $MINUTE)

                        {

                            $date_show = ($before <5) ? " just now" : $before . " sec";

                        }



                        if ($before <= 2 * $MINUTE)

                        {

                            $date_show = "1 min";

                        }



                        if ($before < 45 * $MINUTE)

                        {

                            $date_show = floor($before / 60) . " min";

                        }



                        if ($before > 45 * $MINUTE && $before < 90 * $MINUTE)

                        {

                            $date_show = "1 hour";

                        }



                        if ($before > 90 * $MINUTE && $before < 24 * $HOUR)

                        {



                            $date_show = floor($before / 60 / 60). " hour";

                        }



                        if ($before > 24 * $HOUR && $before < 48 * $HOUR)

                        {

                            $date_show = "1 day";

                        }



                        if ($before > 48 * $HOUR && $before < 30 * $DAY)

                        {

                            $date_show = floor($before / 60 / 60 / 24) . " day";

                        }





                        if ($before > 30 * $DAY && $before < 12 * $MONTH)

                        {

                            $months = floor($before / 60 / 60 / 24 / 30);

                            $date_show = $months <= 1 ? "1 month" : $months . " month";

                        }

                        elseif($before > 12 * $MONTH)

                        {

                            $years = floor  ($before / 60 / 60 / 24 / 30 / 12);

                            $date_show = $years <= 1 ? "1 year ago" : $years." years";

                        }





                    if($val->profile_pic == null)

                    {

                        $img = base_url() . '/assets/images/user.jpg';

                    }

                    else

                    {

                        $img = $val->profile_pic;

                    }

                    /************checked**********/



                    $ex = explode(',',$val->post_img);

                    $coun = count($ex);

                    $extension = strrchr($ex[0], '.');

                    
                    if($val->post_img == null)

                    {}

                    if($coun == 1 && $extension != '.mp4')

                    {

                        $img1 = '<div class="post-img">

                                        <img src="'.$val->post_img.'" alt="" class="img-fluid w-100">

                                    </div>';

                    }

                    if($extension == '.mp4')

                    {

                        $img1 = '<div class="post-img"><video width="596" height="240" controls>

                                                                  <source src="'.$ex[$i].'" type="video/mp4">

                                                                </video></div>';

                    }

                    elseif($coun > 1)

                    {

                        $img1 .= '<div class="swiper swiper-post editSlider">

                                                            <div class="swiper-wrapper">';

                        ?>

                        

                        <?php

                        for($i=0;$i<$coun;$i++)

                        {

                            if($extension == '.png' || $extension == '.jpg' || $extension == '.gif' || $extension == '.jpeg')

                            {

                                $img1 .= '<div class="swiper-slide">

                                            <img src="'.$ex[$i].'" alt="" class="img-fluid w-100">

                                        </div>';

                            }

                        }

                        $img1 .= '</div>



                                                    <div class="swiper-pagination"></div>

                                                </div>';

                    }





                    $html_to_append .= '<div class="new-post">

                                    <div class="post-header">

                                        <div class="d-flex profile">

                                            <div class="me-3">

                                                <div class="img1">



                                                    <img src="'.$img.'" alt="" class="img-fluid">

                                                </div>

                                            </div>

                                            <div class="w-100">

                                                <h5 class="mb-1 fs-6">'.ucwords(strtolower($val->name)).'</h5>

                                                <p class="text-muted fs-12 mb-0">'.$date_show.'</p>

                                                <p>'.htmlspecialchars_decode($val->post_content).'</p>

                                            </div>

                                        </div>

                                    </div>



                                    '.$img1.'

                                    



                                    <div class="post-body">

                                        <div class="d-flex">

                                            <div class="me-3 w-50">

                                                <p class="mb-0 text-muted"><a href="#" class="link"><i class="fas fa-thumbs-up me-1"></i> Like</a> <span class="ms-1 text-black">( 0 )</span></p>

                                            </div>

                                            <div class="w-50 text-end">

                                                <p class="mb-0 text-muted"><a href="#" class="link"><i class="fas fa-share me-1"></i> Share</a></p>

                                            </div>

                                        </div>

                                    </div>

                                </div>';



                }

                echo $html_to_append; die;

            }

            else

            {

                echo "0";

            }

        }

            

    }

    public function add_comment()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $PostModel = model(PostModel::class);
        $db = db_connect();
        $user_id = $this->session->id;
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        extract($_POST);
        $sql = "SELECT * FROM posts WHERE post_id='".$post_commentid."'";
        $query = $db->query($sql);
        if(!empty($query))
        {   
            $row = $query->getRow();

            $sql = "INSERT INTO `post_comment`(`post_id`, `user_id`, `post_comment`) VALUES ('".$post_commentid."','".$user_id."','".$post_comment."')";
            $query = $db->query($sql);
            $last_post_id = $db->insertID();

            $sql = "SELECT * FROM post_comment INNER JOIN users ON post_comment.user_id=users.user_id WHERE id='".$last_post_id."'";
            $query = $db->query($sql);
            $result = $query->getResult();

            if ($user_id != $row->user_id) {
                $sql5 = "INSERT INTO `notification`(`sender_id`,`user_id`,`type_of_notification`,`flash`) VALUES ('".$user_id."','".$row->user_id."','Comment','1')";
                $queryPost5 = $db->query($sql5);
            }

            $html_to_append = ''; 
            $img = '';          
            foreach($result as $val)
            {
                $date = $val->comment_date;
                $date1 = strtotime($date);
                if($val->user_id == $user_id)
                {
                    $link = base_url() . '/profile';
                }
                else
                {
                    $link = base_url() . '/' . $val->u_username;
                }
                if($val->profile_pic == '' || ($val->profile_pic == null))
                {
                    $img = base_url() . '/assets/images/user.jpg';
                }
                else
                {
                    $img = base_url() . '/' . $val->profile_pic;
                }

                $html_to_append .= '<div class="d-flex mb-2">
                                <div class="img1 me-2">
                                    <a href="'.$link.'">
                                        <img src="'.$img.'" alt="" class="img-fluid">
                                    </a>
                                </div> 
                                <div class="w-100">
                                    <div class="comment-text">
                                        <a href="'.$link.'">
                                        <h5 class="mb-1 fs-6 fw-500">'.ucwords(strtolower($val->name)).'</h5>
                                        </a>
                                        <p class="text-muted fs-11 mb-1">
                                            '.date("d", strtotime($date)).'
                                            '.date("F", strtotime($date)).' at '. date('H:i', $date1) .'</p>
                                        <p class="mb-0">'.$val->post_comment.'</p>
                                    </div>
                                </div>
                            </div>';
            }
            echo $html_to_append; die;
        }
    }

    public function show_notification()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $PostModel = model(PostModel::class);
        $db = db_connect();
        $user_id = $this->session->id;
        $sql = "SELECT * FROM notification INNER JOIN users ON users.user_id=notification.sender_id WHERE notification.user_id='".$user_id."' GROUP BY notification_id ORDER BY notification_id DESC";
        $query = $db->query($sql);
        $sql1 = "SELECT * FROM notification WHERE user_id='".$user_id."' ORDER BY notification_id DESC";
        $query1 = $db->query($sql1);
        $result1 = $query1->getRow();
        $id = $result1->notification_id;
        $post = "SELECT * FROM notification WHERE user_id='".$user_id."' AND read_msg=0";
        $querypost = $db->query($post);
        $count = $querypost->getNumRows();
        $html_to_append = '';
        $html_to_append .= '<p class="mb-1 text-right text-main"><a class="mark_all" href="javascript:void(0);" onclick="read_all_notification('.$user_id.');"> Mark all as read </a></p><h5 class="mb-3">Notifications</h5>';
        
            $result = $query->getResult();
        if(!empty($result))
        {
            $i = 1;
            foreach($result as $val)
            {
                $date = $val->added;
                $date1 = strtotime($date);
                $id1 = $val->notification_id;
                $type_of_notification = $val->type_of_notification;
                if($val->read_msg == 1)
                {
                    $icon = '';
                }
                else
                {
                    $icon = '<i class="fa-solid fa-circle float-end live_msg"></i>';
                }
                if($val->profile_pic == null)
                {
                    $img = base_url() . '/assets/images/user.jpg';
                }
                else
                {
                    $img = base_url().'/'.$val->profile_pic;
                }
                if($type_of_notification == 'Invite')
                {
                    $group_id = $val->group_id;
                    $sql_group = "SELECT * FROM `groups` Where group_id='".$group_id."'";
                    $query_group = $db->query($sql_group);
                    $group = $query_group->getRow();
                    $html_to_append .= '<div class="myScroll"><a href="'.base_url().'/group-detail/'.$group_id.'" onclick="read_notification1('.$val->notification_id.');">
                    <div class="pages-box d-flex read_msg" >
                        <div class="me-2">
                            <img src="'.$img.'" class="img-fluid user" alt="">
                        </div>
                        <div class="w-100">
                            <h6 class="mb-0">'.ucwords(strtolower($val->name)).'<span> invited you to join the group </span> '.ucwords(strtolower($group->group_name)).' '.$icon.'</h6> 
                                <span class="text-muted fs-12">
                                '.date("d", strtotime($date)). " " . date("F", strtotime($date)) . " at " . date('H:i', $date1).'
                                </span>
                                </div>
                            </div></a></div>';
                }
                if($type_of_notification == 'New Group')
                {
                    $group_id = $val->group_id;
                    $sql_group = "SELECT * FROM `groups` Where group_id='".$group_id."'";
                    $query_group = $db->query($sql_group);
                    $group = $query_group->getRow();
                    $html_to_append .= '<div class="myScroll"><a href="javascript:void(0);" onclick="read_notification1('.$val->notification_id.');">
                    <div class="pages-box d-flex read_msg" >
                        <div class="me-2">
                            <img src="'.$img.'" class="img-fluid user" alt="">
                        </div>
                        <div class="w-100">
                            <h6 class="mb-0">Your friend '.ucwords(strtolower($val->name)).'<span> has created a group </span> '.ucwords(strtolower($group->group_name)).' Please visit '.$icon.'</h6> 
                             <span class="text-muted fs-12">
                            '.date("d", strtotime($date)). " " . date("F", strtotime($date)) . " at " . date('H:i', $date1).'
                            </span>
                        </div>
                    </div></a></div>';
                }
                if($type_of_notification == 'Post')
                {
                    $html_to_append .= '<div class="myScroll"><a href="javascript:void(0);" onclick="read_notification1('.$val->notification_id.');">
                    <div class="pages-box d-flex read_msg" >
                                <div class="me-2">
                                    <img src="'.$img.'" class="img-fluid user" alt="">
                                </div>
                                <div class="w-100">
                                    <h6 class="mb-0">'.ucwords(strtolower($val->name)).'<span> added a new post</span> '.$icon.'</h6> 
                                     <span class="text-muted fs-12">
                                    '.date("d", strtotime($date)). " " . date("F", strtotime($date)) . " at " . date('H:i', $date1).'
                                    </span>
                                </div>
                            </div></a></div>';
                }
                if($type_of_notification == 'Friend requests')
                {
                    $html_to_append .= '<div class="myScroll"><a href="javascript:void(0);" onclick="read_notification2('.$val->notification_id.');">
                    <div class="pages-box d-flex read_msg" >
                        <div class="me-2">
                            <img src="'.$img.'" class="img-fluid user" alt="">
                        </div>
                        <div class="w-100">
                            <h6 class="mb-0">'.ucwords(strtolower($val->name)).'<span> sent you a friend request</span> '.$icon.' </h6> 
                             <span class="text-muted fs-12">
                            '.date("d", strtotime($date)). " " . date("F", strtotime($date)) . " at " . date('H:i', $date1).'
                            </span>
                        </div>
                    </div></a></div>';
                }
                if($type_of_notification == 'Friend requests accept')
                {
                    $html_to_append .= '<div class="myScroll"><a href="javascript:void(0);" onclick="read_notification2('.$val->notification_id.');">
                    <div class="pages-box d-flex read_msg" >
                        <div class="me-2">
                            <img src="'.$img.'" class="img-fluid user" alt="">
                        </div>
                        <div class="w-100">
                            <h6 class="mb-0">'.ucwords(strtolower($val->name)).'<span> Accept your friend request</span> '.$icon.' </h6> 
                             <span class="text-muted fs-12">
                            '.date("d", strtotime($date)). " " . date("F", strtotime($date)) . " at " . date('H:i', $date1).'
                            </span>
                        </div>
                    </div></a></div>';
                }
                if($type_of_notification == 'Liked')
                {
                    $html_to_append .= '<div class="myScroll"><a href="javascript:void(0);" onclick="read_notification('.$val->notification_id.');">
                    <div class="pages-box d-flex read_msg" >
                                <div class="me-2">
                                    <img src="'.$img.'" class="img-fluid user" alt="">
                                </div>
                                <div class="w-100">
                                    <h6 class="mb-0">'.ucwords(strtolower($val->name)).'<span> likes your post</span> '.$icon.' </h6> 
                                     <span class="text-muted fs-12">
                                    '.date("d", strtotime($date)). " " . date("F", strtotime($date)) . " at " . date('H:i', $date1).'
                                    </span>
                                </div>
                            </div></a></div>';
                }
                if($type_of_notification == 'Event Share')
                {
                    $event_id = $val->event_id;
                    $sql_event="SELECT * FROM events Where id='".$event_id."'";
                    $query_event = $db->query($sql_event);
                    $event = $query_event->getRow();
                    $html_to_append .= '<div class="myScroll"><a href="javascript:void(0);" onclick="read_notification1('.$val->notification_id.');">
                    <div class="pages-box d-flex read_msg" >
                                <div class="me-2">
                                    <img src="'.$img.'" class="img-fluid user" alt="">
                                </div>
                                <div class="w-100">
                                    <h6 class="mb-0">'.ucwords(strtolower($val->name)).'<span> share an event </span></h6> 
                                     <span class="text-muted fs-12">

                                    '.date("d", strtotime($date)). " " . date("F", strtotime($date)) . " at " . date('H:i', $date1).'
                                    </span>
                                </div>
                            </div></a></div>';
                }
                if($type_of_notification == 'Video Share')
                {
                    $video_id = $val->video_id;
                    $sql_event = "SELECT * FROM video Where id='".$video_id."'";
                    $query_event = $db->query($sql_event);
                    $event = $query_event->getRow();
                    $html_to_append .= '<div class="myScroll"><a href="javascript:void(0);" onclick="read_notification1('.$val->notification_id.');">
                    <div class="pages-box d-flex read_msg" >
                                <div class="me-2">
                                    <img src="'.$img.'" class="img-fluid user" alt="">
                                </div>
                                <div class="w-100">
                                    <h6 class="mb-0">'.ucwords(strtolower($val->name)).'<span> share an video </span></h6> 
                                     <span class="text-muted fs-12">
                                    '.date("d", strtotime($date)). " " . date("F", strtotime($date)) . " at " . date('H:i', $date1).'
                                    </span>
                                </div>

                            </div></a></div>';
                }
                if($type_of_notification == 'Post Delete')
                {
                    $event_id = $val->event_id;
                    $html_to_append .= '<div class="myScroll"><a href="javascript:void(0);" onclick="read_notification1('.$val->notification_id.');">
                    <div class="pages-box d-flex read_msg" >
                                <div class="me-2">
                                    <img src="'.$img.'" class="img-fluid user" alt="">
                                </div>
                                <div class="w-100">
                                     <span class="text-muted fs-12">
                                    '.$val->reason.'
                                    </span>
                                </div>
                            </div></a></div>';
                }

                if($type_of_notification == 'Comment')
                {
                    
                    $html_to_append .= '<div class="myScroll"><a href="javascript:void(0);" onclick="read_notification1('.$val->notification_id.');">
                    <div class="pages-box d-flex read_msg" >
                                <div class="me-2">
                                    <img src="'.$img.'" class="img-fluid user" alt="">
                                </div>
                                <div class="w-100">
                                     <h6 class="mb-0">'.ucwords(strtolower($val->name)).'<span> has commented on your post </span></h6> 
                                     <span class="text-muted fs-12">
                                    '.date("d", strtotime($date)). " " . date("F", strtotime($date)) . " at " . date('H:i', $date1).'
                                    </span>
                                </div>
                            </div></a></div>';
                }
            }
            echo $html_to_append;
        }
        else
        {
            $html_to_append = '<div class="pages-box d-flex read_msg" >
                                <div class="w-100">
                                    <p>No Notifications!</p>
                                </div>
                            </div>';
            echo $html_to_append;
        }

    }

    public function message_read()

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



        $sql = "UPDATE notification SET read_msg=1 WHERE notification_id='".$id."'";

        $query = $db->query($sql);

        if(!empty($query))

        {

            echo "1";

        }

    }



    public function request_read()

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



        $sql = "UPDATE notification SET read_msg=1 WHERE notification_id='".$id."'";

        $query = $db->query($sql);



        $sql1 = "SELECT * FROM notification WHERE notification_id='".$id."'";

        $query1 = $db->query($sql1);

        $result1 = $query1->getRow();



        $sql2 = "SELECT * FROM users WHERE user_id='".$result1->sender_id."'";

        $query2 = $db->query($sql2);

        $result2 = $query2->getRow();

        

        if(!empty($query))

        {

            echo $result2->username;

        }

        else

        {

            echo "0";

        }

    }

    public function all_notification()

    {

        $session = session();

        if(!$session->get('isLoggedIn'))

        {

           return view('login');

        }

        $PostModel = model(PostModel::class);



        $db = db_connect();

        $user_id = $this->session->id;



        $sql1 = "SELECT * FROM notification WHERE user_id='".$user_id."'";

        $query1 = $db->query($sql1);

        $result1 = $query1->getRow();

    }

    public function read_all_notification()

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

        echo $id;

        if($user_id == $id)

        {

            echo $sql = "UPDATE notification SET read_msg='1' WHERE user_id='".$user_id."'";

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

    public function delete_post()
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

        $sql1 = "SELECT * FROM posts WHERE post_id='".$id."'";
        $query1 = $db->query($sql1);
        $row = $query1->getRow();
        $post_img =  $row->post_img;
        
        

        $sql = "DELETE FROM posts WHERE post_id='".$id."' AND user_id='".$user_id."'";

        $query = $db->query($sql);

        if(!empty($query))

        {
            if($post_img!="")
            {
                $p = FCPATH .$post_img;
                unlink($p);
            }
            echo $id;

        }

        else

        {

            echo "0";

        }

    }

    public function get_metadata()
    {
        extract($_GET);
        $link = $url ?? '';
    
        if (empty($link)) {
            echo "Invalid URL.";
            return;
        }
    
        // Extract HTML using cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_URL, $link);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
        $data = curl_exec($ch);
        curl_close($ch);
    
        if ($data === false) {
            echo "Failed to fetch the URL.";
            return;
        }
    
        // Load HTML into DOMDocument
        $dom = new DOMDocument();
        @$dom->loadHTML($data);
    
        // Title extraction
        $nodes = $dom->getElementsByTagName('title');
        $title = $nodes->item(0) ? $nodes->item(0)->nodeValue : '';
    
        // Meta extraction
        $metas = $dom->getElementsByTagName('meta');
        $description = $keywords = $image = '';
    
        for ($i = 0; $i < $metas->length; $i++) {
            $meta = $metas->item($i);
            if ($meta->getAttribute('name') === 'description') {
                $description = $meta->getAttribute('content');
            }
            if ($meta->getAttribute('property') === 'og:title') {
                $title = $meta->getAttribute('content');
            }
            if ($meta->getAttribute('name') === 'twitter:image' || $meta->getAttribute('property') === 'og:image') {
                $image = $meta->getAttribute('content');
            }
        }
    
        $sourceUrl = parse_url($link);
        $host = isset($sourceUrl['host']) ? $sourceUrl['host'] : '';
    
        // Generate HTML output
        $p_content = '<p class="text-main"><a href="' . htmlspecialchars($link, ENT_QUOTES, 'UTF-8') . '" target="_blank">' . htmlspecialchars($link, ENT_QUOTES, 'UTF-8') . '</a></p>';
        if ($image) {
            $p_content .= '
                <div class="meta-links text-main">
                    <a href="' . htmlspecialchars($link, ENT_QUOTES, 'UTF-8') . '" target="_blank">
                        <img src="' . htmlspecialchars($image, ENT_QUOTES, 'UTF-8') . '" height="200" width="350">
                        <div class="meta-texts text-main">
                            ' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '
                            <p>' . htmlspecialchars($host, ENT_QUOTES, 'UTF-8') . '</p>
                        </div>
                    </a>
                </div>';
        }
    
        echo $p_content;
    }


    public function test_img()
    {
        return view('test_img');
    }

    public function notify()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $user_id = $this->session->id;
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        $PostModel = model(PostModel::class);
        $db = db_connect();
        $msg = '';
        $type_of_notification = "";
        $sql = "SELECT * FROM notification INNER JOIN users ON users.user_id=notification.sender_id WHERE notification.user_id='".$user_id."' AND notification.flash='1' GROUP BY notification_id ORDER BY notification_id DESC";
        $query = $db->query($sql);
        $result = $query->getResult();
        $i = 1;
        if(!empty($result) && count($result)>0)
        {
            foreach($result as $val)
            {
                $date = $val->added;
                $date1 = strtotime($date);
                $id1 = $val->notification_id;
                $type_of_notification = $val->type_of_notification;

                $sql ="UPDATE notification SET flash='0' WHERE notification_id='".$id1."'";
                $queryLike = $db->query($sql);
               
                if($val->profile_pic == null)
                {
                    $img = base_url() . '/assets/images/user.jpg';
                }
                else
                {
                    $img = base_url().'/'.$val->profile_pic;
                }
                if($type_of_notification == 'Invite')
                {
                    $group_id = $val->group_id;
                    $sql_group = "SELECT * FROM `groups` Where group_id='".$group_id."'";
                    $query_group = $db->query($sql_group);
                    $group = $query_group->getRow();
                    $msg = ucwords(strtolower($val->name)).' invited you to join the group '.ucwords(strtolower($group->group_name));
                }
                if($type_of_notification == 'New Group')
                {
                    $group_id = $val->group_id;
                    $sql_group = "SELECT * FROM `groups` Where group_id='".$group_id."'";
                    $query_group = $db->query($sql_group);
                    $group = $query_group->getRow();
                    $msg = 'Your friend '.ucwords(strtolower($val->name)).' has created a group '.ucwords(strtolower($group->group_name));
                }
                if($type_of_notification == 'Post')
                {
                    $msg = ucwords(strtolower($val->name)).' added a new post';
                }
                if($type_of_notification == 'Friend requests')
                {
                    $msg = ucwords(strtolower($val->name)).' sent you a friend request';
                }
                if($type_of_notification == 'Liked')
                {
                    $msg = ucwords(strtolower($val->name)).' likes your post.';
                }
                if($type_of_notification == 'Event Share')
                {
                    $msg = ucwords(strtolower($val->name)).' share an event.';
                }
                if($type_of_notification == 'Video Share')
                {
                 
                    $msg = ucwords(strtolower($val->name)).' share an video.';
                }
                if($type_of_notification == 'Post Delete')
                {
                    $msg = $val->reason;
                }
                if($type_of_notification == 'Comment')
                {
                    $msg = 'Your friend '.ucwords(strtolower($val->name)).' has commented on your post.';
                }
            } 
        }
        $array = ['msg'=>$msg,'type'=>$type_of_notification];
        echo json_encode($array);
    }

}


?>