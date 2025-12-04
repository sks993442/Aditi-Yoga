<?php
require_once 'config/config.php';

if (!isLoggedIn()) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Load payment configuration
$paymentConfig = require_once 'config/payment-config.php';

$db = Database::getInstance()->getConnection();

// Get POST data
$paymentMethod = $_POST['payment_method'] ?? '';
$totalAmount = floatval($_POST['total_amount'] ?? 0);
$courseIds = array_map('intval', explode(',', $_POST['course_ids'] ?? ''));

if (empty($paymentMethod) || $totalAmount <= 0 || empty($courseIds)) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Invalid request data']);
    exit;
}

try {
    // Start transaction
    $db->beginTransaction();

    // Create order
    $orderNumber = 'ORDER-' . time() . '-' . rand(1000, 9999);
    $stmt = $db->prepare("
        INSERT INTO orders (
            order_number, user_id, total_amount, tax_amount, final_amount,
            payment_method, payment_status, order_status,
            billing_name, billing_email, billing_phone
        ) VALUES (
            ?, ?, ?, ?, ?,
            ?, 'pending', 'pending',
            ?, ?, ?
        )
    ");

    $taxAmount = $totalAmount * 0.18; // 18% GST
    $finalAmount = $totalAmount + $taxAmount;

    $stmt->execute([
        $orderNumber,
        $_SESSION['user_id'],
        $totalAmount,
        $taxAmount,
        $finalAmount,
        $paymentMethod,
        $_POST['name'] ?? '',
        $_POST['email'] ?? '',
        $_POST['phone'] ?? ''
    ]);

    $orderId = $db->lastInsertId();

    // Add order items
    $stmt = $db->prepare("
        INSERT INTO order_items (order_id, course_id, course_title, price)
        SELECT ?, id, title, COALESCE(discount_price, price) 
        FROM courses 
        WHERE id = ? AND status = 'active'
    ");

    foreach ($courseIds as $courseId) {
        $stmt->execute([$orderId, $courseId]);
    }

    // Process payment based on method
    $paymentResponse = [];
    switch ($paymentMethod) {
        case 'paypal':
            // Verify PayPal payment
            if (isset($_POST['paypal_order_id'])) {
                $paymentResponse = verifyPayPalPayment(
                    $_POST['paypal_order_id'],
                    $paymentConfig['paypal']
                );
            }
            break;

        case 'googlepay':
            // Verify Google Pay payment
            if (isset($_POST['gpay_token'])) {
                $paymentResponse = verifyGooglePayPayment(
                    $_POST['gpay_token'],
                    $paymentConfig['googlepay']
                );
            }
            break;

        case 'razorpay':
            // Verify Razorpay payment
            if (isset($_POST['razorpay_payment_id'])) {
                $paymentResponse = verifyRazorpayPayment(
                    $_POST['razorpay_payment_id'],
                    $_POST['razorpay_signature'],
                    $paymentConfig['razorpay']
                );
            }
            break;

        case 'stripe':
            // Verify Stripe payment
            if (isset($_POST['stripe_payment_intent'])) {
                $paymentResponse = verifyStripePayment(
                    $_POST['stripe_payment_intent'],
                    $paymentConfig['stripe']
                );
            }
            break;
    }

    // Update order status based on payment verification
    if (!empty($paymentResponse) && $paymentResponse['success']) {
        $stmt = $db->prepare("
            UPDATE orders 
            SET payment_status = 'completed',
                order_status = 'completed',
                transaction_id = ?
            WHERE id = ?
        ");
        $stmt->execute([$paymentResponse['transaction_id'], $orderId]);

        // Grant access to courses
        $stmt = $db->prepare("
            INSERT INTO enrollments (user_id, course_id, order_id, status)
            VALUES (?, ?, ?, 'active')
        ");

        foreach ($courseIds as $courseId) {
            $stmt->execute([$_SESSION['user_id'], $courseId, $orderId]);
        }

        $db->commit();

        // Return success with download URLs
        $stmt = $db->prepare("
            SELECT c.id, c.title, c.file_path
            FROM courses c
            WHERE c.id IN (" . str_repeat('?,', count($courseIds) - 1) . "?)
        ");
        $stmt->execute($courseIds);
        $courses = $stmt->fetchAll();

        $downloadUrls = array_map(function($course) {
            return [
                'id' => $course['id'],
                'title' => $course['title'],
                'download_url' => SITE_URL . '/download.php?course=' . $course['id']
            ];
        }, $courses);

        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'order_id' => $orderId,
            'courses' => $downloadUrls
        ]);
    } else {
        throw new Exception('Payment verification failed');
    }
} catch (Exception $e) {
    $db->rollBack();
    header('Content-Type: application/json');
    echo json_encode([
        'error' => 'Payment processing failed',
        'message' => $e->getMessage()
    ]);
}

// Helper functions for payment verification
function verifyPayPalPayment($orderId, $config) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api' . ($config['environment'] === 'sandbox' ? '.sandbox' : '') . '.paypal.com/v2/checkout/orders/' . $orderId);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Basic ' . base64_encode($config['client_id'] . ':' . $config['client_secret'])
    ]);

    $response = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($status === 200) {
        $data = json_decode($response, true);
        return [
            'success' => $data['status'] === 'COMPLETED',
            'transaction_id' => 'PAYPAL-' . $orderId
        ];
    }

    return ['success' => false];
}

function verifyGooglePayPayment($token, $config) {
    // In a production environment, you would verify the payment with Google Pay API
    // This is a simplified example
    return [
        'success' => !empty($token),
        'transaction_id' => 'GPAY-' . substr($token, -12)
    ];
}

function verifyRazorpayPayment($paymentId, $signature, $config) {
    // Verify Razorpay signature
    $expectedSignature = hash_hmac('sha256', $paymentId, $config['key_secret']);
    return [
        'success' => hash_equals($expectedSignature, $signature),
        'transaction_id' => 'RAZOR-' . $paymentId
    ];
}

function verifyStripePayment($paymentIntent, $config) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.stripe.com/v1/payment_intents/' . $paymentIntent);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $config['secret_key']
    ]);

    $response = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($status === 200) {
        $data = json_decode($response, true);
        return [
            'success' => $data['status'] === 'succeeded',
            'transaction_id' => 'STRIPE-' . $paymentIntent
        ];
    }

    return ['success' => false];
}