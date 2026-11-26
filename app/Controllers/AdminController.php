<?php



namespace App\Controllers;



use App\Models\SignupModel;

use App\Models\ChatModel;

use App\Models\CommentModel;

use Config\Services;

use App\Models\UserVisitModel;
use CodeIgniter\I18n\Time;

class AdminController extends BaseController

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

    public function login()

    {

        $session = session();

        if(!$session->get('isLoggedInAdmin'))

        {

           return view('admin/index');

        }

        else

        {

            return redirect()->route('admin/home');

        }

        return view('admin/index');

    }

    public function logincheck()
    {
        extract($_POST);
        $session = session();
        $db = db_connect();
        if($session->get('isLoggedInAdmin'))
        {
            return redirect()->route('admin/home');
        }
        else
        {
            $SignupModel = model(SignupModel::class);
            $arr = ['email'=>$email,'password'=>md5($password)];
            $data = $SignupModel->where($arr)->first();
            $sql = "SELECT * FROM users WHERE email='".$email."' AND password='".md5($password)."' AND username='adminpanel'";
            $query = $db->query($sql);
            $count = $query->getNumRows();
            if($count == 1)
            {
                $update_login1 = "UPDATE users SET last_logi='".time()."', status='1' WHERE email='".$email."' AND password='".md5($password)."' AND username='adminpanel'";
                $query = $db->query($update_login1);
                $ses_data1 = [
                    'id' => $data['user_id'],
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'profile_pic'=>$data['profile_pic'],
                    'isLoggedInAdmin' => TRUE
                ];
                $session->set($ses_data1);
                $session->set('isLoggedInAdmin',True);
                $session->set('admin_id',$data['user_id']);
                return redirect('admin/home');
            }
            else
            {
                session()->setFlashdata('error','Email or password was incorrect.');
                return view('admin/index');
            }
        }
    }
    
    function conference_button_hide_show()
    {
        extract($_GET);
        $db = db_connect();
        $q = "SELECT * FROM site_setting Where button='conference'";
        $query = $db->query($q);
        if(!empty($query))
        {
            $result = $query->getRow();
            if(!empty($result))
            {
                $update = "UPDATE site_setting SET show_hide='".$show."' WHERE button='conference'";
                $query = $db->query($update);
            }
            else
            {
                $sqlupdate = "INSERT INTO site_setting(button,show_hide) VALUES('conference','".$show."')";
                $query = $db->query($sqlupdate);
            }
        }
    }

    public function home()
    {
        $session = session();
        $db = db_connect();
        $user_id = $this->session->admin_id;
        if(!$session->get('isLoggedInAdmin'))
        {
           return view('admin/index');
        }
        $SignupModel = model(SignupModel::class);
        $st = '1';
        $q = "SELECT * FROM product Where status='".$st."'";
        $query = $db->query($q);
        if(!empty($query))
        {
            $result = $query->getResult();
            $data['total_product'] = count($result);
        }
        $q1 = "SELECT * FROM customer_order Where status='".$st."'";
        $query1 = $db->query($q1);
        if(!empty($query1))
        {
            $result1 = $query1->getResult();
            $data['total_order'] = count($result1);
        }
        $q2 = "SELECT * FROM video";
        $query2 = $db->query($q2);
        if(!empty($query2))
        {
            $result2 = $query2->getResult();
            $data['total_video'] = count($result2);
        }
        $data['total_user'] = $SignupModel->get()->getNumRows();
        $q5 = "SELECT * FROM site_setting Where button='conference'";
        $query5 = $db->query($q5);
        $data['conference_button'] = $query5->getRow();
        $date = date('Y-m-d');
        $q6 = "SELECT * FROM users WHERE added_date='".$date."'";
        $query6 = $db->query($q6);
        if(!empty($query6))
        {
            $result6 = $query6->getResult();
            $data['today_registration'] = $result6;
        }
        
        $q7 = "SELECT * FROM reported_post INNER JOIN posts ON reported_post.postId=posts.post_id ORDER BY report_id DESC";
     
        $query7 = $db->query($q7);
        if(!empty($query7))
        {
            $result7 = $query7->getResult();
            foreach($result7 as $res)
            {
                $reported_by = $res->reported_by;
                $user_id = $res->user_id;
                $res->report_by_detail = $SignupModel->where('user_id',$reported_by)->first();
                $res->post_by_detail = $SignupModel->where('user_id',$user_id)->first();
            }
            $data['report'] = $result7;
        }
        $data['detail'] = $SignupModel->where('user_id',$user_id)->where('username','adminpanel')->first();
        return view('admin/home',$data);
    }

    public function logoutadmin()

    {         

        $session = session();



        session()->remove('isLoggedInAdmin');
        if(empty($session->get('isLoggedInAdmin')))

        {

            $db = db_connect();

            $update_login1 = "UPDATE users SET status='0',logout_time='".time()."' WHERE username='adminpanel'";

            $query = $db->query($update_login1);

            

            $session->destroy();
            return redirect()->to('admin');

        }

    }

    public function profile()
    {

        $session = session();
        $user_id = $this->session->admin_id;
        $db = db_connect();
        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $SignupModel = model(SignupModel::class);
        $sql = "SELECT * FROM users WHERE user_id='".$user_id."'";
        $query = $db->query($sql);
        if(!empty($query))
        {
            $result = $query->getRow();
            $data['profile_detail'] = $result;
            return view('admin/profile',$data);
        }
    }

    public function profile_update()

    {

        $session = session();

/*        $user_session = $session->get($ses_data1);

        $user_id = $this->session->id;*/

        $user_id = $this->session->admin_id;
        

        $db = db_connect();



        if(!$session->get('isLoggedInAdmin'))

        {

           return redirect('admin');

        }

        $SignupModel = model(SignupModel::class);



        extract($_POST);



        $sql = "UPDATE users SET name='".$name."', phone='".$phone."', address='".$address."' Where user_id='".$user_id."'";

        $query = $db->query($sql);

        if(!empty($query))

        {

            $sql = "SELECT * FROM users WHERE user_id='".$user_id."'";

            $query = $db->query($sql);

            $result = $query->getRow();



            $data['profile_detail'] = $result;

        }

        return view('admin/profile', $data);;

    }

    public function change_password()

    {

        $session = session();

        /*$user_session = $session->get($ses_data1);

        $user_id = $this->session->id;*/

        $user_id = $this->session->admin_id;
        

        if(!$session->get('isLoggedInAdmin'))

        {

           return redirect('admin');

        }

        return view('admin/change-password');

    }

    public function update_password()

    {

        $session = session();

       /* $user_session = $session->get($ses_data1);

        $user_id = $this->session->id;*/

        $user_id = $this->session->admin_id;
        

        if(!$session->get('isLoggedInAdmin'))

        {

           return redirect('admin');

        }

        $db = db_connect();



        extract($_POST);


        $pass = md5($password_confirm);

        $sql = "UPDATE users SET password='".$pass."' WHERE username='adminpanel'";
        //echo $sql; die;
        $query = $db->query($sql);

        if(!empty($query))
        {
           $session->setFlashdata('success_message', 'Password Successfully Updated.');
        }
        else
        {
            $session->setFlashdata('error_message', 'Password Not Updated.');
        }


        return redirect('admin/change-password');
        //return view('admin/change-password');

    }

    public function match_password()

    {

        $session = session();

        $user_id = $this->session->id;



        if(!$session->get('isLoggedInAdmin'))

        {

           return redirect('admin');

        }

        $db = db_connect();

        extract($_POST);

        $pass = md5($current_password);

        $sql = "SELECT * FROM users WHERE username='adminpanel' AND password='".$pass."'";
        $query = $db->query($sql);

        $count = $query->getNumRows();

        if($count == 1)

        {

            echo "1"; die;

        }

        else

        {

            echo "0"; die;

        }

        //$result = $query->getRow()

    }

    public function customer_order()

    {

        $session = session();

        $user_id = $this->session->id;



        if(!$session->get('isLoggedInAdmin'))

        {

           return redirect('admin');

        }

        $db = db_connect();



        $sql = "SELECT customer_order.id as o_id,shipping_status,shipping_cost,transaction_id,discounted_price,title,pro_img,product.id as p_id,customer_order_item.price as o_price,customer_order_item.quantity as qty,customer_order.status as p_status FROM product INNER JOIN customer_order_item ON product.id=customer_order_item.product_id  INNER JOIN customer_order ON customer_order_item.order_id=customer_order.id WHERE customer_order.transaction_id!=''";

        $query = $db->query($sql);



        if(!empty($sql))

        {

            $result = $query->getResult();



            $data['order_detail'] = $result;

        }



        return view('admin/customer-orders',$data);

    }

    public function shipping_status()

    {

        $session = session();

        $user_id = $this->session->id;



        if(!$session->get('isLoggedInAdmin'))

        {

           return redirect('admin');

        }

        $db = db_connect();



        extract($_POST);



        $sql = "UPDATE customer_order SET shipping_status='".$shipping_status."' Where id='".$o_id."'";

        $query = $db->query($sql);



        if(!empty($query))

        {

            echo "1";

        }

        else

        {

            echo "0";

        }

    }
    
    /*function reported_post($id=null)
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();
        $SignupModel = model(SignupModel::class);


    }*/
    
    function reported_post($id=null)
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();
        $SignupModel = model(SignupModel::class);
        $sql = "SELECT * FROM reported_post INNER JOIN posts ON reported_post.postId=posts.post_id WHERE report_id='".$id."' AND report_status IS NULL";
        $query = $db->query($sql);
        $result = $query->getRow();
        
        /*echo $sql;
        echo "<pre>";
        print_r($result); 
        die;*/
        if(!empty($result))
        {
            $post_by = $result->user_id;
            $report_by = $result->reported_by;
            
            $postId = $result->postId;
            $post = "SELECT posts.video_id as v_id,posts.post_id as p_id,posts.event_id as e_id,posts.group_id as g_id ,users.user_id as u_id ,posts.post_content as p_content ,posts.post_added as p_added,users.name as u_name,users.username as u_username,users.profile_pic u_profile,post_like.val as l_val,posts.post_img as p_img,post_like.user_id as like_user_id,post_like.post_id as like_post_id,posts.user_id as p_u_id,SUM(post_like.val) as count_l_id FROM posts INNER JOIN users ON posts.user_id=users.user_id LEFT JOIN post_like ON posts.post_id=post_like.post_id WHERE posts.post_id ='".$postId."'";
            $query = $db->query($post);
            $post = $query->getRow();
            $result->post = $post;  
            $post_id = $post->p_id;
            $group_id = $post->g_id;
            $event_id = $post->e_id;
            $video_id = $post->v_id;
            $u_id = $post->u_id;
            $result->post_id = $post_id;
            $result->group_id = $group_id;
            $result->event_id = $event_id;
            $result->video_id = $video_id;
            
            date_default_timezone_set('Canada/Central');
            if(isset($post->e_id) && $post->e_id!="")
            {
                $sq = "SELECT * FROM events WHERE id ='".$event_id."'";
                $que = $db->query($sq);
                $res = $que->getRow();
                if(!empty($res))
                {
                    $result->event = $res;
                }
            }

            if(isset($post->v_id) && $post->v_id!="")
            {
                $sq = "SELECT * FROM video WHERE id ='".$video_id."'";
                $que = $db->query($sq);
                $res = $que->getRow();
                if(!empty($res))
                {
                    $result->video = $res;
                }
            }
            
            if($group_id!="")
            {
                $result->group_id=$group_id;
                $sql3 = "SELECT * FROM `groups` WHERE group_id='".$group_id."'";
                $query3 = $db->query($sql3);
                $row3 = $query3->getRow();
                $result->group_name=$row3->group_name;
                $group_admin = $row3->group_admin;
                if($group_admin==$user_id)
                {
                    $result->admin="yes";
                }

                $sql4 = "SELECT * FROM group_members WHERE group_id='".$group_id."' AND user_id='".$user_id."'";
                $query4 = $db->query($sql4);
                $row4 = $query4->getRow();
                if(!empty($row4))
                {
                    $result->editor="yes";
                }
            }
            
            $result->report_by_detail = $SignupModel->where('user_id',$report_by)->first();
            $result->post_by_detail = $SignupModel->where('user_id',$post_by)->first();
            $data['result'] = $result;
            return view('admin/reported-post',$data);
        }
        else
        {
            return redirect('admin');
        }
        
    }
    
    function ignore_report()
    {
        extract($_POST);
        $db = db_connect();
        $sql = "UPDATE reported_post SET report_status='ignore' WHERE report_id='".$id."'";
        $query = $db->query($sql);
        // echo '1';
    }
    
    function delete_report()
    {
        extract($_GET);
        $db = db_connect();
        
        //print_r($_GET); die;
        
    

        $user_id = $this->session->id;
        
        
        $sql_reported = "SELECT * FROM `reported_post` WHERE report_id='".$id."'";
        $query_reported = $db->query($sql_reported);
        $row_reported = $query_reported->getRow();
        if(!empty($row_reported))
        {

            $sql1 = "SELECT * FROM posts WHERE post_id='".$row_reported->postId."'";
            $query1 = $db->query($sql1);
            $row = $query1->getRow();
            if(!empty($row))
            {
                $post_img =  $row->post_img;
            }
    
            $sql = "DELETE FROM posts WHERE post_id='".$row_reported->postId."'";
            $query = $db->query($sql);
    
            if(!empty($query))
            {
                if(!empty($row))
                {
                    if(isset($post_img) && $post_img!=" ")
                    {
                        $p_img = $post_img;
                        $exp = explode(',',$p_img);
                        $count = count($exp);
                        
                        for($i=0;$i<$count;$i++)
                        {
                            $p = FCPATH .$exp[$i];
                            unlink($p);
                        }
                    }
                }
                
                echo $row_reported->postId;
    
            }
    
            else
    
            {
    
                echo "0";
    
            }
        }
        else

        {

            echo "0";

        }
    }
    
    public function getVisitorStats()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();


        $userVisitModel = new UserVisitModel();

        $today = $userVisitModel
            ->where('DATE(created_at)', date('Y-m-d'))
            ->countAllResults();

        $startOfWeek = date('Y-m-d 00:00:00', strtotime('monday this week'));
        $endOfWeek = date('Y-m-d 23:59:59', strtotime('sunday this week'));

        $thisWeek = $userVisitModel
            ->where('created_at >=', $startOfWeek)
            ->where('created_at <=', $endOfWeek)
            ->countAllResults();

        $thisMonth = $userVisitModel
            ->where('MONTH(created_at)', date('m'))
            ->where('YEAR(created_at)', date('Y'))
            ->countAllResults();

        $startOfThreeMonthsAgo = date('Y-m-01 00:00:00', strtotime('-3 months'));
        $endOfCurrentMonth = date('Y-m-t 23:59:59');

        $lastThreeMonths = $userVisitModel
            ->where('created_at >=', $startOfThreeMonthsAgo)
            ->where('created_at <=', $endOfCurrentMonth)
            ->countAllResults();

        return $this->response->setJSON([
            'today' => $today,
            'thisWeek' => $thisWeek,
            'thisMonth' => $thisMonth,
            'lastThreeMonths' => $lastThreeMonths
        ]);
    }
    
    public function country_wise_visitor()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();


        $userVisitModel = new UserVisitModel();

        // Query to count visitors by country
        $countryWiseCounts = $userVisitModel
            ->select('country, COUNT(*) as count')
            ->groupBy('country')
            ->findAll();

        return $this->response->setJSON([
            'countryWiseCounts' => $countryWiseCounts,
        ]);
    }

}