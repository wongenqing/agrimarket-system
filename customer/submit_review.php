<?php
require_once 'database.php';
require_once 'ReviewClass.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $customerID = $_POST['customerID'];
  $productID  = $_POST['productID'];
  $vendorID   = $_POST['vendorID'];
  $orderID    = $_POST['orderID'];
  $rating     = $_POST['rating'];
  $comment    = $_POST['comment'];

  $reviewObj = new Review($conn);
  $result = $reviewObj->addReview($customerID, $vendorID, $productID, $rating, $comment);

  if ($result === true) {
    echo "<script type='text/javascript'>
            alert('Review submitted successfully!');
            window.location.href = 'customer_orders.php'; 
          </script>";
    exit;
  } else {
    $error = $result['error'];
    echo "<script type='text/javascript'>
            alert('Error: $error');
          </script>";
  }
}
