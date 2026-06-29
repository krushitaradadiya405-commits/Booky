<?php

/**
 * Verifies Razorpay payment signature and creates the order.
 * Expects POST: razorpay_order_id, razorpay_payment_id, razorpay_signature
 */

header('Content-Type: application/json; charset=utf-8');

try {
    require __DIR__ . '/config.php';
} catch (Throwable $e) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed. Start MySQL and confirm config.php.']);
    exit;
}

if (!isset($conn) || !($conn instanceof mysqli)) {
    echo json_encode(['success' => false, 'error' => 'Database is not available.']);
    exit;
}

session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Please log in.']);
    exit;
}

if (RAZORPAY_KEY_SECRET === '') {
    echo json_encode(['success' => false, 'error' => 'Razorpay is not configured.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request.']);
    exit;
}

$session_user_id = (int) $_SESSION['user_id'];
$pending = $_SESSION['razorpay_checkout'] ?? null;

if (!$pending || (int) $pending['user_id'] !== $session_user_id) {
    echo json_encode(['success' => false, 'error' => 'Checkout session expired. Please try again.']);
    exit;
}

$razorpay_order_id = $_POST['razorpay_order_id'] ?? '';
$razorpay_payment_id = $_POST['razorpay_payment_id'] ?? '';
$razorpay_signature = $_POST['razorpay_signature'] ?? '';

if ($razorpay_order_id === '' || $razorpay_payment_id === '' || $razorpay_signature === '') {
    echo json_encode(['success' => false, 'error' => 'Missing payment details.']);
    exit;
}

if (!hash_equals($pending['razorpay_order_id'], $razorpay_order_id)) {
    echo json_encode(['success' => false, 'error' => 'Order mismatch.']);
    exit;
}

$expected = hash_hmac('sha256', $razorpay_order_id . '|' . $razorpay_payment_id, RAZORPAY_KEY_SECRET);
if (!hash_equals($expected, $razorpay_signature)) {
    echo json_encode(['success' => false, 'error' => 'Payment verification failed.']);
    exit;
}

$user_id = (int) $pending['user_id'];
$name = mysqli_real_escape_string($conn, $pending['name']);
$number = mysqli_real_escape_string($conn, $pending['number']);
$email = mysqli_real_escape_string($conn, $pending['email']);
$method = mysqli_real_escape_string($conn, $pending['method']);
$address = mysqli_real_escape_string($conn, $pending['address']);
$total_products = mysqli_real_escape_string($conn, $pending['total_products']);
$total_price = (int) $pending['total_price'];
$placed_on = mysqli_real_escape_string($conn, $pending['placed_on']);

$order_query = mysqli_query($conn, "SELECT * FROM `orders` WHERE name = '$name' AND number = '$number' AND email = '$email' AND method = '$method' AND address = '$address' AND total_products = '$total_products' AND total_price = '$total_price'");
if ($order_query === false) {
    echo json_encode(['success' => false, 'error' => 'Could not verify your order.']);
    exit;
}

if (mysqli_num_rows($order_query) > 0) {
    unset($_SESSION['razorpay_checkout']);
    echo json_encode(['success' => true, 'redirect' => 'orders.php', 'message' => 'Order already recorded.']);
    exit;
}

if (!mysqli_query($conn, "INSERT INTO `orders`(user_id, name, number, email, method, address, total_products, total_price, placed_on, payment_status) VALUES('$user_id', '$name', '$number', '$email', '$method', '$address', '$total_products', '$total_price', '$placed_on', 'completed')")) {
    echo json_encode(['success' => false, 'error' => 'Could not save your order.']);
    exit;
}

if (!mysqli_query($conn, "DELETE FROM `cart` WHERE user_id = '$user_id'")) {
    echo json_encode(['success' => false, 'error' => 'Order saved but cart could not be cleared. Check your orders page.']);
    exit;
}

unset($_SESSION['razorpay_checkout']);

echo json_encode(['success' => true, 'redirect' => 'orders.php']);
