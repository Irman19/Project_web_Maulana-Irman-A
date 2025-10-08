<?php
session_start();
include "koneksi.php";

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Handle add to cart
if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    
    // Get product details
    $sql = "SELECT * FROM tb_produk WHERE id_produk = $product_id";
    $result = mysqli_query($koneksi, $sql);
    $product = mysqli_fetch_assoc($result);
    
    if ($product) {
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id]['quantity']++;
        } else {
            $_SESSION['cart'][$product_id] = array(
                'id' => $product['id_produk'],
                'name' => $product['nama_produk'],
                'price' => $product['harga'],
                'quantity' => 1
            );
        }
    }
    header("Location: cart.php");
    exit();
}

// Handle remove from cart
if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    $product_id = intval($_GET['id']);
    unset($_SESSION['cart'][$product_id]);
    header("Location: cart.php");
    exit();
}

// Handle update quantity
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $product_id => $quantity) {
        $quantity = intval($quantity);
        if ($quantity > 0) {
            $_SESSION['cart'][$product_id]['quantity'] = $quantity;
        } else {
            unset($_SESSION['cart'][$product_id]);
        }
    }
    header("Location: cart.php");
    exit();
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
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
    <title>Shopping Cart - StarCoffee</title>
    <style>
        .cart-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            margin-top: 100px;
        }
        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .cart-table th,
        .cart-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        .cart-table th {
            background-color: #8B4513;
            color: white;
            font-weight: 600;
        }
        .quantity-input {
            width: 60px;
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-align: center;
        }
        .cart-total {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            text-align: right;
        }
        .empty-cart {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .btn-remove {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        .btn-remove:hover {
            background-color: #c82333;
        }
        .checkout-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 2rem;
        }
        .btn-checkout {
            display: inline-block;
            background-color: #28a745;
            color: white !important;
            padding: 1rem 2rem;
            border-radius: 5px;
            text-decoration: none;
            font-size: 1.1rem;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        .btn-checkout:hover {
            background-color: #218838;
        }
        .btn-checkout i {
            margin-right: 0.5rem;
        }
    </style>
</head>
<body>
    <!--==================== HEADER ====================-->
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
                    <li><a href="cart.php" class="nav__link active-link">CART (<?php echo count($_SESSION['cart']); ?>)</a></li>
                    <li><a href="login.php" class="nav__link" style="color: #ffd700;"><i class="ri-admin-line"></i> ADMIN</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <main class="main">
        <div class="cart-container">
            <h1 class="section__title">SHOPPING CART</h1>

            <?php if (empty($_SESSION['cart'])): ?>
                <div class="empty-cart">
                    <i class="ri-shopping-cart-line" style="font-size: 4rem; color: #8B4513; margin-bottom: 1rem;"></i>
                    <h3>Your cart is empty</h3>
                    <p>Add some delicious coffee to your cart!</p>
                    <a href="index.php#products" class="button" style="margin-top: 1rem;">Continue Shopping</a>
                </div>
            <?php else: ?>
                <form method="POST">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['cart'] as $product_id => $item): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                    </td>
                                    <td><?php echo format_rupiah($item['price']); ?>
                                    <td>
                                        <input type="number" name="quantity[<?php echo $product_id; ?>]" 
                                               value="<?php echo $item['quantity']; ?>" 
                                               min="0" class="quantity-input">
                                    </td>
                                    <td><?php echo format_rupiah($item['price'] * $item['quantity'], ); ?></td>
                                    <td>
                                        <a href="cart.php?action=remove&id=<?php echo $product_id; ?>" 
                                           class="btn-remove" 
                                           onclick="return confirm('Are you sure you want to remove this item?')">
                                            <i class="ri-delete-bin-line"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="checkout-section">
                        <div>
                            <button type="submit" name="update_cart" class="button">
                                <i class="ri-refresh-line"></i> Update Cart
                            </button>
                            <a href="index.php#products" class="button" style="background-color: #6c757d;">
                                <i class="ri-arrow-left-line"></i> Continue Shopping
                            </a>
                        </div>
                    </div>
                </form>

                <div class="cart-total">
                    <h3>Cart Total</h3>
                    <div style="display: flex; justify-content: space-between; margin: 1rem 0; padding: 1rem 0; border-top: 2px solid #8B4513;">
                        <strong style="font-size: 1.2rem;">Total: <?php echo format_rupiah($total); ?></strong>
                    </div>
                    <a href="checkout.php" class="btn-checkout">
                        <i class="ri-secure-payment-line"></i> Proceed to Checkout
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!--==================== FOOTER ====================-->
    <footer class="footer">
        <span class="footer__copy">
            &#169; All Rights Reserved By StarCoffee
        </span>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>