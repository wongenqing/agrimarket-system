<?php
session_start();
include 'database.php';

if (!isset($_SESSION['customerID'])) {
  header("Location: login.php");
  exit();
}

$customerID = $_SESSION['customerID'];

// Check if payment was successful
if (isset($_GET['payment']) && $_GET['payment'] === 'success') {
  // Get the most recent order for the customer
  $getOrder = $conn->prepare("SELECT * FROM `order` WHERE customerID = ? ORDER BY orderDate DESC LIMIT 1");
  $getOrder->bind_param("i", $customerID);
  $getOrder->execute();
  $orderResult = $getOrder->get_result();

  if ($orderResult->num_rows > 0) {
    $order = $orderResult->fetch_assoc();
    $orderID = $order['orderID'];
    $totalAmount = $order['totalAmount'];
    $orderDate = $order['orderDate'];

    // Get the ordered items for the order
    $getOrderedItems = $conn->prepare("SELECT oi.productID, oi.quantity, oi.totalPrice, p.pname FROM ordereditems oi JOIN product p ON oi.productID = p.productID WHERE oi.orderID = ?");
    $getOrderedItems->bind_param("i", $orderID);
    $getOrderedItems->execute();
    $orderedItemsResult = $getOrderedItems->get_result();
  } else {
    echo "No recent orders found.";
    exit();
  }
} else {
  echo "Invalid payment status.";
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order Confirmation</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<style>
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

<body class="bg-light">
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card p-4 shadow-lg">
          <h2 class="text-center mb-4">Order Confirmation</h2>

          <p class="text-center mb-4">Thank you for your purchase! Your order has been successfully placed.</p>

          <h4 class="mb-3">Order Summary</h4>
          <p><strong>Order ID:</strong> <?= $orderID ?></p>
          <p><strong>Order Date:</strong> <?= date('F j, Y', strtotime($orderDate)) ?></p>
          <p><strong>Total Amount:</strong> RM <?= number_format($totalAmount, 2) ?></p>

          <h5 class="mt-4 mb-3">Ordered Items:</h5>
          <ul class="list-group mb-4">
            <?php while ($item = $orderedItemsResult->fetch_assoc()) : ?>
              <li class="list-group-item">
                <strong><?= $item['pname'] ?></strong>
                <span class="float-end">x<?= $item['quantity'] ?> - RM <?= number_format($item['totalPrice'], 2) ?></span>
              </li>
            <?php endwhile; ?>
          </ul>

          <p class="text-center">
            <a href="index.php" class="btn btn-primary">Go to Home</a>
          </p>
        </div>
      </div>
    </div>
  </div>


  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>