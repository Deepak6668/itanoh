<?php

namespace App\Controllers;
use App\Models\SignupModel;
use CodeIgniter\HTTP\Response;
use CodeIgniter\Cookie\Cookie;
use Config\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


class Home extends BaseController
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

    public function index()
    {
        return view('welcome_message');
    }
    
    public function delete_data($id)
    {
        die('a');
        $db = db_connect();
        extract($_GET);
        $sql = "SELECT * FROM users WHERE user_id='".$id."'";
        $query = $db->query($sql);
        $detail = $query->row();
            print_r($detail);
            die();
        /*$sql1 = "DELETE FROM users Where user_id='".$id."'";
        $query1 = $db->query($sql1);*/
        
        $str = $detail->profile_pic;
        $parts = explode('/', $str);
        echo $parts[0];
        echo $parts[1];
        die();
        unlink($p);
        
        $sql2 = "DELETE FROM friend_request Where request_by='".$id."' OR request_to='".$id."'";
        $query2 = $db->query($sql2);
    }
    
    function orphane()
    {
        $db = db_connect();
       /* $builder = $db->table('posts');
        $builder->select('posts.*');
        $builder->join('users', 'users.user_id = posts.user_id', 'left');
        $builder->where('users.user_id', null); // Get only posts with no matching user
        
        $query = $builder->get();
        $orphanPosts = $query->getResult();
        print_r($orphanPosts);*/
        $builder = $db->table('friend_request');
        $builder->select('friend_request.*');
        $builder->join('users', 'users.user_id = friend_request.request_by', 'left');
        $builder->where('users.user_id', null); // Get only posts with no matching user
        
        $query = $builder->get();
        $orphanPosts = $query->getResult();
        echo "<pre>";
        print_r($orphanPosts);
        
    }

    public function login()
    {
        $session = session();
        echo $session->get('isLoggedIn');
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        else
        {
            return redirect()->route('home');
        }
    }

    public function dologin()
    {
        extract($_POST);
        $session = session();
        if($session->get('isLoggedIn'))
        {
            return redirect()->route('home');
        }
        else
        {
            $db = db_connect();
            $SignupModel = model(SignupModel::class);
            $arr = ['email'=>$email,'password'=>md5($password)];
            $data = $SignupModel->where($arr)->first();
            $sql = "SELECT * FROM users WHERE email='".$email."' AND password='".md5($password)."' AND username!='adminpanel'";
            $query = $db->query($sql);
            $count = $query->getNumRows();
            if($count>0)
            {
                $row = $query->getRow();
                if($row->account_status == '2')
                {
                    session()->setFlashdata('error','Votre compte a été supprimé.');
                    return redirect()->route('login');
                }
                
                $update_login1 = "UPDATE users SET last_logi='".time()."',login_status='Active',status='1' WHERE user_id='".$data['user_id']."'";
                $query = $db->query($update_login1);
                $ses_data = [
                    'id' => $data['user_id'],
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'profile_pic'=>$data['profile_pic'],
                    'isLoggedIn' => TRUE
                ];

                $session->set($ses_data);
                if(isset($remember))
                {  
                    helper('cookie');
                    $encrypter = \Config\Services::encrypter();
                    $pass = $encrypter->encrypt($password);
                    $em = $encrypter->encrypt($email);
                    setcookie('auth_cookie','1',time() + 60*60*24*30);
                    setcookie('auth_pass',$pass,time() + 60*60*24*30);
                    setcookie('auth_id',$em,time() + 60*60*24*30);
                }
                return redirect()->route('home');
            }
            else
            {
                session()->setFlashdata('error','Adresse électronique ou mot de passe incorrect.');
                return redirect()->route('login');
            }
        }
    }
    
    
    function user_activity()
    {
        $db = db_connect();
        $sql = "SELECT * FROM users WHERE login_status='Active'";
        $query = $db->query($sql);
        $count = $query->getNumRows();
        if($count>0)
        {
            $time = time();
            $result = $query->getResult();
            foreach($result as $res)
            {
                $last_logi = $res->last_logi;
                $diff = (int)$time-(int)$last_logi;
                if($diff>5000)
                {
                    $user_id = $res->user_id;
                    $null = 'Deactive';
                    $update_login1 = "UPDATE users SET status='0',login_status='".$null."',logout_time='".time()."' WHERE user_id='".$user_id."'";
                    $query1 = $db->query($update_login1);
                    
                }
            }
        }
        return true;
    }
    
    
    function update_login_time()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           echo "loggedout";
           return;
        }
        $user_id = (int) $session->get('id');
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        $db = db_connect();
        $row = $db->query("SELECT login_status FROM users WHERE user_id=".$user_id." LIMIT 1")->getRow();
        if (empty($row) || $row->login_status !== 'Active') {
            echo "loggedout";
            return;
        }
        $db->query("UPDATE users SET last_logi='".time()."' WHERE user_id=".$user_id);
    }

    public function signup()
    {
        $db = db_connect();
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
            $sql = "SELECT * FROM countries";
            $query = $db->query($sql);
            $result['result'] = $query->getResult();
            return view('signup',$result);
        }
        else
        {
            return redirect()->route('home');
        }
    }
    
    public function dosignup()
    {
        $SignupModel = model(SignupModel::class);
        extract($_POST);
        $number = $phone_number;
        $db = db_connect();
        $randomNumber = rand(1000, 9999);
        $username = $username . $randomNumber;

        $sql = "SELECT * FROM users Where username ='".$username."'";
        $query = $db->query($sql);
        $result = $query->getResult();
        if(!empty($result))
        {
            $data = array(
                'name' => $name,
                'email' => $email,
                'number' => $number,
                'code'=>$phone_code,
                'country'=>$country,
                'username' => $username
            );
            session()->setFlashdata('error',"Ce nom d'utilisateur existe déjà.");
            return redirect()->route('signup')->withInput();
        }
        else
        {
            $sql = "SELECT * FROM users Where email ='".$email."'";
            $query = $db->query($sql);
            $result = $query->getResult();
            if(!empty($result))
            {
               $data = array(
                    'name' => $name,
                    'email' => $email,
                    'number' => $number,
                    'code'=>$phone_code,
                    'username' => $username
                );
                session()->setFlashdata('error',"Cette adresse e-mail existe déjà.");
                return redirect()->route('signup')->withInput();
            }
            else
            {
                $validation = \Config\Services::validation();
            
                $rules = [
                    'name' => 'required',
                    'email' => 'required|valid_email|is_unique[users.email]',
                    'phone_number' => 'required|numeric',
                    'phone_code' => 'required',
                    'gender'=>'required',
                    'username' => 'required|is_unique[users.username]',
                    'password' => [
                        'label' => 'Password',
                        'rules' => 'required|min_length[6]|regex_match[/^(?=.*[a-zA-Z])(?=.*\d)(?=.*[^a-zA-Z\d]).{6,}$/]',
                        'errors' => [
                            'regex_match' => 'Le mot de passe doit comporter au moins 6 caractères et inclure au moins une lettre, un chiffre et un symbole.'
                        ]
                    ],
                    'country' => 'required',
                ];
                if (!$this->validate($rules)) {
                    return redirect()->route('signup')->withInput()->with('errors', $validation->getErrors());
                }
                $SignupModel->save([
                    'name' => $name,
                    'email'  => $email,
                    'gender'=>$gender,
                    'phone'  => $number,
                    'code'=>$phone_code,
                    'username' => $username,
                    'country'=>$country,
                    'password'=>md5($password),
                    'status'=>0,
                    'added_date'=>date('Y-m-d')
                ]);
                
                /*email sent*/
                $mail = $email;
                
               
            $mail = new PHPMailer(true);  

            try {
                $content = '<!DOCTYPE html>
                <html>
                  <head>
                   <title>Registration</title>
                   <meta charset="UTF-8">
                   <meta http-equiv="Content-Type" content="text/html;">
                   <link href="https://fonts.googleapis.com/css?family=Ubuntu+Condensed" rel="stylesheet">
                   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
                   <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
                  </head>
                  <body style="font-family: Ubuntu Condensed, sans-serif;">
                      <div class="container">
                         <div class="row">
                            <div class="col"></div>
                            <div class="col-sm-7">
                               <div style="background-color:#eee; border:0px solid #eee; padding: 10px;">
                                  <div class="row"><div class="col-sm-7">
                                     <img src="'.base_url().'/assets/images/logo.png" style="height:55px;"/>
                                  </div>
                               </div>
                            </div>
                            <div style="background-color:; border:1px solid #eee; padding: 10px;">
                                 <hr/>
                               <p style="font-size:16px;" align="justify">
                                  Bonjour '. $name .',
                               </p>
                              <p>Merci de votre inscription. Votre compte a bien été créé.</p>
                               <p>Nom dutilisateur: '. esc($username).'</p>
                               <p>Email: '. esc($email).'</p>
                               <p>Vous pouvez désormais vous connecter à votre compte et commencer à utiliser nos services.</p>
                               <p>Si vous nêtes pas inscrit à ce compte, veuillez ignorer cet e-mail.</p>
                               <p>Salutations,<br><strong>Léquipe ITANOH</strong></p>
                              <p style="font-size:18px;" align="justify">
                              <br> 
                              Direction:   +1 438-995-41 09 Bureau Canada<br> 
                              Assistance: + 33 620-232 408  représentant France</b><br><br>
                              Merci pour votre confiance !<br>
                               </p>
                               <hr/>
                            </div>
                            <div style="background-color:#eee; border:0px solid #CCC; padding: 10px;">Recevez des prières audio en nous écrivant surWhatsapp au +1438-995-4109</div>
                            </div>
                            <div class="col"></div>
                         </div>
                      </div>
                   </body>
                   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-w76A2z02tPqdjYQ+08mQZbNt3ap5fFyfXnEjCmvxjwElI9E+uNSjD8z4y4Ck2x3L" crossorigin="anonymous"></script>
                </html>';
                $message = $content;

                $this->configureSmtpMailer($mail, $email, 'Merci de vous inscrire sur ITANOH', $message);

                if(!$mail->send()) {

                   $error = $mail->printDebugger();

                   session()->setFlashdata('error',$error);

                   return redirect()->route('signup');

                }

                else {

                    

                    session()->setFlashdata('success','Inscrit avec succès.');

                    return redirect()->route('signup');

                }

                

            } catch (phpmailerException $e) {

               //Pretty error messages from PHPMailer

              session()->setFlashdata('error',$e->errorMessage());

              return redirect()->route('signup');

            } catch (Exception $e) {

                session()->setFlashdata('error',$e->getMessage());

            }

            return redirect()->route('signup');

            }
        }
    }
    
    
    public function home()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return view('login');
        }

        $SignupModel = model(SignupModel::class);
        $db = db_connect();
        $user_id = $session->get('id');
        $data['detail'] = $SignupModel->where('user_id', $user_id)->first();

        $city = $data['detail']['city'];
        $country = $data['detail']['country'];
        $state = $data['detail']['state'];

        // Notifications
        $data['read_msg'] = $db->table('notification')
            ->where(['user_id' => $user_id, 'read_msg' => 0])
            ->countAllResults() >= 1 ? 1 : 0;

        // Friend IDs
        $friend_ids = [];
        $friends = $db->table('friend_request')
            ->groupStart()
                ->where('request_by', $user_id)
                ->orWhere('request_to', $user_id)
            ->groupEnd()
            ->where('request_status', 1)
            ->get()->getResult();

        foreach ($friends as $frnd) {
            if ($frnd->request_by != $user_id) {
                $friend_ids[] = $frnd->request_by;
            } elseif ($frnd->request_to != $user_id) {
                $friend_ids[] = $frnd->request_to;
            }
        }

        // Friend List (sidebar: 15 at a time)
        if (!empty($friend_ids)) {
            $builder = $db->table('users');
            $builder->select('user_id, name, username, profile_pic, status, last_logi, logout_time')
                    ->whereIn('user_id', $friend_ids)
                    ->where('account_status', '1')
                    ->orderBy('name', 'ASC')
                    ->limit(16);
            $sidebarFriends = $builder->get()->getResult();
            $data['sidebar_friends_more'] = count($sidebarFriends) > 15 ? 1 : 0;
            if ($data['sidebar_friends_more']) {
                array_pop($sidebarFriends);
            }
            $data['friend_list'] = $sidebarFriends;
        }
         $sugg_friend_ids = [];
        $sugg = $db->table('friend_request')
            ->groupStart()
                ->where('request_by', $user_id)
                ->orWhere('request_to', $user_id)
            ->groupEnd()
            ->get()->getResult();
        foreach ($sugg as $frnds) {
            if ($frnds->request_by != $user_id) {
                $sugg_friend_ids[] = $frnds->request_by;
            } elseif ($frnds->request_to != $user_id) {
                $sugg_friend_ids[] = $frnds->request_to;
            }
        }

        // People You May Know Suggestion
        $suggestedBuilder = $db->table('users');
        $suggestedBuilder->select('*')
            ->where('account_status', '1')
            ->whereNotIn('user_id', array_merge([$user_id], $sugg_friend_ids)) 
            ->groupStart()
                ->orWhere('city', $city)
                ->orWhere('state', $state)
                ->orWhere('country', $country)
            ->groupEnd();

        // Limit suggestions to, say, 10 users
        $data['people_you_may_know'] = $suggestedBuilder->limit(3)->get()->getResult();
      
        $sql = "SELECT * FROM product WHERE status='1' ORDER BY id DESC LIMIT 2";
        $query = $db->query($sql);

        if (!empty($query)) {
            $result = $query->getResult();
            $data['product_list'] = $result;
        }
       
        // More logic (chat, posts, comments, groups...) should follow similarly optimized.
        
        return view('home', $data);
    }
    
    public function getStates()
    {
        $db = db_connect();
        extract($_POST);
        $countryId = $country_id;
        $states = "SELECT * FROM states WHERE country_id='".$countryId."'";
        $query1 = $db->query($states);
        $arr=$query1->getResult();
        echo json_encode($arr);
    }

    public function getCities()
    {
        $db = db_connect();
        extract($_POST);
        $stateId = $state_id;
        $states = "SELECT * FROM cities WHERE state_id='".$stateId."'";
        $query1 = $db->query($states);
        $arr=$query1->getResult();
        echo json_encode($arr);
    }

    function get_conference_button_detail()
    {
        $db = db_connect();
        $q = "SELECT * FROM site_setting Where button='conference'";
        $query = $db->query($q);
        if(!empty($query))
        {
            $row = $query->getRow();
            if($row->show_hide==0)
            { echo 'hide';}
            else
            { echo 'show';}
        }
        else
        { echo 'hide'; }
    }

    public function logout()
    {
        $session = session();
        $user_id = $this->session->id;
        $db = db_connect();
        $update_login1 = "UPDATE users SET status='0',login_status='Deactive',logout_time='".time()."' WHERE user_id='".$user_id."'";
        $query = $db->query($update_login1);
        if(!empty($query))
        {
            $session->destroy();
        }
        return redirect()->route('login');
    }


    public function loginwithocean()
    {
        extract($_POST);
        $session = session();
        $SignupModel = model(SignupModel::class);
        $data = $SignupModel->where('email',$email)->first();
        if(!empty($data))
        {
            $p = md5($password);
            $arr = ['email'=>$email,'password'=>$p];
            $db = db_connect();
            $update_login1 = "SELECT * FROM users WHERE email='".$email."' AND password='".$p."' order by user_id DESC limit 1";
            $query = $db->query($update_login1);
            $count = $query->getNumRows();
            if($count > 0)
            {
                $check = $query->getRow();
                $ses_data = [
                    'id' => $check->user_id,
                    'name' => $check->name,
                    'email' => $check->email,
                    'profile_pic'=>$check->profile_pic,
                    'isLoggedIn' => TRUE
                ];

                $url = 'https://oceandegrace.com/app-login/'.$email.'/'.$password;
                $final_url = str_replace("@","___",$url);
                $res = file_get_contents($final_url);

                if($res!='0' && $res!='1' && $res!='2' && $res!='3')
                {
                    $session->set($ses_data);
                }
                elseif($res=='0')
                {
                    session()->setFlashdata('error','Veuillez saisir votre adresse e-mail et votre mot de passe.');
                }
                elseif($res=='1')
                {
                    session()->setFlashdata('error','Adresse électronique ou mot de passe incorrect.');
                }
                elseif($res=='2')
                {
                    session()->setFlashdata('error',"Adresse électronique non enregistrée dans l'océan.");
                }
                elseif($res=='3')
                {
                    session()->setFlashdata('error','Le mot de passe était incorrect.');   
                }
            }
            else
            {
                session()->setFlashdata('error',"Veuillez saisir l'adresse e-mail et le mot de passe corrects.");
            }
        }
        else
        {
            $url = 'https://oceandegrace.com/app-login/'.$email.'/'.$password;
            $final_url = str_replace("@","___",$url);
            $res = file_get_contents($final_url);
            $db = db_connect();
            if($res!='0' && $res!='1' && $res!='2' && $res!='3')
            {
                $response = json_decode($res);
                $p = md5($response->password);
                $date = date('Y-m-d');
                $status = 1;
                $c = 0;
              
                $sqlupdate = "INSERT INTO users(name,email,username,phone,password,status,added_date,place_lives,current_place,m_status,work_edu,address,profile_pic,cover_pic,friend_count,pwd_code,hobbies,bio,last_logi,logout_time) VALUES('".$response->nom_prenom."','".$response->email."','".$response->pseudo."','".$response->contact."','".$p."','".$status."','".$date."','','','','','','','','".$c."','','','','','')";
                $query = $db->query($sqlupdate);
                /*$SignupModel->save([
                    'name' => $response->nom_prenom,
                    'email'  => $response->email,
                    'username' => $response->username,
                    'phone'  => $response->contact,
                    'password'=>$p,
                    'status'=>1,
                    'added_date'=>date('Y-m-d')
                ]);*/
                $arr = ['email'=>$response->email,'password'=>$p];
                $check = $SignupModel->where($arr)->first();
                $ses_data = [
                    'id' => $check['user_id'],
                    'name' => $check['name'],
                    'email' => $check['email'],
                    'profile_pic'=>$check['profile_pic'],
                    'isLoggedIn' => TRUE
                ];
                $session->set($ses_data);
            }
            elseif($res=='0')
            {
                session()->setFlashdata('error','Veuillez saisir votre adresse e-mail et votre mot de passe.');
            }
            elseif($res=='1')
            {
                session()->setFlashdata('error','Adresse électronique ou mot de passe incorrect.');
            }
            elseif($res=='2')
            {
                session()->setFlashdata('error',"Adresse électronique non enregistrée dans l'océan.");
            }
            elseif($res=='3')
            {
                session()->setFlashdata('error',"Le mot de passe était incorrect.");   
            }
            else
            {
                session()->setFlashdata('error',"L'e-mail existe déjà.");
            }
        }
    }

    public function signupwithocean()
    {
        extract($_POST);
        $resp = file_get_contents('https://oceandegrace.com/checksociallogin.php');
        print_r($resp);
        die();
        $session = session();
        $SignupModel = model(SignupModel::class);
        if($resp!='not')
        {
            $response = json_decode($resp);
            $email = $response->email;
            $data = $SignupModel->where('email',$email)->first();
            if(!empty($data))
            {
                $ses_data = [
                    'id' => $data['user_id'],
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'profile_pic'=>$data['profile_pic'],
                    'isLoggedIn' => TRUE
                ];
                $session->set($ses_data);
                echo "login";
            }
            else
            {
                $SignupModel->save([
                    'name' => $response->nom_prenom,
                    'email'  => $email,
                    'phone'  => $response->contact,
                    'password'=>$response->password,
                    'status'=>1,
                    'added_date'=>date('Y-m-d')
                ]);
                $arr = ['email'=>$response->email,'password'=>$response->password];
                $check = $SignupModel->where($arr)->first();
                $ses_data = [
                    'id' => $check['user_id'],
                    'name' => $check['name'],
                    'email' => $check['email'],
                    'profile_pic'=>$check['profile_pic'],
                    'isLoggedIn' => TRUE
                ];
                $session->set($ses_data);
                echo 'login';
            }
        }
        else
        {
            session()->setFlashdata('error','Veuillez vous connecter au site océanographique.');
            echo "error";
        }
    }

    public function profile()
    {
        $session = session();
         $db = db_connect();
        $SignupModel = model(SignupModel::class);
        if(!$session->get('isLoggedIn'))
        {
           return redirect()->route('login');
        }
        $user_id = $this->session->id;
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
        $user_country = $data['detail']['country'];
        $user_state = $data['detail']['state'];
        $user_city = $data['detail']['city'];
        
        $country_detail = "SELECT * FROM countries WHERE Country_ID='".$user_country."'";
        $country_name_query = $db->query($country_detail);
        
        $country_row = $country_name_query->getRow();
        $data['country_name'] = $country_row ? $country_row->Name : '--';
        
        $state_detail = "SELECT * FROM states WHERE id='".$user_state."'";
        $state_name_query = $db->query($state_detail);
        $state_row = $state_name_query->getRow();

        $data['state_name'] = $state_row ? $state_row->name : '--';
        
        $city_detail = "SELECT * FROM cities WHERE id='".$user_city."'";
        $city_name_query = $db->query($city_detail);
        $city_row = $city_name_query->getRow();
        $data['city_name'] = $city_row ? $city_row->name : '--';

        $edu = "SELECT * FROM user_education Where uid='".$user_id."'";
        $edu_query = $db->query($edu);
        $data['education'] = $edu_query->getResult();

        $work = "SELECT * FROM user_work Where uid='".$user_id."'";
        $work_query = $db->query($work);
        $data['work'] = $work_query->getResult();

        $sql = "SELECT * FROM friend_request Where request_by='".$user_id."' OR request_to='".$user_id."'";
        $query = $db->query($sql);
        $result = $query->getResult();
        foreach($result as $val)
        {
            $request_status = $val->request_status;
            if($request_status == 1)
            {
                $frndlist = "SELECT * FROM users INNER JOIN friend_request ON users.user_id=friend_request.request_by OR users.user_id=friend_request.request_to Where friend_request.request_status='".$request_status."' AND users.account_status='1' AND users.user_id!='".$user_id."' AND (friend_request.request_to='".$user_id."' OR friend_request.request_by='".$user_id."') ORDER BY logout_time<last_logi DESC";
                $frndquery = $db->query($frndlist);
                $resultfrnd = $frndquery->getResult();
                if(!empty($resultfrnd))
                {
                    $data['friend_list'] = $resultfrnd;
                }
            }
        }
        $post = "SELECT * FROM notification WHERE user_id='".$user_id."' AND read_msg=0";
        $querypost = $db->query($post);
        $count = $querypost->getNumRows();
        if($count >= 1)
        {
            $data['read_msg'] = 1; //not read all
        }
        else
        {
            $data['read_msg'] = 0; //read all
        }
        
        $country_sql = "SELECT * FROM countries";
        $country_query = $db->query($country_sql);
        $data['country'] = $country_query->getResult();
        
        $state_sql = "SELECT * FROM states WHERE country_id='".$user_country."'";
        $state_query = $db->query($state_sql);
        $data['states'] = $state_query->getResult();
        
        $city_sql = "SELECT * FROM cities WHERE state_id='".$user_state."'";
        $city_query = $db->query($city_sql);
        $data['cities'] = $city_query->getResult();

        $sql = "SELECT * FROM live_stream WHERE live_status='live' AND live_status_button='1'";
        $query = $db->query($sql);
        $count = $query->getNumRows();
        if($count > 0)
        {
            $live_status = 1;
            $data['live_status'] = 1;
        }
       
        return view('profile',$data);
    }

    public function add_education()
    {
        $session = session();
        $user_id = $this->session->id;
        extract($_POST);
        $db = db_connect();
        $school = trim((string) ($school ?? ''));
        $class = trim((string) ($class ?? ''));
        $passing_year = trim((string) ($passing_year ?? ''));
        $type = (string) ($type ?? 'new');
        $db->query(
            'INSERT INTO user_education(uid,school_name,course_name,passing_year) VALUES('
            . (int) $user_id . ','
            . $db->escape($school) . ','
            . $db->escape($class) . ','
            . $db->escape($passing_year) . ')'
        );

        $edu_id = (int) $db->insertID();
        $schoolHtml = esc($school);
        $classHtml = esc($class);
        $yearHtml = esc($passing_year);
        $row = '<tr class="education-' . $edu_id . '"><td>' . $schoolHtml . '</td><td>' . $classHtml . '</td><td>' . $yearHtml . '</td><td><a href="javascript:void(0);" onclick="delete_education(\'' . $edu_id . '\');"><i class="fa-regular fa-circle-xmark"></i></a></td></tr>';
        if ($type == 'new') {
            echo '<div class="itanoh-profile-table-wrap"><table class="table" id="education-table"><thead><tr><th>Institute/School</th><th>Course/Class</th><th>Year Of Passing</th><th></th></tr></thead><tbody id="edu-body">' . $row . '</tbody></table></div>';
        } else {
            echo $row;
        }
    }

    public function add_work()
    {
        $session = session();
        extract($_POST);
        $db = db_connect();
        $company = trim((string) ($company ?? ''));
        $designation = trim((string) ($designation ?? ''));
        $from = date('Y-m-d', strtotime((string) ($from ?? '')));
        $to = date('Y-m-d', strtotime((string) ($to ?? '')));
        $type = (string) ($type ?? 'new');
        $uid = (int) ($this->session->id ?: ($user_id ?? 0));
        $db->query(
            'INSERT INTO user_work(uid,company_name,designation,work_from,work_to) VALUES('
            . $uid . ','
            . $db->escape($company) . ','
            . $db->escape($designation) . ','
            . $db->escape($from) . ','
            . $db->escape($to) . ')'
        );
        $wid = (int) $db->insertID();
        $companyHtml = esc($company);
        $designationHtml = esc($designation);
        $fromHtml = esc($from);
        $toHtml = esc($to);
        $row = '<tr class="work-' . $wid . '"><td>' . $companyHtml . '</td><td>' . $designationHtml . '</td><td>' . $fromHtml . '</td><td>' . $toHtml . '</td><td><a href="javascript:void(0);" onclick="delete_work(\'' . $wid . '\');"><i class="fa-regular fa-circle-xmark"></i></a></td></tr>';
        if ($type == 'new') {
            echo '<div class="itanoh-profile-table-wrap"><table class="table" id="worktable"><thead><tr><th>Company Name</th><th>Designation</th><th>Work From</th><th>Work To</th><th></th></tr></thead><tbody id="work-body">' . $row . '</tbody></table></div>';
        } else {
            echo $row;
        }
    }

    public function remove_hobby()
    {
        extract($_GET);
         $SignupModel = model(SignupModel::class);
        $user_id = $this->session->id;
        $db = db_connect();
        $detail = $SignupModel->where('user_id',$user_id)->first();
        $H = $detail['hobbies'];
        if($H!="")
        {
            $arr = explode(',',$H);
            $pos = array_search($hobby, $arr);
            if ($pos !== false) {
                unset($arr[$pos]);
            }
            $ho = implode(',',$arr);
            $sqlupdate = "UPDATE users SET hobbies='".$ho."' WHERE user_id='".$user_id."'";
            $query = $db->query($sqlupdate);
            return true;
        }
        else
        {
            return false;
        }
    }

    public function profileupdate()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->route('login');
        }

        $user_id = (int) $this->session->id;
        $db = db_connect();
        $row = $db->query('SELECT * FROM users WHERE user_id=' . $user_id)->getRow();
        if (empty($row)) {
            return $this->response->setStatusCode(404)->setBody('0');
        }

        $bioPost = $this->request->getPost('bio');
        $hobbyPost = $this->request->getPost('hobbies');
        $namePost = $this->request->getPost('name');

        if ($bioPost !== null && ($namePost === null || $namePost === '')) {
            $bio = trim((string) $bioPost);
            $db->query('UPDATE users SET bio=' . $db->escape($bio) . ' WHERE user_id=' . $user_id);
            return $this->response->setBody($bio);
        }

        if ($hobbyPost !== null && trim((string) $hobbyPost) !== '' && ($namePost === null || $namePost === '')) {
            $hobby = trim((string) $hobbyPost);
            $existing = trim((string) ($row->hobbies ?? ''));
            $hobbies = $existing !== '' ? $existing . ',' . $hobby : $hobby;
            $db->query('UPDATE users SET hobbies=' . $db->escape($hobbies) . ' WHERE user_id=' . $user_id);
            return $this->response->setBody($hobby);
        }

        $name = trim((string) $namePost);
        if ($name === '') {
            return $this->response->setStatusCode(422)->setBody('0');
        }

        $phone = trim((string) ($this->request->getPost('phone_number') ?? $row->phone));
        $code = trim((string) ($this->request->getPost('phone_code') ?? $row->code));
        $email = trim((string) ($this->request->getPost('email') ?? $row->email));
        $gender = trim((string) ($this->request->getPost('gender') ?? $row->gender));
        $country = trim((string) ($this->request->getPost('country') ?? $row->country));
        $state = trim((string) ($this->request->getPost('state') ?? $row->state));
        $city = trim((string) ($this->request->getPost('city') ?? $row->city));
        $address = trim((string) ($this->request->getPost('address') ?? $row->address));
        $status = trim((string) ($this->request->getPost('m_status') ?? $row->m_status));

        $db->query(
            'UPDATE users SET name=' . $db->escape($name)
            . ', email=' . $db->escape($email)
            . ', phone=' . $db->escape($phone)
            . ', gender=' . $db->escape($gender)
            . ', code=' . $db->escape($code)
            . ', country=' . $db->escape($country)
            . ', state=' . $db->escape($state)
            . ', city=' . $db->escape($city)
            . ', address=' . $db->escape($address)
            . ', m_status=' . $db->escape($status)
            . ' WHERE user_id=' . $user_id
        );

        $updated = $db->query('SELECT * FROM users WHERE user_id=' . $user_id)->getRow();
        return $this->response->setJSON([
            'name' => $updated->name,
            'gender' => $updated->gender,
            'phone' => $updated->phone,
            'code' => $updated->code,
            'country' => $updated->country,
            'state' => $updated->state,
            'city' => $updated->city,
            'address' => $updated->address,
            'status' => $updated->m_status,
        ]);
    }

    public function remove_education()
    {
        $db = db_connect();
        extract($_GET);
        $sql1 = "DELETE FROM user_education Where edu_id='".$id."'";
        $query1 = $db->query($sql1);
    }

    public function remove_work()
    {
        $db = db_connect();
        extract($_GET);
        $sql1 = "DELETE FROM user_work Where wid='".$id."'";
        $query1 = $db->query($sql1);
    }




    public function profile_pic() //profile_pic()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return $this->response->setStatusCode(401)->setBody('0');
        }
        $user_id = (int) $session->get('id');
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        $db = db_connect();
        $sqluser = "SELECT * FROM users Where user_id='".$user_id."'";
        $queryuser = $db->query($sqluser);
        $result = $queryuser->getRow();
        if (empty($result)) {
            return $this->response->setBody('0');
        }
        $username = $result->username;
        $folder_name1 = str_replace('.','_',(string) $username);
        $folder_name = 'imgs/'.$folder_name1;
        if (!is_dir(FCPATH . $folder_name) && !is_dir($folder_name)) {
            @mkdir($folder_name, 0777, true);
        }
        $file = $this->request->getFile('file');
        if ($file && $file->isValid() && ! $file->hasMoved())
        {
            $imageName = $file->getRandomName();
            $file->move($folder_name, $imageName);
            $filePath = $folder_name . '/' . $imageName;
            $db->query("UPDATE users SET profile_pic=".$db->escape($filePath)." WHERE user_id=".$user_id);
            return $this->response->setBody(rtrim(base_url(), '/') . '/' . $filePath);
        }
        return $this->response->setBody('0');
    }

    public function cover_pic() //profile_pic()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return $this->response->setStatusCode(401)->setBody('0');
        }
        $user_id = (int) $session->get('id');
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        $db = db_connect();
        $sqluser = "SELECT * FROM users Where user_id='".$user_id."'";
        $queryuser = $db->query($sqluser);
        $result = $queryuser->getRow();
        if (empty($result)) {
            return $this->response->setBody('0');
        }
        $username = $result->username;
        $folder_name1 = str_replace('.','_',(string) $username);
        $folder_name = 'imgs/'.$folder_name1;
        if (!is_dir(FCPATH . $folder_name) && !is_dir($folder_name)) {
            @mkdir($folder_name, 0777, true);
        }
        $file = $this->request->getFile('file');
        if ($file && $file->isValid() && ! $file->hasMoved())
        {
            $imageName = $file->getRandomName();
            $file->move($folder_name, $imageName);
            $filePath = $folder_name . '/' . $imageName;
            $db->query("UPDATE users SET cover_pic=".$db->escape($filePath)." WHERE user_id=".$user_id);
            return $this->response->setBody(rtrim(base_url(), '/') . '/' . $filePath);
        }
        return $this->response->setBody('0');
    }

    public function setting()
    {
        $session = session();
        $SignupModel = model(SignupModel::class);
        if(!$session->get('isLoggedIn'))
        {
           return redirect()->route('login');
        }
        $db = db_connect();
        $user_id = $this->session->id;
        itanoh_ensure_account_privacy_column($db);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
        $data['account_privacy'] = itanoh_normalize_privacy($data['detail']['account_privacy'] ?? 'public');
        /*friend list*/
        $sql = "SELECT * FROM friend_request Where request_by='".$user_id."' OR request_to='".$user_id."'";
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
                    $data['friend_list'] = $resultfrnd;
                }
                foreach($resultfrnd as $val)
                {
                    $sql = "SELECT * FROM `chats` INNER JOIN messge ON chats.id=messge.chat_id INNER JOIN users ON chats.sender_id=users.user_id WHERE chats.sender_id='".$val->user_id."' GROUP BY messge.id ORDER BY messge.id DESC LIMIT 1";
                    $query = $db->query($sql);
                    if(!empty($query))
                    {
                        $result = $query->getResult();
                        $data['chat_data'] = $result;
                    }
                }
            }
        }
        /*friend list*/
        $sql = "SELECT * FROM live_stream WHERE live_status='live' AND live_status_button='1'";
        $query = $db->query($sql);
        $count = $query->getNumRows();
        if($count == 0)
        {}
        else
        {
            $live_status = 1;
            $data['live_status'] = 1;
        }
        return view('setting',$data);
    }



    public function updatesetting()
    {
        extract($_POST);
        $session = session();
        $SignupModel = model(SignupModel::class);
        if(!$session->get('isLoggedIn'))
        {
           return redirect()->route('login');
        }

        $db = db_connect();
        $sql = "SELECT * FROM users Where user_id ='".$user_id."'";
        $query = $db->query($sql);
        if(!empty($query))
        {
            $sqlupdate = "UPDATE users SET password='".md5($password_confirm)."' WHERE user_id='".$user_id."'";
            $query = $db->query($sqlupdate);
            if(!empty($query))
            {
                $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
                $data['detail1'] = "Password changed";
                // return view('setting', $data);
                $session->setFlashdata('success','Password successfully changed');
                return redirect('setting');
            }
        }
    }


    public function checkpassword()
    {
        extract($_POST);
        $session = session();
        $SignupModel = model(SignupModel::class);
        if(!$session->get('isLoggedIn'))
        {
           return redirect()->route('login');
        }
        $db = db_connect();
        //$data1 = $session->get($ses_data);
        $user_id = $this->session->id;
        $sqlupdate = "SELECT * FROM users Where user_id ='".$user_id."' AND password='".md5($old_pass)."'";
        $query = $db->query($sqlupdate);
        $count = $query->getNumRows();
        if($count == 1)
        {
            echo "1"; die;
        }
        else
        {
            echo "0"; die;
        }
    }

    public function global_search($keyword=null)
    {      
        if(isset($_GET['keyword']))
        {
           $keyword = $_GET['keyword'];  
        }
        else
        {
            $keyword = $keyword; 
        }

        $session = session();
        $SignupModel = model(SignupModel::class);
        if(!$session->get('isLoggedIn'))
        {
           return redirect()->route('login');
        }
        $user_id = (int) $this->session->id;
        $db = db_connect();
        itanoh_ensure_account_privacy_column($db);
        $data['keyword'] = $keyword;
        $visible = itanoh_visible_user_sql($user_id, 'users');
        $peoplesql = "SELECT * FROM users WHERE name LIKE '".$keyword."%' AND user_id!='".$user_id."' AND user_id!='28' AND account_status='1' AND ".$visible." ORDER BY logout_time<last_logi DESC LIMIT 3";
        $peoplequery = $db->query($peoplesql);
        if(!empty($peoplequery))
        {
            $peopleresult = $peoplequery->getResult();
            if(!empty($peopleresult))
            {
                $data['people'] = $peopleresult;
            }
        }
        $postsql="SELECT * FROM `posts` WHERE post_content LIKE '".$keyword."%' LIMIT 3";
        $postquery = $db->query($postsql);
        if(!empty($postquery))
        {
            $postresult = $postquery->getResult();
            if(!empty($postresult))
            {
                $data['post'] = $postresult;
            }
        }
        $productsql = "SELECT * FROM product WHERE title LIKE '".$keyword."%' LIMIT 3";
        $productquery = $db->query($productsql);
        if(!empty($productquery))
        {
            $productresult = $productquery->getResult();
            if(!empty($productresult))
            {
                $data['product'] = $productresult;
            }
        }

        $groupsql ="SELECT * FROM `groups` WHERE `group_name` LIKE '".$keyword."%'";
        $groupquery = $db->query($groupsql);
        if(!empty($groupquery))
        {
            $groupresult = $groupquery->getResult();
            if(!empty($groupresult))
            {
                $data['group'] = $groupresult;
            }
        }
        return view('search-result', $data);
    }

    public function search($type,$keyword)
    {
        $session = session();
        $SignupModel = model(SignupModel::class);
        if(!$session->get('isLoggedIn'))
        {
           return redirect()->route('login');
        }
        $user_id = (int) $this->session->id;
        $db = db_connect();
        itanoh_ensure_account_privacy_column($db);
        $visible = itanoh_visible_user_sql($user_id, 'users');
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
        $data['keyword'] = $keyword;
        $data['type'] = $type;
        if($type=='all')
        {
            $peoplesql = "SELECT * FROM users WHERE name LIKE '".$keyword."%' AND user_id!='".$user_id."' AND user_id!='28' AND account_status='1' AND ".$visible." ORDER BY logout_time<last_logi DESC";
            $peoplequery = $db->query($peoplesql);
            if(!empty($peoplequery))
            {
                $peopleresult = $peoplequery->getResult();
                if(!empty($peopleresult))
                {
                    $data['people'] = $peopleresult;
                }
            }
        }
        else
        {
            if($type=='people')
            {
                $peoplesql = "SELECT * FROM users WHERE name LIKE '".$keyword."%' AND user_id!='".$user_id."' AND user_id!='28' AND account_status='1' AND ".$visible." ORDER BY logout_time<last_logi DESC";
                $peoplequery = $db->query($peoplesql);
                if(!empty($peoplequery))
                {
                    $peopleresult = $peoplequery->getResult();
                    if(!empty($peopleresult))
                    {
                        $data['people'] = $peopleresult;
                    }
                }
            }
            if($type=='group')
            {
                $groupsql ="SELECT * FROM `groups` WHERE `group_name` LIKE '".$keyword."%'";
                $groupquery = $db->query($groupsql);
                if(!empty($groupquery))
                {
                    $groupresult = $groupquery->getResult();
                    if(!empty($groupresult))
                    {
                        $data['group'] = $groupresult;
                    }
                }
            }
            if($type=='marketplace')
            {
                $productsql = "SELECT * FROM product WHERE title LIKE '".$keyword."%'";
                $productquery = $db->query($productsql);
                if(!empty($productquery))
                {
                    $productresult = $productquery->getResult();
                    if(!empty($productresult))
                    {
                        $data['product'] = $productresult;
                    }
                }
            }
        }
        return view('result',$data);
    }

    public function search_friend($keyword=null)
    {   
        if(isset($_GET['keyword']))
        {
           $keyword = $_GET['keyword'];  
        }
        else
        {
            $keyword = $keyword; 
        }
        $session = session();
        $SignupModel = model(SignupModel::class);
        if(!$session->get('isLoggedIn'))
        {
           return redirect()->route('login');
        }
        $user_id = (int) $this->session->id;
        $db = db_connect();
        itanoh_ensure_account_privacy_column($db);
        $visible = itanoh_visible_user_sql($user_id, 'users');
        $sql = "SELECT * FROM users WHERE name LIKE '".$keyword."%' AND user_id!='".$user_id."' AND user_id!='28' AND account_status='1' AND ".$visible." ORDER BY logout_time<last_logi DESC";
        $query = $db->query($sql);
        if(!empty($query))
        {

            $result = $query->getResult();
            if(!empty($result))
            {
                $data['srch_data'] = $result;
                echo $result1 = json_encode($result);
            }
        }
        else
        {
            echo "0"; die;
        }
    }

    public function update_account_privacy()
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
        itanoh_ensure_account_privacy_column($db);
        $privacy = itanoh_normalize_privacy($this->request->getPost('privacy') ?? 'public');
        $ok = $db->query(
            "UPDATE users SET account_privacy=".$db->escape($privacy)." WHERE user_id=".$userId
        );
        return $this->response->setJSON([
            'ok' => $ok ? 1 : 0,
            'privacy' => $privacy,
        ]);
    }

    public function peope_may_know()
    {
        $session = session();
        $SignupModel = model(SignupModel::class);
        if(!$session->get('isLoggedIn'))
        {
           return redirect()->route('login');
        }
        $db = db_connect();
        $user_id = (int) $this->session->id;
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
        $post = "SELECT * FROM notification WHERE user_id='".$user_id."' AND read_msg=0";
        $querypost = $db->query($post);
        $data['read_msg'] = $querypost->getNumRows() >= 1 ? 1 : 0;

        $data['friend_list'] = $this->itanohFriendsQuery($user_id, 'list', 0, 10);
        $data['friend_re'] = $this->itanohFriendsQuery($user_id, 'request', 0, 10);
        $data['friend_by'] = $this->itanohFriendsQuery($user_id, 'sent', 0, 10);
        $data['peope_may_know'] = $this->itanohFriendsQuery($user_id, 'suggest', 0, 10);
        $data['friend_list_more'] = count($data['friend_list']) >= 10 ? 1 : 0;
        $data['friend_re_more'] = count($data['friend_re']) >= 10 ? 1 : 0;
        $data['friend_by_more'] = count($data['friend_by']) >= 10 ? 1 : 0;
        $data['suggest_more'] = count($data['peope_may_know']) >= 10 ? 1 : 0;
        $data['sidebar_friends_more'] = $data['friend_list_more'];
        $data['friend_re_count'] = $this->itanohFriendsCount($user_id, 'request');
        $data['page_url'] = 'friends';

        return view('friends', $data);
    }

    public function load_more_friends()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
            return $this->response->setStatusCode(401)->setBody('');
        }
        $user_id = (int) $this->session->id;
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        $type = $this->request->getGet('type') ?: 'list';
        if (!in_array($type, ['list', 'suggest', 'request', 'sent'], true)) {
            $type = 'list';
        }
        $page = max(0, (int) ($this->request->getGet('page') ?? 0));
        $limit = 10;
        $offset = $page * $limit;
        $rows = $this->itanohFriendsQuery($user_id, $type, $offset, $limit + 1);
        $more = count($rows) > $limit;
        if ($more) {
            array_pop($rows);
        }
        return view('friends_cards', [
            'rows' => $rows,
            'type' => $type,
            'more' => $more ? 1 : 0,
            'next' => $page + 1,
            'ajax' => 1,
        ]);
    }

    public function load_more_sidebar_friends()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return $this->response->setStatusCode(401)->setBody('');
        }
        $user_id = (int) $this->session->id;
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        $page = max(0, (int) ($this->request->getGet('page') ?? 0));
        $limit = 10;
        $offset = $page * $limit;
        $rows = $this->itanohFriendsQuery($user_id, 'list', $offset, $limit + 1);
        $more = count($rows) > $limit;
        if ($more) {
            array_pop($rows);
        }
        return view('friend_sidebar_rows', [
            'friend_list' => $rows,
            'more' => $more ? 1 : 0,
            'next' => $page + 1,
            'ajax' => 1,
        ]);
    }

    public function search_sidebar_friends()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return $this->response->setStatusCode(401)->setBody('');
        }
        $user_id = (int) $this->session->id;
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        $keyword = trim((string) ($this->request->getGet('keyword') ?? ''));
        if ($keyword === '') {
            return $this->response->setBody('');
        }
        $db = db_connect();
        $like = '%' . $db->escapeLikeString($keyword) . '%';
        $sql = "SELECT DISTINCT u.user_id, u.name, u.username, u.profile_pic, u.status, u.last_logi, u.logout_time
            FROM users u
            INNER JOIN friend_request fr ON (
                (fr.request_by = u.user_id AND fr.request_to = ?)
                OR (fr.request_to = u.user_id AND fr.request_by = ?)
            )
            WHERE fr.request_status = 1
            AND u.account_status = '1'
            AND u.user_id != ?
            AND u.name LIKE ? ESCAPE '!'
            ORDER BY u.name ASC
            LIMIT 50";
        $rows = $db->query($sql, [$user_id, $user_id, $user_id, $like])->getResult();
        return view('friend_sidebar_rows', [
            'friend_list' => $rows,
            'more' => 0,
            'next' => 0,
            'ajax' => 1,
        ]);
    }

    private function itanohFriendsCount(int $user_id, string $type): int
    {
        $db = db_connect();
        if ($type === 'request') {
            $sql = "SELECT COUNT(DISTINCT u.user_id) AS total
                FROM users u
                INNER JOIN friend_request fr ON fr.request_by = u.user_id
                WHERE fr.request_status = 0
                AND fr.request_to = ".$user_id."
                AND u.user_id != ".$user_id;
            $row = $db->query($sql)->getRow();
            return (int) ($row->total ?? 0);
        }
        return 0;
    }

    private function itanohFriendsQuery(int $user_id, string $type, int $offset, int $limit)
    {
        $db = db_connect();
        $limit = max(1, (int) $limit);
        $offset = max(0, (int) $offset);

        if ($type === 'list') {
            $sql = "SELECT DISTINCT u.user_id, u.name, u.username, u.profile_pic, u.status, u.last_logi, u.logout_time
                FROM users u
                INNER JOIN friend_request fr ON (
                    (fr.request_by = u.user_id AND fr.request_to = ".$user_id.")
                    OR (fr.request_to = u.user_id AND fr.request_by = ".$user_id.")
                )
                WHERE fr.request_status = 1
                AND u.account_status = '1'
                AND u.user_id != ".$user_id."
                ORDER BY u.name ASC
                LIMIT ".$limit." OFFSET ".$offset;
            return $db->query($sql)->getResult();
        }

        if ($type === 'request') {
            $sql = "SELECT DISTINCT u.user_id, u.name, u.username, u.profile_pic, u.status, u.last_logi, u.logout_time
                FROM users u
                INNER JOIN friend_request fr ON fr.request_by = u.user_id
                WHERE fr.request_status = 0
                AND fr.request_to = ".$user_id."
                AND u.user_id != ".$user_id."
                ORDER BY fr.id DESC
                LIMIT ".$limit." OFFSET ".$offset;
            return $db->query($sql)->getResult();
        }

        if ($type === 'sent') {
            $sql = "SELECT DISTINCT u.user_id, u.name, u.username, u.profile_pic, u.status, u.last_logi, u.logout_time
                FROM users u
                INNER JOIN friend_request fr ON fr.request_to = u.user_id
                WHERE fr.request_status = 0
                AND fr.request_by = ".$user_id."
                ORDER BY fr.id DESC
                LIMIT ".$limit." OFFSET ".$offset;
            return $db->query($sql)->getResult();
        }

        $sql = "SELECT u.user_id, u.name, u.username, u.profile_pic, u.status, u.last_logi, u.logout_time
            FROM users u
            WHERE u.user_id != ".$user_id."
            AND u.user_id != 28
            AND u.account_status = '1'
            AND u.user_id NOT IN (
                SELECT IF(fr.request_by = ".$user_id.", fr.request_to, fr.request_by)
                FROM friend_request fr
                WHERE fr.request_by = ".$user_id." OR fr.request_to = ".$user_id."
            )
            AND u.user_id NOT IN (
                SELECT rf.remove_to FROM remove_frnd rf
                WHERE rf.remove_by = ".$user_id." AND rf.remove_status = '1'
            )
            ORDER BY u.user_id DESC
            LIMIT ".$limit." OFFSET ".$offset;
        return $db->query($sql)->getResult();
    }



    



    public function friend_list()



    {



        $session = session();



        $SignupModel = model(SignupModel::class);



        if(!$session->get('isLoggedIn'))



        {



           return redirect()->route('login');



        }



        $db = db_connect();

        $user_id = $this->session->id;







        $sql = "SELECT * FROM friend_request Where request_by='".$user_id."' OR request_to='".$user_id."'";



        $query = $db->query($sql);



        $result = $query->getResult();







        /*friend list*/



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



                    $data['friend_list'] = $resultfrnd;



                }







                foreach($resultfrnd as $val)



                {



                    $sql = "SELECT * FROM `chats` INNER JOIN messge ON chats.id=messge.chat_id INNER JOIN users ON chats.sender_id=users.user_id WHERE chats.sender_id='".$val->user_id."' GROUP BY messge.id";



                    $query = $db->query($sql);







                    if(!empty($query))



                    {



                        $result = $query->getResult();



                        $data['chat_data'] = $result;



                    }



                }



                



            }



            elseif($request_status == 0)



            {



                $reqquery = "SELECT * FROM users INNER JOIN friend_request ON users.user_id=friend_request.request_by Where request_status='".$request_status."' AND users.user_id!='".$user_id."' AND friend_request.request_to='".$user_id."'";







                $dataquery = $db->query($reqquery);



                $resultquy = $dataquery->getResult();



                if(!empty($resultquy))



                {



                    $data['friend_re'] = $resultquy;



                }



            }



        }



        /*friend list*/



        return view('friend-list', $data);



    }

    public function friends_list()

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



    public function add_friend()
    {
        extract($_GET);
        $session = session();
        $SignupModel = model(SignupModel::class);
        if(!$session->get('isLoggedIn'))
        {
           return redirect()->route('login');
        }
        $db = db_connect();
        //$data1 = $session->get($ses_data);
        $user_id = $this->session->id;
        $sqlupdate = "SELECT * FROM users Where user_id ='".$user_id."'";
        $query = $db->query($sqlupdate);
        if(!empty($query))
        {
            $friend_id = (int) ($friend_id ?? 0);
            if ($friend_id < 1) {
                echo '0';
                return;
            }
            $sel = "SELECT * FROM friend_request Where request_by='".$user_id."' AND request_to='".$friend_id."'";
            $query = $db->query($sel);
            $count = $query->getNumRows();
            if($count >= 1)
            {
                echo '1';
                return;
            }
            $sqlupdate = "INSERT INTO friend_request(request_by,request_to) VALUES('".$user_id."','".$friend_id."')";
            $query = $db->query($sqlupdate);
            if(!empty($query))
            {
                $sql = "INSERT INTO `notification`(`sender_id`,`user_id`,`type_of_notification`) VALUES ('".$user_id."','".$friend_id."','Friend requests')";
                $db->query($sql);
                echo '1';
                return;
            }
            echo '0';
        }
    }



    public function request_confirm()



    {



        $session = session();



        $SignupModel = model(SignupModel::class);



        if(!$session->get('isLoggedIn'))



        {



           return redirect()->route('login');



        }



        $db = db_connect();







        //$data1 = $session->get($ses_data);



        $user_id = $this->session->id;







        extract($_GET);







        $sql = "UPDATE friend_request SET request_status='1' WHERE request_by='".$confirm_id."' AND request_to='".$user_id."'";



        $query = $db->query($sql);



        if(!empty($query))



        {

            

            

            

                $sql2 = "INSERT INTO `notification`(`sender_id`,`user_id`,`type_of_notification`) VALUES ('".$user_id."','".$confirm_id."','Friend requests accept')";



                $queryPost2 = $db->query($sql2);

/*

            $sqlchat = "INSERT INTO `chats`(`sender_id`, `receiver_id`) VALUES ('".$confirm_id."','".$user_id."')";

            $query = $db->query($sqlchat);



            $last_chat_id = $db->insertID();

            $sqlmessage= "INSERT INTO `messge`(`chat_id`, `sender_id`, `msg`) VALUES ('".$last_chat_id."','".$confirm_id."',base64_decode('hi'))";



            $query = $db->query($sqlmessage);*/



            echo "1"; die;



        }



        else



        {



            echo "0"; die;



        }



    }



   public function friends_profile($username)
    {
        $session = session();
        $SignupModel = model(SignupModel::class);
        if(!$session->get('isLoggedIn'))
        {
           return redirect()->route('login');
        }
        $user_id = $this->session->id;
        $db = db_connect();
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
        $sql = "SELECT * FROM users INNER JOIN friend_request ON users.user_id=friend_request.request_by OR users.user_id=friend_request.request_to Where users.username='".$username."' AND users.account_status='1' AND (friend_request.request_by='".$user_id."' OR friend_request.request_to='".$user_id."') GROUP BY users.user_id";
        $query = $db->query($sql);
        $count = $query->getNumRows();
        if($count > 0)
        {
            $result = $query->getResult();
            // $result = $query->getRow();
            foreach ($result as $res) {
                $uid = $res->user_id;
                $res->code = md5($uid);
            }
            $data['profile_data'] = $result;
        }
        elseif($count == 0)
        {
            $sql = "SELECT * FROM users Where username='".$username."' GROUP BY user_id";
            $query = $db->query($sql);
            $result = $query->getResult();
            foreach ($result as $res) {
                $uid = $res->user_id;
                $res->code = base64_encode($uid);
            }
            $data['profile_data'] = $result;
        }
        // echo "<pre>";
        if(empty($data['profile_data'][0]) || $data['profile_data'][0]->account_status!=1)
        {
            return redirect('deleted-profile');
        }

        itanoh_ensure_account_privacy_column($db);
        $profileUserId = (int) $data['profile_data'][0]->user_id;
        $viewerId = (int) $user_id;
        $isSelf = ($profileUserId === $viewerId);
        $isFriend = false;
        $isPublic = itanoh_is_account_public($data['profile_data'][0]->account_privacy ?? 'public');
        $frRow = $db->query(
            "SELECT request_status FROM friend_request
             WHERE request_status=1
               AND ((request_by=".$viewerId." AND request_to=".$profileUserId.")
                 OR (request_to=".$viewerId." AND request_by=".$profileUserId."))
             LIMIT 1"
        )->getRow();
        if (!empty($frRow)) {
            $isFriend = true;
        }
        // Story on profile: self, friend, or public account (not in home tray for non-friends)
        $canViewStory = $isSelf || $isFriend || $isPublic;
        $hasActiveStory = false;
        if ($canViewStory) {
            $now = date('Y-m-d H:i:s');
            $storyRow = $db->query(
                "SELECT id FROM stories WHERE user_id=".$profileUserId." AND expires_at>".$db->escape($now)." LIMIT 1"
            )->getRow();
            $hasActiveStory = !empty($storyRow);
        }
        $data['profile_can_view_story'] = $canViewStory ? 1 : 0;
        $data['profile_has_story'] = $hasActiveStory ? 1 : 0;
        $data['profile_story_user_id'] = $profileUserId;
       
        $sql = "SELECT * FROM friend_request Where request_by='".$user_id."' OR request_to='".$user_id."'";
        $query = $db->query($sql);
        $result = $query->getResult();
        /*friend list*/
        foreach($result as $val)
        {
            $request_status = $val->request_status;
            if($request_status == 1)
            {
                $frndlist = "SELECT * FROM users INNER JOIN friend_request ON users.user_id=friend_request.request_by OR users.user_id=friend_request.request_to Where friend_request.request_status='".$request_status."' AND users.account_status='1' AND users.user_id!='".$user_id."' AND (friend_request.request_to='".$user_id."' OR friend_request.request_by='".$user_id."') ORDER BY logout_time<last_logi DESC";
                $frndquery = $db->query($frndlist);
                $resultfrnd = $frndquery->getResult();
                if(!empty($resultfrnd))
                {
                    $data['friend_list'] = $resultfrnd;
                }
            }
            elseif($request_status == 0)
            {
                $reqquery = "SELECT * FROM users INNER JOIN friend_request ON users.user_id=friend_request.request_by Where request_status='".$request_status."' AND users.account_status='1' AND users.user_id!='".$user_id."' AND friend_request.request_to='".$user_id."'";
                $dataquery = $db->query($reqquery);
                $resultquy = $dataquery->getResult();
                if(!empty($resultquy))
                {
                    $data['friend_re'] = $resultquy;
                }
            }
        }
       
        return view('friends-profile',$data);
    }



    



    public function remove_friend()



    {



        $session = session();



        $SignupModel = model(SignupModel::class);



        if(!$session->get('isLoggedIn'))



        {



           return redirect()->route('login');



        }



        $db = db_connect();







        //$data1 = $session->get($ses_data);



        $user_id = $this->session->id;







        extract($_GET);







        $sql = "SELECT * FROM users Where user_id='".$remove_friend."'";



        $query = $db->query($sql);



        if(!empty($query))



        {



            $sql1 = "INSERT INTO `remove_frnd`(`remove_by`, `remove_to`, `remove_status`) VALUES ('".$user_id."','".$remove_friend."','1')";



            $query1 = $db->query($sql1);



            if(!empty($query1))



            {



                echo "1"; die;



            }



            else



            {



                echo "0"; die;



            }



        }



        else



        {



            echo "0";



        }



    }



    public function delete_request()

    {

        $session = session();

        $SignupModel = model(SignupModel::class);

        if(!$session->get('isLoggedIn'))

        {

           return redirect()->route('login');

        }

        $db = db_connect();

        $user_id = $this->session->id;

        extract($_GET);

        $sql = "SELECT * FROM users Where user_id='".$delete_req."'";

        $query = $db->query($sql);

        if(!empty($query))

        {

            $sql1 = "DELETE FROM friend_request Where request_by='".$user_id."' AND request_to='".$delete_req."' AND request_status = '0'";

            $query1 = $db->query($sql1);

            if(!empty($query1))

            {

                echo "1";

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



    public function remove_request()



    {



        $session = session();



        $SignupModel = model(SignupModel::class);



        if(!$session->get('isLoggedIn'))



        {



           return redirect()->route('login');



        }



        $db = db_connect();







        //$data1 = $session->get($ses_data);



        $user_id = $this->session->id;







        extract($_GET);







        $sql = "SELECT * FROM users Where user_id='".$delete_req."'";



        $query = $db->query($sql);



        if(!empty($query))



        {



            $sql1 = "DELETE FROM friend_request Where request_by='".$user_id."' AND request_to='".$delete_req."' AND request_status = '0'";



            $query1 = $db->query($sql1);



            if(!empty($query1))



            {



                echo "1";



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



    public function forget_password()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
            return view('forget-password');
        }
        else
        {
            return redirect()->route('home');
        }
    }



    public function phpinfo()

    {

        $to = 'primo.aishwaryabairagi@gmail.com';

        $subject = 'Test message';

        $message = 'Hello test';

        $headers = 'From: info.oceandegrace@gmail.com' . "\r\n" .

        'Reply-To: info.oceandegrace@gmail.com' . "\r\n" .

        'X-Mailer: PHP/' . phpversion();

        if(mail($to, $subject, $message, $headers))

        {

            echo "send";

        }

        else{

            echo "not";

        }

        phpinfo();

    }

    function createRandomPassword() { 

        $chars = "abcdefghijkmnopqrstuvwxyz023456789"; 

        srand((double)microtime()*1000000); 

        $i = 0; 

        $pass = '' ; 

        while ($i <= 5) { 

            $num = rand() % 33; 

            $tmp = substr($chars, $num, 1); 

            $pass = $pass . $tmp; 

            $i++; 

        } 

        return strtoupper($pass);
    }


    public function send_link()

    {

        extract($_POST);

        $db = db_connect();

        $sql = "SELECT * FROM users Where email='".$email."'";

        $query = $db->query($sql);

        if ($query->getNumRows() > 0) 
        {

            $pass1 = $this->createRandomPassword();
            

            $sql="UPDATE users set pwd_code='".$pass1."' Where email='".$email."'";

            $query = $db->query($sql);

            $subject = "Le lien pour modifier votre mot de passe se trouve ci-dessous.";

            $mail = new PHPMailer(true);  

            try {

                $url = base_url().'/reset-code';

                $content = '
                    <!DOCTYPE html>
                    <html>
                    <head>
                    <meta charset="UTF-8">
                    </head>
                    
                    <body style="font-family: Arial, sans-serif; background-color:#f4f6f8; padding:20px;">
                    
                    <div style="max-width:600px; margin:auto; background:#ffffff; border-radius:8px; overflow:hidden;">
                    
                        <!-- Header with Logo -->
                        <div style="background-color:#eeeeee; padding:15px;">
                            <img src="'.base_url().'/assets/images/logo.png" style="height:50px;">
                        </div>
                    
                        <!-- Body Content -->
                        <div style="padding:20px; color:#333; line-height:1.6;">
                            
                            <h2 style="color:#2c3e50;">Demande de réinitialisation du mot de passe</h2>
                            
                            <p>Cher utilisateur,</p>
                            
                            <p>Nous avons reçu une demande de réinitialisation de votre mot de passe. Vous pouvez le réinitialiser en cliquant sur le bouton ci-dessous :</p>
                            
                            <p style="text-align:center; margin:25px 0;">
                                <a href="'.$url.'" 
                                   style="background-color:#3498db; color:#ffffff; padding:12px 20px; text-decoration:none; border-radius:5px; display:inline-block;">
                                   Réinitialiser le mot de passe
                                </a>
                            </p>
                            
                            <p>Ou utilisez le code de vérification suivant :</p>
                            
                            <h3 style="text-align:center; letter-spacing:2px; color:#e74c3c;">
                                '.strtoupper($pass1).'
                            </h3>
                            
                            <p>Ce code est valable pour une durée limitée uniquement.</p>
                            
                            <p>Si vous n\'avez pas demandé cette action, veuillez ignorer cet e-mail ou contacter notre support.</p>
                            
                            <br>
                            
                            <p>Cordialement,<br>
                            <strong>Équipe ITANOH</strong></p>
                    
                            <hr>
                    
                            <p style="font-size:12px; color:#777;">
                                Direction: +1 438-995-4109 (Canada)<br>
                                Assistance: +33 620-232 408 (France)
                            </p>
                    
                        </div>
                    
                        <!-- Footer -->
                        <div style="background-color:#eeeeee; padding:10px; font-size:12px; text-align:center; color:#666;">
                            Recevez des prières audio via WhatsApp au +1 438-995-4109
                        </div>
                    
                    </div>
                    
                    </body>
                    </html>
                    ';
                $message = $content;

                $this->configureSmtpMailer($mail, $email, $subject, $message);

                if(!$mail->send()) {

                   $error = $mail->printDebugger();

                   session()->setFlashdata('error',$error);

                   return redirect()->route('forget-password');

                }

                else {

                    

                    session()->setFlashdata('success','Veuillez consulter votre boîte de réception !');

                    return redirect()->route('forget-password');

                }

                

            } catch (phpmailerException $e) {

               //Pretty error messages from PHPMailer

              session()->setFlashdata('error',$e->errorMessage());

              return redirect()->route('forget-password');

            } catch (Exception $e) {

                session()->setFlashdata('error',$e->getMessage());

            }

            return redirect()->route('forget-password');

        }
        else
        {
            session()->setFlashdata('error','Adresse électronique non enregistrée ou incorrecte');

            return redirect()->route('forget-password');
        }
    }



    public function reset_code()
    {
        return view('reset-code');
    }



    public function reset_password()
    {
        $session = session();
        extract($_POST);
        $db = db_connect();
        $sql = "SELECT * FROM users Where pwd_code='".$check_code."'";
        $query = $db->query($sql);
        $count = $query->getNumRows();
        if($count == 1)
        {
            $_SESSION['check_code'] = $check_code;
            return redirect()->route('reset-password');
        }
        else
        {
            session()->setFlashdata('error','Incorrect code or code was expired.');
            return redirect()->route('reset-code');
        }
    }



    public function change_password()



    {



        return view('reset-password');



    }



    public function set_password()
    {



        $session = session();



        extract($_POST);



        $db = db_connect();



        $pwd_code = $_SESSION['check_code'];



       // print_r($code_session);

        $pass1 = $this->createRandomPassword();
        $sql = "SELECT * FROM users Where pwd_code='".$pwd_code."'";
        $queryPost = $db->query($sql);
        $count = $queryPost->getNumRows();
        if($count == 1)
        {
            $result = $queryPost->getRow();
            $uid = $result->user_id;
            $sql = "UPDATE users SET password='".md5($password)."', pwd_code='".$pass1."' Where user_id='".$uid."'";
            $query = $db->query($sql);
            if(!empty($query))
            {
                session()->setFlashdata('success','Password successfully set.');
                return redirect()->route('login');
            }
            else
            {
                echo "0"; die;
            }
        }
        else
        {
            session()->setFlashdata('error','Link was expired please try again.');
            return redirect()->route('login');
        }
    }



    public function unfriend_request()



    {



        $session = session();



        $SignupModel = model(SignupModel::class);



        if(!$session->get('isLoggedIn'))



        {



           return redirect()->route('login');



        }



        $db = db_connect();
        $user_id = $this->session->id;
        extract($_POST);
        $sql = "SELECT * FROM users Where user_id='".$unfriend_req."'";
        $query = $db->query($sql);
        if(!empty($query))
        {
            $sql = "DELETE FROM friend_request WHERE request_by='".$user_id."' AND request_to='".$unfriend_req."' OR request_by='".$unfriend_req."' AND request_to='".$user_id."' AND request_status='1'";
            $query = $db->query($sql);
            if($query == 1)
            {
                echo "1";
            }
            else
            {
                echo "2";
            }
        }
        else
        {
            echo "0";
        }
    }
    
    public function get_verify_status()
    {
        $session = session();
        $SignupModel = model(SignupModel::class);
        if(!$session->get('isLoggedIn'))
        {
           return redirect()->route('login');
        }
        $db = db_connect();
        $user_id = $this->session->id;
        $detail = $SignupModel->where('user_id',$user_id)->first();
        if(!empty($detail))
        {
            $verify_status = $detail['verify_status'];
            if($verify_status==0)
            {
                echo "show";
            }
            else
            {
                echo "hide";
            }
        }
        else
        {
            echo "show";
        }
    }
    
    function get_verify_mail()
    {
        $session = session();
        $SignupModel = model(SignupModel::class);
        if(!$session->get('isLoggedIn'))
        {
           return redirect()->route('login');
        }
        $user_id = (int) $session->get('id');
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
        $db = db_connect();
        $detail = $SignupModel->where('user_id',$user_id)->first();
        if(!empty($detail))
        {
            $verify_status = $detail['verify_status'];
            if($verify_status==0)
            {
                $email = $detail['email'];
                $user_id = $detail['user_id'];
                $chars = "abcdefghijklmnopqrstuvwxyz0123456789"; 
                $i = 0; 
                $pass = '' ; 
                while ($i <= 5) { 
                    $num = rand() % 33; 
                    $tmp = substr($chars, $num, 1); 
                    $pass = $pass . $tmp; 
                    $i++; 
                } 
                $pass1 = strtoupper($pass);
                
                $sql="UPDATE users set verification_code='".$pass1."' Where user_id='".$user_id."'";
                $query = $db->query($sql);
               
                $mail = new PHPMailer(true);

                try {
                    $code = base64_encode($pass1);
                    $url = base_url().'/activate-account/'.$code;
                    
                   $message = '
                        <!DOCTYPE html>
                        <html>
                        <head>
                        <meta charset="UTF-8">
                        </head>
                        
                        <body style="font-family: Arial, sans-serif; background-color:#f4f6f8; padding:20px;">
                        
                        <div style="max-width:600px; margin:auto; background:#ffffff; border-radius:8px; overflow:hidden;">
                        
                            <!-- Header -->
                            <div style="background-color:#eeeeee; padding:15px;">
                                <img src="'.base_url().'/assets/images/logo.png" style="height:50px;">
                            </div>
                        
                            <!-- Content -->
                            <div style="padding:25px; color:#333; line-height:1.6;">
                                
                                <h2 style="color:#2c3e50; text-align:center;">Bienvenue sur Itanoh </h2>
                                
                                <p>Cher utilisateur,</p>
                                
                                <p>Merci de vous être inscrit sur <strong>Itanoh</strong>. Pour finaliser votre inscription et activer votre compte, veuillez cliquer sur le bouton ci-dessous :</p>
                                
                                <p style="text-align:center; margin:30px 0;">
                                    <a href="'.$url.'" 
                                       style="background-color:#28a745; color:#ffffff; padding:12px 25px; text-decoration:none; border-radius:5px; font-size:16px;">
                                       Activer votre compte
                                    </a>
                                </p>
                                
                                <p>Si le bouton ci-dessus ne fonctionne pas, vous pouvez copier et coller le lien suivant dans votre navigateur :</p>
                                
                                <p style="word-break:break-all; color:#3498db;">
                                    '.$url.'
                                </p>
                                
                                <p><strong>Remarque :</strong> Ce lien est valable pour une durée limitée. Si vous n\'êtes pas à l\'origine de cette inscription, veuillez ignorer cet e-mail.</p>
                                
                                <br>
                                
                                <p>Cordialement,<br>
                                <strong>Équipe ITANOH</strong></p>
                        
                                <hr>
                        
                                <p style="font-size:12px; color:#777;">
                                    Direction: +1 438-995-4109 (Canada)<br>
                                    Assistance: +33 620-232 408 (France)
                                </p>
                        
                            </div>
                        
                            <!-- Footer -->
                            <div style="background-color:#eeeeee; padding:10px; font-size:12px; text-align:center; color:#666;">
                                Recevez des prières audio via WhatsApp au +1 438-995-4109
                            </div>
                        
                        </div>
                        
                        </body>
                        </html>
                        ';
                
                    $this->configureSmtpMailer(
                        $mail,
                        $email,
                        "Lien d'activation de votre compte",
                        $message,
                        'Veuillez activer votre compte ici : '.$url
                    );
                
                    if (!$mail->send()) {
                        session()->setFlashdata('error', $mail->ErrorInfo);
                        echo $mail->ErrorInfo;
                    } else {
                        echo 'sent';
                    }
                
                } catch (Exception $e) {
                    echo $e->getMessage();
                }

                // echo $msg;
            }
            else
            {
                echo "verified";
            }
        }
    }
    
    function activate_account($code=null)
    {
        if($code!="")
        {
            $db = db_connect();
            $code = base64_decode($code);
            $SignupModel = model(SignupModel::class);
            $detail = $SignupModel->where('verification_code',$code)->first();
            if(!empty($detail))
            {
                $verify_status = $detail['verify_status'];
                $user_id = $detail['user_id'];
                $sql="UPDATE users set verify_status='1' Where user_id='".$user_id."'";
                $query = $db->query($sql);
                return redirect()->route('home');
            }
            else
            {
                return redirect()->route('home');
            }
        }
        else
        {
            return redirect()->route('home');
        }
    }
    
    function deleted_profile()
    {
        return view('deleted-profile');
    }

    /**
     * Configure PHPMailer from .env email.* settings.
     */
    private function configureSmtpMailer(PHPMailer $mail, string $toEmail, string $subject, string $htmlBody, string $altBody = ''): void
    {
        $host = (string) (env('email.SMTPHost') ?: 'smtp.gmail.com');
        $user = (string) (env('email.SMTPUser') ?: '');
        $pass = (string) (env('email.SMTPPass') ?: '');
        $port = (int) (env('email.SMTPPort') ?: 587);
        $crypto = (string) (env('email.SMTPCrypto') ?: 'tls');
        $fromEmail = (string) (env('email.fromEmail') ?: $user);
        $fromName = (string) (env('email.fromName') ?: 'ITANOH');
        $timeout = (int) (env('email.SMTPTimeout') ?: 30);

        $mail->isSMTP();
        $mail->SMTPDebug = 0;
        $mail->Host = $host;
        $mail->SMTPAuth = true;
        $mail->AuthType = 'LOGIN';
        $mail->Username = $user;
        $mail->Password = $pass;
        $mail->SMTPSecure = $crypto;
        $mail->Port = $port;
        $mail->Timeout = $timeout;
        $mail->CharSet = 'UTF-8';
        $mail->setFrom($fromEmail, $fromName);
        $mail->clearAddresses();
        $mail->addAddress($toEmail);
        $mail->Subject = $subject;
        $mail->Body = $htmlBody;
        if ($altBody !== '') {
            $mail->AltBody = $altBody;
        }
        $mail->isHTML(true);
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ],
        ];
    }

}
?>