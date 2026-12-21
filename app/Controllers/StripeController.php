<?php

namespace App\Controllers;

use App\Models\SignupModel;
use Stripe;

class StripeController extends BaseController
{
    protected $db;
    public function __construct()
    {
        helper(["url"]);
        $this->session = \Config\Services::session();
        $session = $this->session->start();
        $db = db_connect();
    }

    public function stripe()
    {
        return view("stripe");
    }

    public function senddata()
    {
        $session = session();
        if(!$session->get('isLoggedIn'))
        {
           return redirect('login');
        }

        $SignupModel = model(SignupModel::class);
        $db = db_connect();
        $user_id = (int) $this->session->id;
        $data['detail'] = $SignupModel->where('user_id',$user_id)->first();

        if (strtolower($this->request->getMethod()) !== 'post') {
            $lastPaid = (int) session()->get('last_paid_order_id');
            if ($lastPaid > 0) {
                return redirect()->to(base_url('payment-success/' . $lastPaid));
            }
            return redirect()->to(base_url('cart'));
        }

        $orderId = (int) $this->request->getPost('id');
        $stripeToken = (string) $this->request->getPost('stripeToken');

        if ($orderId <= 0 || $stripeToken === '') {
            session()->setFlashdata("message", "Payment could not be started. Please try again.");
            return redirect('stripe');
        }

        $order = $db->query("SELECT * FROM customer_order WHERE id='".$orderId."' AND customer_id='".$user_id."'")->getRow();
        if (empty($order)) {
            session()->setFlashdata("message", "Order not found.");
            return redirect('cart');
        }

        if ((string) $order->status === '1' && $order->transaction_id !== '') {
            session()->set('last_paid_order_id', $orderId);
            return redirect()->to(base_url('payment-success/' . $orderId));
        }

        require_once ROOTPATH . 'vendor/stripe/init.php';

        $stripe_secret = env('STRIPE_SECRET');
        if (empty($stripe_secret)) {
            session()->setFlashdata("message", "Stripe is not configured.");
            return redirect('stripe');
        }

        $amountCents = (int) round(((float) $order->total_amount) * 100);
        if ($amountCents < 50) {
            session()->setFlashdata("message", "Order amount is invalid.");
            return redirect('stripe');
        }

        try {
            Stripe\Stripe::setApiKey($stripe_secret);
            $stripe = Stripe\Charge::create([
                "amount" => $amountCents,
                "currency" => "usd",
                "source" => $stripeToken,
                "description" => "ITANOH order #" . $orderId,
            ]);
        } catch (\Exception $e) {
            session()->setFlashdata("message", $e->getMessage());
            return redirect('stripe');
        }

        $paid = (!empty($stripe->paid) && ($stripe->status === 'succeeded' || (isset($stripe->outcome->seller_message) && $stripe->outcome->seller_message == 'Payment complete.')));
        if (!$paid) {
            session()->setFlashdata("message", "Payment failed. Please try another card.");
            return redirect('stripe');
        }

        $chargeId = !empty($stripe->id) ? $stripe->id : $stripeToken;
        $db->query("UPDATE customer_order SET status='1', transaction_id='".$db->escapeString($chargeId)."' WHERE id='".$orderId."' AND customer_id='".$user_id."'");

        $items = $db->query("SELECT product_id, quantity FROM customer_order_item WHERE order_id='".$orderId."' AND user_id='".$user_id."'")->getResult();
        foreach ($items as $item) {
            $db->query("UPDATE cart SET status='1' WHERE user_id='".$user_id."' AND product_id='".(int)$item->product_id."' AND status='0'");
            $db->query("UPDATE product SET quantity = GREATEST(CAST(quantity AS SIGNED) - ".(int)$item->quantity.", 0) WHERE id='".(int)$item->product_id."'");
        }

        session()->set('last_paid_order_id', $orderId);
        try {
            itanoh_send_order_emails($orderId);
        } catch (\Throwable $e) {
            log_message('error', 'Order notification failed: ' . $e->getMessage());
        }

        return redirect()->to(base_url('payment-success/' . $orderId));
    }

    public function mail()
    {
        $email = 'primo.aishwaryabairagi@gmail.com';
        $details = ['email'=>$email];
    }
}
