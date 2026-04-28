<?php
session_start();
include('database.php');
include('ProductClass.php');

$productCount = $_SESSION['product_count'];
$subscription = $_SESSION['subscription'];

// Initialize Product object
$productManager = new Product($conn);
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
      /* Adjust spacing between icon and text */
      font-size: 1.2rem;
      /* Adjust icon size if needed */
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
      /* Make the anchor tag a block-level element */
      width: 200px;
      /* Ensure it takes up the full width of the <li> */
      color: inherit;
      /* Inherit the text color from <li> */
      text-decoration: none;
      /* Remove the default underline from the anchor */
      padding: 10px 0;
      /* Add some padding if needed */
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

    .form-group {
      margin-bottom: 15px;
    }

    label {
      display: block;
      font-weight: bold;
      margin-bottom: 5px;
    }

    input,
    textarea {
      width: 97%;
      padding: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    select {
      width: 97%;
      padding: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    .file-input {
      padding: 10px;
      background: rgb(94, 132, 4);
      color: white;
      border-radius: 5px;
      text-align: center;
      cursor: pointer;
      width: 97%;
    }

    .submit-btn {
      width: 97%;
      padding: 10px;
      color: white;
      border: none;
      border-radius: 20px;
      cursor: pointer;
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
        <a class="nav-link d-flex align-items-center" href="vendor_dashboard.php">
          <i class="bi bi-house-door" class="me-2"></i>Home
        </a>
      </li>
      <li class="nav-item mb-4">
        <a href="javascript:void(0);" class="nav-link active d-flex align-items-center"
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
    <h2>Add New Product</h2>
    <div class="card">
      <h3 class="mb-4">New Product</h3>
      <form action="" method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <label>Upload Product Images (Max 3)</label>
          <input type="file" name="product_images[]" multiple class="file-input" accept="image/*" max="3">
        </div>
        <div class="form-group">
          <label>Product Name</label>
          <input type="text" name="product_name" placeholder="Enter product name" required>
        </div>
        <div class="form-group">
          <label>Description</label>
          <textarea rows="4" name="description" placeholder="Enter product description"></textarea>
        </div>
        <div class="form-group">
          <label>Unit Price</label>
          <input type="number" name="unit_price" step="0.01" placeholder="Enter price">
        </div>
        <div class="form-group">
          <label>Stock</label>
          <input type="number" name="stock" placeholder="Enter stock quantity">
        </div>
        <div class="form-group">
          <label>Category</label>
          <select name="category" class="category-select">
            <option value="0"> Select a Category</option>
            <option value="1">Livestock</option>
            <option value="2">Crops</option>
            <option value="3">Dairy Product</option>
            <option value="4">Edible Forestry Products</option>
            <option value="5">Fish Farming & Miscellaneous</option>
          </select>
        </div>
        <button type="submit" class="btn btn-success submit-btn">Submit</button>
      </form>
      </di>
    </div>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $product_name = $_POST['product_name'];
      $description = $_POST['description'];
      $unit_price = $_POST['unit_price'];
      $stock = $_POST['stock'];
      $category = (int) $_POST['category'];

      $product_images = $_FILES['product_images'];
      $vendor_id = $_SESSION['vendor_id']; // Replace this with your actual session vendor id

      try {
        // Use class method to handle product addition
        $productManager->addProduct($vendor_id, $category, $product_name, $description, $unit_price, $stock, $product_images);
        echo "<script>alert('New Product Added Successfully!'); window.location.href='vendor_dashboard.php';</script>";
        exit();
      } catch (Exception $e) {
        echo "<script>alert('Error: " . $e->getMessage() . "');</script>";
      }
    }


    ?>
    <!-- Footer -->
    <footer class="footer">
      <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
    </footer>

</body>

</html>