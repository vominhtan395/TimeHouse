<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ Hàng | TimeHouse</title>
    <link rel="stylesheet" href="style.css" type="text/css">
    <style>
        /* CSS Coupon giữ nguyên như cũ của bạn */
        .coupon-section { margin: 20px 0; padding: 20px; background: #fff5ed; border: 1px dashed #ff6600; border-radius: 8px; }
        .coupon-input-group { display: flex; gap: 10px; margin-top: 10px; }
        #coupon-input { flex: 1; padding: 12px; border: 1px solid #ddd; border-radius: 4px; text-transform: uppercase; }
        .btn-apply { padding: 0 25px; background: #ff6600; color: #fff; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .discount-row { display: flex; justify-content: space-between; margin: 10px 0; color: #ff6600; font-weight: bold; font-size: 1.1em; }
    </style>
</head>
<body>
<header>
    <div class="top-header">
        <a href="index.php" class="logo">TIMEHOUSE</a>
        <a href="giohang.php" style="text-decoration:none;color:#333;font-weight:bold;">
            Giỏ hàng (<span id="cart-count" style="color:#f60">0</span>)
        </a>
    </div>
</header>

<div class="cart-container">
    <h2>Giỏ Hàng Của Bạn</h2>
    <table id="cart-table">
        <thead><tr><th>Sản phẩm</th><th>Giá</th><th>Số lượng</th><th>Thành tiền</th><th>Xóa</th></tr></thead>
        <tbody id="cart-body"></tbody>
    </table>

    <div class="coupon-section">
        <h4 style="margin:0">Mã giảm giá của bạn</h4>
        <div class="coupon-input-group">
            <input type="text" id="coupon-input" placeholder="Nhập mã UTH2026 hoặc NHOM10-UTH">
            <button class="btn-apply" onclick="applyCoupon()">ÁP DỤNG</button>
        </div>
        <div id="coupon-message" style="margin-top:10px; font-size:14px"></div>
    </div>

    <div style="text-align: right; margin-top: 20px;">
        <div class="discount-row" id="discount-area" style="display:none;">
            <span>Giảm giá:</span>
            <span id="discount-value">0đ</span>
        </div>
        <div class="total-price" id="cart-total" data-value="0" style="font-size: 24px; color: #333;">
            Tổng cộng: 0đ
        </div>
    </div>
    
    <div class="action-buttons" style="margin-top:30px">
        <a href="sanpham.php" class="btn-back" style="text-decoration:none">← Tiếp tục mua sắm</a>
        <button onclick="checkoutPayOS()" id="btn-pay" class="btn-checkout">Thanh toán ngay (Tự động)</button>
    </div>
</div>

<script>
let currentDiscount = 0;

function formatMoney(n) {
    return parseInt(n).toLocaleString('vi-VN') + 'đ';
}

function loadCart() {
    let formData = new FormData();
    formData.append('action','list');
    
    fetch('api_cart.php', {method:'POST', body:formData})
    .then(res => res.json())
    .then(data => {
        const tbody = document.getElementById('cart-body');
        tbody.innerHTML = '';
        if (data.status === 'error') {
            tbody.innerHTML = `<tr><td colspan="5" style="text-align:center;padding:30px;color:red">${data.message}</td></tr>`;
            return;
        }

        let total = 0;
        let count = 0;

        if (!data || data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" style="text-align:center;padding:30px">Giỏ hàng trống!</td></tr>';
        } else {
            data.forEach(item => {
                let price = parseFloat(item.price); 
                let quantity = parseInt(item.quantity);
                let itemTotal = price * quantity;
                total += itemTotal;
                count += quantity;
                
                tbody.innerHTML += `
                <tr>
                    <td><img src="${item.image}" class="cart-img" onerror="this.src='https://via.placeholder.com/60'"> <b>${item.name}</b></td>
                    <td>${formatMoney(price)}</td>
                    <td>
                        <button class="qty-btn" onclick="updateQty(${item.id}, -1)">-</button>
                        <span style="margin:0 10px">${quantity}</span>
                        <button class="qty-btn" onclick="updateQty(${item.id}, 1)">+</button>
                    </td>
                    <td style="color:red;font-weight:bold">${formatMoney(itemTotal)}</td>
                    <td><button class="btn-remove" onclick="removeItem(${item.id})">✕</button></td>
                </tr>`;
            });
        }
        
        let finalTotal = total - currentDiscount;
        if(finalTotal < 0) finalTotal = 0;

        document.getElementById('cart-total').innerText = `Tổng cộng: ${formatMoney(finalTotal)}`;
        document.getElementById('cart-total').dataset.value = finalTotal; 
        document.getElementById('cart-count').innerText = count;
        
        if (currentDiscount > 0) {
            document.getElementById('discount-area').style.display = 'flex';
            document.getElementById('discount-value').innerText = `-${formatMoney(currentDiscount)}`;
        } else {
            document.getElementById('discount-area').style.display = 'none';
        }
    });
}

function applyCoupon() {
    const code = document.getElementById('coupon-input').value.trim().toUpperCase();
    const msg = document.getElementById('coupon-message');
    // Lấy tổng tiền gốc chưa giảm
    const totalOriginal = parseInt(document.getElementById('cart-total').dataset.value) + currentDiscount;

    if (code === "UTH2026" || code === "NHOM10-UTH") {
        currentDiscount = totalOriginal * 0.1;
        msg.innerHTML = "✅ Áp dụng mã thành công! Bạn được giảm 10%.";
        msg.style.color = "green";
        document.getElementById('coupon-input').readOnly = true;
        loadCart();
    } else {
        msg.innerHTML = "❌ Mã không hợp lệ.";
        msg.style.color = "red";
    }
}

// HÀM THANH TOÁN CHỐT HẠ
function checkoutPayOS() {
    let finalTotal = document.getElementById('cart-total').dataset.value;
    if (parseInt(finalTotal) <= 0) return alert('Giỏ hàng trống hoặc không hợp lệ!');

    const btn = document.getElementById('btn-pay');
    btn.innerText = "Đang xử lý...";
    btn.disabled = true;

    let payData = new FormData();
    payData.append('amount', finalTotal);

    fetch('create_payos_link.php', { method: 'POST', body: payData })
    .then(res => res.json())
    .then(data => {
        if(data.checkoutUrl) {
            // Chuyển hướng sang trang thanh toán VietQR của PayOS
            window.location.href = data.checkoutUrl;
        } else {
            alert("Lỗi: " + (data.error || "Không thể tạo link thanh toán"));
            btn.innerText = "Thanh toán ngay";
            btn.disabled = false;
        }
    })
    .catch(err => {
        console.error(err);
        alert("Có lỗi xảy ra khi kết nối server!");
        btn.innerText = "Thanh toán ngay";
        btn.disabled = false;
    });
}

function updateQty(id, change){
    let form = new FormData();
    form.append('action', 'update');
    form.append('cart_id', id);
    form.append('change', change);
    fetch('api_cart.php', {method:'POST', body:form}).then(r => r.json()).then(() => loadCart());
}

function removeItem(id){
    if(confirm('Bạn có muốn xóa sản phẩm này khỏi giỏ hàng?')){
        let form = new FormData();
        form.append('action', 'remove');
        form.append('acart_id', id); 
        fetch('api_cart.php', {method:'POST', body:form}).then(r => r.json()).then(() => loadCart());
    }
}

loadCart();
</script>
</body>
</html>