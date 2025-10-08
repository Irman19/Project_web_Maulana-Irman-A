<?php
session_start();
include "koneksi.php";

// Get order ID from URL
if (!isset($_GET['order_id'])) {
    header("Location: index.php");
    exit();
}

$order_id = intval($_GET['order_id']);

// Fetch order details
$sql_order = "SELECT o.*, p.nama, p.no_telepon, p.email, p.alamat 
              FROM tb_orders o 
              JOIN tb_pelanggan p ON o.id_pelanggan = p.id_pelanggan 
              WHERE o.id_order = $order_id";
$result_order = mysqli_query($koneksi, $sql_order);
$order = mysqli_fetch_assoc($result_order);

if (!$order) {
    header("Location: index.php");
    exit();
}

// Fetch order items
$sql_items = "SELECT dt.*, pr.nama_produk, pr.harga 
              FROM tb_detail_transaksi dt 
              JOIN tb_produk pr ON dt.id_produk = pr.id_produk 
              WHERE dt.id_transaksi = $order_id";
$result_items = mysqli_query($koneksi, $sql_items);

// Calculate total quantity
$total_qty = 0;
$items_array = array();
while ($item = mysqli_fetch_assoc($result_items)) {
    $total_qty += $item['jumlah'];
    $items_array[] = $item;
}

// Generate transaction number
$transaction_number = date('ymd', strtotime($order['tanggal'])) . str_pad($order_id, 6, '0', STR_PAD_LEFT);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="assets/img/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
    <title>Invoice #<?php echo $transaction_number; ?> - StarCoffee</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        /* Screen Display */
        @media screen {
            body {
                font-family: 'Courier New', monospace;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 2rem;
            }
            .receipt-container {
                background: white;
                width: 100%;
                max-width: 400px;
                padding: 2rem 1.5rem;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
                border-radius: 10px;
            }
        }
        
        /* Print Styles - Thermal Receipt Size (80mm width, auto height) */
        @media print {
            @page {
                size: 80mm auto;
                margin: 5mm;
            }
            
            body {
                margin: 0;
                padding: 0;
                background: white;
                width: 80mm;
            }
            
            .receipt-container {
                width: 80mm;
                padding: 5mm;
                box-shadow: none;
                border-radius: 0;
                font-size: 9pt;
            }
            
            .shop-icon {
                margin-bottom: 3mm !important;
            }
            
            .shop-icon i {
                font-size: 18pt !important;
            }
            
            .shop-name {
                font-size: 12pt !important;
                margin-bottom: 2mm !important;
            }
            
            .shop-address,
            .shop-phone {
                font-size: 8pt !important;
                line-height: 1.3 !important;
                margin-bottom: 1mm !important;
            }
            
            .transaction-id {
                font-size: 9pt !important;
                padding: 2mm !important;
                margin-bottom: 3mm !important;
                border: 1px solid #000 !important;
            }
            
            .divider {
                margin: 2mm 0 !important;
            }
            
            .info-row {
                font-size: 8pt !important;
                margin-bottom: 1mm !important;
            }
            
            .item {
                margin-bottom: 2mm !important;
            }
            
            .item-name {
                font-size: 9pt !important;
                margin-bottom: 1mm !important;
            }
            
            .item-detail {
                font-size: 8pt !important;
                padding-left: 2mm !important;
            }
            
            .total-row {
                font-size: 8pt !important;
                margin-bottom: 1mm !important;
            }
            
            .grand-total {
                font-size: 11pt !important;
                margin: 2mm 0 !important;
                padding-top: 2mm !important;
            }
            
            .payment-row {
                font-size: 8pt !important;
                margin-bottom: 1mm !important;
            }
            
            .thank-you {
                font-size: 9pt !important;
                margin: 3mm 0 2mm 0 !important;
            }
            
            .footer-info {
                font-size: 7pt !important;
                line-height: 1.4 !important;
            }
            
            .action-buttons {
                display: none !important;
            }
        }
        
        .shop-icon {
            text-align: center;
            margin-bottom: 1rem;
        }
        .shop-icon i {
            font-size: 4rem;
            color: #333;
        }
        .shop-name {
            text-align: center;
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: #000;
        }
        .shop-address {
            text-align: center;
            font-size: 0.85rem;
            line-height: 1.5;
            color: #333;
            margin-bottom: 0.5rem;
        }
        .shop-phone {
            text-align: center;
            font-size: 0.9rem;
            color: #333;
            margin-bottom: 0.3rem;
        }
        .transaction-id {
            text-align: center;
            font-size: 0.95rem;
            font-weight: bold;
            color: #000;
            padding: 0.5rem;
            border: 2px solid #000;
            margin-bottom: 1rem;
        }
        .divider {
            border-top: 1px dashed #999;
            margin: 1rem 0;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
            color: #333;
        }
        .item {
            margin-bottom: 0.8rem;
        }
        .item-name {
            font-size: 0.9rem;
            margin-bottom: 0.2rem;
        }
        .item-detail {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            color: #555;
            padding-left: 0.5rem;
        }
        .total-section {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px dashed #999;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        .grand-total {
            display: flex;
            justify-content: space-between;
            font-size: 1.1rem;
            font-weight: bold;
            margin: 1rem 0;
            padding-top: 0.5rem;
            border-top: 2px solid #000;
        }
        .payment-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
        }
        .thank-you {
            text-align: center;
            font-size: 0.95rem;
            font-weight: bold;
            margin: 1.5rem 0 1rem 0;
        }
        .footer-info {
            text-align: center;
            font-size: 0.75rem;
            color: #666;
            line-height: 1.5;
        }
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            margin-top: 1.5rem;
        }
        .btn {
            flex: 1;
            padding: 0.75rem;
            border: none;
            border-radius: 5px;
            font-size: 0.9rem;
            cursor: pointer;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s;
        }
        .btn-print {
            background: #8B4513;
            color: white;
        }
        .btn-print:hover {
            background: #6d3410;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(139, 69, 19, 0.3);
        }
        .btn-home {
            background: #28a745;
            color: white;
        }
        .btn-home:hover {
            background: #218838;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="shop-icon">
            <i class="ri-store-2-fill"></i>
        </div>
        
        <div class="shop-name">StarCoffee Shop</div>
        <div class="shop-address">
        Jl. Soekarno No.19, Medokan Semampir<br>
        Surabaya
        </div>
        <div class="shop-phone">Phone: 082-141-017-879</div>
        <div class="transaction-id"><?php echo $transaction_number; ?></div>

        <div class="divider"></div>

        <div class="info-row">
            <span><?php echo date('Y-m-d', strtotime($order['tanggal'])); ?></span>
            <span><?php echo htmlspecialchars($order['nama']); ?></span>
        </div>
        <div class="info-row">
            <span><?php echo date('H:i:s', strtotime($order['tanggal'])); ?></span>
            <span><?php echo htmlspecialchars($order['alamat']); ?></span>
        </div>
        <div class="info-row">
            <span>No.<?php echo str_pad($order_id, 3, '0', STR_PAD_LEFT); ?></span>
            <span></span>
        </div>

        <div class="divider"></div>

        <?php 
        $item_number = 1;
        foreach ($items_array as $item): 
        ?>
        <div class="item">
            <div class="item-name"><?php echo $item_number; ?>. <?php echo htmlspecialchars($item['nama_produk']); ?></div>
            <div class="item-detail">
                <span><?php echo $item['jumlah']; ?> x Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></span>
                <span>Rp <?php echo number_format($item['subtotal'], 0, ',', '.'); ?></span>
            </div>
        </div>
        <?php 
        $item_number++;
        endforeach; 
        ?>

        <div class="divider"></div>

        <div class="total-row">
            <span>Total QTY : <?php echo $total_qty; ?></span>
            <span></span>
        </div>

        <div class="total-section">
            <div class="total-row">
                <span>Sub Total</span>
                <span>Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></span>
            </div>
            <div class="grand-total">
                <span>Total</span>
                <span>Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></span>
            </div>
        </div>

        <div class="payment-row">
            <span>Payment (<?php echo htmlspecialchars($order['metode_pembayaran']); ?>)</span>
            <span>Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?></span>
        </div>

        <div class="divider"></div>

        <div class="thank-you">Thank You For Your Purchase!</div>

        <div class="footer-info">
            Customer: <?php echo htmlspecialchars($order['nama']); ?><br>
            Email: <?php echo htmlspecialchars($order['email']); ?><br>
            Phone: <?php echo htmlspecialchars($order['no_telepon']); ?><br>
            Delivery Address: <?php echo htmlspecialchars($order['alamat']); ?><br>
            Order ID: #<?php echo $order_id; ?>
        </div>

        <div class="action-buttons">
            <button onclick="window.print()" class="btn btn-print">
                <i class="ri-printer-line"></i> Print
            </button>
            <button onclick="window.location.href='index.php'" class="btn btn-home">
                <i class="ri-home-line"></i> Home
            </button>
        </div>
    </div>
</body>
</html>