<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "timehouse";

// Kết nối
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}

// Thiết lập font chữ tiếng Việt ngay sau khi kết nối thành công
mysqli_set_charset($conn, "utf8mb4");
?>