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

        // Home story tray = friends only (FB/IG). Public non-friends: view from their profile after search.
        $idSql = "SELECT u.user_id
            FROM users u
            INNER JOIN stories s ON s.user_id = u.user_id AND s.expires_at > ".$dateSql."
            WHERE u.user_id IN (
                SELECT IF(fr.request_by = ".$user_id.", fr.request_to, fr.request_by)
                FROM friend_request fr
                WHERE fr.request_status = 1 AND (fr.request_by = ".$user_id." OR fr.request_to = ".$user_id.")
            )
            AND u.user_id != ".$user_id."
            AND u.account_status = '1'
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
        $this->ensureStoryReactionTable($db);
        $this->ensureStoryCommentTable($db);
        $date = date('Y-m-d H:i:s');
        $cutoff = date('Y-m-d H:i:s', strtotime('-24 hours'));
        // Expire by expires_at OR older than 24h from created_at (safety).
        $sql = "SELECT * FROM stories
            WHERE expires_at < ".$db->escape($date)."
               OR created_at < ".$db->escape($cutoff);
        $query = $db->query($sql);
        $result = $query->getResult();
        if (!empty($result)) {
            foreach ($result as $res) {
                $story_id = (int) $res->id;
                itanoh_story_mark_removed($res, 'expired');

                if ($res->type == 'image') {
                    $img_path = $res->content;
                    $full_path = FCPATH . '/' . $img_path;
                    if ($img_path && is_file($full_path)) {
                        @unlink($full_path);
                    }
                }
                if ($res->type == 'video') {
                    $video_path = $res->content;
                    $thumbnail_path = $res->thumbnail;
                    $video_full_path = FCPATH . '/' . $video_path;
                    if ($video_path && is_file($video_full_path)) {
                        @unlink($video_full_path);
                    }
                    $thumbnail_full_path = FCPATH . '/' . $thumbnail_path;
                    if ($thumbnail_path && is_file($thumbnail_full_path)) {
                        @unlink($thumbnail_full_path);
                    }
                }

                $this->ensureStoryCommentReactionTable($db);
                $db->query('DELETE FROM story_viewer WHERE story_id='.$story_id);
                $db->query('DELETE FROM story_reaction WHERE story_id='.$story_id);
                $db->query(
                    'DELETE scr FROM story_comment_reaction scr
                     INNER JOIN story_comment sc ON sc.id = scr.comment_id
                     WHERE sc.story_id='.$story_id
                );
                $db->query('DELETE FROM story_comment WHERE story_id='.$story_id);
                $db->query('DELETE FROM stories WHERE id='.$story_id);
            }
        }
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
        itanoh_ensure_account_privacy_column($db);
        $date = date('Y-m-d H:i:s');
        $this->delete_story();
        $SignupModel = model(SignupModel::class);
        $user_id = (int) $this->session->id;
        $id = (int) ($id ?? 0);
        $usql1 = "SELECT * FROM users Where user_id='".$user_id."'";
        $uquery1 = $db->query($usql1); 
        $data['result'] = $uquery1->getRow();
        $usql = "SELECT * FROM users Where user_id='".$id."'";
        $uquery = $db->query($usql); 
        $data['row'] = $uquery->getRow();
        if (empty($data['row'])) {
            return $this->response->setStatusCode(404)->setBody('');
        }
        // Private accounts: only owner + friends (story audience later)
        $canSee = ((int) $data['row']->user_id === $user_id)
            || itanoh_is_account_public($data['row']->account_privacy ?? 'public');
        if (!$canSee) {
            $fr = $db->query(
                "SELECT 1 FROM friend_request
                 WHERE request_status=1
                   AND ((request_by=".$user_id." AND request_to=".$id.")
                     OR (request_to=".$user_id." AND request_by=".$id."))
                 LIMIT 1"
            )->getRow();
            $canSee = !empty($fr);
        }
        if (!$canSee) {
            $data['row']->story = [];
            return view('view-story', $data);
        }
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
                    $this->ensureStoryReactionTable($db);
                    $this->ensureStoryCommentTable($db);
                    $viewer_query = "SELECT users.user_id, users.name, users.username, users.profile_pic,
                            story_reaction.emoji AS reaction_emoji,
                            (
                                SELECT sc.comment
                                FROM story_comment sc
                                WHERE sc.story_id = story_viewer.story_id
                                  AND sc.user_id = story_viewer.viewer_id
                                ORDER BY sc.id DESC
                                LIMIT 1
                            ) AS comment_text
                        FROM story_viewer
                        JOIN users ON story_viewer.viewer_id = users.user_id
                        LEFT JOIN story_reaction
                            ON story_reaction.story_id = story_viewer.story_id
                           AND story_reaction.user_id = story_viewer.viewer_id
                        WHERE story_viewer.story_id='".(int) $story_id."'
                        ORDER BY story_viewer.id DESC";
                    $viewer_query11 = $db->query($viewer_query);
                    $viewer_result = $viewer_query11->getResult();
                    $res->viewer = $viewer_result;
                }
                $react = $this->getStoryReactionData($db, (int) $story_id, (int) $user_id);
                $res->reaction_counts = $react['counts'];
                $res->my_reaction = $react['mine'];
            }

        }

        $data['row']->story = $result;
        return view('view-story',$data);
    }

    private function ensureStoryReactionTable($db): void
    {
        static $ready = false;
        if ($ready) {
            return;
        }
        $db->query("CREATE TABLE IF NOT EXISTS story_reaction (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            story_id INT UNSIGNED NOT NULL,
            user_id INT UNSIGNED NOT NULL,
            emoji VARCHAR(16) NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_story_user (story_id, user_id),
            KEY idx_story_reaction_story (story_id),
            KEY idx_story_reaction_user (user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $ready = true;
    }

    private function ensureStoryCommentTable($db): void
    {
        static $ready = false;
        if ($ready) {
            return;
        }
        $db->query("CREATE TABLE IF NOT EXISTS story_comment (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            story_id INT UNSIGNED NOT NULL,
            user_id INT UNSIGNED NOT NULL,
            parent_id INT UNSIGNED NULL DEFAULT NULL,
            comment VARCHAR(500) NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            KEY idx_story_comment_story (story_id),
            KEY idx_story_comment_user (user_id),
            KEY idx_story_comment_parent (parent_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $col = $db->query("SHOW COLUMNS FROM story_comment LIKE 'parent_id'")->getRow();
        if (empty($col)) {
            $db->query("ALTER TABLE story_comment ADD COLUMN parent_id INT UNSIGNED NULL DEFAULT NULL AFTER user_id");
            $db->query("ALTER TABLE story_comment ADD KEY idx_story_comment_parent (parent_id)");
        }
        $ready = true;
    }

    private function allowedStoryEmojis(): array
    {
        return ['❤️'];
    }

    /**
     * Reply to story owner in chat only (Instagram DM reply). Does NOT create story comments.
     */
    public function add_story_comment()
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
        $storyId = (int) ($this->request->getPost('story_id') ?? 0);
        $text = trim((string) ($this->request->getPost('comment') ?? ''));
        if ($storyId < 1 || $text === '') {
            return $this->response->setJSON(['ok' => 0, 'error' => 'invalid']);
        }
        if (mb_strlen($text) > 500) {
            $text = mb_substr($text, 0, 500);
        }
        $story = $db->query(
            "SELECT s.id, s.user_id, s.type, s.content, s.thumbnail, s.expires_at, u.name AS owner_name
             FROM stories s
             INNER JOIN users u ON u.user_id = s.user_id
             WHERE s.id=".$storyId." LIMIT 1"
        )->getRow();
        if (empty($story)) {
            return $this->response->setJSON(['ok' => 0, 'error' => 'missing']);
        }
        $ownerId = (int) $story->user_id;
        if ($ownerId < 1 || $ownerId === $userId) {
            return $this->response->setJSON(['ok' => 0, 'error' => 'own']);
        }
        $chatId = $this->ensureChatBetween($db, $userId, $ownerId);
        if ($chatId < 1) {
            return $this->response->setJSON(['ok' => 0, 'error' => 'chat']);
        }
        $media = itanoh_story_media_thumb($story);
        $encoded = itanoh_story_chat_encode('reply', [
            'story_id' => $storyId,
            'thumb' => $media['thumb'],
            'owner' => (string) ($story->owner_name ?? ''),
            'owner_id' => $ownerId,
            'text' => $text,
            'type' => $media['type'],
            'expires_at' => (string) ($story->expires_at ?? ''),
        ]);
        $db->query("INSERT INTO `messge`(`chat_id`, `sender_id`, `msg`) VALUES (".$chatId.",".$userId.",".$db->escape($encoded).")");
        return $this->response->setJSON([
            'ok' => 1,
            'story_id' => $storyId,
            'owner_id' => $ownerId,
            'chat_id' => $chatId,
        ]);
    }

    /**
     * Public comment on the story (visible via 💬 modal). Does NOT go to chat.
     */
    public function post_story_comment()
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
        $this->ensureStoryCommentTable($db);
        $this->delete_story();
        $storyId = (int) ($this->request->getPost('story_id') ?? 0);
        $parentId = (int) ($this->request->getPost('parent_id') ?? 0);
        $text = trim((string) ($this->request->getPost('comment') ?? ''));
        if ($storyId < 1 || $text === '') {
            return $this->response->setJSON(['ok' => 0, 'error' => 'invalid']);
        }
        if (mb_strlen($text) > 500) {
            $text = mb_substr($text, 0, 500);
        }
        $date = date('Y-m-d H:i:s');
        $story = $db->query(
            "SELECT id, user_id FROM stories
             WHERE id=".$storyId." AND expires_at > ".$db->escape($date)."
             LIMIT 1"
        )->getRow();
        if (empty($story)) {
            return $this->response->setJSON(['ok' => 0, 'error' => 'missing']);
        }
        $ownerId = (int) $story->user_id;
        $isOwner = ($ownerId === $userId);
        // Only story owner can reply to comments.
        if ($parentId > 0 && !$isOwner) {
            return $this->response->setJSON(['ok' => 0, 'error' => 'forbidden']);
        }
        if ($parentId > 0) {
            $parent = $db->query(
                "SELECT id, story_id FROM story_comment
                 WHERE id=".$parentId." AND story_id=".$storyId."
                   AND (parent_id IS NULL OR parent_id=0)
                 LIMIT 1"
            )->getRow();
            if (empty($parent)) {
                return $this->response->setJSON(['ok' => 0, 'error' => 'parent']);
            }
        } else {
            $parentId = 0;
        }
        $canSee = $isOwner;
        if (!$canSee) {
            helper('privacy');
            $owner = $db->query("SELECT account_privacy FROM users WHERE user_id=".$ownerId." LIMIT 1")->getRow();
            $canSee = itanoh_is_account_public($owner->account_privacy ?? 'public');
            if (!$canSee) {
                $fr = $db->query(
                    "SELECT 1 FROM friend_request
                     WHERE request_status=1
                       AND ((request_by=".$userId." AND request_to=".$ownerId.")
                         OR (request_to=".$userId." AND request_by=".$ownerId."))
                     LIMIT 1"
                )->getRow();
                $canSee = !empty($fr);
            }
        }
        if (!$canSee) {
            return $this->response->setJSON(['ok' => 0, 'error' => 'forbidden']);
        }
        $parentSql = $parentId > 0 ? (string) $parentId : 'NULL';
        $db->query(
            "INSERT INTO story_comment (story_id, user_id, parent_id, comment) VALUES ("
            .$storyId.",".$userId.",".$parentSql.",".$db->escape($text).")"
        );
        $commentId = (int) $db->insertID();
        $me = $db->query("SELECT name, profile_pic FROM users WHERE user_id=".$userId." LIMIT 1")->getRow();
        $base = rtrim(base_url(), '/');
        $pic = empty($me->profile_pic ?? null)
            ? $base.'/assets/images/user.jpg'
            : $base.'/'.ltrim((string) $me->profile_pic, '/');
        return $this->response->setJSON([
            'ok' => 1,
            'comment' => [
                'id' => $commentId,
                'parent_id' => $parentId,
                'name' => ucfirst((string) ($me->name ?? 'User')),
                'pic' => $pic,
                'text' => $text,
                'mine' => 1,
                'loved' => 0,
                'likes' => 0,
                'is_reply' => $parentId > 0 ? 1 : 0,
            ],
            'is_owner' => $isOwner ? 1 : 0,
        ]);
    }

    /**
     * Live story comments for owner (Instagram-style floating bubbles).
     */
    public function story_live_comments()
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
        $this->ensureStoryCommentTable($db);
        $storyId = (int) ($this->request->getGet('story_id') ?? 0);
        $afterId = (int) ($this->request->getGet('after_id') ?? 0);
        if ($storyId < 1) {
            return $this->response->setJSON(['ok' => 0, 'list' => []]);
        }
        $story = $db->query("SELECT id, user_id FROM stories WHERE id=".$storyId." LIMIT 1")->getRow();
        if (empty($story) || (int) $story->user_id !== $userId) {
            return $this->response->setJSON(['ok' => 0, 'list' => []]);
        }
        $rows = $db->query(
            "SELECT sc.id, sc.comment, sc.user_id, u.name, u.profile_pic
             FROM story_comment sc
             INNER JOIN users u ON u.user_id = sc.user_id
             WHERE sc.story_id=".$storyId." AND sc.id > ".$afterId."
             ORDER BY sc.id ASC
             LIMIT 20"
        )->getResult();
        return $this->response->setJSON(['ok' => 1, 'list' => $this->mapStoryCommentRows($db, $rows, $userId)]);
    }

    /**
     * Full comment list for a story (shown on the story like Instagram).
     */
    public function story_comments()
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
        $this->ensureStoryCommentTable($db);
        $this->delete_story();
        $storyId = (int) ($this->request->getGet('story_id') ?? 0);
        if ($storyId < 1) {
            return $this->response->setJSON(['ok' => 0, 'list' => []]);
        }
        $date = date('Y-m-d H:i:s');
        $story = $db->query(
            "SELECT id, user_id FROM stories
             WHERE id=".$storyId." AND expires_at > ".$db->escape($date)."
             LIMIT 1"
        )->getRow();
        if (empty($story)) {
            return $this->response->setJSON(['ok' => 0, 'list' => [], 'error' => 'expired']);
        }
        $ownerId = (int) $story->user_id;
        $canSee = ($ownerId === $userId);
        if (!$canSee) {
            helper('privacy');
            $owner = $db->query("SELECT account_privacy FROM users WHERE user_id=".$ownerId." LIMIT 1")->getRow();
            $canSee = itanoh_is_account_public($owner->account_privacy ?? 'public');
            if (!$canSee) {
                $fr = $db->query(
                    "SELECT 1 FROM friend_request
                     WHERE request_status=1
                       AND ((request_by=".$userId." AND request_to=".$ownerId.")
                         OR (request_to=".$userId." AND request_by=".$ownerId."))
                     LIMIT 1"
                )->getRow();
                $canSee = !empty($fr);
            }
        }
        if (!$canSee) {
            return $this->response->setJSON(['ok' => 0, 'list' => []]);
        }
        $this->ensureStoryCommentReactionTable($db);
        $topRows = $db->query(
            "SELECT sc.id, sc.comment, sc.user_id, sc.parent_id, u.name, u.profile_pic
             FROM story_comment sc
             INNER JOIN users u ON u.user_id = sc.user_id
             WHERE sc.story_id=".$storyId."
               AND (sc.parent_id IS NULL OR sc.parent_id=0)
             ORDER BY sc.id DESC
             LIMIT 50"
        )->getResult();
        $topRows = array_reverse($topRows);
        $list = $this->mapStoryCommentRows($db, $topRows, $userId);
        $topIds = [];
        foreach ($list as $item) {
            $topIds[] = (int) $item['id'];
        }
        $repliesByParent = [];
        if (!empty($topIds)) {
            $replyRows = $db->query(
                "SELECT sc.id, sc.comment, sc.user_id, sc.parent_id, u.name, u.profile_pic
                 FROM story_comment sc
                 INNER JOIN users u ON u.user_id = sc.user_id
                 WHERE sc.story_id=".$storyId."
                   AND sc.parent_id IN (".implode(',', $topIds).")
                 ORDER BY sc.id ASC"
            )->getResult();
            $mappedReplies = $this->mapStoryCommentRows($db, $replyRows, $userId);
            foreach ($mappedReplies as $reply) {
                $pid = (int) ($reply['parent_id'] ?? 0);
                if ($pid < 1) {
                    continue;
                }
                if (!isset($repliesByParent[$pid])) {
                    $repliesByParent[$pid] = [];
                }
                $reply['is_reply'] = 1;
                $repliesByParent[$pid][] = $reply;
            }
        }
        foreach ($list as &$item) {
            $cid = (int) $item['id'];
            $item['is_reply'] = 0;
            $item['replies'] = $repliesByParent[$cid] ?? [];
        }
        unset($item);
        return $this->response->setJSON([
            'ok' => 1,
            'list' => $list,
            'is_owner' => ($ownerId === $userId) ? 1 : 0,
        ]);
    }

    /**
     * Delete own story comment only (does NOT remove chat message).
     */
    public function delete_story_comment()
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
        $this->ensureStoryCommentTable($db);
        $this->ensureStoryCommentReactionTable($db);
        $commentId = (int) ($this->request->getPost('comment_id') ?? 0);
        if ($commentId < 1) {
            return $this->response->setJSON(['ok' => 0, 'error' => 'invalid']);
        }
        $row = $db->query(
            "SELECT id, user_id FROM story_comment WHERE id=".$commentId." LIMIT 1"
        )->getRow();
        if (empty($row)) {
            return $this->response->setJSON(['ok' => 0, 'error' => 'missing']);
        }
        if ((int) $row->user_id !== $userId) {
            return $this->response->setJSON(['ok' => 0, 'error' => 'forbidden']);
        }
        $childIds = [];
        $children = $db->query("SELECT id FROM story_comment WHERE parent_id=".$commentId)->getResult();
        foreach ($children as $child) {
            $childIds[] = (int) $child->id;
        }
        $allIds = array_merge([$commentId], $childIds);
        $idList = implode(',', $allIds);
        $db->query('DELETE FROM story_comment_reaction WHERE comment_id IN ('.$idList.')');
        if (!empty($childIds)) {
            $db->query('DELETE FROM story_comment WHERE parent_id='.$commentId);
        }
        $db->query('DELETE FROM story_comment WHERE id='.$commentId.' AND user_id='.$userId);
        return $this->response->setJSON(['ok' => 1, 'comment_id' => $commentId]);
    }

    /**
     * Heart reaction on a story comment.
     */
    public function add_story_comment_reaction()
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
        $this->ensureStoryCommentTable($db);
        $this->ensureStoryCommentReactionTable($db);
        $commentId = (int) ($this->request->getPost('comment_id') ?? 0);
        $emoji = trim((string) ($this->request->getPost('emoji') ?? '❤️'));
        if ($commentId < 1 || $emoji !== '❤️') {
            return $this->response->setJSON(['ok' => 0, 'error' => 'invalid']);
        }
        $comment = $db->query("SELECT id FROM story_comment WHERE id=".$commentId." LIMIT 1")->getRow();
        if (empty($comment)) {
            return $this->response->setJSON(['ok' => 0, 'error' => 'missing']);
        }
        $existing = $db->query(
            "SELECT id FROM story_comment_reaction
             WHERE comment_id=".$commentId." AND user_id=".$userId." LIMIT 1"
        )->getRow();
        $loved = 0;
        if (!empty($existing)) {
            $db->query('DELETE FROM story_comment_reaction WHERE id='.(int) $existing->id);
        } else {
            $db->query(
                "INSERT INTO story_comment_reaction (comment_id, user_id, emoji) VALUES ("
                .$commentId.",".$userId.",".$db->escape($emoji).")"
            );
            $loved = 1;
        }
        $cntRow = $db->query(
            "SELECT COUNT(*) AS cnt FROM story_comment_reaction WHERE comment_id=".$commentId
        )->getRow();
        return $this->response->setJSON([
            'ok' => 1,
            'comment_id' => $commentId,
            'loved' => $loved,
            'likes' => (int) ($cntRow->cnt ?? 0),
        ]);
    }

    private function ensureStoryCommentReactionTable($db): void
    {
        static $ready = false;
        if ($ready) {
            return;
        }
        $db->query("CREATE TABLE IF NOT EXISTS story_comment_reaction (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            comment_id INT UNSIGNED NOT NULL,
            user_id INT UNSIGNED NOT NULL,
            emoji VARCHAR(16) NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uniq_story_cmt_user (comment_id, user_id),
            KEY idx_story_cmt_react_comment (comment_id),
            KEY idx_story_cmt_react_user (user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $ready = true;
    }

    private function mapStoryCommentRows($db, array $rows, int $viewerId = 0): array
    {
        $this->ensureStoryCommentReactionTable($db);
        $base = rtrim(base_url(), '/');
        $ids = [];
        foreach ($rows as $row) {
            $cid = (int) ($row->id ?? 0);
            if ($cid > 0) {
                $ids[] = $cid;
            }
        }
        $likeMap = [];
        $mineMap = [];
        if (!empty($ids)) {
            $idList = implode(',', $ids);
            $cntRows = $db->query(
                "SELECT comment_id, COUNT(*) AS cnt
                 FROM story_comment_reaction
                 WHERE comment_id IN (".$idList.")
                 GROUP BY comment_id"
            )->getResult();
            foreach ($cntRows as $cr) {
                $likeMap[(int) $cr->comment_id] = (int) $cr->cnt;
            }
            if ($viewerId > 0) {
                $mineRows = $db->query(
                    "SELECT comment_id FROM story_comment_reaction
                     WHERE user_id=".$viewerId." AND comment_id IN (".$idList.")"
                )->getResult();
                foreach ($mineRows as $mr) {
                    $mineMap[(int) $mr->comment_id] = 1;
                }
            }
        }
        $list = [];
        foreach ($rows as $row) {
            $pic = empty($row->profile_pic)
                ? $base.'/assets/images/user.jpg'
                : $base.'/'.ltrim((string) $row->profile_pic, '/');
            $uid = (int) ($row->user_id ?? 0);
            $cid = (int) $row->id;
            $list[] = [
                'id' => $cid,
                'user_id' => $uid,
                'parent_id' => (int) ($row->parent_id ?? 0),
                'name' => ucfirst((string) $row->name),
                'pic' => $pic,
                'text' => (string) $row->comment,
                'mine' => ($viewerId > 0 && $uid === $viewerId) ? 1 : 0,
                'loved' => !empty($mineMap[$cid]) ? 1 : 0,
                'likes' => (int) ($likeMap[$cid] ?? 0),
            ];
        }
        return $list;
    }

    /**
     * Send a story to selected friends via chat (Instagram-style).
     */
    public function send_story_to_friends()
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
        $storyId = (int) ($this->request->getPost('story_id') ?? 0);
        $friendIds = $this->request->getPost('friend_ids');
        if (!is_array($friendIds)) {
            $friendIds = [];
        }
        $friendIds = array_values(array_unique(array_filter(array_map('intval', $friendIds), static function ($id) {
            return $id > 0;
        })));
        if ($storyId < 1 || empty($friendIds)) {
            return $this->response->setJSON(['ok' => 0, 'error' => 'invalid']);
        }
        if (count($friendIds) > 20) {
            $friendIds = array_slice($friendIds, 0, 20);
        }
        $story = $db->query(
            "SELECT s.id, s.user_id, s.type, s.content, s.thumbnail, s.expires_at, u.name AS owner_name
             FROM stories s
             INNER JOIN users u ON u.user_id = s.user_id
             WHERE s.id=".$storyId." LIMIT 1"
        )->getRow();
        if (empty($story)) {
            return $this->response->setJSON(['ok' => 0, 'error' => 'missing']);
        }
        // Only the story owner can send their story to friends.
        if ((int) $story->user_id !== $userId) {
            return $this->response->setJSON(['ok' => 0, 'error' => 'forbidden']);
        }
        $sent = 0;
        $media = itanoh_story_media_thumb($story);
        $payload = [
            'story_id' => $storyId,
            'thumb' => $media['thumb'],
            'owner' => (string) ($story->owner_name ?? ''),
            'owner_id' => (int) $story->user_id,
            'text' => '',
            'type' => $media['type'],
            'expires_at' => (string) ($story->expires_at ?? ''),
        ];
        foreach ($friendIds as $friendId) {
            if ($friendId === $userId) {
                continue;
            }
            $isFriend = $db->query(
                "SELECT 1 FROM friend_request
                 WHERE request_status=1
                   AND ((request_by=".$userId." AND request_to=".$friendId.")
                     OR (request_to=".$userId." AND request_by=".$friendId."))
                 LIMIT 1"
            )->getRow();
            if (empty($isFriend)) {
                continue;
            }
            $chatId = $this->ensureChatBetween($db, $userId, $friendId);
            if ($chatId < 1) {
                continue;
            }
            $encoded = itanoh_story_chat_encode('share', $payload);
            $db->query("INSERT INTO `messge`(`chat_id`, `sender_id`, `msg`) VALUES (".$chatId.",".$userId.",".$db->escape($encoded).")");
            $sent++;
        }
        return $this->response->setJSON(['ok' => 1, 'sent' => $sent]);
    }

    private function ensureChatBetween($db, int $userId, int $otherId): int
    {
        if ($userId < 1 || $otherId < 1 || $userId === $otherId) {
            return 0;
        }
        $chat = $db->query(
            "SELECT id FROM chats
             WHERE (sender_id=".$userId." AND receiver_id=".$otherId.")
                OR (sender_id=".$otherId." AND receiver_id=".$userId.")
             ORDER BY id DESC LIMIT 1"
        )->getRow();
        if (!empty($chat)) {
            return (int) $chat->id;
        }
        $db->query("INSERT INTO `chats`(`sender_id`, `receiver_id`) VALUES (".$userId.",".$otherId.")");
        return (int) $db->insertID();
    }

    private function getStoryReactionData($db, int $storyId, int $userId): array
    {
        $this->ensureStoryReactionTable($db);
        $mineRow = $db->query("SELECT emoji FROM story_reaction WHERE story_id=".$storyId." AND user_id=".$userId." LIMIT 1")->getRow();
        return [
            'counts' => [],
            'mine' => $mineRow ? (string) $mineRow->emoji : '',
        ];
    }

    private function renderStoryReactionHtml(int $storyId, array $data): string
    {
        return view('story_react_bar', [
            'storyId' => $storyId,
            'mine' => $data['mine'] ?? '',
        ]);
    }

    public function add_story_reaction()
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
        $this->ensureStoryReactionTable($db);
        $storyId = (int) ($this->request->getPost('story_id') ?? 0);
        $emoji = trim((string) ($this->request->getPost('emoji') ?? ''));
        $allowed = $this->allowedStoryEmojis();
        if ($storyId < 1 || !in_array($emoji, $allowed, true)) {
            return $this->response->setJSON(['ok' => 0, 'error' => 'invalid']);
        }
        $story = $db->query("SELECT id, user_id FROM stories WHERE id=".$storyId." LIMIT 1")->getRow();
        if (empty($story)) {
            return $this->response->setJSON(['ok' => 0, 'error' => 'missing']);
        }
        if ((int) $story->user_id === $userId) {
            return $this->response->setJSON(['ok' => 0, 'error' => 'own']);
        }
        $existing = $db->query("SELECT id, emoji FROM story_reaction WHERE story_id=".$storyId." AND user_id=".$userId." LIMIT 1")->getRow();
        $mine = '';
        if (!empty($existing)) {
            if ((string) $existing->emoji === $emoji) {
                $db->query("DELETE FROM story_reaction WHERE id=".(int) $existing->id);
                $mine = '';
            } else {
                $db->query("UPDATE story_reaction SET emoji=".$db->escape($emoji).", created_at=NOW() WHERE id=".(int) $existing->id);
                $mine = $emoji;
            }
        } else {
            $db->query("INSERT INTO story_reaction (story_id, user_id, emoji) VALUES (".$storyId.", ".$userId.", ".$db->escape($emoji).")");
            $mine = $emoji;
        }
        $data = $this->getStoryReactionData($db, $storyId, $userId);
        return $this->response->setJSON([
            'ok' => 1,
            'story_id' => $storyId,
            'mine' => $mine,
            'counts' => [],
            'html' => $this->renderStoryReactionHtml($storyId, $data),
        ]);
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
        if (empty($row)) {
            return true;
        }
        itanoh_story_mark_removed($row, 'deleted');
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
        
        $storyId = (int) $id;
        $this->ensureStoryReactionTable($db);
        $this->ensureStoryCommentTable($db);
        $this->ensureStoryCommentReactionTable($db);
        // Story-side cleanup only — chat messages stay.
        $db->query('DELETE FROM story_viewer WHERE story_id='.$storyId);
        $db->query('DELETE FROM story_reaction WHERE story_id='.$storyId);
        $db->query(
            'DELETE scr FROM story_comment_reaction scr
             INNER JOIN story_comment sc ON sc.id = scr.comment_id
             WHERE sc.story_id='.$storyId
        );
        $db->query('DELETE FROM story_comment WHERE story_id='.$storyId);
        $db->query('DELETE FROM stories WHERE id='.$storyId);
        return true;
    }
}