<?php
session_start();
require 'db_connect.php';  // must initialize $conn = new mysqli(...)

$errors   = [];
$formData = [];

// Handle POST submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = [
        'first_name' => trim($_POST['first_name'] ?? ''),
        'last_name'  => trim($_POST['last_name']  ?? ''),
        'email'      => trim($_POST['email']      ?? ''),
        'username'   => trim($_POST['username']   ?? '')
    ];
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm_password'] ?? '');

    // Validation
    if ($formData['first_name'] === '') {
        $errors[] = 'First name is required';
    }
    if ($formData['last_name'] === '') {
        $errors[] = 'Last name is required';
    }
    if (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email address is required';
    }
    if ($formData['username'] === '') {
        $errors[] = 'Username is required';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match';
    }

    // Check for existing user/email
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $formData['username'], $formData['email']);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Username or email already exists';
        }
        $stmt->close();
    }

    // Insert new user
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $ins = $conn->prepare("
            INSERT INTO users 
              (first_name, last_name, email, username, password_hash)
            VALUES (?, ?, ?, ?, ?)
        ");
        $ins->bind_param("sssss",
            $formData['first_name'],
            $formData['last_name'],
            $formData['email'],
            $formData['username'],
            $hash
        );
        if ($ins->execute()) {
            $_SESSION['success'] = 'User registered successfully.';
            header("Location: create_user.php"); // or register.php
            exit;
        }
        $errors[] = 'Database error: ' . $ins->error;
    }

    // Save errors/form data and redirect back
    $_SESSION['errors']   = $errors;
    $_SESSION['formData'] = $formData;
    header("Location: create_user.php");
    exit;
}

// On GET, load messages from session
$errors   = $_SESSION['errors']   ?? [];
$formData = $_SESSION['formData'] ?? [];
$success  = $_SESSION['success']  ?? '';
unset($_SESSION['errors'], $_SESSION['formData'], $_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Create User – Cafe Shop</title>
  <link rel="stylesheet" href="css/styles.css">
  <link rel="stylesheet" href="css/register.css">
</head>
<body>
  <?php include 'header.php'; ?>

  <div class="register-container">
    <h2>Create New Account</h2>

    <?php if ($success): ?>
      <div class="success-message"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
      <div class="error-message">
        <ul class="error-list">
          <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="create_user.php" method="POST">
      <div class="form-row">
        <div class="form-group">
          <label class="required-field">First Name</label>
          <input type="text" name="first_name" required
                 value="<?= htmlspecialchars($formData['first_name'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="required-field">Last Name</label>
          <input type="text" name="last_name" required
                 value="<?= htmlspecialchars($formData['last_name'] ?? '') ?>">
        </div>
      </div>

      <div class="form-group">
        <label class="required-field">Email</label>
        <input type="email" name="email" required
               value="<?= htmlspecialchars($formData['email'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label class="required-field">Username</label>
        <input type="text" name="username" required
               value="<?= htmlspecialchars($formData['username'] ?? '') ?>">
      </div>

      <div class="form-row">
        <div class="form-group">
          <label class="required-field">Password</label>
          <input type="password" name="password" required>
        </div>
        <div class="form-group">
          <label class="required-field">Confirm Password</label>
          <input type="password" name="confirm_password" required>
        </div>
      </div>

      <button type="submit" class="btn">Register</button>
      <p class="login-link">
        Already have an account? <a href="login.php">Login here</a>
      </p>
    </form>
  </div>

  <?php include 'footer.php'; ?>
</body>
</html>
