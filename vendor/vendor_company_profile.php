<?php
//start session
session_start();

// Include the database connection
include('database.php');
include('VendorClass.php');
// Initialize Vendor object
$vendorManager = new Vendor($conn);

$vendor_id = $_SESSION["vendor_id"];
$vendor_status = $_SESSION['vendor_status'];
$subscription = $_SESSION['subscription'];
?>
<?php
//read from database
$sql = "SELECT * 
    FROM vendor
    WHERE vendorID = ?";

//prepare and execute
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$result = $stmt->get_result();
// Fetch the result as an associative array
$vendor = $result->fetch_assoc();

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

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      font-weight: bold;
      margin-bottom: 5px;
    }

    .form-group input,
    .form-group textarea {
      width: 97%;
      padding: 10px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    .update-btn {
      color: white;
      padding: 10px 20px;
      border-radius: 20px;
      text-align: center;
      display: block;
      width: 97%;
      cursor: pointer;
      border: none;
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
        <a class="nav-link d-flex align-items-center" href="vendor_dashboard.php">
          <i class="bi bi-house-door" class="me-2"></i>Home
        </a>
      </li>
      <li class="nav-item mb-4">
        <a href="vendor_add_new_product.php" class="nav-link d-flex align-items-center">
          <i class="bi bi-plus-circle" class="me-2"></i>Add New Product
        </a>
      </li>
      <?php
      if ($_SESSION['subscription'] == "Business") {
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
        <a class="nav-link active d-flex align-items-center" href="javascript:void(0);" onclick="window.location.replace('vendor_company_profile.php');">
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
    <h2>Settings - Company Information</h2>

    <div class="card">
      <h3 class="mb-4"></h3>
      <form action="" method="POST">
        <div class="form-group">
          <label for="contact">Company Contact Number</label>
          <input name="company_contact" type="text" id="contact" placeholder="Enter company contact number" value="<?php echo $vendor['company_contact']; ?>">
        </div>
        <div class="form-group">
          <label for="address">Company Address</label>
          <textarea name="company_address" id="address" rows="3" placeholder="Enter company address"><?php echo $vendor['address']; ?></textarea>
        </div>
        <div class="form-group">
          <label for="postcode">Post Code</label>
          <input name="company_postcode" type="text" id="postcode" placeholder="Enter post code" value="<?php echo $vendor['postcode']; ?>">
        </div>
        <div class="form-group">
          <label for="state">State</label>
          <input name="company_state" type="text" id="state" placeholder="Enter state" value="<?php echo $vendor['state']; ?>">
        </div>
        <div class="form-group">
          <label for="city">City</label>
          <input name="company_city" type="text" id="city" placeholder="Enter city" value="<?php echo $vendor['city']; ?>">
        </div>

        <button type="submit" class="btn btn-success update-btn">Update</button>
      </form>
    </div>
  </div>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //get user data
    $contact = $_POST['company_contact'];
    $address = $_POST['company_address'];
    $postcode = $_POST['company_postcode'];
    $state = $_POST['company_state'];
    $city = $_POST['company_city'];

    //validation
    if (empty($contact) || empty($address) || empty($postcode) || empty($state) || empty($city)) {
      // If any field is empty, display an error message
      echo "<script>alert('All fields are required. Please fill in all the fields.');</script>";
    } else {
      $vendorManager->updateCompanyProfile((int)$contact, $address, (int)$postcode, $state, $city, $vendor_id);
      //updateCompanyProfile((int)$contact, $address, (int)$postcode, $state, $city, $vendor_id);
    }
  }
  function updateCompanyProfile($contact, $address, $postcode, $state, $city, $id)
  {
    include('database.php');
    // Prepare the SQL query for updating the vendor data
    $sql = "UPDATE vendor SET company_contact = ?, address = ?, postcode = ?, state = ?, city = ? WHERE vendorID = ?";

    // Initialize prepared statement
    $stmt = $conn->prepare($sql);

    // Bind parameters to the prepared statement
    $stmt->bind_param("isissi", $contact, $address, $postcode, $state, $city, $id);

    // Execute the query
    if ($stmt->execute()) {
      echo "<script>alert('Your profile has been updated successfully!'); window.location.href = 'vendor_company_profile.php';</script>";
    } else {
      echo "<script>alert('There was an error updating your profile.');</script>";
    }

    // Close the statement
    $stmt->close();
  }
  ?>

  <!-- Footer -->
  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>

</body>

</html>