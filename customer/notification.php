<?php
session_start();
include('database.php');

// Check if customer is logged in
if (!isset($_SESSION["customerID"])) {
  header("Location: login.php");
  exit();
}

$customerID = $_SESSION["customerID"];


// Mark all notifications as read
$markReadStmt = $conn->prepare("UPDATE notification SET isRead = 1 WHERE customerID = ?");
$markReadStmt->bind_param("i", $customerID);
$markReadStmt->execute();

// Fetch notifications
$notifStmt = $conn->prepare("SELECT * FROM notification WHERE customerID = ? ORDER BY created_at DESC");
$notifStmt->bind_param("i", $customerID);
$notifStmt->execute();
$result = $notifStmt->get_result();

// Get unread count for badge
$countStmt = $conn->prepare("SELECT COUNT(*) as total FROM notification WHERE customerID = ? AND isRead = 0");
$countStmt->bind_param("i", $customerID);
$countStmt->execute();
$countResult = $countStmt->get_result();
$notificationCount = $countResult->fetch_assoc()['total'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>AgriMarket - Notifications</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
      background: #ffffff;
      font-family: 'Arial', sans-serif;
    }

    .navbar-nav .nav-link {
      font-size: 18px;
      font-weight: 500;
    }

    .navbar-nav .nav-link:hover {
      color: #28a745 !important;
    }

    .navbar .bi {
      font-size: 18px;
      color: #555;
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

    /* Centering and Spacing */
    .container {
      max-width: 800px;
      margin-top: 50px;
      margin-bottom: 50px;
    }

    /* Notification List Styles */
    .list-group {
      padding: 0;
    }

    .list-group-item {
      border-radius: 8px;
      margin-bottom: 10px;
      padding: 15px;
      transition: background-color 0.3s ease, transform 0.2s ease;
    }

    /* Hover Effect on Notifications */
    .list-group-item:hover {
      background-color: #f1f1f1;
      transform: translateX(5px);
    }

    /* Notification read/unread styles */
    .list-group-item-warning {
      background-color: #fff9c4;
      font-weight: 500;
      border-left: 5px solid #ffc107;
    }

    /* New Notification Badge */
    .badge.bg-primary {
      font-size: 0.75rem;
      padding: 4px 8px;
      background-color: #007bff;
    }

    /* Date Styling */
    .list-group-item small {
      font-size: 12px;
      color: #aaa;
    }

    /* Positioning of the 'New' label */
    .list-group-item .badge {
      position: absolute;
      top: 10px;
      right: 10px;
      font-size: 0.75rem;
      padding: 4px 8px;
      background-color: #28a745;
      color: white;
    }

    .position-relative .badge {
      font-size: 0.65rem;
      padding: 4px 6px;
      border-radius: 50%;
      background-color: red;
      color: white;
      top: 0;
      right: 0;
      transform: translate(50%, -50%);
      z-index: 10;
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

    .list-group-item-warning {
      background-color: #fff9c4;
    }
  </style>
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light" style="background-color: #ffec96;">
    <div class="container-fluid">
      <a class="navbar-brand" href="#"><img src="assets/logo.png" alt="Logo" width="160"></a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mx-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
          <li class="nav-item"><a class="nav-link" href="vendor.php">Vendor</a></li>
          <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
        </ul>
      </div>

      <div class="d-flex align-items-center ms-auto">
        <a href="cart.php" class="me-2"><i class="bi bi-cart"></i></a>
        <a href="wishlist.php" class="me-2"><i class="bi bi-heart-fill"></i></a>
        <a href="notification.php" class="me-2 position-relative">
          <i class="bi bi-bell-fill"></i>
          <?php if ($notificationCount > 0): ?>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
              style="font-size: 0.65rem; padding: 4px 6px; border-radius: 50%; z-index: 10;">
              <?php echo $notificationCount; ?>
            </span>
          <?php endif; ?>
        </a>


        <!-- User Dropdown -->
        <div class="dropdown">
          <a href="#" class="dropdown-toggle d-flex align-items-center text-dark text-decoration-none me-2"
            id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
            <li><a class="dropdown-item" href="customer_profile.php"><i class="bi bi-person"></i> My Account</a></li>
            <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-left"></i> Logout</a></li>
          </ul>
        </div>
      </div>
    </div>
  </nav>

  <!-- Notification List -->
  <div class="container mt-5 mb-5">
    <h3>My Notifications</h3>
    <ul class="list-group mt-4">
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <a href="customer_orders.php" class="text-decoration-none">
            <li class="list-group-item d-flex justify-content-between align-items-start <?php echo $row['isRead'] ? '' : 'list-group-item-warning'; ?>">
              <div class="ms-2 me-auto">
                <div class="fw-bold"><?php echo htmlspecialchars($row['message']); ?></div>
                <small class="text-muted"><?php echo $row['created_at']; ?></small>
              </div>
              <?php if (!$row['isRead']): ?>
                <span class="badge bg-primary rounded-pill">New</span>
              <?php endif; ?>
            </li>
          </a>
        <?php endwhile; ?>
      <?php else: ?>
        <li class="list-group-item">No notifications found.</li>
      <?php endif; ?>
    </ul>
  </div>


  <!-- Footer -->
  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>

</body>

</html>