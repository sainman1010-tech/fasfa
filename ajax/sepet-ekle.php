<?php
require_once '../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Geçersiz istek']);
    exit;
}

$product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
$variant_id = isset($_POST['variant_id']) ? (int)$_POST['variant_id'] : null;
$csrf_token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';

if (!validateCSRFToken($csrf_token)) {
    echo json_encode(['success' => false, 'message' => 'Güvenlik hatası']);
    exit;
}

if (!$product_id) {
    echo json_encode(['success' => false, 'message' => 'Ürün ID gerekli']);
    exit;
}

// Ürün kontrolü
$db = getDB();
$stmt = $db->prepare("SELECT id, stock FROM products WHERE id = ? AND status = 1");
$stmt->execute([$product_id]);
$product = $stmt->fetch();

if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Ürün bulunamadı']);
    exit;
}

if ($product['stock'] < $quantity) {
    echo json_encode(['success' => false, 'message' => 'Yetersiz stok']);
    exit;
}

// Sepete ekle
if (addToCart($product_id, $quantity, $variant_id)) {
    echo json_encode([
        'success' => true, 
        'message' => 'Ürün sepete eklendi',
        'cart_count' => getCartCount()
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Sepete eklenirken hata oluştu']);
}
