<?php
session_start();
include 'database.php';

if (!isset($_SESSION['customerID'])) {
  header("Location: login.php");
  exit();
}

$customerID = $_SESSION["customerID"] ?? null;

include 'NotificationClass.php';
// Initialize Notification Class
$notification = new Notification($conn, $customerID);
$notificationCount = $notification->getUnreadCount();


$userID = $_SESSION['userID'];

include_once 'CustomerClass.php'; // Include the Customer class

// Create a Customer object
$customer = new Customer($conn, $customerID);

// Fetch customer details
$details = $customer->getDetails();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $data = [
    'name' => $_POST['name'],
    'email' => $_POST['email'],
    'phone' => $_POST['phone'],
    'address' => $_POST['address'],
    'postcode' => $_POST['postcode'],
    'city' => $_POST['city'],
    'state' => $_POST['state']
  ];

  // Handle image upload
  $imageFileName = $customer->uploadProfileImage($_FILES['profile_image']);

  // Update profile details in database
  $customer->updateProfile($data, $imageFileName);

  // Set a session message to trigger the JS alert
  $_SESSION['update_success'] = true;

  // Redirect to the same page to avoid form resubmission issue
  header("Location: customer_profile.php");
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

    <?php if (isset($_SESSION['update_success'])): ?>
      <script>
        alert("Your profile has been updated successfully!");
      </script>
      <?php unset($_SESSION['update_success']); ?>
    <?php endif; ?>



    <div class="account-details">
      <h4>Account Details</h4>
      <form action="customer_profile.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label" for="profile_image">Profile Picture</label>
          <div>
            <?php

            $details = $customer->getDetails();

            // Check if an image exists and display it
            if (!empty($details['image'])) {
              echo '<img src="' . $details['image'] . '" alt="Profile Image" style="width:100px; height:100px; object-fit:cover; border-radius:50%;">';
            } else {
              echo '<img src="./uploads/default-profile.png" alt="Default Profile" style="width:100px; height:100px; object-fit:cover; border-radius:50%;">';
            } ?>
            <input type="file" class="form-control mt-2" name="profile_image" id="profile_image" accept="image/*">
          </div>

          <div class="mb-3">
            <label class="form-label" for="name">Full Name</label>
            <input type="text" class="form-control" name="name" id="name" value="<?php echo htmlspecialchars($details['name']); ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input type="email" class="form-control" name="email" id="email" value="<?php echo htmlspecialchars($details['email']); ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="phone">Phone Number</label>
            <input type="tel" class="form-control" name="phone" id="phone" value="<?php echo htmlspecialchars($details['phone']); ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="address">Address</label>
            <input type="text" class="form-control" name="address" id="address" value="<?php echo htmlspecialchars($details['address']); ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="postcode">Postcode</label>
            <input type="text" class="form-control" name="postcode" id="postcode" value="<?php echo htmlspecialchars($details['postcode']); ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="city">City</label>
            <input type="text" class="form-control" name="city" id="city" value="<?php echo htmlspecialchars($details['city']); ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label" for="state">State</label>
            <input type="text" class="form-control" name="state" id="state" value="<?php echo htmlspecialchars($details['state']); ?>" required>
          </div>


          <button type="submit" class="btn btn-success" onclick="return confirm('Are you sure you want to update your profile?')">Update</button>
      </form>
    </div>

  </div>

  <!-- Footer -->
  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>

</body>

</html>