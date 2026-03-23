<?php
ob_start(); // Start buffering output at the top
session_start();
require 'db.php';

// Authentication check
if (!isset($_SESSION['aid'])) {
    header("Location: home.php");
    exit;
}

$aid = $_SESSION['aid'];

// Query to verify artist by contact number
$qu = "SELECT aid FROM tbl_artist WHERE aid = '$aid'";
$res = mysqli_query($mysql, $qu);

if ($res && mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_assoc($res);
    $id = $row['aid'];
    // Now $id has the artist_id from the database
} else {
    // Handle case where no artist is found with that contact number
    echo "Artist not found.";
    exit;
}

if (isset($_REQUEST['submit'])) {
    $name = $_REQUEST['product_name'];
    $qty = $_REQUEST['product_qty'];
    $price = $_REQUEST['product_price'];
    $pp = $_FILES['product_image']['name'];
    $location = $_FILES['product_image']['tmp_name'];

    require 'db.php';

    $q = "INSERT INTO tbl_prod VALUES ('null', '$name', '$pp', '$qty','$price','Pending','$id')";
    if (mysqli_query($mysql, $q)) {
        move_uploaded_file($location, "../artist/productimage/" . $pp);

        header("Location: products.php");
        exit; // stop script after redirection
    } else {
        echo "Failed to add product";
    }
}

ob_end_flush(); // Send output only after all header() calls
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Roboto&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Roboto', sans-serif;
            background: #fafafa;
            /* Clean dashboard background */
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background-color: #fff;
            padding: 30px 35px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            width: 420px;
            max-width: 90%;
            transition: box-shadow 0.3s ease;
        }

        .container:hover {
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12);
        }

        h2 {
            font-family: 'Playfair Display', serif;
            color: #FF69B4;
            font-size: 1.9rem;
            margin-bottom: 20px;
            text-align: center;
        }

        label {
            display: block;
            color: #333;
            font-size: 0.95rem;
            margin-bottom: 8px;
            margin-top: 18px;
        }

        input[type="text"],
        input[type="number"] {
            width: 90%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            background-color: #fefefe;
            font-size: 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        input[type="text"]:focus,
        input[type="number"]:focus {
            border-color: #FF69B4;
            box-shadow: 0 0 6px rgba(255, 105, 180, 0.3);
            outline: none;
        }

        .custom-file-upload {
            display: inline-block;
            width: 100%;
            padding: 12px 0;
            background-color: #FF69B4;
            color: #fff;
            border-radius: 10px;
            font-size: 0.95rem;
            text-align: center;
            cursor: pointer;
            margin-top: 8px;
            transition: background-color 0.3s ease;
            border: none;
        }

        .custom-file-upload:hover {
            background-color: #e05d9c;
        }

        input[type="file"] {
            display: none;
        }

        button {
            width: 100%;
            padding: 14px 0;
            background-color: #FF69B4;
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 25px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        button:hover {
            background-color: #e05d9c;
            transform: translateY(-1px);
        }

        .back-btn {
            position: absolute;
            top: 20px;
            right: 20px;

            display: inline-block;
            padding: 14px 28px;
            /* Hot pink */
            color: black;
            text-decoration: none;
            border-radius: 50px;
            /* Super round = bubbly */
            font-family: 'Lato', sans-serif;
            /* Playful font */
            font-size: 18px;
            font-weight: 400;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            /* Soft pink glow */
            letter-spacing: 1px;
            z-index: 1000;
            /* Ensure it stays on top */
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


        @media (max-width: 500px) {
            .container {
                padding: 25px;
            }

            h2 {
                font-size: 1.6rem;
            }
        }
    </style>

</head>

<body>
    <header>
        <?php
        require 'navbar.php';
        ?>
    </header>
    <div class="container">
        <h2>Add New Product</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <label for="product_name">Product Name:</label>
            <input type="text" id="product_name" name="product_name" required>

            <label for="product_qty">Product Quantity:</label>
            <input type="number" id="product_qty" name="product_qty" min="10" required>

            <label for="product_price">Product Price:</label>
            <div style="display: flex; align-items: center;">
                <span style="font-size: 18px; margin-right: 5px;">₹</span>
                <input type="number" id="product_price" name="product_price" min="20" placeholder="20" required>
            </div>

            <label for="product_image">Product Image:</label>
            <label class="custom-file-upload" style="width: 98%;">
                Choose File
                <input type="file" id="product_image" name="product_image" required>
            </label>

            <button type="submit" name="submit">Add Product</button>
        </form>
    </div>

</body>

</html>