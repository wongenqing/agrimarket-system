<?php
session_start();
include('database.php');
require_once('VendorClass.php');

// Redirect if admin not logged in
if (!isset($_SESSION["adminID"])) {
  header("Location: login.php");
  exit();
}

// Instantiate the class
$vendorManager = new Vendor($conn);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $vendorID = $_POST['vendorID'];
  if (isset($_POST['approve'])) {
    $vendorManager->updateVendorStatus($vendorID, 'Approved');
  } elseif (isset($_POST['decline'])) {
    $vendorManager->updateVendorStatus($vendorID, 'Declined');
  }
}

$result = $vendorManager->getAllVendors();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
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
      overflow-x: auto;
      /* Add horizontal scroll only when needed */
    }

    .card {
      background: white;
      width: 200%;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    h2 {
      color: #3a4048;
      font-weight: bold;
    }

    .container {
      width: 90%;
      margin: 20px auto;
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
    }

    table,
    th,
    td {
      border: 1px solid #ddd;
    }

    th,
    td {
      padding: 10px;
      text-align: left;
    }

    th {
      background-color: #007bff;
      color: white;
    }

    .btn {
      padding: 6px 10px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 14px;
    }

    .btn-edit {
      background-color: #28a745;
      color: white;
    }

    .btn-suspend {
      background-color: #dc3545;
      color: white;
    }

    .btn-reactivate {
      background-color: #ffc107;
      color: black;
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

    .btn-approve {
      background-color: #28a745;
      color: white;
    }

    .btn-decline {
      background-color: #dc3545;
      color: white;
    }
  </style>
</head>

<body>
  <!-- Sidebar -->
  <div id="sidebar" class="p-3">
    <a class="navbar-brand" href="#"><img src="assets/logo.png" alt="Logo"></a>
    <ul class="nav flex-column">
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="admin_dashboard.php">
          <i class="bi bi-house-door" class="me-2"></i>Home
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link active d-flex align-items-center" href="admin_manage_vendor.php">
          <i class="bi bi-person-lines-fill" class="me-2"></i>Manage Vendor
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="admin_manage_product.php">
          <i class="bi bi-box-seam-fill" class="me-2"></i>Manage Product
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="admin_manage_order.php">
          <i class="bi bi-receipt"></i>Manage Order
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="admin_report.php">
          <i class="bi bi-clipboard-data" class="me-2"></i>Report
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="admin_profile.php">
          <i class="bi bi-person" class="me-2"></i>My Account
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="admin_resetpassword.php">
          <i class="bi bi-lock" class="me-2"></i>Reset Password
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
    <h2>Welcome to Admin Dashboard</h2>
    <div class="card">
      <form action="" method="POST">
        <h3>Manage Vendors Account</h3>
        <table>
          <thead>
            <tr>
              <th>VendorID</th>
              <th>Subscription</th>
              <th>Name</th>
              <th>Email</th>
              <th>Company Contact</th>
              <th>Address</th>
              <th>Bank Information</th>
              <th>Company Registration</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr>
                <form method="POST">
                  <td><?php echo $row['vendorID']; ?></td>
                  <td><?php echo htmlspecialchars($row['subscription']); ?></td>
                  <td><?php echo htmlspecialchars($row['name']); ?></td>
                  <td><?php echo htmlspecialchars($row['email']); ?></td>
                  <td><?php echo htmlspecialchars($row['company_contact']); ?></td>
                  <td><?php echo htmlspecialchars($row['address']); ?></td>
                  <td>
                    <?php
                    $bankInfoPath = htmlspecialchars($row['bank_information']);
                    if ($bankInfoPath && file_exists($bankInfoPath)) {
                      echo '<a href="' . $bankInfoPath . '" target="_blank">View Bank Infomation File</a>';
                    } else {
                      echo 'No File';
                    }
                    ?>
                  </td>
                  <td>
                    <?php
                    $companyRegPath = htmlspecialchars($row['company_registration']);
                    if ($companyRegPath && file_exists($companyRegPath)) {
                      echo '<a href="' . $companyRegPath . '" target="_blank">View Company Registration File</a>';
                    } else {
                      echo 'No File';
                    }
                    ?>
                  </td>

                  <td><?php echo htmlspecialchars($row['status']); ?></td>
                  <td>
                    <input type="hidden" name="vendorID" value="<?php echo $row['vendorID']; ?>">
                    <?php if ($row['status'] === 'Pending'): ?>
                      <button type="submit" name="approve" class="btn btn-approve">Approve</button>
                      <button type="submit" name="decline" class="btn btn-decline">Decline</button>
                    <?php else: ?>
                      <span>N/A</span>
                    <?php endif; ?>
                  </td>
                </form>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </form>
    </div>
  </div>


  <!-- Footer -->
  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>

</body>

</html>

<?php
$conn->close();
?>