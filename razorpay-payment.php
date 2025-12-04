<?php
require_once 'config/config.php';
require_once 'includes/razorpay-handler.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$db = Database::getInstance()->getConnection();
$config = require_once 'config/payment-config.php';
$razorpayConfig = $config['razorpay'];
$handler = new RazorpayHandler($razorpayConfig['key_id'], $razorpayConfig['key_secret']);

// Handle different actions
$action = $_POST['action'] ?? '';

switch ($action) {
    case 'create_order':
        try {
            $amount = floatval($_POST['amount'] ?? 0);
            $courseId = intval($_POST['course_id'] ?? 0);
            $userId = $_SESSION['user_id'];
            
            if ($amount <= 0 || $courseId <= 0) {
                throw new Exception('Invalid amount or course ID');
            }
            
            // Generate a unique receipt ID
            $receiptId = 'ADITI-' . time() . '-' . $userId;
            
            // Create order in Razorpay
            $order = $handler->createOrder($amount, 'INR', $receiptId, [
                'course_id' => $courseId,
                'user_id' => $userId
            ]);
            
            if (!$order) {
                throw new Exception('Failed to create order');
            }
            
            // Save to database
            $stmt = $db->prepare("
                INSERT INTO payments (order_id, user_id, course_id, amount, currency, status, gateway, metadata)
                VALUES (?, ?, ?, ?, 'INR', 'pending', 'razorpay', ?)
            ");
            
            $metadata = json_encode([
                'razorpay_order_id' => $order->id,
                'receipt_id' => $receiptId
            ]);
            
            $stmt->execute([
                $order->id,
                $userId,
                $courseId,
                $amount,
                $metadata
            ]);
            
            echo json_encode([
                'success' => true,
                'order_id' => $order->id,
                'amount' => $amount * 100, // Convert to paise
                'currency' => 'INR',
                'key' => $razorpayConfig['key_id'],
                'name' => 'Aditi Yoga',
                'description' => 'Course Enrollment',
                'prefill' => [
                    'name' => $_SESSION['user_name'] ?? '',
                    'email' => $_SESSION['user_email'] ?? '',
                    'contact' => $_SESSION['user_phone'] ?? ''
                ],
                'notes' => [
                    'course_id' => $courseId,
                    'user_id' => $userId
                ],
                'theme' => [
                    'color' => '#3399cc'
                ]
            ]);
            
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode([
                'error' => $e->getMessage()
            ]);
        }
        break;
        
    case 'verify_payment':
        try {
            $paymentId = $_POST['razorpay_payment_id'] ?? '';
            $orderId = $_POST['razorpay_order_id'] ?? '';
            $signature = $_POST['razorpay_signature'] ?? '';
            
            if (empty($paymentId) || empty($orderId) || empty($signature)) {
                throw new Exception('Invalid payment data');
            }
            
            // Verify the payment signature
            $isValid = $handler->verifyPayment($paymentId, $orderId, $signature);
            
            if ($isValid) {
                // Update payment status in database
                $stmt = $db->prepare("
                    UPDATE payments 
                    SET status = 'completed', 
                        payment_id = ?,
                        updated_at = NOW()
                    WHERE order_id = ? AND status = 'pending'
                ");
                
                $stmt->execute([$paymentId, $orderId]);
                
                // TODO: Enroll user in the course
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Payment successful!',
                    'payment_id' => $paymentId
                ]);
            } else {
                throw new Exception('Payment verification failed');
            }
            
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode([
                'error' => $e->getMessage()
            ]);
        }
        break;
        
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Invalid action']);
}
