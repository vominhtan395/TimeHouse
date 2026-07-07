<?php
session_start();
include 'db.php';
require_once "payos_config.php";

$orderCode = $_GET['orderCode'] ?? null;
$status = $_GET['status'] ?? null;

if ($status == 'PAID' && $orderCode) {
    try {
        // 1. Kiểm tra trạng thái chính thức từ PayOS một lần nữa cho chắc chắn
        $response = $payOS->getPaymentLinkInformation($orderCode);
        
        if ($response['status'] == 'PAID') {
            $user_id = $_SESSION['user_id'];
            $amount = $response['amount'];

            // 2. LẤY THÔNG TIN KHÁCH HÀNG
            $u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id"));
            $name = mysqli_real_escape_string($conn, $u['fullname'] ?? 'Khách');
            $phone = mysqli_real_escape_string($conn, $u['phone'] ?? '');
            $addr = mysqli_real_escape_string($conn, $u['address'] ?? '');

            // 3. BÂY GIỜ MỚI INSERT VÀO BẢNG ORDERS
            $sqlOrder = "INSERT INTO orders (id, user_id, fullname, phone, address, total_money, status, created_at) 
                         VALUES ($orderCode, $user_id, '$name', '$phone', '$addr', $amount, 'Đã thanh toán', NOW())";
            
            if (mysqli_query($conn, $sqlOrder)) {
                // 4. LẤY HÀNG TỪ BẢNG CART ĐỂ LƯU SANG ORDER_DETAILS
                $cart_q = mysqli_query($conn, "SELECT c.*, p.price, p.name FROM cart c JOIN products p ON c.product_id=p.id WHERE c.user_id=$user_id");
                
                while($item = mysqli_fetch_assoc($cart_q)) {
                    $p_name = mysqli_real_escape_string($conn, $item['name']);
                    $p_price = (int)preg_replace('/[^0-9]/', '', $item['price']);
                    
                    mysqli_query($conn, "INSERT INTO order_details (order_id, product_id, product_name, price, quantity) 
                                         VALUES ($orderCode, {$item['product_id']}, '$p_name', $p_price, {$item['quantity']})");
                }

                // 5. XOÁ GIỎ HÀNG VÌ ĐÃ MUA XONG
                mysqli_query($conn, "DELETE FROM cart WHERE user_id=$user_id");

                echo "<h1>Thanh toán thành công! Đơn hàng #$orderCode đã được ghi nhận.</h1>";
                echo "<a href='index.php'>Quay lại trang chủ</a>";
            }
        }
    } catch (\Exception $e) {
        echo "Lỗi xác thực thanh toán: " . $e->getMessage();
    }
} else {
    echo "Thanh toán không thành công hoặc bị hủy.";
    echo "<a href='giohang.php'>Quay lại giỏ hàng</a>";
}