<?php
session_start();

include 'database.php';

$customerID = $_SESSION["customerID"] ?? null;

include 'NotificationClass.php';
// Initialize Notification Class
$notification = new Notification($conn, $customerID);
$notificationCount = $notification->getUnreadCount();

if (isset($_SESSION['message'])) {
  echo "<script>alert('" . $_SESSION['message'] . "');</script>";
  unset($_SESSION['message']);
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

    .blog-post {
      margin-bottom: 30px;
      padding: 20px;
      background-color: #f8f9fa;
      border-radius: 8px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .blog-post h2 {
      font-size: 24px;
      font-weight: 600;
      color: #333;
    }

    .blog-post img {
      max-width: 100%;
      height: auto;
      border-radius: 8px;
    }

    .blog-post .post-meta {
      font-size: 14px;
      color: #888;
      margin-bottom: 15px;
    }

    .sidebar {
      background-color: #f1f1f1;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .sidebar h3 {
      font-size: 20px;
      margin-bottom: 20px;
      color: #333;
    }

    .sidebar ul {
      list-style: none;
      padding: 0;
    }

    .sidebar ul li {
      font-size: 16px;
      color: #555;
      margin-bottom: 10px;
    }

    .sidebar ul li a {
      text-decoration: none;
      color: #28a745;
    }

    .sidebar ul li a:hover {
      color: #1c7430;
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
          <li class="nav-item"><a class="nav-link active" href="blog.php">Blog</a></li>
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

  <!-- Blog Content -->
  <div class="container my-5">
    <div class="row">
      <!-- Main Content Area (Blog Posts) -->
      <div class="col-lg-8">
        <div class="blog-post">
          <img src="assets/farming-tech.jpg" alt="Modern Farming Techniques">
          <div class="post-meta">
            <span>Posted on April 4, 2025</span> | <span>By AgriMarket Team</span>
          </div>
          <h2>Modern Farming Techniques: Enhancing Productivity and Sustainability</h2>
          <p>Modern farming techniques are revolutionizing the agriculture industry by increasing productivity and promoting sustainability. From precision farming to the use of AI and drones, farmers are now equipped with tools that were once unimaginable. In this blog post, we explore these techniques and how they are changing the face of agriculture.</p>
          <a href="#" class="btn btn-success">Read More</a>
        </div>

        <div class="blog-post">
          <img src="assets/smart-irrigation.jpg" alt="Smart Irrigation">
          <div class="post-meta">
            <span>Posted on March 28, 2025</span> | <span>By AgriMarket Team</span>
          </div>
          <h2>Smart Irrigation: A Sustainable Solution for Water Management</h2>
          <p>Water scarcity is one of the biggest challenges facing farmers today. Smart irrigation systems use technology to optimize water usage, ensuring that crops receive just the right amount of water. In this post, we delve into the benefits of smart irrigation and how it contributes to sustainable farming.</p>
          <a href="#" class="btn btn-success">Read More</a>
        </div>
      </div>

      <!-- Sidebar (Resources & More) -->
      <div class="col-lg-4">
        <div class="sidebar">
          <h3>Resources</h3>
          <ul>
            <li><a href="#">Sustainable Farming Practices</a></li>
            <li><a href="#">Top Agricultural Tools for 2025</a></li>
            <li><a href="#">Innovations in Crop Genetics</a></li>
            <li><a href="#">Climate Change and Agriculture</a></li>
            <li><a href="#">Smart Farming: An Introduction</a></li>
          </ul>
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