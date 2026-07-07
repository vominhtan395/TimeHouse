<?php 
include 'db.php'; 

// 1. Lấy ID sản phẩm từ URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 2. Truy vấn lấy thông tin sản phẩm
$sql = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    echo "<script>alert('Sản phẩm không tồn tại!'); window.location.href='sanpham.php';</script>";
    exit;
}

// LOGIC TÁCH THÔNG SỐ VÀ MÔ TẢ
$desc_data = $product['description'];
$parts = explode('---', $desc_data); 
$specs_raw = isset($parts[0]) ? trim($parts[0]) : '';
$content_raw = isset($parts[1]) ? trim($parts[1]) : $desc_data;
$specs_array = explode("\n", $specs_raw);

// 3. XỬ LÝ GỬI BÌNH LUẬN
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
    $user_name = mysqli_real_escape_string($conn, $_POST['user_name']);
    $rating = intval($_POST['rating']);
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    if (!empty($user_name) && !empty($comment)) {
        $sql_insert = "INSERT INTO reviews (product_id, user_name, rating, comment) 
                       VALUES ($id, '$user_name', $rating, '$comment')";
        if (mysqli_query($conn, $sql_insert)) {
            echo "<script>window.location.href='chitiet.php?id=$id';</script>";
            exit;
        }
    }
}

// 4. LẤY DANH SÁCH BÌNH LUẬN
$reviews_sql = "SELECT * FROM reviews WHERE product_id = $id ORDER BY created_at DESC";
$reviews_result = mysqli_query($conn, $reviews_sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?> | TimeHouse</title>
    <link rel="stylesheet" href="style.css" type ="text/css">
    <style>
        /* --- GIỮ NGUYÊN HEADER NHƯ ẢNH BẠN GỬI --- */
        header { background: #fff; }
        .top-header { 
            max-width: 1200px; margin: 0 auto; padding: 20px;
            display: flex; justify-content: space-between; align-items: center;
        }
        .logo { font-size: 28px; font-weight: 800; color: #ff6600; text-decoration: none; text-transform: uppercase; }
        
        .search-box { position: relative; width: 400px; }
        .search-box input { 
            width: 100%; padding: 10px 40px 10px 20px; 
            border: 1px solid #eee; border-radius: 25px; background: #f5f5f5;
        }
        .search-box button { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); border: none; background: none; cursor: pointer; }

        .header-actions { display: flex; align-items: center; gap: 15px; font-size: 14px; }

        /* THANH MENU MÀU CAM TRONG ẢNH */
        nav { background: #ff6600; text-align: center; padding: 12px 0; }
        nav a { 
            color: #fff; text-decoration: none; font-weight: bold; 
            margin: 0 25px; font-size: 15px; text-transform: uppercase;
            transition: 0.3s;
        }
        nav a:hover { opacity: 0.8; }

        /* --- PHẦN CHI TIẾT SẢN PHẨM --- */
        .container-detail { max-width: 1200px; margin: 40px auto; padding: 20px; display: flex; gap: 50px; background: #fff; }
        .product-image { flex: 1.2; text-align: center; }
        .product-image img { max-width: 100%; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        
        .product-info { flex: 0.8; }
        .brand-label { color: #888; text-transform: uppercase; letter-spacing: 2px; font-size: 14px; }
        .product-title { font-size: 32px; margin: 10px 0; color: #333; font-weight: bold; }
        
        .price-detail { font-size: 30px; color: #ff6600; font-weight: bold; margin: 20px 0; }
        .old-price-detail { text-decoration: line-through; color: #bbb; font-size: 20px; margin-right: 15px; font-weight: normal; }
        
        .buy-btn { 
            background: #333; color: #fff; padding: 15px 40px; border: none; 
            cursor: pointer; font-size: 16px; transition: 0.3s; width: 100%; 
            border-radius: 4px; font-weight: bold; text-transform: uppercase;
        }
        .buy-btn:hover { background: #ff6600; }

        .specs-table { width: 100%; border-collapse: collapse; margin-top: 20px; border: 1px solid #eee; }
        .specs-table td { padding: 12px; border: 1px solid #eee; font-size: 14px; }
        .specs-table td:first-child { background: #f9f9f9; width: 40%; font-weight: bold; color: #666; }
        
        .section-title-detail { border-left: 5px solid #ff6600; padding-left: 15px; margin: 30px 0 15px; font-size: 20px; text-transform: uppercase; font-weight: bold; }

        /* PHẦN CHÍNH SÁCH */
        .policy-section { max-width: 1200px; margin: 30px auto; padding: 20px; background: #fafafa; display: flex; gap: 10px; border-radius: 8px; }
        .policy-item { text-align: center; flex: 1; padding: 10px; }
        .policy-item span { font-size: 25px; display: block; margin-bottom: 5px; }
        .policy-item h4 { margin: 5px 0; font-size: 14px; }
        .policy-item p { font-size: 12px; color: #777; margin: 0; }

        /* BÌNH LUẬN */
        .reviews-section { max-width: 1200px; margin: 50px auto; padding: 20px; border-top: 2px solid #eee; }
        .review-form { background: #f9f9f9; padding: 25px; border-radius: 8px; margin-bottom: 30px; }
        .review-form input, .review-form textarea, .review-form select { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        
        .review-item { padding: 20px 0; border-bottom: 1px solid #f1f1f1; }
        .stars { color: #ffb400; }
    </style>
</head>
<body>
    <header>
        <div class="top-header">
            <a href="index.php" class="logo">TIMEHOUSE</a>
            <div class="search-box">
                <input type="text" id="search-input" placeholder="Tìm kiếm đồng hồ...">
                <button onclick="handleSearch()">🔍</button>
            </div>
            <div class="header-actions">
                <a href="giohang.php" style="text-decoration: none; color: #333;">Giỏ hàng (<b id="cart-count" style="color: #ff6600;">0</b>)</a>
                <div id="user-links">
                    <a href="dangnhap.php">Đăng nhập</a> | <a href="dangky.php">Đăng ký</a>
                </div>
            </div>
        </div>
        <nav>
            <a href="index.php">TRANG CHỦ</a>
            <a href="sanpham.php">SẢN PHẨM</a>
            <a href="thuonghieu.php">THƯƠNG HIỆU</a>
            <a href="gioithieu.html">GIỚI THIỆU</a>
            <a href="lienhe.html">LIÊN HỆ</a>
        </nav>
    </header>

    <div class="container-detail">
        <div class="product-image">
            <img src="<?php echo $product['image']; ?>" alt="">
            <h3 class="section-title-detail" style="text-align: left;">Đặc điểm nổi bật</h3>
            <div style="line-height: 1.8; color: #444; text-align: justify; white-space: pre-line;">
                <?php echo $content_raw; ?>
            </div>
        </div>

        <div class="product-info">
            <div class="brand-label"><?php echo $product['brand']; ?></div>
            <h1 class="product-title"><?php echo $product['name']; ?></h1>
            <div class="price-detail">
                <?php if($product['old_price'] > 0): ?>
                    <span class="old-price-detail"><?php echo number_format($product['old_price'], 0, ',', '.'); ?>đ</span>
                <?php endif; ?>
                <?php echo number_format($product['price'], 0, ',', '.'); ?>đ
            </div>

            <h3 style="margin-top: 30px; font-size: 18px; border-bottom: 1px solid #ddd; padding-bottom: 10px;">Thông số kỹ thuật</h3>
            <table class="specs-table">
                <?php 
                foreach($specs_array as $line) {
                    if(strpos($line, ':') !== false) {
                        list($label, $value) = explode(':', $line, 2);
                        echo "<tr><td>$label</td><td>$value</td></tr>";
                    }
                }
                ?>
            </table>

            <div style="margin-top: 30px;">
                <button class="buy-btn" onclick="addToCart(<?php echo $product['id']; ?>)">THÊM VÀO GIỎ HÀNG</button>
            </div>
        </div>
    </div>

    <div class="policy-section">
        <div class="policy-item"><span>🚚</span><h4>Giao hàng</h4><p>Miễn phí toàn quốc</p></div>
        <div class="policy-item"><span>🛡️</span><h4>Bảo hành</h4><p>5 năm chính hãng</p></div>
        <div class="policy-item"><span>🔄</span><h4>Đổi trả</h4><p>7 ngày lỗi 1-1</p></div>
        <div class="policy-item"><span>💎</span><h4>Cam kết</h4><p>100% chính hãng</p></div>
    </div>

    <div class="reviews-section">
        <h3>Đánh giá từ khách hàng</h3>
        <div class="review-form">
            <form method="POST">
                <div style="display: flex; gap: 15px;">
                    <input type="text" name="user_name" placeholder="Tên của bạn..." required>
                    <select name="rating" style="width: 200px;">
                        <option value="5">⭐⭐⭐⭐⭐ Tuyệt vời</option>
                        <option value="4">⭐⭐⭐⭐ Tốt</option>
                        <option value="3">⭐⭐⭐ Bình thường</option>
                        <option value="2">⭐⭐ Kém</option>
                        <option value="1">⭐ Rất tệ</option>
                    </select>
                </div>
                <textarea name="comment" rows="3" placeholder="Viết đánh giá của bạn..." required></textarea>
                <button type="submit" name="submit_review" class="buy-btn" style="width: auto;">Gửi bình luận</button>
            </form>
        </div>

        <div class="review-list">
            <?php if (mysqli_num_rows($reviews_result) > 0): ?>
                <?php while($rev = mysqli_fetch_assoc($reviews_result)): ?>
                    <div class="review-item">
                        <div style="display: flex; justify-content: space-between;">
                            <strong><?php echo htmlspecialchars($rev['user_name']); ?></strong>
                            <div class="stars"><?php echo str_repeat('⭐', $rev['rating']); ?></div>
                        </div>
                        <p style="margin: 10px 0; color: #444;"><?php echo htmlspecialchars($rev['comment']); ?></p>
                        <small style="color: #aaa;"><?php echo date('d/m/Y H:i', strtotime($rev['created_at'])); ?></small>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="color: #999; text-align: center;">Chưa có đánh giá nào.</p>
            <?php endif; ?>
        </div>
    </div>

    <script src="main.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            updateHeaderUser();
            updateCartCount();
        });

        function addToCart(productId) {
            let formData = new FormData();
            formData.append('action', 'add');
            formData.append('product_id', productId);
            fetch('api_cart.php', { method: 'POST', body: formData })
            .then(res => res.json()).then(data => {
                alert(data.message);
                updateCartCount();
            });
        }
    </script>
</body>
</html>