<?php
session_start();

// Include database connection file
include 'database.php'; // Ensure you have your database connection file

$customerID = $_SESSION["customerID"] ?? null;

include 'NotificationClass.php';
// Initialize Notification Class
$notification = new Notification($conn, $customerID);
$notificationCount = $notification->getUnreadCount();

include 'VendorClass.php';
$vendor = new Vendor($conn);
// Get approved vendors
$vendors = $vendor->getApprovedVendors();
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

    .vendor-card {
      border: 1px solid #e0e0e0;
      border-radius: 12px;
      padding: 20px;
      background-color: #ffffff;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
      transition: all 0.3s ease;
      text-align: center;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .vendor-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    .vendor-card img {
      width: 80%;
      height: 150px;
      object-fit: contain;
      border-radius: 8px;
      margin-bottom: 15px;
      display: block;
      margin-left: auto;
      margin-right: auto;
    }

    .vendor-card h5 {
      font-size: 20px;
      font-weight: 600;
      color: #333333;
      margin-bottom: 8px;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .vendor-card p {
      font-size: 15px;
      color: #555555;
      margin: 5px 0;
    }

    .vendor-card p strong {
      color: #28a745;
    }

    @media (max-width: 767.98px) {
      .vendor-card img {
        height: 180px;
      }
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
          <li class="nav-item"><a class="nav-link active" href="vendor.php">Vendor</a></li>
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

  <!-- Vendor Information Cards -->
  <div class="container mt-5">

    <?php if (!empty($vendors)): ?>
      <div class="row">
        <?php foreach ($vendors as $vendor): ?>
          <div class="col-md-3">
            <a href="vendor_details.php?vendorID=<?= urlencode($vendor['vendorID']) ?>" class="text-decoration-none text-dark">
              <div class="vendor-card">
                <img src="<?= ltrim($vendor['image'], './') ?>" alt="<?= htmlspecialchars($vendor['vendorID']) ?>">
                <h5 class="card-title"><?php echo htmlspecialchars($vendor['name']); ?></h5>
                <p><strong>Contact:</strong> <?php echo htmlspecialchars($vendor['company_contact']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($vendor['email']); ?></p>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p class="text-center">No vendors found.</p>
    <?php endif; ?>
  </div>


  <!-- Footer -->
  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>

</body>

</html>