<?php

// namespace App\Http\Controllers;
namespace App\Controllers;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Mail;
use App\Controllers\BaseController;
use Stripe;
// use Mail;
// use Illuminate\Support\Facades\Mail;

class StripeController extends BaseController
{
    /**
     * Get All Data from this method.
     *
     * @return Response
     */
    protected $db;
    public function __construct()
    {
        helper(["url"]);
        $this->session = \Config\Services::session();
        $session = $this->session->start();
        $db = db_connect();
    }

    /**
     * Get All Data from this method.
     *
     * @return Response
     */
    public function stripe()
    {
        return view("stripe");
    }

    /**
     * Get All Data from this method.
     *
     * @return Response
     */
    public function senddata()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return view('login');
        }
        $SignupModel = model(SignupModel::class);

        $db = db_connect();
        //$user_session = $session->get($ses_data);
        //$user_session = $this->session->ses_data;
        $user_id = $this->session->id;


        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        require_once('vendor/stripe/init.php');



        extract($_REQUEST);

        $stripe_key = env('STRIPE_KEY');
        $stripe_secret = env('STRIPE_SECRET');

        // Check keys
        if (empty($stripe_key) || empty($stripe_secret)) {
            die('Stripe keys not configured');
        }

        Stripe\Stripe::setApiKey($stripe_secret);
        $total_amount1 = $total_amount.'00';
        $total_amount1 = (float)$total_amount1;
        
        $stripe = Stripe\Charge::create ([
                "amount" => $total_amount1,
                "currency" => "usd",
                "source" => $_REQUEST["stripeToken"],
        ]);

        if($stripe->outcome->seller_message == 'Payment complete.')
        {
            $status = 1;
            $sql = "UPDATE customer_order SET status='".$status."', transaction_id='".$stripeToken."' WHERE id='".$id."' AND customer_id='".$user_id."' AND total_amount='".$total_amount."'";

            $query = $db->query($sql);

            $data['order_detail'] = $id;
            

            $session = session();
            $user_id = $this->session->id;

            if(!$session->get('isLoggedIn'))
            {
               return view('login');
            }
            $db = db_connect();

            $SignupModel = model(SignupModel::class);
            $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
            session()->setFlashdata("message", "Payment done successfully");

            $sql = "SELECT title,pro_img,product.id as p_id,customer_order_item.price as o_price,customer_order_item.quantity as qty,customer_order.status as p_status FROM product INNER JOIN customer_order_item ON product.id=customer_order_item.product_id  INNER JOIN customer_order ON customer_order_item.order_id=customer_order.id WHERE customer_order.transaction_id!=''";
            $query = $db->query($sql);
            if(!empty($query))
            {
                $result = $query->getResult();
                foreach($result as $val)
                {
                    $sql1 = "UPDATE cart SET status=1 WHERE user_id='".$user_id."' AND product_id='".$val->p_id."'";
                    $query1 = $db->query($sql1);
                }
               /* echo "<pre>";
                print_r($data['detail']);
                die();*/
                if(!empty($data['detail']))
                {
                    $email = $data['detail']['email'];
                    $details = ['email'=>$email];
                
                    /*Mail::send('emails.orderdone', $details, function($message) use ($details){
                            $message->to($details['email']);
                            $message->subject('Paiement effectué pour votre commande sur odg.tv');
                        });*/
                }
                
                
                $data['order_detail'] = $result;
                return view('payment-success',$data);
            }
        }
        else
        {
            $status = 0;
            $sql = "UPDATE customer_order SET status='".$status."', transaction_id='".$stripeToken."' WHERE id='".$id."' AND customer_id='".$user_id."' AND total_amount='".$total_amount."'";
            $query = $db->query($sql);
            $data['order_detail'] = $id;

            $session = session();
            $user_id = $this->session->id;

            if(!$session->get('isLoggedIn'))
            {
               return view('login');
            }
            $db = db_connect();

            $SignupModel = model(SignupModel::class);
            $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
            session()->setFlashdata("message", "Payment done successfully");

            $sql = "SELECT title,pro_img,product.id as p_id,customer_order_item.price as o_price,customer_order_item.quantity as qty  FROM product INNER JOIN customer_order_item ON product.id=customer_order_item.product_id WHERE customer_order_item.order_id='".$id."' AND status=0";
            $query = $db->query($sql);

            if(!empty($sql))
            {
                $result = $query->getResult();

                $data['order_detail'] = $result;
                return view('order-page',$data);
            }
        }
    }

    public function mail()
    {
        $email = 'primo.aishwaryabairagi@gmail.com';
        $details = ['email'=>$email];
    
        // Mail::send('emails.orderdone', $details, function($message) use ($details){
        //         $message->to($details['email']);
        //         $message->subject('Paiement effectué pour votre commande sur odg.tv');
        //     });
    }
}