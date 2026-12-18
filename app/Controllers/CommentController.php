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
        if (isset($meta) && $meta == '1') {
            $postId = (int) $id;
            $post = $db->query(
                "SELECT posts.post_id, posts.user_id, posts.post_content, posts.post_img, users.name, users.username, users.profile_pic
                 FROM posts INNER JOIN users ON posts.user_id=users.user_id
                 WHERE posts.post_id=".$postId." LIMIT 1"
            )->getRow();
            if (empty($post)) {
                return $this->response->setJSON(['ok' => 0]);
            }
            $base = rtrim(base_url(), '/');
            $pic = empty($post->profile_pic)
                ? $base.'/assets/images/user.jpg'
                : $base.'/'.ltrim((string) $post->profile_pic, '/');
            $count = (int) ($db->query("SELECT COUNT(id) AS c FROM post_comment WHERE post_id=".$postId)->getRow()->c ?? 0);
            $caption = html_entity_decode(strip_tags((string) ($post->post_content ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $caption = trim(preg_replace("/[ \t]+/", ' ', $caption));
            return $this->response->setJSON([
                'ok' => 1,
                'post_id' => $postId,
                'caption' => $caption,
                'author_name' => ucwords(strtolower((string) $post->name)),
                'author_username' => (string) ($post->username ?? ''),
                'author_pic' => $pic,
                'post_owner_id' => (int) $post->user_id,
                'viewer_id' => (int) $user_id,
                'can_moderate' => ((int) $user_id === (int) $post->user_id) ? 1 : 0,
                'comment_count' => $count,
            ]);
        }
        if (isset($replies) && $replies == '1') {
            $this->ensureCommentParentColumn($db);
            $parentId = (int) ($parent_id ?? 0);
            $after = isset($after) ? (int) $after : 0;
            if ($parentId < 1) {
                return $this->response->setBody('');
            }
            $parentRow = $db->query(
                "SELECT id, post_id FROM post_comment WHERE id=".$parentId." AND (parent_id IS NULL OR parent_id=0) LIMIT 1"
            )->getRow();
            if (empty($parentRow)) {
                return $this->response->setBody('');
            }
            $postId = (int) $parentRow->post_id;
            $postOwnerId = (int) ($db->query("SELECT user_id FROM posts WHERE post_id=".$postId." LIMIT 1")->getRow()->user_id ?? 0);
            $afterSql = $after > 0 ? " AND post_comment.id > ".$after : "";
            $replyRows = $db->query(
                "SELECT post_comment.id, post_comment.parent_id, post_comment.post_comment, post_comment.user_id,
                    users.name, users.profile_pic, users.username
                FROM post_comment
                INNER JOIN users ON post_comment.user_id=users.user_id
                WHERE post_comment.parent_id=".$parentId."
                  ".$afterSql."
                ORDER BY post_comment.id ASC
                LIMIT 5"
            )->getResult();
            $replyIds = [];
            foreach ($replyRows as $reply) {
                $replyIds[] = (int) $reply->id;
            }
            $reactionMap = $this->getCommentReactionMap($db, $replyIds, (int) $user_id);
            $html = '';
            $base = rtrim(base_url(), '/');
            $viewerId = (int) $user_id;
            $lastId = $after;
            foreach ($replyRows as $reply) {
                $html .= $this->renderCommentBlockHtml($reply, $base, $reactionMap, true, $viewerId, $postOwnerId, $parentId);
                $lastId = (int) $reply->id;
            }
            $remaining = 0;
            if ($lastId > 0) {
                $remaining = (int) ($db->query(
                    "SELECT COUNT(id) AS c FROM post_comment WHERE parent_id=".$parentId." AND id > ".$lastId
                )->getRow()->c ?? 0);
            }
            $html .= '<div class="itanoh-cmt-replies-meta" data-parent="'.$parentId.'" data-after="'.$lastId.'" data-remaining="'.$remaining.'" data-loaded="'.count($replyRows).'"></div>';
            return $this->response->setBody($html);
        }
        if (isset($items) && $items == '1') {
            $this->ensureCommentParentColumn($db);
            $postId = (int) $id;
            $before = isset($before) ? (int) $before : 0;
            $beforeSql = $before > 0 ? " AND post_comment.id < ".$before : "";
            $postOwnerId = (int) ($db->query("SELECT user_id FROM posts WHERE post_id=".$postId." LIMIT 1")->getRow()->user_id ?? 0);
            $sqlItems = "SELECT post_comment.id, post_comment.parent_id, post_comment.post_comment, post_comment.user_id,
                    users.name, users.profile_pic, users.username
                FROM post_comment
                INNER JOIN users ON post_comment.user_id=users.user_id
                WHERE post_comment.post_id=".$postId."
                  AND (post_comment.parent_id IS NULL OR post_comment.parent_id=0)
                  ".$beforeSql."
                ORDER BY post_comment.id DESC LIMIT 5";
            $itemRows = $db->query($sqlItems)->getResult();
            $parentIds = [];
            foreach ($itemRows as $val) {
                $parentIds[] = (int) $val->id;
            }
            $replyCounts = [];
            if (!empty($parentIds)) {
                $ids = implode(',', $parentIds);
                $countRows = $db->query(
                    "SELECT parent_id, COUNT(id) AS c FROM post_comment WHERE parent_id IN (".$ids.") GROUP BY parent_id"
                )->getResult();
                foreach ($countRows as $crow) {
                    $replyCounts[(int) $crow->parent_id] = (int) $crow->c;
                }
            }
            $reactionMap = $this->getCommentReactionMap($db, $parentIds, (int) $user_id);
            $html = '';
            $base = rtrim(base_url(), '/');
            $viewerId = (int) $user_id;
            foreach ($itemRows as $val) {
                $cid = (int) $val->id;
                $rCount = (int) ($replyCounts[$cid] ?? 0);
                $html .= $this->renderCommentBlockHtml($val, $base, $reactionMap, false, $viewerId, $postOwnerId, $cid);
                $html .= '<div class="itanoh-cmt-replies" data-parent="'.$cid.'" data-total="'.$rCount.'" data-loaded="0"></div>';
                if ($rCount > 0) {
                    $label = $rCount === 1 ? 'View 1 reply' : 'View '.$rCount.' replies';
                    $html .= '<button type="button" class="itanoh-cmt-more-replies" data-parent="'.$cid.'" data-after="0" data-remaining="'.$rCount.'">'.$label.'</button>';
                }
            }
            if (count($itemRows) >= 5 && !empty($parentIds)) {
                $oldest = min($parentIds);
                $moreExists = $db->query(
                    "SELECT id FROM post_comment
                     WHERE post_id=".$postId."
                       AND (parent_id IS NULL OR parent_id=0)
                       AND id < ".$oldest."
                     LIMIT 1"
                )->getRow();
                if (!empty($moreExists)) {
                    $html .= '<button type="button" class="itanoh-cmt-more" data-post-id="'.$postId.'" data-before="'.$oldest.'">View more comments</button>';
                }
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

    private function allowedCommentEmojis(): array
    {
        return ['❤️'];
    }

    private function ensureCommentParentColumn($db): void
    {
        static $ready = false;
        if ($ready) {
            return;
        }
        $col = $db->query("SHOW COLUMNS FROM post_comment LIKE 'parent_id'")->getRow();
        if (empty($col)) {
            $db->query("ALTER TABLE post_comment ADD COLUMN parent_id INT UNSIGNED NULL DEFAULT NULL AFTER post_id");
            $db->query("ALTER TABLE post_comment ADD KEY idx_post_comment_parent (parent_id)");
        }
        $ready = true;
    }

    private function ensureCommentReactionTable($db): void
    {
        static $ready = false;
        if ($ready) {
            return;
        }
        $db->query("CREATE TABLE IF NOT EXISTS comment_reaction (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            comment_id INT UNSIGNED NOT NULL,
            user_id INT UNSIGNED NOT NULL,
            emoji VARCHAR(16) NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_comment_user (comment_id, user_id),
            KEY idx_comment_reaction_comment (comment_id),
            KEY idx_comment_reaction_user (user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $ready = true;
    }

    private function renderCommentBlockHtml($val, string $base, array $reactionMap, bool $isReply, int $viewerId = 0, int $postOwnerId = 0, int $threadParentId = 0): string
    {
        $cid = (int) $val->id;
        $commentUserId = (int) ($val->user_id ?? 0);
        $pic = (empty($val->profile_pic))
            ? $base . '/assets/images/user.jpg'
            : $base . '/' . ltrim((string) $val->profile_pic, '/');
        $name = htmlspecialchars(ucwords(strtolower((string) $val->name)), ENT_QUOTES, 'UTF-8');
        $username = trim((string) ($val->username ?? ''));
        $safeUser = htmlspecialchars($username, ENT_QUOTES, 'UTF-8');
        $text = htmlspecialchars((string) $val->post_comment, ENT_QUOTES, 'UTF-8');
        $text = preg_replace('/(@[A-Za-z0-9._-]+)/', '<span class="itanoh-cmt-reply-ref">$1</span>', $text);
        $cls = 'd-flex post-comment_bx' . ($isReply ? ' is-reply' : '');
        $parentId = $isReply ? (int) ($val->parent_id ?? $threadParentId) : 0;
        $parentAttr = ' data-parent="'.$parentId.'" data-user-id="'.$commentUserId.'"';
        $replyTarget = $isReply ? ($parentId > 0 ? $parentId : $threadParentId) : $cid;
        if ($replyTarget < 1) {
            $replyTarget = $cid;
        }
        $replyBtn = '<button type="button" class="itanoh-cmt-reply-btn" data-comment-id="'.$replyTarget.'" data-name="'.$name.'" data-username="'.$safeUser.'">Reply</button>';
        $canDelete = ($viewerId > 0 && ($viewerId === $commentUserId || $viewerId === $postOwnerId));
        $deleteBtn = $canDelete
            ? '<button type="button" class="itanoh-cmt-delete" data-comment-id="'.$cid.'" title="Delete" aria-label="Delete"><i class="bi bi-trash"></i></button>'
            : '';
        return '<div class="'.$cls.'" data-id="'.$cid.'"'.$parentAttr.'>'
            .'<div class="img1"><img src="'.$pic.'" alt=""></div>'
            .'<div class="itanoh-cmt-body">'
            .'<div class="comment-text">'
            .'<p class="itanoh-cmt-text mb-0"><span class="itanoh-cmt-name">'.$name.'</span> '.$text.'</p>'
            .'</div>'
            .$this->renderCommentReactionsHtml($cid, $reactionMap[$cid] ?? ['counts' => [], 'mine' => ''], $replyBtn, $deleteBtn)
            .'</div></div>';
    }

    private function getCommentReactionMap($db, array $commentIds, int $userId): array
    {
        $map = [];
        if (empty($commentIds)) {
            return $map;
        }
        $this->ensureCommentReactionTable($db);
        $ids = implode(',', array_map('intval', $commentIds));
        $rows = $db->query("SELECT comment_id, emoji, COUNT(*) AS cnt FROM comment_reaction WHERE comment_id IN (".$ids.") GROUP BY comment_id, emoji")->getResult();
        foreach ($rows as $row) {
            $cid = (int) $row->comment_id;
            if (!isset($map[$cid])) {
                $map[$cid] = ['counts' => [], 'mine' => ''];
            }
            $map[$cid]['counts'][(string) $row->emoji] = (int) $row->cnt;
        }
        $mine = $db->query("SELECT comment_id, emoji FROM comment_reaction WHERE user_id=".$userId." AND comment_id IN (".$ids.")")->getResult();
        foreach ($mine as $row) {
            $cid = (int) $row->comment_id;
            if (!isset($map[$cid])) {
                $map[$cid] = ['counts' => [], 'mine' => ''];
            }
            $map[$cid]['mine'] = (string) $row->emoji;
        }
        return $map;
    }

    private function renderCommentReactionsHtml(int $commentId, array $data, string $replyBtn = '', string $deleteBtn = ''): string
    {
        $counts = $data['counts'] ?? [];
        $mine = (string) ($data['mine'] ?? '');
        $heart = '❤️';
        $cnt = (int) ($counts[$heart] ?? 0);
        $isLoved = ($mine === $heart);
        $summary = '';
        if ($cnt > 0) {
            $summary = '<button type="button" class="itanoh-cmt-react-chip'.($isLoved ? ' is-active' : '').'" data-emoji="'.$heart.'"><span>'.$heart.'</span><b>'.$cnt.'</b></button>';
        }
        $heartBtn = '<button type="button" class="itanoh-cmt-heart-btn'.($isLoved ? ' is-active' : '').'" data-emoji="'.$heart.'" title="Like" aria-label="Like">'
            .'<i class="bi bi-heart'.($isLoved ? '-fill' : '').'"></i></button>';
        $mineAttr = $isLoved ? $heart : '';
        return '<div class="itanoh-cmt-reacts" data-comment-id="'.$commentId.'" data-mine="'.htmlspecialchars($mineAttr, ENT_QUOTES, 'UTF-8').'">'
            .'<div class="itanoh-cmt-actions">'
            .$replyBtn
            .'<div class="itanoh-cmt-react-summary">'.$summary.'</div>'
            .'<div class="itanoh-cmt-actions-end">'
            .$deleteBtn
            .$heartBtn
            .'</div></div>'
            .'</div>';
    }

    public function delete_comment()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => 0]);
        }
        $userId = (int) $session->get('id');
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        $db = db_connect();
        $this->ensureCommentParentColumn($db);
        $this->ensureCommentReactionTable($db);

        $commentId = (int) ($this->request->getPost('comment_id') ?? 0);
        if ($commentId < 1) {
            return $this->response->setJSON(['ok' => 0, 'error' => 'invalid']);
        }

        $row = $db->query(
            "SELECT post_comment.id, post_comment.parent_id, post_comment.post_id, post_comment.user_id AS comment_user_id, posts.user_id AS post_owner_id
             FROM post_comment
             INNER JOIN posts ON posts.post_id = post_comment.post_id
             WHERE post_comment.id=".$commentId." LIMIT 1"
        )->getRow();
        if (empty($row)) {
            return $this->response->setJSON(['ok' => 0, 'error' => 'missing']);
        }

        $isOwner = ($userId === (int) $row->comment_user_id);
        $isPostOwner = ($userId === (int) $row->post_owner_id);
        if (!$isOwner && !$isPostOwner) {
            return $this->response->setStatusCode(403)->setJSON(['ok' => 0, 'error' => 'forbidden']);
        }

        $postId = (int) $row->post_id;
        $deleteIds = [$commentId];
        if (empty($row->parent_id) || (int) $row->parent_id === 0) {
            $kids = $db->query("SELECT id FROM post_comment WHERE parent_id=".$commentId)->getResult();
            foreach ($kids as $kid) {
                $deleteIds[] = (int) $kid->id;
            }
        }
        $idList = implode(',', array_map('intval', $deleteIds));
        $db->query("DELETE FROM comment_reaction WHERE comment_id IN (".$idList.")");
        $db->query("DELETE FROM post_comment WHERE id IN (".$idList.")");
        $count = (int) ($db->query("SELECT COUNT(id) AS c FROM post_comment WHERE post_id=".$postId)->getRow()->c ?? 0);

        return $this->response->setJSON([
            'ok' => 1,
            'comment_id' => $commentId,
            'deleted_ids' => $deleteIds,
            'post_id' => $postId,
            'count' => $count,
            'was_parent' => (empty($row->parent_id) || (int) $row->parent_id === 0) ? 1 : 0,
        ]);
    }

    public function mention_friends()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => 0, 'list' => []]);
        }
        $userId = (int) $session->get('id');
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        $db = db_connect();
        $keyword = trim((string) ($this->request->getGet('q') ?? ''));
        $limit = (int) ($this->request->getGet('limit') ?? 0);
        if ($limit < 1) {
            $limit = $keyword === '' ? 6 : 8;
        }
        if ($limit > 40) {
            $limit = 40;
        }
        $params = [$userId, $userId, $userId];
        $likeSql = '';
        if ($keyword !== '') {
            $like = '%' . $db->escapeLikeString($keyword) . '%';
            $likeSql = " AND (u.name LIKE ? ESCAPE '!' OR u.username LIKE ? ESCAPE '!')";
            $params[] = $like;
            $params[] = $like;
        }
        $sql = "SELECT DISTINCT u.user_id, u.name, u.username, u.profile_pic
            FROM users u
            INNER JOIN friend_request fr ON (
                (fr.request_by = u.user_id AND fr.request_to = ?)
                OR (fr.request_to = u.user_id AND fr.request_by = ?)
            )
            WHERE fr.request_status = 1
            AND u.account_status = '1'
            AND u.user_id != ?
            ".$likeSql."
            ORDER BY u.name ASC
            LIMIT ".$limit;
        $rows = $db->query($sql, $params)->getResult();
        $base = rtrim(base_url(), '/');
        $list = [];
        foreach ($rows as $row) {
            $pic = empty($row->profile_pic)
                ? $base.'/assets/images/user.jpg'
                : $base.'/'.ltrim((string) $row->profile_pic, '/');
            $list[] = [
                'id' => (int) $row->user_id,
                'name' => ucwords(strtolower((string) $row->name)),
                'username' => (string) ($row->username ?? ''),
                'pic' => $pic,
            ];
        }
        return $this->response->setJSON(['ok' => 1, 'list' => $list]);
    }

    public function add_comment_reaction()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => 0]);
        }
        $userId = (int) $session->get('id');
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        $db = db_connect();
        $this->ensureCommentReactionTable($db);

        $commentId = (int) ($this->request->getPost('comment_id') ?? 0);
        $emoji = trim((string) ($this->request->getPost('emoji') ?? ''));
        $allowed = $this->allowedCommentEmojis();
        if ($commentId < 1 || !in_array($emoji, $allowed, true)) {
            return $this->response->setJSON(['ok' => 0, 'error' => 'invalid']);
        }

        $comment = $db->query("SELECT id FROM post_comment WHERE id=".$commentId." LIMIT 1")->getRow();
        if (empty($comment)) {
            return $this->response->setJSON(['ok' => 0, 'error' => 'missing']);
        }

        $existing = $db->query("SELECT id, emoji FROM comment_reaction WHERE comment_id=".$commentId." AND user_id=".$userId." LIMIT 1")->getRow();
        $mine = '';
        if (!empty($existing)) {
            if ((string) $existing->emoji === $emoji) {
                $db->query("DELETE FROM comment_reaction WHERE id=".(int) $existing->id);
                $mine = '';
            } else {
                $db->query("UPDATE comment_reaction SET emoji=".$db->escape($emoji).", created_at=NOW() WHERE id=".(int) $existing->id);
                $mine = $emoji;
            }
        } else {
            $db->query("INSERT INTO comment_reaction (comment_id, user_id, emoji) VALUES (".$commentId.", ".$userId.", ".$db->escape($emoji).")");
            $mine = $emoji;
        }

        $rows = $db->query("SELECT emoji, COUNT(*) AS cnt FROM comment_reaction WHERE comment_id=".$commentId." GROUP BY emoji")->getResult();
        $counts = [];
        foreach ($rows as $row) {
            $counts[(string) $row->emoji] = (int) $row->cnt;
        }

        return $this->response->setJSON([
            'ok' => 1,
            'comment_id' => $commentId,
            'mine' => $mine,
            'counts' => $counts,
        ]);
    }
}