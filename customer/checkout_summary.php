<?php
session_start();
include 'database.php';

if (!isset($_SESSION['customerID'])) {
  header("Location: login.php");
  exit();
}

$customerID = $_SESSION['customerID'];

// Get cartID for this customer (assuming one cart per customer)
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

// Get cart items
$getItems = $conn->prepare("SELECT c.cartID, p.pname AS pname, c.productID, c.quantity, c.totalPrice 
                            FROM cartitems c
                            JOIN product p ON c.productID = p.productID
                            WHERE c.cartID = ?");
$getItems->bind_param("i", $cartID);
$getItems->execute();
$itemResult = $getItems->get_result();

$items = [];
$grandTotal = 0;

while ($row = $itemResult->fetch_assoc()) {
  $items[] = $row;
  $grandTotal += $row['totalPrice'];
}
// Add delivery fee to the grand total
$deliveryFee = 5.00;
$grandTotalWithFee = $grandTotal + $deliveryFee;

// Get customer details
$getCustomer = $conn->prepare("SELECT name, phone, email, address, postcode, city, state FROM customer WHERE customerID = ?");
$getCustomer->bind_param("i", $customerID);
$getCustomer->execute();
$customerResult = $getCustomer->get_result();

if ($customerResult->num_rows === 0) {
  echo "Customer details not found.";
  exit();
}

$customer = $customerResult->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Checkout Summary</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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

  <button onclick="history.back()" class="btn btn-secondary mt-2" style="margin-left: 20px;">← Back</button>


  <div class="container" style="margin-bottom: 100px;">
    <div class="row justify-content-center">
      <div class="col-md-7">
        <div class="card p-4 shadow-lg">
          <h2 class="text-center mb-4">Checkout Summary</h2>

          <div class="mb-4">
            <h5 class="mb-3">Customer Details</h5>
            <ul class="list-group">
              <li class="list-group-item"><strong>Name:</strong> <?= htmlspecialchars($customer['name']) ?></li>
              <li class="list-group-item"><strong>Phone:</strong> <?= htmlspecialchars($customer['phone']) ?></li>
              <li class="list-group-item"><strong>Email:</strong> <?= htmlspecialchars($customer['email']) ?></li>
              <li class="list-group-item">
                <strong>Address:</strong>
                <?= htmlspecialchars($customer['address']) ?>,
                <?= htmlspecialchars($customer['postcode']) ?>
                <?= htmlspecialchars($customer['city']) ?>,
                <?= htmlspecialchars($customer['state']) ?>
              </li>
            </ul>
          </div>


          <!-- Order Summary -->
          <div class="mt-4">
            <h5 class="mb-3">Order Summary</h5>
            <ul class="list-group mb-3">
              <?php foreach ($items as $item): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  <?= htmlspecialchars($item['pname']) ?> (x<?= $item['quantity'] ?>)
                  <span>RM <?= number_format($item['totalPrice'], 2) ?></span>
                </li>
              <?php endforeach; ?>
              <li class="list-group-item d-flex justify-content-between">
                <strong>Subtotal</strong>
                <strong>RM <?= number_format($grandTotal, 2) ?></strong>
              </li>
              <li class="list-group-item d-flex justify-content-between">
                <span>Delivery Fee</span>
                <span>RM <?= number_format($deliveryFee, 2) ?></span>
              </li>
              <li class="list-group-item d-flex justify-content-between">
                <strong>Total</strong>
                <strong>RM <?= number_format($grandTotalWithFee, 2) ?></strong>
              </li>
            </ul>
          </div>
          <form method="POST" action="payment_form.php">
            <div class="mb-3 mt-4">
              <label class="form-label">Select Payment Method</label>
              <select class="form-select" name="payment_method" required>
                <option value="">-- Select Payment Method --</option>
                <option value="Credit/Debit Card">Credit/Debit Card</option>
                <option value="Mobile Payment">Mobile Payment</option>
              </select>
            </div>

            <!-- Hidden fields to pass data -->
            <input type="hidden" name="grandTotal" value="<?= $grandTotalWithFee ?>">

            <button type="submit" class="btn btn-primary w-100">Next</button>
          </form>
        </div>
      </div>
    </div>
  </div>


  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>

</body>

</html>