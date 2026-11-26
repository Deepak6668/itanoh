<?php



namespace App\Controllers;

use App\Models\SignupModel;

use CodeIgniter\HTTP\Response;

use CodeIgniter\Cookie\Cookie;

use Config\Services;



class StoryController extends BaseController

{

    protected $security;

    protected $SignupModel;

    protected $db;

    protected $config;

    public function __construct()

    {

        $SignupModel = model(SignupModel::class);

        $this->session = \Config\Services::session();

        $session = $this->session->start();

        $security = \Config\Services::security();

        $db = db_connect();

    }

    

    public function friend_list()

    {

        $session = session();

        $SignupModel = model(SignupModel::class);

        $db = db_connect();

        $user_id = $this->session->id;

        $sql = "SELECT * FROM friend_request Where request_by='".$user_id."' OR request_to='".$user_id."'";

        // die();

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

                    return $resultfrnd;

                }

            }

        }

    }



    public function create_story()
    {

        $session = session();

        if(!$session->get('isLoggedIn'))
        {

           return redirect()->route('login');

        }

        $SignupModel = model(SignupModel::class);

        $db = db_connect();

        $user_id = $this->session->id;

        $data['friend_list'] = $this->friend_list();

        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        return view('create-story',$data);

    }

    public function submit_text_story()
    {
        $content = $this->request->getPost('content');
        $bg = $this->request->getPost('background');
        $color = $this->request->getPost('color');
        $font = $this->request->getPost('font');
        $user_id = $this->request->getPost('user_id');

        $data = [
            'user_id'    => $user_id,
            'type'       => 'text',
            'content'    => $content,
            'bg_color'   => $bg,
            'font_style' => $font,
            'color'      =>$color,
            'created_at' => date('Y-m-d H:i:s'),
            'expires_at' => date('Y-m-d H:i:s',strtotime('+24 hours'))
        ];

        $storyModel = new \App\Models\StoryModel();
        $storyModel->insert($data);

        return $this->response->setJSON(['status' => 'success']);
    }

    public function add_story()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return redirect()->route('login');
        }
        $SignupModel = model(SignupModel::class);
        $db = db_connect();
        $user_id = $this->session->id;
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
        return view('add-story',$data);
    }

    /*public function submit_story()
    {
       // date_default_timezone_set('Canada/Central');
        extract($_FILES);
        extract($_POST);
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return redirect()->route('login');
        }
        $db = db_connect();
        $user_id = $this->session->id;
        $sqluser = "SELECT * FROM users Where user_id='".$user_id."'";
        $queryuser = $db->query($sqluser);
        $result = $queryuser->getRow();
        $username = $result->username;
        $folder_name1 = str_replace('.','_',$username);
        $folder_name =  'imgs/'.$folder_name1;
        $files = array();
        $date = date('Y-m-d H:i:s');
        $time = date('Y-m-d H:i:s', strtotime($date. ' + 1 days'));
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move($folder_name, $fileName);
            echo $imagePath = $folder_name.'/'. $fileName;
        } else {
            $imagePath = "";
        }
        if($imagePath!="")
        {
            $data = [
                'user_id'    => $user_id,
                'type'       => 'image',
                'content'    => $imagePath,
                'created_at' => date('Y-m-d H:i:s'),
                'expires_at' => date('Y-m-d H:i:s',strtotime('+24 hours'))
            ];

            $storyModel = new \App\Models\StoryModel();
            $storyModel->insert($data);
            $last_story_id = $storyModel->db->insertID();
        }
        else
        {
            echo "not";
        }
    }*/
    
    public function submit_story()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->route('login');
        }
        
        $uploadedFiles = $this->request->getFiles();
        $images = $uploadedFiles['images'];
        
        if (count($images) > 5) {
            return $this->response->setStatusCode(400)->setBody('Maximum 5 images allowed.');
        }

    
        $db = db_connect();
        $user_id = $session->get('id');
    
        // Get user folder
        $sqluser = "SELECT * FROM users WHERE user_id = ?";
        $queryuser = $db->query($sqluser, [$user_id]);
        $result = $queryuser->getRow();
    
        if (!$result) {
            return json_encode(['status' => 'error', 'message' => 'User not found']);
        }
    
        $username = $result->username;
        $folder_name = 'imgs/' . str_replace('.', '_', $username);
    
        // Make sure folder exists
        if (!is_dir($folder_name)) {
            mkdir($folder_name, 0777, true);
        }
    
        $storyModel = new \App\Models\StoryModel();
        $uploaded = 0;
    
        $files = $this->request->getFiles();
    
        if (isset($files['images']) && is_array($files['images'])) {
            foreach ($files['images'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $fileName = $file->getRandomName();
                    $file->move($folder_name, $fileName);
                    $imagePath = $folder_name . '/' . $fileName;
    
                    // Insert story record
                    $data = [
                        'user_id'    => $user_id,
                        'type'       => 'image',
                        'content'    => $imagePath,
                        'created_at' => date('Y-m-d H:i:s'),
                        'expires_at' => date('Y-m-d H:i:s', strtotime('+24 hours'))
                    ];
                    $storyModel->insert($data);
                    $uploaded++;
                }
            }
        }
    
        if ($uploaded > 0) {
            return json_encode(['status' => 'success', 'message' => "$uploaded image(s) uploaded."]);
        } else {
            return json_encode(['status' => 'error', 'message' => 'No valid images found.']);
        }
    }
    
    public function submit_video_story()
    {
        // helper(['form', 'url']);
        $video = $this->request->getFile('video_story');
        $user_id = $this->request->getPost('user_id');
        
        $db = db_connect();
        $sqluser = "SELECT * FROM users WHERE user_id = ?";
        $queryuser = $db->query($sqluser, [$user_id]);
        $result = $queryuser->getRow();
        if (!$result) {
            return json_encode(['status' => 'error', 'message' => 'User not found']);
        }
        $username = $result->username;
        $folder_name = 'imgs/' . str_replace('.', '_', $username);
    
        // Make sure folder exists
        if (!is_dir($folder_name)) {
            mkdir($folder_name, 0777, true);
        }
         $storyModel = new \App\Models\StoryModel();
        if ($video && $video->isValid()) {
            $fileName = $video->getRandomName();
            $video->move($folder_name, $fileName);
            $newName = $folder_name . '/' . $fileName;
            if ($this->request->getFile('video_thumb')) {
                $thumb = $this->request->getFile('video_thumb');
                if ($thumb->isValid() && !$thumb->hasMoved()) {
                    $thumbName = $thumb->getRandomName();
                    $thumb->move($folder_name,$thumbName);
                    $thumbnail=$folder_name. '/' .$thumbName;
                }
            }
            if(isset($thumbnail))
            {
                $data = [
                    'user_id'    => $user_id,
                    'type'       => 'video',
                    'content'    => $newName,
                    'thumbnail'  => $thumbnail,
                    'created_at' => date('Y-m-d H:i:s'),
                    'expires_at' => date('Y-m-d H:i:s', strtotime('+24 hours'))
                ];
            }
            else
            {
                $data = [
                    'user_id'    => $user_id,
                    'type'       => 'video',
                    'content'    => $newName,
                    'created_at' => date('Y-m-d H:i:s'),
                    'expires_at' => date('Y-m-d H:i:s', strtotime('+24 hours'))
                ];
            }
           
             $storyModel->insert($data);
            return json_encode(['status' => 'success', 'message' => "video uploaded."]);
        }
        return json_encode(['status' => 'error', 'message' => 'No valid video found.']);
    }

    
    // public function submit_video_story()
    // {
    //     helper(['form', 'url']);
    //     $video = $this->request->getFile('video_story');
    //     $user_id = $this->request->getPost('user_id');
    
    //     if ($video->isValid() && !$video->hasMoved()) {
            
    //         $fileName = $video->getRandomName();
    //         $file->move($folder_name, $fileName);
    //         $newName = $folder_name . '/' . $fileName;
    
    //         $data = [
    //             'user_id' => $user_id,
    //             'type' => 'video',
    //             'content' => $newName,
    //             'created_at' => date('Y-m-d H:i:s'),
    //             'expires_at' => date('Y-m-d H:i:s', strtotime('+24 hours'))
    //         ];
    //         $storyModel->insert($data);
    
    //         return $this->response->setJSON(['status' => 'success']);
    //     }
    
    //     return $this->response->setStatusCode(400)->setJSON(['error' => 'Upload failed']);
    // }



    function get_story()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return redirect()->route('login');
        }

        $user_id = (int) $this->session->id;
        session_write_close();

        $limit = 8;
        $offset = (int) ($this->request->getGet('offset') ?? 0);
        if ($offset < 0) {
            $offset = 0;
        }

        $db = db_connect();
        if ($offset === 0) {
            $this->delete_story();
        }

        $date = date('Y-m-d H:i:s');
        $dateSql = $db->escape($date);

        $uquery = $db->query("SELECT * FROM users WHERE user_id=".$user_id);
        $data['result'] = $uquery->getRow();
        $data['detail'] = [
            'user_id' => $user_id,
            'name' => $data['result']->name ?? '',
            'profile_pic' => $data['result']->profile_pic ?? null,
        ];
        $data['result']->story = [];
        $data['story_first'] = ($offset === 0);

        if ($offset === 0) {
            $own = $db->query("SELECT * FROM stories WHERE user_id=".$user_id." AND expires_at>".$dateSql." ORDER BY id ASC")->getResult();
            $data['result']->story = $own;
        }

        $idSql = "SELECT u.user_id
            FROM users u
            INNER JOIN stories s ON s.user_id = u.user_id AND s.expires_at > ".$dateSql."
            WHERE u.user_id IN (
                SELECT IF(fr.request_by = ".$user_id.", fr.request_to, fr.request_by)
                FROM friend_request fr
                WHERE fr.request_status = 1 AND (fr.request_by = ".$user_id." OR fr.request_to = ".$user_id.")
            )
            AND u.user_id != ".$user_id."
            GROUP BY u.user_id
            ORDER BY MAX(s.id) DESC
            LIMIT ".($limit + 1)." OFFSET ".$offset;
        $idRows = $db->query($idSql)->getResult();
        $more = count($idRows) > $limit;
        if ($more) {
            array_pop($idRows);
        }

        $friends = [];
        if (!empty($idRows)) {
            $ids = [];
            foreach ($idRows as $idRow) {
                $ids[] = (int) $idRow->user_id;
            }
            $idList = implode(',', $ids);
            $userRows = $db->query("SELECT user_id, name, profile_pic FROM users WHERE user_id IN (".$idList.")")->getResult();
            $storyRows = $db->query("SELECT * FROM stories WHERE user_id IN (".$idList.") AND expires_at > ".$dateSql." ORDER BY id ASC")->getResult();
            $byUser = [];
            foreach ($userRows as $userRow) {
                $byUser[(int) $userRow->user_id] = $userRow;
                $byUser[(int) $userRow->user_id]->story = [];
            }
            foreach ($storyRows as $storyRow) {
                $sid = (int) $storyRow->user_id;
                if (isset($byUser[$sid])) {
                    $byUser[$sid]->story[] = $storyRow;
                }
            }
            foreach ($ids as $fid) {
                if (isset($byUser[$fid]) && !empty($byUser[$fid]->story)) {
                    $friends[] = $byUser[$fid];
                }
            }
        }

        $data['friend_list'] = $friends;
        $data['story_more'] = $more ? 1 : 0;
        $data['story_next'] = $offset + count($friends);

        return view('get-story',$data);
    }
    

    function delete_story()
    {
        $db = db_connect();
        $date = date('Y-m-d H:i:s');
        $sql = "SELECT * FROM stories Where expires_at<'".$date."'";
        $query = $db->query($sql);
        $result = $query->getResult();
        if(!empty($result))
        {
            foreach($result as $res)
            {
                $story_id = $res->id;

                if($res->type=="image")
                {
                    $img_path = $res->content;

                    $full_path = FCPATH . '/' . $img_path;
                    if ($img_path && is_file($full_path)) {
                        unlink($full_path);
                    }
                }
                if($res->type=="video")
                {
                    $video_path = $res->content;
                    $thumbnail_path = $res->thumbnail;
                    $video_full_path = FCPATH . '/' . $video_path;
                    if ($video_path && is_file($video_full_path)) {
                        unlink($video_full_path);
                    }
                    $thumbnail_full_path = FCPATH . '/' . $thumbnail_path;
                    if ($thumbnail_path && is_file($thumbnail_full_path)) {
                        unlink($thumbnail_full_path);
                    }
                }

                $sql11 = "DELETE FROM story_viewer WHERE story_id='".$story_id."'";
                $query11 = $db->query($sql11);
            }
        }
        
        $sql12 = "DELETE FROM stories WHERE expires_at<'".$date."'";
        $query12 = $db->query($sql12);
        return true;
    }

    function view_story($id)
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
            return redirect()->route('login');
        }
        $db = db_connect();
        $date = date('Y-m-d H:i:s');
        $this->delete_story();
        $SignupModel = model(SignupModel::class);
        $user_id = $this->session->id;
        $usql1 = "SELECT * FROM users Where user_id='".$user_id."'";
        $uquery1 = $db->query($usql1); 
        $data['result'] = $uquery1->getRow();

        $usql = "SELECT * FROM users Where user_id='".$id."'";

        $uquery = $db->query($usql); 

        $data['row'] = $uquery->getRow();

        $sql = "SELECT * FROM story Where user_id='".$id."' AND end_time>'".$date."'";

        $query = $db->query($sql);

        $result = $query->getResult();

        $data['row']->story = $result; 

        if(!empty($result))

        {

            foreach($result as $res)

            {

                $story_id = $res->story_id;

                $viewsql = "SELECT * FROM story_viewer Where viewer_id='".$user_id."' AND story_id='".$story_id."'";

                $viewquery = $db->query($viewsql);

                $query_row = $viewquery->getRow();

                if(empty($query_row))

                {

                    $sql11 = "INSERT INTO `story_viewer`(`viewer_id`,`story_id`) VALUES ('".$user_id."','". $story_id."')";

                    $query11 = $db->query($sql11);

                }

            }

        }

        

        $data['friend_list'] = $this->friend_list();

        

        $sql = "SELECT * FROM stories Where user_id='".$user_id."' AND expires_at>'".$date."'";

        $query = $db->query($sql);

        $result = $query->getResult();

        $data['result']->story = $result;

        

        if(!empty($data['friend_list']))
        {
            foreach($data['friend_list'] as $friends)
            {
                $fid = $friends->user_id;
                $sql1 = "SELECT * FROM stories Where user_id='".$fid."' AND expires_at>'".$date."'";
                $query1 = $db->query($sql1);
                $result1 = $query1->getResult();
                $friends->story = $result1;
            }
        }

        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        return view('view-story',$data);

    }

    

    function story_view()
    {
        return view('story_view');
    }

    function storyDetail()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return redirect()->route('login');
        }
        extract($_GET);
        $db = db_connect();
        $date = date('Y-m-d H:i:s');
        $this->delete_story();
        $SignupModel = model(SignupModel::class);
        $user_id = $this->session->id;
        $usql1 = "SELECT * FROM users Where user_id='".$user_id."'";
        $uquery1 = $db->query($usql1); 
        $data['result'] = $uquery1->getRow();
        $usql = "SELECT * FROM users Where user_id='".$id."'";
        $uquery = $db->query($usql); 
        $data['row'] = $uquery->getRow();
        $sql = "SELECT * FROM stories Where user_id='".$id."' AND expires_at>'".$date."' ORDER BY created_at ASC";
        $query = $db->query($sql);
        $result = $query->getResult(); 
        if(!empty($result))
        {
            foreach($result as $res)
            {
                $story_id = $res->id;
                $added_by = $res->user_id;
                $type = $res->type;
                if($type=='text')
                {
                    $res->text_color = $this->getContrastingColor($res->bg_color);
                }
                if($added_by != $user_id)
                {
                    $viewsql = "SELECT * FROM story_viewer Where viewer_id='".$user_id."' AND story_id='".$story_id."'";

                    $viewquery = $db->query($viewsql);

                    $query_row = $viewquery->getRow();

                    if(empty($query_row))
                    {
                        $sql11 = "INSERT INTO `story_viewer`(`viewer_id`,`story_id`) VALUES ('".$user_id."','". $story_id."')";
                        $query11 = $db->query($sql11);
                    }
                }
                if($added_by == $user_id)
                {
                    $viewer_query = "SELECT * FROM story_viewer JOIN users ON story_viewer.viewer_id=users.User_ID WHERE `story_id`='". $story_id."'";
                    $viewer_query11 = $db->query($viewer_query);
                    $viewer_result = $viewer_query11->getResult();
                    $res->viewer = $viewer_result;
                }

            }

        }

        $data['row']->story = $result;
        return view('view-story',$data);
    }

    function getContrastingColor($hexColor) {
        $r = hexdec(substr($hexColor, 1, 2));
        $g = hexdec(substr($hexColor, 3, 2));
        $b = hexdec(substr($hexColor, 5, 2));
        $brightness = ($r * 299 + $g * 587 + $b * 114) / 1000;
        return ($brightness > 125) ? '#000000' : '#FFFFFF';
    }

    function deleteStoryById()
    {
        $db = db_connect();
        extract($_GET);

        $story_query="SELECT * FROM stories WHERE id='".$id."'";
        $query = $db->query($story_query);
        $row = $query->getRow();
        if($row->type=="image")
        {
            $img_path = $row->content;

            $full_path = FCPATH . '/' . $img_path;
            if (file_exists($full_path)) {
                unlink($full_path); // Deletes the image
            }
        }
        
        if($row->type=="video")
        {
            $video_path = $row->content;
            $thumbnail_path = $row->thumbnail;
            $video_full_path = FCPATH . '/' . $video_path;
            if (file_exists($video_full_path)) {
                unlink($video_full_path); // Deletes the video
            }
            $thumbnail_full_path = FCPATH . '/' . $thumbnail_path;
            if (file_exists($thumbnail_full_path)) {
                unlink($thumbnail_full_path); // Deletes the thumbnail
            }
        }
        
        $sql12 = "DELETE FROM story_viewer WHERE story_id='".$id."'";
        $query12 = $db->query($sql12);

        $sql11="DELETE FROM stories WHERE id='".$id."'";
        $query11 = $db->query($sql11);
        return true;
    }
}