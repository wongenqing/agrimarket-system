<?php
//start session
session_start();

// Include the database connection
include('database.php');
include('VendorClass.php');
// Initialize Vendor object
$vendorManager = new Vendor($conn);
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
    /* General Body Style */
    body {
      margin: 0;
      padding: 0;
      background: #f8f9fa;
      font-family: 'Arial', sans-serif;
    }

    /* Navigation Bar */
    .navbar {
      background-color: #ffec96;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .navbar-nav .nav-link {
      font-size: 18px;
      font-weight: 500;
      color: #333;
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

    /* Vendor Registration Card */
    .register-card {
      max-width: 1200px;
      margin: 50px auto;
      padding: 30px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      border-radius: 12px;
      background: #fff;
      margin-bottom: 80px;
      border: 1px solid #ddd;
    }

    /* Section Heading */
    h4 {
      font-size: 28px;
      color: #333;
      font-weight: 700;
      margin-bottom: 30px;
    }

    /* Section Style */
    .section {
      padding: 20px;
      background: #f9f9f9;
      border-radius: 10px;
      margin-bottom: 20px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    /* Form Group Styling */
    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      font-size: 16px;
      font-weight: 600;
      color: #333;
      margin-bottom: 8px;
    }

    .form-group input {
      width: 100%;
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #ddd;
      background: #f1f1f1;
      font-size: 16px;
      color: #333;
      transition: border-color 0.3s ease;
    }

    .form-group input:focus {
      border-color: #28a745;
      outline: none;
    }

    /* Submit Button */
    .register-btn {
      background-color: #28a745;
      color: white;
      font-size: 18px;
      padding: 14px 0;
      width: 100%;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      transition: background-color 0.3s ease;
    }

    .register-btn:hover {
      background-color: #218838;
    }

    /* Footer */
    .footer {
      background-color: #969FAA;
      text-align: center;
      font-size: 14px;
      color: #fff;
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
      <h4 class="text-center mb-4">Vendor Registration</h4>
      <form class="container" method="POST" enctype="multipart/form-data">
        <div class="row">
          <!-- Left Column: Personal Information -->
          <div class="col-md-6">
            <div class="section">
              <div class="form-group">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your name" required>
              </div>
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" required>
              </div>
              <div class="form-group">
                <label for="contact">Contact Number</label>
                <input type="text" id="contact" name="contact" placeholder="Enter contact number" required>
              </div>
              <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>
              </div>
              <div class="form-group">
                <label for="confirm-password">Confirm Password</label>
                <input type="password" id="confirm-password" name="confirm_password" placeholder="Confirm your password" required>
              </div>
              <div class="form-group">
                <label>Upload Profile Image (JPG, JPEG, and PNG)</label>
                <input type="file" name="profile_image" required>
              </div>
            </div>
          </div>

          <!-- Right Column: Company Information -->
          <div class="col-md-6">
            <div class="section">
              <div class="form-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" placeholder="Enter company address" required>
              </div>
              <div class="form-group">
                <label for="postcode">Post Code</label>
                <input type="text" id="postcode" name="postcode" placeholder="Enter post code" required>
              </div>
              <div class="form-group">
                <label for="state">State</label>
                <input type="text" id="state" name="state" placeholder="Enter state" required>
              </div>
              <div class="form-group">
                <label for="city">City</label>
                <input type="text" id="city" name="city" placeholder="Enter city" required>
              </div>
              <div class="form-group">
                <label>Upload Company Registration File (PDF and DOCX)</label>
                <input type="file" name="company_registration" required>
              </div>
              <div class="form-group">
                <label>Upload Company Bank Information (PDF and DOCX)</label>
                <input type="file" name="bank_info" required>
              </div>
            </div>
          </div>
        </div>

        <button type="submit" class="btn btn-success register-btn">Register</button>
      </form>
      <div class="text-center mt-3">
        <p>Have already an account? <a href="login.php">Login</a></p>
      </div>
    </div>
  </div>

  <?php
  // Define allowed image extensions as a constant array
  define('ALLOWED_IMAGE_EXTENSIONS', ['jpg', 'jpeg', 'png']);
  define('ALLOWED_DOC_EXTENSIONS', ['pdf', 'doc', 'docx']);

  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //get uer input
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $contact = $_POST['contact'];
    $address = $_POST['address'];
    $postcode = $_POST['postcode'];
    $state = $_POST['state'];
    $city = $_POST['city'];

    // Check if passwords match
    if ($password !== $confirm_password) {
      echo "<script>alert('Passwords do not match!');</script>";
      exit;
    }

    // Process file uploads
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
      $profile_image = $_FILES['profile_image'];
      $file_name = $profile_image['name'];
      $file_tmp = $profile_image['tmp_name'];
      $file_size = $profile_image['size'];
      $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

      // Check if the file extension is valid (e.g., .jpg, .jpeg, .png)
      if (!in_array($file_ext, ALLOWED_IMAGE_EXTENSIONS)) {
        echo "<script>alert('Invalid file type. Only JPG, JPEG, and PNG files are allowed.');</script>";
        exit;
      } else {
        $upload_dir = './profile_image/';
        if (!file_exists($upload_dir)) {
          mkdir($upload_dir, 0777, true);
        }

        $new_file_name = uniqid('img_', true) . '.' . $file_ext;
        $destination = $upload_dir . $new_file_name;

        if (move_uploaded_file($file_tmp, $destination)) {
        } else {
          echo "<script>alert('Error: Failed to move the uploaded file.');</script>";
          exit;
        }
      }
    }


    // Process company registration file upload
    if (isset($_FILES['company_registration']) && $_FILES['company_registration']['error'] == 0) {
      $company_registration = $_FILES['company_registration'];
      $file_name_registration = $company_registration['name'];
      $file_tmp_registration = $company_registration['tmp_name'];
      $file_size_registration = $company_registration['size'];
      $file_ext_registration = strtolower(pathinfo($file_name_registration, PATHINFO_EXTENSION));

      // Check if the file extension is valid (e.g., .pdf, .doc)
      if (in_array($file_ext_registration, ALLOWED_DOC_EXTENSIONS)) {
        // Ensure the directory exists
        $upload_dir_registration = './company_registration/';
        if (!file_exists($upload_dir_registration)) {
          mkdir($upload_dir_registration, 0777, true);  // Create directory if it doesn't exist
        }

        // Generate a new file name, e.g., "v_email_company_registration.pdf"
        $new_file_name_registration = uniqid('company_registration_', true) . '.' . $file_ext_registration;
        $destination_registration = $upload_dir_registration . $new_file_name_registration;

        // Move the uploaded file to the new directory with the new name
        if (move_uploaded_file($file_tmp_registration, $destination_registration)) {
          //echo "Company registration file uploaded successfully as: " . $new_file_name_registration;
        } else {
          echo "<script>alert('Error: Failed to move the uploaded company registration file.');</script>";
          exit;
        }
      } else {
        echo "<script>alert('Invalid file type for company registration. Only PDF and DOC files are allowed.');</script>";
        exit;
      }
    }

    // Process bank info file upload
    if (isset($_FILES['bank_info']) && $_FILES['bank_info']['error'] == 0) {
      $bank_info = $_FILES['bank_info'];
      $file_name_bank_info = $bank_info['name'];
      $file_tmp_bank_info = $bank_info['tmp_name'];
      $file_size_bank_info = $bank_info['size'];
      $file_ext_bank_info = strtolower(pathinfo($file_name_bank_info, PATHINFO_EXTENSION));

      // Check if the file extension is valid (e.g., .pdf, .docx)
      if (in_array($file_ext_bank_info, ALLOWED_DOC_EXTENSIONS)) {
        // Ensure the directory exists
        $upload_dir_bank_info = './bank_info/';
        if (!file_exists($upload_dir_bank_info)) {
          mkdir($upload_dir_bank_info, 0777, true);  // Create directory if it doesn't exist
        }

        // Generate a new file name, e.g., "v_email_bank_info.pdf"
        $new_file_name_bank_info = uniqid('bank_info_', true) . '.' . $file_ext_bank_info;
        $destination_bank_info = $upload_dir_bank_info . $new_file_name_bank_info;

        // Move the uploaded file to the new directory with the new name
        if (move_uploaded_file($file_tmp_bank_info, $destination_bank_info)) {
          //echo "Bank information file uploaded successfully as: " . $new_file_name_bank_info;
        } else {
          echo "<script>alert('Error: Failed to move the uploaded bank information file.');</script>";
          exit;
        }
      } else {
        echo "<script>alert('Invalid file type for bank information. Only PDF and DOCX files are allowed.');</script>";
        exit;
      }
    }

    $vendorManager->registerVendor($name, $email, $password, $destination, $contact, $address, $postcode, $state, $city, $destination_registration, $destination_bank_info);
  }
  ?>

  <!-- Footer -->
  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>

</body>

</html>