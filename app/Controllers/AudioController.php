<?php

namespace App\Controllers;

use App\Models\SignupModel;
use App\Models\CommentModel;
use Config\Services;

class AudioController extends BaseController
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
    public function audio_list()
    {

        $SignupModel = model(SignupModel::class);
        $db = db_connect();

        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
            die;
           return redirect('admin');
        }

        $audio_sql = "SELECT * FROM `audio`";
        $query = $db->query($audio_sql);
        $result = $query->getResult();

        $data['audio_list'] = $result;
        
        return view('admin/audio-list',$data);
    }
    public function add_audio()
    {
        return view('admin/add-audio');
    }
    public function save_audio()
    {
        $db = db_connect();

        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }

        extract($_FILES);
        extract($_POST);

        $file = $this->request->getFile('audio_file');

        $path = '';
        $filePath = '';

        if($file->isValid() && ! $file->hasMoved())
        {
            $audioName = $file->getRandomName();
            $path = $file->move('audio_file/',$audioName);
            $filePath = 'audio_file/'.$audioName;         
        }

        $file = $this->request->getFile('img');
        $image = \Config\Services::image();

        $img_path = '';
        $ImgPath = '';

        if($file->isValid() && ! $file->hasMoved())
        {
            $imageName = $file->getRandomName();
            $img_path = $file->move('audio_image/',$imageName);
            $ImgPath = 'audio_image/'.$imageName;         
        }

        $created_at = date('y-m-d H:i:s');

        $sql = "INSERT INTO `audio`(`name`, `audio`, `image`,`status`, `created_at`) VALUES ('".$title."','".$filePath."','".$ImgPath."','Active','".$created_at."')";
        $query = $db->query($sql);

        
        return redirect('admin/audio-list');
         
    }
    public function audio_detail($id)
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }

        $db = db_connect();

        $sql1 = "SELECT * FROM audio WHERE audio_id='".$id."'";

        $query1 = $db->query($sql1);

        $data['audio'] = $query1->getRow();

        if(!empty($data['audio']))
        {
            return view('admin/add-audio',$data);
        }
    }
    public function update_audio()
    {
        $db = db_connect();

        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }

        extract($_FILES);
        extract($_POST);

        $file = $this->request->getFile('audio_file');

        $path = '';
        $filePath = '';

        if($file->isValid() && ! $file->hasMoved())
        {
            $audioName = $file->getRandomName();
            $path = $file->move('audio_file/',$audioName);
            $filePath = 'audio_file/'.$audioName;         
        }

        $file = $this->request->getFile('img');
        $image = \Config\Services::image();

        $img_path = '';
        $ImgPath = '';

        if($file->isValid() && ! $file->hasMoved())
        {
            $imageName = $file->getRandomName();
            $img_path = $file->move('audio_image/',$imageName);
            $ImgPath = 'audio_image/'.$imageName;         
        }

        $created_at = date('y-m-d H:i:s');

        /*$sql = "INSERT INTO `audio`(`name`, `audio`, `image`,`status`, `created_at`) VALUES ('".$title."','".$filePath."','".$ImgPath."','Active','".$created_at."')";*/


        $sql = "UPDATE `audio` SET name='".$title."',audio='".$filePath."',image='".$ImgPath."' WHERE audio_id='".$id."'";

        $query = $db->query($sql);

        $audio_sql = "SELECT * FROM `audio`";
        $query = $db->query($audio_sql);
        $data['audio_list'] = $query->getResult();

        if(!empty($data['audio_list']))
        {
            return view('admin/audio-list',$data);
        }        
    }
    public function audio_status()
    {
        $db = db_connect();

        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }

        extract($_POST);

        $sql = "UPDATE `audio` SET status='".$status."' WHERE audio_id='".$audio_id."'";

        //echo $sql; die;
        $query = $db->query($sql);

        if(!empty($sql))
        {
            echo "1";
        }
    }
    public function audios()
    {
        $db = db_connect();

        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return redirect('login');
        }

        
        $PostModel = model(PostModel::class);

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
                $frndlist = "SELECT * FROM users INNER JOIN friend_request ON users.user_id=friend_request.request_by OR users.user_id=friend_request.request_to Where friend_request.request_status='".$request_status."' AND users.user_id!='".$user_id."' AND (friend_request.request_to='".$user_id."' OR friend_request.request_by='".$user_id."') ORDER BY logout_time<last_logi DESC";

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


        $audio_sql = "SELECT a.audio_id as audio_id,a.name as name,a.image as image,a.audio as audio, COALESCE(d.download_count, 0) AS download_count FROM audio a LEFT JOIN ( SELECT audio_id, COUNT(*) AS download_count FROM audio_download GROUP BY audio_id ) d ON a.audio_id = d.audio_id";
        $query = $db->query($audio_sql);
        $data['audio_list'] = $query->getResult();

        /*$audio_download = "SELECT a.name, a.audio, COALESCE(d.download_count, 0) AS download_count FROM audio a LEFT JOIN ( SELECT audio_id, COUNT(*) AS download_count FROM audio_download GROUP BY audio_id ) d ON a.audio_id = d.audio_id";

        $query = $db->query($audio_download);

        $data['audio_download'] = $query->getResult();*/

        /*echo "<pre>";
        print_r($data);
        echo "<br>";
        die;*/

        /*echo "<pre>";
        print_r($data1); die;*/

        if(!empty($data['audio_list']))
        {
            return view('audios',$data);
        } 
    }
    public function audio_download()
    {
        $db = db_connect();

        $session = session();
        $user_id = $this->session->id;
        extract($_GET);

        //print_r($_GET); 
        //die;

        $audio_sql = "SELECT * FROM `audio_download` WHERE audio_id='".$audio_id."' and user_id='".$user_id."'";
        $query = $db->query($audio_sql);
        $data = $query->getResult();

        $created_at = date('y-m-d H:i:s');

        if(count($data) <= 0)
        {
            $sql = "INSERT INTO `audio_download`(`user_id`, `audio_id`, `download_count`, `created_at`) VALUES ('".$user_id."','".$audio_id."','1','".$created_at."')";
            $query = $db->query($sql);
        }

        $audio_sql = "SELECT * FROM `audio_download` WHERE audio_id='".$audio_id."'";
        $query = $db->query($audio_sql);
        $data = $query->getResult();

        echo count($data);
    }
    public function delete_audio()
    {
        $db = db_connect();

        $session = session();
        $user_id = $this->session->id;
        extract($_GET);

        $audio_sql = "DELETE FROM `audio` WHERE audio_id='".$id."'";
        $query = $db->query($audio_sql);

        $audio_sql = "DELETE FROM `audio_download` WHERE audio_id='".$id."'";
        $query = $db->query($audio_sql);

        echo "1"; die;
    }
}