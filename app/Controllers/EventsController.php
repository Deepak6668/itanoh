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
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }
        $db = db_connect();
        $user_id = (int) $this->session->id;
        $SignupModel = model(SignupModel::class);
        $data['friend_list'] = $this->friend_list();
        $data['detail'] = $SignupModel->where('user_id', $user_id)->first();
        $data['result'] = $db->query("SELECT * FROM events ORDER BY id DESC")->getResult();
        $data['page_url'] = 'events';
        return view('events', $data);
    }

    public function event_page($id = null)
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to(base_url('login'));
        }
        $id = (int) $id;
        if ($id < 1) {
            return redirect()->to(base_url('events'));
        }
        $db = db_connect();
        $user_id = (int) $this->session->id;
        $SignupModel = model(SignupModel::class);
        $event = $db->query("SELECT * FROM events WHERE id = ".$id." LIMIT 1")->getRow();
        if (empty($event)) {
            return redirect()->to(base_url('events'));
        }
        $data['friend_list'] = $this->friend_list();
        $data['detail'] = $SignupModel->where('user_id', $user_id)->first();
        $data['event'] = $event;
        $data['page_url'] = 'events';
        return view('event-detail', $data);
    }

    public function detail()
    {
        $event_id = (int) ($this->request->getGet('event_id') ?? 0);
        $db = db_connect();
        $data['row'] = $db->query("SELECT * FROM events WHERE id = ".$event_id." LIMIT 1")->getRow();
        if (!empty($data['row'])) {
            return view('selected-event', $data);
        }
        return $this->response->setBody('');
    }
}
?>