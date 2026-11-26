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
        $data['viewCount'] = $vcount;
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
        $sql = "SELECT *,video.id as id,video.video_id as Video_ID FROM video INNER JOIN video_page_like ON video.id=video_page_like.video_id WHERE video.id='".$id."'";
        $query = $db->query($sql);
        $count = $query->getNumRows();
        if($count == 0)
        {
            $sql1 = "SELECT * FROM video WHERE id='".$id."'";
            $query1 = $db->query($sql1);
            $result1 = $query1->getRow();
            
            $video_id = $result1->Video_ID;
            if($video_id!="")
            {
                $videoDetails = $this->vimeoService->getVideo($video_id);
                
                if ($videoDetails) {
                    $result1->videoUrl = $videoDetails;
                }
            }
            $data['video'] = $result1;
        }
        else
        {
            $result = $query->getRow();
            $video_id = $result->Video_ID;
            if($video_id!="")
            {
                $videoDetails = $this->vimeoService->getVideo($video_id);
                if ($videoDetails) {
                    $result->videoUrl = $videoDetails;
                }
            }
            $data['video'] = $result;
            $likecheck = "SELECT user_id FROM video_page_like WHERE val=1";
            $querycheck = $db->query($likecheck);
            $resultlike = $querycheck->getResult();
            $data['like_data'] = $resultlike;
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

    public function add_videocomment()

    {

        //print_r($_POST); die;

        $session = session();

        $user_id = $this->session->id;



        if(!$session->get('isLoggedIn'))

        {

           return redirect('admin');

        }

        $db = db_connect();



        extract($_POST);





        $sql = "INSERT INTO `video_page_comment`(`video_id`, `user_id`, `video_text`) VALUES ('".$video_id."','".$user_id."','".$post_comment."')";

        $query = $db->query($sql);

        $last_post_id = $db->insertID();

        

        $html_to_append = '';

        $date_show = '';



        if(!empty($query))

        {

            $sql = "SELECT *, video_page_comment.added_date as comm_date FROM video_page_comment INNER JOIN  users ON users.user_id=video_page_comment.user_id WHERE id='".$last_post_id."'";

            $query = $db->query($sql);



            if(!empty($query))

            {

                $result = $query->getRow();



                $date = $result->comm_date;

                $date_show .= date("d", strtotime($date));

                $date_show .= " ";

                $date_show .= date("F", strtotime($date));

                $date_show .= " at ";

                $date = strtotime($date);

                $date_show .= date('H:i', $date);



                if($result->profile_pic!="")

                {

                    $Img = base_url().'/'.$result->profile_pic;

                }

                else

                {

                    $Img = base_url().'/assets/images/user.jpg'; 

                }



                $html_to_append = '<div class="post-body comme" >

                            <div class="d-flex mb-2" id="comment_text">

                                <div class="img1 me-2">

                                    <a href="">

                                        <img src="'.$Img.'" alt="" class="img-fluid user">

                                    </a>

                                </div>   

                                <div class="w-100">

                                    <div class="comment-text">

                                        <a href="">

                                        <h5 class="mb-1 fs-6 fw-500">'.ucwords(strtolower($result->name)).'</h5>

                                        </a>

                                        <p class="text-muted fs-11 mb-1">

                                            '.$date_show.'

                                        </p>

                                        <p class="mb-0">'.$result->video_text.'</p>

                                        <input type="hidden" name="comment_id" class="" id="'.$result->id.'" value="'.$result->id.'">

                                    </div>

                                </div>

                            </div>

                        </div>';

            }

            

        }



        echo $html_to_append; die;

    }

    public function get_videopage_comment()

    {

        $session = session();

        $user_id = $this->session->id;



        if(!$session->get('isLoggedIn'))

        {

           return redirect('admin');

        }

        $db = db_connect();



        extract($_POST);

       

        $html_to_append = '';

       

        if($comment_id!=0)

        {

            $sql = "SELECT *, video_page_comment.added_date as comm_date FROM video_page_comment INNER JOIN users ON users.user_id=video_page_comment.user_id WHERE id>'".$comment_id."' AND video_id='".$video_id."' ORDER BY video_page_comment.id ASC";

        }else

        {

            $sql = "SELECT *, video_page_comment.added_date as comm_date FROM video_page_comment INNER JOIN users ON users.user_id=video_page_comment.user_id WHERE video_id='".$video_id."' ORDER BY video_page_comment.id ASC";

        }

            // echo $sql; die;

            $query = $db->query($sql);

            $results = $query->getResult();

            if(!empty($results) && count($results)>0)

            {

                // $date_show = '';

                foreach($results as $result)

                {

                    $date = $result->comm_date;

                    $date_show = date("d", strtotime($date));

                    $date_show .= " ";

                    $date_show .= date("F", strtotime($date));

                    $date_show .= " at ";

                    $date = strtotime($date);

                    $date_show .= date('H:i', $date);



                    if($result->profile_pic!="")

                    {

                        $Img = base_url().'/'.$result->profile_pic;

                    }

                    else

                    {

                        $Img = base_url().'/assets/images/user.jpg'; 

                    }

                    $html_to_append .= '<div class="post-body comme">
                                    <div class="d-flex mb-2" id="comment_text"><div class="img1 me-2">
                                        <a href="">
                                            <img src="'.$Img.'" alt="" class="img-fluid user">
                                        </a>
                                    </div>  
                                    <div class="w-100">
                                        <div class="comment-text">
                                            <a href="">
                                            <h5 class="mb-1 fs-6 fw-500">'.ucwords(strtolower($result->name)).'</h5>
                                            </a>
                                            <p class="text-muted fs-11 mb-1">
                                                '.$date_show.'
                                            </p>
                                            <p class="mb-0">'.$result->video_text.'</p>

                                            <input type="hidden" name="comment_id" class="" id="'.$result->id.'" value="'.$result->id.'">

                                        </div>

                                    </div></div><input type="hidden" id="'.$result->id.'"></div>';

                }

            }

        

        echo $html_to_append; die;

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