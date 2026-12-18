<?php

namespace App\Controllers;

use App\Models\SignupModel;
use App\Models\ChatModel;
use App\Models\CommentModel;
use Config\Services;
use Stripe;

class GrouplistController extends BaseController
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
    public function group_list()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $sql = "SELECT *,`groups`.group_id as g_id FROM `groups` INNER JOIN users ON users.user_id=`groups`.group_admin";
        $query = $db->query($sql);
        if(!empty($sql))
        {
            $result = $query->getResult();
        }
        $data['group_list'] = $result;

        return view('admin/group-list',$data);
    }
    public function user_detail($id)
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $sql = "SELECT * FROM users WHERE user_id='".$id."'";
        $query = $db->query($sql);
        if(!empty($sql))
        {
            $result = $query->getRow();

        }
        $data['user_list'] = $result;

        return view('admin/user-view',$data);
    }
    public function groupstatus()
    {
        //print_r($_POST); die; 
        extract($_POST);

        $session = session();
        $user_id = $this->session->id;


        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $sql = "UPDATE `groups` SET groupstatus='".$groupstatus."' WHERE group_id='".$groupid."'";
        //print_r($_POST);
        //echo $sql; die;
        $query = $db->query($sql);
        if(!empty($sql))
        {
            echo "1";
        }
    }
    public function group_detail($id)
    {
        $session = session();
        $user_id = $this->session->admin_id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        //$sql = "SELECT *,groups.group_id as g_id FROM groups INNER JOIN users ON users.user_id=groups.group_admin WHERE group_id='".$id."'";
        $sql = "SELECT *,`groups`.group_id as g_id FROM `groups` INNER JOIN users ON `groups`.group_admin=users.user_id WHERE group_id='".$id."'";
        //echo $sql; die;
        
        $query = $db->query($sql);
        if(!empty($sql))
        {
            $result = $query->getRow();

        }
        $data['group_detail'] = $result;

        return view('admin/group-detail',$data);
    }
}