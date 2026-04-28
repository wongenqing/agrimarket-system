<?php
session_start();
include 'database.php';
include 'OrderClass.php';
include 'CustomerClass.php';
include 'NotificationClass.php';

if (!isset($_SESSION['customerID'])) {
  header("Location: login.php");
  exit();
}

$customerID = $_SESSION["customerID"] ?? null;

if ($customerID) {
  // Create Customer object
  $customer = new Customer($conn, $customerID);
  $notificationCount = $customer->getUnreadNotificationsCount();

  // Create Order object
  $order = new Order($conn, $customerID);
  $orderResult = $order->getOrders();
} else {
  $notificationCount = 0;
}

if (isset($_POST['receive'])) {
  $orderID = $_POST['orderID'];
  $vendorID = $_POST['vendorID'];

  $order = new Order($conn, $customerID);
  if ($order->updateOrderStatus($orderID, $vendorID)) {
    $_SESSION['message'] = "Order #$orderID has been marked as completed.";
  } else {
    $_SESSION['message'] = "Failed to update order status.";
  }

  echo "<script>window.location.href=window.location.href;</script>";
  exit();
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

    .account-container {
      display: flex;
      margin-top: 50px;
    }

    .sidebar {
      width: 250px;
      height: 300px;
      padding: 20px;
      background: #f8f9fa;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .sidebar h5 {
      font-weight: bold;
      color: #28a745;
      margin-bottom: 20px;
    }

    .sidebar ul {
      list-style-type: none;
      padding: 0;
    }

    .sidebar ul li {
      margin-bottom: 15px;
    }

    .sidebar ul li a {
      display: flex;
      align-items: center;
      text-decoration: none;
      font-size: 16px;
      font-weight: 500;
      color: #333;
      padding: 10px;
      border-radius: 5px;
      transition: background 0.3s, color 0.3s;
    }

    .sidebar ul li a i {
      margin-right: 10px;
      font-size: 18px;
    }

    .sidebar ul li a:hover {
      background: #28a745;
      color: #fff;
    }


    .account-details {
      flex-grow: 1;
      padding: 20px;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      margin-left: 20px;
      margin-bottom: 100px;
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
              <li><a class="dropdown-item" href="my_account.php"><i class="bi bi-person"></i>My Account</a></li>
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

  <div class="container account-container">

    <!-- Sidebar -->
    <div class="sidebar">
      <ul class="list-unstyled">
        <li><a href="customer_profile.php"><i class="bi bi-person"></i> My Account</a></li>
        <li><a href="customer_orders.php"><i class="bi bi-receipt"></i> My Orders</a></li>
        <li><a href="customer_resetpassword.php"><i class="bi bi-lock"></i> Reset Password</a></li>
      </ul>
    </div>
    <!-- Account Details -->
    <div class="account-details">
      <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-info">
          <?= $_SESSION['message'];
          unset($_SESSION['message']); ?>
        </div>
      <?php endif; ?>

      <?php
      $query = "
  SELECT 
    o.orderID,
    o.customerID,
    oi.status,
    p.vendorID,
    p.pname,
    p.image1,
    oi.quantity,
    oi.totalPrice,
    oi.productID,
    v.name  -- Add vendor name from the vendor table
  FROM ordereditems oi
  JOIN product p ON oi.productID = p.productID
  JOIN `order` o ON oi.orderID = o.orderID
  JOIN vendor v ON p.vendorID = v.vendorID  -- Join with vendor table
  ";

      $result = mysqli_query($conn, $query);

      $groupedOrders = [];

      while ($row = mysqli_fetch_assoc($result)) {
        $groupKey = $row['orderID'] . '_' . $row['vendorID'];

        if (!isset($groupedOrders[$groupKey])) {
          $groupedOrders[$groupKey] = [
            'orderID' => $row['orderID'],
            'customerID' => $row['customerID'],
            'vendorID' => $row['vendorID'],
            'vendorName' => $row['name'],  // Store the vendor name
            'status' => $row['status'],
            'products' => [],
            'quantities' => [],
            'prices' => [],
            'images' => []
          ];
        }

        $groupedOrders[$groupKey]['products'][] = $row['pname'];
        $groupedOrders[$groupKey]['quantities'][] = $row['quantity'];
        $groupedOrders[$groupKey]['prices'][] = number_format($row['totalPrice'], 2);
        $groupedOrders[$groupKey]['images'][] = $row['image1'];
        $groupedOrders[$groupKey]['productIDs'][] = $row['productID'];  // Add productID to the grouped order

      }
      ?>

      <div class="container my-4">
        <h3 class="fw-bold mb-3">My Orders</h3>

        <?php foreach ($groupedOrders as $order): ?>
          <div class="border p-3 rounded-3 mb-4 bg-white shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <div>
                <h6 class="fw-bold mb-1">#<?= htmlspecialchars($order['orderID']); ?> Order</h6>
                <small class="text-muted">Vendor: <?= htmlspecialchars($order['vendorName']); ?></small>
                <p style="font-weight:bold;color: blue;">Status: <?= htmlspecialchars($order["status"]); ?></p><br>
              </div>
            </div>

            <div class="row">
              <div class="col">
                <div class="table-responsive">
                  <table class="table table-striped">
                    <thead class="table-light">
                      <tr>
                        <th>Product Image</th>
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Total Amount (RM)</th>
                        <th>Action</th>
                      </tr>
                    </thead>

                    <tbody>
                      <?php for ($i = 0; $i < count($order['products']); $i++): ?>
                        <tr>
                          <td>
                            <img src="<?= htmlspecialchars($order['images'][$i]); ?>" alt="Product Image" style="width: 60px; height: 60px; object-fit: cover; border-radius: 6px; border: 1px solid #ccc;">
                          </td>
                          <td><?= htmlspecialchars($order['products'][$i]); ?></td>
                          <td><?= htmlspecialchars($order['quantities'][$i]); ?></td>
                          <td class="text-success"><?= htmlspecialchars($order['prices'][$i]); ?></td>
                          <td>
                            <?php if ($order['status'] == 'Completed') : ?>
                              <!-- Comment Button triggers modal -->
                              <button
                                class="btn btn-outline-primary btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#commentModal<?= $order['orderID'] . $i ?>">
                                Comment
                              </button>

                              <!-- Modal -->
                              <div class="modal fade" id="commentModal<?= $order['orderID'] . $i ?>" tabindex="-1" aria-labelledby="commentModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                  <form action="submit_review.php" method="POST" class="modal-content">
                                    <div class="modal-header">
                                      <h5 class="modal-title" id="commentModalLabel">Leave a Review</h5>
                                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>

                                    <div class="modal-body">
                                      <input type="hidden" name="orderID" value="<?= htmlspecialchars($order['orderID']); ?>">
                                      <input type="hidden" name="vendorID" value="<?= htmlspecialchars($order['vendorID']); ?>">
                                      <input type="hidden" name="productID" value="<?= isset($order['productIDs']) && isset($order['productIDs'][$i]) ? $order['productIDs'][$i] : ''; ?>">

                                      <input type="hidden" name="customerID" value="<?= isset($_SESSION['customerID']) ? $_SESSION['customerID'] : ''; ?>">

                                      <label for="rating">Rating:</label>
                                      <select name="rating" class="form-select" required>
                                        <option value="">Select Rating</option>
                                        <option value="5">⭐️⭐️⭐️⭐️⭐️</option>
                                        <option value="4">⭐️⭐️⭐️⭐️</option>
                                        <option value="3">⭐️⭐️⭐️</option>
                                        <option value="2">⭐️⭐️</option>
                                        <option value="1">⭐️</option>
                                      </select>

                                      <label for="comment" class="mt-2">Comment:</label>
                                      <textarea name="comment" class="form-control" required></textarea>
                                    </div>

                                    <div class="modal-footer">
                                      <button type="submit" class="btn btn-success">Submit</button>
                                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                  </form>
                                </div>
                              </div>
                            <?php endif; ?>
                          </td>
                        </tr>
                      <?php endfor; ?>
                    </tbody>
                  </table>
                </div>
                <div class="d-flex justify-content-end">
                  <form method="POST" action="">
                    <input type="hidden" name="orderID" value="<?= htmlspecialchars($order['orderID']); ?>">
                    <input type="hidden" name="vendorID" value="<?= htmlspecialchars($order['vendorID']); ?>">
                    <?php if ($order['status'] != 'Completed') : ?>
                      <button type="submit" name="receive" class="btn btn-success">Receive</button>
                    <?php else : ?>
                      <!-- Reorder All Products at Once -->
                      <a href="reorder.php?orderID=<?= htmlspecialchars($order['orderID']); ?>&vendorID=<?= htmlspecialchars($order['vendorID']); ?>" class="btn btn-warning">Reorder</a>
                    <?php endif; ?>
                  </form>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

    </div>

  </div>

  </div>

  <!-- Footer -->
  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>

</body>

</html>