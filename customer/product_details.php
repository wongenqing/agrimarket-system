<?php
session_start();

include 'database.php';

// Check if the customer is logged in
if (!isset($_SESSION["customerID"])) {
  header("Location: login.php");
  exit();
}

$customerID = $_SESSION["customerID"] ?? null;

include 'NotificationClass.php';
// Initialize Notification Class
$notification = new Notification($conn, $customerID);
$notificationCount = $notification->getUnreadCount();

include 'ProductClass.php';

$productObj = new Product($conn);

// Check and validate product ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
  echo "Product ID is missing.";
  exit;
}

$productID = intval($_GET['id']);

// Increment visit count
$productObj->incrementVisitCount($productID);

// Get product details
$product = $productObj->getProductDetails($productID);

if (!$product) {
  echo "Product not found.";
  exit;
}

include 'ReviewClass.php';
$review = new Review($conn);
$reviews = $review->getReviewsByProduct($productID);
$totalReviews = $review->getReviewCountByProduct($productID);


include 'WishlistClass.php';
$customerID = $_SESSION["customerID"];
$wishlist = new Wishlist($conn, $customerID);
// Handle Add to Wishlist form submission
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["addToWishlist"])) {
  try {
    $productID = $_POST["productID"];

    // Add to wishlist
    $result = $wishlist->addProduct($productID);

    if ($result === true) {
      // Item successfully added
      echo "<script type='text/javascript'>
              alert('Item added to wishlist!');
              window.location.href = 'wishlist.php'; 
            </script>";
    } elseif ($result === false) {
      // Item already exists
      echo "<script type='text/javascript'>
              alert('Item already in your wishlist!');
              window.location.href = 'wishlist.php'; 
            </script>";
    } else {
      // Some error occurred
      $error = $result['error'];
      echo "<script type='text/javascript'>alert('Error: $error');</script>";
    }
    exit();
  } catch (Exception $e) {
    $error = $e->getMessage();
    echo "<script type='text/javascript'>alert('Error: $error');</script>";
  }
}

include 'CartClass.php'; // Include CartClass
$cart = new Cart($conn, $customerID);
// Handle form submission
if (isset($_POST['addToCart'])) {
  // Get product ID and quantity from form
  $productID = $_POST['productID'];
  $quantity = $_POST['quantity'];

  // Add product to the cart using the addItem method from the Cart class
  $cart->addItem($productID, $quantity);

  // Use JavaScript to show the alert and redirect to cart page
  echo "<script type='text/javascript'>
          alert('Item added to cart!');
          window.location.href = 'cart.php';
        </script>";
}
$conn->close();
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

    .images img {
      width: 100%;
      max-width: 250px;
      margin-bottom: 10px;
      border: 1px solid #ddd;
      border-radius: 8px;
    }

    .product-page {
      padding: 20px 50px;
    }

    .product-images {
      flex: 1;
    }

    .product-images .main-image {
      width: 100%;
      max-width: 350px;
      height: auto;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    .thumbnail-images {
      margin-top: 10px;
      display: flex;
      gap: 10px;
    }

    .thumbnail-images img {
      width: 60px;
      height: 60px;
      object-fit: cover;
      border: 1px solid #ccc;
      border-radius: 4px;
      cursor: pointer;
    }

    .product-top {
      display: flex;
      flex-direction: row;
      gap: 30px;
      margin-bottom: 40px;
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
      padding: 25px;
      flex-wrap: wrap;
      /* optional for mobile responsiveness */
    }

    .product-images {
      flex: 1;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      margin-right: -100px;
    }

    .product-info {
      flex: 2;
    }


    .product-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .product-header h2 {
      font-size: 24px;
      font-weight: bold;
    }

    .product-header i.bi-heart-fill {
      font-size: 20px;
      color: grey;
      cursor: pointer;
    }


    .product-header i.bi-heart-fill:hover {
      color: #e74c3c;
    }

    .product-price {
      font-size: 22px;
      font-weight: bold;
      color: #28a745;
      margin: 15px 0;
    }

    .quantity-section {
      margin: 20px 0;
    }

    .quantity-input {
      display: inline-flex;
      align-items: center;
      border: 1px solid #ccc;
      border-radius: 4px;
      overflow: hidden;
      margin-left: 10px;
    }

    .qty-btn {
      width: 30px;
      height: 30px;
      background: #f1f1f1;
      border: none;
      font-size: 16px;
      cursor: pointer;
    }

    .quantity-input input {
      width: 40px;
      text-align: center;
      border: none;
    }

    .stock-note {
      display: inline-block;
      margin-left: 15px;
      color: #555;
      font-size: 14px;
    }

    .add-to-cart-btn {
      padding: 10px 25px;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    .product-tabs {
      border: 1px solid #ccc;
      border-radius: 6px;
      padding: 15px;
      margin-bottom: 50px;
    }

    .tab-titles {
      display: flex;
      list-style: none;
      margin-bottom: 10px;
      padding: 0;
      border-bottom: 1px solid #eee;
    }

    .tab-titles li {
      margin-right: 20px;
      font-weight: bold;
      cursor: pointer;
      padding-bottom: 5px;
    }

    .tab-titles li.active {
      border-bottom: 2px solid #000;
      color: #000;
    }

    .tab-content {
      padding-top: 10px;
      font-size: 15px;
      color: #333;
    }

    .d-none {
      display: none;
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
          <li class="nav-item"><a class="nav-link active" href="shop.php">Shop</a></li>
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
  </div>

  <div class="product-page">
    <div class="card product-top">
      <div class="product-images">
        <img src="<?= ltrim($product['image1'], './') ?>" alt="<?= htmlspecialchars($product['pname']) ?>" class="main-image">
        <div class="thumbnail-images">
          <img src="<?= ltrim($product['image1'], './') ?>" alt="thumb1">
          <img src="<?= ltrim($product['image2'], './') ?>" alt="thumb2">
          <img src="<?= ltrim($product['image3'], './') ?>" alt="thumb3">
        </div>
      </div>
      <div class="product-info">
        <div class="product-header">
          <h2><?= $product['pname'] ?></h2>
          <form method="post" class="position-absolute top-0 end-0 m-2">
            <input type="hidden" name="productID" value="<?= $product['productID'] ?>">
            <button type="submit" name="addToWishlist" class="btn">
              <i class="bi bi-heart-fill wishlist-icon"></i>
            </button>
          </form>

        </div>
        <p><strong>Product by:</strong> <?= htmlspecialchars($product['vendor_name']) ?></p>
        <p><strong>Category:</strong> <?= htmlspecialchars($product['category_name']) ?></p>

        <p class="product-price">RM <?= number_format($product['unitPrice'], 2) ?></p>

        <div class="quantity-section">
          <label for="quantity"><strong>Quantity:</strong></label>
          <div class="quantity-input">
            <button type="button" class="qty-btn" id="minus-btn">-</button>
            <input id="quantity" value="1" min="1" readonly>
            <button type="button" class="qty-btn" id="plus-btn">+</button>
          </div>
          <span class="stock-note"><?= $product['stock'] ?> pieces available</span>
        </div>

        <form method="POST" id="add-to-cart-form">
          <input type="hidden" name="productID" value="<?= $product['productID'] ?>">
          <input type="hidden" name="quantity" id="quantity-hidden" value="1">
          <button type="submit" name="addToCart" class="btn btn-success add-to-cart-btn" id="add-to-cart-btn">Add to Cart</button>
        </form>


      </div>
    </div>

    <div class="product-tabs">
      <ul class="tab-titles">
        <li class="active" onclick="showTab('description')">Description</li>
        <li onclick="showTab('review')">Review(<?= isset($totalReviews) ? $totalReviews : 0 ?>)</li>
      </ul>

      <div id="description" class="tab-content d-block">

        <!-- Product description content goes here -->
        <?= nl2br(htmlspecialchars($product['description'])) ?>
      </div>

      <div id="review" class="tab-content d-none">
        <?php if (count($reviews) > 0): ?>
          <?php foreach ($reviews as $row): ?>
            <div class="review-card border p-3 mb-3 bg-light rounded">
              <strong><?= htmlspecialchars($row['name']) ?></strong>

              <!-- Star rating display -->
              <p>Rating:
                <?php
                $rating = max(1, min(5, $row['rate'])); // Ensure rating is between 1 and 5
                for ($i = 1; $i <= 5; $i++) {
                  if ($i <= $rating) {
                    echo '<i class="bi bi-star-fill text-warning"></i>'; // Full star
                  } else {
                    echo '<i class="bi bi-star text-muted"></i>'; // Empty star
                  }
                }
                ?>
              </p>

              <p>Comment: <?= nl2br(htmlspecialchars($row['comment'])) ?></p>

              <?php if (!empty($row['reply'])): ?>
                <div class="reply border p-2 mt-2 bg-white">
                  <strong>Vendor Reply:</strong>
                  <p><?= nl2br(htmlspecialchars($row['reply'])) ?></p>
                </div>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p>No reviews yet for this product.</p>
        <?php endif; ?>
      </div>
    </div>


    <!-- Footer -->
    <footer class="footer">
      <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
    </footer>

    <script>
      // Wait for the DOM to load
      document.addEventListener("DOMContentLoaded", function() {
        const mainImage = document.querySelector(".main-image");
        const thumbnails = document.querySelectorAll(".thumbnail-images img");

        thumbnails.forEach(thumb => {
          thumb.addEventListener("click", () => {
            mainImage.src = thumb.src;
          });
        });
      });
    </script>

    <script>
      document.addEventListener("DOMContentLoaded", function() {
        const tabLinks = document.querySelectorAll(".tab-link");
        const tabContents = document.querySelectorAll(".tab-content");

        tabLinks.forEach(link => {
          link.addEventListener("click", function() {
            // Remove active class from all tab titles
            tabLinks.forEach(l => l.classList.remove("active"));
            this.classList.add("active");

            // Hide all tab contents
            tabContents.forEach(content => content.classList.add("d-none"));

            // Show the selected tab content
            const targetID = this.getAttribute("data-tab");
            document.getElementById(targetID).classList.remove("d-none");
          });
        });
      });
    </script>

    <script>
      // Get elements
      const quantityInput = document.getElementById('quantity');
      const quantityHidden = document.getElementById('quantity-hidden');
      const minusBtn = document.getElementById('minus-btn');
      const plusBtn = document.getElementById('plus-btn');

      // Event listener for minus button
      minusBtn.addEventListener('click', function() {
        let quantity = parseInt(quantityInput.value);
        if (quantity > 1) {
          quantity--;
          quantityInput.value = quantity;
          quantityHidden.value = quantity; // Update hidden field value
        }
      });

      // Event listener for plus button
      plusBtn.addEventListener('click', function() {
        let quantity = parseInt(quantityInput.value);
        quantity++;
        quantityInput.value = quantity;
        quantityHidden.value = quantity; // Update hidden field value
      });
    </script>

    <script>
      function showTab(tabName) {
        // Hide all tab contents
        const tabContents = document.querySelectorAll('.tab-content');
        tabContents.forEach(content => {
          content.classList.add('d-none');
        });

        // Remove active class from all tab titles
        const tabTitles = document.querySelectorAll('.tab-titles li');
        tabTitles.forEach(title => {
          title.classList.remove('active');
        });

        // Show the selected tab content and set the tab title as active
        document.getElementById(tabName).classList.remove('d-none');
        const activeTab = document.querySelector(`.tab-titles li[onclick="showTab('${tabName}')"]`);
        activeTab.classList.add('active');
      }
    </script>

</body>

</html>