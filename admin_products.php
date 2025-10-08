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

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql_delete = "DELETE FROM tb_produk WHERE id_produk = $id";
    if (mysqli_query($koneksi, $sql_delete)) {
        $message = "Product deleted successfully!";
        $message_type = "success";
    } else {
        $message = "Error deleting product!";
        $message_type = "error";
    }
}

// Handle Add/Edit
if (isset($_POST['save_product'])) {
    $id = isset($_POST['id_produk']) ? intval($_POST['id_produk']) : 0;
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
    $harga = floatval($_POST['harga']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);
    $stok = intval($_POST['stok']);
    
    if ($id > 0) {
        // Update
        $sql = "UPDATE tb_produk SET 
                nama_produk = '$nama',
                harga = $harga,
                deskripsi = '$deskripsi',
                kategori = '$kategori',
                stok = $stok
                WHERE id_produk = $id";
        $action = "updated";
    } else {
        // Insert
        $sql = "INSERT INTO tb_produk (nama_produk, harga, deskripsi, kategori, stok) 
                VALUES ('$nama', $harga, '$deskripsi', '$kategori', $stok)";
        $action = "added";
    }
    
    if (mysqli_query($koneksi, $sql)) {
        $message = "Product $action successfully!";
        $message_type = "success";
    } else {
        $message = "Error saving product!";
        $message_type = "error";
    }
}

// Get product for edit
$edit_product = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $sql_edit = "SELECT * FROM tb_produk WHERE id_produk = $id";
    $result_edit = mysqli_query($koneksi, $sql_edit);
    $edit_product = mysqli_fetch_assoc($result_edit);
}

// Get all products
$sql_products = "SELECT * FROM tb_produk ORDER BY id_produk ASC";
$products = mysqli_query($koneksi, $sql_products);
$nomor = 1; // Counter untuk nomor urut
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
    <title>Manage Products - StarCoffee</title>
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
        .form-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .form-title {
            color: #333;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.2rem;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group.full-width {
            grid-column: 1 / -1;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 600;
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
            min-height: 80px;
        }
        .btn-group {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
            text-decoration: none;
        }
        .btn-primary {
            background: #8B4513;
            color: white;
        }
        .btn-primary:hover {
            background: #6d3410;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #545b62;
        }
        .btn-edit {
            background: #007bff;
            color: white;
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
        .btn-edit:hover {
            background: #0056b3;
        }
        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
        .btn-delete:hover {
            background: #c82333;
        }
        .products-table {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow-x: auto;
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
        }
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                gap: 1rem;
            }
            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>
            <i class="ri-shopping-bag-3-line"></i>
            Manage Products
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

        <!-- Add/Edit Form -->
        <div class="form-card">
            <h2 class="form-title">
                <i class="ri-<?php echo $edit_product ? 'edit' : 'add'; ?>-line"></i>
                <?php echo $edit_product ? 'Edit Product' : 'Add New Product'; ?>
            </h2>
            <form method="POST">
                <?php if ($edit_product): ?>
                    <input type="hidden" name="id_produk" value="<?php echo $edit_product['id_produk']; ?>">
                <?php endif; ?>
                
                <div class="form-grid">
                    <div class="form-group">
                        <label for="nama_produk">Product Name *</label>
                        <input type="text" id="nama_produk" name="nama_produk" 
                               value="<?php echo $edit_product ? htmlspecialchars($edit_product['nama_produk']) : ''; ?>" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="harga">Price (Rp) *</label>
                        <input type="number" id="harga" name="harga" min="0"
                               value="<?php echo $edit_product ? $edit_product['harga'] : ''; ?>" 
                               required>
                    </div>

                    <div class="form-group">
                        <label for="kategori">Category *</label>
                        <select id="kategori" name="kategori" required>
                            <option value="">Select Category</option>
                            <option value="Hot Coffee" <?php echo ($edit_product && $edit_product['kategori'] == 'Hot Coffee') ? 'selected' : ''; ?>>Hot Coffee</option>
                            <option value="Cold Coffee" <?php echo ($edit_product && $edit_product['kategori'] == 'Cold Coffee') ? 'selected' : ''; ?>>Cold Coffee</option>
                            <option value="Non Coffee" <?php echo ($edit_product && $edit_product['kategori'] == 'Non Coffee') ? 'selected' : ''; ?>>Non Coffee</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="stok">Stock *</label>
                        <input type="number" id="stok" name="stok" min="0"
                               value="<?php echo $edit_product ? $edit_product['stok'] : '0'; ?>" 
                               required>
                    </div>

                    <div class="form-group full-width">
                        <label for="deskripsi">Description</label>
                        <textarea id="deskripsi" name="deskripsi"><?php echo $edit_product ? htmlspecialchars($edit_product['deskripsi']) : ''; ?></textarea>
                    </div>
                </div>

                <div class="btn-group">
                    <button type="submit" name="save_product" class="btn btn-primary">
                        <i class="ri-save-line"></i>
                        <?php echo $edit_product ? 'Update Product' : 'Add Product'; ?>
                    </button>
                    <?php if ($edit_product): ?>
                        <a href="admin_products.php" class="btn btn-secondary">
                            <i class="ri-close-line"></i> Cancel
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Products List -->
        <div class="products-table">
            <h2 class="form-title">
                <i class="ri-list-check"></i>
                Products List
            </h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($product = mysqli_fetch_assoc($products)): ?>
                        <tr>
                            <td><?php echo $product['id_produk']; ?></td>
                            <td><?php echo htmlspecialchars($product['nama_produk']); ?></td>
                            <td>Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></td>
                            <td><?php echo htmlspecialchars($product['kategori']); ?></td>
                            <td><?php echo $product['stok']; ?></td>
                            <td>
                                <div class="actions">
                                    <a href="admin_products.php?edit=<?php echo $product['id_produk']; ?>" class="btn btn-edit">
                                        <i class="ri-edit-line"></i> Edit
                                    </a>
                                    <a href="admin_products.php?delete=<?php echo $product['id_produk']; ?>" 
                                       class="btn btn-delete"
                                       onclick="return confirm('Are you sure you want to delete this product?')">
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
</body>
</html>