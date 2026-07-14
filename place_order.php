<?php
header('Content-Type: application/json');
include 'db_connect.php'; // $conn = new mysqli(...)

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success'=>false, 'error'=>'Invalid request method']);
    exit;
}

// Read raw JSON body
$body = json_decode(file_get_contents('php://input'), true);

$name         = trim($body['name'] ?? '');
$contact      = trim($body['contact'] ?? '');
$products     = $body['products'] ?? [];
$total_amount = trim($body['total_amount'] ?? '');
$payment_mode = trim($body['payment_mode'] ?? '');

$errors = [];

// Basic validation
if ($name === '' || $contact === '' || !is_array($products) || $total_amount === '' || $payment_mode === '') {
    $errors[] = 'All fields are required.';
}
if (!preg_match('/^\d{10}$/', $contact)) {
    $errors[] = 'Phone must be 10 digits.';
}
if (!is_numeric($total_amount) || $total_amount <= 0) {
    $errors[] = 'Invalid total amount.';
}
if (!in_array($payment_mode, ['cash','online'])) {
    $errors[] = 'Invalid payment mode.';
}

if ($errors) {
    echo json_encode(['success'=>false, 'error'=>implode(' ', $errors)]);
    exit;
}

// Encode products array as JSON
$products_json = json_encode($products, JSON_UNESCAPED_UNICODE);

// Prepare and execute
$stmt = $conn->prepare("
    INSERT INTO orders
      (customer_name, contact, products, total_amount, payment_mode)
    VALUES (?, ?, ?, ?, ?)
");
if (!$stmt) {
    echo json_encode(['success'=>false, 'error'=>'DB prepare failed: '.$conn->error]);
    exit;
}

$stmt->bind_param("ssdss",
    $name,
    $contact,
    $products_json,
    $total_amount,
    $payment_mode
);

if ($stmt->execute()) {
    echo json_encode([
      'success' => true,
      'message' => 'Order placed successfully!'
    ]);
} else {
    echo json_encode([
      'success' => false,
      'error'   => 'DB execute failed: '.$stmt->error
    ]);
}

$stmt->close();
$conn->close();
