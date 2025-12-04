<?php
require_once 'config/config.php';
require 'vendor/autoload.php';

use Razorpay\Api\Api;

// Replace with your Razorpay API keys
$apiKey = 'YOUR_KEY_ID';
$apiSecret = 'YOUR_KEY_SECRET';
$api = new Api($apiKey, $apiSecret);

$success = true;
$error = "Payment Failed";

if (empty($_POST['razorpay_payment_id']) === false) {
    try {
        // Verify payment signature
        $attributes = array(
            'razorpay_order_id' => $_SESSION['razorpay_order_id'],
            'razorpay_payment_id' => $_POST['razorpay_payment_id'],
            'razorpay_signature' => $_POST['razorpay_signature']
        );

        $api->utility->verifyPaymentSignature($attributes);
        
        // Payment successful - Save to database
        $paymentId = $_POST['razorpay_payment_id'];
        $orderId = $_SESSION['razorpay_order_id'];
        $amount = $_POST['amount'] / 100; // Convert from paise to rupees
        $courseId = $_POST['course_id'];
        
        // TODO: Save payment details to your database
        // Example:
        /*
        $stmt = $db->prepare("INSERT INTO payments 
            (payment_id, order_id, user_id, course_id, amount, status, created_at) 
            VALUES (?, ?, ?, ?, ?, 'completed', NOW())");
        $stmt->execute([
            $paymentId, 
            $orderId, 
            $_SESSION['user_id'], 
            $courseId, 
            $amount
        ]);
        */
        
    } catch (Exception $e) {
        $success = false;
        $error = 'Payment verification failed: ' . $e->getMessage();
    }
} else {
    $success = false;
    $error = 'Payment ID not received';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Status - Aditi Yoga</title>
    <style>
        .status-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            text-align: center;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        .success {
            background-color: #e8f5e9;
            border: 1px solid #a5d6a7;
        }
        .error {
            background-color: #ffebee;
            border: 1px solid #ef9a9a;
        }
        .status-icon {
            font-size: 60px;
            margin-bottom: 20px;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 20px;
            background: #3399cc;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .btn:hover {
            background: #2a7aa7;
        }
    </style>
</head>
<body>
    <div class="status-container <?php echo $success ? 'success' : 'error'; ?>">
        <?php if ($success): ?>
            <div class="status-icon">✓</div>
            <h2>Payment Successful!</h2>
            <p>Thank you for your payment. Your transaction was successful.</p>
            <p>Payment ID: <?php echo htmlspecialchars($_POST['razorpay_payment_id']); ?></p>
            <p>Order ID: <?php echo htmlspecialchars($_SESSION['razorpay_order_id']); ?></p>
            <a href="/my-courses.php" class="btn">Go to My Courses</a>
        <?php else: ?>
            <div class="status-icon">✕</div>
            <h2>Payment Failed</h2>
            <p><?php echo htmlspecialchars($error); ?></p>
            <p>Please try again or contact support if the problem persists.</p>
            <a href="/courses.php" class="btn">Back to Courses</a>
        <?php endif; ?>
    </div>
</body>
</html>
