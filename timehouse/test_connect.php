<?php
try {
    require_once "payos_config.php";
    echo "Kết nối thư viện PayOS thành công!";
} catch (Exception $e) {
    echo "Lỗi kết nối: " . $e->getMessage();
}
?>