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
        

        itanoh_ensure_marketplace_schema();
        $sql = "INSERT INTO `product`(`seller_id`, `seller_type`, `cat_id`, `title`,`pro_img`, `description`, `price`, `discounted_price`, `quantity`,`status`,`approval_status`) VALUES ('0','admin','".$db->escapeString($cat_id)."','".$db->escapeString($title)."','".$db->escapeString($pro_imgpath1)."','".$db->escapeString($description)."','".$db->escapeString($price)."','".$db->escapeString($discounted_price)."','".$db->escapeString($quantity)."','1','approved')";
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
        $session = session();
        if(!$session->get('isLoggedInAdmin'))
        {
            echo '0';
            die;
        }

        $id = (int) $this->request->getGet('id');
        $img = trim((string) $this->request->getGet('img'));
        if ($id < 1 || $img === '' || strpos($img, '..') !== false || strpos($img, 'product_pic/') !== 0) {
            echo '0';
            die;
        }

        $db = db_connect();
        $result = $db->query("SELECT * FROM product WHERE id='".$id."'")->getRow();
        if (empty($result) || empty($result->pro_img)) {
            echo '0';
            die;
        }

        $ex = array_values(array_filter(array_map('trim', explode(',', (string) $result->pro_img)), static function ($value) {
            return $value !== '';
        }));
        $key = array_search($img, $ex, true);
        if ($key === false) {
            echo '0';
            die;
        }

        unset($ex[$key]);
        $imgs = implode(',', $ex);
        $db->query("UPDATE `product` SET `pro_img`='".$db->escapeString($imgs)."' WHERE id='".$id."'");

        $filePath = FCPATH . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $img);
        if (is_file($filePath)) {
            @unlink($filePath);
        }

        echo '1';
        die;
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
            if (!empty($files['pro_img']) && is_array($files['pro_img'])) {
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
           return redirect('login');
        }
        $db = db_connect();
        itanoh_ensure_marketplace_schema();

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        $sql = "SELECT * FROM product WHERE status='1' AND (approval_status='approved' OR approval_status='' OR approval_status IS NULL) ORDER BY id DESC";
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
           return redirect('login');
        }
        $db = db_connect();
        itanoh_ensure_marketplace_schema();

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        $sql = "SELECT * FROM product WHERE status='1' AND (approval_status='approved' OR approval_status='' OR approval_status IS NULL) AND id='".$db->escapeString($id)."'";
        $query = $db->query($sql);
        $data['product_list'] = !empty($query) ? $query->getRow() : null;
        if (empty($data['product_list'])) {
            return redirect('marketplace');
        }
        return view('product',$data);
    }
    public function viewcart()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return redirect('login');
        }
        $db = db_connect();
        itanoh_refresh_cart_prices($user_id);

        //$cart_data = '';

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
        if (empty($data['detail']) || !is_array($data['detail'])) {
            $data['detail'] = ['profile_pic' => null, 'name' => 'Utilisateur', 'user_id' => $user_id];
        }

        $sql = "SELECT * FROM product INNER JOIN cart ON product.id=cart.product_id WHERE cart.status='0' AND product.status='1' AND user_id='".$db->escapeString($user_id)."'";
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
           echo "0"; die;
        }
        $db = db_connect();
        itanoh_ensure_marketplace_schema();

        $id = (int) $this->request->getPost('id');
        $quantity = max(1, (int) $this->request->getPost('quantity'));
        $user_id = (int) $user_id;

        $product = $db->query("SELECT * FROM product WHERE id='".$id."' AND status='1' AND (approval_status='approved' OR approval_status='' OR approval_status IS NULL)")->getRow();
        if (empty($product)) {
            echo "0"; die;
        }

        $stock = (int) $product->quantity;
        $unit = itanoh_product_unit_price($product);
        if ($stock <= 0) {
            echo "0"; die;
        }

        $cart = $db->query("SELECT * FROM cart WHERE product_id='".$id."' AND user_id='".$user_id."' AND status='0'")->getRow();
        if (empty($cart)) {
            if ($quantity > $stock) {
                $quantity = $stock;
            }
            $total_price = round($unit * $quantity, 2);
            $ok = $db->query("INSERT INTO `cart`(`product_id`, `user_id`, `quantity`, `price`, `total_price`, `status`) VALUES ('".$id."','".$user_id."','".$quantity."','".$unit."','".$total_price."','0')");
            echo !empty($ok) ? "1" : "0";
            die;
        }

        $totq = (int) $cart->quantity + $quantity;
        if ($totq > $stock) {
            $totq = $stock;
        }
        $totp = round($unit * $totq, 2);
        $ok = $db->query("UPDATE `cart` SET `quantity`='".$totq."',`price`='".$unit."',`total_price`='".$totp."',`status`='0' WHERE id='".(int)$cart->id."'");
        echo !empty($ok) ? "1" : "0";
        die;
    }
    public function remove_cart()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           echo "0"; die;
        }
        $db = db_connect();

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        extract($_POST);
        
        $sql = "DELETE FROM `cart` WHERE product_id='".$db->escapeString($id)."' AND user_id='".$db->escapeString($user_id)."' AND status='0'";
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
        $user_id = (int) $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           echo "0"; die;
        }
        $db = db_connect();

        $id = (int) $this->request->getPost('id');
        $quantity = max(1, (int) $this->request->getPost('quantity'));

        $product = $db->query("SELECT * FROM product WHERE id='".$id."' AND status='1'")->getRow();
        if (empty($product)) {
            echo "0"; die;
        }

        $stock = (int) $product->quantity;
        if ($stock > 0 && $quantity > $stock) {
            $quantity = $stock;
        }

        $unit = itanoh_product_unit_price($product);
        $tot_price = round($unit * $quantity, 2);
        $query = $db->query("UPDATE `cart` SET `quantity`='".$quantity."',`price`='".$unit."',`total_price`='".$tot_price."',`status`='0' WHERE product_id='".$id."' AND user_id='".$user_id."' AND status='0'");
        echo !empty($query) ? "1" : "0";
        die;
    }
    public function checkout()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return redirect('login');
        }
        $db = db_connect();
        itanoh_refresh_cart_prices($user_id);

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        $data['checkout_total'] = itanoh_cart_subtotal($user_id);

        $sql1 = "SELECT * FROM product INNER JOIN cart ON product.id=cart.product_id WHERE cart.status='0' AND product.status='1' AND user_id='".$db->escapeString($user_id)."'";
        $query1 = $db->query($sql1);
        $count1 = $query1 ? $query1->getNumRows() : 0;

        if($count1 != 0)
        {
            $data['cart_data'] = $query1->getResult();
        }
        else
        {
            $data['cart_data'] = 'Cart is empty';
        }

        $sql1 = "SELECT * FROM countries ORDER BY Name ASC";
        $query1 = $db->query($sql1);
        $data['country_list'] = $query1 ? $query1->getResult() : [];
        return view('checkout',$data);
    }
    public function save_order()
    {
        $session = session();
        $user_id = (int) $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           echo json_encode(['ok' => 0, 'message' => 'Please login']);
           die;
        }
        $db = db_connect();
        itanoh_refresh_cart_prices($user_id);

        $first_name = trim((string) $this->request->getPost('first_name'));
        $last_name = trim((string) $this->request->getPost('last_name'));
        $email = trim((string) $this->request->getPost('email'));
        $phone = trim((string) $this->request->getPost('phone'));
        $address = trim((string) $this->request->getPost('address'));
        $postal_code = trim((string) $this->request->getPost('postal_code'));
        $country = (int) $this->request->getPost('country');
        $state = (int) $this->request->getPost('state');
        $city = (int) $this->request->getPost('city');

        if ($first_name === '' || $last_name === '' || $email === '' || $phone === '' || $address === '' || $postal_code === '' || $country <= 0) {
            echo json_encode(['ok' => 0, 'message' => 'Please fill all required fields']);
            die;
        }

        $cartItems = $db->query("SELECT * FROM cart WHERE user_id='".$user_id."' AND status='0'")->getResult();
        if (empty($cartItems)) {
            echo json_encode(['ok' => 0, 'message' => 'Cart is empty']);
            die;
        }

        $subtotal = itanoh_cart_subtotal($user_id);
        $shipping_cost = itanoh_cart_shipping_amount($user_id, $country);
        $tot_am = round($subtotal + $shipping_cost, 2);

        $pending = $db->query("SELECT id FROM customer_order WHERE customer_id='".$user_id."' AND status='0'")->getResult();
        foreach ($pending as $old) {
            $db->query("DELETE FROM customer_order_item WHERE order_id='".(int)$old->id."'");
            $db->query("DELETE FROM customer_order WHERE id='".(int)$old->id."' AND customer_id='".$user_id."' AND status='0'");
        }

        itanoh_ensure_order_date_schema();
        $sql = "INSERT INTO `customer_order`(`customer_id`, `first_name`, `last_name`, `email`, `phone`, `address`, `postal_code`, `country`, `state`, `city`,`total_amount`, `shipping_cost`, `status`, `transaction_id`, `placed_at`) VALUES ('".$user_id."','".$db->escapeString($first_name)."','".$db->escapeString($last_name)."','".$db->escapeString($email)."','".$db->escapeString($phone)."','".$db->escapeString($address)."','".$db->escapeString($postal_code)."','".$country."','".$state."','".$city."','".$tot_am."','".$shipping_cost."','0','', NOW())";
        $query = $db->query($sql);
        $last_post_id = $db->insertID();

        if (empty($query) || empty($last_post_id)) {
            echo json_encode(['ok' => 0, 'message' => 'Order could not be saved']);
            die;
        }

        foreach ($cartItems as $val) {
            $db->query("INSERT INTO `customer_order_item`(`product_id`, `user_id`, `order_id`, `quantity`, `price`) VALUES ('".(int)$val->product_id."','".$user_id."','".(int)$last_post_id."','".(int)$val->quantity."','".$db->escapeString($val->price)."')");
        }

        echo json_encode(['ok' => 1, 'order_id' => (int) $last_post_id, 'total' => $tot_am, 'shipping' => $shipping_cost]);
        die;
    }
    public function get_state()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           echo json_encode(['html' => '<option value="0">Sélectionner la région</option>', 'amount' => 0]);
           die;
        }
        $db = db_connect();

        $id = (int) $this->request->getPost('id');
        $amount = itanoh_cart_shipping_amount($user_id, $id);

        $html_to_aapend = '';
        $html_to_aapend .= '<option value="0">Sélectionner la région</option>';

        $sql = "SELECT * FROM states WHERE country_id='".$id."'";
        $query = $db->query($sql);
        $result = $query ? $query->getResult() : [];

        foreach($result as $list)
        {
            $html_to_aapend .= '<option value="'.$list->id.'">'.esc($list->name).'</option>';
        }

        echo json_encode(array('amount'=>$amount,'html'=>$html_to_aapend,'subtotal'=>itanoh_cart_subtotal($user_id)));
        die;
    }
    public function get_city()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           echo '<option value="0">Sélectionner la ville</option>';
           die;
        }
        $db = db_connect();

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        extract($_POST);

        $sql = "SELECT * FROM cities WHERE state_id='".$db->escapeString($id)."'";
        $query = $db->query($sql);
        $result = $query->getResult();

        $html_to_aapend = '';
        $html_to_aapend .= '<option value="0">Sélectionner la ville</option>';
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
           return redirect('login');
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
        $result = $query ? $query->getRow() : null;
        if (empty($data['detail']) || !is_array($data['detail'])) {
            $data['detail'] = ['profile_pic' => null, 'name' => 'Utilisateur', 'user_id' => $user_id];
        }
        if(!empty($result))
        {
            $data['payment_detail'] = $result;
            $data['order_items'] = itanoh_order_items_with_products((int) $result->id);
            return view("stripe",$data);
        }

        $lastPaid = (int) session()->get('last_paid_order_id');
        if ($lastPaid > 0) {
            return redirect()->to(base_url('payment-success/' . $lastPaid));
        }
        return redirect('cart');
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
           return redirect('login');
        }
        $db = db_connect();

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
        if (empty($data['detail']) || !is_array($data['detail'])) {
            $data['detail'] = ['profile_pic' => null, 'name' => 'Utilisateur', 'user_id' => $user_id];
        }

        $data['orders'] = itanoh_orders_with_details("customer_order.customer_id='" . (int) $user_id . "' AND customer_order.status='1'");

        return view('order-page',$data);
    }
    public function payment_succuess($orderId = null)
    {
        $session = session();
        $user_id = (int) $this->session->id;

        if(!$session->get('isLoggedIn'))
        {
           return redirect('login');
        }
        $db = db_connect();

        $SignupModel = model(SignupModel::class);
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();
        if (empty($data['detail']) || !is_array($data['detail'])) {
            $data['detail'] = ['profile_pic' => null, 'name' => 'Utilisateur', 'user_id' => $user_id];
        }

        $requested = (int) $orderId;
        if ($requested <= 0) {
            $requested = (int) session()->get('last_paid_order_id');
        }

        $paid = null;
        if ($requested > 0) {
            $paidQuery = $db->query("SELECT * FROM customer_order WHERE id='".$requested."' AND customer_id='".$user_id."' AND status='1'");
            $paid = $paidQuery ? $paidQuery->getRow() : null;
        }
        if (empty($paid)) {
            $latest = $db->query("SELECT * FROM customer_order WHERE customer_id='".$user_id."' AND status='1' ORDER BY id DESC LIMIT 1");
            $paid = $latest ? $latest->getRow() : null;
        }

        $data['paid_order'] = $paid;
        $data['order_items'] = [];
        if (!empty($paid)) {
            session()->set('last_paid_order_id', (int) $paid->id);
            $data['order_items'] = itanoh_order_items_with_products((int) $paid->id);
        }

        return view('payment-success',$data);
    }
    
}
?>