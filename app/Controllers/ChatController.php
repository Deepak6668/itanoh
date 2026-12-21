<?php

namespace App\Controllers;

use App\Models\SignupModel;
use App\Models\ChatModel;
use App\Models\CommentModel;
use Config\Services;
$encrypter = \Config\Services::encrypter();


class ChatController extends BaseController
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

    public function index()
    {
        return view('welcome_message');
    }
    public function chat_message()
    {
        //echo "sds"; die;
        $session = session();
        //print_r($session); die;
        //echo $session->get('isLoggedIn'); die;
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $PostModel = model(PostModel::class);

        $db = db_connect();
        $user_id = $this->session->id;

        extract($_POST);
        //print_r($_GET); die;
        $sql = "SELECT * FROM users WHERE user_id='".$id."'";
        $query = $db->query($sql);
        
        if(!empty($query))
        {
            $html_to_append = '';
            $sql1 = "SELECT name,user_id,profile_pic,username,msg, messge.submit_date as submit_date, chats.sender_id as sendMsg,img, chats.receiver_id as receMsg FROM `chats` INNER JOIN messge ON chats.id=messge.chat_id INNER JOIN users ON chats.sender_id=users.user_id  WHERE (chats.sender_id='".$id."' AND chats.receiver_id='".$user_id."') OR (chats.sender_id='".$user_id."' AND chats.receiver_id='".$id."') GROUP BY messge.id";

            $query1 = $db->query($sql1);
            $count = $query1->getNumRows();
            $img = '';
            $tag_txt = '';
            $txt = '';
            if($count != 0)
            {
                $result1 = $query1->getResult();
                $result = $query->getRow();
                foreach($result1 as $val)
                {
                    if($result->profile_pic == null)
                    {
                        $img = base_url() . '/assets/images/user.jpg';
                    }
                    else
                    {
                        $img = $result->profile_pic;
                    }
                    if($val->sendMsg == $user_id)
                    {
                        $tag_txt = '<p class="sendMsg 44">';
                    }
                    elseif($val->receMsg == $user_id)
                    {
                        $tag_txt = '<p class="receMsg">';
                    }

                    if($val->img == null)
                    {
                        if($val->msg == null)
                        {}
                        else{
                            $txt .= $tag_txt.itanoh_format_chat_msg_html($val->msg, $val->submit_date ?? null).'</p>';
                        }
                    }
                    else
                    {
                        $txt .= $tag_txt.'<img src="'.base64_decode($val->img).'" class="img-fluid">';
                    }

                    $html_to_append = '<div class="wrapper '.$result->user_id.'" id="remove_div'.$result->user_id.'">
                        <div class="chat-box" id="live_chat'.$result->user_id.'">
                            <div class="chat-head align-items-center d-flex">
                                <div class="align-items-center d-flex profile w-100">
                                    <div class="me-2">
                                        <div class="img1">
                                            <img src="'.$img.'" title="Expand Arrow" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="w-100">
                                        <h5 class="fs-6 fw-500 mb-0">'.$result->name.'</h5>
                                    </div>
                                </div>
                                <div class="ms-2 d-flex">
                                    <a href="javascript:void(0);" onclick="close_dash('.$result->user_id.');" class="right-icons link"><i class="fa-solid fa-minus"></i></a>
                                    <a href="javascript:void(0);" onclick="close_div('.$result->user_id.');" class="right-icons link ms-3"><i class="fa-solid fa-times"></i></a>
                                </div>
                                
                            </div>

                            <div class="chat-body scrollbar" id="chat_body'.$result->user_id.'">
                                <div class="msg-insert">
                                <div class="add_chat">
                                    '.$txt.'
                                    </div>
                                    <div class="new_chat" id="new_chat'.$result->user_id.'"></div>
                                    <button type="hidden" class="new_chat_id" id="new_chat_ids'.$result->user_id.'" value="'.$result->user_id.'"></button>
                                </div>
                            </div>
                                
                            <div class="chat-text">
                                <textarea class="'.$result->user_id.'" onkeydown="submit_text(this)" placeholder="Send"></textarea>
                            </div>
                        </div>
                    </div>';
                }
                echo $html_to_append;
            }
            elseif($count == 0)
            {
                $result = $query->getRow();

                $html_to_append = '';
                $msgg = '';
                
                if($result->profile_pic == null)
                {
                    $img = base_url() . '/assets/images/user.jpg';
                }
                else
                {
                    $img = $result->profile_pic;
                }
                if(isset($result->msg) && $result->msg != '' && $result->msg != null)
                {
                    $msgg = $result->msg;
                }
                else
                {
                    $msgg = '';
                }
                $html_to_append = '<div class="wrapper" id="live_chat'.$result->user_id.'">
                    <div class="chat-box">
                        <div class="chat-head align-items-center d-flex">
                            <div class="align-items-center d-flex profile w-100">
                                <div class="me-2">
                                    <div class="img1">
                                        <img src="'.$img.'" title="Expand Arrow" class="img-fluid">
                                    </div>
                                </div>
                                <div class="w-100">
                                    <h5 class="fs-6 fw-500 mb-0">'.$result->name.'</h5>
                                </div>
                            </div>
                            <div class="ms-2 d-flex">
                                <a href="javascript:void(0);" onclick="close_dash('.$result->user_id.');" class="right-icons link"><i class="fa-solid fa-minus"></i></a>
                                <a href="javascript:void(0);" onclick="close_div('.$result->user_id.');" class="right-icons link ms-3"><i class="fa-solid fa-times"></i></a>
                            </div>
                            
                        </div>

                        <div class="chat-body scrollbar" id="chat_body'.$result->user_id.'">
                            <div class="msg-insert">
                                <p class="text-muted">'.$msgg .'</p>
                                <div id="new_chat"></div>
                            </div>
                        </div>

                        <div class="chat-text">
                            <textarea class="'.$result->user_id.'" onkeydown="submit_text(this)" placeholder="Send"></textarea>
                        </div>
                    </div>
                </div>';
                echo $html_to_append;
            }
               
            //}
        }
        else
        {
            echo "0"; die;
        }
    }

    public function msg_notification()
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
        $db = db_connect();
        $sql = "SELECT * FROM readed_msg WHERE receiver='".$user_id."'";
        $query = $db->query($sql);
        $result = $query->getRow();
        if(!empty($result))
        {
            echo "msg";
        }
        else
        {
            echo "no";
        }
    }

    public function show_chat()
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
       
        if(isset($id) && $id != '')
        {
        /*$sql = "SELECT name,user_id,profile_pic,username,msg, chats.sender_id as sendMsg, chats.receiver_id as receMsg,img FROM `chats` INNER JOIN messge ON chats.id=messge.chat_id INNER JOIN users ON chats.sender_id=users.user_id WHERE (chats.sender_id='".$id."' AND chats.receiver_id='".$user_id."') OR (chats.sender_id='".$user_id."' AND chats.receiver_id='".$id."') AND submit_date >= timestamp(CURRENT_DATE()) AND submit_date < timestamp(DATE_ADD(CURRENT_DATE(), INTERVAL 5 SECOND)) GROUP BY messge.id ORDER BY messge.id ASC";*/

        $sql = "SELECT name,user_id,profile_pic,username,msg, messge.submit_date as submit_date, chats.sender_id as sendMsg, chats.receiver_id as receMsg,img FROM `chats` INNER JOIN messge ON chats.id=messge.chat_id INNER JOIN users ON chats.sender_id=users.user_id WHERE (chats.sender_id='".$id."' AND chats.receiver_id='".$user_id."') OR (chats.sender_id='".$user_id."' AND chats.receiver_id='".$id."')  GROUP BY messge.id ORDER BY messge.id ASC";

        $query = $db->query($sql);
        $result = $query->getResult();
        //print_r($result); die;

        $html_to_append = '';

        $link = '';
        $img = '';
        $tag_txt = '';
        foreach($result as $val)
        {

            if($val->user_id == $user_id)
            {
                $link = base_url() . '/profile';
            }
            else
            {
                $link = base_url() . '/' . $val->username;
            }

            if($val->profile_pic == null)
            {
                $img = base_url().'/'.'assets/images/user.jpg';
            }
            else
            {
                $img = base_url().'/'.$val->profile_pic;
            }
            if($val->sendMsg == $user_id)
            {
                $tag_txt = '<div class="response_div '.$id.'"><p class="sendMsg">';
            }
            elseif($val->receMsg == $user_id)
            {
                $tag_txt = '<p class="receMsg">';
            }
            //$return_id = $val->user_id;

            if($val->img == null)
            {
                if($val->msg == null)
                {}
                else{
                $html_to_append .= $tag_txt .itanoh_format_chat_msg_html($val->msg, $val->submit_date ?? null).'</p>
                    </div>';
                }
            }
            else
            {
                $html_to_append .= $tag_txt . '<img src="'.base64_decode($val->img).'" class="img-fluid"></p>
                    </div>';
            }
        }
        echo json_encode(array('html'=>$html_to_append,'id'=>$id));
    }
        //echo $html_to_append;
        

    }

    public function add_new_chat($id=null)
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $db = db_connect();
        $q = "SELECT * FROM users WHERE md5(user_id)='".$id."'";
        $que = $db->query($q);
        $val = $que->getRow();

        if(!empty($val))
        {
            $ids = $val->user_id;

            $user_id = $this->session->id;
            $select = "SELECT * FROM chats WHERE (sender_id='".$user_id."' AND receiver_id='".$id."') OR(receiver_id='".$user_id."' AND sender_id='".$id."')";
            $query = $db->query($select);

            if(!empty($query))
            {
                $sql = "INSERT INTO `chats`(`sender_id`, `receiver_id`) VALUES ('".$user_id."','".$id."')";
                $query1 = $db->query($sql);
                $code = md5($ids);
        
                if(!empty($query))
                {
                    echo 'chats/'.$code;
                    die();
                    return redirect()->to('chats/'.$code);
                    // return redirect(base_url()); 
                }
                else
                {
                    return redirect(base_url().'/chats');
                }
            }
            else
            {
                return redirect(base_url().'/chats');
            }
        }
        else
        {
            return redirect(base_url().'/chats');
        }
    }

    public function add_chat()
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

        $sql = "SELECT * FROM users WHERE user_id='".$id."'";
        $query = $db->query($sql);

        if(!empty($query))
        {
            if($id!=0)
            {
            $sql = "INSERT INTO `chats`(`sender_id`, `receiver_id`) VALUES ('".$user_id."','".$id."')";
            $query = $db->query($sql);
            $last_chat_id = $db->insertID();

            if(!empty($query))
            {
                $chat_txt = base64_encode($chat_txt);
                $sql = "INSERT INTO `messge`(`chat_id`, `sender_id`, `msg`) VALUES ('".$last_chat_id."','".$user_id."','".$chat_txt."')";
                $query = $db->query($sql);

                $html_to_append = '';

                if(!empty($query))
                {
                    $sql = "SELECT name,user_id,profile_pic,username,msg, messge.submit_date as submit_date, chats.sender_id as sendMsg, chats.receiver_id as receMsg FROM `chats` INNER JOIN messge ON chats.id=messge.chat_id INNER JOIN users ON chats.sender_id=users.user_id WHERE (chats.sender_id='".$id."' AND chats.receiver_id='".$user_id."') OR (chats.sender_id='".$user_id."' AND chats.receiver_id='".$id."') GROUP BY messge.id ORDER BY messge.id DESC";
                    $query = $db->query($sql);
                    $val = $query->getRow();

                    if($val->user_id == $user_id)
                    {
                        $link = base_url() . '/profile';
                    }
                    else
                    {
                        $link = base_url() . '/' . $val->username;
                    }

                    if($val->profile_pic == null)
                    {
                        $img = base_url() . '/assets/images/user.jpg';
                    }
                    else
                    {
                        $img = base_url().'/'.$val->profile_pic;
                    }

                    if($val->sendMsg == $user_id)
                    {
                        $tag_txt = '<p class="sendMsg">';
                    }
                    elseif($val->receMsg == $user_id)
                    {
                        $tag_txt = '<p class="receMsg">';
                    }

                    $txt = itanoh_format_chat_msg_html($val->msg, $val->submit_date ?? null).'</p>';
                    $html_to_append .= $tag_txt.$txt.'
                                    <div id="new_chat"></div>';

                         /*side chat list*/
                    $sqlchat = "SELECT * FROM users WHERE user_id='".$val->receMsg."'";
                    $querychat = $db->query($sqlchat);

                    $chatdata = $querychat->getRow();

                   if($chatdata->profile_pic == null)
                    {
                        $chatimg = base_url().'/assets/images/user.jpg';
                    }
                    else
                    {
                        $chatimg = base_url().'/'.$chatdata->profile_pic;
                    }


                    $chat_data = '<div class="pages-box d-flex align-items-center">
        <div class="me-3"><img src="'.$chatimg.'" class="img-fluid user" alt=""></div><div class="w-100"> <a class="open_chat" id="'.$chatdata->user_id.'"></a><h6 class="mb-0 fw-normal"><a class="open_chat" id="'.$chatdata->user_id.'">'.$chatdata->name.' <span class="float-end text-muted fs-12"><i class="fa-solid fa-circle float-end"></i><span id="chat_msgs"></span> </span></a></h6></div></div>';

                        echo json_encode(array('html'=>$html_to_append,'id'=>$id,'chat_data'=>$chat_data));
                        //echo $html_to_append;
                    }
                }
            }
        }
    }

    public function user_chat()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $PostModel = model(PostModel::class);

        $db = db_connect();
        $user_id = $this->session->id;

        extract($_GET);

        $sql = "SELECT * FROM users WHERE user_id='".$id."'";
        $query = $db->query($sql);
        if(!empty($query))
        {
            $sql = "INSERT INTO `chats`(`sender_id`, `receiver_id`) VALUES ('".$user_id."','".$id."')";
            $query = $db->query($sql);
            $last_chat_id = $db->insertID();

            if(!empty($query))
            {
                $chat_txt = base64_encode($chat_txt);
                $sql = "INSERT INTO `messge`(`chat_id`, `sender_id`, `msg`) VALUES ('".$last_chat_id."','".$user_id."','".$chat_txt."')";
                $query = $db->query($sql);

                $html_to_append = '';

                if(!empty($query))
                {
                    $sql = "SELECT messge.id as id,messge.sender_id as sender_id,messge.submit_date as submit_date,name,user_id,profile_pic,username,msg, chats.sender_id as sendMsg, chats.receiver_id as receMsg FROM `chats` INNER JOIN messge ON chats.id=messge.chat_id INNER JOIN users ON chats.sender_id=users.user_id WHERE (chats.sender_id='".$id."' AND chats.receiver_id='".$user_id."') OR (chats.sender_id='".$user_id."' AND chats.receiver_id='".$id."') GROUP BY messge.id ORDER BY messge.id DESC";
                    $query = $db->query($sql);
                    $val = $query->getRow();

                    $sql1 = "INSERT INTO `readed_msg`(`receiver`,`sender`,`msg_id`) VALUES ('".$id."','".$user_id."','".$val->id."')";
                    $query1 = $db->query($sql1);
                    
                    $sql11 = "DELETE FROM readed_msg Where receiver='".$user_id."' AND sender='".$id."'";
                    $query11 = $db->query($sql11);
                    
                        if($val->user_id == $user_id)
                        {
                            $link = base_url() . '/profile';
                        }
                        else
                        {
                            $link = base_url() . '/' . $val->username;
                        }

                        if($val->profile_pic == null)
                        {
                            $img = base_url() . '/' . 'assets/images/user.jpg';
                        }
                        else
                        {
                            $img = base_url() . '/' . $val->profile_pic;
                        }

                        if($val->sendMsg == $user_id)
                        {
                            $tag_txt = '<div class="sendMsg msgDiv" id="'.$val->id.','.$val->user_id.','.$val->receMsg.'">';
                        }
                        elseif($val->receMsg == $user_id)
                        {
                            $tag_txt = '<div class="receMsg msgDiv" id="'.$val->id.','.$val->user_id.','.$val->receMsg.'">';
                        }
                        
                        $html_to_append .= $tag_txt . '<div class="in mb-0" onclick="get_time_date(this)">'.itanoh_format_chat_msg_html($val->msg, $val->submit_date ?? null).'</div>
                                </div>';

                    /*side chat list*/

                    $sqlchat = "SELECT * FROM users WHERE user_id='".$val->receMsg."'";
                    $querychat = $db->query($sqlchat);

                    $chatdata = $querychat->getRow();

                   if($chatdata->profile_pic == null)
                    {
                        $chatimg = base_url() . '/' . 'assets/images/user.jpg';
                    }
                    else
                    {
                        $chatimg = base_url() . '/' . $chatdata->profile_pic;
                    }

                    
                    $chatHash = md5((string) $chatdata->user_id);
                    $chatName = htmlspecialchars(ucwords(strtolower((string) $chatdata->name)), ENT_QUOTES, 'UTF-8');
                    $preview = htmlspecialchars(base64_decode((string) $val->msg), ENT_QUOTES, 'UTF-8');
                    $chat_data = '<div class="itanoh-chat-row" id="chats'.$chatdata->user_id.'" data-name="'.htmlspecialchars(strtolower((string) $chatdata->name), ENT_QUOTES, 'UTF-8').'">'
                        .'<a href="'.base_url().'/chats/'.$chatHash.'" class="itanoh-chat-link">'
                        .'<div class="chat-friend d-flex align-items-center active active-chat '.$chatHash.'" id="chat_friend'.$chatdata->user_id.'">'
                        .'<div class="img1"><img src="'.$chatimg.'" class="img-fluid user" alt=""><i class="fa-solid fa-circle"></i></div>'
                        .'<div class="c-right"><p class="itanoh-chat-name fw-500 mb-0">'.$chatName.'</p>'
                        .'<p class="itanoh-chat-preview">'.$preview.'</p></div></div></a></div>';
                   

                    echo json_encode(array('html'=>$html_to_append,'chat_data'=>$chat_data));
        
                }
        
            }
        }
    }

    public function friend_list()
    {
        $session = session();
        $SignupModel = model(SignupModel::class);
            $db = db_connect();
            $user_id = $this->session->id;
        $sql = "SELECT * FROM friend_request Where request_by='".$user_id."' OR request_to='".$user_id."'";
        $query = $db->query($sql);
        $result = $query->getResult();
        foreach($result as $val)
        {
            $request_status = $val->request_status;
            if($request_status == 1)
            {
                $frndlist = "SELECT * FROM users INNER JOIN friend_request ON users.user_id=friend_request.request_by OR users.user_id=friend_request.request_to Where friend_request.request_status='".$request_status."' AND users.user_id!='".$user_id."' AND users.account_status='1' AND (friend_request.request_to='".$user_id."' OR friend_request.request_by='".$user_id."') ORDER BY logout_time<last_logi DESC";
                $frndquery = $db->query($frndlist);
                $resultfrnd = $frndquery->getResult();
                if(!empty($resultfrnd))
                {
                    return $resultfrnd;
                }
            }
        }
    }

    public function all_chats($code=null)
    {
        $session = session();
        $SignupModel = model(SignupModel::class);
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }

        $db = db_connect();
        $user_id = (int) $this->session->id;

        $data['chat_user_id'] = $code;
        
        if ($code != null) {
            $safeCode = preg_replace('/[^a-f0-9]/i', '', (string) $code);
            if ($safeCode !== '') {
                $db->query("UPDATE readed_msg SET status='1' WHERE receiver='".$user_id."' AND md5(sender)='".$safeCode."'");
            }
        }
       
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        $all = get_friend_list();
        if (!is_array($all)) {
            $all = [];
        }
        $limit = 15;
        $data['chat_list_more'] = count($all) > $limit ? 1 : 0;
        $data['friend_list'] = array_slice($all, 0, $limit);
        $data['page_url'] = 'chats';

        $sql = "SELECT * FROM cart WHERE user_id='".$user_id."' AND status='0'";
        $query = $db->query($sql);
        $count = $query->getNumRows();
        if($count == 0)
        {
            $data['cart_empty'] = '';
        }   

        return view('chats',$data);
    }

    public function load_more_chat_list()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return $this->response->setStatusCode(401)->setBody('');
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        $page = max(0, (int) ($this->request->getGet('page') ?? 0));
        $limit = 15;
        $offset = $page * $limit;
        $all = get_friend_list();
        if (!is_array($all)) {
            $all = [];
        }
        $slice = array_slice($all, $offset, $limit + 1);
        $more = count($slice) > $limit;
        if ($more) {
            array_pop($slice);
        }
        return view('chat_list_rows', [
            'rows' => $slice,
            'more' => $more ? 1 : 0,
            'next' => $page + 1,
            'ajax' => 1,
            'activeCode' => (string) ($this->request->getGet('code') ?? ''),
        ]);
    }

    public function search_chat_friends()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return $this->response->setStatusCode(401)->setBody('');
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        $keyword = trim((string) ($this->request->getGet('keyword') ?? ''));
        $all = get_friend_list();
        if (!is_array($all)) {
            $all = [];
        }
        if ($keyword !== '') {
            $q = mb_strtolower($keyword);
            $all = array_values(array_filter($all, static function ($row) use ($q) {
                return strpos(mb_strtolower((string) ($row->name ?? '')), $q) !== false;
            }));
        }
        $all = array_slice($all, 0, 30);
        return view('chat_list_rows', [
            'rows' => $all,
            'more' => 0,
            'next' => 0,
            'ajax' => 1,
            'activeCode' => (string) ($this->request->getGet('code') ?? ''),
        ]);
    }

    public function chat_list()
    {
        extract($_GET);
        $code = $code ?? 0;
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $db = db_connect();
        $user_id = $this->session->id;

        /*$sql1 = "SELECT * FROM readed_msg Where receiver='".$user_id."'";
        $query1 = $db->query($sql1);
        $result1 = $query1->getResult();
    
        $NewMsg = [];
        if(!empty($result1))
        {
            foreach ($result1 as $res) 
            {
                $msgId = $res->msg_id;  
                $senderId = $res->sender;  
                if(!in_array($msgId,$NewMsg))
                {
                    array_push($NewMsg,$msgId);
                }
            }
        }

        $sql4 = "SELECT messge.id as id,messge.sender_id as sender_id,name,user_id,profile_pic,username,msg, chats.sender_id as sendMsg, chats.receiver_id as receMsg,users.login_status as login_status FROM `chats` INNER JOIN messge ON chats.id=messge.chat_id INNER JOIN users ON chats.sender_id=users.user_id WHERE (chats.sender_id='".$user_id."') OR (chats.receiver_id='".$user_id."') GROUP BY messge.id ORDER BY messge.id DESC";
        $query4 = $db->query($sql4);
        $result4 = $query4->getResult();
        $uarr = [];
        $html = '';
        if(!empty($result4))
        {
            foreach($result4 as $res)
            {
                $id = '';
                if($res->sendMsg==$user_id)
                {
                    $id =$res->receMsg; 
                }
                if($res->receMsg==$user_id)
                {
                    $id =$res->sendMsg; 
                }
                if(!in_array($id,$uarr))
                {
                    if($id!=0)
                    {
                        array_push($uarr,$id);

                        $u = "SELECT * FROM users Where users.user_id='".$id."'";
                        $uquery = $db->query($u);
                        $row = $uquery->getRow();
                        if(!empty($row))
                        {
                            $sql10 = "SELECT * FROM readed_msg Where receiver='".$user_id."' AND sender = '".$row->user_id."' AND status=0";
                            $query10 = $db->query($sql10);
                            $nmsgc = '';
                            $lastmsg = '';
                            $result10 = $query10->getResult(); 
                            $nmsg = count($result10);
                            if($nmsg!=0)
                            {
                                $nmsgc = $nmsg;
                            }
                            $sql12 = "SELECT * FROM readed_msg Where receiver='".$user_id."' AND sender = '".$row->user_id."' order by id DESC limit 1 ";
                            $query12 = $db->query($sql12);
                            $result12 = $query12->getRow();
                            if(!empty($result12))
                            {
                                $msg_id = $result12->msg_id;
                                $sql11 = "SELECT * FROM messge Where id='".$msg_id."'";
                                $query11 = $db->query($sql11);
                                $result11 = $query11->getRow(); 
                                if($result11->msg!="")
                                {
                                    $lastmsg = itanoh_format_chat_msg_preview($result11->msg);
                                }
                                if($result11->img!="")
                                {
                                    $lastmsg = '<i class="fa-solid fa-image"></i> Image';
                                }
                            }
                            else
                            {
                                $sql13 = "SELECT * FROM chats Where (sender_id='".$user_id."' AND receiver_id = '".$row->user_id."') OR (sender_id='".$row->user_id."' AND receiver_id = '".$user_id."') order by id DESC limit 1 ";
                                $query13 = $db->query($sql13);
                                $result13 = $query13->getRow();
                                if(!empty($result13))
                                {
                                    $msg_id = $result13->id;
                                    $sql14 = "SELECT * FROM messge Where chat_id='".$msg_id."'";
                                    $query14 = $db->query($sql14);
                                    $result14 = $query14->getRow(); 
                                
                                    if($result14->msg!="")
                                    {
                                        $lastmsg = itanoh_format_chat_msg_preview($result14->msg);
                                    }
                                    if($result14->img!="")
                                    {
                                        $lastmsg = '<i class="fa-solid fa-image"></i> Image';
                                    }
                                }
                            }
                            
                            if(isset($row->profile_pic) && ($row->profile_pic != null))
                            {
                                $img = base_url().'/'.$row->profile_pic;
                            }
                            else
                            {
                                $img = base_url().'/assets/images/user.jpg';
                            }
                            $k = '';
                            if(isset($row->login_status) && ($row->login_status == 'Active'))
                            {
                               $k ='<i class="fa-solid fa-circle"></i>';
                            }
                            $ne="";
                            $c="";
                           
                            if(($code!=0) && (md5($row->user_id)==$code))
                            {
                                $c = 'active-chat';
                                $ne = 'active'; 
                            }
                           
                            if($row->account_status==1)
                            {
                                $html .= '<div id="chats'.$row->user_id.'" >
                                    <a href="'.base_url().'/chats/'.md5($row->user_id).'" >
                                    <input type="hidden" class="txt_csrfname" name="'.csrf_token().'" value="'. csrf_hash().'" />
                                    <div class="chat-friend d-flex align-items-center '.md5($row->user_id).' '.$ne.' '.$c.'" id="chat_friend'.$row->user_id.'">
                                        <div class="img1">
                                            <img src="'.$img.'" class="img-fluid user" alt=""> 
                                            '.$k.'      
                                        </div>
                                        <div class="c-right">
                                            <p class="fw-500 mb-0 text-black">'.ucwords(strtolower($row->name)).' <span class="badge bg-info">'.$nmsgc.'</span></p>
                                            <p>'.$lastmsg.'</p>
                                        </div>
                                    </div>
                                    </a>
                                </div>';
                            }
                        }
                    }
                }
            }
        }*/
        $all = get_friend_list();
        if (!is_array($all)) {
            $all = [];
        }
        $slice = array_slice($all, 0, 15);
        return view('chat_list_rows', [
            'rows' => $slice,
            'more' => count($all) > 15 ? 1 : 0,
            'next' => 1,
            'ajax' => 0,
            'activeCode' => (!empty($code) && $code != '0') ? (string) $code : '',
        ]);
    }

    public function chat_page()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $PostModel = model(PostModel::class);

        $db = db_connect();
        $user_id = $this->session->id;

        extract($_GET);

        $sqlUser = "SELECT * FROM users WHERE user_id='".$id."'";
        $queryUser = $db->query($sqlUser);
        $resultUser = $queryUser->getRow();

        $sql = "SELECT messge.submit_date as submit_date,messge.id as id,messge.sender_id as sender_id,name,user_id,username,profile_pic,msg,chats.sender_id as sendMsg, chats.receiver_id as receMsg,img, chats.receiver_id as receiver_id FROM chats INNER JOIN messge ON chats.id=messge.chat_id INNER JOIN users ON chats.receiver_id=users.user_id WHERE (chats.sender_id='".$id."' AND chats.receiver_id='".$user_id."') OR (chats.sender_id='".$user_id."' AND chats.receiver_id='".$id."') GROUP BY messge.id ORDER BY messge.id ASC";

        $query = $db->query($sql);

        $result1 = $query->getRow();
        if($resultUser->profile_pic == null)
        {
            $img = base_url() . '/assets/images/user.jpg';
        }
        else
        {
            $img = base_url() . '/'.$resultUser->profile_pic;
        }

        $html_to_append = '';
        $html_to_append .= '<div class="card-header">
                    <div class="profile d-flex align-items-center">
                        <div class="img1">
                            <img src="'.$img.'" class="img-fluid" alt="">      
                        </div>
                        <div class="">
                            <h5 class="fs-6 mb-0">'.ucwords(strtolower($resultUser->name)).'</h5>
                        </div>
                    </div>
                </div>
                <div class="card-body pb-0 scrollbar">';

        $result = $query->getResult();
       
        foreach($result as $val)
        {
            if($val->sendMsg == $user_id)
            {
                $tag_txt = '<div class="sendMsg msgDiv" id="'.$val->id.','.$val->sender_id.','.$val->receiver_id.'"><br>
                        <span class="date_time" id="date'.$val->id.'">'.date('d-m-Y H:i',strtotime($val->submit_date)).'</span>';
            }
            elseif($val->receMsg == $user_id)
            {
                $tag_txt = '<div class="receMsg msgDiv" id="'.$val->id.','.$val->sender_id.','.$val->receiver_id.'"><br>
                        <span class="date_time" id="date'.$val->id.'">'.date('d-m-Y H:i',strtotime($val->submit_date)).'</span>';
            }

            if($val->img == null)
            {
                if($val->msg != '')
                {
                   $html_to_append .= $tag_txt . '<div class="in mb-0" onclick="get_time_date(this)">'.itanoh_format_chat_msg_html($val->msg, $val->submit_date ?? null).'</div>
                   <br>
                        <span class="date_time" id="date'.$val->id.'">'.date('d-m-Y H:i',strtotime($val->submit_date)).'</span>
                    </div>';
                }
            }
            else
            {
                $html_to_append .= $tag_txt . '<p class="in mb-0" onclick="get_time_date(this)"><img src="'.base64_decode($val->img).'" class="img-fluid"></p>
                <br>
                        <span class="date_time" id="date'.$val->id.'">'.date('d-m-Y H:i',strtotime($val->submit_date)).'</span>
                    </div>';
            }
        }
        $html_to_append .='</div>
                </div></div>';

        $profile = '<div class="img1">
                    <img src="'.$img.'" class="img-fluid img1" alt="">
                    <div class="text-center">
                        <h5 class="fs-18 mb-1">'.$resultUser->name.'</h5>
                        <p class="text-muted">'.$resultUser->username.'</p>
                        <hr class="hr1">
                        <div>
                            <a href="'.base_url().'/'.$resultUser->username.'" class="btn btn1 mx-1 mt-2">Profile</a>
                        </div>    
                    </div>
                    </div>
                </div>';
        echo json_encode(array('html'=>$html_to_append,'profile'=>$profile,'id'=>$id));
    }
    public function default_chat()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $PostModel = model(PostModel::class);

        $db = db_connect();
        $user_id = $this->session->id;
        extract($_GET);
        $code = preg_replace('/[^a-f0-9]/i', '', (string) ($code ?? ''));
        $sqlUser = "SELECT * FROM users WHERE md5(user_id)='".$code."'";
        $queryUser = $db->query($sqlUser);
        $resultUser = $queryUser->getRow();
        if (empty($resultUser)) {
            echo json_encode(['html' => '', 'id' => 0, 'profile' => '']);
            return;
        }
        $id = $resultUser->user_id;
        $sql1 = "DELETE FROM readed_msg Where receiver='".$user_id."' AND sender='".$id."'";
        $query1 = $db->query($sql1);
        $NewMsg = [];
        if(!empty($result1))
        {
            foreach ($result1 as $res) 
            {
                $msgId = $res->msg_id;  
                $senderId = $res->sender;  
                if(!in_array($msgId,$NewMsg))
                {
                    array_push($NewMsg,$msgId);
                }
            }
        }
        if($resultUser->profile_pic == null)
        {
            $img = base_url() . '/assets/images/user.jpg';
        }
        else
        {
            $img = base_url().'/'.$resultUser->profile_pic;
        }
        $html_to_append = '';
        $html_to_append .= '<div class="card-header">
                <div class="profile d-flex align-items-center">
                    <div class="img1">
                        <img src="'.$img.'" class="img-fluid" alt="">      
                    </div>
                    <div class="">
                        <h5 class="fs-6 mb-0">'.ucwords(strtolower($resultUser->name)).'</h5>
                    </div>
                </div>
            </div>
        <div class="card-body pb-0 scrollbar">';
        $sql = "SELECT messge.submit_date as submit_date, messge.id as id, messge.sender_id as sender_id, msg, img, chats.receiver_id as receiver_id
            FROM chats
            INNER JOIN messge ON chats.id = messge.chat_id
            WHERE (chats.sender_id='".$id."' AND chats.receiver_id='".$user_id."')
               OR (chats.sender_id='".$user_id."' AND chats.receiver_id='".$id."')
            ORDER BY messge.id DESC
            LIMIT 10";
        $query = $db->query($sql);
        $result = $query->getResult();
        $result = array_reverse($result);
        if (!empty($result)) {
            foreach ($result as $val) {
                $isMine = ((int) $val->sender_id === (int) $user_id);
                $tag_txt = $isMine
                    ? '<div class="sendMsg msgDiv" id="'.$val->id.','.$val->sender_id.','.$val->receiver_id.'">'
                    : '<div class="receMsg msgDiv" id="'.$val->id.','.$val->sender_id.','.$val->receiver_id.'">';

                if (!empty($val->img)) {
                    $html_to_append .= $tag_txt
                        . '<p class="in mb-0" id="msg'.$val->id.'" onclick="get_time_date(this)"><img src="'.base_url().'/'.base64_decode($val->img).'" class="img-fluid"></p><br>'
                        . '<span class="date_time" id="date'.$val->id.'">'.date('d-m-Y H:i', strtotime($val->submit_date)).'</span></div>';
                } elseif ($val->msg != '') {
                    $html_to_append .= $tag_txt
                        . '<div class="in mb-0" id="msg'.$val->id.'" onclick="get_time_date(this)">'.itanoh_format_chat_msg_html($val->msg, $val->submit_date ?? null).'</div><br>'
                        . '<span class="date_time" id="date'.$val->id.'">'.date('d-m-Y H:i', strtotime($val->submit_date)).'</span></div>';
                }
            }
        }
        
        
        $html_to_append .= '</div>';

        $safeName = htmlspecialchars(ucwords(strtolower((string) $resultUser->name)), ENT_QUOTES, 'UTF-8');
        $safeUser = htmlspecialchars((string) ($resultUser->username ?? ''), ENT_QUOTES, 'UTF-8');
        $profileUrl = base_url() . '/' . rawurlencode((string) ($resultUser->username ?? ''));
        $profile = '<div class="itanoh-chat-side-profile">'
            . '<div class="itanoh-chat-side-avatar"><img src="'.$img.'" alt=""></div>'
            . '<h5 class="itanoh-chat-side-name">'.$safeName.'</h5>'
            . ($safeUser !== '' ? '<p class="itanoh-chat-side-user">@'.$safeUser.'</p>' : '')
            . '<a href="'.$profileUrl.'" class="btn btn1 itanoh-chat-side-btn">Profil</a>'
            . '</div>';
        echo json_encode([
            'html' => $html_to_append,
            'profile' => $profile,
            'id' => $id,
            'has_more' => count($result) >= 10 ? 1 : 0,
        ]);
    }
    
    public function load_old_messages()
    {
        $db = db_connect();
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return $this->response->setStatusCode(401)->setJSON(['html' => '', 'has_more' => 0]);
        }
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }

        $chat_user_id = preg_replace('/[^a-f0-9]/i', '', (string) ($this->request->getGet('code') ?? ''));
        $last_msg_raw = (string) ($this->request->getGet('last_msg_id') ?? '0');
        if (strpos($last_msg_raw, ',') !== false) {
            $last_msg_raw = explode(',', $last_msg_raw)[0];
        }
        $last_msg_id = (int) $last_msg_raw;
        $current_user_id = (int) $session->get('id');

        if ($chat_user_id === '' || $last_msg_id < 1) {
            return $this->response->setJSON(['html' => '', 'has_more' => 0]);
        }

        $sql = "SELECT 
            messge.submit_date as submit_date,
            messge.id as id,
            messge.sender_id as sender_id,
            name,
            user_id,
            username,
            profile_pic,
            msg,
            chats.sender_id as sendMsg,
            chats.receiver_id as receMsg,
            img,
            chats.receiver_id as receiver_id 
        FROM chats 
        INNER JOIN messge ON chats.id = messge.chat_id 
        INNER JOIN users ON users.user_id = messge.sender_id
        WHERE 
            messge.id < ".$last_msg_id." 
            AND (
                (md5(chats.sender_id) = '".$chat_user_id."' AND chats.receiver_id = '".$current_user_id."') 
                OR 
                (chats.sender_id = '".$current_user_id."' AND md5(chats.receiver_id) = '".$chat_user_id."')
            )
        ORDER BY messge.id DESC 
        LIMIT 11
        ";

        $query = $db->query($sql);
        $messages = $query->getResult();
        $hasMore = count($messages) > 10;
        if ($hasMore) {
            array_pop($messages);
        }
        $messages = array_reverse($messages);

        $html = view('msg_list', ['result' => $messages, 'user_id' => $current_user_id]);

        return $this->response->setJSON([
            'html' => $html,
            'has_more' => $hasMore ? 1 : 0,
        ]);
    }


    public function get_msg_time_date()
    {
        extract($_GET);
        $db = db_connect();
        $sqluser = "SELECT * FROM messge Where id='".$id."'";
        $queryuser = $db->query($sqluser);
        $result = $queryuser->getRow();

        $sql = "SELECT * FROM chats Where id='".$result->chat_id."'";
        $query = $db->query($sql);
        $row = $query->getRow();

        $msg = date('d-m-Y H:i',strtotime($result->submit_date));
        $ids = $id.','.$result->sender_id.','.$row->receiver_id;
        $array = ['msg'=>$msg,'ids'=>$ids];

        echo json_encode($array);
    }

    public function chat_image()
    {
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

        extract($_FILES);
        extract($_POST);

        $sqluser1 = "SELECT * FROM users Where md5(user_id)='".$code."'";
        $queryuser1 = $db->query($sqluser1);
        $result1 = $queryuser1->getRow();
        $us_id = $result1->user_id;

        $files = $this->request->getFiles();

        $post_imgpath = '';
        if(isset($files['chat_img']))
        {
            foreach($files['chat_img'] as $imgs)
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
        }
        
        $post_imgpath1 = rtrim($post_imgpath, ',');
       
        $sql = "INSERT INTO `chats`(`sender_id`, `receiver_id`) VALUES ('".$user_id."','".$us_id."')";
        $query = $db->query($sql);
        $last_chat_id = $db->insertID();

        if(!empty($query))
        {
            $sql = "INSERT INTO `messge`(`chat_id`,`sender_id`,`img`) VALUES ('".$last_chat_id."','".$user_id."','".base64_encode($post_imgpath1)."')";
            $query = $db->query($sql);
            if(!empty($query))
            {
                $sql = "SELECT * FROM messge Where chat_id='".$last_chat_id."' AND sender_id='".$user_id."'";
                $query = $db->query($sql);
                $result = $query->getRow();
                $sql1 = "INSERT INTO `readed_msg`(`receiver`,`sender`,`msg_id`) VALUES ('".$us_id."','".$user_id."','".$result->id."')";
                $query1 = $db->query($sql1);
                
                $sql11 = "DELETE FROM readed_msg Where receiver='".$user_id."' AND sender='".$us_id."'";
                $query11 = $db->query($sql11);
                
                echo '<div class="sendMsg 33"><p class="in mb-0" onclick="get_time_date(this)"><img src="'.base_url().'/'.base64_decode($result->img).'" class="img-fluid"></p><br>
                        <span class="date_time" id="date'.$result->id.'">'.date('d-m-Y H:i',strtotime($result->submit_date)).'</span></div>'; die;
            }
            else
            {
                echo 0; die;
            }
        }
    }
    public function chatpage_interval()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $PostModel = model(PostModel::class);

        $db = db_connect();
        $user_id = $this->session->id;

        $html = '';
        $u_id = '';
        $m_id = '';
        $chat_data = '';
        extract($_GET);
        if($id==0)
        {
            $sqluser = "SELECT * FROM users Where md5(user_id)='".$code."'";
            $queryuser = $db->query($sqluser);
            $result = $queryuser->getRow();
            $uid = $result->user_id;
            $html = '';
            $sender_id = $user_id;
            $receiver_id = $uid;
            $chat_data = '';
            $m_id = 0;
            echo json_encode(array('html'=>$html,'message_id'=>$m_id,'sender_id'=>$sender_id,'receiver_id'=>$receiver_id,'chat_data'=>$chat_data,'result'=>0));
        }
        else
        {
            $ids = explode(',',$id);

            $msg_id = $ids[0];
            $sender_id = $ids[1];
            $receiver_id = $ids[2];
            if($sender_id==$user_id || $receiver_id==$user_id)
            {
                $sql = "SELECT messge.submit_date as submit_date,messge.img as img,messge.id as id,chats.sender_id as sender_id, chats.receiver_id as receiver_id,users.login_status as login_status,msg,profile_pic,name FROM messge INNER JOIN chats ON messge.sender_id=chats.sender_id INNER JOIN users ON users.user_id=messge.sender_id Where messge.id>'".$msg_id."' AND ((chats.sender_id='".$sender_id."' AND chats.receiver_id='".$receiver_id."') OR (chats.receiver_id='".$sender_id."' AND chats.sender_id='".$receiver_id."')) GROUP BY messge.id";
                // $sql = "SELECT messge.submit_date as submit_date,messge.img as img,messge.id as id,chats.sender_id as sender_id, chats.receiver_id as receiver_id,users.login_status as login_status,msg,profile_pic,name FROM messge INNER JOIN chats ON messge.chat_id=chats.id INNER JOIN users ON users.user_id=messge.sender_id Where messge.id>'".$msg_id."' AND chats.sender_id='".$sender_id."' AND chats.receiver_id='".$receiver_id."' GROUP BY messge.id";
                
                $sql = "SELECT 
            messge.submit_date as submit_date,
            messge.img as img,
            messge.id as id,
            chats.sender_id as sender_id,
            chats.receiver_id as receiver_id,
            users.login_status as login_status,
            msg,
            profile_pic,
            name 
        FROM messge 
        INNER JOIN chats ON messge.chat_id = chats.id 
        INNER JOIN users ON users.user_id = messge.sender_id 
        WHERE messge.id > '".$msg_id."' 
          AND ((chats.sender_id = '".$sender_id."' AND chats.receiver_id = '".$receiver_id."') 
            OR (chats.receiver_id = '".$sender_id."' AND chats.sender_id = '".$receiver_id."'))
        ORDER BY messge.id ASC";
                
                $query = $db->query($sql);
                $result = $query->getResult();
                
                foreach($result as $val)
                {
                    if($val->id > $msg_id)
                    {
                        if($val->sender_id != $user_id)
                        {
                            $iid = $val->id.','.$val->sender_id.','.$val->receiver_id;
                            if($val->img!="")
                            {
                                $html .= '<div class="receMsg msgDiv" id="'.$iid.'"><p class="in mb-0" onclick="get_time_date(this)"><img src="'.base_url().'/'.base64_decode($val->img).'" class="img-fluid"></p><br><span class="date_time" id="date'.$val->id.'">'.date('d-m-Y H:i',strtotime($val->submit_date)).'</span></div>';
                            }else
                            {
                                $html .= '<div class="receMsg msgDiv" id="'.$iid.'"><div class="in mb-0" onclick="get_time_date(this)">'.itanoh_format_chat_msg_html($val->msg, $val->submit_date ?? null).'</div><br><span class="date_time" id="date'.$val->id.'">'.date('d-m-Y H:i',strtotime($val->submit_date)).'</span></div>';
                            }
    
                            $m_id = $val->id;
                            $sender_id = $val->sender_id;
                            $receiver_id = $val->receiver_id;
    
                            if($val->profile_pic == null)
                            {
                                $chatimg = base_url().'/assets/images/user.jpg';
                            }
                            else
                            {
                                $chatimg = base_url().'/'.$val->profile_pic;
                            }
                            $active = '';
                            if($val->login_status=='Active')
                            {
                                 $active = '<i class="fa-solid fa-circle"></i>';
                            }
                           
                            $chatHash = md5((string) $val->sender_id);
                            $chatName = htmlspecialchars(ucwords(strtolower((string) $val->name)), ENT_QUOTES, 'UTF-8');
                            $preview = $val->img != ''
                                ? '<i class="fa-solid fa-image"></i> Image'
                                : itanoh_format_chat_msg_preview((string) $val->msg);
                            $chat_data = '<div class="itanoh-chat-row" id="chats'.$val->sender_id.'" data-name="'.htmlspecialchars(strtolower((string) $val->name), ENT_QUOTES, 'UTF-8').'">'
                                .'<a href="'.base_url().'/chats/'.$chatHash.'" class="itanoh-chat-link">'
                                .'<div class="chat-friend d-flex align-items-center active active-chat '.$chatHash.' has-unread" id="chat_friend'.$val->sender_id.'">'
                                .'<div class="img1"><img src="'.$chatimg.'" class="img-fluid user" alt="">'.$active.'</div>'
                                .'<div class="c-right"><p class="itanoh-chat-name fw-500 mb-0">'.$chatName.'</p>'
                                .'<p class="itanoh-chat-preview">'.$preview.'</p></div></div></a></div>';
                        }
                    }
                }
            }
           
            
            echo json_encode(array('html'=>$html,'message_id'=>$m_id,'sender_id'=>$sender_id,'receiver_id'=>$receiver_id,'chat_data'=>$chat_data,'result'=>1));
        }
       
    }
}
?>