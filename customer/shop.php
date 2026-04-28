<?php
session_start();
include 'database.php';
include 'ProductClass.php'; // Include the ProductClass file

$customerID = $_SESSION["customerID"] ?? null;

include 'NotificationClass.php';
$notification = new Notification($conn, $customerID);
$notificationCount = $notification->getUnreadCount();

// Initialize Product Class
$product = new Product($conn);

// Handle category filter
$filter = isset($_GET['category']) ? $_GET['category'] : '';

// Handle search query
$searchQuery = isset($_GET['search']) ? $_GET['search'] : '';

// If there is a search query, update the search count
if (!empty($searchQuery)) {
  $product->updateSearchCount($searchQuery);
}

// Fetch products based on search or category
if (!empty($filter)) {
  $products = $product->fetchProductsByCategory($filter);
} else {
  $products = $product->fetchProducts($searchQuery);
}

include 'WishlistClass.php';
$wishlist = new Wishlist($conn, $customerID);

// Handle Add to Wishlist form submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["addToWishlist"])) {
  try {
    $productID = $_POST["productID"];
    $result = $wishlist->addProduct($productID);

    if ($result === true) {
      echo "<script type='text/javascript'>
                    alert('Item added to wishlist!');
                    window.location.href = 'wishlist.php'; 
                </script>";
    } elseif ($result === false) {
      echo "<script type='text/javascript'>
                    alert('Item already in your wishlist!');
                    window.location.href = 'wishlist.php'; 
                </script>";
    } else {
      $error = $result['error'];
      echo "<script type='text/javascript'>alert('Error: $error');</script>";
    }
    exit();
  } catch (Exception $e) {
    $error = $e->getMessage();
    echo "<script type='text/javascript'>alert('Error: $error');</script>";
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AgriMarket</title>

  <!-- Bootstrap CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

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
      margin-right: 10px;
    }

    .navbar .bi:hover {
      color: #28a745;
      transform: scale(1.2);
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


    .card {
      border-radius: 12px;
      transition: transform 0.3s ease;
      position: relative;
    }

    .card:hover {
      transform: translateY(-5px);
    }

    .card-title {
      font-size: 18px;
      font-weight: 600;
      color: #333;
      margin-bottom: 10px;
      text-align: center;
    }

    .card-text.category {
      font-size: 14px;
      font-style: italic;
      color: #777;
      margin-bottom: 5px;
      text-align: center;
    }

    .card-text.price {
      font-size: 16px;
      font-weight: 600;
      color: #28a745;
      text-align: center;
    }

    .card-body {
      padding: 15px;
    }

    .card-link {
      display: block;
    }

    .card-link:hover .card {
      transform: translateY(-5px);
      cursor: pointer;
    }

    .image-wrapper {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 180px;
      padding-top: 20px;
    }

    .image-wrapper img {
      max-height: 100%;
      max-width: 70%;
      object-fit: contain;
    }

    .wishlist-icon {
      position: absolute;
      top: 10px;
      right: 10px;
      font-size: 1.2rem;
      color: black;
      z-index: 1;
    }

    .wishlist-icon:hover {
      color: #e74c3c;
    }

    .custom-select {
      padding: 10px;
      border-radius: 8px;
      border: 1px solid #ddd;
      font-size: 16px;
      font-weight: 500;
      transition: border-color 0.3s ease;
    }

    .custom-select:focus {
      border-color: #28a745;
      outline: none;
    }

    .custom-search {
      padding: 8px;
      border-radius: 8px;
      border: 1px solid #ddd;
      font-size: 16px;
    }

    .input-group .form-control {
      border-top-right-radius: 0;
      border-bottom-right-radius: 0;
    }

    .input-group .btn {
      border-top-left-radius: 0;
      border-bottom-left-radius: 0;
      background-color: #28a745;
      color: white;
      font-size: 16px;
    }

    .input-group .btn:hover {
      background-color: #218838;
    }

    .wishlist-icon {
      position: absolute;
      top: 10px;
      right: 10px;
      color: #ccc;
      cursor: pointer;
    }

    .wishlist-icon:hover {
      color: #e74c3c;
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
          <li class="nav-item"><a class="nav-link active" href="shop.php">Shop</a></li>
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
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
              <?php echo $notificationCount; ?>
            </span>
          <?php endif; ?>
        </a>
        <div class="dropdown">
          <a href="#" class="dropdown-toggle d-flex align-items-center text-dark text-decoration-none me-2" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <?php if (!empty($_SESSION['customerID'])): ?>
              <li><a class="dropdown-item" href="customer_profile.php"><i class="bi bi-person"></i> My Account</a></li>
              <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-left"></i> Logout</a></li>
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

  <!-- Search + Filter -->
  <div class="container py-4">
    <div class="row mb-4">
      <!-- Centered Search Engine -->
      <div class="col-md-8 offset-md-2">
        <form class="d-flex align-items-center justify-content-center">
          <div class="input-group w-75">
            <form method="get" action="shop.php" class="search-form">
              <input type="text" name="search" class="form-control custom-search" placeholder="Search for products..." value="<?= htmlspecialchars($searchQuery) ?>" />
              <button class="btn" type="submit">Search</button>
            </form>
          </div>
        </form>
      </div>
      <div class="col-md-2">
        <form class="d-flex justify-content-end" method="GET">
          <select class="form-select custom-select" name="category" onchange="this.form.submit()">
            <option value="">All Categories</option>
            <?php
            $catQuery = "SELECT * FROM category";
            $catResult = $conn->query($catQuery);
            while ($cat = $catResult->fetch_assoc()):
              $selected = ($cat['cname'] === $filter) ? 'selected' : '';
              echo "<option value='" . $cat['cname'] . "' $selected>" . $cat['cname'] . "</option>";
            endwhile;
            ?>
          </select>
        </form>
      </div>
    </div>

    <!-- Products -->
    <div class="row row-cols-1 row-cols-md-4 g-4">
      <?php
      if ($products->num_rows > 0) {
        while ($productData = $products->fetch_assoc()) {
          echo $product->generateProductCard($productData);
        }
      } else {
        echo '<p class="text-center col-md-12">No products found</p>';
      }
      ?>
    </div>

    <!-- Footer -->
    <div class="footer">
      <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
    </div>
</body>

</html>