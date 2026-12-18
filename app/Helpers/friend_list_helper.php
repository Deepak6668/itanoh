<?php
	use App\Models\SignupModel;
	use CodeIgniter\Session\Session;
	if(!function_exists('get_friend_list'))
	{
	    /*function get_friend_list()
	    {
            $session = session();
            $SignupModel = model(SignupModel::class);
            $db = db_connect();
            $user_id = $session->get('id');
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
                    foreach($resultfrnd as $res)
                    {
                        $nmsgc = '';
                        $lastmsg = '';
                        $sort_msg_id = 0;
                        if($res->request_to==$user_id)
                        {
                            $id =$res->request_by; 
                        }
                        if($res->request_by==$user_id)
                        {
                            $id =$res->request_to; 
                        }
                        $u = "SELECT * FROM users Where users.user_id='".$id."'";
                        $uquery = $db->query($u);
                        $row = $uquery->getRow();
                        if(!empty($row))
                        {
                            $sql10 = "SELECT * FROM readed_msg Where receiver='".$user_id."' AND sender = '".$row->user_id."' AND status=0";
                            $query10 = $db->query($sql10);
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
                                $sort_msg_id = $result11->id;
                                if($sort_msg_id==0)
                                {
                                    $sort_msg_id = $res->id;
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
                                    if(!empty($result14))
    	                            {
    	                            	if($result14->msg!="")
    		                            {
    		                                $lastmsg = itanoh_format_chat_msg_preview($result14->msg);
    		                            }
    		                            if($result14->img!="")
    		                            {
    		                                $lastmsg = '<i class="fa-solid fa-image"></i> Image';
    		                            }
    		                            $sort_msg_id = $result14->id;
    	                            }
                                }
                                if($sort_msg_id==0)
                                {
                                	$sort_msg_id = $res->id;
                                }
                                
                            }
                        }
                        $res->unread_msg = $nmsgc;
                        $res->lastmsg = $lastmsg;
                        $res->msg_id = $sort_msg_id;
                    }
                    if(!empty($resultfrnd))
                    {
                    	usort($resultfrnd, function ($a, $b) {
    					  	if($a->msg_id==$b->msg_id) return 0;
       						 return $a->msg_id < $b->msg_id?1:-1;
    					});
                        return $resultfrnd;
                    }
                }
            }
    	   	return false;
    	}*/
   
        function get_friend_list()
        {
            $session = session();
            $user_id = $session->get('id');
            $db = db_connect();
    
            $friendList = [];
            $processedUsers = [];
    
            // --------------------------
            // STEP 1: Friends with messages
            // --------------------------
            $sql = "SELECT 
                        messge.id as msg_id,
                        messge.sender_id,
                        messge.msg,
                        messge.img,
                        messge.chat_id,
                        users.user_id,
                        users.last_logi,
                        users.name,
                        users.status,
                        users.profile_pic,
                        users.login_status,
                        users.account_status,
                        chats.sender_id as chat_sender,
                        chats.receiver_id as chat_receiver
                    FROM chats
                    INNER JOIN messge ON chats.id = messge.chat_id
                    INNER JOIN users ON 
                        (users.user_id = chats.sender_id AND chats.sender_id != '$user_id') 
                        OR 
                        (users.user_id = chats.receiver_id AND chats.receiver_id != '$user_id')
                    WHERE chats.sender_id = '$user_id' OR chats.receiver_id = '$user_id'
                    GROUP BY messge.chat_id
                    ORDER BY messge.id DESC";
    
            $query = $db->query($sql);
            $results = $query->getResult();
    
            foreach ($results as $res) {
                $friendId = ($res->chat_sender == $user_id) ? $res->chat_receiver : $res->chat_sender;
    
                if (in_array($friendId, $processedUsers)) {
                    continue;
                }
                $processedUsers[] = $friendId;
    
                // Unread count
                $unreadSql = "SELECT COUNT(*) as total FROM readed_msg 
                              WHERE receiver = '$user_id' AND sender = '$friendId' AND status = 0";
                $unreadResult = $db->query($unreadSql)->getRow();
                $unreadCount = $unreadResult ? $unreadResult->total : 0;
    
                // Format last message
                $lastmsg = '';
                if (!empty($res->img)) {
                    $lastmsg = '<i class="fa-solid fa-image"></i> Image';
                } elseif (!empty($res->msg)) {
                    $lastmsg = itanoh_format_chat_msg_preview($res->msg);
                }
    
                $res->unread_msg = $unreadCount;
                $res->lastmsg = $lastmsg;
                $friendList[] = $res;
            }
    
            // --------------------------
            // STEP 2: Friends without messages (friend_request table)
            // --------------------------
            $friendSql = "SELECT 
                            u.user_id,
                            u.name,
                            u.status,
                            u.profile_pic,
                            u.login_status,
                            u.account_status,
                            u.last_logi
                        FROM friend_request f
                        INNER JOIN users u ON 
                            (u.user_id = f.request_by AND f.request_by != '$user_id')
                            OR 
                            (u.user_id = f.request_to AND f.request_to != '$user_id')
                        WHERE (f.request_by = '$user_id' OR f.request_to = '$user_id')
                          AND f.request_status = 1";
    
            $friendQuery = $db->query($friendSql);
            $friendResults = $friendQuery->getResult();
    
            foreach ($friendResults as $row) {
                if (in_array($row->user_id, $processedUsers)) {
                    continue; // Already added from chat
                }
    
                $row->unread_msg = 0;
                $row->lastmsg = 'No messages yet';
                $row->msg_id = 0;
    
                $friendList[] = $row;
            }
    
            // Final sort by msg ID (latest on top, even if msg_id = 0 for non-chat friends)
            usort($friendList, function ($a, $b) {
                return $b->msg_id <=> $a->msg_id;
            });
    
            return $friendList;
        }
    }

?>