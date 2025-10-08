<?php
session_start();
include "koneksi.php";

// Check if logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// Get statistics
$sql_total_products = "SELECT COUNT(*) as total FROM tb_produk";
$result_products = mysqli_query($koneksi, $sql_total_products);
$total_products = mysqli_fetch_assoc($result_products)['total'];

$sql_total_orders = "SELECT COUNT(*) as total FROM tb_orders";
$result_orders = mysqli_query($koneksi, $sql_total_orders);
$total_orders = mysqli_fetch_assoc($result_orders)['total'];

$sql_total_customers = "SELECT COUNT(*) as total FROM tb_pelanggan";
$result_customers = mysqli_query($koneksi, $sql_total_customers);
$total_customers = mysqli_fetch_assoc($result_customers)['total'];

$sql_total_revenue = "SELECT SUM(total_harga) as total FROM tb_orders";
$result_revenue = mysqli_query($koneksi, $sql_total_revenue);
$total_revenue = mysqli_fetch_assoc($result_revenue)['total'] ?? 0;

// Get recent orders
$sql_recent_orders = "SELECT o.*, p.nama 
                      FROM tb_orders o 
                      JOIN tb_pelanggan p ON o.id_pelanggan = p.id_pelanggan 
                      ORDER BY o.tanggal DESC 
                      LIMIT 5";
$recent_orders = mysqli_query($koneksi, $sql_recent_orders);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
    <title>Admin Dashboard - StarCoffee</title>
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
        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .user-name {
            text-align: right;
        }
        .user-name strong {
            display: block;
        }
        .user-name small {
            opacity: 0.9;
        }
        .btn-logout {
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
        .btn-logout:hover {
            background: rgba(255,255,255,0.3);
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
        }
        .stat-icon.products {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .stat-icon.orders {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        .stat-icon.customers {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
        }
        .stat-icon.revenue {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            color: white;
        }
        .stat-info h3 {
            color: #666;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .stat-info p {
            color: #333;
            font-size: 1.8rem;
            font-weight: bold;
            margin-top: 0.3rem;
        }
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .menu-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            text-decoration: none;
            transition: all 0.3s;
        }
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .menu-card i {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .menu-card.products i {
            color: #667eea;
        }
        .menu-card.orders i {
            color: #f5576c;
        }
        .menu-card h3 {
            color: #333;
            margin-bottom: 0.5rem;
        }
        .menu-card p {
            color: #666;
            font-size: 0.9rem;
        }
        .section-title {
            color: #333;
            margin-bottom: 1rem;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .recent-orders {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .orders-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        .orders-table th {
            background: #f8f9fa;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #dee2e6;
        }
        .orders-table td {
            padding: 1rem;
            border-bottom: 1px solid #dee2e6;
        }
        .orders-table tr:hover {
            background: #f8f9fa;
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
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            .user-info {
                flex-direction: column;
            }
            .orders-table {
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>
            <i class="ri-dashboard-line"></i>
            StarCoffee Admin Dashboard
        </h1>
        <div class="user-info">
            <div class="user-name">
                <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong>
                <small><?php echo ucfirst($_SESSION['admin_role']); ?></small>
            </div>
            <a href="logout.php" class="btn-logout">
                <i class="ri-logout-box-line"></i> Logout
            </a>
        </div>
    </div>

    <div class="container">
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon products">
                    <i class="ri-shopping-bag-line"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Products</h3>
                    <p><?php echo $total_products; ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orders">
                    <i class="ri-file-list-line"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Orders</h3>
                    <p><?php echo $total_orders; ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon customers">
                    <i class="ri-user-line"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Customers</h3>
                    <p><?php echo $total_customers; ?></p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon revenue">
                    <i class="ri-money-dollar-circle-line"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Revenue</h3>
                    <p><?php echo format_rupiah($total_revenue, 0, ',', '.'); ?></p>
                </div>
            </div>
        </div>

        <!-- Quick Menu -->
        <h2 class="section-title">
            <i class="ri-menu-line"></i>
            Quick Access
        </h2>
        <div class="menu-grid">
            <a href="admin_products.php" class="menu-card products">
                <i class="ri-shopping-bag-3-line"></i>
                <h3>Manage Products</h3>
                <p>Add, edit, or delete products</p>
            </a>

            <a href="admin_orders.php" class="menu-card orders">
                <i class="ri-file-list-3-line"></i>
                <h3>Manage Orders</h3>
                <p>View and manage customer orders</p>
            </a>
        </div>

        <!-- Recent Orders -->
        <div class="recent-orders">
            <h2 class="section-title">
                <i class="ri-time-line"></i>
                Recent Orders
            </h2>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($order = mysqli_fetch_assoc($recent_orders)): ?>
                        <tr>
                            <td>#<?php echo str_pad($order['id_order'], 6, '0', STR_PAD_LEFT); ?></td>
                            <td><?php echo htmlspecialchars($order['nama']); ?></td>
                            <td><?php echo date('d M Y H:i', strtotime($order['tanggal'])); ?></td>
                            <td><?php echo format_rupiah($order['total_harga'], ); ?></td>
                            <td><?php echo htmlspecialchars($order['metode_pembayaran']); ?></td>
                            <td><span class="badge paid">Paid</span></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>