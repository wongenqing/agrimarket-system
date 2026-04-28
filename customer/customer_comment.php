<?php
session_start();
include 'database.php';

// Ensure customer is logged in
if (!isset($_SESSION['customerID'])) {
  echo "Please log in to leave a review.";
  exit();
}

$customerID = $_SESSION['customerID'];

// Check if productID is provided
if (!isset($_GET['productID'])) {
  echo "Product not specified.";
  exit();
}

$productID = intval($_GET['productID']);

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['rate'], $_POST['comment'])) {
  $vendorID = intval($_POST['vendorID']);
  $rate = intval($_POST['rate']);
  $comment = trim($_POST['comment']);

  if ($rate < 1 || $rate > 5) {
    $_SESSION['message'] = "Invalid rating value.";
  } else {
    $stmt = $conn->prepare("INSERT INTO review (customerID, productID, vendorID, rate, comment, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("iiiis", $customerID, $productID, $vendorID, $rate, $comment);
    $stmt->execute();
    $stmt->close();

    $_SESSION['message'] = "Thank you for your review!";
  }

  header("Location: customer_comment.php?productID=$productID");
  exit();
}
?>
<!DOCTYPE html>
<html>

<head>
  <title>Product Reviews</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 30px;
    }

    .message {
      color: green;
      margin-bottom: 15px;
    }

    .product-details {
      margin-bottom: 20px;
    }

    .review-box {
      border: 1px solid #ccc;
      padding: 12px;
      margin-bottom: 15px;
      border-radius: 5px;
    }

    textarea {
      width: 100%;
      padding: 8px;
      resize: vertical;
    }

    select,
    input[type="submit"] {
      padding: 6px;
    }

    .review-header {
      font-weight: bold;
    }
  </style>
</head>

<body>

  <?php
  if (isset($_SESSION['message'])) {
    echo "<div class='message'>{$_SESSION['message']}</div>";
    unset($_SESSION['message']);
  }

  // Fetch product details
  $productStmt = $conn->prepare("SELECT name, description, vendorID FROM product WHERE productID = ?");
  $productStmt->bind_param("i", $productID);
  $productStmt->execute();
  $productResult = $productStmt->get_result();

  if ($product = $productResult->fetch_assoc()) {
    $vendorID = $product['vendorID'];
    echo "<div class='product-details'>";
    echo "<h2>{$product['name']}</h2>";
    echo "<p>{$product['description']}</p>";
    echo "</div>";
  } else {
    echo "Product not found.";
    exit();
  }

  // Fetch existing reviews
  echo "<h3>Customer Reviews</h3>";
  $reviewStmt = $conn->prepare("SELECT customerID, rate, comment, created_at FROM review WHERE productID = ? ORDER BY created_at DESC");
  $reviewStmt->bind_param("i", $productID);
  $reviewStmt->execute();
  $reviewResult = $reviewStmt->get_result();

  if ($reviewResult->num_rows > 0) {
    while ($row = $reviewResult->fetch_assoc()) {
      echo "<div class='review-box'>";
      echo "<div class='review-header'>Customer ID: {$row['customerID']}</div>";
      echo "Rating: " . str_repeat("⭐", $row['rate']) . "<br>";
      echo "Comment: " . htmlspecialchars($row['comment']) . "<br>";
      echo "<small>Posted on {$row['created_at']}</small>";
      echo "</div>";
    }
  } else {
    echo "<p>No reviews yet.</p>";
  }
  ?>

  <h3>Leave a Review</h3>
  <form method="post" action="">
    <input type="hidden" name="vendorID" value="<?php echo $vendorID; ?>">

    <label for="rate">Rating (1-5):</label><br>
    <select name="rate" id="rate" required>
      <option value="">Select Rating</option>
      <option value="1">⭐</option>
      <option value="2">⭐⭐</option>
      <option value="3">⭐⭐⭐</option>
      <option value="4">⭐⭐⭐⭐</option>
      <option value="5">⭐⭐⭐⭐⭐</option>
    </select><br><br>

    <label for="comment">Your Comment:</label><br>
    <textarea name="comment" id="comment" rows="4" required></textarea><br><br>

    <input type="submit" value="Submit Review">
  </form>

</body>

</html>