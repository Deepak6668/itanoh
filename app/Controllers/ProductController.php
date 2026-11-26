<?php

namespace App\Controllers;

use App\Models\SignupModel;
use App\Models\ChatModel;
use App\Models\CommentModel;
use Config\Services;
use Stripe;

class ProductController extends BaseController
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
    public function add_category()
    {
        $session = session();
        $user_id = $this->session->id;
        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        return view('admin/add-category');
    }
    public function save_category()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();
        extract($_POST);

        $slug = strtolower($name);

        $sql = "INSERT INTO `product_category`(`name`, `slug`, `status`) VALUES ('".$name."','".$slug."','1')";
        $query = $db->query($sql);
        $session->setFlashdata('success_message', 'Category Successfully Added.');
        return redirect('admin/category');
    }
    public function category()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $sql = "SELECT * FROM product_category WHERE name!=''";
        $query = $db->query($sql);
        $result = $query->getResult();

        $data['product_category'] = $result;

        return view('admin/category',$data);
    }
    public function edit_category()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }

        $db = db_connect();

        extract($_POST);

        $sql = "UPDATE product_category SET name='".$name."', status='".$status."' Where id='".$cat_id."'";
        $query = $db->query($sql);
        $session->setFlashdata('success_message', 'Category Successfully Updated.');
        return redirect('admin/category');
    }
    public function update_category($id=null)
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $sql = "SELECT * FROM product_category WHERE id='".$id."'";
        $query = $db->query($sql);
        if(!empty($sql))
        {
            $result = $query->getRow();
            $data['update_category'] = $result;
        }

        $sql = "SELECT * FROM product_category WHERE name!=''";
        $query = $db->query($sql);
        $result = $query->getResult();

        $data['product_category'] = $result;

        return view('admin/category',$data);

    }
    public function delete_category($id=null)
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        extract($_GET);
        $db = db_connect();

        $sql = "DELETE FROM product_category WHERE id='".$id."'";
        $query = $db->query($sql);
        echo "1";
    }
    public function add_product()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }

        $db = db_connect();
        $sql = "SELECT * FROM product_category";
        $query = $db->query($sql);
        $result = $query->getResult();

        $data['category_list'] = $result;

        return view('admin/add-product',$data);
    }
    public function save_product()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        extract($_POST);
        extract($_FILES);

        $files = $this->request->getFiles();
        $pro_imgpath = '';
        $pro_imgpath1 = '';
        if(isset($files['pro_img']))
        {
            foreach($files['pro_img'] as $imgs)
            {            
                if($imgs->isValid() && ! $imgs->hasMoved())
                {
                    $imageName = $imgs->getRandomName();
                    //if($imgs->move('product_pic/',$imageName))
                    //{
                        $pro_imgpath .= 'product_pic/' . $imageName . ',';

                        $image = \Config\Services::image();
                                $imgInfo = getimagesize($imgs);

                        try {
                            $image->withFile($imgs)
                                ->fit($imgInfo[0], $imgInfo[1], 'center')
                                ->resize($imgInfo[0], 600, true, 'height')
                                ->save('product_pic/'.$imageName);
                        } catch (CodeIgniter\Images\Exceptions\ImageException $e) {
                            echo $e->getMessage();
                        }
                   // }
                }
            }
            $pro_imgpath1 = rtrim($pro_imgpath, ',');
        }
        

        $sql = "INSERT INTO `product`(`cat_id`, `title`,`pro_img`, `description`, `price`, `discounted_price`, `quantity`,`status`) VALUES ('".$cat_id."','".$title."','".$pro_imgpath1."','".$description."','".$price."','".$discounted_price."','".$quantity."','1')";
        $query = $db->query($sql);
        if(!empty($query))
        {
            $sql = "SELECT * FROM product";
            $query = $db->query($sql);
            if(!empty($query))
            {
                $result = $query->getResult();
                $data['product_list'] = $result;
            }
        }
        //return view('admin/product',$data);
        return redirect()->to('admin/product')->withInput($data);
    }
    public function product_list()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $sql = "SELECT * FROM product ORDER BY id DESC";
        $query = $db->query($sql);
        if(!empty($query))
        {
            $result = $query->getResult();
            $data['product_list'] = $result;
        }

        return view('admin/product',$data);
    }
    public function edit_product($id=null)
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        extract($_POST);

        $sql = "SELECT * FROM product_category";
        $query = $db->query($sql);
        $result = $query->getResult();

        $data['category_list'] = $result;

        $sql = "SELECT * FROM product WHERE id='".$id."'";
        $query = $db->query($sql);
        if(!empty($query))
        {
            $result = $query->getRow();

            $data['product_detail'] = $result;
        }
        return view('admin/add-product',$data);

    }

    public function delete_product_img()
    {
        extract($_GET);
        $db = db_connect();
        $sql = "SELECT * FROM product WHERE id='".$id."'";
        $query = $db->query($sql);
        if(!empty($query))
        {
            $result = $query->getRow();
            $ex = explode(',',$result->pro_img);
            if (($key = array_search($img, $ex)) !== false) {
                unset($ex[$key]);
                unlink($img);
            }
            $imgs = implode(',',$ex);
            $sql = "UPDATE `product` SET `pro_img`='".$imgs."' WHERE id='".$id."'";
            $query1 = $db->query($sql);
        }
        echo '1';
    }
    public function update_product()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        extract($_POST);
        extract($_FILES);

        $sql = "SELECT * FROM product";
        $query = $db->query($sql);
        if(!empty($query))
        {
            $result = $query->getResult();
            $data['product_list'] = $result;
        }
        if(isset($id) && $id !='')
        {
        $sql = "SELECT * FROM product WHERE id='".$id."'";
        $query = $db->query($sql);
        if(!empty($query))
        {
            $row = $query->getRow();
            if($row->pro_img!="")
            {
                $pro_imgpath = $row->pro_img.',';
            }
            else
            {
                $pro_imgpath = '';
            }
            $files = $this->request->getFiles();
            // $pro_imgpath = '';
            foreach($files['pro_img'] as $imgs)
            {            
                if($imgs->isValid() && ! $imgs->hasMoved())
                {
                    $imageName = time().$imgs->getRandomName();
                    if($imgs->move('product_pic/',$imageName))
                    {
                        $pro_imgpath .= 'product_pic/' . $imageName . ',';
                    }
                }
            }
            $pro_imgpath1 = rtrim($pro_imgpath, ',');
            if($pro_imgpath1=="")
            {
                $sql = "UPDATE `product` SET `cat_id`='".$cat_id."',`title`='".$title."',`description`='".$description."',`price`='".$price."',`discounted_price`='".$discounted_price."',`quantity`='".$quantity."',`status`='".$status."' WHERE id='".$id."'";
            }
            else
            {
                $sql = "UPDATE `product` SET `cat_id`='".$cat_id."',`title`='".$title."',`pro_img`='".$pro_imgpath1."',`description`='".$description."',`price`='".$price."',`discounted_price`='".$discounted_price."',`quantity`='".$quantity."',`status`='".$status."' WHERE id='".$id."'";
            }
            $query3 = $db->query($sql);
            if($status == 0)
            {
                $sql1 = "DELETE FROM cart WHERE product_id='".$id."'";
                $query1 = $db->query($sql1);
            }
        }
    }
    $session->setFlashdata('success_message', 'Product Successfully Updated.');
        return redirect('admin/product');


    }
    public function delete_product()
    {
        //print_r($_GET); die;
        extract($_GET);
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }
        $db = db_connect();
        //$status =0;
        $sql = "UPDATE `product` SET `status`='".$status."' WHERE id='".$id."'";
        //echo $sql; die;
        $query = $db->query($sql);

        if(!empty($query))
        {
            $sql1 = "DELETE FROM cart WHERE product_id='".$id."'";
            $query1 = $db->query($sql1);
            if(!empty($sql))
            {
                echo "1";
            }
        }
    }
    public function marketplace()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        $sql = "SELECT * FROM product WHERE status='1' ORDER BY id DESC";
        $query = $db->query($sql);
        if(!empty($query))
        {
            $result = $query->getResult();

            $data['product_list'] = $result;
        }
    
        return view('marketplace',$data);
    }
    public function product_details($id=null)
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        $sql = "SELECT * FROM product WHERE status='1' AND id='".$id."'";
        $query = $db->query($sql);
        if(!empty($query))
        {
            $result = $query->getRow();

            $data['product_list'] = $result;
        }
        return view('product',$data);
    }
    public function viewcart()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        //$cart_data = '';

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        $sql = "SELECT * FROM product INNER JOIN cart ON product.id=cart.product_id WHERE cart.status='0' AND product.status='1' AND user_id='".$user_id."'";
        $query = $db->query($sql);

        $count = $query->getNumRows();

        if($count != 0)
        {
            $result = $query->getResult();

            $data['cart_data'] = $result;
            return view('cart',$data);
        }
        elseif($count == 0)
        {
            $data['cart_data'] = 'Cart is empty';
            return view('cart',$data);
        }
    }
    public function addtocart()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        extract($_POST);

        $total_price = '';

        $sql = "SELECT * FROM product WHERE id='".$id."'";
        $query = $db->query($sql);
        $count = $query->getNumRows();
        if($count == 1)
        {
           $sql = "SELECT * FROM cart WHERE product_id='".$id."' AND user_id='".$user_id."' AND status='0'";
           $query = $db->query($sql);
           $count = $query->getNumRows();
           if($count == 0)
           {
                $total_price = $quantity*$price;
                $sql = "INSERT INTO `cart`(`product_id`, `user_id`, `quantity`, `price`, `total_price`, `status`) VALUES ('".$id."','".$user_id."','".$quantity."','".$price."','".$total_price."','0')";
                $query = $db->query($sql);
                if(!empty($query))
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
                $totq = '';
                $totp = '';

                $sql = "SELECT * FROM cart WHERE product_id='".$id."' AND user_id='".$user_id."'";
                $query = $db->query($sql);
                
                $result = $query->getRow();

                $totq = $result->quantity+$quantity;
                $totp = $result->total_price+$price;

                $sql = "UPDATE `cart` SET `quantity`='".$totq."',`total_price`='".$totp."',`status`='0' WHERE product_id='".$id."' AND user_id='".$user_id."'";
                $query = $db->query($sql);
                if(!empty($query))
                {
                    echo "1"; die;
                }
                else
                {
                    echo "0"; die;
                }
           }
        }
        else
        {
            echo "0";
        }

        $sql = "SELECT * FROM live_stream WHERE live_status='live' AND live_status_button='1'";
        $query = $db->query($sql);
        $count = $query->getNumRows();
        if($count > 0)
        {
            $live_status = 1;
            $data['live_status'] = 1;
        }

        return view('cart',$data);
    }
    public function remove_cart()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        extract($_POST);
        
        $sql = "DELETE FROM `cart` WHERE product_id='".$id."' AND user_id='".$user_id."'";
        $query = $db->query($sql);
        if(!empty($query))
        {
            echo "1"; die;
        }
        else
        {
            echo "0"; die;
        }

        return view('cart',$data);
    }
    public function update_cart()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        extract($_POST);

        $sql = "UPDATE `cart` SET `quantity`='".$quantity."',`total_price`='".$tot_price."',`status`='0' WHERE product_id='".$id."' AND user_id='".$user_id."'";
        $query = $db->query($sql);
        if(!empty($query))
        {
            echo "1"; die;
        }
        else
        {
            echo "0"; die;
        }
    }
    public function checkout()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        $sql = "SELECT SUM(total_price) as price FROM cart WHERE user_id='".$user_id."' AND status='0'";
        $query = $db->query($sql);
        $count = $query->getNumRows();
        if($count != 0)
        {
            $result = $query->getRow();
            $data['checkout_total'] = $result->price; 
        }

        $sql1 = "SELECT * FROM product INNER JOIN cart ON product.id=cart.product_id WHERE cart.status='0' AND product.status='1' AND user_id='".$user_id."'";
        $query1 = $db->query($sql1);

        $count1 = $query1->getNumRows();

        if($count1 != 0)
        {
            $result1 = $query1->getResult();
            $data['cart_data'] = $result1;
        }
        elseif($count == 0)
        {
            $data['cart_data'] = 'Cart is empty';
        }

        $sql1 = "SELECT * FROM countries";
        $query1 = $db->query($sql1);
        $result = $query1->getResult();

        $data['country_list'] = $result;
        return view('checkout',$data);
    }
    public function save_order()
    {
        //print_r($_POST); die;
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        extract($_POST);

        $sql = "INSERT INTO `customer_order`(`customer_id`, `first_name`, `last_name`, `email`, `phone`, `address`, `postal_code`, `country`, `state`, `city`,`total_amount`, `shipping_cost`, `status`) VALUES ('".$user_id."','".$first_name."','".$last_name."','".$email."','".$phone."','".$address."','".$postal_code."','".$country."','".$state."','".$city."','".$tot_am."','".$shipping_cost."','0')";
        $query = $db->query($sql);
        $last_post_id = $db->insertID();
        if(!empty($query))
        {
            $sql1 = "SELECT * FROM cart WHERE user_id='".$user_id."' AND status='0'";
            $query1 = $db->query($sql1);
            $count1 = $query1->getNumRows();

            if($count1 != 0)
            {
                $result = $query1->getResult();
                foreach($result as $val)
                {
                    $sql = "INSERT INTO `customer_order_item`(`product_id`, `user_id`, `order_id`, `quantity`, `price`) VALUES ('".$val->product_id."','".$val->user_id."','".$last_post_id."','".$val->quantity."','".$val->price."')";
                    $query = $db->query($sql);
                    if(!empty($sql))
                    {
                        /*$sql = "UPDATE cart SET status='0' WHERE user_id='".$user_id."' AND product_id='".$val->product_id."'";
                        $query = $db->query($sql);
                        if(!empty($query))
                        {
                            //return view('checkout');
                            echo "1";
                        }
                        else
                        {
                            echo "0";
                        }*/
                    }
                    else
                    {
                        echo "0";
                    }
                }
                
            }

            // return redirect('stripe');
        }
    }
    public function get_state()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        extract($_POST);
         
        $sql1 = "SELECT * FROM cart WHERE user_id='".$user_id."' AND status=0";

        $query1 = $db->query($sql1);
        $result1 = $query1->getResult();
        foreach($result1 as $val)
        {
            $sql = "SELECT * FROM shipping WHERE country_id='".$id."' AND product_id='".$val->product_id."'";
            
            $query = $db->query($sql);
            $count = $query->getNumRows();

            if($count != 0)
            {
                $result = $query->getRow();

                $amount = $result->amount;
            }
            else
            {
                $sql = "SELECT * FROM shipping WHERE country_id='0' AND product_id='0' AND category_id='0' AND amount!='' AND (free_shipping!='1' OR free_shipping!='0') AND status='1'";
            
                $query = $db->query($sql);
                $count = $query->getNumRows();
                if($count != 0)
                {
                    $result = $query->getRow();

                    $amount = $result->amount;
                }
                else
                {
                    $sql = "SELECT * FROM shipping WHERE country_id='0' AND product_id='0' AND category_id='0' AND amount='' AND free_shipping='1' AND status='1'";
                    
                    $query = $db->query($sql);
                    $count = $query->getNumRows();
                    if($count != 0)
                    {
                        $result = $query->getRow();

                        $amount = '0';
                    }
                    elseif($count == 0)
                    {
                        $amount = '0';
                    }
                }
            }
        }


        $html_to_aapend = '';
        $html_to_aapend .= '<option value="0">Select State</option>';

        $sql = "SELECT * FROM states WHERE country_id='".$id."'";
        $query = $db->query($sql);
        $result = $query->getResult();

        foreach($result as $list)
        {
            $html_to_aapend .= '<option value="'.$list->id.'">'.$list->name.'</option>';
        }
        if($amount != 0)
        {
            echo json_encode(array('amount'=>$amount,'html'=>$html_to_aapend));
        }
        elseif($amount == 0)
        {
            echo json_encode(array('html'=>$html_to_aapend,'amount'=>$amount));
        }
    }
    public function get_city()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        extract($_POST);

        $sql = "SELECT * FROM cities WHERE state_id='".$id."'";
        $query = $db->query($sql);
        $result = $query->getResult();

        $html_to_aapend = '';
        $html_to_aapend .= '<option value="0">Select City</option>';
        foreach($result as $list)
        {
            $html_to_aapend .= '<option value="'.$list->id.'">'.$list->name.'</option>';
        }
        echo $html_to_aapend;
    }
    
    public function stripe()
    {
        $session = session();
        $user_id = $this->session->id;
        if(!$session->get('isLoggedIn'))
        {
           return redirect('admin');
        }
        $db = db_connect();
        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
        /*friend list*/
        $sql="SELECT * FROM friend_request Where request_by='".$user_id."' OR request_to='".$user_id."'";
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

        $sql = "SELECT * FROM customer_order WHERE customer_id='".$user_id."' AND status='0' ORDER BY ID DESC";
        $query = $db->query($sql);
        $result = $query->getRow();
        if(!empty($result))
        {
            $data['payment_detail'] = $result;
            return view("stripe",$data);
        }
        else
        {
            return redirect('cart');
        }
        /*echo "<pre>";
        print_r($result);
        die();*/
        
    }
    public function order_page()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

       /* $sql = "SELECT * FROM customer_order WHERE customer_id='".$user_id."' AND status='1' ORDER BY ID DESC";
        $query = $db->query($sql);
        $result = $query->getRow();*/

         $sql1 = "SELECT title,pro_img,product.id as p_id,customer_order_item.price as o_price,customer_order_item.quantity as qty,customer_order.status as p_status FROM product INNER JOIN customer_order_item ON product.id=customer_order_item.product_id  INNER JOIN customer_order ON customer_order_item.order_id=customer_order.id WHERE customer_order.transaction_id!=''";
        // die();


        $query1 = $db->query($sql1);

        if(!empty($sql1))
        {
            $result1 = $query1->getResult();

            $data['order_detail'] = $result1;
        }

        return view('order-page',$data);
    }
    public function payment_succuess()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return redirect('admin');
        }
        $db = db_connect();

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        return view('payment-success',$data);
    }
    
}
?>