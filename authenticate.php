<?php
session_start();

// Simple admin authentication
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $userid = trim($_POST['userid'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    // Replace with your actual admin credentials
    if ($userid === 'admin' && $password === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        header("Location: index.html");
        exit();
    } else {
        header("Location: login.php?error=Invalid admin credentials");
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
?>