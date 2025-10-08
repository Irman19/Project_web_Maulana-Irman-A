<?php
session_start();
include "koneksi.php";

// Check if cart is empty
if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}

// Handle form submission
if (isset($_POST['place_order'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $no_telepon = mysqli_real_escape_string($koneksi, $_POST['no_telepon']);
    $email = mysqli_real_escape_string($koneksi, $_POST['email']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $metode_pembayaran = mysqli_real_escape_string($koneksi, $_POST['metode_pembayaran']);
    
    // Insert into tb_pelanggan
    $sql_pelanggan = "INSERT INTO tb_pelanggan (nama, no_telepon, email, alamat) 
                      VALUES ('$nama', '$no_telepon', '$email', '$alamat')";
    
    if (mysqli_query($koneksi, $sql_pelanggan)) {
        $id_pelanggan = mysqli_insert_id($koneksi);
        
        // Insert into tb_orders
        $tanggal = date('Y-m-d H:i:s');
        $sql_order = "INSERT INTO tb_orders (id_pelanggan, tanggal, total_harga, metode_pembayaran) 
                      VALUES ('$id_pelanggan', NOW(), '$total', '$metode_pembayaran')";
        
        if (mysqli_query($koneksi, $sql_order)) {
            $id_order = mysqli_insert_id($koneksi);
            
            // Insert order details
            foreach ($_SESSION['cart'] as $product_id => $item) {
                $jumlah = $item['quantity'];
                $subtotal = $item['price'] * $item['quantity'];
                
                $sql_detail = "INSERT INTO tb_detail_transaksi (id_transaksi, id_produk, jumlah, subtotal) 
                              VALUES ('$id_order', '$product_id', '$jumlah', '$subtotal')";
                mysqli_query($koneksi, $sql_detail);
                
                // Update stock
                $sql_update_stock = "UPDATE tb_produk SET stok = stok - $jumlah WHERE id_produk = $product_id";
                mysqli_query($koneksi, $sql_update_stock);
            }
            
            // Clear cart and redirect to invoice
            $_SESSION['cart'] = array();
            header("Location: invoice.php?order_id=$id_order");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="assets/img/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <title>Checkout - StarCoffee</title>
    <style>
        .checkout-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            margin-top: 100px;
        }
        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            margin-top: 2rem;
        }
        .checkout-form {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #8B4513;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        .order-summary {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            height: fit-content;
        }
        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }
        .summary-total {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0;
            font-size: 1.2rem;
            font-weight: bold;
            color: #8B4513;
            border-top: 2px solid #8B4513;
            margin-top: 1rem;
        }
        .btn-submit {
            width: 100%;
            padding: 1rem;
            background-color: #8B4513;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            margin-top: 1rem;
        }
        .btn-submit:hover {
            background-color: #6d3410;
        }
        @media (max-width: 768px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header class="header" id="header">
        <nav class="nav container">
            <a href="index.php" class="nav__logo">STARCOFFEE</a>
            <div class="nav__menu">
                <ul class="nav__list">
                    <li><a href="index.php#home" class="nav__link">HOME</a></li>
                    <li><a href="index.php#popular" class="nav__link">POPULAR</a></li>
                    <li><a href="index.php#about" class="nav__link">ABOUT US</a></li>
                    <li><a href="index.php#products" class="nav__link">PRODUCTS</a></li>
                    <li><a href="index.php#contact" class="nav__link">CONTACT</a></li>
                    <li><a href="cart.php" class="nav__link">CART (<?php echo count($_SESSION['cart']); ?>)</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="main">
        <div class="checkout-container">
            <h1 class="section__title">CHECKOUT</h1>

            <div class="checkout-grid">
                <div class="checkout-form">
                    <h3 style="margin-bottom: 1.5rem; color: #8B4513;">Billing Information</h3>
                    <form method="POST">
                        <div class="form-group">
                            <label for="nama">Full Name *</label>
                            <input type="text" id="nama" name="nama" required>
                        </div>

                        <div class="form-group">
                            <label for="no_telepon">Phone Number *</label>
                            <input type="tel" id="no_telepon" name="no_telepon" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="alamat">Delivery Address *</label>
                            <textarea id="alamat" name="alamat" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="metode_pembayaran">Payment Method *</label>
                            <select id="metode_pembayaran" name="metode_pembayaran" required>
                                <option value="">Select Payment Method</option>
                                <option value="Cash on Delivery">Cash on Delivery (COD)</option>
                                <option value="Credit Card">Credit Card</option>
                                <option value="Debit Card">Debit Card</option>
                                <option value="Bank Transfer">Bank Transfer</option>
                                <option value="E-Wallet">E-Wallet</option>
                            </select>
                        </div>

                        <button type="submit" name="place_order" class="btn-submit">
                            <i class="ri-check-line"></i> Place Order
                        </button>
                    </form>
                </div>

                <div class="order-summary">
                    <h3 style="margin-bottom: 1.5rem; color: #8B4513;">Order Summary</h3>
                    
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                        <div class="summary-item">
                            <div>
                                <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                <br>
                                <small>Qty: <?php echo $item['quantity']; ?> × <?php echo format_rupiah($item['price'], ); ?></small>
                            </div>
                            <div>
                                <strong><?php echo format_rupiah($item['price'] * $item['quantity'], ); ?></strong>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <div class="summary-total">
                        <span>Total Amount:</span>
                        <span><?php echo format_rupiah($total); ?></span>
                    </div>

                    <div style="margin-top: 1.5rem; padding: 1rem; background: #f8f9fa; border-radius: 5px;">
                        <p style="margin: 0; font-size: 0.9rem; color: #666;">
                            <i class="ri-information-line"></i> 
                            Your order will be processed after confirmation. Delivery time: 30-45 minutes.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <span class="footer__copy">
            &#169; All Rights Reserved By StarCoffee
        </span>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>