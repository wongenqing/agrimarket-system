<?php
session_start();

include('database.php');

?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Get the selected subscription plan
  $selection = isset($_POST['subscription']) ? $_POST['subscription'] : null;

  // Check if a plan was selected
  if (isset($selection)) {
    // For example, redirecting to a payment page for the selected plan
    if ($selection == "Basic") {
      // Redirect to payment gateway for Basic Plan
      header("Location: PaymentGateway.php?plan=Basic");
      exit(); // Stop further execution after redirect
    } elseif ($selection == "Business") {
      // Redirect to payment gateway for Business Plan
      header("Location: PaymentGateway.php?plan=Business");
      exit(); // Stop further execution after redirect
    }
  } else {
    echo "<script> alert('Please select a plan!');</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Subscription Page</title>
  <!-- Bootstarp CDN -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: white;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      overflow-x: hidden;
    }

    .logo img {
      width: 50px;
      height: 50px;
      border-radius: 50%;
    }

    nav {
      flex-grow: 1;
      display: flex;
      justify-content: center;
    }

    nav a {
      margin: 0 15px;
      text-decoration: none;
      color: #333;
      font-size: 16px;
    }

    .icons {
      display: flex;
      gap: 15px;
    }

    .icons span {
      font-size: 20px;
      cursor: pointer;
    }

    .container {
      width: 60%;
      margin: 50px auto;
      padding: 20px;
      border-radius: 10px;
      text-align: center;
    }

    .plan {
      display: inline-block;
      width: 40%;
      background: #a3c2f7;
      color: black;
      padding: 20px;
      border-radius: 10px;
      margin: 10px;
      height: 450px;
    }

    .plan p {
      color: #374151;
    }

    .radio-group {
      margin: 50px;
    }

    .choose-btn {
      padding: 10px 20px;
      border-radius: 20px;
      border: none;
      cursor: pointer;
      font-size: 16px;
      margin-top: 20px;
    }

    .header {
      background: white;
      padding: 15px;
      text-align: center;
      border-bottom: 2px solid #ccc;
    }

    /* Footer Styles */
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
</head>

<body>
  <form method="post" class="container">
    <h1 style="font-size: 28px; margin-bottom: 10px; color: #1e3a8a; margin-top: -10px;">Choose Your Subscription Plan</h1>
    <p style="font-size: 16px; margin-bottom: 30px; color: #374151;">
      Unlock more features by subscribing to one of our plans. Upgrade anytime.
    </p>

    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 20px;">
      <div class="plan" style="flex: 1; min-width: 280px;">
        <h2>Basic</h2>
        <p style="font-size:14px; color:#444; margin-top:20px; margin-bottom:50px;">
          Perfect for individuals or small-scale users who need essential features without the extra cost. Enjoy reliable service and basic tools to get you started.
        </p>
        <p style="font-weight: bold;">✔ Basic Support<br>✔ Limited Storage<br>✔ Access to Standard Features</p><br />
        <p style="font-size:20px; color: red;"><strong>Only RM 9.99/ Month</strong></p>
        <div class="radio-group">
          <input type="radio" name="subscription" value="Basic" id="basic">
          <label for="basic">Choose This</label>
        </div>
      </div>

      <div class="plan" style="flex: 1; min-width: 280px;">
        <h2>Business</h2>
        <p style="font-size:14px; color:#444; margin-top:20px; margin-bottom:50px;">
          Ideal for businesses and professionals who need deep insights. Scale effortlessly with no storage limits and real-time performance tracking.
        </p>
        <p style="font-weight: bold;">✔ Premium Support<br>✔ Unlimited Storage<br>✔ Report Analytics Feature</p><br />
        <p style="font-size:20px; color: red;"><strong>Only RM 29.99/ Month</strong></p>
        <div class="radio-group">
          <input type="radio" name="subscription" value="Business" id="business">
          <label for="business">Choose This</label>
        </div>
      </div>
    </div>
    <button type="submit" class="btn btn-success choose-btn">Confirm</button>
  </form>


  <!-- Footer -->
  <footer class="footer">
    <p>&copy;2025 AgriMarket Solutions. This is a fictitious business created for a university course.</p>
  </footer>
</body>

</html>