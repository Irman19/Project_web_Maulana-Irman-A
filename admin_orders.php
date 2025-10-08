<?php
session_start();
include "koneksi.php";

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$message = "";
$message_type = "";

// Handle Delete Order
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    
    // Delete order details first (foreign key constraint)
    $sql_delete_details = "DELETE FROM tb_detail_transaksi WHERE id_transaksi = $id";
    mysqli_query($koneksi, $sql_delete_details);
    
    // Delete order
    $sql_delete = "DELETE FROM tb_orders WHERE id_order = $id";
    if (mysqli_query($koneksi, $sql_delete)) {
        $message = "Order deleted successfully!";
        $message_type = "success";
    } else {
        $message = "Error deleting order!";
        $message_type = "error";
    }
}

// Get all orders with customer info
$sql_orders = "SELECT o.*, p.nama, p.no_telepon, p.email, p.alamat 
               FROM tb_orders o 
               JOIN tb_pelanggan p ON o.id_pelanggan = p.id_pelanggan 
               ORDER BY o.tanggal DESC";
$orders = mysqli_query($koneksi, $sql_orders);

// Get order details if viewing
$view_order = null;
$order_items = null;
if (isset($_GET['view'])) {
    $id = intval($_GET['view']);
    
    $sql_view = "SELECT o.*, p.nama, p.no_telepon, p.email, p.alamat 
                 FROM tb_orders o 
                 JOIN tb_pelanggan p ON o.id_pelanggan = p.id_pelanggan 
                 WHERE o.id_order = $id";
    $result_view = mysqli_query($koneksi, $sql_view);
    $view_order = mysqli_fetch_assoc($result_view);
    
    if ($view_order) {
        $sql_items = "SELECT dt.*, pr.nama_produk 
                      FROM tb_detail_transaksi dt 
                      JOIN tb_produk pr ON dt.id_produk = pr.id_produk 
                      WHERE dt.id_transaksi = $id";
        $order_items = mysqli_query($koneksi, $sql_items);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
    <title>Manage Orders - StarCoffee</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', sans-serif;
            background: #f5f5f5;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header h1 {
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-back {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 0.5rem 1rem;
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
        }
        .btn-back:hover {
            background: rgba(255,255,255,0.3);
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }
        .alert {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .alert.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .orders-table {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow-x: auto;
        }
        .table-title {
            color: #333;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.2rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table th {
            background: #f8f9fa;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #dee2e6;
            white-space: nowrap;
        }
        table td {
            padding: 1rem;
            border-bottom: 1px solid #dee2e6;
        }
        table tr:hover {
            background: #f8f9fa;
        }
        .actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .btn-view {
            background: #007bff;
            color: white;
        }
        .btn-view:hover {
            background: #0056b3;
        }
        .btn-print {
            background: #28a745;
            color: white;
        }
        .btn-print:hover {
            background: #218838;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        .btn-delete:hover {
            background: #c82333;
        }
        .badge {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .badge.paid {
            background: #d4edda;
            color: #155724;
        }
        
        /* Order Details Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
        }
        .modal.active {
            display: flex;
        }
        .modal-content {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            max-width: 800px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #dee2e6;
        }
        .modal-header h2 {
            color: #333;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .btn-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #666;
        }
        .btn-close:hover {
            color: #333;
        }
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .detail-item {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 5px;
        }
        .detail-item label {
            font-size: 0.85rem;
            color: #666;
            display: block;
            margin-bottom: 0.3rem;
        }
        .detail-item strong {
            color: #333;
            font-size: 1rem;
        }
        .items-table {
            margin-top: 1.5rem;
        }
        .items-table h3 {
            color: #333;
            margin-bottom: 1rem;
        }
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 1rem;
            }
            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>
            <i class="ri-file-list-3-line"></i>
            Manage Orders
        </h1>
        <a href="admin_dashboard.php" class="btn-back">
            <i class="ri-arrow-left-line"></i> Back to Dashboard
        </a>
    </div>

    <div class="container">
        <?php if ($message): ?>
            <div class="alert <?php echo $message_type; ?>">
                <i class="ri-<?php echo $message_type == 'success' ? 'checkbox-circle' : 'error-warning'; ?>-line"></i>
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <!-- Orders List -->
        <div class="orders-table">
            <h2 class="table-title">
                <i class="ri-list-check"></i>
                All Orders
            </h2>
            <table>
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = mysqli_fetch_assoc($orders)): ?>
                        <tr>
                            <td>#<?php echo str_pad($order['id_order'], 6, '0', STR_PAD_LEFT); ?></td>
                            <td><?php echo htmlspecialchars($order['nama']); ?></td>
                            <td><?php echo htmlspecialchars($order['no_telepon']); ?></td>
                            <td><?php echo date('d M Y H:i', strtotime($order['tanggal'])); ?></td>
                            <td><?php echo format_rupiah($order['total_harga'], ); ?></td>
                            <td><?php echo htmlspecialchars($order['metode_pembayaran']); ?></td>
                            <td><span class="badge paid">Paid</span></td>
                            <td>
                                <div class="actions">
                                    <a href="admin_orders.php?view=<?php echo $order['id_order']; ?>" class="btn btn-view">
                                        <i class="ri-eye-line"></i> View
                                    </a>
                                    <a href="invoice.php?order_id=<?php echo $order['id_order']; ?>" target="_blank" class="btn btn-print">
                                        <i class="ri-printer-line"></i> Print
                                    </a>
                                    <a href="admin_orders.php?delete=<?php echo $order['id_order']; ?>" 
                                       class="btn btn-delete"
                                       onclick="return confirm('Are you sure you want to delete this order?')">
                                        <i class="ri-delete-bin-line"></i> Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Order Details Modal -->
    <?php if ($view_order): ?>
    <div class="modal active" id="orderModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>
                    <i class="ri-file-text-line"></i>
                    Order Details #<?php echo str_pad($view_order['id_order'], 6, '0', STR_PAD_LEFT); ?>
                </h2>
                <a href="admin_orders.php" class="btn-close">
                    <i class="ri-close-line"></i>
                </a>
            </div>

            <div class="detail-grid">
                <div class="detail-item">
                    <label>Customer Name</label>
                    <strong><?php echo htmlspecialchars($view_order['nama']); ?></strong>
                </div>
                <div class="detail-item">
                    <label>Phone</label>
                    <strong><?php echo htmlspecialchars($view_order['no_telepon']); ?></strong>
                </div>
                <div class="detail-item">
                    <label>Email</label>
                    <strong><?php echo htmlspecialchars($view_order['email']); ?></strong>
                </div>
                <div class="detail-item">
                    <label>Order Date</label>
                    <strong><?php echo date('d M Y H:i', strtotime($view_order['tanggal'])); ?></strong>
                </div>
                <div class="detail-item">
                    <label>Payment Method</label>
                    <strong><?php echo htmlspecialchars($view_order['metode_pembayaran']); ?></strong>
                </div>
                <div class="detail-item">
                    <label>Total Amount</label>
                    <strong style="color: #28a745;"><?php echo format_rupiah($view_order['total_harga'], ); ?></strong>
                </div>
            </div>

            <div class="detail-item" style="margin-bottom: 1.5rem;">
                <label>Delivery Address</label>
                <strong><?php echo nl2br(htmlspecialchars($view_order['alamat'])); ?></strong>
            </div>

            <div class="items-table">
                <h3>Order Items</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total_items = 0;
                        while ($item = mysqli_fetch_assoc($order_items)): 
                            $total_items += $item['jumlah'];
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['nama_produk']); ?></td>
                                <td><?php echo $item['jumlah']; ?></td>
                                <td><?php echo format_rupiah($item['subtotal'] / $item['jumlah'], ); ?></td>
                                <td><?php echo format_rupiah($item['subtotal'], ); ?></td>
                            </tr>
                        <?php endwhile; ?>
                        <tr style="background: #f8f9fa; font-weight: bold;">
                            <td colspan="3">Total (<?php echo $total_items; ?> items)</td>
                            <td><?php echo format_rupiah($view_order['total_harga'], ); ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 1.5rem; display: flex; gap: 1rem;">
                <a href="invoice.php?order_id=<?php echo $view_order['id_order']; ?>" target="_blank" class="btn btn-print">
                    <i class="ri-printer-line"></i> Print Invoice
                </a>
                <a href="admin_orders.php" class="btn btn-back">
                    <i class="ri-close-line"></i> Close
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</body>
</html>