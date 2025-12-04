<?php
require_once '../config/config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to add items to cart']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$courseId = $data['course_id'] ?? 0;

if (!$courseId) {
    echo json_encode(['success' => false, 'message' => 'Invalid course ID']);
    exit;
}

try {
    $db = Database::getInstance()->getConnection();
    
    // Check if course exists and is active
    $stmt = $db->prepare("SELECT id, title, price, discount_price FROM courses WHERE id = ? AND status = 'active'");
    $stmt->execute([$courseId]);
    $course = $stmt->fetch();
    
    if (!$course) {
        echo json_encode(['success' => false, 'message' => 'Course not found']);
        exit;
    }
    
    // Check if already enrolled
    $stmt = $db->prepare("SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?");
    $stmt->execute([$_SESSION['user_id'], $courseId]);
    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => false, 'message' => 'You are already enrolled in this course']);
        exit;
    }
    
    // Initialize cart in session
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    
    // Check if already in cart
    if (in_array($courseId, $_SESSION['cart'])) {
        echo json_encode(['success' => false, 'message' => 'Course already in cart']);
        exit;
    }
    
    // Add to cart
    $_SESSION['cart'][] = $courseId;
    
    echo json_encode([
        'success' => true, 
        'message' => 'Course added to cart',
        'cart_count' => count($_SESSION['cart'])
    ]);
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'An error occurred']);
}
