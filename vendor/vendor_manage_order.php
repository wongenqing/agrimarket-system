<?php
// Start session
session_start();

// Include the database connection
include('database.php');

// Get user data from session
$vendor_id = $_SESSION['vendor_id'];
$vendor_status = $_SESSION['vendor_status'];
$subscription = $_SESSION['subscription'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Vendor Dashboard</title>
  <!-- Bootstrap CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <style>
    body {
      margin: 0;
      padding: 0;
      background: #f8f9fa;
      font-family: 'Arial', sans-serif;
      display: flex;
    }

    #sidebar {
      width: 230px;
      height: 100vh;
      background-color: #ffec96;
      padding: 20px;
      position: fixed;
      color: white;
      transition: width 0.3s;
    }

    #sidebar .navbar-brand img {
      height: 50px;
      margin-bottom: 20px;
    }

    #sidebar .nav-link {
      color: black;
      font-size: 16px;
      padding: 10px 15px;
      border-radius: 5px;
    }

    #sidebar .nav-link:hover {
      background-color: #94a95b;
    }

    #sidebar .nav-link.active {
      background-color: #94a95b;
      font-weight: bold;
    }

    #sidebar .nav-link i {
      margin-right: 10px;
      font-size: 1.2rem;
    }

    #content {
      margin-left: 230px;
      padding: 30px;
      width: 100%;
      margin-bottom: 50px;
    }

    .card {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    h2 {
      color: #3a4048;
      font-weight: bold;
    }

    .table {
      background-color: #ffffff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    .table thead {
      background-color: #d9e7b8;
      color: #374151;
      font-weight: bold;
    }

    .table th,
    .table td {
      vertical-align: middle;
      text-align: center;
      padding: 12px;
      border-bottom: 1px solid #e2e8f0;
    }

    .table td {
      font-size: 15px;
      color: #4b5563;
    }

    .table tbody tr:hover {
      background-color: #f1f5f9;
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
  <!-- Sidebar -->
  <div id="sidebar" class="p-3">
    <a class="navbar-brand" href="#"><img src="assets/logo.png" alt="Logo" /></a>
    <ul class="nav flex-column">
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="vendor_dashboard.php">
          <i class="bi bi-house-door"></i>Home
        </a>
      </li>
      <li class="nav-item mb-4">
        <a href="javascript:void(0);" class="nav-link d-flex align-items-center"
          onclick="<?php if ($vendor_status == 'Approved') echo 'window.location.replace(\'vendor_add_new_product.php\');'; ?>">
          <i class="bi bi-plus-circle"></i>Add New Product
        </a>
      </li>
      <?php
      if ($subscription == "Business") {
        echo '<li class="nav-item mb-4">';
        echo '<a class="nav-link d-flex align-items-center" href="vendor_report.php">';
        echo '<i class="bi bi-clipboard-data"></i>Report';
        echo '</a></li>';
      }
      ?>
      <li class="nav-item mb-4">
        <a class="nav-link active d-flex align-items-center" href="vendor_manage_order.php">
          <i class="bi bi-receipt"></i>Manage Order
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="javascript:void(0);" onclick="window.location.replace('vendor_reply_comment.php');">
          <i class="bi bi-chat-dots"></i>Reply Comments
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="vendor_profile.php">
          <i class="bi bi-person"></i>My Account
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="javascript:void(0);" onclick="window.location.replace('vendor_company_profile.php');">
          <i class="bi bi-building"></i>My Company
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="logout.php">
          <i class="bi bi-box-arrow-left"></i>Logout
        </a>
      </li>
    </ul>
  </div>

  <!-- Main Content -->
  <div id="content">
    <h2>Welcome to Vendor Dashboard</h2>
    <div class="card">
      <?php
      $query = "
     SELECT o.customerID, p.pname, oi.quantity, oi.totalPrice, oi.orderedItemID, oi.status, o.orderID
     FROM ordereditems oi
     JOIN product p ON oi.productID = p.productID
     JOIN `order` o ON oi.orderID = o.orderID
     WHERE p.vendorID = '$vendor_id' 
     AND oi.status NOT IN ('Shipped', 'In Transit', 'Out of Delivery', 'Delivered', 'Completed')
     ";


      $result = mysqli_query($conn, $query);

      if (mysqli_num_rows($result) > 0) {
        echo "<h4 class='mb-3'>Pending Orders</h4>";
        echo "<table class='table table-bordered'>";
        echo "<thead class='table-light'>
          <tr>
            <th>Order ID</th>
            <th>Customer ID</th>
            <th>Products</th>
            <th>Quantities</th>
            <th>Total Prices (MYR)</th>
            <th>Action</th>
          </tr>
        </thead><tbody>";

        // Group items by orderID
        $orders = [];
        while ($row = mysqli_fetch_assoc($result)) {
          $orderID = $row['orderID'];
          if (!isset($orders[$orderID])) {
            $orders[$orderID] = [
              'customerID' => $row['customerID'],
              'items' => []
            ];
          }
          $orders[$orderID]['items'][] = $row;
        }

        // Display grouped rows
        foreach ($orders as $orderID => $order) {
          $productNames = '';
          $quantities = '';
          $prices = '';

          foreach ($order['items'] as $item) {
            $productNames .= $item['pname'] . "<br/>";
            $quantities .= $item['quantity'] . "<br/>";
            $prices .= number_format($item['totalPrice'], 2) . "<br/>";
          }

          echo "<tr>
            <td>$orderID</td>
            <td>{$order['customerID']}</td>
            <td>$productNames</td>
            <td>$quantities</td>
            <td>$prices</td>
            <td>
              <form action='ship_order.php' method='POST' onsubmit='confirmShipOrder(event);'>
                <input type='hidden' name='orderID' value='$orderID'>
                <button type='submit' class='btn btn-sm btn-success'>Ship</button>
              </form>
            </td>
          </tr>";
        }

        echo "</tbody></table>";
      } else {
        echo "<p>No orders found for your products yet.</p>";
      }
      ?>
    </div>
  </div>

  <script>
    function confirmShipOrder(event) {
      if (!confirm("Are you sure you want to ship all items in this order?")) {
        event.preventDefault();
      }
    }
  </script>

  <!-- Footer -->
  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>
</body>

</html>