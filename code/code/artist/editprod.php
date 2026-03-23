<?php
session_start();
require 'db.php';

// Check if product ID is provided
if (!isset($_GET['no'])) {
    header("Location: products.php");
    exit();
}

$no = $_GET['no'];
$q = "SELECT * FROM tbl_prod WHERE prod_id='$no'";
$res = mysqli_query($mysql, $q);

// Check if product exists
if (!$res || mysqli_num_rows($res) == 0) {
    header("Location: products.php");
    exit();
}

$r = mysqli_fetch_assoc($res);

if (isset($_POST['submit'])) {
    // Use null coalescing operator to provide defaults if keys don't exist
    $name = mysqli_real_escape_string($mysql, $_POST['name'] ?? '');
    $price = mysqli_real_escape_string($mysql, $_POST['price'] ?? 0);
    $qty = mysqli_real_escape_string($mysql, $_POST['qty'] ?? 0);

    // Profile picture logic
    $pp = $r['image']; // Default to current image
    
    if (isset($_FILES['pp']) && $_FILES['pp']['error'] == UPLOAD_ERR_OK) {
        $pp = basename($_FILES['pp']['name']);
        $location = $_FILES['pp']['tmp_name'];
        $target = "productimage/" . $pp;
        
        // Validate file type and size
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($pp, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            move_uploaded_file($location, $target);
        } else {
            echo "<script>alert('Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.');</script>";
            $pp = $r['image']; // Revert to original image
        }
    }

    // Update query
    $query = "UPDATE tbl_prod SET 
        prod_name='$name', 
        image='$pp',
        prod_qty='$qty',  
        prod_price='$price'
        WHERE prod_id='$no'";

    if (mysqli_query($mysql, $query)) {
        header("Location: products.php");
        exit();
    } else {
        echo "<script>alert('Failed to update product: " . mysqli_error($mysql) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Products</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
            background: #ffeef4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            display: flex;
            width: 600px;
            background: white;
            border-radius: 15px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1);
            padding: 40px;
        }

        .left-section {
            width: 60%;
        }

        .right-section {
            width: 40%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
        }

        h1 {
            font-family: 'Pacifico', cursive;
            color: #FF69B4;
            text-align: center;
        }

        label {
            display: block;
            color: #d63384;
            font-size: 1rem;
            margin-bottom: 5px;
            font-weight: 500;
        }

        img {
            width: 80px;
            height: 80px;
            border-radius: 20%;
            margin-bottom: 10px;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 2px solid #ffb6c1;
            border-radius: 8px;
            background-color: #fff0f6;
            font-size: 1rem;
            margin-bottom: 10px;
        }

        .form-group {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .form-group img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            margin-left: 10px;
        }

        input[type="text"],
        input[type="number"] {
            width: 90%;
            padding: 8px;
            border: 2px solid #ffb6c1;
            border-radius: 50px;
            background-color: #fff0f6;
            font-size: 1rem;
            margin-bottom: 10px;
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        input[type="email"]:focus {
            border-color: #FF69B4;
            background-color: #ffe6f0;
            outline: none;
        }

        .product-image {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 10px;
        }

        .custom-file-upload,
        button {
            width: 100%;
            padding: 10px;
            background-color: #FF69B4;
            color: #fff;
            border-radius: 50px;
            font-size: 1rem;
            text-align: center;
            cursor: pointer;
            margin-top: 10px;
        }

        .custom-file-upload:hover {
            background-color: #e05d9c;
            box-shadow: 0 12px 20px rgba(224, 93, 156, 0.3);
        }

        input[type="file"] {
            display: none;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #FF69B4;
            color: #fff;
            border: none;
            border-radius: 20px;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 15px;
        }

        button:hover {
            background-color: #e05d9c;
            box-shadow: 0 12px 20px rgba(224, 93, 156, 0.3);
            transform: translateY(-3px) scale(1.02);
        }

        button:active {
            transform: translateY(0) scale(0.98);
            box-shadow: 0 6px 10px rgba(224, 93, 156, 0.3);
        }

        @keyframes popIn {
            0% {
                transform: scale(0.8);
                opacity: 0;
            }

            80% {
                transform: scale(1.05);
                opacity: 1;
            }

            100% {
                transform: scale(1);
            }
        }

        @media (max-width: 500px) {
            .container {
                padding: 25px;
            }

            h2 {
                font-size: 1.5rem;
            }
        }

        .back-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            display: inline-block;
            padding: 14px 28px;
            color: black;
            text-decoration: none;
            border-radius: 50px;
            font-family: 'Lato', sans-serif;
            font-size: 18px;
            font-weight: 400;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            letter-spacing: 1px;
            z-index: 1000;
        }

        .back-btn:hover {
            background-color: #e754a0;
            box-shadow: 0 15px 20px rgba(231, 84, 160, 0.4);
            transform: translateY(-5px) scale(1.05);
        }

        .back-btn:active {
            transform: translateY(0) scale(0.98);
            box-shadow: 0 6px 10px rgba(231, 84, 160, 0.4);
        }
    </style>
</head>

<body>
    <header>
        <?php require 'navbar.php'; ?>
    </header>
    <div class="container">
        <div class="left-section">
            <h1>Edit Product</h1>
            <form action="" method="POST" enctype="multipart/form-data">
                <label for="name">Product Name:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($r['prod_name']); ?>">

                <label for="product_qty">Product Quantity:</label>
                <input type="number" id="product_qty" name="qty" min="1" value="<?php echo htmlspecialchars($r['prod_qty']); ?>">

                <label for="product_price">Product Price:</label>
                <div style="display: flex; align-items: center;">
                    <span style="font-size: 18px; margin-right: 5px;">₹</span>
                    <input type="number" id="product_price" name="price" min="1" value="<?php echo htmlspecialchars($r['prod_price']); ?>" style="width:85%;">
                </div>
        </div>

        <div class="right-section">
            <label>Current Product Image:</label>
            <img src="productimage/<?php echo htmlspecialchars($r['image']); ?>" alt="Product Image" onerror="this.src='productimage/default.jpg'">

            <label for="pp">Change Image (optional):</label>
            <label class="custom-file-upload">
                Choose File
                <input type="file" id="pp" name="pp" accept="image/*">
            </label>

            <button type="submit" name="submit">Update</button>
            </form>
        </div>
    </div>
</body>
</html>