<?php
session_start();
// Include the database connection
include('database.php');
$subscription = "Business";
?>
<?php
//retrive all data for chart 1 (Most Visited Product)
$sql = "SELECT *
          FROM product
          ORDER BY visitCount DESC
          LIMIT 10";

//Prepare and execute
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

//assign all data into array //EX: $product_name = $product_data['pname']  **NOT $product_datas
$product_datas = [];
while ($row = $result->fetch_assoc()) {
  $row['vendorName'] = id2VendorName($conn, $row['vendorID']);
  $product_datas[] = $row;
}

//Chart 3
$sql = "SELECT *
          FROM product
          ORDER BY searchCount DESC
          LIMIT 10";

//Prepare and execute
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

//assign all data into array
$product_datas_search = [];
while ($row = $result->fetch_assoc()) {
  $row['vendorName'] = id2VendorName($conn, $row['vendorID']);
  $product_datas_search[] = $row;
}

//for vendor chart 2
$sql = "SELECT *
          FROM vendor
          ORDER BY visitCount DESC
          LIMIT 10";

//Prepare and execute
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

//assign all data into array
$vendor_datas = [];
while ($row = $result->fetch_assoc()) {
  $vendor_datas[] = $row;
}
function id2VendorName($conn, $vendor_id)
{
  //read all customer for the customer detail by customer id
  $sql = "SELECT * 
        FROM vendor
        WHERE vendorID = ? ";
  //prepare and execute
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $vendor_id);
  $stmt->execute();
  $result = $stmt->get_result();

  $row = $result->fetch_assoc();
  return $row['name'];
}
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
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

    .card h3 {
      font-size: 24px;
      margin-bottom: 20px;
      color: #000;
    }

    .report-section {
      display: flex;
      gap: 30px;
      padding: 20px;
      margin: 30px auto;
      background-color: #fff;
      font-family: Arial, sans-serif;
      align-items: flex-start;
      width: 100%;
    }

    .chart-container {
      flex: 1;
      min-width: 300px;
      height: 400px;
    }

    .table-container {
      flex: 1;
      min-width: 300px;
      margin-top: 100px;
    }

    .bar-chart {
      width: 100%;
      height: 450px;
      margin-bottom: 25px;
    }

    canvas {
      width: 100% !important;
      height: 100% !important;
    }

    .table-container table {
      width: 100%;
      border-collapse: collapse;
      background-color: #fff;
      border: 1px solid #ccc;
    }

    .table-container th,
    .table-container td {
      padding: 10px;
      border: 1px solid #ccc;
      text-align: left;
    }

    .table-container th {
      background-color: #f4f4f4;
    }

    .product-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 16px;
    }

    .product-table th,
    .product-table td {
      padding: 12px;
      border: 1px solid #1b4f72;
      text-align: left;
    }

    .product-table th {
      background-color: #dbe9f4;
      color: #1b4f72;
    }

    .product-table tbody tr:nth-child(even) {
      background-color: #f9f9f9;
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
        <a class="nav-link d-flex align-items-center" href="admin_dashboard.php">
          <i class="bi bi-house-door" class="me-2"></i>Home
        </a>
      </li>
      <li class="nav-item mb-4">
        <a class="nav-link d-flex align-items-center" href="admin_manage_vendor.php">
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
        <a class="nav-link active d-flex align-items-center" href="admin_report.php">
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
      <!--Chart 1-->
      <h3>Most Visited Vendor</h3>
      <div class="report-section">
        <!-- <div class="report-flex"> -->
        <!-- Bar chart placeholder -->
        <div class="chart-container">
          <canvas id="vendorChart"></canvas>
        </div>

        <?php
        //get product names nad visit counts
        $vendorNames = array_column($vendor_datas, 'name');
        $visitCounts = array_column($vendor_datas, 'visitCount');
        ?>

        <script>
          const ctxVendor = document.getElementById('vendorChart').getContext('2d');

          const vendorChart = new Chart(ctxVendor, {
            type: 'bar',
            data: {
              labels: <?php echo json_encode($vendorNames); ?>,
              datasets: [{
                label: 'Visit Count',
                data: <?php echo json_encode($visitCounts); ?>,
                backgroundColor: 'rgba(169, 202, 36, 0.8)'
              }]
            },
            options: {
              responsive: true,
              scales: {
                y: {
                  beginAtZero: true
                }
              }
            }
          });
        </script>

        <!-- Table of top visited products -->
        <div class="table-container">
          <table class="product-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Vendor Name</th>
                <th>Visit Counts</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 1; //index for max display 10 rows in table 
              //Dynamic Updated
              foreach ($vendor_datas as $vendor_data) {
                echo '<tr>';
                echo '<td>' . $i . '</td>';
                echo '<td>' . $vendor_data['name'] . '</td>';
                echo '<td>' . $vendor_data['visitCount'] . '</td>';
                echo '</tr>';
                if ($i == 10)
                  break;
                $i += 1;
              }
              ?>
            </tbody>
          </table>
        </div>
        <!-- </div> -->
      </div>

      <!--Chart 2-->
      <h3>Most Visited Product</h3>
      <div class="report-section">
        <!-- <div class="report-flex"> -->
        <!-- Bar chart placeholder -->
        <div class="chart-container">
          <canvas id="productChart"></canvas>
        </div>

        <?php
        //get product names nad visit counts
        $productNames = array_column($product_datas, 'pname');
        $visitCounts = array_column($product_datas, 'visitCount');
        ?>

        <script>
          const ctxProduct = document.getElementById('productChart').getContext('2d');

          const productChart = new Chart(ctxProduct, {
            type: 'bar',
            data: {
              labels: <?php echo json_encode($productNames); ?>,
              datasets: [{
                label: 'Visit Count',
                data: <?php echo json_encode($visitCounts); ?>,
                backgroundColor: 'rgba(169, 202, 36, 0.8)'
              }]
            },
            options: {
              responsive: true,
              scales: {
                y: {
                  beginAtZero: true
                }
              }
            }
          });
        </script>

        <!-- Table of top visited products -->
        <div class="table-container">
          <table class="product-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Product Name</th>
                <th>Vendor Name</th>
                <th>Visit Counts</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 1; //index for max display 10 rows in table 
              //Dynamic Updated
              foreach ($product_datas as $product_data) {
                echo '<tr>';
                echo '<td>' . $i . '</td>';
                echo '<td>' . $product_data['pname'] . '</td>';
                echo '<td>' . $product_data['vendorName'] . '</td>';
                echo '<td>' . $product_data['visitCount'] . '</td>';
                echo '</tr>';
                if ($i == 10)
                  break;
                $i += 1;
              }
              ?>
            </tbody>
          </table>
        </div>
        <!-- </div> -->
      </div>


      <!--Chart 3-->
      <h3>Most Search Product</h3>
      <div class="report-section">
        <!-- <div class="report-flex"> -->
        <!-- Bar chart placeholder -->
        <div class="chart-container">
          <canvas id="searchProductChart"></canvas>
        </div>

        <?php
        //get product names nad visit counts
        $productNames = array_column($product_datas_search, 'pname');
        $searchCounts = array_column($product_datas_search, 'searchCount');
        ?>

        <script>
          const ctxSearchProduct = document.getElementById('searchProductChart').getContext('2d');

          const searchProductChart = new Chart(ctxSearchProduct, {
            type: 'bar',
            data: {
              labels: <?php echo json_encode($productNames); ?>,
              datasets: [{
                label: 'Search Count',
                data: <?php echo json_encode($searchCounts); ?>,
                backgroundColor: 'rgba(169, 202, 36, 0.8)'
              }]
            },
            options: {
              responsive: true,
              scales: {
                y: {
                  beginAtZero: true
                }
              }
            }
          });
        </script>

        <!-- Table of top visited products -->
        <div class="table-container">
          <table class="product-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Product Name</th>
                <th>Vendor Name</th>
                <th>Search Counts</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $i = 1; //index for max display 10 rows in table 
              //Dynamic Updated
              foreach ($product_datas_search as $product_data) {
                echo '<tr>';
                echo '<td>' . $i . '</td>';
                echo '<td>' . $product_data['pname'] . '</td>';
                echo '<td>' . $product_data['vendorName'] . '</td>';
                echo '<td>' . $product_data['searchCount'] . '</td>';
                echo '</tr>';
                if ($i == 10)
                  break;
                $i += 1;
              }
              ?>
            </tbody>
          </table>
        </div>
        <!-- </div> -->
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>

</body>

</html>