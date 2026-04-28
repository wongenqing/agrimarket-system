<?php
session_start();
include 'database.php';

if (!isset($_SESSION['customerID'])) {
  echo json_encode(['success' => false]);
  exit();
}

$cartItemID = $_POST['cartItemID'];
$action = $_POST['action'];

// Get current quantity and cartID
$getItem = $conn->prepare("SELECT quantity, cartID, productID FROM cartitems WHERE cartItemID = ?");
$getItem->bind_param("i", $cartItemID);
$getItem->execute();
$itemResult = $getItem->get_result()->fetch_assoc();

$quantity = $itemResult['quantity'];
$cartID = $itemResult['cartID'];
$productID = $itemResult['productID'];

// Get product unit price
$getPrice = $conn->prepare("SELECT unitPrice FROM product WHERE productID = ?");
$getPrice->bind_param("i", $productID);
$getPrice->execute();
$unitPrice = $getPrice->get_result()->fetch_assoc()['unitPrice'];

// Update quantity
if ($action == 'increase') {
  $quantity++;
} elseif ($action == 'decrease' && $quantity > 1) {
  $quantity--;
}

// Calculate new total for item
$itemTotal = $quantity * $unitPrice;

// Update item in DB
$updateItem = $conn->prepare("UPDATE cartitems SET quantity = ?, totalPrice = ? WHERE cartItemID = ?");
$updateItem->bind_param("idi", $quantity, $itemTotal, $cartItemID);
$updateItem->execute();

// Calculate new subtotal for cart
$getSubtotal = $conn->prepare("SELECT SUM(totalPrice) as subtotal FROM cartitems WHERE cartID = ?");
$getSubtotal->bind_param("i", $cartID);
$getSubtotal->execute();
$subtotal = $getSubtotal->get_result()->fetch_assoc()['subtotal'];

// Delivery fee
$deliveryFee = 5.00;
$grandTotal = $subtotal + $deliveryFee;

echo json_encode([
  'success' => true,
  'newQuantity' => $quantity,
  'itemTotal' => $itemTotal,
  'subtotal' => $subtotal,
  'grandTotal' => $grandTotal
]);
