<?php
session_start();
include('database.php');

// Ensure vendor_id is available
$vendor_id = isset($_SESSION['vendor_id']) ? $_SESSION['vendor_id'] : 1; // Retrieve from session or hardcoded

// Get data from URL
$subscription = isset($_GET['plan']) ? $_GET['plan'] : ''; // Ensure plan is set

// If OTP is valid, proceed to insert data into the database
if ($_SERVER["REQUEST_METHOD"] == "POST" && $_POST['otp'] == '123123') {
  // Sanitize inputs
  $subscription = mysqli_real_escape_string($conn, $subscription);
  $vendor_id = mysqli_real_escape_string($conn, $vendor_id);

  // SQL Query to insert data into vendor table
  $sql = "UPDATE vendor SET subscription = ? WHERE vendorID = ?";

  // Initialize prepared statement
  $stmt = $conn->prepare($sql);

  // Bind parameters to the prepared statement
  $stmt->bind_param("si", $subscription, $vendor_id);

  // Execute the query
  if ($stmt->execute()) {
    //update subscription for session
    $_SESSION['subscription'] = $subscription;
    echo "<script> alert('Subscription Successful!'); window.location.href='vendor_dashboard.php'; </script>";
  } else {
    echo "Error: " . $stmt->error;
  }

  // Close the statement
  $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Payment Gateway</title>
  <style>
    body {
      font-family: 'Arial', sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(to right, #dbeafe, #e0f2fe);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      overflow-x: hidden;
    }

    .container {
      width: 100%;
      max-width: 500px;
      background: #ffffff;
      padding: 30px;
      padding-right: 50px;
      border-radius: 16px;
      box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.1);
      margin: 50px auto 80px;
      border: 2px;
      transition: transform 0.2s;
    }

    h1 {
      margin: 0 0 20px;
      text-align: center;
      color: #1e293b;
    }

    p {
      font-size: 18px;
      color: #374151;
    }

    strong {
      color: #111827;
    }

    .form-group {
      margin: 20px 0;
    }

    .form-group label {
      font-weight: bold;
      color: #1e293b;
      display: block;
    }

    .form-group input {
      width: 100%;
      padding: 12px;
      border-radius: 8px;
      border: 1px solid #cbd5e1;
      font-size: 16px;
      transition: border-color 0.2s;
    }

    .form-group input:focus {
      border-color: #60a5fa;
      outline: none;
    }

    .proceed-btn {
      color: white;
      padding: 12px;
      border-radius: 30px;
      font-size: 16px;
      width: 100%;
      border: none;
      cursor: pointer;
      transition: background 0.3s;
      margin-top: 10px;
    }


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
    }
  </style>
  <script>
    function enableOTP() {
      var bankNumber = document.getElementById("bank-number").value;

      // Check if the bank account number is exactly 10 digits
      if (bankNumber.length === 10 && !isNaN(bankNumber)) {
        document.getElementById("otp").removeAttribute("readonly");
        alert("Your OTP is 123123"); // Provide OTP on successful bank number entry

        // Show the Submit button after valid bank number
        document.getElementById("submit-btn").style.display = "block";
        document.getElementById("proceed-button").style.display = "none";
      } else {
        alert("Invalid bank account number. It must be 10 digits.");
        document.getElementById("submit-btn").style.display = "none"; // Hide Submit button if invalid
      }
    }
  </script>
</head>

<body>
  <div class="container">
    <h1>Payment Gateway</h1>
    <!-- Bootstarp CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <?php
    // Define price
    if ($subscription == "Business") {
      $total_price = 29.99;
    } else {
      $total_price = 9.99;
    }
    ?>
    <p>Your Subscription is: <strong><?php echo htmlspecialchars($subscription); ?></strong></p>
    <p>Total Price: <strong>RM <?php echo number_format($total_price, 2); ?></strong></p>

    <form id="paymentForm" method="POST">
      <div class="form-group">
        <label for="bank-number">Bank Number</label><br />
        <input type="number" id="bank-number" placeholder="Enter your bank number" min="0" required>
      </div>

      <div class="form-group">
        <label for="otp">OTP</label><br />
        <input type="text" id="otp" name="otp" value="" readonly placeholder="Enter OTP">
      </div>

      <button id="proceed-button" class="btn btn-success proceed-btn" type="button" onclick="enableOTP()">Proceed</button>

      <!-- Hidden Submit button, will be displayed only after valid bank number -->
      <button id="submit-btn" class="btn btn-success proceed-btn" type="submit" style="display: none;">Submit</button>
    </form>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>
</body>

</html>