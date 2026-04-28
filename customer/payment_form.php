<?php
session_start();

if (!isset($_SESSION['customerID']) || !isset($_POST['payment_method'])) {
  header("Location: checkout_summary.php");
  exit();
}

$paymentMethod = $_POST['payment_method'];
$grandTotal = $_POST['grandTotal'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Payment Form</title>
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


  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-7">
        <div class="card p-4 shadow-lg">
          <h2 class="text-center mb-4"><?= $paymentMethod ?> Payment</h2>
          <h4 class="mb-3">Grand Total: RM <?= number_format($grandTotal, 2) ?></h4>

          <form method="POST" action="process_payment.php" id="paymentForm">
            <input type="hidden" name="payment_method" value="<?= htmlspecialchars($paymentMethod) ?>">
            <input type="hidden" name="grandTotal" value="<?= htmlspecialchars($grandTotal) ?>">

            <?php if ($paymentMethod == "Credit/Debit Card"): ?>
              <div class="mb-3">
                <label class="form-label">Name on Card</label>
                <input type="text" name="card_name" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Card Number</label>
                <input type="text" name="card_number" class="form-control" maxlength="16" required>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">Expiry Date</label>
                  <input type="month" name="expiry_date" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">CVV</label>
                  <input type="text" name="cvv" class="form-control" maxlength="4" required>
                </div>
              </div>

            <?php elseif ($paymentMethod == "Mobile Payment"): ?>
              <div class="mb-3">
                <label class="form-label">Select Mobile Wallet</label>
                <select class="form-select" name="mobile_wallet" required>
                  <option value="">-- Select --</option>
                  <option value="GrabPay">GrabPay</option>
                  <option value="Boost">Boost</option>
                  <option value="Touch 'n Go eWallet">Touch 'n Go eWallet</option>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label">Mobile Number</label>
                <input type="text" name="mobile_number" class="form-control" required>
              </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary w-100">Pay Now</button>
          </form>

        </div>
      </div>
    </div>
  </div>


  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      document.querySelector("#paymentForm").addEventListener("submit", function(e) {
        const method = '<?= htmlspecialchars($paymentMethod) ?>'; // Get the payment method from PHP

        // Validation for Credit/Debit Card
        if (method === "Credit/Debit Card") {
          const name = document.querySelector('input[name="card_name"]').value.trim();
          const cardNumber = document.querySelector('input[name="card_number"]').value.replace(/\s+/g, '');
          const expiry = document.querySelector('input[name="expiry_date"]').value;
          const cvv = document.querySelector('input[name="cvv"]').value;

          // Check if any field is empty
          if (!name || !cardNumber || !expiry || !cvv) {
            alert("Please fill in all credit/debit card details.");
            e.preventDefault();
            return;
          }

          // Validate card number (16 digits)
          if (!/^\d{16}$/.test(cardNumber)) {
            alert("Card number must be 16 digits.");
            e.preventDefault();
            return;
          }

          // Validate CVV (3 or 4 digits)
          if (!/^\d{3,4}$/.test(cvv)) {
            alert("CVV must be 3 or 4 digits.");
            e.preventDefault();
            return;
          }
        }

        // Validation for Mobile Payment
        if (method === "Mobile Payment") {
          const wallet = document.querySelector('select[name="mobile_wallet"]').value;
          const mobile = document.querySelector('input[name="mobile_number"]').value.trim();

          // Check if any field is empty
          if (!wallet || !mobile) {
            alert("Please fill in all mobile payment details.");
            e.preventDefault();
            return;
          }

          // Validate mobile number (10 or 11 digits)
          if (!/^\d{10,11}$/.test(mobile)) {
            alert("Mobile number must be 10 or 11 digits.");
            e.preventDefault();
            return;
          }
        }
      });
    });
  </script>

</body>

</html>