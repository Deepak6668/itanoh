<?php

namespace App\Controllers;

use App\Models\SignupModel;
use Config\Services;

class ShippingController extends BaseController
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
    public function shipping_list()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }

        $db = db_connect();        

        $sql1 = "SELECT * FROM countries WHERE Continent_Id='1'";
        $query1 = $db->query($sql1);
        $result1 = $query1->getResult();
        $data['country1'] = $result1;

        $sql2 = "SELECT * FROM countries WHERE Continent_Id='2'";
        $query2 = $db->query($sql2);
        $result2 = $query2->getResult();
        $data['country2'] = $result2;

        $sql3 = "SELECT * FROM countries WHERE Continent_Id='3'";
        $query3 = $db->query($sql3);
        $result3 = $query3->getResult();
        $data['country3'] = $result3;

        $sql4 = "SELECT * FROM countries WHERE Continent_Id='4'";
        $query4 = $db->query($sql4);
        $result4 = $query4->getResult();
        $data['country4'] = $result4;

        $sql5 = "SELECT * FROM countries WHERE Continent_Id='5'";
        $query5 = $db->query($sql5);
        $result5 = $query5->getResult();
        $data['country5'] = $result5;

        $sql6 = "SELECT * FROM countries WHERE Continent_Id='6'";
        $query6 = $db->query($sql6);
        $result6 = $query6->getResult();
        $data['country6'] = $result6;

        $sql7 = "SELECT * FROM countries WHERE Continent_Id='7'";
        $query7 = $db->query($sql7);
        $result7 = $query7->getResult();
        $data['country7'] = $result7;

        $sql = "SELECT * FROM product_category WHERE name!='' AND status!=0";
        $query = $db->query($sql);
        $result = $query->getResult();
        $data['product_category'] = $result;
        $data['rest_world'] = $db->query("SELECT * FROM shipping WHERE country_id='0' AND category_id='0' AND product_id='0' ORDER BY id DESC LIMIT 1")->getRow();

        if(@$item_type != '' && $product_id != '')
        {
            echo $sql = "SELECT * FROM shipping WHERE category_id='".$item_type."' AND product_id='".$product_id."' AND status=1"; die;
            $query = $db->query($sql);
            $result = $query->getResult();

            $data['update_value'] = $result;

            print_r($result); die;
           // return redirect()->route('admin/shipping',$data);
        }
        

        return view('admin/shipping',$data);
    }
    public function get_product()
    {
  
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }

        $db = db_connect();

        extract($_GET);

        $sql = "SELECT * FROM product WHERE cat_id='".$id."' AND title!=''";
        $query = $db->query($sql);
        $result = $query->getResult();

        $html_to_append = '';
        $html_to_append .= '<option value="">Select All</option>';
        foreach($result as $val)
        {
            $html_to_append .= '<option value="'.$val->id.'">'.$val->title.'</option>'; 
        }

        echo $html_to_append; die;
        //echo json_encode(array('html'=>$html_to_append,'id'=>$id));
    }
    public function add_shipping()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }

        $db = db_connect();
       
        extract($_POST);
        $cat = (!isset($cat) || $cat === '' || $cat === null) ? 0 : (int) $cat;
        $pro = (!isset($pro) || $pro === '' || $pro === null) ? 0 : (int) $pro;
        $id = isset($id) ? (int) $id : 0;
        if (!isset($val) || $val === '' || !is_numeric($val) || (float) $val < 0) {
            echo '0';
            die;
        }
        $val = (float) $val;

        $sql = "SELECT * FROM countries WHERE Continent_Id='".$id."'";
        $query = $db->query($sql);
        if(!empty($query))
        {
            $result = $query->getResult();

            foreach($result as $value)
            {
                $sqlcheck = "SELECT *  FROM shipping WHERE country_id='".$value->Country_ID."' AND category_id='".$cat."' AND product_id='".$pro."'";
                $querycheck = $db->query($sqlcheck);
                $countcheck = $querycheck->getNumRows();
                if($countcheck == 0)
                {
                    $sql1 = "INSERT INTO `shipping`(`country_id`, `category_id`, `product_id`, `amount`, `status`) VALUES ('".$value->Country_ID."','".$cat."','".$pro."','".$val."','1')";
                    $query1 = $db->query($sql1);
                }
                else
                {
                    $sql1 = "UPDATE `shipping` SET `amount`='".$val."' WHERE country_id='".$value->Country_ID."' AND category_id='".$cat."' AND product_id='".$pro."'";
                    $query1 = $db->query($sql1);
                }
            }
            if(!empty($query1))
            {
                $country_id = array();
                $costs_amount = array();

                $sql = "SELECT * FROM shipping WHERE category_id='".$cat."' AND product_id='".$pro."' AND status=1";
                $query = $db->query($sql);
                $result = $query->getResult();

                foreach($result as $value)
                {
                    $country_id[] = $value->country_id;
                    $costs_amount[] = $value->amount;
                }

                echo json_encode(array('id'=>$country_id,'cost'=>$costs_amount));
            }
            else
            {
                echo "0";
            }
            
        }
    }
    public function add_shippingvalue()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }

        $db = db_connect();
       
        extract($_POST);
        $item_type = ($item_type === '' || $item_type === null) ? 0 : (int) $item_type;
        $product_id = ($product_id === '' || $product_id === null) ? 0 : (int) $product_id;

        $count1 = '';
        $i = '';
        $sql1 = '';
        $last_post_id = '';

        if (empty($counties) || !is_array($counties)) {
            $session->setFlashdata('error_message', 'Please select an item type and enter shipping costs.');
            return redirect()->to('admin/shipping');
        }
        $count1 = count($counties);
        //print_r($counties);
        //echo $count1; die;

        $i = 0;
        foreach($counties as $value)
        {
            if($costs[$i] != '' || !empty($costs[$i]))
            {
                $sqlcheck = "SELECT *  FROM shipping WHERE country_id='".$value."' AND category_id='".$item_type."' AND product_id='".$product_id."'";
                $querycheck = $db->query($sqlcheck);
                $countcheck = $querycheck->getNumRows();
                if($countcheck == 0)
                {
                    $sql1 = "INSERT INTO `shipping`(`country_id`, `category_id`, `product_id`,`amount`, `status`) VALUES ('".$value."','".$item_type."','".$product_id."','".$costs[$i]."','1')";
                        $query = $db->query($sql1);
                }
                else
                {
                    $sql1 = "UPDATE `shipping` SET `amount`='".$costs[$i]."' WHERE country_id='".$value."' AND category_id='".$item_type."' AND product_id='".$product_id."'";
                        $query = $db->query($sql1);
                }
                
            }
            
            $i++;
            if($i == '246')
            {
                break;
            }
        }
       
        $session->setFlashdata('success_message', 'Shipping cost saved successfully.');
        return redirect()->to('admin/shipping');
        
    }
    public function get_shipping()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }

        $db = db_connect();
       
        extract($_POST);
        $item_type = ($item_type === '' || $item_type === null) ? 0 : (int) $item_type;
        $product_id = ($product_id === '' || $product_id === null) ? 0 : (int) $product_id;

        $sql = "SELECT * FROM shipping WHERE category_id='".$item_type."' AND product_id='".$product_id."' AND status=1";
        $query = $db->query($sql);
        $result = $query->getResult();

        $country_id = array();
        $costs_amount = array();
        foreach($result as $value)
        {
            $country_id[] = $value->country_id;
            $costs_amount[] = $value->amount;
        }

        echo json_encode(array('id'=>$country_id,'cost'=>$costs_amount));
    }
    public function rest_world()
    {
        $session = session();
        $user_id = $this->session->id;

        if(!$session->get('isLoggedInAdmin'))
        {
           return redirect('admin');
        }

        $db = db_connect();
       
        extract($_POST);
        $free_shipping = (!empty($free_shipping) && (string) $free_shipping === '1') ? '1' : '0';
        if ($free_shipping !== '1' && (!isset($cost) || $cost === '' || !is_numeric($cost) || (float) $cost < 0)) {
            echo '0';
            die;
        }
        $cost = isset($cost) ? (float) $cost : 0;
        if ($free_shipping === '1') {
            $cost = 0;
        }

        $existing = $db->query("SELECT id FROM shipping WHERE country_id='0' AND category_id='0' AND product_id='0' ORDER BY id DESC LIMIT 1")->getRow();
        if (!empty($existing)) {
            $query = $db->query("UPDATE shipping SET amount='".$cost."', cost='".$cost."', free_shipping='".$free_shipping."', status='1' WHERE id='".(int)$existing->id."'");
        } else {
            $query = $db->query("INSERT INTO `shipping`(`country_id`, `category_id`, `product_id`, `amount`, `cost`, `free_shipping`, `status`) VALUES ('0','0','0','".$cost."','".$cost."','".$free_shipping."','1')");
        }

        echo !empty($query) ? "1" : "0";
        die;
    }
}