<?php
//start session
session_start();

// Include the database connection
include('database.php');

//get user data from session
$vendor_id = $_SESSION['vendor_id'];
$vendor_status = $_SESSION['vendor_status'];
$subscription = $_SESSION['subscription'];
?>
<?php
//if no vendor id in session(*Admin login), then select all
if (isset($_SESSION['vendor_id'])) {
  //read all product for the vendor with id and status is completed
  $sql = "SELECT * 
              FROM review
              WHERE vendorID = ? 
              ORDER BY (reply IS NULL OR reply = '') DESC, reviewID ASC";

  //prepare and execute
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $vendor_id);
  $stmt->execute();
  $result = $stmt->get_result();
} else {
  //admin display all
  $sql = "SELECT * 
              FROM review
              ORDER BY (reply IS NULL OR reply = '') DESC, reviewID ASC";

  //prepare and execute
  $stmt = $conn->prepare($sql);
  //$stmt->bind_param("i", $vendor_id);
  $stmt->execute();
  $result = $stmt->get_result();
}


//assign all suitable data into array
$reviews = [];
while ($row = $result->fetch_assoc()) {
  $reviews[] = $row;
}
?>
<?php
// Include the ReviewClass
include('ReviewClass.php');

// Create an instance of ReviewClass
$reviewClass = new Review($conn);

//get user data from session
$vendor_id = $_SESSION['vendor_id'];
$vendor_status = $_SESSION['vendor_status'];
$subscription = $_SESSION['subscription'];

// Fetch reviews for the vendor (or all reviews for admin)
$reviews = $reviewClass->getReviewsByVendor($vendor_id);

// Reply to a comment if the form is submitted
if (isset($_POST['comment_id']) && isset($_POST['reply'])) {
  $comment_id = (int) $_POST['comment_id'];
  $reply = trim($_POST['reply']);

  if ($reviewClass->replyToReview($comment_id, $reply)) {
    // Redirect to the page with a success message
    header("Location: vendor_reply_comment.php?status=success");
    exit();
  } else {
    echo "<script>alert('Error replying to the comment.');</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reviews</title>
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
      width: 104%;
      margin-bottom: 50px;
      position: fixed;
      height: 100vh;
      overflow-y: auto;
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
      width: 80%;
    }

    h2 {
      color: #3a4048;
      font-weight: bold;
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

    .content-area {
      width: 90%;
      max-width: 1000px;
      margin: 40px auto;
      border: 3px solid #1b4f72;
      padding: 20px;
      box-sizing: border-box;
    }

    .comment-card {
      display: flex;
      flex-direction: row;
      align-items: flex-start;
      border: 2px solid #1b4f72;
      margin-bottom: 30px;
      padding: 15px;
      gap: 15px;
      background-color: #ffffff;
    }

    .product-info {
      text-align: center;
    }

    .product-image {
      width: 150px;
      height: 150px;
      margin-bottom: 10px;
      margin-top: 10px;
    }

    .product-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      /* This will make sure the image covers the container without overflowing */
      object-position: center;
      /* This ensures the image is centered */
      border-radius: 5px;
      /* Optional: You can add rounded corners for aesthetics */
    }

    .product-name {
      font-weight: bold;
      margin-bottom: 4px;
    }

    .rating {
      font-size: 14px;
    }

    .customer-name {
      margin-top: 20px;
    }

    .customer-image {
      width: 50px;
      height: 50px;
      border-radius: 50%;
    }

    .customer-image img {
      width: 100%;
      /* Image takes full width of the container */
      height: 100%;
      /* Image takes full height of the container */
      object-fit: cover;
      /* Ensures the image covers the container while maintaining aspect ratio */
      object-position: center;
      /* Centers the image if it needs to be cropped */
      border-radius: 50%;
      /* Optional: Makes the image round */
    }

    .comment-section {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .customer-section {
      display: flex;
      flex-direction: column;
      align-items: left;
      gap: 10px;
      flex: 1;
    }

    .customer-header {
      display: flex;
      flex-direction: row;
      align-items: center;
      gap: 15px;
    }

    .comment-text {
      border: 2px solid #1b4f72;
      padding: 10px;
      height: 80px;
      background-color: #f0f8ff;
      color: #1b4f72;
    }

    .reply-input {
      border: 2px solid #1b4f72;
      padding: 10px;
      height: 50px;
      width: 100%;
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
        <a class="nav-link active d-flex align-items-center" href="javascript:void(0);" onclick="window.location.replace('vendor_reply_comment.php');">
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
    <h2>Reply Comments</h2>
    <div class="card">
      <?php
      if (empty($reviews)) {
        echo "<h4>Currently No Comment</h4>";
      }
      foreach ($reviews as $review) {
        echo '<div class="comment-card">';
        echo '<div class="product-info">';
        echo '<div class="product-image"><img src="' . id2ProductImagePath($conn, $review['productID']) . '" /></div>';
        echo '<div class="product-name">' . id2ProductName($conn, $review['productID']) . '</div>';
        echo '<div class="rating">Rating: ' . $review['rate'] . ' / 5</div>';
        echo '</div>';

        echo '<div class="customer-section">';
        echo '<div class="customer-header">';
        echo '<div class="customer-image"><img src="' . id2CustomerImagePath($conn, $review['customerID']) . '" /></div>';
        echo '<div class="customer-name"><h3>' . id2CustomerName($conn, $review['customerID']) . '<h3/></div>';
        echo '</div>';
        //echo '<div class="comment-section">';
        echo '<div class="comment-text">' . $review['comment'] . '</div>';
        // Check if the reply is NULL or empty
        if (empty($review['reply'])) {
          // Show the reply form if the reply is empty or NULL
          echo '<form action="" method="POST">';
          echo '<input type="hidden" name="comment_id" value="' . $review['reviewID'] . '">';
          echo '<input class="reply-input" type="text" name="reply" placeholder="Reply to comment..."><br/>';
          echo '<button class="btn btn-primary" style="margin-top: 10px;" type="submit">Reply</button>';
          echo '</form>';
        } else {
          // Optionally display the existing reply (if any)
          echo '<div class="reply-text">Reply: ' . $review['reply'] . '</div>';
        }

        echo '</div>';
        echo '</div>';
      }
      ?>
    </div>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>

</body>

</html>

<?php
//functions
function id2ProductName($conn, $product_id)
{
  //read all product for the product by product id
  $sql = "SELECT * 
            FROM product
            WHERE productID = ? ";
  //prepare and execute
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $product_id);
  $stmt->execute();
  $result = $stmt->get_result();

  $row = $result->fetch_assoc();
  return $row['pname'];
}

function id2ProductImagePath($conn, $product_id)
{
  //read all product for the product by product id
  $sql = "SELECT * 
            FROM product
            WHERE productID = ? ";
  //prepare and execute
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $product_id);
  $stmt->execute();
  $result = $stmt->get_result();

  $row = $result->fetch_assoc();
  return $row['image1'];
}

function id2CustomerImagePath($conn, $customer_id)
{
  //read all customer for the customer detail by customer id
  $sql = "SELECT * 
            FROM customer
            WHERE customerID = ? ";
  //prepare and execute
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $customer_id);
  $stmt->execute();
  $result = $stmt->get_result();

  // Check if a row was returned
  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    // Check if the image is not NULL or empty
    if (!empty($row['image'])) {
      return $row['image']; // Return the actual image path
    } else {
      // Return a default "guest" image path if no image is found
      return 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRAd5avdba8EiOZH8lmV3XshrXx7dKRZvhx-A&s';
    }
  } else {
    // If no customer found, return the default guest image
    return 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRAd5avdba8EiOZH8lmV3XshrXx7dKRZvhx-A&s';
  }
}

function id2CustomerName($conn, $customer_id)
{
  //read all customer for the customer detail by customer id
  $sql = "SELECT * 
            FROM customer
            WHERE customerID = ? ";
  //prepare and execute
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("i", $customer_id);
  $stmt->execute();
  $result = $stmt->get_result();

  $row = $result->fetch_assoc();
  return $row['name'];
}
?>