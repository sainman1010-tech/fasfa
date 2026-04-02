<?php
require_once '../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Geçersiz istek']);
    exit;
}

$cart_id = isset($_POST['cart_id']) ? (int)$_POST['cart_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
$csrf_token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';

if (!validateCSRFToken($csrf_token)) {
    echo json_encode(['success' => false, 'message' => 'Güvenlik hatası']);
    exit;
}

if (!$cart_id) {
    echo json_encode(['success' => false, 'message' => 'Sepet ID gerekli']);
    exit;
}

if (updateCartQuantity($cart_id, $quantity)) {
    echo json_encode([
        'success' => true, 
        'message' => 'Sepet güncellendi',
        'cart_count' => getCartCount()
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Güncellenirken hata oluştu']);
}
