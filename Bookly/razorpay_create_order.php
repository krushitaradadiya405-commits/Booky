<?php

/**
 * Creates a Razorpay order and stores checkout payload in session for verification.
 * Expects POST: name, number, email, flat, street, city, state, country, pin_code
 */

header('Content-Type: application/json; charset=utf-8');

try {
    require __DIR__ . '/config.php';
} catch (Throwable $e) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed. Start MySQL and confirm credentials in config.php match your setup.']);
    exit;
}

if (!isset($conn) || !($conn instanceof mysqli)) {
    echo json_encode(['success' => false, 'error' => 'Database is not available.']);
    exit;
}

if (!function_exists('curl_init')) {
    echo json_encode(['success' => false, 'error' => 'PHP cURL extension is required for Razorpay. Enable curl in php.ini.']);
    exit;
}

session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Please log in.']);
    exit;
}

if (RAZORPAY_KEY_ID === '' || RAZORPAY_KEY_SECRET === '') {
    echo json_encode(['success' => false, 'error' => 'Razorpay is not configured. Add your Key Id and Key Secret in config.php.']);
    exit;
}

$user_id = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request.']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$number = trim($_POST['number'] ?? '');
$email = trim($_POST['email'] ?? '');
$flat = trim($_POST['flat'] ?? '');
$street = trim($_POST['street'] ?? '');
$city = trim($_POST['city'] ?? '');
$country = trim($_POST['country'] ?? '');
$pin_code = trim($_POST['pin_code'] ?? '');

if ($name === '' || $number === '' || $email === '' || $flat === '' || $street === '' || $city === '' || $country === '' || $pin_code === '') {
    echo json_encode(['success' => false, 'error' => 'Please fill all address and contact fields.']);
    exit;
}

$address = 'flat no. ' . $flat . ', ' . $street . ', ' . $city . ', ' . $country . ' - ' . $pin_code;

$cart_total = 0;
$cart_products = [];

$cart_query = mysqli_query($conn, "SELECT * FROM `cart` WHERE user_id = '$user_id'");
if ($cart_query === false) {
    echo json_encode(['success' => false, 'error' => 'Could not load your cart.']);
    exit;
}
if (mysqli_num_rows($cart_query) === 0) {
    echo json_encode(['success' => false, 'error' => 'Your cart is empty.']);
    exit;
}

while ($cart_item = mysqli_fetch_assoc($cart_query)) {
    $cart_products[] = $cart_item['name'] . ' (' . $cart_item['quantity'] . ') ';
    $cart_total += (int) $cart_item['price'] * (int) $cart_item['quantity'];
}

$total_products = implode(', ', $cart_products);
$placed_on = date('d-M-Y');

if ($cart_total <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid cart total.']);
    exit;
}

$amount_paise = (int) round($cart_total * 100);
if ($amount_paise < 100) {
    echo json_encode(['success' => false, 'error' => 'Order total must be at least ₹1.']);
    exit;
}

$receipt = 'bk_' . $user_id . '_' . time();
if (strlen($receipt) > 40) {
    $receipt = substr($receipt, 0, 40);
}

$payload = json_encode([
    'amount'   => $amount_paise,
    'currency' => 'INR',
    'receipt'  => $receipt,
]);

$ch = curl_init('https://api.razorpay.com/v1/orders');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_USERPWD        => RAZORPAY_KEY_ID . ':' . RAZORPAY_KEY_SECRET,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
]);

$response = curl_exec($ch);
$curl_err = curl_error($ch);
$http_code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

if ($response === false) {
    echo json_encode(['success' => false, 'error' => 'Payment gateway error: ' . $curl_err]);
    exit;
}

$data = json_decode($response, true);
if ($http_code !== 200 || empty($data['id'])) {
    $msg = $data['error']['description'] ?? $data['message'] ?? 'Could not create payment order.';
    echo json_encode(['success' => false, 'error' => $msg]);
    exit;
}

$_SESSION['razorpay_checkout'] = [
    'razorpay_order_id' => $data['id'],
    'user_id'           => $user_id,
    'name'              => $name,
    'number'            => $number,
    'email'             => $email,
    'method'            => 'razorpay',
    'address'           => $address,
    'total_products'    => $total_products,
    'total_price'       => $cart_total,
    'placed_on'         => $placed_on,
    'amount_paise'      => $amount_paise,
];

echo json_encode([
    'success'   => true,
    'key_id'    => RAZORPAY_KEY_ID,
    'order_id'  => $data['id'],
    'amount'    => $amount_paise,
    'currency'  => 'INR',
]);
