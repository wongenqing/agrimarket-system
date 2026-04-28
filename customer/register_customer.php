<?php
include 'database.php';
include 'CustomerClass.php';

$customer = new Customer($conn);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $customer->setData($_POST);

  $validationResult = $customer->validate();
  if ($validationResult !== true) {
    echo "<script>alert('$validationResult'); window.location.href='register_customer.php';</script>";
    exit();
  }

  $registerResult = $customer->register();
  if ($registerResult === true) {
    echo "<script>alert('Registration successful! Please login.'); window.location.href='login.php';</script>";
  } else {
    echo "<script>alert('$registerResult'); window.location.href='register_customer.php';</script>";
  }

  $conn->close();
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
      background: #f8f9fa;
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

    .register-card {
      max-width: 600px;
      margin: 30px auto;
      padding: 30px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      border-radius: 15px;
      background: #ffffff;
      border: 1px solid #f0f0f0;
      margin-bottom: 80px;
    }

    .register-card h4 {
      font-size: 24px;
      color: #333;
    }

    .form-control {
      border-radius: 10px;
      padding: 12px 15px;
      font-size: 16px;
      border: 1px solid #ddd;
      transition: border 0.3s;
    }

    .form-control:focus {
      border-color: #28a745;
      box-shadow: 0 0 5px rgba(40, 167, 69, 0.5);
    }

    .form-label {
      font-weight: 600;
      color: #333;
    }

    .btn-success {
      background-color: #28a745;
      border-color: #28a745;
      font-size: 16px;
      padding: 12px 0;
      border-radius: 10px;
      transition: background-color 0.3s;
    }

    .btn-success:hover {
      background-color: #218838;
      border-color: #1e7e34;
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

    .text-center a {
      color: #28a745;
      font-weight: 600;
    }

    .text-center a:hover {
      color: #218838;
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

  <!-- Registration Form -->
  <div class="container">
    <div class="register-card">
      <h4 class="text-center mb-4">Customer Registration</h4>

      <form id="registerForm" action="register_customer.php" method="POST">
        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" class="form-control" name="fullname" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" name="email" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Phone</label>
          <input type="tel" class="form-control" name="phone" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Address</label>
          <input type="text" class="form-control" name="address" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Postcode</label>
          <input type="text" class="form-control" name="postcode" required>
        </div>

        <div class="mb-3">
          <label class="form-label">City</label>
          <input type="text" class="form-control" name="city" required>
        </div>

        <div class="mb-3">
          <label class="form-label">State</label>
          <input type="text" class="form-control" name="state" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" id="password" class="form-control" name="password" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Confirm Password</label>
          <input type="password" id="confirmPassword" class="form-control" name="confirm_password" required>
        </div>

        <button type="submit" class="btn btn-success w-100">Register</button>
      </form>


      <div class="text-center mt-3">
        <p>Have already an account? <a href="login.php">Login</a></p>
      </div>
    </div>
  </div>



  <!-- Footer -->
  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>


  <script>
    document.getElementById("registerForm").addEventListener("submit", function(event) {
      let phone = document.querySelector("input[name='phone']").value.trim();
      let password = document.getElementById("password").value.trim();
      let confirmPassword = document.getElementById("confirmPassword").value.trim();

      // Phone number validation (only numbers, min length 10)
      let phoneRegex = /^[0-9]{10,}$/; // Only numbers, minimum 10 digits
      if (!phoneRegex.test(phone)) {
        alert("Phone number must be at least 10 digits long and contain only numbers.");
        event.preventDefault();
        return;
      }

      // Password length validation (min 8 characters)
      if (password.length < 8) {
        alert("Password must be at least 8 characters long.");
        event.preventDefault();
        return;
      }

      // Password match validation
      if (password !== confirmPassword) {
        alert("Passwords do not match.");
        event.preventDefault();
      }
    });
  </script>
</body>

</html>