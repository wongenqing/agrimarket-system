<?php
session_start();
include 'database.php';
include 'UserClass.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['email'];
  $password = $_POST['password'];

  $user = new User($conn);

  if ($user->login($email, $password)) {
    $_SESSION['userID'] = $user->id;
    $_SESSION['username'] = $user->name;
    $_SESSION['role'] = $user->role;

    if ($user->role === 'Customer') {
      if ($user->status === 'Suspend') {
        echo "<script>alert('Your account has been suspended!'); window.location.href='login.php';</script>";
        exit();
      }
      $_SESSION['customerID'] = $user->id;
      header("Location: index.php");
      exit();
    }

    if ($user->role === 'Admin') {
      $_SESSION['adminID'] = $user->id;
      header("Location: admin_dashboard.php");
      exit();
    }

    if ($user->role === 'Vendor') {
      if ($user->status === 'Pending') {
        echo "<script>alert('Your vendor account is pending approval!'); window.location.href='login.php';</script>";
        exit();
      } elseif ($user->status === 'Rejected') {
        echo "<script>alert('Your vendor account has been rejected!'); window.location.href='login.php';</script>";
        exit();
      } elseif ($user->status === 'Approved') {
        $_SESSION['vendor_id'] = $user->id;
        $_SESSION['vendor_status'] = $user->status;
        $_SESSION['subscription'] = $user->subscription;
        $_SESSION['low_stock_alert_flag'] = TRUE;

        if (!empty($user->subscription)) {
          header("Location: Vendor_Dashboard.php");
        } else {
          header("Location: VendorSubscription.php");
        }
        exit();
      }
    }
  } else {
    echo "<script>alert('Incorrect email or password!'); window.location.href='login.php';</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AgriMarket</title>
  <!-- Bootstrap CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

  <style>
    body {
      background: #f5f5f5;
      font-family: 'Arial', sans-serif;
      margin: 0;
      padding: 0;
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

    .login-card {
      max-width: 400px;
      margin: 100px auto;
      padding: 20px;
      background: white;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      border-radius: 10px;
    }

    .login-card h4 {
      font-size: 24px;
      margin-bottom: 20px;
      font-weight: bold;
      text-align: center;
      color: #333;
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

    .login-card .form-label {
      font-size: 14px;
      font-weight: 500;
    }

    .login-card .form-control {
      font-size: 14px;
      border-radius: 5px;
      padding: 10px;
      margin-bottom: 15px;
    }

    .login-card .btn-success {
      background-color: #28a745;
      border-color: #28a745;
      font-size: 16px;
      font-weight: 600;
    }

    .login-card .btn-success:hover {
      background-color: #218838;
      border-color: #1e7e34;
    }

    .navbar-nav .nav-link {
      font-size: 18px;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    .login-card .btn {
      font-size: 16px;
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
        <a href="notification.php" class="me-2"><i class="bi bi-bell-fill"></i></a>
        <!-- User Dropdown -->
        <div class="dropdown">
          <a href="#" class="dropdown-toggle d-flex align-items-center text-dark text-decoration-none me-2" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-person-circle"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
            <li><a class="dropdown-item" href="login.php">Login</a></li>
            <li><a class="dropdown-item" href="register_customer.php">Register as Customer</a></li>
            <li><a class="dropdown-item" href="register_vendor.php">Register as Vendor</a></li>
          </ul>
        </div>
      </div>
    </div>
  </nav>

  <!-- Login Form -->
  <div class="container">
    <div class="login-card">
      <h4 class="text-center mb-4">Login</h4>
      <form action="login.php" method="POST">
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" name="email" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" class="form-control" name="password" required>
        </div>

        <button type="submit" class="btn btn-success w-100">Login</button>
      </form><br>
    </div>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>

</body>

</html>