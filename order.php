
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Place Your Order – Cafe Shop</title>
  <link rel="stylesheet" href="css/styles.css">
  <style>
    .order-form, .payment-section {
      max-width: 500px;
      margin: 30px auto;
      padding: 20px;
      background: #f8f8f8;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    .order-form input {
      width: 100%;
      padding: 8px;
      margin: 5px 0 15px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    .btn {
      display: inline-block;
      padding: 10px 16px;
      border: none;
      border-radius: 4px;
      background: #5cb85c;
      color: white;
      cursor: pointer;
      font-size: 16px;
      margin-right: 8px;
    }
    .btn:hover { background: #4cae4c; }
    .secondary-btn {
      background: #d9534f;
    }
    .secondary-btn:hover { background: #c9302c; }
    .success { color: #2e7d32; font-weight: bold; }
    .error   { color: #d32f2f; font-weight: bold; }
    .header-meta { text-align: right; margin: 10px; font-size: 14px; }
  </style>
</head>
<body>
  <?php include 'header.php'; ?>

  <!-- Greeting and clock -->
  <div class="header-meta">
    <span id="greeting"></span> | <span id="current-time"></span>
  </div>

  <section class="order-form">
    <h2>Your Details</h2>
    <label for="name">Full name</label>
    <input type="text" id="name" placeholder="Enter your full name">

    <label for="contact">Phone (10 digits)</label>
    <input type="text" id="contact" placeholder="e.g. 0551234567">

    <button class="btn" id="proceedBtn">Proceed to Payment</button>
    <a href="menu.php" class="btn secondary-btn">Back to Menu</a>
  </section>

  <section class="payment-section" id="paymentSection" style="display:none;">
    <h2>Confirm &amp; Pay</h2>
    <p><strong>Name:</strong> <span id="displayName"></span></p>
    <p><strong>Phone:</strong> <span id="displayContact"></span></p>
    <p><strong>Total:</strong> OMR <span id="displayTotal"></span></p>

    <button class="btn" onclick="submitOrder('cash')">Pay Cash</button>
    <button class="btn" onclick="submitOrder('online')">Pay Online</button>

    <p id="message"></p>
  </section>

  <?php include 'footer.php'; ?>

  <!-- External cart & order logic -->
  <script src="js/cart.js"></script>
</body>
</html>