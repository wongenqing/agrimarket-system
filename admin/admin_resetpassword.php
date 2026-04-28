<?php
session_start();
require 'database.php';

if (!isset($_SESSION['adminID'])) {
  header("Location: login.php");
  exit();
}

$adminID = $_SESSION['adminID'];
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $currentPassword = $_POST['currentPassword'];
  $newPassword = $_POST['newPassword'];
  $confirmPassword = $_POST['confirmPassword'];

  // Fetch admin's current password
  $stmt = $conn->prepare("SELECT password FROM admin WHERE adminID = ?");
  $stmt->bind_param("i", $adminID);
  $stmt->execute();
  $stmt->bind_result($dbPassword);
  $stmt->fetch();
  $stmt->close();

  if (!$dbPassword) {
    $message = "<div class='alert alert-danger'>Admin not found.</div>";
  } elseif ($currentPassword !== $dbPassword) {
    $message = "<div class='alert alert-danger'>Current password is incorrect.</div>";
  } elseif (strlen($newPassword) < 8) {
    $message = "<div class='alert alert-warning'>New password must be at least 8 characters long.</div>";
  } elseif ($newPassword !== $confirmPassword) {
    $message = "<div class='alert alert-warning'>New passwords do not match.</div>";
  } else {
    // Update new password (⚠️ Ideally hash it)
    $updateStmt = $conn->prepare("UPDATE admin SET password = ? WHERE adminID = ?");
    $updateStmt->bind_param("si", $newPassword, $adminID);

    if ($updateStmt->execute()) {
      $message = "<div class='alert alert-success'>Password updated successfully.</div>";
    } else {
      $message = "<div class='alert alert-danger'>Something went wrong. Please try again.</div>";
    }

    $updateStmt->close();
  }

  $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <!-- Bootstarp CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <style>
    /* General Styles */
    body {
      margin: 0;
      padding: 0;
      background: #f8f9fa;
      font-family: 'Arial', sans-serif;
      display: flex;
    }

    /* Sidebar Styles */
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
      ;
    }

    #sidebar .nav-link.active {
      background-color: #94a95b;
      font-weight: bold;
    }

    #sidebar .nav-link i {
      margin-right: 10px;
      font-size: 1.2rem;
    }


    /* Content Styles */
    #content {
      margin-left: 230px;
      padding: 30px;
      width: 100%;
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

    /* Footer Styles */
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

    /* Buttons */
    button {
      background-color: #5e3af6;
      color: white;
      border: none;
      padding: 10px 15px;
      border-radius: 5px;
      cursor: pointer;
      transition: background 0.3s;
    }

    button:hover {
      background-color: #3a27b2;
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
        <a class="nav-link d-flex align-items-center" href="admin_manage_order.php">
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
        <a class="nav-link active d-flex align-items-center" href="admin_resetpassword.php">
          <i class="bi bi-lock" class="me-2"></i>Reset Password
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="logout.php">
          <i class="bi bi-box-arrow-left" class="me-2"></i>Logout
        </a>
      </li>
    </ul>
  </div>

  <!-- Add Task Form-->
  <div id="content">
    <h2>Welcome to Admin Dashboard</h2>
    <div class="card">
      <h3 class="mb-4"></h3>
      <h4 class="mb-3">Reset Password</h4>
      <?php echo $message; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Current Password</label>
          <input type="password" class="form-control" name="currentPassword" required>
        </div>

        <div class="mb-3">
          <label class="form-label">New Password</label>
          <input type="password" class="form-control" name="newPassword" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Confirm New Password</label>
          <input type="password" class="form-control" name="confirmPassword" required>
        </div>

        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-success">Update</button>
          <a href="admin_profile.php" class="btn btn-secondary">Back</a>
        </div>

    </div>
    </form>
  </div>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>

</body>

</html>