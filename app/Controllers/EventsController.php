<?php

namespace App\Controllers;

use App\Models\SignupModel;
use App\Models\ChatModel;
use App\Models\CommentModel;
use Config\Services;

class EventsController extends BaseController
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
    public function index()
    {
        $db = db_connect();
        $user_id = $this->session->id;
        $data['friend_list'] = $this->friend_list();
        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
        $sql1 = "SELECT * FROM events ORDER BY id DESC";
        $query1 = $db->query($sql1);
        $data['result'] = $query1->getResult();

       
        return view('events',$data);
    }


    public function detail()
    {
        extract($_GET);
        $db = db_connect();
        $sql1 = "SELECT * FROM events Where id = '".$event_id."'";
        $query1 = $db->query($sql1);
        $data['row'] = $query1->getRow();
        if(!empty($data['row']))
        {
            return view('selected-event',$data);
        }
    }
}
?>