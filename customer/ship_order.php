<?php
session_start();
include('database.php');

$vendor_id = $_SESSION['vendor_id'];
$orderID = $_POST['orderID'];

// Step 1: Update the ordered items' status to 'Shipped'
$update = "
  UPDATE ordereditems oi
  JOIN product p ON oi.productID = p.productID
  SET oi.status = 'Shipped'
  WHERE oi.orderID = '$orderID' AND p.vendorID = '$vendor_id'
";

if (mysqli_query($conn, $update)) {

  // Step 2: Get the customerID associated with the order
  $getCustomer = "
    SELECT o.customerID 
    FROM `order` o 
    JOIN ordereditems oi ON o.orderID = oi.orderID 
    JOIN product p ON oi.productID = p.productID
    WHERE o.orderID = '$orderID' AND p.vendorID = '$vendor_id'
    LIMIT 1
  ";

  $result = mysqli_query($conn, $getCustomer);
  if ($row = mysqli_fetch_assoc($result)) {
    $customerID = $row['customerID'];

    // Step 3: Count items and get vendor name
    $countQuery = "
      SELECT COUNT(*) AS itemCount, v.name AS vendorName
      FROM ordereditems oi
      JOIN product p ON oi.productID = p.productID
      JOIN vendor v ON p.vendorID = v.vendorID
      WHERE oi.orderID = '$orderID' AND v.vendorID = '$vendor_id'
    ";

    $countResult = mysqli_query($conn, $countQuery);
    if ($countRow = mysqli_fetch_assoc($countResult)) {
      $itemCount = $countRow['itemCount'];
      $vendorName = $countRow['vendorName'];

      // Step 4: Build and insert notification message
      $message = "Your order #$orderID with $itemCount item(s) from $vendorName has been shipped.";

      $insertNotification = "
        INSERT INTO notification (customerID, message, isRead) 
        VALUES ('$customerID', '$message', 0)
      ";
      mysqli_query($conn, $insertNotification);
    }
  }

  // Step 5: Redirect back to manage order
  header("Location: vendor_manage_order.php");
  exit;
} else {
  echo "Error: " . mysqli_error($conn);
}
