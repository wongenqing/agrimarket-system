<?php
session_start();
include 'database.php';

// Check if the customer is logged in
if (!isset($_SESSION["customerID"])) {
  header("Location: login.php");
  exit();
}

$vendorID = $_GET['vendorID'] ?? null;

$customerID = $_SESSION["customerID"] ?? null;

include 'NotificationClass.php';
// Initialize Notification Class
$notification = new Notification($conn, $customerID);
$notificationCount = $notification->getUnreadCount();

// Increment visitCount
$updateVisit = "UPDATE vendor SET visitCount = visitCount + 1 WHERE vendorID = ?";
$stmt = $conn->prepare($updateVisit);
$stmt->bind_param("i", $vendorID);
$stmt->execute();
$stmt->close();

$vendor = null;
$products = [];


if ($vendorID) {
  // Fetch vendor details
  $stmt = $conn->prepare("SELECT * FROM vendor WHERE vendorID = ?");
  $stmt->bind_param("i", $vendorID);
  $stmt->execute();
  $result = $stmt->get_result();
  $vendor = $result->fetch_assoc();

  // Fetch vendor's products
  if ($vendor) {
    $stmt = $conn->prepare("SELECT * FROM product WHERE vendorID = ?");
    $stmt->bind_param("i", $vendorID);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
      $products[] = $row;
    }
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

    .product-card {
      max-width: 250px;
      margin: auto;
      margin-left: -5px;
      transition: transform 0.3s ease;
    }

    .product-card:hover {
      transform: translateY(-5px);
    }

    .product-card img {
      height: 120px;
      object-fit: contain;
    }

    .product-card .card-title {
      font-size: 15px;
      margin-bottom: 5px;
      text-align: center;
    }

    .product-card .card-text {
      font-size: 13px;
      text-align: center;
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

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mx-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
          <li class="nav-item"><a class="nav-link active" href="vendor.php">Vendor</a></li>
          <li class="nav-item"><a class="nav-link" href="blog.php">Blog</a></li>
        </ul>
      </div>

      <div class="d-flex align-items-center ms-auto">
        <a href="cart.php" class="me-2" title="View Cart"><i class="bi bi-cart"></i></a>
        <a href="wishlist.php" class="me-2" title="View Wishlist"><i class="bi bi-heart-fill"></i></a>
        <a href="notification.php" class="me-2 position-relative">
          <i class="bi bi-bell-fill"></i>
          <?php if ($notificationCount > 0): ?>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
              <?php echo $notificationCount; ?>
            </span>
          <?php endif; ?>
        </a>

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

  <!-- Vendor Details Card -->
  <div class="container my-5">
    <div class="card shadow p-4">
      <div class="row align-items-center">
        <div class="col-md-3 text-center">
          <img src="<?= ltrim($vendor['image'], './') ?>" alt="<?= htmlspecialchars($vendor['vendorID']) ?>" class="img-fluid rounded-circle" style="max-width: 150px;">
        </div>
        <div class="col-md-9">
          <h3><?php echo htmlspecialchars($vendor['name']); ?></h3>
          <p><strong>Contact:</strong> <?php echo htmlspecialchars($vendor['company_contact']); ?></p>
          <p><strong>Email:</strong> <?php echo htmlspecialchars($vendor['email']); ?></p>
          <p><strong>Address:</strong> <?php echo htmlspecialchars($vendor['address']); ?>, <?php echo htmlspecialchars($vendor['postcode']); ?> <?php echo htmlspecialchars($vendor['city']); ?>, <?php echo htmlspecialchars($vendor['state']); ?></p>
        </div>
      </div>
    </div>
  </div>

  <!-- Products List -->
  <div class="container my-4">
    <h4 class="mb-4">Products by <?php echo htmlspecialchars($vendor['name']); ?></h4>
    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5">
      <?php foreach ($products as $product): ?>
        <div class="col mb-4">
          <a href="product_details.php?id=<?= urlencode($product['productID']) ?>" class="text-decoration-none text-dark">
            <div class="card h-100 border-1 shadow p-2 product-card">
              <img src="<?= ltrim($product['image1'], './') ?>" class="card-img-top" alt="<?= htmlspecialchars($product['pname']) ?>">
              <div class="card-body">
                <h5 class="card-title"><?= htmlspecialchars($product['pname']) ?></h5>
                <p class="card-text text-success fw-bold">RM <?= number_format($product['unitPrice'], 2) ?></p>
              </div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>

</body>

</html>