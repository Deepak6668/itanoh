<?php



namespace App\Controllers;



use App\Models\PostModel;

use App\Models\CommentModel;

use Config\Services;


use App\Services\VimeoService;


class VideoController extends BaseController

{
    protected $vimeoService;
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
    
    public function vimeo_video()
    {
        if(isset($_POST['submit']))
        {
            // Check if a file was uploaded
            if ($this->request->getFile('video')) {
                // Initialize Guzzle client
                $client = new Client();
    
                // Vimeo API endpoint for video upload
                $endpoint = 'https://api.vimeo.com/me/videos';
    
                // Vimeo access token (You need to implement the authentication flow to obtain this)
                
                $accessToken = '5b4ec61ee72a42d057cd095c74b5285b';
    
                // Get the uploaded video file
                $videoFile = $this->request->getFile('video');
    
                try {
                    // Make a POST request to upload the video
                    $response = $client->request('POST', $endpoint, [
                        'headers' => [
                            'Authorization' => 'Bearer ' . $accessToken,
                            'Content-Type' => 'application/json',
                            'Accept' => 'application/vnd.vimeo.*+json;version=3.4',
                        ],
                        'json' => [
                            'upload' => [
                                'approach' => 'post',
                                'size' => $videoFile->getSize(), // Get the size of the video file
                            ],
                        ],
                    ]);
    
                    // Get the video upload response
                    $uploadResponse = json_decode($response->getBody(), true);
    
                    // Extract the upload URL from the response
                    $uploadUrl = $uploadResponse['upload']['upload_link'];
    
                    // Upload the video file
                    $client->request('PUT', $uploadUrl, [
                        'headers' => [
                            'Content-Type' => $videoFile->getMimeType(), // Set the content type
                        ],
                        'body' => fopen($videoFile->getRealPath(), 'r'), // Open the video file for reading
                    ]);
    
                    // Video uploaded successfully
                    echo "Video uploaded successfully!";
                } catch (\Exception $e) {
                    // Handle errors
                    echo "Error uploading video: " . $e->getMessage();
                }
            } else {
                // No file uploaded
                echo "Please select a video file.";
            }
            die('a');
        }
        else
        {
            return view('admin/vimeo-video');
        }
       
    }

    public function add_video()

    {

        $session = session();

        $user_id = $this->session->id;



        if(!$session->get('isLoggedInAdmin'))

        {

           return redirect('admin');

        }

        $db = db_connect();



        return view('admin/add-video');

    }

    public function save_video()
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

            $imageName = $file->getRandomName();

            $path = $file->move('video_file/',$imageName);



            $filePath = 'video_file/'.$imageName;         

        }

         

        $files = array();

        $files = $this->request->getFiles();



        $post_imgpath = '';

        $post_imgpath1 = '';

        $imgs = '';



        foreach($files['video_file'] as $imgs)

        {            

            if($imgs->isValid() && ! $imgs->hasMoved())

            {

                $imageName = $imgs->getRandomName();

                if($imgs->move(WRITEPATH . '/uploads/',$imageName))

                {

                    //$post_imgpath .= 'video_file/' . $imageName;

                    $post_imgpath =  WRITEPATH . 'uploads/' . $imageName;

                    $result = $this->vimeoService->uploadVideo($post_imgpath);
                    
                    $vimeo_result[] = $result;
                }

            }

        }
        
        $vimeo_res1 =  str_replace("https://vimeo.com/", "",$vimeo_result);
            
        $vimeo_res = implode(',',$vimeo_res1);
        
        $post_imgpath1 = rtrim($post_imgpath, ',');
        
        

        $sql = "INSERT INTO `video`(`title`, `video_file`, `img`, `description`,`video_id`) VALUES ('".$title."','".$post_imgpath."','".$filePath."','".$description."','".$vimeo_res."')";
        
        $query = $db->query($sql);
        $last_post_id = $db->insertID();

        if(!empty($query))

        {

            $sql = "SELECT * FROM video";

            $query = $db->query($sql);

            $result = $query->getResult();

        }



        $data['video'] = $result;


        /*move video on vimeo in folder*/
        $sql_vimeo = "SELECT * FROM `video` WHERE id='".$last_post_id."'";
        $query_viemo = $db->query($sql_vimeo);
        $result_result = $query_viemo->getRow();
        
        if(isset($result_result->video_id) && !empty($result_result->video_id) || $result_result->video_id != '')
        {
            $exp = explode(',',$result_result->video_id);
            $video_file_del = explode(',',$result_result->video_file);
            
            //print_r($video_file_del);
            
            $expCon = count($exp);
            
            for($i=0;$i<$expCon;$i++)
            {
                $ch = curl_init();
                
                $link = 'https://api.vimeo.com/me/projects/21483889/videos/'.$exp[$i];
            
                curl_setopt($ch, CURLOPT_URL, $link);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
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
                if(isset($video_file_del[$i]))
                {
                    $extension = strrchr($video_file_del[$i], '.');
                    if($extension == ".mp4")
                    {
                        unlink($video_file_del[$i]);
    
                        $img_link = str_replace($result_result->video_file,$video_file_del[$i],"");
    
                        $update_posts = "UPDATE `video` SET video_file='".$img_link."' WHERE id='".$result_result->id."'";
    
                        $posts_query = $db->query($update_posts);
                    }
                }
                /*delete file from folder*/
                
                
                
                //echo $update_posts; die;
            }
        }
        
        
        /*move video on vimeo in folder*/


        return view('admin/video',$data);

    }

    public function edit_video($id)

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



        $sql = "SELECT * FROM video WHERE id='".$id."'";

        $query = $db->query($sql);

        $result = $query->getRow();



        $data['video'] = $result;



        return view('admin/add-video',$data);

    }

    public function video_list()

    {

        $session = session();

        $user_id = $this->session->id;



        if(!$session->get('isLoggedInAdmin'))

        {

           return redirect('admin');

        }

        $db = db_connect();



        $sql = "SELECT * FROM video ORDER BY id DESC";

        $query = $db->query($sql);

        $result = $query->getResult();



        $data['video'] = $result;



        return view('admin/video',$data);

    }

    public function update_video()

    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return view('login');
        }
        $db = db_connect();

        extract($_FILES);
        extract($_POST);

        //print_r($_POST); die;

        $files = array();
        $files = $this->request->getFiles();

        $post_imgpath = '';
        $post_imgpath1 = '';
        $imgs = '';

        $path = '';
        $filePath = '';

        $file = $this->request->getFile('img');
        if($file->isValid() && ! $file->hasMoved())
        {
            $imageName = $file->getRandomName();
            $path = $file->move('video_file/',$imageName);

            $filePath = 'video_file/'.$imageName;            
        }

        foreach($files['video_file'] as $imgs)
        {           
        //echo $imgs; die; 
            if($imgs->isValid() && ! $imgs->hasMoved())
            {
                $imageName = $imgs->getRandomName();
                if($imgs->move(WRITEPATH . '/uploads/',$imageName))
                {

                    $post_imgpath =  WRITEPATH . 'uploads/' . $imageName;

                    $result = $this->vimeoService->uploadVideo($post_imgpath);
                    
                    $vimeo_result[] = $result;

                }
            }
        }
        //$post_imgpath1 = rtrim($post_imgpath, ',');

        $vimeo_res1 =  str_replace("videos/", "",$vimeo_result);
            
        $vimeo_res = implode(',',$vimeo_res1);
        
        $post_imgpath1 = rtrim($post_imgpath, ',');

        if($filePath != '')
        {
            $sql = "UPDATE `video` SET `title`='".$title."',`img`='".$filePath."',`description`='".$description."',`vimeo_id`='".$vimeo_res."' WHERE id='".$id."'";
            
            $query = $db->query($sql);
            
        }
        if($post_imgpath1 != '')
        {
            $sql = "UPDATE `video` SET `title`='".$title."',`video_file`='".$post_imgpath1."',`description`='".$description."' WHERE id='".$id."'";
            
            $query = $db->query($sql);
            
        }
        else
        {
            $sql = "UPDATE `video` SET `title`='".$title."',`description`='".$description."' WHERE id='".$id."'";
            $query = $db->query($sql);
        }
        
        $sql = "SELECT * FROM video";
        $query = $db->query($sql);

        if(!empty($query))
        {
           $result = $query->getResult();

            $data['video'] = $result; 
        }
 
        return view('admin/video',$data);
    }

    public function delete_video()

    {
        extract($_GET);
        
        $session = session();

        $user_id = $this->session->id;


        //print_r($_GET); die;
        if(!$session->get('isLoggedInAdmin'))

        {

           return redirect('admin');

        }

        $db = db_connect();



        $sql1 = "SELECT * FROM `video` WHERE id='".$id."' ";

        $query1 = $db->query($sql1);

        $row = $query1->getRow();
        

        if(isset($row->video_file) && $row->video_file != '')
        {
            unlink($row->video_file);
        }
        if(isset($row->img) && $row->img != '')
        {
            unlink($row->img);
        }

        $sql = "DELETE FROM `video` WHERE id='".$id."'";
        //echo $sql; die;

        $query = $db->query($sql);

        

        echo "1"; die;

    }

    public function videos()
    {
        $session = session();
        $user_id = $this->session->id;
        if(!$session->get('isLoggedIn'))
        {
           return redirect('login');
        }
        $db = db_connect();
        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        $sql = "SELECT user_id FROM video_page_like ORDER BY id DESC";
        $query = $db->query($sql);

        $sqllike = "SELECT *,SUM(video_page_like.val) as count_sum,video.id as v_id,video.video_file as video_file,video.img as img ,video.title as title,video.description as description,video.video_id as Video_ID,video_page_like.video_id as video_id, video_page_like.user_id as user_id,video_page_like.val as like_val FROM video LEFT JOIN video_page_like ON video.id=video_page_like.video_id GROUP BY video.id ORDER BY video.id DESC";
        $querylike = $db->query($sqllike);

        if(!empty($querylike))
        {
            $resultlike = $querylike->getResult();
            $data['like_data'] = $resultlike;
        }

        if(!empty($query))
        {
            $arr = array();
            $result = $query->getResult();
            foreach($result as $val)
            {
                array_push($arr,$val->user_id);
            }
            $data['arr'] = $arr;
        }     
        return view('videos',$data);
    }
    
   /* public function videos()
    {
    $session = session();
    if (!$session->get('isLoggedIn')) {
        return redirect('login');
    }

    $user_id = $session->get('id');
    $db = db_connect();
    $SignupModel = model(SignupModel::class);
    $data['detail'] = $SignupModel->where('user_id', $user_id)->first();

    // Fetch all videos with total like count
    $builder = $db->table('video');
    $builder->select([
        'video.id as v_id',
        'video.video_file',
        'video.img',
        'video.title',
        'video.description',
        'video.video_id as Video_ID',
        'SUM(video_page_like.val) as count_sum',
    ]);
    $builder->join('video_page_like', 'video.id = video_page_like.video_id', 'left');
    $builder->groupBy('video.id');
    $builder->orderBy('video.id', 'DESC');

    $query = $builder->get();
    $data['like_data'] = $query->getResult();

    // Optional: Get distinct users who liked any video
    $likedUsers = $db->table('video_page_like')
        ->distinct()
        ->select('user_id')
        ->get()
        ->getResultArray();

    $data['arr'] = array_column($likedUsers, 'user_id');

    return view('videos', $data);
}*/

    
    function get_vimeo_video()
    {
        extract($_POST);
        if($video_id!="")
        {
            $videoDetails = $this->vimeoService->getVideo($video_id);
            echo $videoDetails;
        }
    }

    public function video_page($id)
    {
        $session = session();
        $user_id = $this->session->id;
        if(!$session->get('isLoggedIn'))
        {
           return redirect('login');
        }
        $db = db_connect();
        $vsql = "SELECT * FROM video_page_view WHERE video_id='".$id."' AND user_id='".$user_id."'";
        
        $vquery = $db->query($vsql);
        $vcount = $vquery->getNumRows();
        if($vcount == 0)
        {
            $vvsql = "INSERT INTO `video_page_view`(`video_id`, `user_id`) VALUES ('".$id."','".$user_id."')";
            $vvquery = $db->query($vvsql);
        }
        $SignupModel = model(SignupModel::class);
        $viewTotal = $db->query("SELECT COUNT(*) AS total FROM video_page_view WHERE video_id='".$id."'")->getRow();
        $data['viewCount'] = (int) ($viewTotal->total ?? 0);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
        $sql = "SELECT video.*, video.id as id, video.video_id as Video_ID, video_page_like.user_id as liked_by, video_page_like.val as val FROM video LEFT JOIN video_page_like ON video.id=video_page_like.video_id AND video_page_like.user_id='".$user_id."' WHERE video.id='".$id."' LIMIT 1";
        $query = $db->query($sql);
        $result = $query->getRow();
        if ($result) {
            $vimeoId = preg_replace('/\D/', '', (string) explode(',', (string) ($result->Video_ID ?? $result->video_id ?? ''))[0]);
            if (strlen($vimeoId) >= 6) {
                $result->Video_ID = $vimeoId;
            }
            $data['video'] = $result;
            $likecheck = "SELECT user_id FROM video_page_like WHERE video_id='".$id."' AND val=1";
            $querycheck = $db->query($likecheck);
            $data['like_data'] = $querycheck->getResult();
        } else {
            $data['video'] = (object) ['id' => 0, 'title' => '', 'description' => '', 'img' => '', 'video_id' => '', 'Video_ID' => ''];
            $data['like_data'] = [];
        }
        $sql = "SELECT *,video_page_comment.added_date as comm_date FROM video_page_comment INNER JOIN users ON video_page_comment.user_id=users.user_id WHERE video_id='".$id."'";
        $query = $db->query($sql);
        $result = $query->getResult();
        foreach($result as $val)
        {
            $data['comment_text'] = $result;
        }
        $sqlLike = "SELECT *,count(val) as like_val FROM video_page_like WHERE video_id='".$id."' AND val=1";
        $querylike = $db->query($sqlLike);
        $resultlike = $querylike->getRow();
        $data['like_val'] = $resultlike;
        return view('video',$data);
    }



    public function video_detail()

    {

        $session = session();

        $user_id = $this->session->id;



        if(!$session->get('isLoggedIn'))

        {

           return redirect('admin');

        }

        $db = db_connect();

        extract($_GET);

        $sql1 = "SELECT * FROM video WHERE id='".$id."'";

        $query1 = $db->query($sql1);

        $data['row'] = $query1->getRow();

        if(!empty($data['row']))

        {

            return view('selected-video',$data);

        }

    }



    public function video_like()

    {

        $session = session();

        $user_id = $this->session->id;



        if(!$session->get('isLoggedIn'))

        {

           return redirect('admin');

        }

        $db = db_connect();

        extract($_POST);



        $sql = "SELECT * FROM video_page_like WHERE video_id='".$video_id."' AND user_id='".$user_id."'";

        $query = $db->query($sql);

        $count = $query->getNumRows();

        if($count == 1)

        {

            $result = $query->getRow();

            

            if($result->val == 1)

            {

                $sql = "UPDATE video_page_like SET val='0' WHERE video_id='".$video_id."' AND user_id='".$user_id."'";

                $query = $db->query($sql);

                if(!empty($query))

                {

                    echo "0"; die;

                }

                else

                {

                    echo "0"; die;

                }

            }

            else

            {

                $sql = "UPDATE video_page_like SET val='1' WHERE video_id='".$video_id."' AND user_id='".$user_id."'";

                $query = $db->query($sql);

                if(!empty($query))

                {

                    echo "1"; die;

                }

                else

                {

                    echo "0"; die;

                }

            }

        }

        else

        {

            $sql = "INSERT INTO `video_page_like`(`video_id`, `user_id`, `val`) VALUES ('".$video_id."','".$user_id."','1')";

            

            $query = $db->query($sql);

            if(!empty($query))

            {

                echo "1"; die;

            }

            else

            {

                echo "0"; die;

            }

        }

    }

    private function itanohRenderVideoComment($result): string
    {
        $date = $result->comm_date ?? '';
        $dateShow = '';
        if ($date !== '') {
            $ts = strtotime($date);
            $dateShow = date('d F', $ts) . ' at ' . date('H:i', $ts);
        }
        $img = !empty($result->profile_pic)
            ? base_url() . '/' . $result->profile_pic
            : base_url() . '/assets/images/user.jpg';
        $name = ucwords(strtolower((string) ($result->name ?? '')));
        $text = htmlspecialchars((string) ($result->video_text ?? ''), ENT_QUOTES, 'UTF-8');
        $id = (int) ($result->id ?? 0);

        return '<div class="post-body comme itanoh-vcomment" data-comment-id="'.$id.'" id="vcomment'.$id.'">'
            . '<div class="d-flex mb-2">'
            . '<div class="img1 me-2"><img src="'.$img.'" alt="" class="img-fluid user"></div>'
            . '<div class="w-100"><div class="comment-text">'
            . '<h5 class="mb-1 fs-6 fw-500">'.$name.'</h5>'
            . '<p class="text-muted fs-11 mb-1">'.$dateShow.'</p>'
            . '<p class="mb-0">'.$text.'</p>'
            . '</div></div></div></div>';
    }

    public function add_videocomment()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return $this->response->setStatusCode(401)->setBody('');
        }
        $user_id = (int) $this->session->id;
        $video_id = (int) $this->request->getPost('video_id');
        $post_comment = trim((string) $this->request->getPost('post_comment'));
        if ($video_id < 1 || $post_comment === '') {
            return $this->response->setBody('');
        }

        $db = db_connect();
        $db->table('video_page_comment')->insert([
            'video_id' => $video_id,
            'user_id' => $user_id,
            'video_text' => $post_comment,
        ]);
        $last_post_id = (int) $db->insertID();
        if ($last_post_id < 1) {
            return $this->response->setBody('');
        }

        $sql = "SELECT video_page_comment.*, video_page_comment.added_date as comm_date, users.name, users.profile_pic
            FROM video_page_comment
            INNER JOIN users ON users.user_id = video_page_comment.user_id
            WHERE video_page_comment.id = ".$last_post_id." LIMIT 1";
        $result = $db->query($sql)->getRow();
        return $this->response->setBody($result ? $this->itanohRenderVideoComment($result) : '');
    }

    public function get_videopage_comment()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return $this->response->setStatusCode(401)->setBody('');
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }

        $db = db_connect();
        $video_id = (int) ($this->request->getPost('video_id') ?? 0);
        $after_id = (int) ($this->request->getPost('after_id') ?? $this->request->getPost('comment_id') ?? 0);
        $page = max(0, (int) ($this->request->getPost('page') ?? 0));
        $limit = 10;

        if ($video_id < 1) {
            return $this->response->setBody('');
        }

        // Live new comments only (after last known id)
        if ($after_id > 0 && $this->request->getPost('mode') === 'new') {
            $sql = "SELECT video_page_comment.*, video_page_comment.added_date as comm_date, users.name, users.profile_pic
                FROM video_page_comment
                INNER JOIN users ON users.user_id = video_page_comment.user_id
                WHERE video_page_comment.video_id = ".$video_id."
                AND video_page_comment.id > ".$after_id."
                ORDER BY video_page_comment.id ASC
                LIMIT 50";
            $results = $db->query($sql)->getResult();
            $html = '';
            foreach ($results as $result) {
                $html .= $this->itanohRenderVideoComment($result);
            }
            return $this->response->setBody($html);
        }

        // Paged load: 10 at a time
        $offset = $page * $limit;
        $sql = "SELECT video_page_comment.*, video_page_comment.added_date as comm_date, users.name, users.profile_pic
            FROM video_page_comment
            INNER JOIN users ON users.user_id = video_page_comment.user_id
            WHERE video_page_comment.video_id = ".$video_id."
            ORDER BY video_page_comment.id ASC
            LIMIT ".($limit + 1)." OFFSET ".$offset;
        $results = $db->query($sql)->getResult();
        $more = count($results) > $limit;
        if ($more) {
            array_pop($results);
        }

        $html = '<!--itanoh-vcomments more="'.($more ? '1' : '0').'" next="'.($page + 1).'"-->';
        foreach ($results as $result) {
            $html .= $this->itanohRenderVideoComment($result);
        }
        return $this->response->setBody($html);
    }

    public function video_upload()
    {
        return view('admin/upload-video');
    }
    public function upload_video()
    {
        //die('1');
        helper(['form', 'filesystem']);

        $uploadDir = WRITEPATH . 'uploads/videos/';
        $chunk = $this->request->getPost('chunk');
        $chunks = $this->request->getPost('chunks');
        $fileName = $this->request->getPost('name');

        // Create the upload directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Handle file chunk
        if (isset($_FILES['file']['tmp_name'])) {
            //print_r($_FILES['file']['tmp_name']); die;

            $tempFilePath = $uploadDir . $fileName . '.part' . $chunk;
            move_uploaded_file($_FILES['file']['tmp_name'], $tempFilePath);



            // If this is the last chunk, combine all parts
            if ($chunk == $chunks - 1) {
                $targetFilePath = $uploadDir . $fileName;
                $output = fopen($targetFilePath, 'wb');

                for ($i = 0; $i < $chunks; $i++) {
                    $partFilePath = $uploadDir . $fileName . '.part' . $i;
                    fwrite($output, file_get_contents($partFilePath));
                    unlink($partFilePath); // Delete the part file
                }

                fclose($output);

            $filePath = WRITEPATH . 'uploads/videos/'.$fileName;
            $vimeoLink = $this->vimeoService->uploadVideo($filePath);


                return $this->response->setJSON(['status' => 'completed']);
            }

            return $this->response->setJSON(['status' => 'partial']);
        }

        return $this->response->setJSON(['status' => 'error', 'message' => 'No file uploaded']);
    }

}