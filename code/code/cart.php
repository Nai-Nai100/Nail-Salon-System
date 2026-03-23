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
$sql = "SELECT * FROM tbl_cart WHERE user_id = '$user_id'";
$result = mysqli_query($mysql, $sql);

// Initialize variables for summary calculations
$subtotal = 0;
$shipping = 0; // Assuming free shipping for now
$total = 0;

// Calculate subtotal
if (mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
    $subtotal += (float)$row['prod_price']; // Initial subtotal calculation
  }
}

// Calculate total
$total = $subtotal + $shipping;
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Shopping Cart</title>
  <link rel="stylesheet" href="cart.css">
  <script defer src="cart.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css ">
  <style>
    a {
      text-decoration: none;
    }
    .checkout-btn{
      width: 50%;
      text-align: center;
      margin-left: 80px;
    }
  </style>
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
    <section class="section section-gray">
      <div class="section-container">
        <h1 class="section-title">Shopping Cart🛒</h1>
        <div class="cart-grid">
          <!-- Cart Items -->
          <div class="cart-items">
            <?php
            // Reset the result pointer to loop through the result again
            mysqli_data_seek($result, 0);

            if (mysqli_num_rows($result) > 0) {
              while ($row = mysqli_fetch_assoc($result)) {
                echo '<div class="cart-item" data-id="' . $row['product_id'] . '" data-price="' . $row['prod_price'] . '">';
                echo '<div class="cart-item-info">';
                echo '<h4 class="item-title">' . $row['prod_name'] . '</h4>';
                echo '<p class="item-price">₹' . $row['prod_price'] . '</p>';
                echo '</div>';
              
                echo '<div class="cart-item-subtotal">₹' . $row['prod_price'] . '</div>';
                echo '<button class="remove-btn" onclick="removeItem(this)">✕</button>';
                echo '</div>';
              }
            } else {
              echo '<p>Your cart is empty.</p>';
            }
            ?>
          </div>

          <!-- Cart Summary -->
          <div class="cart-summary">
            <h3 class="summary-title">Cart Totals</h3>
            <div class="summary-item">
              <span>Subtotal:</span>
              <span id="subtotal">₹<?php echo number_format($subtotal, 2); ?></span>
            </div>
            <div class="summary-item">
              <span>Shipping:</span>
              <span>₹<?php echo number_format($shipping, 2); ?></span>
            </div>
            <div class="summary-total">
              <span>Total:</span>
              <span id="total">₹<?php echo number_format($total, 2); ?></span>
            </div>
            <a href="payment.php?product_price=<?php echo $total; ?>" class="button checkout-btn">Proceed To Checkout</a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      updateCartTotal(); // Initial total update

      // Attach event listeners to qty buttons
     

      // Update subtotal when quantity is manually changed
      document.querySelectorAll(".qty-input").forEach((input) => {
        input.addEventListener("input", function() {
          if (this.value < 1 || isNaN(this.value)) this.value = 1; // Ensure quantity is at least 1
          updateItemSubtotal(this); // Update the subtotal and total
        });
      });

      // Function to update subtotal for each item
      function updateItemSubtotal(input) {
        let cartItem = input.closest(".cart-item");
        let unitPrice = parseFloat(cartItem.dataset.price); // Get unit price from data attribute
        let qty = parseInt(input.value);
        let newSubtotal = unitPrice * qty;

        // Update the subtotal display for the item
        cartItem.querySelector(".cart-item-subtotal").textContent = `₹${newSubtotal.toFixed(2)}`;
        updateCartTotal(); // Update the cart total
      }

      // Function to update cart total
      function updateCartTotal() {
        let subtotal = 0;
        document.querySelectorAll(".cart-item-subtotal").forEach((subtotalElement) => {
          subtotal += parseFloat(subtotalElement.textContent.replace("₹", ""));
        });

        let shipping = 0; // Update this if shipping logic changes
        let total = subtotal + shipping;

        // Update the subtotal and total display
        document.getElementById("subtotal").textContent = `₹${subtotal.toFixed(2)}`;
        document.getElementById("total").textContent = `₹${total.toFixed(2)}`;
      }

      // Handle item removal
      document.querySelectorAll(".remove-btn").forEach((button) => {
        button.addEventListener("click", function() {
          let cartItem = this.closest(".cart-item");
          let productName = cartItem.querySelector(".item-title").textContent;

          if (confirm(`Are you sure you want to remove "${productName}" from the cart?`)) {
            let product_Id = cartItem.dataset.id;

            // Send AJAX request to remove item from database
            fetch("remove_from_cart.php", {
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
    });
  </script>
</body>

</html>