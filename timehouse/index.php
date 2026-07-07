<?php
session_start(); // Phải có dòng này ở đầu file để làm việc với Session

if (isset($_GET['status']) && $_GET['status'] == 'PAID') {
    // 1. Xóa sạch giỏ hàng vì khách đã trả tiền xong rồi
    unset($_SESSION['cart']); 
    
    // 2. Hiện thông báo cho khách
    echo "<script>alert('Thanh toán thành công! Giỏ hàng đã được làm mới.');</script>";
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang Chủ | TIMEHOUSE</title>
    <link rel="stylesheet" href="style.css" type="text/css">
    <style>
        /* CSS DÀNH RIÊNG CHO POPUP QUẢNG CÁO */
        .promo-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.85);
            z-index: 10000;
            justify-content: center;
            align-items: center;
        }
        .promo-content {
            background: #fff;
            width: 400px;
            max-width: 90%;
            border-radius: 15px;
            position: relative;
            text-align: center;
            overflow: hidden;
            animation: bounceIn 0.5s ease;
        }
        .promo-img { width: 100%; display: block; }
        .promo-body { padding: 25px; }
        .promo-body h2 { color: #ff6600; margin: 0 0 10px; }
        .coupon-code {
            background: #fdf0e6;
            border: 2px dashed #ff6600;
            padding: 10px;
            margin: 15px 0;
            font-weight: bold;
        }
        .coupon-code span { color: #ff6600; font-size: 20px; }
        .promo-btn {
            display: block;
            background: #ff6600;
            color: #fff;
            padding: 12px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .promo-close {
            position: absolute;
            top: 10px; right: 15px;
            font-size: 30px;
            color: #fff;
            cursor: pointer;
            z-index: 10001;
            text-shadow: 0 0 5px rgba(0,0,0,0.5);
        }
        @keyframes bounceIn {
            0% { transform: scale(0.5); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
    </style>
</head>
<body>
    <div id="promo-popup" class="promo-overlay">
        <div class="promo-content">
            <span class="promo-close" onclick="closePromo()">&times;</span>
            <img src="img/rolex3.jpg" alt="Siêu Sale" class="promo-img">
            <div class="promo-body">
                <h2>🔥 ƯU ĐÃI ĐẶC BIỆT 🔥</h2>
                <p>Chào mừng bạn đến với <b>TimeHouse</b>!</p>
                <div class="coupon-code">
                    Mã: <span>UTH2026</span>
                </div>
                <p style="font-size: 14px; color: #666;">Giảm ngay 10% cho đơn hàng đầu tiên</p>
                <a href="sanpham.php" class="promo-btn">SĂN DEAL NGAY</a>
            </div>
        </div>
    </div>

    <header>
        <div class="top-header">
            <a href="index.php" class="logo">TIMEHOUSE</a>
            <div class="search-box">
                <input type="text" id="search-input" placeholder="Tìm kiếm đồng hồ...">
                <button onclick="handleSearch()" style="border:none; background:none; cursor:pointer;">🔍</button>
            </div>
            <div class="header-actions" style="display: flex; align-items: center; gap: 15px;">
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

    <div class="banner">
        <h1>ĐỒNG HỒ CHÍNH HÃNG</h1>
        <p>Đẳng cấp thời gian - Tinh hoa công nghệ</p>
        <a href="sanpham.php" class="btn">MUA NGAY</a>
    </div>

    <section class="categories">
        <h2 class="section-title">DANH MỤC NỔI BẬT</h2>
        <div class="category-list">
            <div class="category" onclick="window.location.href='sanpham.php?brand=Rolex'">
                <img src="img/rolex1.jpg" alt="Rolex"><div class="category-name">ROLEX</div>
            </div>
            <div class="category" onclick="window.location.href='sanpham.php?brand=Omega'">
                <img src="img/omega1.jpg" alt="Omega"><div class="category-name">OMEGA</div>
            </div>
            <div class="category" onclick="window.location.href='sanpham.php?brand=Casio'">
                <img src="img/casio1.jpg" alt="Casio"><div class="category-name">CASIO</div>
            </div>
            <div class="category" onclick="window.location.href='sanpham.php?brand=Seiko'">
                <img src="img/seiko1.jpg" alt="Seiko"><div class="category-name">SEIKO</div>
            </div>
        </div>
    </section>

    <section class="products-section">
        <h2 class="section-title">SẢN PHẨM BÁN CHẠY</h2>
        <div class="product-list">
            <div class="product">
                <div class="product-img-box"><img src="img/rolex1.jpg"></div>
                <div class="product-info">
                    <div class="product-name">Rolex Submariner No‑Date</div>
                    <span class="price">13.000.000 đ</span>
                    <div style="display: flex; gap: 5px; margin-top: 10px;">
                        <button class="order-btn" style="flex: 1;" onclick="addToCart(1)">THÊM VÀO GIỎ</button>
                        <a href="chitiet.php?id=1" style="text-decoration:none; padding: 10px; background:#eee; border-radius:4px; color:#333;">👁️</a>
                    </div>
                </div>
            </div>
            <div class="product">
                <div class="product-img-box"><img src="img/casio1.jpg"></div>
                <div class="product-info">
                    <div class="product-name">Casio G‑Shock Classic</div>
                    <span class="price">3.500.000 đ</span>
                    <div style="display: flex; gap: 5px; margin-top: 10px;">
                        <button class="order-btn" style="flex: 1;" onclick="addToCart(6)">THÊM VÀO GIỎ</button>
                        <a href="chitiet.php?id=6" style="text-decoration:none; padding: 10px; background:#eee; border-radius:4px; color:#333;">👁️</a>
                    </div>
                </div>
            </div>
            <div class="product">
                <div class="product-img-box"><img src="img/omega1.jpg"></div>
                <div class="product-info">
                    <div class="product-name">Omega Seamaster Diver 300M</div>
                    <span class="price">12.500.000 đ</span>
                    <div style="display: flex; gap: 5px; margin-top: 10px;">
                        <button class="order-btn" style="flex: 1;" onclick="addToCart(11)">THÊM VÀO GIỎ</button>
                        <a href="chitiet.php?id=11" style="text-decoration:none; padding: 10px; background:#eee; border-radius:4px; color:#333;">👁️</a>
                    </div>
                </div>
            </div>
            <div class="product">
                <div class="product-img-box"><img src="img/citizen1.jpg"></div>
                <div class="product-info">
                    <div class="product-name">Citizen Eco‑Drive BM7256</div>
                    <span class="price">6.800.000 đ</span>
                    <div style="display: flex; gap: 5px; margin-top: 10px;">
                        <button class="order-btn" style="flex: 1;" onclick="addToCart(20)">THÊM VÀO GIỎ</button>
                        <a href="chitiet.php?id=20" style="text-decoration:none; padding: 10px; background:#eee; border-radius:4px; color:#333;">👁️</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-content">
            <div class="footer-column">
                <h3>VỀ CHÚNG TÔI</h3>
                <ul>
                    <li><a href="gioithieu.html">Giới thiệu</a></li>
                    <li><a href="lienhe.html">Hệ thống cửa hàng</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>CHÍNH SÁCH</h3>
                <ul>
                    <li><a href="lienhe.html">Chính sách bảo hành</a></li>
                    <li><a href="lienhe.html">Chính sách bảo mật</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>HỖ TRỢ KHÁCH HÀNG</h3>
                <ul>
                    <li><a href="lienhe.html">Liên hệ</a></li>
                    <li><a href="giohang.php">Phương thức thanh toán</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>THÔNG TIN LIÊN HỆ</h3>
                <ul>
                    <li>Địa chỉ: Nhóm 10 Lập trình Web - Trường UTH</li>
                    <li>Hotline: 1900 000 </li>
                    <li>Email: infor@timehouse.vn</li>
                    <li>Giờ làm việc: 8:00 - 22:00</li>
                </ul>
            </div>
        </div>
    </footer>

    <script>
        // JS ĐIỀU KHIỂN QUẢNG CÁO
        window.addEventListener('load', function() {
            setTimeout(function() {
                document.getElementById('promo-popup').style.display = 'flex';
            }, 1000); // Hiện sau 1 giây
        });

        function closePromo() {
            document.getElementById('promo-popup').style.display = 'none';
        }

        // Đóng khi click ngoài vùng quảng cáo
        window.onclick = function(event) {
            let popup = document.getElementById('promo-popup');
            if (event.target == popup) {
                popup.style.display = "none";
            }
        }
    </script>
    <script src="main.js"></script>
</body>
</html>