<?php
require_once '../config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Giriş yapmalısınız']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Geçersiz istek']);
    exit;
}

$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$csrf_token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';

if (!validateCSRFToken($csrf_token)) {
    echo json_encode(['success' => false, 'message' => 'Güvenlik hatası']);
    exit;
}

if (!$product_id) {
    echo json_encode(['success' => false, 'message' => 'Ürün ID gerekli']);
    exit;
}

$result = toggleFavorite($product_id);
echo json_encode($result);
