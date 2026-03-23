<?php
ob_start();
session_start();
require 'db.php';

// Check if artist is logged in
if (!isset($_SESSION['aid'])) {
    header("Location: home.php");
    exit();
}

$aid = $_SESSION['aid'];
$action = $_GET['action'] ?? '';
$product_id = $_GET['no'] ?? 0;

// Initialize variables
$product = [
    'prod_id' => '',
    'prod_name' => '',
    'image' => 'default.jpg',
    'prod_qty' => 1,
    'prod_price' => 0,
    'status' => 'Pending'
];

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete'])) {
        // DELETE operation
        $delete_id = (int)$_POST['prod_id'];
        $q = "DELETE FROM tbl_prod WHERE prod_id='$delete_id' AND aid='$aid'";
        mysqli_query($mysql, $q);
        $_SESSION['message'] = "Product deleted successfully";
        header("Location: products.php");
        exit();
    } else {
        // VALIDATION
        $errors = [];
        $name = trim($_POST['name'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $qty = (int)($_POST['qty'] ?? 0);
        
        if (empty($name)) $errors[] = "Product name is required";
        if ($price <= 0) $errors[] = "Price must be greater than 0";
        if ($qty < 0) $errors[] = "Quantity cannot be negative";
        
        // Handle file upload - keep original if no new image uploaded
        $image = $product['image']; // Default to current image
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['image'];
            $allowed = ['image/jpeg', 'image/png', 'image/gif'];
            $max_size = 2 * 1024 * 1024; // 2MB
            
            if (!in_array($file['type'], $allowed)) {
                $errors[] = "Only JPG, PNG, and GIF images are allowed";
            } elseif ($file['size'] > $max_size) {
                $errors[] = "Image size must be less than 2MB";
            } else {
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $image = uniqid() . '.' . $ext;
                $target = "productimage/" . $image;
                
                if (!move_uploaded_file($file['tmp_name'], $target)) {
                    $errors[] = "Failed to upload image";
                    $image = $product['image']; // Revert to original
                }
            }
        }
        
        if (empty($errors)) {
            if (isset($_POST['update'])) {
                // UPDATE operation
                $update_id = (int)$_POST['prod_id'];
                $update_fields = [
                    "prod_name='".mysqli_real_escape_string($mysql, $name)."'",
                    "prod_qty='$qty'",
                    "prod_price='$price'"
                ];
                
                // Only update image if a new one was uploaded
                if ($image !== $product['image']) {
                    $update_fields[] = "image='".mysqli_real_escape_string($mysql, $image)."'";
                }
                
                $q = "UPDATE tbl_prod SET ".implode(', ', $update_fields)."
                      WHERE prod_id='$update_id' AND aid='$aid'";
                
                mysqli_query($mysql, $q);
                $_SESSION['message'] = "Product updated successfully";
                header("Location: products.php");
                exit();
            } else {
                // INSERT operation
                $q = "INSERT INTO tbl_prod (prod_name, image, prod_qty, prod_price, status, aid) 
                      VALUES (
                        '".mysqli_real_escape_string($mysql, $name)."', 
                        '".mysqli_real_escape_string($mysql, $image)."',
                        '$qty', 
                        '$price', 
                        'Pending',
                        '$aid'
                      )";
                
                mysqli_query($mysql, $q);
                $_SESSION['message'] = "Product added successfully";
                header("Location: products.php");
                exit();
            }
        }
    }
}

// Fetch product for editing
if ($action === 'edit' && $product_id > 0) {
    $q = "SELECT * FROM tbl_prod WHERE prod_id='$product_id' AND aid='$aid'";
    $res = mysqli_query($mysql, $q);
    if ($res && mysqli_num_rows($res) > 0) {
        $product = mysqli_fetch_assoc($res);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Products</title>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto&family=Lato&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        font-family: 'Roboto', sans-serif;
        background-color: #f8f9fa;
        color: #333;
        margin: 0;
        padding: 0;
    }

    h1 {
        font-family: 'Pacifico', cursive;
        color: #d63384;
        text-align: center;
        margin: 40px 0 20px;
        font-size: 2rem;
    }

    h2 {
        margin-top: 10px;
        padding-top: 0px;
    }

    .container-main {
        margin-top: 120px;
        padding: 20px;
        max-width: 90%;
        margin-left: auto;
        margin-right: auto;
        border-radius: 10px;
        padding-top: 10px;
    }

    /* Buttons */
    .add-product-btn, .back-btn {
        display: inline-block;
        padding: 12px 25px;
        text-decoration: none;
        border-radius: 50px;
        font-size: 1rem;
        font-weight: bold;
        text-align: center;
        transition: all 0.3s ease-in-out;
    }

    .add-product-btn {
        background-color: #d63384;
        color: #fff;
    }

    .add-product-btn:hover {
        background-color: #b82a6e;
        transform: translateY(-2px);
    }

    .back-btn {
        color: #555;
        background: #eee;
    }

    .back-btn:hover {
        background-color: #ddd;
    }

    /* Table Styling */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 30px;
        background: #fff;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        border-radius: 10px;
        overflow: hidden;
    }

    th, td {
        padding: 15px;
        text-align: center;
        font-size: 14px;
    }

    th {
        background-color: #f7d8e3;
        color: #333;
        font-weight: bold;
        text-transform: uppercase;
    }

    td {
        border-bottom: 1px solid #eee;
    }

    tr:hover {
        background-color: #fdf2f8;
        transition: 0.2s;
    }

    /* Product Image */
    img.product-image {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #d63384;
    }

    /* Form Styling */
    .form-container {
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        margin: 30px auto;
        max-width: 600px;
    }

    .form-label {
        font-weight: bold;
        color: #555;
    }

    /* Icons */
    .icon-btn a {
        margin: 0 5px;
        font-size: 16px;
        transition: transform 0.2s;
    }

    .icon-btn a:hover {
        transform: scale(1.2);
    }

    .approve-btn { color: #28a745; }
    .disapprove-btn { color: #dc3545; }

    /* Status Badges */
    .status-badge {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: bold;
        display: inline-block;
    }

    .approved { 
        background-color: #d4edda; 
        color: #155724; 
    }
    .disapproved { 
        background-color: #f8d7da; 
        color: #721c24; 
    }
    .pending { 
        background-color: #fff3cd; 
        color: #856404; 
    }

    /* No Records */
    .no-record {
        text-align: center;
        padding: 60px 0;
        color: #777;
        font-size: 18px;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .container-main {
            width: 95%;
        }

        table {
            font-size: 12px;
        }

        th, td {
            padding: 10px;
        }

        .add-product-btn, .back-btn {
            width: 100%;
            margin-bottom: 10px;
        }
    }
    </style>
</head>
<body>
    <header>
        <?php require 'navbar.php'; ?>
    </header>
    
    <div class="container-main">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= $_SESSION['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <?php if (in_array($action, ['add', 'edit'])): ?>
            <!-- Product Form -->
            <div class="form-container">
                <h2><?= $action === 'add' ? 'Add New' : 'Edit' ?> Product</h2>
                
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <?php foreach ($errors as $error): ?>
                            <p class="mb-1"><?= $error ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="prod_id" value="<?= $product['prod_id'] ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['prod_name']) ?>" required>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Price (₹)</label>
                            <input type="number" name="price" class="form-control" min="0" step="0.01" value="<?= $product['prod_price'] ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="qty" class="form-control" min="0" value="<?= $product['prod_qty'] ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Product Image</label>
                        <?php if (!empty($product['image']) && file_exists("productimage/".$product['image'])): ?>
                            <div class="mb-2">
                                <img src="productimage/<?= $product['image'] ?>" class="product-image" id="image-preview">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control" id="image-upload" accept="image/*">
                        <small class="text-muted">Leave empty to keep current image</small>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="products.php" class="btn btn-secondary back-btn">Cancel</a>
                        <button type="submit" name="<?= $action === 'add' ? 'add' : 'update' ?>" class="btn add-product-btn">
                            <?= $action === 'add' ? 'Add Product' : 'Update Product' ?>
                        </button>
                    </div>
                </form>
            </div>
        <?php else: ?>
            <!-- Product List -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>My Products</h1>
                <a href="products.php?action=add" class="add-product-btn">
                    <i class="fas fa-plus me-2"></i>Add Product
                </a>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <?php
                    $q = "SELECT * FROM tbl_prod WHERE aid = '$aid' ORDER BY prod_id DESC";
                    $res = mysqli_query($mysql, $q);
                    
                    if (mysqli_num_rows($res) > 0): ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = mysqli_fetch_assoc($res)): ?>
                                        <tr>
                                            <td>
                                                <img src="productimage/<?= $row['image'] ?>" 
                                                     class="product-image" 
                                                     onerror="this.src='productimage/default.jpg'">
                                            </td>
                                            <td><?= htmlspecialchars($row['prod_name']) ?></td>
                                            <td>₹<?= number_format($row['prod_price'], 2) ?></td>
                                            <td><?= $row['prod_qty'] ?></td>
                                            <td>
                                                <span class="status-badge <?= strtolower($row['status']) ?>">
                                                    <?= $row['status'] ?>
                                                </span>
                                            </td>
                                            <td class="icon-btn">
                                                <a href="products.php?action=edit&no=<?= $row['prod_id'] ?>" title="Edit">
                                                    <i class="fas fa-pen-to-square"></i>
                                                </a>
                                                <form method="POST" action="products.php" class="d-inline">
                                                    <input type="hidden" name="prod_id" value="<?= $row['prod_id'] ?>">
                                                    <button type="submit" name="delete" class="btn btn-link p-0" 
                                                            onclick="return confirm('Are you sure you want to delete this product?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="no-record">
                            <i class="fas fa-box-open fa-4x text-muted mb-4"></i>
                            <h4>No Products Found</h4>
                            <p class="text-muted">You haven't added any products yet</p>
                            <a href="products.php?action=add" class="add-product-btn mt-3">
                                <i class="fas fa-plus me-2"></i>Add Your First Product
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Image preview functionality
        document.getElementById('image-upload')?.addEventListener('change', function(e) {
            const preview = document.getElementById('image-preview');
            const file = e.target.files[0];
            
            if (file && file.type.match('image.*')) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    if (!preview) {
                        const img = document.createElement('img');
                        img.id = 'image-preview';
                        img.className = 'product-image mb-2';
                        img.src = e.target.result;
                        document.querySelector('.mb-3').insertBefore(img, document.getElementById('image-upload'));
                    } else {
                        preview.src = e.target.result;
                    }
                }
                
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>
<?php ob_end_flush(); ?>