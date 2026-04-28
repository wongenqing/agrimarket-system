<?php
//start session
session_start();

// Include the database connection
include('database.php');

//get user data from session
$vendor_id = $_SESSION['vendor_id'];
$vendor_status = $_SESSION['vendor_status'];
$subscription = $_SESSION['subscription'];
//$subscription = null;
?>
<?php
//read all product for the vendor with id and status is completed
$sql = "SELECT * 
            FROM product
            WHERE vendorID = ? 
            AND status = 'Approved'";

//prepare and execute
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$result = $stmt->get_result();

//assign all suitable data into array
$products = [];
while ($row = $result->fetch_assoc()) {
  $products[] = $row;
}

//read all product for the vendor to get count
$sql = "SELECT * 
            FROM product
            WHERE vendorID = ?";

//prepare and execute
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$result = $stmt->get_result();

//assign all suitable data into new array
$products_2 = [];
while ($row = $result->fetch_assoc()) {
  $products_2[] = $row;
}

// Get the product count
$productCount = count($products_2);

// Store the product count in session
$_SESSION['product_count'] = $productCount;
$_SESSION['low_stock_rate'] = 10;
?>
<?php //select subscription
if (empty($subscription) && $vendor_status == "Approved") {
  header('Location: VendorSubscription.php');
  exit();
}
?>
<?php
class LowStockAlert
{
  public $productName;
  public $stockRemaining;

  // Constructor to initialize properties
  public function __construct($productName, $stockRemaining)
  {
    $this->productName = $productName;
    $this->stockRemaining = $stockRemaining;
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vendor Dashboard</title>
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
      margin-bottom: 50px;
    }

    #content a {
      display: block;
      width: 200px;
      color: inherit;
      text-decoration: none;
      padding: 10px 0;
    }

    #content a:hover {
      background: #dcddde;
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

    .product-list {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }

    .product-card {
      width: 200px;
      background: #94a95b;
      color: white;
      padding: 20px;
      border-radius: 10px;
      text-align: center;
    }

    .product-image {
      width: 100%;
      height: 100px;
      background: white;
      border-radius: 10px;
      overflow: hidden;
    }

    .product-image img {
      width: 100%;
      height: 100%;
      object-fit: contain;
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
  <!-- Sidebar -->
  <div id="sidebar" class="p-3">
    <a class="navbar-brand" href="#"><img src="assets/logo.png" alt="Logo"></a>
    <ul class="nav flex-column">
      <li class="nav-item mb-4">
        <a class="nav-link active d-flex align-items-center" href="vendor_dashboard.php">
          <i class="bi bi-house-door" class="me-2"></i>Home
        </a>
      </li>
      <li class="nav-item mb-4">
        <a href="javascript:void(0);" class="nav-link d-flex align-items-center"
          onclick="<?php if ($vendor_status == "Approved") echo "window.location.replace('vendor_add_new_product.php');"; ?>">
          <i class="bi bi-plus-circle" class="me-2"></i>Add New Product
        </a>
      </li>
      <?php
      if ($subscription == "Business") {
        echo '<li class="nav-item mb-4">';
        echo '<a class="nav-link d-flex align-items-center" href="vendor_report.php">';
        echo '<i class="bi bi-clipboard-data" class="me-2"></i>Report';
        echo '</a>';
        echo '</li>';
      }
      ?>
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="vendor_manage_order.php">
          <i class="bi bi-receipt" class="me-2"></i>Manage Order
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="javascript:void(0);" onclick="window.location.replace('vendor_reply_comment.php');">
          <i class="bi bi-chat-dots"></i>Reply Comments
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="vendor_profile.php">
          <i class="bi bi-person" class="me-2"></i>My Account
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="javascript:void(0);" onclick="window.location.replace('vendor_company_profile.php');">
          <i class="bi bi-building" class="me-2"></i>My Company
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
    <h2>Welcome to Vendor Dashboard</h2>
    <div class="card">
      <?php
      if (count($products) == 0) {
        //no product
        echo "<h4>Currently No Product</h4>";
      } else {
        //have product
        echo "<h2>Product List</h2>";
        echo '<div class="product-list">';
        foreach ($products as $product) {
          echo "<div class='product-card'>";
          echo '<div class="product-image">';
          //echo '<img src= http://localhost/groupAssignment/product_images/v1_product1_image1.png';
          echo '<img src=' . $product['image1'] . ' alt="' . $product['pname'] . '">';
          echo '</div>';
          echo '    <p>' . $product['pname'] . '</p>';
          echo '    <p>RM ' . number_format($product['unitPrice'], 2) . '</p>';
          echo '    <p>Stock: ' . $product['stock'] . '</p>';
          echo '    <button class="btn btn-primary" onclick="window.location.href=\'VendorEditProduct.php?id=' . $product['productID'] . '\'">Edit</button>';
          echo '</div>';
        }
        echo "</div>";
      }
      // Initialize an empty array to hold LowStockAlert objects
      $low_stock_alerts = [];

      //show low stock alert
      foreach ($products as $product) {
        //get data from session
        $low_alert_flag = $_SESSION['low_stock_alert_flag'];
        $low_stock_rate = $_SESSION['low_stock_rate'];

        // Check if low stock alert flag is true and stock is below the threshold
        if ($low_alert_flag && $product['stock'] < $low_stock_rate) {
          // Create a LowStockAlert object and add it to the array
          $low_stock_alerts[] = new LowStockAlert($product['pname'], $product['stock']);
        }
      }

      // If there are any low stock alerts, send them to JavaScript
      if (!empty($low_stock_alerts)) {
        // Output JavaScript with product names and stock remaining
        echo "<script>";
        echo "var lowStockAlerts = [];"; // Initialize empty array in JavaScript

        // Loop through the PHP array and pass the data to JavaScript
        foreach ($low_stock_alerts as $alert) {
          echo "lowStockAlerts.push({productName: '" . addslashes($alert->productName) . "', stockRemaining: " . $alert->stockRemaining . "});";
        }

        // Now display the alerts at once
        echo "var alertMessage = '';"; // Initialize empty string to store the message

        // Loop through the lowStockAlerts array and create a message string
        echo "lowStockAlerts.forEach(function(alert) {";
        echo "alertMessage += 'Low Stock Alert! Product: ' + alert.productName + ' - Stock Remaining: ' + alert.stockRemaining + '\\n';";
        echo "});";

        // Display the alert with all low stock products
        echo "alert(alertMessage);";
        echo "</script>";

        $_SESSION['low_stock_alert_flag'] = FALSE;
      }
      ?>
      <h3 class="mb-4"></h3>
      <form action="" method="POST">

      </form>
    </div>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>

</body>

</html>