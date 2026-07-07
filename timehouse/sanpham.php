<?php 
include 'db.php'; 
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tất Cả Sản Phẩm | TimeHouse</title>
    <link rel="stylesheet" href="style.css" type="text/css">
    <style>
        /* GIỮ NGUYÊN CSS CỦA BẠN */
        .product-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 25px;
            padding: 20px;
        }
        .product {
            border: 1px solid #eee;
            transition: transform 0.3s, box-shadow 0.3s;
            background: #fff;
            padding: 10px;
            border-radius: 8px;
            position: relative;
        }
        .product:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .product-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }
        .product-img-box {
            position: relative;
            height: 250px;
            overflow: hidden;
            border-radius: 5px;
        }
        .product-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: opacity 0.5s ease;
        }
        .img-hover {
            position: absolute;
            top: 0;
            left: 0;
            opacity: 0;
        }
        .product:hover .img-hover {
            opacity: 1;
        }
        .product:hover .img-main {
            opacity: 0;
        }
        .info {
            padding: 15px 5px;
            text-align: center;
        }
        .brand { color: #888; font-size: 12px; text-transform: uppercase; }
        .name { font-weight: bold; margin: 5px 0; height: 40px; overflow: hidden; }
        .price { color: #ff6600; font-weight: bold; }
        .old-price {
            text-decoration: line-through;
            color: #bbb;
            font-weight: normal;
            font-size: 0.9em;
            margin-right: 8px;
        }
        .order-btn {
            width: 100%;
            padding: 10px;
            background: #333;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 4px;
            transition: 0.3s;
        }
        .order-btn:hover { background: #ff6600; }

        /* CSS BỔ SUNG CHO CỤC LỌC THƯƠNG HIỆU */
        .filter-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .filter-title { font-weight: bold; color: #333; font-size: 14px; text-transform: uppercase; }
        .filter-tags { display: flex; gap: 10px; flex-wrap: wrap; }
        .filter-tag {
            padding: 8px 18px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 20px;
            cursor: pointer;
            font-size: 13px;
            transition: 0.3s;
        }
        .filter-tag:hover, .filter-tag.active {
            background: #ff6600;
            color: #fff;
            border-color: #ff6600;
        }
    </style>
</head>
<body>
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

    <div class="container">
        <h2 style="text-align: center; margin: 40px 0;">TẤT CẢ SẢN PHẨM</h2>

        <div class="filter-container">
            <div class="filter-title">Thương hiệu:</div>
            <div class="filter-tags">
                <div class="filter-tag active" onclick="filterByBrand('all', this)">Tất cả</div>
                <div class="filter-tag" onclick="filterByBrand('Rolex', this)">Rolex</div>
                <div class="filter-tag" onclick="filterByBrand('Omega', this)">Omega</div>
                <div class="filter-tag" onclick="filterByBrand('Casio', this)">Casio</div>
                <div class="filter-tag" onclick="filterByBrand('Seiko', this)">Seiko</div>
                <div class="filter-tag" onclick="filterByBrand('Citizen', this)">Citizen</div>
            </div>
        </div>
       
        <div class="product-list">
            <?php
            $sql = "SELECT * FROM products";
            $result = mysqli_query($conn, $sql);
           
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) {
                    $searchKey = $row['brand'] . " " . $row['name'];
            ?>
                <div class="product" 
                     data-name="<?php echo htmlspecialchars($searchKey); ?>" 
                     data-brand="<?php echo $row['brand']; ?>">
                   
                    <a href="chitiet.php?id=<?php echo $row['id']; ?>" class="product-link">
                        <div class="product-img-box">
                            <img src="<?php echo $row['image']; ?>" class="img-main" alt="<?php echo $row['name']; ?>">
                            <img src="<?php echo !empty($row['image2']) ? $row['image2'] : $row['image']; ?>" class="img-hover" alt="<?php echo $row['name']; ?>">
                        </div>
                       
                        <div class="info">
                            <div class="brand"><?php echo $row['brand']; ?></div>
                            <div class="name"><?php echo $row['name']; ?></div>
                            <div class="price">
                                <?php if(isset($row['old_price']) && $row['old_price'] > 0): ?>
                                    <span class="old-price"><?php echo number_format($row['old_price'], 0, ',', '.'); ?>đ</span>
                                <?php endif; ?>
                                <?php echo number_format($row['price'], 0, ',', '.'); ?>đ
                            </div>
                        </div>
                    </a>

                    <button class="order-btn" onclick="addToCart(<?php echo $row['id']; ?>)">
                        THÊM VÀO GIỎ
                    </button>
                </div>
            <?php
                }
            } else {
                echo "<p style='text-align:center; width:100%'>Chưa có dữ liệu sản phẩm.</p>";
            }
            ?>
        </div>
    </div>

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
                    <li>Địa chỉ: Nhóm 10 - Lập trình Web - UTH</li>
                    <li>Hotline: 1900 000</li>
                    <li>Email: info@timehouse.vn</li>
                </ul>
            </div>
        </div>
    </footer>

    <script>
        // GIỮ NGUYÊN HÀM CỦA BẠN
        function addToCart(productId) {
            let formData = new FormData();
            formData.append('action', 'add');
            formData.append('product_id', productId);

            fetch('api_cart.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'error') {
                    alert(data.message);
                    window.location.href = 'dangnhap.php';
                } else {
                    alert(data.message);
                    if(typeof updateCartCount === 'function') updateCartCount();
                }
            })
            .catch(error => console.error('Error:', error));
        }

        // GIỮ NGUYÊN HÀM CỦA BẠN
        function handleSearch() {
            let input = document.getElementById('search-input').value.toLowerCase();
            let products = document.querySelectorAll('.product');
           
            products.forEach(product => {
                let name = product.getAttribute('data-name').toLowerCase();
                if(name.includes(input)) {
                    product.style.display = "block";
                } else {
                    product.style.display = "none";
                }
            });
        }

        // HÀM LỌC THƯƠNG HIỆU (MỚI)
        function filterByBrand(brand, element) {
            // Đổi trạng thái nút active
            document.querySelectorAll('.filter-tag').forEach(tag => tag.classList.remove('active'));
            element.classList.add('active');

            let products = document.querySelectorAll('.product');
            products.forEach(product => {
                let pBrand = product.getAttribute('data-brand');
                if (brand === 'all' || pBrand === brand) {
                    product.style.display = "block";
                } else {
                    product.style.display = "none";
                }
            });
            // Xóa ô search khi lọc brand
            document.getElementById('search-input').value = "";
        }

        // ĐẢM BẢO HEADER LUÔN CẬP NHẬT KHI VÀO TRANG
        document.addEventListener('DOMContentLoaded', function() {
            if(typeof updateHeaderUser === 'function') updateHeaderUser();
            if(typeof updateCartCount === 'function') updateCartCount();
            
            // Xử lý nếu từ trang chủ bấm vào logo thương hiệu (?brand=Rolex)
            const urlParams = new URLSearchParams(window.location.search);
            const brandParam = urlParams.get('brand');
            if (brandParam) {
                const tags = document.querySelectorAll('.filter-tag');
                tags.forEach(tag => {
                    if (tag.innerText.trim() === brandParam) {
                        filterByBrand(brandParam, tag);
                    }
                });
            }
        });
    </script>
   
    <script src="main.js?v=<?php echo time(); ?>"></script>
</body>
</html>