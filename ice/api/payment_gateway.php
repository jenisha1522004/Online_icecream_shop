<?php
session_start();
require_once '../includes/db_connect.php';
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to complete payment']);
    exit();
}

// Get payment data from request
$input = json_decode(file_get_contents('php://input'), true);
$order_id = $input['order_id'] ?? null;
$payment_method = $input['payment_method'] ?? 'card';
$payment_data = $input['payment_data'] ?? [];

if (!$order_id) {
    echo json_encode(['success' => false, 'message' => 'Order ID is required']);
    exit();
}

// Verify order belongs to user
$sql = "SELECT * FROM orders WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $order_id, $_SESSION['user_id']);
$stmt->execute();
$order_result = $stmt->get_result();

if ($order_result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Order not found or access denied']);
    exit();
}

$order = $order_result->fetch_assoc();

// Validate payment data based on method
if ($payment_method === 'card') {
    $card_number = $payment_data['card_number'] ?? '';
    $expiry = $payment_data['expiry'] ?? '';
    $cvv = $payment_data['cvv'] ?? '';
    $card_holder = $payment_data['card_holder'] ?? '';
    
    // Basic validation
    if (empty($card_number) || empty($expiry) || empty($cvv) || empty($card_holder)) {
        echo json_encode(['success' => false, 'message' => 'Invalid card details']);
        exit();
    }
    
    // Validate card number (simple Luhn algorithm check)
    $card_number = str_replace(' ', '', $card_number);
    if (!preg_match('/^[0-9]{13,19}$/', $card_number) || !isValidLuhn($card_number)) {
        echo json_encode(['success' => false, 'message' => 'Invalid card number']);
        exit();
    }
    
    // Validate expiry date
    if (!preg_match('/^(0[1-9]|1[0-2])\/([0-9]{2})$/', $expiry)) {
        echo json_encode(['success' => false, 'message' => 'Invalid expiry date format']);
        exit();
    }
    
    // Validate CVV
    if (!preg_match('/^[0-9]{3,4}$/', $cvv)) {
        echo json_encode(['success' => false, 'message' => 'Invalid CVV']);
        exit();
    }
}

// Simulate payment processing (in a real application, integrate with payment gateway)
sleep(2); // Simulate processing time

// For demo purposes, assume 90% success rate
$success = rand(1, 10) <= 9;

if ($success) {
    // Update order payment status
    $sql = "UPDATE orders SET payment_status = 'paid', status = 'processing' WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $order_id);
    
    if ($stmt->execute()) {
        // Record payment transaction
        $sql = "INSERT INTO payment_transactions (order_id, payment_method, amount, status, transaction_id) 
                VALUES (?, ?, ?, 'completed', ?)";
        $stmt = $conn->prepare($sql);
        $transaction_id = 'TXN_' . uniqid();
        $stmt->bind_param("isds", $order_id, $payment_method, $order['total_amount'], $transaction_id);
        $stmt->execute();
        
        echo json_encode([
            'success' => true, 
            'message' => 'Payment processed successfully',
            'transaction_id' => $transaction_id,
            'order_id' => $order_id
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Error updating payment status: ' . $conn->error
        ]);
    }
} else {
    // Record failed payment attempt
    $sql = "INSERT INTO payment_transactions (order_id, payment_method, amount, status, error_message) 
            VALUES (?, ?, ?, 'failed', ?)";
    $stmt = $conn->prepare($sql);
    $error_message = "Payment declined by bank";
    $stmt->bind_param("isds", $order_id, $payment_method, $order['total_amount'], $error_message);
    $stmt->execute();
    
    echo json_encode([
        'success' => false, 
        'message' => 'Payment failed. Please try again or use a different payment method.'
    ]);
}

// Luhn algorithm validation function
function isValidLuhn($number) {
    $number = strrev(preg_replace('/[^\d]/', '', $number));
    $sum = 0;
    
    for ($i = 0, $j = strlen($number); $i < $j; $i++) {
        $digit = (int) $number[$i];
        
        if ($i % 2 == 1) {
            $digit *= 2;
            if ($digit > 9) {
                $digit -= 9;
            }
        }
        
        $sum += $digit;
    }
    
    return $sum % 10 === 0;
}
?>