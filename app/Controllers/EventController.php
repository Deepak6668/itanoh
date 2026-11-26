<?php

namespace App\Controllers;

use App\Models\SignupModel;
use App\Models\ChatModel;
use App\Models\CommentModel;
use Config\Services;

class EventController extends BaseController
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

    public function events()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $sql = "SELECT * FROM events ORDER BY id DESC";
        $query = $db->query($sql);
        $data['result'] = $query->getResult();

        return view('admin/events',$data);
    }

    public function add_event()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        return view('admin/add-event');
    }

    public function save_event()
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


        $file = $this->request->getFile('img');
        $image = \Config\Services::image();

        $path = '';
        $filePath = '';

        if($file->isValid() && ! $file->hasMoved())
        {
            /*$imageName = $file->getRandomName();
            $path = $file->move('video_file/',$imageName);

            $filePath = 'video_file/'.$imageName; */  
            $path = 'video_file/';
            $x_file = $file;
            $imgInfo = getimagesize($file);
            $imgName = time().$x_file->getRandomName();
            $image = \Config\Services::image()
                  ->withFile($x_file)
                  ->fit($imgInfo[0], $imgInfo[1], 'center')
                  ->resize($imgInfo[0], 600, true, 'height')
                  ->save(FCPATH .'/'.$path.$imgName);

            $x_file->move(WRITEPATH . 'uploads');

            $fileData = [
                  'name' =>  $x_file->getName(),
                  'type'  => $x_file->getClientMimeType()
            ];
            $filePath = $path.$imgName;

        }

        $files = array();
        $files = $this->request->getFiles();

        $post_imgpath = '';
        $post_imgpath1 = '';
        $imgs = '';

        /*foreach($files['video_file'] as $imgs)
        {           
            if($imgs->isValid() && ! $imgs->hasMoved())
            {
                $imageName = $imgs->getRandomName();
                if($imgs->move('video_file/',$imageName))
                {
                    $post_imgpath .= 'video_file/' . $imageName;

                }
            }
        }*/
        // $post_imgpath1 = rtrim($post_imgpath, ',');
        $start_date = date('Y-m-d',strtotime($start_date));
        $end_date = date('Y-m-d',strtotime($end_date));
        $sql = "INSERT INTO `events`(`title`,`video`,`event_url`,`banner_img`,`description`,`start_date`,`end_date`,`added_date`,`location`) VALUES ('".$title."','".$post_imgpath."','".$event_url."','".$filePath."','','".$start_date."','".$end_date."','".date('Y-m-d')."','".$location."')";

        $query = $db->query($sql);
        $session->setFlashdata('success_message', 'Event Successfully Added.');

        return redirect('admin/events');
    }

    public function edit_event($id)
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $sql = "SELECT * FROM events WHERE id='".$id."'";
        $query = $db->query($sql);
        $data['video'] = $query->getRow();


        return view('admin/edit-event',$data);
    }

    public function update_event()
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

        $files = array();
        $files = $this->request->getFiles();

        $post_imgpath = '';
        $post_imgpath1 = '';
        $imgs = '';

        $path = '';
        $filePath = '';
        $start_date=date('Y-m-d',strtotime($start_date));
        $end_date=date('Y-m-d',strtotime($end_date));

        $file = $this->request->getFile('img');
        if($file->isValid() && ! $file->hasMoved())
        {
            $imageName = $file->getRandomName();
            $path = $file->move('video_file/',$imageName);

            $filePath = 'video_file/'.$imageName;            
        }

        /*foreach($files['video_file'] as $imgs)
        {           
            if($imgs->isValid() && ! $imgs->hasMoved())
            {
                $imageName = $imgs->getRandomName();
                if($imgs->move('video_file/',$imageName))
                {
                    $post_imgpath .= 'video_file/' . $imageName;

                }
            }
        }
        $post_imgpath1 = rtrim($post_imgpath, ',');*/
        $description ='';
        if($filePath != '')
        {
            $sql = "UPDATE `events` SET `title`='".$title."',`event_url`='".$event_url."',`banner_img`='".$filePath."',`description`='".$description."',`start_date`='".$start_date."',`end_date`='".$end_date."',`location`='".$location."' WHERE id='".$id."'";
            
            $query = $db->query($sql);
            
        }
        else
        {
            $sql = "UPDATE `events` SET `title`='".$title."',`event_url`='".$event_url."',`description`='".$description."',`start_date`='".$start_date."',`end_date`='".$end_date."',`location`='".$location."' WHERE id='".$id."'";
            $query = $db->query($sql);
        }
        $session->setFlashdata('success_message', 'Event Successfully Updated.');

        return redirect('admin/events');
    }
    public function delete_event()
    {
        extract($_GET);
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();



        $sql1 = "SELECT * FROM `events` WHERE id='".$id."'";
        $query1=$db->query($sql1);
        $row = $query1->getRow();

        $sql = "DELETE FROM `events` WHERE id='".$id."'";
        $query = $db->query($sql);

        $sql2 = "DELETE FROM `posts` WHERE event_id='".$id."'";
        $query2 = $db->query($sql2);

        if(file_exists($row->banner_img)){
            unlink($row->banner_img);
        }
        
        echo '1';
    }
}
?>