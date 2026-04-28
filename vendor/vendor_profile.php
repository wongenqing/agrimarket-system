<?php
//start session
session_start();

// Include the database connection
include('database.php');
include('VendorClass.php');
// Initialize Vendor object
$vendorManager = new Vendor($conn);

//session get vendor id
$vendor_id = $_SESSION["vendor_id"];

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

    .profile-image {
      width: 120px;
      height: 120px;
      background: #8a9ead;
      border-radius: 50%;
      margin: auto;
      display: block;
      overflow: hidden;
    }

    .profile-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;

    }

    .upload-btn {
      display: block;
      background: #24527a;
      color: white;
      text-align: center;
      padding: 5px;
      margin: 10px auto;
      width: 150px;
      border-radius: 5px;
      cursor: pointer;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .form-group label {
      display: block;
      font-weight: bold;
      margin-bottom: 5px;
    }

    .form-group input {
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
          <i class="bi bi-house-door"></i>Home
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
        <a class="nav-link active d-flex align-items-center" href="vendor_profile.php">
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
    <h2>Settings - Personal Information</h2>
    <div class="card">
      <h3 class="mb-4"></h3>
      <form action="" method="POST" enctype="multipart/form-data">
        <div class="profile-image">
          <?php echo '<img src=' . $vendor['image'] . ' alt="' . $vendor['name'] . '"' . '> ' ?>
        </div>
        <!-- File upload input -->
        <div class="form-group">
          <label for="file-upload" class="upload-btn">Upload Image</label>
          <input type="file" name="vendor_image" id="file-upload" style="display: none;" />
        </div>
        <div class="form-group">
          <label for="name">Name</label>
          <input name="vendor_name" type="text" id="name" placeholder="Enter your name" value="<?php echo $vendor['name']; ?>">
        </div>
        <div class="form-group">
          <label for="email">Email</label>
          <input name="vendor_email" type="email" id="email" placeholder="Enter your email" value="<?php echo $vendor['email']; ?>">
        </div>
        <div class="form-group">
          <label for="password">Password</label>
          <input name="vendor_password" type="password" id="password" placeholder="Enter your password" value="<?php echo $vendor['password']; ?>">
        </div>
        <button type="submit" class="btn btn-success update-btn">Update</button>
      </form>
    </div>
  </div>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //get user input
    $name = $_POST['vendor_name'];
    $email = $_POST['vendor_email'];
    $password = $_POST['vendor_password'];
    $image_path = $vendor['image'];

    // Handle file upload if a file is selected
    if (isset($_FILES['vendor_image']) && $_FILES['vendor_image']['error'] == 0) {
      $allowed_extensions = ['jpg', 'jpeg', 'png']; // Allowed file extensions
      $upload_dir = './profile_image/'; // Set your directory to store images

      // Get the file's extension
      $file_extension = pathinfo($_FILES['vendor_image']['name'], PATHINFO_EXTENSION);

      // Check if the file extension is allowed
      if (in_array(strtolower($file_extension), $allowed_extensions)) {
        // Generate a new file name: vendor{vendor_id}_profileImage.extension
        $new_file_name = 'vendor' . $vendor_id . '_profileImage.' . $file_extension;
        $uploaded_file = $upload_dir . $new_file_name;

        // Move the uploaded file to the server directory
        if (move_uploaded_file($_FILES['vendor_image']['tmp_name'], $uploaded_file)) {
          // Image uploaded successfully, update vendor image path
          $image_path = $uploaded_file;
        } else {
          // Handle error if file upload fails
          echo "<script>alert('Image upload failed!');</script>";
        }
      } else {
        // If the file extension is not allowed
        echo "<script>alert('Only JPG and PNG images are allowed!');</script>";
      }
    }

    // Validation: Check if fields are not empty
    if (empty($name) || empty($email) || empty($password)) {
      // If any field is empty, display an error message
      echo "<script>alert('All fields are required. Please fill in all the fields.');</script>";
    } else {
      // Proceed with database update if validation passes

      $vendorManager->updateProfile($vendor_id, $name, $email, $password, $image_path);

      $stmt->close();
    }
  }
  ?>

  <!-- Footer -->
  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>

</body>

</html>