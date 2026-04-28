<?php
session_start();
if (!isset($_SESSION["customerID"])) {
  header("Location: login.php");
  exit();
}

include 'database.php';
include 'WishlistClass.php';
$customerID = $_SESSION["customerID"];
$wishlist = new Wishlist($conn, $customerID);

include 'CartClass.php';
$cart = new Cart($conn, $customerID);

$customerID = $_SESSION["customerID"] ?? null;

include 'NotificationClass.php';
// Initialize Notification Class
$notification = new Notification($conn, $customerID);
$notificationCount = $notification->getUnreadCount();

// Handle Add to Cart form submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["addToCart"])) {
  try {
    $productID = $_POST["productID"];
    $quantity = $_POST["quantity"] ?? 1;

    // Add to cart
    $cart->addItem($productID, $quantity);

    // JavaScript pop-up message and redirect to cart.php
    echo "<script type='text/javascript'>
            alert('Item added to cart successfully!');
            window.location.href = 'cart.php'; 
          </script>";
    exit();
  } catch (Exception $e) {
    $error = $e->getMessage();
    echo "<script type='text/javascript'>alert('Error: $error');</script>";
  }
}

// Handle removing a product from the wishlist
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['removeProductID'])) {
  $removeProductID = $_POST['removeProductID'];
  $wishlist->removeProduct($removeProductID);

  // Show popup message
  echo "<script type='text/javascript'>alert('Product removed from wishlist!');</script>";
  echo "<script type='text/javascript'>window.location.href='wishlist.php';</script>";
  exit();
}

// Fetch wishlist products for display
$customerID = $_SESSION["customerID"] ?? null;
if ($customerID) {
  $result = $wishlist->viewWishlist($customerID);
} else {
  $result = false;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AgriMarket</title>

  <!-- Bootstarp CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  <style>
    body {
      margin: 0;
      padding: 0;
      background: #ffffff;
      font-family: 'Arial', sans-serif;
    }

    .navbar-nav .nav-link {
      font-size: 18px;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    .navbar-nav .nav-link:hover {
      color: #28a745 !important;
    }

    .navbar .bi {
      font-size: 18px;
      color: #555;
      transition: color 0.3s ease, transform 0.2s ease;
      margin-right: 10px;
    }

    .navbar .bi:hover {
      color: #28a745;
      transform: scale(1.2);
    }

    .dropdown-toggle::after {
      display: none !important;
    }

    .badge {
      font-size: 0.5rem;
      width: 1rem;
      height: 1rem;
      line-height: 0.8rem;
      font-weight: bold;
      border-radius: 50%;
      text-align: center;
      right: -0.25rem;
      margin: 3px -10px;
    }

    .wishlist-page {
      padding: 40px;
    }

    .wishlist-container {
      display: flex;
      flex-wrap: wrap;
      /* Center cards horizontally */
      gap: 20px;
      margin-left: 50px;
    }

    .wishlist-card {
      display: inline-block;
      flex-direction: column;
      align-items: center;
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 20px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      text-align: center;
      max-width: 250px;
      /* Fixed width */
      margin-left: 0;
      margin-right: 50px;
      /* Align to the left */
    }

    .wishlist-img {
      width: 80%;
      /* Make image smaller */
      max-width: 150px;
      /* Adjust max-width */
      height: auto;
      object-fit: cover;
      border-radius: 5px;
      margin-bottom: 10px;
      /* Reduced margin */
    }


    .wishlist-details {
      width: 100%;
      font-size: 14px;
      /* Adjust text size for a smaller card */
    }

    .wishlist-details form {
      display: block;
      margin: 5px 0;
    }

    .footer {
      background-color: #969FAA;
      text-align: center;
      font-size: 14px;
      color: #ffffff;
      position: fixed;
      width: 100%;
      bottom: 0;
      left: 0;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .footer p {
      margin: 0;
      font-size: 13px;
      color: #374151;
    }
  </style>

</head>

<body>

  <!-- Navigation Bar -->
  <nav class="navbar navbar-expand-lg navbar-light" style="background-color: #ffec96;">
    <div class="container-fluid">
      <a class="navbar-brand" href="#"><img src="assets/logo.png" alt="Logo" width="160"></a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Navigation Links -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mx-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
          <li class="nav-item"><a class="nav-link" href="vendor.php">Vendor</a></li>
          <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
        </ul>
      </div>

      <!-- Icons -->
      <div class="d-flex align-items-center ms-auto">
        <a href="cart.php" class="me-2"><i class="bi bi-cart"></i></a>
        <a href="wishlist.php" class="me-2"><i class="bi bi-heart-fill"></i></a>
        <a href="notification.php" class="me-2 position-relative">
          <i class="bi bi-bell-fill"></i>
          <?php if ($notificationCount > 0): ?>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
              <?php echo $notificationCount; ?>
            </span>
          <?php endif; ?>
        </a>
        <!-- User Dropdown -->
        <div class="dropdown">
          <a href="#" class="dropdown-toggle d-flex align-items-center text-dark text-decoration-none me-2" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
            <?php if (!empty($_SESSION['userID'])): ?>
              <li><a class="dropdown-item" href="customer_profile.php"><i class="bi bi-person"></i>My Account</a></li>
              <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-left"></i>Logout</a></li>
            <?php else: ?>
              <li><a class="dropdown-item" href="login.php">Login</a></li>
              <li><a class="dropdown-item" href="register_customer.php">Register as Customer</a></li>
              <li><a class="dropdown-item" href="register_vendor.php">Register as Vendor</a></li>
            <?php endif; ?>
          </ul>
        </div>
      </div>
    </div>
  </nav>
  </div>

  <!-- Wishlist Content -->
  <div class="wishlist-page">
    <h2 class="mb-4" style="margin-left: 50px;">My Wishlists</h2>
    <?php if ($result->num_rows > 0): ?>
      <div class="row wishlist-container">
        <?php while ($product = $result->fetch_assoc()): ?>
          <div class="wishlist-card">
            <img src="<?= ltrim($product['image1'], './') ?>" class="wishlist-img" alt="<?= htmlspecialchars($product['pname']) ?>">

            <div class="wishlist-details">
              <h6><?= htmlspecialchars($product['pname']) ?></h6>
              <p class="text-success fw-bold">RM <?= number_format($product['unitPrice'], 2) ?></p>

              <!-- Add to Cart Form -->
              <form method="post" style="display:inline;">
                <input type="hidden" name="productID" value="<?= $product['productID'] ?>">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" name="addToCart" class="btn btn-success btn-sm">Add to Cart</button>
              </form>


              <!-- Remove from Wishlist Form -->
              <form action="wishlist.php" method="post" style="display: inline;">
                <input type="hidden" name="removeProductID" value="<?= $product['productID'] ?>">
                <button type="submit" class="btn btn-danger btn-sm">Remove</button>
              </form>

            </div>
          </div>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <p style="margin-left: 50px;">Your wishlist is currently empty.</p>
    <?php endif; ?>
  </div>

  <script>
    function showPopup(message) {
      const popup = document.createElement("div");
      popup.className = "custom-popup";
      popup.innerHTML = `
    <span class="popup-close" onclick="closePopup(this)">X</span>
    ${message}
  `;

      document.body.appendChild(popup);

      setTimeout(() => {
        popup.classList.add("show");
      }, 100);

      // Auto-close the popup after the animation time (3s)
      setTimeout(() => {
        closePopup(popup);
      }, 3000);
    }

    // Function to close the popup
    function closePopup(popupElement) {
      popupElement.classList.remove("show");
      setTimeout(() => {
        popupElement.remove();
      }, 300);
    }
  </script>


  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>
</body>

</html>