<?php
session_start();
include 'db.php';
require_once "payos_config.php";

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Bạn cần đăng nhập!']); exit;
}

$amount = isset($_POST['amount']) ? (int)$_POST['amount'] : 0;
$orderCode = time(); // Dùng timestamp làm mã đơn hàng tạm thời để gửi sang PayOS

try {
    $data = [
        "orderCode" => $orderCode,
        "amount" => $amount,
        "description" => "THANH TOAN DH " . $orderCode,
        // Chuyển hướng về file success.php để xử lý lưu DB
        "returnUrl" => "http://localhost/timehouse/success.php",
        "cancelUrl" => "http://localhost/timehouse/giohang.php"
    ];

    $response = $payOS->createPaymentLink($data);
    
    // TRẢ VỀ LINK THANH TOÁN LUÔN, CHƯA INSERT GÌ VÀO DATABASE
    echo json_encode(['checkoutUrl' => $response['checkoutUrl']]);

} catch (\Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}