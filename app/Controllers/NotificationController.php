<?php

namespace App\Controllers;



use App\Models\SignupModel;

use Config\Services;

use CodeIgniter\I18n\Time;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class NotificationController extends BaseController

{

    protected $security;
    protected $db;
    protected $session; 

    public function __construct()
    {
        
        $SignupModel = model(SignupModel::class);
        $this->session = \Config\Services::session();

        $security = \Config\Services::security();
        $db = db_connect();
    }



    public function index()
    {
        $session = session();
        $db = db_connect();
       /* if($session->get('isLoggedInAdmin'))
        {
            return redirect()->route('admin/home');
        }*/
       $notifications = $db->table('notifications n')
        ->select('n.id, n.subject, n.usertype, mp.total, mp.sent')
        ->join('mail_progress mp', 'mp.notification_id = n.id', 'left')
        ->groupBy('n.id')
        ->orderBy('n.id','DESC')
        ->get()
        ->getResultArray();
    
        
        foreach ($notifications as &$n) {
            $usersQuery = $db->table('users');
            if($n['usertype']=='new user')
            {
                $usersQuery->where('added_date >=', date('Y-m-d H:i:s', strtotime('-60 days')));
            }
            if($n['usertype']=='all active user')
            {
                $usersQuery->where('account_status', '1');
            }
            $users = $usersQuery->get()->getResult();
            $total_users = count($users);
            $notification_id = $n['id'];
            $notificationQuery = $db->table('delivered_mail');
            $notificationQuery->where('notification_id',$notification_id);
            $notificationQuery->groupBy('user_id');
            $deliveredcount = $notificationQuery->get()->getResult();
            $total_delivered = count($deliveredcount);
            // $action = $users-$total_delivered;
            if($total_users>$total_delivered)
            {
                $n['action_type'] = 'send_remaining';
            }
            if($total_users<=$total_delivered)
            {
               $n['action_type'] = 'resend';
            }
            if($total_delivered==0)
            {
                $n['action_type'] = 'send';
            }
        }
   
        return view('admin/notifications',[
            'notifications' => $notifications]);

    }
    
    // Common mail sending logic
    private function processSend($id, $type = 'send')
    {
        $session = session();
        $db = db_connect();
        // insert or reset mail_progress
        $db->table('mail_progress')->replace([
            'notification_id' => $id,
            'total'   => 0,
            'sent'    => 0,
            'percent' => 0,
            'status'  => 'sending',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $notification = $db->table('notifications')->where('id', $id)->get()->getRow();
        if(!$notification){
            return $this->response->setJSON(['error'=>'Notification not found']);
        }

        // build user query
        $usersQuery = $db->table('users');
        if ($notification->usertype === 'all active user') {
            $usersQuery->where('account_status', '1');
        } elseif ($notification->usertype === 'new user') {
            $usersQuery->where('added_date >=', date('Y-m-d H:i:s', strtotime('-60 days')));
        }

        if ($type === 'sendRemaining') {
            // exclude already delivered users
            $delivered = $db->table('delivered_mail')->select('user_id')
                         ->where('notification_id',$id)->get()->getResultArray();
            $ids = array_column($delivered,'user_id');
            if(count($ids)){
                $usersQuery->whereNotIn('user_id',$ids);
            }
        }

        $users = $usersQuery->get()->getResult();
        $total = count($users);

        $db->table('mail_progress')->where('notification_id',$id)
            ->update(['total'=>$total]);

        $sent = 0;
        $i=1;
        foreach($users as $u){
            // mail send
            if($i==1)
            {
                $email = \Config\Services::email();
                $config = [
                    'mailType' => 'html',
                    'charset'  => 'utf-8',
                    'wordWrap' => true,
                ];
                
                $email->initialize($config);
                // $email->setTo('primo.aishwaryabairagi@gmail.com');
                $email->setTo($u->email);
                $email->setSubject($notification->subject);
                $message = view('emails/notification_template', [
                        'subject'     => $notification->subject,
                        'description' => $notification->description
                    ]);
                
                $email->setMessage($message);
                // $email->setMessage($notification->description);
                // attach if exists
                if (isset($notification->attachment) && ($notification->attachment!=NULL)) {
                    $email->attach(FCPATH .$notification->attachment);
                }
                if (! $email->send()) {
                    log_message('error', 'Mail send failed: ' . $email->printDebugger(['headers']));
                    $db->table('mail_progress')->where('notification_id',$id)
                        ->update([
                            'status' => 'failed',
                            'updated_at'=>date('Y-m-d H:i:s')
                        ]);
                
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Daily mail limit exceeded. Please try again later.'
                    ]);
                }

    
                // mark delivered
                $db->table('delivered_mail')->insert([
                    'notification_id'=>$id,
                    'user_id'=>$u->user_id,
                    'sent_at'=>date('Y-m-d H:i:s')
                ]);
    
                $sent++;
                $percent = $total ? round(($sent / $total) * 100) : 100;
    
                $db->table('mail_progress')->where('notification_id',$id)
                    ->update([
                        'sent'=>$sent,
                        'percent'=>$percent,
                        'updated_at'=>date('Y-m-d H:i:s')
                    ]);
            }
            $i++;
        }

        $db->table('mail_progress')->where('notification_id',$id)
            ->update(['status'=>'done']);

        return $this->response->setJSON(['notification_id'=>$id,'status'=>'started']);
    }

    public function send($id){ return $this->processSend($id,'send'); }
    public function resend($id){ return $this->processSend($id,'resend'); }
    public function sendRemaining($id){ return $this->processSend($id,'sendRemaining'); }

    public function poll($id)
    {
        $session = session();
        $db = db_connect();
        $progress = $db->table('mail_progress')->where('notification_id',$id)->get()->getRow();
        return $this->response->setJSON($progress);
    }

    
    public function addNotification()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        return view('admin/add-notification');
    }
    
    
    public function uploadEditorImage()
    {
        $file = $this->request->getFile('file');
        $folder_name = 'images/editor';
    
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // get extension
            $ext = $file->getClientExtension();
    
            // create new name with timestamp + original filename (slug)
            $originalName = pathinfo($file->getClientName(), PATHINFO_FILENAME);
            $safeName     = url_title($originalName, '-', true); // make it URL-safe
            $newName      = time(). '.' . $ext;
    
            // move file
            $file->move(FCPATH . $folder_name, $newName);
    
            // return full URL for summernote
            return base_url($folder_name . '/' . $newName);
        }
    
        return $this->response->setStatusCode(400)->setJSON(['error' => 'Invalid file']);
    }

    
    public function saveNotification()
    {
        $usertype    = $this->request->getPost('users');
        $subject     = $this->request->getPost('subject');
        $description = $this->request->getPost('description');
        $action      = $this->request->getPost('action'); // draft or send
    
        // Handle attachment
        $attachment_file = null;
        $file = $this->request->getFile('attachment');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $ext = $file->getClientExtension();
            $originalName = pathinfo($file->getClientName(), PATHINFO_FILENAME);
            $safeName = url_title($originalName, '-', true);
            $newName = time(). '.' . $ext;
            $file->move(FCPATH . 'images/attachments', $newName);
            $attachment = $newName;
            $attachment_file = 'images/attachments/'.$newName;
        }
    
        // Save notification in DB
        $db = db_connect();
        $db->table('notifications')->insert([
            'usertype'    => $usertype,
            'subject'     => $subject,
            'description' => $description,
            'attachment'  => $attachment_file,
            'status'      => $action == 'send' ? 'sent' : 'draft',
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
    
        $notificationId = $db->insertID();
    
        if ($action == 'send') {
            // 1. Fetch users based on type
            $usersQuery = $db->table('users');
            if ($usertype === 'all active user') {
                $usersQuery->where('account_status', '1');
            } elseif ($usertype === 'new user') {
                $usersQuery->where('added_date >=', date('Y-m-d H:i:s', strtotime('-60 days')));
            }
            $users = $usersQuery->get()->getResult();
    
            $total = count($users);
    
            // 2. Create progress row
            $db->table('mail_progress')->insert([
                'notification_id' => $notificationId,
                'total' => $total,
                'sent' => 0,
                'percent' => 0,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
    
            // 3. Loop through and send mail
            $sentCount = 0;
            $i=1;
            foreach ($users as $user) {
                if($i==1){
                    $email = \Config\Services::email();
                    $config = [
                        'mailType' => 'html',
                        'charset'  => 'utf-8',
                        'wordWrap' => true,
                    ];
                    
                    $email->initialize($config);
                    // $email->setTo('primo.aishwaryabairagi@gmail.com');
                    $email->setTo($user->email);
                    $email->setSubject($subject);
                    $message = view('emails/notification_template', [
                        'subject'     => $subject,
                        'description' => $description
                    ]);
                
                    $email->setMessage($message);

                    // $email->setMessage($description);
                    // attach if exists
                    if ($attachment_file) {
                        $email->attach(FCPATH . 'images/attachments/' . $attachment_file);
                    }
                
                    if (! $email->send()) {
                        log_message('error', 'Mail send failed: ' . $email->printDebugger(['headers']));
                        return $this->response->setJSON([
                            'success' => false,
                            'message' => 'Daily mail limit exceeded. Please try again later.'
                        ]);
                    }
                }
                $i++;
                // update progress...
            }   

        }
    
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Notification saved',
            'notification_id' => $notificationId
        ]);
    }

    public function progress($notificationId)
    {
        $row = db_connect()->table('mail_progress')->where('notification_id', $notificationId)->get()->getRow();
        if (!$row) {
            return $this->response->setJSON(['percent' => 0, 'sent' => 0, 'total' => 0]);
        }
        return $this->response->setJSON([
            'percent' => $row->percent,
            'sent' => $row->sent,
            'total' => $row->total
        ]);
    }
}