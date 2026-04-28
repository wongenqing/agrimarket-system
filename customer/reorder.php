<?php
session_start();
include('database.php');

if (isset($_GET['orderID'], $_GET['vendorID'])) {
  $orderID = (int)$_GET['orderID'];
  $vendorID = (int)$_GET['vendorID'];
  $customerID = $_SESSION['customerID'];

  // Check if customer already has a cart
  $cartQuery = "SELECT cartID FROM cart WHERE customerID = ?";
  $cartStmt = $conn->prepare($cartQuery);
  $cartStmt->bind_param("i", $customerID);
  $cartStmt->execute();
  $cartResult = $cartStmt->get_result();

  if ($cartResult->num_rows > 0) {
    $cartRow = $cartResult->fetch_assoc();
    $cartID = $cartRow['cartID'];
  } else {
    // If not, create a new cart
    $createCartQuery = "INSERT INTO cart (customerID) VALUES (?)";
    $createCartStmt = $conn->prepare($createCartQuery);
    $createCartStmt->bind_param("i", $customerID);
    $createCartStmt->execute();
    $cartID = $createCartStmt->insert_id;
  }

  // Fetch products from the order
  $orderQuery = "
        SELECT 
            oi.productID,
            oi.quantity,
            oi.totalPrice
        FROM ordereditems oi
        JOIN product p ON oi.productID = p.productID
        WHERE oi.orderID = ? AND p.vendorID = ?
    ";

  $orderStmt = $conn->prepare($orderQuery);
  $orderStmt->bind_param("ii", $orderID, $vendorID);
  $orderStmt->execute();
  $orderResult = $orderStmt->get_result();

  if ($orderResult->num_rows > 0) {
    $successCount = 0;
    while ($row = $orderResult->fetch_assoc()) {
      $productID = $row['productID'];
      $quantity = $row['quantity'];
      $totalPrice = $row['totalPrice'];

      // Check if product already exists in cartitems for this cart
      $checkItemQuery = "SELECT cartItemID FROM cartitems WHERE cartID = ? AND productID = ?";
      $checkItemStmt = $conn->prepare($checkItemQuery);
      $checkItemStmt->bind_param("ii", $cartID, $productID);
      $checkItemStmt->execute();
      $checkItemStmt->store_result();

      if ($checkItemStmt->num_rows > 0) {
        // If exists, update quantity and totalPrice
        $updateItemQuery = "
                    UPDATE cartitems 
                    SET quantity = quantity + ?, totalPrice = totalPrice + ? 
                    WHERE cartID = ? AND productID = ?
                ";
        $updateItemStmt = $conn->prepare($updateItemQuery);
        $updateItemStmt->bind_param("ddii", $quantity, $totalPrice, $cartID, $productID);
        if ($updateItemStmt->execute()) {
          $successCount++;
        }
      } else {
        // If not, insert new cart item
        $insertItemQuery = "
                    INSERT INTO cartitems (cartID, productID, quantity, totalPrice)
                    VALUES (?, ?, ?, ?)
                ";
        $insertItemStmt = $conn->prepare($insertItemQuery);
        $insertItemStmt->bind_param("iiid", $cartID, $productID, $quantity, $totalPrice);
        if ($insertItemStmt->execute()) {
          $successCount++;
        }
      }
    }

    $_SESSION['message'] = "$successCount product(s) re-added to your cart!";
    header('Location: cart.php');
    exit;
  } else {
    $_SESSION['message'] = 'No products found for this order.';
    header('Location: customer_orders.php');
    exit;
  }
} else {
  $_SESSION['message'] = 'Invalid order or vendor details.';
  header('Location: customer_orders.php');
  exit;
}
