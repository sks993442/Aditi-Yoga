<?php
require_once __DIR__ . '/../config/config.php';

class RazorpayHandler {
    private $keyId;
    private $keySecret;
    private $api;
    
    public function __construct($keyId, $keySecret) {
        $this->keyId = $keyId;
        $this->keySecret = $keySecret;
        require_once __DIR__ . '/../vendor/razorpay/razorpay/Razorpay.php';
        $this->api = new \Razorpay\Api\Api($keyId, $keySecret);
    }
    
    public function createOrder($amount, $currency, $receipt, $notes = []) {
        try {
            $order = $this->api->order->create([
                'receipt' => $receipt,
                'amount' => $amount * 100, // Razorpay expects amount in paise
                'currency' => $currency,
                'payment_capture' => 1 // Auto capture payment
            ]);
            return $order;
        } catch (Exception $e) {
            error_log("Razorpay Order Creation Error: " . $e->getMessage());
            return false;
        }
    }
    
    public function verifyPayment($paymentId, $orderId, $signature) {
        try {
            $attributes = [
                'razorpay_order_id' => $orderId,
                'razorpay_payment_id' => $paymentId,
                'razorpay_signature' => $signature
            ];
            
            $this->api->utility->verifyPaymentSignature($attributes);
            return true;
        } catch (Exception $e) {
            error_log("Razorpay Payment Verification Error: " . $e->getMessage());
            return false;
        }
    }
}
