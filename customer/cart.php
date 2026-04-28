<?php
session_start();
include 'database.php';

if (!isset($_SESSION['customerID'])) {
  header("Location: login.php");
  exit();
}

$customerID = $_SESSION['customerID'];


include 'NotificationClass.php';
// Initialize Notification Class
$notification = new Notification($conn, $customerID);
$notificationCount = $notification->getUnreadCount();

if (isset($_SESSION['message'])) {
  echo "<script>alert('" . $_SESSION['message'] . "');</script>";
  unset($_SESSION['message']);
}

include 'CartClass.php';
// Cart
$cart = new Cart($conn, $customerID);
$cartID = $cart->getCartID();
$cartItems = $cart->getCartItems();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cartItemID'])) {
  // Get the cartItemID from POST request
  $cartItemID = $_POST['cartItemID'];

  try {
    $cart->removeItem($cartItemID);
    // Redirect or reload the page to reflect changes
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
  } catch (Exception $e) {
    echo "Error: " . $e->getMessage();
  }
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
    }

    .navbar .bi:hover {
      color: #28a745;
      transform: scale(1.2);
    }

    .navbar .bi {
      margin-right: 10px;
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

    .cart-table {
      width: 90%;
      margin: 30px auto;
      border-collapse: collapse;
      background-color: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.07);
    }

    h2 {
      margin: 30px 90px;
      font-size: 30px;
      font-weight: 700;
      color: #374151;
      position: relative;
    }

    .cart-table th,
    .cart-table td {
      padding: 15px 20px;
      text-align: center;
      font-size: 16px;
    }

    .cart-table th {
      background-color: #94a95b;
      color: #374151;
      font-weight: 600;
    }

    .cart-table a i {
      font-size: 20px;
      transition: color 0.2s ease, transform 0.2s ease;
    }

    .cart-table a i:hover {
      color: #c9302c;
      transform: scale(1.2);
    }


    .total-amount {
      text-align: right;
      margin: 20px 5%;
      font-size: 20px;
      font-weight: 600;
    }

    .quantity-btn {
      width: 35px;
      height: 35px;
      border-radius: 50%;
      font-size: 20px;
      color: #fff;
      background-color: #28a745;
      border: none;
      display: flex;
      justify-content: center;
      align-items: center;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .quantity-btn:hover {
      background-color: #218838;
      transform: scale(1.1);
    }

    .quantity-btn:focus {
      outline: none;
    }

    .quantity {
      font-size: 16px;
      font-weight: bold;
      color: #374151;
    }


    .checkout-btn {
      display: block;
      width: 220px;
      margin: 20px auto 50px;
      padding: 12px 0;
      text-align: center;
      background-color: #28a745;
      color: #fff;
      border-radius: 25px;
      text-decoration: none;
      font-size: 18px;
      transition: background-color 0.3s ease;
    }

    .checkout-btn:hover {
      background-color: #218838;
      color: #fff;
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

    .cart-img {
      width: 100px;
      height: auto;
      object-fit: contain;
    }

    table th,
    table td {
      vertical-align: middle;
    }

    .card {
      border-radius: 15px;
    }

    .card-body p {
      font-size: 16px;
      margin-bottom: 8px;
    }
  </style>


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
          <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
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

  <h2>Shopping Cart</h2>

  <?php
  $totalAmount = 0; // make sure this is initialized here
  $cartItems = $cart->getCartItems();
  ?>

  <?php if ($cartItems->num_rows > 0): ?>
    <table class="cart-table">
      <thead>
        <tr>
          <th>Image</th>
          <th>Product Name</th>
          <th>Unit Price</th>
          <th>Quantity</th>
          <th>Total Price</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($item = $cartItems->fetch_assoc()): ?>
          <?php $totalAmount += $item['totalPrice']; ?>
          <tr>
            <td><img src="<?php echo $item['image1']; ?>" class="cart-img" alt="Product Image"></td>
            <td><?php echo htmlspecialchars($item['pname']); ?></td>
            <td>RM <?php echo number_format($item['unitPrice'], 2); ?></td>
            <td>
              <div class="d-flex justify-content-center align-items-center">
                <!-- Decrease Button -->
                <button class="btn btn-sm btn-outline-secondary quantity-btn"
                  data-action="decrease"
                  data-id="<?php echo $item['cartItemID']; ?>">-</button>

                <!-- Display Quantity (No Input) -->
                <span class="mx-2 quantity" id="quantity-<?php echo $item['cartItemID']; ?>">
                  <?php echo $item['quantity']; ?>
                </span>

                <!-- Increase Button -->
                <button class="btn btn-sm btn-outline-secondary quantity-btn"
                  data-action="increase"
                  data-id="<?php echo $item['cartItemID']; ?>">+</button>
              </div>
            </td>
            <td id="total-<?php echo $item['cartItemID']; ?>">
              RM <?php echo number_format($item['totalPrice'], 2); ?>
            </td>
            <td>
              <form action="cart.php" method="POST" onsubmit="return confirm('Are you sure you want to remove this item?');">
                <input type="hidden" name="cartItemID" value="<?php echo $item['cartItemID']; ?>">
                <button type="submit" class="btn btn-link text-danger" title="Remove Item">
                  <i class="bi bi-trash3-fill"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>

    <?php
    $deliveryFee = 5.00;
    $grandTotal = $totalAmount + $deliveryFee;
    ?>
    <div class="container my-4">
      <div class="row justify-content-end">
        <div class="col-md-4">
          <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-dark fw-bold">
              Cart Summary
            </div>
            <div class="card-body" style="margin-bottom: 50px;">
              <p>Subtotal: <span class="float-end" id="subtotal">RM <?= number_format($totalAmount, 2) ?></span></p>

              <p>Delivery Fee: <span class="float-end">RM <?= number_format($deliveryFee, 2) ?></span></p>
              <hr>
              <h5>Grand Total: <span class="float-end" id="grandtotal">RM <?= number_format($grandTotal, 2) ?></span></h5>
              <a href="checkout_summary.php" class="btn btn-success w-100 mt-3">Proceed to Checkout</a>
            </div>
          </div>
        </div>
      </div>
    </div>

  <?php else: ?>
    <p style="margin-left: 100px;">Your cart is empty.</p>
  <?php endif; ?>

  <?php
  // Step 1: Get productIDs in cart
  $cartProductIDs = [];
  $getProductIDs = $conn->prepare("SELECT productID FROM cartitems WHERE cartID = ?");
  $getProductIDs->bind_param("i", $cartID);
  $getProductIDs->execute();
  $productResult = $getProductIDs->get_result();

  while ($row = $productResult->fetch_assoc()) {
    $cartProductIDs[] = $row['productID'];
  }

  if (!empty($cartProductIDs)) {
    // Step 2: Get categoryIDs of these products
    $placeholders = implode(',', array_fill(0, count($cartProductIDs), '?'));
    $types = str_repeat('i', count($cartProductIDs));

    $getCategories = $conn->prepare("SELECT DISTINCT categoryID FROM product WHERE productID IN ($placeholders)");
    $getCategories->bind_param($types, ...$cartProductIDs);
    $getCategories->execute();
    $categoryResult = $getCategories->get_result();

    $categoryIDs = [];
    while ($row = $categoryResult->fetch_assoc()) {
      $categoryIDs[] = $row['categoryID'];
    }

    if (!empty($categoryIDs)) {
      $catPlaceholders = implode(',', array_fill(0, count($categoryIDs), '?'));
      $catTypes = str_repeat('i', count($categoryIDs));

      // Step 3: Fetch similar products from other vendors (not in cart)
      $query = "
          SELECT p.productID, p.pname, p.unitPrice, p.image1 
          FROM product p 
          WHERE p.categoryID IN ($catPlaceholders) 
          AND p.productID NOT IN ($placeholders)
          LIMIT 6
        ";

      $stmt = $conn->prepare($query);
      $finalTypes = $catTypes . $types;
      $stmt->bind_param($finalTypes, ...array_merge($categoryIDs, $cartProductIDs));
      $stmt->execute();
      $similarProducts = $stmt->get_result();

      if ($similarProducts->num_rows > 0) {
        echo '<div class="container my-5">';
        echo '<h4 class="mb-4">You may also like</h4>';
        echo '<div class="row row-cols-1 row-cols-md-3 g-4">';

        while ($product = $similarProducts->fetch_assoc()) {
          echo '<div class="col">';
          echo '<div class="card h-100 shadow-sm">';
          echo '<img src="' . $product['image1'] . '" class="card-img-top mx-auto d-block" style="width: 150px; height: 150px; object-fit: contain;" alt="' . $product['pname'] . '">';
          echo '<div class="card-body">';
          echo '<h5 class="card-title">' . $product['pname'] . '</h5>';
          echo '<p class="card-text text-success">RM ' . number_format($product['unitPrice'], 2) . '</p>';
          echo '<form action="product_details.php" method="GET">';
          echo '<input type="hidden" name="id" value="' . $product['productID'] . '">';
          echo '<button type="submit" class="btn btn-outline-success btn-sm">View Product</button>';
          echo '</form>';
          echo '</div></div></div>';
        }

        echo '</div></div>';
      }
    }
  }
  ?>


  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $(document).ready(function() {
      $('.quantity-btn').click(function() {
        var action = $(this).data('action');
        var cartItemID = $(this).data('id');

        $.ajax({
          url: 'update_quantity.php',
          type: 'POST',
          data: {
            action: action,
            cartItemID: cartItemID
          },
          success: function(response) {
            var data = JSON.parse(response);

            if (data.success) {
              // Update quantity
              $('#quantity-' + cartItemID).text(data.newQuantity);
              // Update item total price
              $('#total-' + cartItemID).text('RM ' + parseFloat(data.itemTotal).toFixed(2));
              // Update cart summary
              $('#subtotal').text('RM ' + parseFloat(data.subtotal).toFixed(2));
              $('#grandtotal').text('RM ' + parseFloat(data.grandTotal).toFixed(2));
            }
          }
        });
      });
    });
  </script>

</body>

</html>