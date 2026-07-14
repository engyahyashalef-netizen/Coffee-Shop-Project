<?php
session_start();

// Include DB connection (db_connect.php must create $conn)
require 'db_connect.php';

// Ensure $conn is defined and connected
if (!isset($conn) || $conn->connect_error) {
    die("Database connection failed: " . ($conn->connect_error ?? 'unknown error'));
}

// Handle login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $is_admin = (int)($_POST['is_admin'] ?? 0);

    if ($username === '' || $password === '') {
        $_SESSION['login_error'] = 'Username and password are required.';
        header('Location: login.php');
        exit;
    }

    // Fetch plain-text password from DB
    $sql = "SELECT user_id, username, password, is_admin
            FROM users
            WHERE username = ?
              AND account_status = 'active'
              AND is_admin = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("SQL prepare error: " . $conn->error);
    }

    $stmt->bind_param('si', $username, $is_admin);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
        // Direct password comparison (no hashing)
        if ($password === $user['password']) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['is_admin'] = (bool)$user['is_admin'];
            header('Location: ' . ($user['is_admin'] ? 'admin_dashboard.php' : 'create_item.php'));
            exit;
        }
    }

    $_SESSION['login_error'] = 'Invalid username or password.';
    header('Location: login.php');
    exit;
}

// Display login form
$login_error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Café Shop</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
    <?php include 'header.php'; ?>

    <div class="customer-card login-container">
        <h2>Login</h2>
        <?php if ($login_error): ?>
            <p class="feedback error"><?php echo htmlspecialchars($login_error); ?></p>
        <?php endif; ?>

        <div class="login-tabs">
            <button class="login-tab active" data-target="#user-form">User</button>
            <button class="login-tab" data-target="#admin-form">Admin</button>
        </div>

        <form id="user-form" class="login-form active" method="POST">
            <input type="hidden" name="is_admin" value="0">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Login</button>
            </div>
            <p class="register-link">Don't have an account? <a href="register.php">Register here</a></p>
        </form>

        <form id="admin-form" class="login-form" method="POST">
            <input type="hidden" name="is_admin" value="1">
            <div class="form-group">
                <label for="admin-username">Admin Username</label>
                <input type="text" id="admin-username" name="username" required>
            </div>
            <div class="form-group">
                <label for="admin-password">Password</label>
                <input type="password" id="admin-password" name="password" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Login as Admin</button>
            </div>
        </form>
    </div>

    <?php include 'footer.php'; ?>
    <script>
        document.querySelectorAll('.login-tab').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.login-tab, .login-form').forEach(el => el.classList.remove('active'));
                btn.classList.add('active');
                document.querySelector(btn.getAttribute('data-target')).classList.add('active');
            });
        });
    </script>
</body>
</html>

