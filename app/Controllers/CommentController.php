<?php



namespace App\Controllers;



use App\Models\PostModel;

use App\Models\CommentModel;

use Config\Services;



class CommentController extends BaseController

{

    protected $security;

    protected $PostModel;

    protected $db;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->session->start();
    }



    public function index()

    {

        return view('welcome_message');

    }

    /*public function comment_from_ajax()
    {
        extract($_GET);
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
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
        // echo $sql; die;

        $query = $db->query($sql);

        if(!empty($query))
        {
            
            $data = $query->getRow();
            $editor = 'no';
            if($user_id==$data->user_id)
            {
                $editor = 'yes';
            }

            $sqlCount = "SELECT count(id) as post_comment_count FROM post_comment WHERE post_id='".$id."'";
            $queryCount = $db->query($sqlCount);
            $resultCount = $queryCount->getRow();


            $sql1 = "SELECT * FROM post_comment INNER JOIN posts ON post_comment.post_id=posts.post_id INNER JOIN users ON post_comment.user_id=users.user_id WHERE post_comment.post_id='".$id."'";
            //echo $sql1; die;
            $query1 = $db->query($sql1);
            $result1 = $query1->getResult();

            $sql2 = "SELECT SUM(val) as like_sum FROM post_like WHERE post_id='".$id."' AND user_id='".$user_id."'";
            $query2 = $db->query($sql2);
            $result2 = $query2->getRow();

            if(isset($data->post_img) && $data->post_img != '' && $data->post_img != null)
            {
                // $path = rtrim($data->post_img,',');
                $path = trim($data->post_img,',');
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
                          <div class="modal-dialog posts-box modal-dialog-centered" style="display: block; max-width: 1199px;">
                            <div class="modal-content h-100">
                              <div class="modal-header">';
                 $editdelete = "";             
            if($editor=='yes'){ 
            $editdelete = '<div class="me-3">
                                <div class="dropdown dropdown1">
                                    <button class="btn" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                        <li>
                                            <button class="dropdown-item editPost" value="'.$id.'">Edit Post</button>
                                        </li>
                                        <li><button class="dropdown-item delete_post" value="'.$id.'">Delete Post</button></li>
                                    </ul>
                                </div>
                            </div>';
            }
                              
            $html .= ' <h5 class="modal-title text-center w-100" id="exampleModalLabel">'.$na.'s Post</h5>'.$editdelete.'
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body scrollbar py-0 px-0 h-100">
                                <div class="row gx-0 h-100">
                                  <div class="col-lg-6 col-12 bg-black px-lg-3 pb-lg-3">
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
                                          <h5 class="mb-1 fs-6 text-white"><a href="'.base_url(). '/profile' . '">Test</a></h5>
                                            <a href="'.base_url(). '/profile' . '">
                                                <p class="text-white-50 fs-12 mb-0">
                                                                                                           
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
                                          <p class="mb-0 text-muted"><button class="bg-transparent link showCommBox like_ajax" value="'.$id.'" id="like_id'.$id.'" href="javascript:void(0);" onclick="like_from_ajax('.$id.');" fdprocessedid="szx6fh"><i class="fas fa-thumbs-up me-1"></i> Like</button>(<span class="ms-1 text-black" id="text_like'.$id.'">'.$result2->like_sum.'</span> )</p>
                                        </div>
                                        <div class="me-2 text-center w-50">
                                          <p class="mb-0 text-muted"><button class="bg-transparent link showCommBox" fdprocessedid="y9b23b"><i class="fa-regular fa-message me-1"></i> Comment</button>(<span class="text-black" id="text_commen'.$id.'">'.$resultCount->post_comment_count.'</span>)</p>
                                        </div>
                                        <div class="w-50 text-end">
                                          <p class="mb-0 text-muted"><a href="#" class="link"><i class="fas fa-share me-1"></i> Share</a></p>
                                        </div>
                                      </div>
                                    </div>
                                    <div class="scrollbar cmt-scroll" style="height: calc(100vh - 270px);">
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
                                <a href="'.base_url().'/profile'.'">
                                    <h5 class="mb-1 fs-6 fw-500">'.$na.'</h5>
                                </a>
                                <p class="text-muted fs-11 mb-1">'.$val->comment_date.'</p>
                                <p class="mb-0">'.$val->post_comment.'</p>
                              </div>
                            </div>
                         </div>';
            }

            $html .= '<div id="show_comm1'.$id.'"></div>
                                            </div>
                                        </div>
                                        <div class="post-body m-0 w-100">
                                   <div class="d-flex">
                                      <div class="img1 me-2">
                                         <a href="'.base_url() . '/' . $uname .'">
                                         <img src="'.base_url() . '/' . $pic .'" alt="" class="img-fluid 11">
                                         </a>
                                      </div>
                                      <div class="w-100 form form1">
                                         <div data-emojiarea="" data-type="unicode" data-global-picker="false" class="position-relative">
                                            <input class="form-control post_commen" name="post_commen"  id="post_commen'.$id.'" href="javascript:void(0);" onchange="post_comment_aj('.$id.');" placeholder="Write a comment...">
                                            
                                         </div>
                                         <p class="text-muted fs-12 mb-0 mt-1 ms-3">Press Enter to post.</p>
                                      </div>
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
    }*/

    public function comment_from_ajax()
    {
        extract($_GET);
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $user_id = $this->session->id;
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        $db = db_connect();
        if (isset($items) && $items == '1') {
            $postId = (int) $id;
            $before = isset($before) ? (int) $before : 0;
            $beforeSql = $before > 0 ? " AND post_comment.id < ".$before : "";
            $sqlItems = "SELECT post_comment.id, post_comment.post_comment, users.name, users.profile_pic FROM post_comment INNER JOIN users ON post_comment.user_id=users.user_id WHERE post_comment.post_id=".$postId.$beforeSql." ORDER BY post_comment.id DESC LIMIT 8";
            $itemRows = $db->query($sqlItems)->getResult();
            $html = '';
            $base = rtrim(base_url(), '/');
            foreach ($itemRows as $val) {
                $pic = (empty($val->profile_pic))
                    ? $base . '/assets/images/user.jpg'
                    : $base . '/' . ltrim($val->profile_pic, '/');
                $html .= '<div class="d-flex mb-2 post-comment_bx" data-id="'.(int) $val->id.'"><div class="img1 me-2"><img src="'.$pic.'" alt="" class="img-fluid"></div><div class="w-100"><div class="comment-text"><h5 class="mb-1 fs-6 fw-500">'.htmlspecialchars(ucwords(strtolower($val->name)), ENT_QUOTES, 'UTF-8').'</h5><p class="mb-0">'.htmlspecialchars($val->post_comment, ENT_QUOTES, 'UTF-8').'</p></div></div></div>';
            }
            return $this->response->setBody($html);
        }
        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        $sql = "SELECT * FROM posts INNER JOIN users ON posts.user_id=users.user_id WHERE posts.post_id='".$id."'";
        $query = $db->query($sql);
        if(!empty($query))
        {
            $data1 = $query->getRow();
            $data['post_type'] = $data1->post_type;
            if($data1->post_type=='event')
            {
              $event_id = $data1->event_id;
              $eventsql = "SELECT * FROM events WHERE id='".$event_id."'";
              $eventquery = $db->query($eventsql);
              if(!empty($eventquery))
              {
                $data['eventdata'] = $eventquery->getRow();
              }
            }
            elseif($data1->post_type=='video')
            {
              $video_id = $data1->video_id;
              $videosql = "SELECT * FROM video WHERE id='".$video_id."'";
              $videoquery = $db->query($videosql);
              if(!empty($videoquery))
              {
                $data['videodata'] = $videoquery->getRow();
              }
            }
            $data['data'] = $data1;
            $editor = 'no';
            if($user_id==$data1->user_id)
            {
                $editor = 'yes';
            }
            $data['editor'] = $editor;
            $sqlCount = "SELECT count(id) as post_comment_count FROM post_comment WHERE post_id='".$id."'";
            $queryCount = $db->query($sqlCount);
            $resultCount = $queryCount->getRow();
            $sql1 = "SELECT post_comment.id, post_comment.post_comment, post_comment.comment_date, users.name, users.profile_pic, users.username FROM post_comment INNER JOIN users ON post_comment.user_id=users.user_id WHERE post_comment.post_id='".$id."' ORDER BY post_comment.id DESC";
            $query1 = $db->query($sql1);
            $result1 = $query1->getResult();
            $data['result1'] = $result1;
            $data['resultCount'] = $resultCount;
            $sql2 = "SELECT SUM(val) as like_sum FROM post_like WHERE post_id='".$id."' AND user_id='".$user_id."'";
            $query2 = $db->query($sql2);
            $result2 = $query2->getRow();
            $data['result2'] = $result2;
            
            return view('comment_from_ajax',$data);
        }
        else
        {
            echo "0";
        }
    }
}