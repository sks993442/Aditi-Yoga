<?php
require_once '../config/config.php';

header('Content-Type: application/json');

$count = 0;

if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $count = count($_SESSION['cart']);
}

echo json_encode([
    'success' => true,
    'count' => $count
]);
