<?php
session_start();
require 'db.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
  // Redirect to login if user is not logged in
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// Fetch cart items for the logged-in user from the database
$sql = "SELECT * FROM tbl_wishlist WHERE user_id = '$user_id'";
$result = mysqli_query($mysql, $sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Shopping Cart</title>
  <link rel="stylesheet" href="cart.css" />
  <script defer src="cart.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
  <!-- Navigation -->
  <nav class="nav">
    <div class="nav-container">
      <div class="nav-content">
        <div class="nav-logo">
          <span class="logo-text">Glossify</span>
        </div>
        <div class="nav-links">
          <a href="home.php" class="nav-link active">Home</a>
          <a href="shop.php" class="nav-link">Shop</a>
        </div>
        <div class="nav-icons">
          <a href="wishlist.php" class="icon-button"><i class="fa fa-heart wishlist-icon"></i></a>
          <a href="cart.php" class="icon-button"><i class="fa fa-shopping-cart"></i></a>
        </div>
      </div>
    </div>
  </nav>

  <main>
    <section class="section-container">
    <h1 class="section-title">Wishlist💟</h1>
        <div class="cart-grid">
          <!-- Cart Items -->
          <div class="cart-items">
            <?php
            // Reset the result pointer to loop through the result again
            mysqli_data_seek($result, 0);

            if (mysqli_num_rows($result) > 0) {
              while ($row = mysqli_fetch_assoc($result)) {
                echo '<div class="cart-item" data-id="' . $row['product_id'] . '" data-price="' . $row['price'] . '">';
                echo '<div class="cart-item-info">';
                echo '<h4 class="item-title">' . $row['name'] . '</h4>';
                echo '<p class="item-price">₹' . $row['price'] . '</p>';
                echo '</div>';
                echo '<button class="remove-btn" onclick="removeItem(this)">✕</button>';
                echo '</div>';
              }
            } else {
              echo '<p>Your cart is empty.</p>';
            }
            ?>
          </div>
        </div>
      </div>
    </section>
  </main>

  <script>
      // Handle item removal
      document.querySelectorAll(".remove-btn").forEach((button) => {
        button.addEventListener("click", function() {
          let cartItem = this.closest(".cart-item");
          let productName = cartItem.querySelector(".item-title").textContent;

          if (confirm(`Are you sure you want to remove "${productName}" from the cart?`)) {
            let product_Id = cartItem.dataset.id;

            // Send AJAX request to remove item from database
            fetch("remove_wishlist.php", {
                method: "POST",
                headers: {
                  "Content-Type": "application/x-www-form-urlencoded",
                },
                body: `product_id=${product_Id}`,
              })
              .then(response => response.text())
              .then(data => {
                if (data.trim() === "success") {
                  cartItem.remove(); // Remove item from UI
                  updateCartTotal(); // Recalculate total price
                } else {
                  alert("Failed to remove item.");
                }
              })
              .catch(error => console.error("Error:", error));
          }
        });
      });
  </script>
</body>

</html>