<?php
session_start();
require 'db_connect.php';

$errors   = [];
$formData = [];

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
    if ($formData['first_name'] === '') $errors[] = 'First name is required';
    if ($formData['last_name'] === '')  $errors[] = 'Last name is required';
    if (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'A valid email address is required';
    if ($formData['username'] === '')   $errors[] = 'Username is required';
    if (strlen($password) < 6)          $errors[] = 'Password must be at least 6 characters';
    if ($password !== $confirm)         $errors[] = 'Passwords do not match';

    // Check for duplicates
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

    // Insert user (without password_hash)
    if (empty($errors)) {
        $plainPassword = $password; // لا تشفير
        $ins = $conn->prepare("INSERT INTO users (first_name, last_name, email, username, password_hash) VALUES (?, ?, ?, ?, ?)");
        $ins->bind_param("sssss", $formData['first_name'], $formData['last_name'], $formData['email'], $formData['username'], $plainPassword);
        if ($ins->execute()) {
            $_SESSION['success'] = 'User registered successfully.';
            header("Location: register_form.php");
            exit;
        }
        $errors[] = 'Database error: ' . $ins->error;
    }

    $_SESSION['errors']   = $errors;
    $_SESSION['formData'] = $formData;
    header("Location: register_form.php");
    exit;
}
?>

