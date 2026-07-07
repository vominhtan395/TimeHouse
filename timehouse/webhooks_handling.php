<?php
require_once "db.php";

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if ($data && $data['code'] == "00") {
    $orderId = intval($data['data']['orderCode']);
    
    // Cập nhật trạng thái thành 'Đã thanh toán'
    $sql = "UPDATE orders SET status = 'Đã thanh toán' WHERE id = $orderId";
    mysqli_query($conn, $sql);
    
    http_response_code(200);
    echo "Success";
} else {
    http_response_code(400);
    echo "Invalid Data";
}
?>