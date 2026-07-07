document.addEventListener('DOMContentLoaded', function() {
    updateHeaderUser();
    updateCartCount();

    // 1. Logic Popup Quảng cáo (30 phút/lần)
    const promoPopup = document.getElementById('promo-popup');
    if (promoPopup) {
        const lastShow = localStorage.getItem('lastPromoTime');
        const currentTime = new Date().getTime();
        const thirtyMinutes = 30 * 60 * 1000;

        if (!lastShow || (currentTime - lastShow > thirtyMinutes)) {
            setTimeout(() => {
                promoPopup.style.display = 'flex';
            }, 1500);
        }
    }

    // 2. Xử lý ô tìm kiếm
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                handleSearch();
            }
        });
    }

    // 3. Tự động lọc khi trang vừa tải xong
    const urlParams = new URLSearchParams(window.location.search);
    const keyword = urlParams.get('tim'); 
    if (keyword && searchInput) {
        searchInput.value = keyword;
        filterProductsLocal(keyword);
    }
});

// --- HÀM ĐÓNG POPUP QUẢNG CÁO ---
function closePromo() {
    const popup = document.getElementById('promo-popup');
    if (popup) {
        popup.style.display = 'none';
        localStorage.setItem('lastPromoTime', new Date().getTime());
    }
}

// --- HÀM ÁP DỤNG MÃ GIẢM GIÁ (Dùng tại giohang.php) ---
function applyCoupon() {
    const couponInput = document.getElementById('coupon-input');
    const message = document.getElementById('coupon-message');
    const discountDisplay = document.getElementById('discount-amount');
    const totalDisplay = document.getElementById('total-money');

    if (!couponInput || !totalDisplay) return;

    const couponCode = couponInput.value.trim().toUpperCase();
    
    // Lấy tổng tiền hiện tại (Xóa dấu chấm và chữ đ)
    let currentTotal = parseInt(totalDisplay.innerText.replace(/\D/g, ''));

    // Kiểm tra mã (Ưu đãi từ Popup)
    if (couponCode === "UTH2026" || couponCode === "NHOM10-UTH") {
        let discount = currentTotal * 0.1; // Giảm 10%
        let newTotal = currentTotal - discount;

        // Cập nhật giao diện
        discountDisplay.innerText = "-" + discount.toLocaleString('vi-VN') + " đ";
        totalDisplay.innerText = newTotal.toLocaleString('vi-VN') + " đ";
        
        message.innerText = "✅ Áp dụng mã thành công! Bạn được giảm 10%.";
        message.style.color = "green";
        
        // Khóa ô nhập sau khi dùng thành công
        couponInput.disabled = true;
        couponInput.style.backgroundColor = "#eee";
    } else {
        message.innerText = "❌ Mã giảm giá không hợp lệ.";
        message.style.color = "red";
    }
}

// --- HÀM LỌC SẢN PHẨM LOCAL ---
function filterProductsLocal(keyword) {
    const term = keyword.toLowerCase().trim();
    const products = document.querySelectorAll('.product');
    
    products.forEach(product => {
        const info = product.getAttribute('data-name') || product.querySelector('.product-name')?.innerText;
        if (info) {
            if (info.toLowerCase().includes(term)) {
                product.style.display = 'flex';
            } else {
                product.style.display = 'none';
            }
        }
    });
}

// --- HÀM XỬ LÝ TÌM KIẾM ---
function handleSearch() {
    const input = document.getElementById('search-input');
    if (!input) return;
    const term = input.value.trim();

    if (window.location.pathname.includes('sanpham.php')) {
        filterProductsLocal(term);
    } else if (term) {
        window.location.href = 'sanpham.php?tim=' + encodeURIComponent(term);
    }
}

// --- QUẢN LÝ NGƯỜI DÙNG & ĐĂNG XUẤT ---
function updateHeaderUser() {
    const userLinksDiv = document.getElementById('user-links');
    if (!userLinksDiv) return;

    const currentUser = JSON.parse(localStorage.getItem('currentUser'));
    if (currentUser) {
        let adminBtn = currentUser.role == 1 ? `<a href="admin/index.php" style="color:#ff6600;margin-right:10px;text-decoration:none;font-weight:bold">⚙️ Quản Trị</a> | ` : '';
        userLinksDiv.innerHTML = `${adminBtn} <span style="margin:0 10px">Chào, <b>${currentUser.username}</b></span> <a href="#" onclick="logout()" style="color:red;text-decoration:none">Đăng xuất</a>`;
    }
}

function logout() {
    if(confirm('Bạn có chắc chắn muốn đăng xuất?')) {
        localStorage.removeItem('currentUser');
        window.location.href = 'index.php';
    }
}

// --- GIỎ HÀNG API ---
function updateCartCount() {
    const countElement = document.getElementById('cart-count');
    if (!countElement) return;

    fetch('api_cart.php', { 
        method: 'POST', 
        body: new URLSearchParams({'action': 'list'}) 
    })
    .then(r => r.json())
    .then(data => {
        let total = Array.isArray(data) ? data.reduce((acc, item) => acc + parseInt(item.quantity), 0) : 0;
        countElement.innerText = total;
    })
    .catch(() => countElement.innerText = 0);
}

function addToCart(id) {
    const currentUser = localStorage.getItem('currentUser');
    if (!currentUser) {
        alert("Bạn phải ĐĂNG NHẬP để mua hàng!");
        window.location.href = 'dangnhap.php';
        return;
    }

    let formData = new FormData();
    formData.append('action', 'add');
    formData.append('product_id', id);

    fetch('api_cart.php', { method: 'POST', body: formData })
    .then(r => r.json())
    .then(data => {
        alert(data.message);
        updateCartCount();
    });
}