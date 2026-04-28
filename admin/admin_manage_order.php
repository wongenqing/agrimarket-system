<?php
// Start session
session_start();

// Include the database connection
include('database.php');

// Redirect if admin not logged in
if (!isset($_SESSION["adminID"])) {
  header("Location: login.php");
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin Dashboard</title>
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
    <a class="navbar-brand" href="#"><img src="assets/logo.png" alt="Logo"></a>
    <ul class="nav flex-column">
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="admin_dashboard.php">
          <i class="bi bi-house-door" class="me-2"></i>Home
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="admin_manage_vendor.php">
          <i class="bi bi-person-lines-fill" class="me-2"></i>Manage Vendor
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="admin_manage_product.php">
          <i class="bi bi-box-seam-fill" class="me-2"></i>Manage Product
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link active d-flex align-items-center" href="admin_manage_order.php">
          <i class="bi bi-receipt"></i>Manage Order
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="admin_report.php">
          <i class="bi bi-clipboard-data" class="me-2"></i>Report
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="admin_profile.php">
          <i class="bi bi-person" class="me-2"></i>My Account
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="admin_resetpassword.php">
          <i class="bi bi-lock" class="me-2"></i>Reset Password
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
    <h2>Welcome to Admin Dashboard</h2>
    <div class="card">
      <h3>Update Orders Status</h3>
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
        oi.quantity,
        oi.totalPrice
      FROM ordereditems oi
      JOIN product p ON oi.productID = p.productID
      JOIN `order` o ON oi.orderID = o.orderID
      WHERE oi.status != 'processing'  -- Exclude orders with status 'processing'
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
            'status' => $row['status'],
            'products' => [],
            'quantities' => [],
            'prices' => []
          ];
        }

        $groupedOrders[$groupKey]['products'][] = $row['pname'];
        $groupedOrders[$groupKey]['quantities'][] = $row['quantity'];
        $groupedOrders[$groupKey]['prices'][] = number_format($row['totalPrice'], 2);
      }
      ?>

      <table class="table">
        <thead>
          <tr>
            <th>Order ID</th>
            <th>Customer ID</th>
            <th>Vendor ID</th>
            <th>Products</th>
            <th>Quantities</th>
            <th>Total Prices (MYR)</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($groupedOrders as $order): ?>
            <tr>
              <td><?= $order['orderID']; ?></td>
              <td><?= $order['customerID']; ?></td>
              <td><?= $order['vendorID']; ?></td>
              <td>
                <?php foreach ($order['products'] as $product): ?>
                  <?= htmlspecialchars($product); ?><br>
                <?php endforeach; ?>
              </td>
              <td>
                <?php foreach ($order['quantities'] as $qty): ?>
                  <?= $qty; ?><br>
                <?php endforeach; ?>
              </td>
              <td>
                <?php foreach ($order['prices'] as $price): ?>
                  <?= $price; ?><br>
                <?php endforeach; ?>
              </td>
              <td><?= htmlspecialchars($order['status']); ?></td>
              <td>
                <form method="post" action="update_order.php">
                  <input type="hidden" name="orderID" value="<?= $order['orderID']; ?>">
                  <input type="hidden" name="vendorID" value="<?= $order['vendorID']; ?>">
                  <button type="button" class="btn btn-primary" onclick="updateStatus(<?= $order['orderID']; ?>, '<?= $order['status']; ?>')">Update Status</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

    </div>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>

  <script>
    function updateStatus(orderID, currentStatus) {
      let nextStatus;
      switch (currentStatus) {
        case 'In Transit':
          nextStatus = 'Out of Delivery';
          break;
        case 'Out of Delivery':
          nextStatus = 'Delivered';
          break;
        case 'Delivered':
          alert('Order already delivered!');
          return;
        default:
          nextStatus = 'In Transit';
      }

      console.log("Updating status for OrderID:", orderID, "to", nextStatus); // Debugging line

      fetch('update_order.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
          },
          body: `orderID=${orderID}&status=${nextStatus}` // Ensure 'vendorID' is also included if needed
        })
        .then(response => response.text())
        .then(result => {
          console.log(result); // Debugging line to check server response
          // Display pop-up message on successful update
          alert(`Order status updated to: ${nextStatus}`);
          location.reload(); // Reload to reflect the updated status
        })
        .catch(error => {
          console.error('Error updating status:', error);
        });
    }
  </script>
</body>

</html>