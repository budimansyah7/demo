<?php
session_start();
require_once 'koneksi.php';

// Reset session jika perlu
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Ambil data menu
$query = "SELECT * FROM menu ORDER BY kategori, nama_menu";
$result = mysqli_query($conn, $query);
$menus = [];
while ($row = mysqli_fetch_assoc($result)) {
    $menus[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kasir Ayam Geprek</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 20px;
        }
        
        .menu-section {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .cart-section {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            height: fit-content;
            position: sticky;
            top: 20px;
        }
        
        h2 {
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .menu-item {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .menu-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .menu-price {
            color: #667eea;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .menu-category {
            color: #999;
            font-size: 12px;
        }
        
        .cart-items {
            max-height: 400px;
            overflow-y: auto;
            margin-bottom: 20px;
        }
        
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .cart-item-info {
            flex: 1;
        }
        
        .cart-item-name {
            font-weight: bold;
        }
        
        .cart-item-price {
            font-size: 12px;
            color: #666;
        }
        
        .cart-item-qty {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .qty-btn {
            background: #667eea;
            color: white;
            border: none;
            width: 25px;
            height: 25px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .qty-btn:hover {
            background: #764ba2;
        }
        
        .cart-item-total {
            font-weight: bold;
            color: #667eea;
            margin-left: 15px;
            min-width: 80px;
            text-align: right;
        }
        
        .delete-item {
            background: #dc3545;
            color: white;
            border: none;
            width: 25px;
            height: 25px;
            border-radius: 5px;
            cursor: pointer;
            margin-left: 10px;
        }
        
        .cart-total {
            border-top: 2px solid #e0e0e0;
            padding-top: 15px;
            margin-top: 15px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 18px;
            margin-bottom: 10px;
        }
        
        .grand-total {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
        }
        
        .payment-section {
            margin-top: 20px;
        }
        
        .payment-input {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        
        .btn-pay, .btn-reset {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-bottom: 10px;
        }
        
        .btn-pay {
            background: #28a745;
            color: white;
        }
        
        .btn-pay:hover {
            background: #218838;
        }
        
        .btn-reset {
            background: #dc3545;
            color: white;
        }
        
        .btn-reset:hover {
            background: #c82333;
        }
        
        .alert {
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        @media (max-width: 768px) {
            .container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="menu-section">
            <h2>🍗 AYAM GEPREK KALISAT</h2>
            <div class="menu-grid">
                <?php foreach ($menus as $menu): ?>
                <div class="menu-item" onclick="addToCart(<?= $menu['id'] ?>, '<?= $menu['nama_menu'] ?>', <?= $menu['harga'] ?>)">
                    <div class="menu-name"><?= htmlspecialchars($menu['nama_menu']) ?></div>
                    <div class="menu-price">Rp <?= number_format($menu['harga'], 0, ',', '.') ?></div>
                    <div class="menu-category"><?= htmlspecialchars($menu['kategori']) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="cart-section">
            <h2>🛒 Keranjang Belanja</h2>
            <div id="cartItems" class="cart-items">
                <!-- Cart items akan diisi dengan JavaScript -->
            </div>
            <div class="cart-total">
                <div class="total-row">
                    <span>Total:</span>
                    <span id="totalAmount" class="grand-total">Rp 0</span>
                </div>
            </div>
            <div class="payment-section">
                <input type="number" id="paymentAmount" class="payment-input" placeholder="Jumlah Uang Dibayar" step="5000">
                <div id="changeAmount" style="margin-bottom: 10px; font-size: 14px;"></div>
                <button class="btn-pay" onclick="processPayment()">💳 Bayar</button>
                <button class="btn-reset" onclick="resetCart()">🗑️ Reset Keranjang</button>
            </div>
        </div>
    </div>
    
    <script>
        let cart = <?= json_encode($_SESSION['cart']) ?>;
        
        function updateCartDisplay() {
            const cartItemsDiv = document.getElementById('cartItems');
            const totalAmountSpan = document.getElementById('totalAmount');
            
            if (cart.length === 0) {
                cartItemsDiv.innerHTML = '<p style="text-align: center; color: #999;">Keranjang kosong</p>';
                totalAmountSpan.innerText = 'Rp 0';
                return;
            }
            
            let html = '';
            let total = 0;
            
            cart.forEach((item, index) => {
                const subtotal = item.price * item.quantity;
                total += subtotal;
                html += `
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <div class="cart-item-name">${item.name}</div>
                            <div class="cart-item-price">Rp ${formatNumber(item.price)}</div>
                        </div>
                        <div class="cart-item-qty">
                            <button class="qty-btn" onclick="updateQuantity(${index}, -1)">-</button>
                            <span>${item.quantity}</span>
                            <button class="qty-btn" onclick="updateQuantity(${index}, 1)">+</button>
                        </div>
                        <div class="cart-item-total">Rp ${formatNumber(subtotal)}</div>
                        <button class="delete-item" onclick="removeItem(${index})">×</button>
                    </div>
                `;
            });
            
            cartItemsDiv.innerHTML = html;
            totalAmountSpan.innerText = `Rp ${formatNumber(total)}`;
            updateChangeAmount();
        }
        
        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
        
        function addToCart(id, name, price) {
            const existingItem = cart.find(item => item.id === id);
            
            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({
                    id: id,
                    name: name,
                    price: price,
                    quantity: 1
                });
            }
            
            updateCartDisplay();
            saveCart();
        }
        
        function updateQuantity(index, change) {
            const newQuantity = cart[index].quantity + change;
            
            if (newQuantity <= 0) {
                cart.splice(index, 1);
            } else {
                cart[index].quantity = newQuantity;
            }
            
            updateCartDisplay();
            saveCart();
        }
        
        function removeItem(index) {
            cart.splice(index, 1);
            updateCartDisplay();
            saveCart();
        }
        
        function resetCart() {
            if (confirm('Apakah Anda yakin ingin mereset keranjang?')) {
                cart = [];
                updateCartDisplay();
                saveCart();
                document.getElementById('paymentAmount').value = '';
                document.getElementById('changeAmount').innerHTML = '';
            }
        }
        
        function updateChangeAmount() {
            const total = getTotalAmount();
            const payment = parseInt(document.getElementById('paymentAmount').value) || 0;
            const change = payment - total;
            
            const changeDiv = document.getElementById('changeAmount');
            if (payment > 0) {
                if (change >= 0) {
                    changeDiv.innerHTML = `<span style="color: green;">Kembalian: Rp ${formatNumber(change)}</span>`;
                } else {
                    changeDiv.innerHTML = `<span style="color: red;">Kurang: Rp ${formatNumber(Math.abs(change))}</span>`;
                }
            } else {
                changeDiv.innerHTML = '';
            }
        }
        
        function getTotalAmount() {
            return cart.reduce((total, item) => total + (item.price * item.quantity), 0);
        }
        
        function processPayment() {
            if (cart.length === 0) {
                alert('Keranjang masih kosong!');
                return;
            }
            
            const total = getTotalAmount();
            const payment = parseInt(document.getElementById('paymentAmount').value);
            
            if (!payment || payment < total) {
                alert('Uang yang dibayarkan kurang!');
                return;
            }
            
            const change = payment - total;
            
            // Kirim data ke server
            fetch('process_payment.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    cart: cart,
                    total: total,
                    payment: payment,
                    change: change
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(`Pembayaran berhasil!\nTotal: Rp ${formatNumber(total)}\nBayar: Rp ${formatNumber(payment)}\nKembali: Rp ${formatNumber(change)}`);
                    
                    // Cetak struk
                    printReceipt(data.invoice, cart, total, payment, change);
                    
                    // Reset cart
                    cart = [];
                    updateCartDisplay();
                    document.getElementById('paymentAmount').value = '';
                } else {
                    alert('Terjadi kesalahan: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat memproses pembayaran');
            });
        }
        
        function printReceipt(invoice, cart, total, payment, change) {
            let receiptHtml = `
                <div style="font-family: monospace; text-align: center; padding: 20px;">
                    <h3>Ayam Geprek Mantap</h3>
                    <p>Jl. Kuliner No. 123</p>
                    <p>Telp: 0812-3456-7890</p>
                    <p>========================</p>
                    <p>No. Invoice: ${invoice}</p>
                    <p>Tanggal: ${new Date().toLocaleString()}</p>
                    <p>========================</p>
            `;
            
            cart.forEach(item => {
                receiptHtml += `
                    <p>${item.name} x${item.quantity}</p>
                    <p style="text-align: right;">Rp ${formatNumber(item.price * item.quantity)}</p>
                `;
            });
            
            receiptHtml += `
                    <p>========================</p>
                    <p>Total: Rp ${formatNumber(total)}</p>
                    <p>Bayar: Rp ${formatNumber(payment)}</p>
                    <p>Kembali: Rp ${formatNumber(change)}</p>
                    <p>========================</p>
                    <p>Terima kasih!</p>
                    <p>Selamat menikmati!</p>
                </div>
            `;
            
            const printWindow = window.open('', '_blank');
            printWindow.document.write(receiptHtml);
            printWindow.document.close();
            printWindow.print();
        }
        
        function saveCart() {
            fetch('save_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ cart: cart })
            });
        }
        
        document.getElementById('paymentAmount').addEventListener('input', updateChangeAmount);
        
        // Initial display
        updateCartDisplay();
    </script>
</body>
</html>