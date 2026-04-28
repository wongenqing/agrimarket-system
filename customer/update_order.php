<?php
session_start();
include('database.php');

if (!isset($_SESSION["adminID"])) {
  header("Location: login.php");
  exit();
}

if (isset($_POST['orderID']) && isset($_POST['status'])) {
  $orderID = $_POST['orderID'];
  $status = $_POST['status'];

  // First, update the status
  $query = "UPDATE ordereditems SET status = ? WHERE orderID = ?";
  if ($stmt = mysqli_prepare($conn, $query)) {
    mysqli_stmt_bind_param($stmt, "si", $status, $orderID);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // If status is 'Delivered', insert notification
    if ($status === 'Delivered') {
      // Get the customerID from the order
      $getCustomerQuery = "SELECT customerID FROM `order` WHERE orderID = ?";
      if ($stmt2 = mysqli_prepare($conn, $getCustomerQuery)) {
        mysqli_stmt_bind_param($stmt2, "i", $orderID);
        mysqli_stmt_execute($stmt2);
        mysqli_stmt_bind_result($stmt2, $customerID);
        mysqli_stmt_fetch($stmt2);
        mysqli_stmt_close($stmt2);

        // Get productID from ordereditems and map to vendor name
        $vendorItemCounts = [];

        $getProductsQuery = "
          SELECT p.vendorID, v.name 
          FROM ordereditems oi
          JOIN product p ON oi.productID = p.productID
          JOIN vendor v ON p.vendorID = v.vendorID
          WHERE oi.orderID = ?
        ";
        if ($stmt3 = mysqli_prepare($conn, $getProductsQuery)) {
          mysqli_stmt_bind_param($stmt3, "i", $orderID);
          mysqli_stmt_execute($stmt3);
          mysqli_stmt_bind_result($stmt3, $vendorID, $vendorName);

          while (mysqli_stmt_fetch($stmt3)) {
            if (!isset($vendorItemCounts[$vendorName])) {
              $vendorItemCounts[$vendorName] = 1;
            } else {
              $vendorItemCounts[$vendorName]++;
            }
          }
          mysqli_stmt_close($stmt3);

          // Build message from vendorItemCounts
          $parts = [];
          foreach ($vendorItemCounts as $vendor => $count) {
            $parts[] = "$count item(s) from $vendor";
          }
          $vendorMessage = implode(", ", $parts);
          $message = "Your order #$orderID with $vendorMessage has been delivered successfully.";

          // Insert notification
          $insertNotificationQuery = "INSERT INTO notification (customerID, message, isRead) VALUES (?, ?, 0)";
          if ($stmt4 = mysqli_prepare($conn, $insertNotificationQuery)) {
            mysqli_stmt_bind_param($stmt4, "is", $customerID, $message);
            mysqli_stmt_execute($stmt4);
            mysqli_stmt_close($stmt4);
          }
        }
      }
    }

    echo "Order status updated successfully.";
  } else {
    echo "Error preparing statement.";
  }
} else {
  echo "Invalid request.";
}
