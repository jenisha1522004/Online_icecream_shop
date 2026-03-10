<?php
session_start();
require_once '../includes/db_connect.php';
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to place an order']);
    exit();
}

// Get cart data from request
$input = json_decode(file_get_contents('php://input'), true);
$cart_items = $input['cart_items'] ?? [];
$payment_method = $input['payment_method'] ?? 'card';
$shipping_address = $input['shipping_address'] ?? [];

if (empty($cart_items)) {
    echo json_encode(['success' => false, 'message' => 'Cart is empty']);
    exit();
}

// Calculate total amount
$total_amount = 0;
foreach ($cart_items as $item) {
    $total_amount += $item['price'] * $item['quantity'];
}

// Add tax (8%)
$tax = $total_amount * 0.08;
$total_amount += $tax;

// Start transaction
$conn->begin_transaction();

try {
    // Create order
    $sql = "INSERT INTO orders (user_id, total_amount, payment_method, status) VALUES (?, ?, ?, 'pending')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ids", $_SESSION['user_id'], $total_amount, $payment_method);
    $stmt->execute();
    
    $order_id = $conn->insert_id;
    
    // Add order items and update inventory
    foreach ($cart_items as $item) {
        // Check stock availability
        $sql = "SELECT stock_quantity FROM products WHERE id = ?";
        $check_stmt = $conn->prepare($sql);
        $check_stmt->bind_param("i", $item['id']);
        $check_stmt->execute();
        $stock_result = $check_stmt->get_result();
        
        if ($stock_result->num_rows === 0) {
            throw new Exception("Product not found: " . $item['id']);
        }
        
        $stock = $stock_result->fetch_assoc();
        if ($stock['stock_quantity'] < $item['quantity']) {
            throw new Exception("Insufficient stock for product ID: " . $item['id']);
        }
        
        // Add order item
        $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
        $stmt->execute();
        
        // Update product stock
        $sql = "UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $item['quantity'], $item['id']);
        $stmt->execute();
    }
    
    // Save shipping address if provided
    if (!empty($shipping_address)) {
        $sql = "INSERT INTO order_addresses (order_id, first_name, last_name, email, phone, address, city, state, zip_code, country) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isssssssss", 
            $order_id,
            $shipping_address['first_name'],
            $shipping_address['last_name'],
            $shipping_address['email'],
            $shipping_address['phone'],
            $shipping_address['address'],
            $shipping_address['city'],
            $shipping_address['state'],
            $shipping_address['zip_code'],
            $shipping_address['country']
        );
        $stmt->execute();
    }
    
    // Commit transaction
    $conn->commit();
    
    // Clear cart
    unset($_SESSION['cart']);
    
    echo json_encode([
        'success' => true, 
        'message' => 'Order placed successfully', 
        'order_id' => $order_id,
        'total_amount' => $total_amount
    ]);
    
} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    
    error_log("Order Error: " . $e->getMessage());
    
    echo json_encode([
        'success' => false, 
        'message' => 'Error placing order: ' . $e->getMessage()
    ]);
}
?>