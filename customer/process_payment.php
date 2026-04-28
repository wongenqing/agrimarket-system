<?php
session_start();
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Ensure customer is logged in
  if (!isset($_SESSION['customerID'])) {
    header("Location: login.php");
    exit();
  }

  // Get customer ID and payment details from form
  $customerID = $_SESSION['customerID'];
  $grandTotal = $_POST['grandTotal']; // Total amount after any initial discounts, etc.

  $paymentMethod = $_POST['payment_method'];

  // Handle payment method specific details
  if ($paymentMethod == 'Credit/Debit Card') {
    $cardName = $_POST['card_name'];
    $cardNumber = $_POST['card_number'];
    $expiryDate = $_POST['expiry_date'];
    $cvv = $_POST['cvv'];
    // You can further validate the card details here using an API (for real payments)
  } elseif ($paymentMethod == 'Mobile Payment') {
    $mobileWallet = $_POST['mobile_wallet'];
    $mobileNumber = $_POST['mobile_number'];
    // Validate mobile payment details if needed
  } else {
    // If no valid payment method selected
    echo "Invalid payment method.";
    exit();
  }

  // Step 1: Get cartID for the customer
  $getCartID = $conn->prepare("SELECT cartID FROM cart WHERE customerID = ?");
  $getCartID->bind_param("i", $customerID);
  $getCartID->execute();
  $result = $getCartID->get_result();
  if ($result->num_rows === 0) {
    echo "No cart found for this customer.";
    exit();
  }
  $cart = $result->fetch_assoc();
  $cartID = $cart['cartID'];

  // Step 2: Insert Order into 'order' table
  $insertOrder = $conn->prepare("INSERT INTO `order` (customerID, orderDate, totalAmount) VALUES (?, NOW(), ?)");
  $insertOrder->bind_param("id", $customerID, $grandTotal);
  if ($insertOrder->execute()) {
    $orderID = $conn->insert_id; // Get the last inserted orderID

    // Step 3: Get Cart Items and Insert into 'ordereditems' table
    $getCartItems = $conn->prepare("SELECT productID, quantity, totalPrice FROM cartitems WHERE cartID = ?");
    $getCartItems->bind_param("i", $cartID);
    $getCartItems->execute();
    $cartItems = $getCartItems->get_result();

    while ($item = $cartItems->fetch_assoc()) {
      $productID = $item['productID'];
      $quantity = $item['quantity'];
      $totalPrice = $item['totalPrice'];

      // Insert each item into the 'ordereditems' table
      $insertOrderedItem = $conn->prepare("INSERT INTO ordereditems (orderID, productID, quantity, totalPrice, status) VALUES (?, ?, ?, ?, ?)");
      $status = 'Processing'; // Status is 'Pending' until the order is processed
      $insertOrderedItem->bind_param("iiids", $orderID, $productID, $quantity, $totalPrice, $status);
      $insertOrderedItem->execute();

      // Step 4: Deduct stock quantity in the product table
      $updateStock = $conn->prepare("UPDATE product SET stock = stock - ? WHERE productID = ?");
      $updateStock->bind_param("ii", $quantity, $productID);
      if (!$updateStock->execute()) {
        echo "Error updating stock quantity for product ID: $productID.";
        exit();
      }
    }

    // Step 5: Insert Transaction into 'transaction' table
    $insertTransaction = $conn->prepare("INSERT INTO transaction (orderID, customerID, payment_method, amount, paymentDate) VALUES (?, ?, ?, ?, NOW())");
    $insertTransaction->bind_param("iisd", $orderID, $customerID, $paymentMethod, $grandTotal);
    $insertTransaction->execute();

    // Step 6: Clear the Cart
    $clearCart = $conn->prepare("DELETE FROM cartitems WHERE cartID = ?");
    $clearCart->bind_param("i", $cartID);
    $clearCart->execute();

    // Step 7: Redirect to the order confirmation page
    header("Location: confirmation.php?payment=success");
    exit();
  } else {
    // If order insertion fails
    echo "Order placement failed. Please try again.";
    exit();
  }
} else {
  // If the form method is not POST
  echo "Invalid request.";
  exit();
}
