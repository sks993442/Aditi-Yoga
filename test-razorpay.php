<?php
require_once 'config/config.php';
require 'vendor/autoload.php';

use Razorpay\Api\Api;

// Replace with your Razorpay API keys from dashboard
$apiKey = 'YOUR_KEY_ID';
$apiSecret = 'YOUR_KEY_SECRET';
$api = new Api($apiKey, $apiSecret);

// Create order
$orderData = [
    'receipt'         => 'order_'.time(),
    'amount'          => 1000, // ₹10.00 (in paise)
    'currency'        => 'INR',
    'payment_capture' => 1 // Auto capture
];

try {
    $razorpayOrder = $api->order->create($orderData);
    $orderId = $razorpayOrder['id'];
    $_SESSION['razorpay_order_id'] = $orderId;
} catch (Exception $e) {
    die('Error: ' . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Payment - Aditi Yoga</title>
    <style>
        .payment-container {
            max-width: 500px;
            margin: 50px auto;
            padding: 20px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        .rzp-button {
            background: #3399cc;
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 16px;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 20px;
        }
        .rzp-button:hover {
            background: #2a7aa7;
        }
    </style>
</head>
<body>
    <div class="payment-container">
        <h2>Test Payment</h2>
        <p>Amount: ₹10.00</p>
        <p>Course: Yoga Basics</p>
        
        <form action="verify-payment.php" method="POST">
            <script
                src="https://checkout.razorpay.com/v1/checkout.js"
                data-key="<?php echo $apiKey; ?>"
                data-amount="1000"
                data-currency="INR"
                data-order_id="<?php echo $orderId; ?>"
                data-buttontext="Pay with Razorpay"
                data-name="Aditi Yoga"
                data-description="Yoga Course Payment"
                data-image="/assets/images/logo.png"
                data-prefill.name="<?php echo $_SESSION['user_name'] ?? 'Test User'; ?>"
                data-prefill.email="<?php echo $_SESSION['user_email'] ?? 'test@example.com'; ?>"
                data-prefill.contact="<?php echo $_SESSION['user_phone'] ?? '9999999999'; ?>"
                data-theme.color="#3399cc"
            ></script>
            <input type="hidden" name="course_id" value="1">
            <input type="hidden" name="amount" value="1000">
        </form>
        
        <p style="margin-top: 20px; color: #666;">
            Test Card: 4111 1111 1111 1111<br>
            Any future date | Any 3-digit CVV | Any OTP
        </p>
    </div>
</body>
</html>
