<?php
require 'db_connect.php';

$feedback = ''; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $stmt = $conn->prepare("INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param('ssss', $name, $email, $subject, $message);
    if ($stmt->execute()) {
        $feedback = 'تم إرسال رسالتك بنجاح!';
    } else {
        $feedback = 'حدث خطأ، يرجى المحاولة لاحقًا.';
    }
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8">
  <title>Contact Us</title>
  <link rel="stylesheet" href="css/styles.css">
  <link rel="stylesheet" href="css/contact.css">

</head>
<body>
  <?php include 'header.php'; ?>

  <main>
    <div class="customer-card">
      <h2>Customer Details</h2>

      <?php if($feedback): ?>
        <p class="feedback"><?= htmlspecialchars($feedback) ?></p>
      <?php endif; ?>

      <form action="contact.php" method="post" class="customer-form">
        <div class="form-group">
          <label for="name">Name:</label>
          <input type="text" id="name" name="name" placeholder="Enter your full name" required>
        </div>

        <div class="form-group">
          <label for="email">Email Address:</label>
          <input type="email" id="email" name="email" placeholder="Enter your email" required>
        </div>

        <div class="form-group">
          <label for="subject">Subject:</label>
          <input type="text" id="subject" name="subject" placeholder="Enter subject" required>
        </div>

        <div class="form-group">
          <label for="message">Message:</label>
          <textarea id="message" name="message" rows="4" placeholder="Enter your message" required></textarea>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary">Send Message</button>
          <a href="menu.php" class="btn btn-secondary">Back to Menu</a>
        </div>
      </form>
    </div>
  </main>
<footer>
    <p>For more information: <a href="mailto:info@coffeeuniv.com">info@coffeeuniv.com</a></p>
    <?php include 'footer.php'; ?>
  </footer>

  <script src="js/script.js"></script>
</body>
</html>
