<?php
session_start();
require_once '../includes/db_connect.php';
header('Content-Type: application/json');

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

// Get request data
$input = json_decode(file_get_contents('php://input'), true);
$product_id = $input['product_id'] ?? null;
$quantity = $input['quantity'] ?? null;
$action = $input['action'] ?? ''; // 'add', 'set', or 'subtract'

if (!$product_id || $quantity === null) {
    echo json_encode(['success' => false, 'message' => 'Product ID and quantity are required']);
    exit();
}

// Validate quantity
if (!is_numeric($quantity) || $quantity < 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid quantity']);
    exit();
}

try {
    // Get current stock
    $sql = "SELECT stock_quantity, name FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("Product not found");
    }
    
    $product = $result->fetch_assoc();
    $current_stock = $product['stock_quantity'];
    
    // Calculate new stock based on action
    if ($action === 'add') {
        $new_stock = $current_stock + $quantity;
    } elseif ($action === 'subtract') {
        $new_stock = max(0, $current_stock - $quantity);
    } else {
        $new_stock = $quantity;
    }
    
    // Update stock
    $sql = "UPDATE products SET stock_quantity = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $new_stock, $product_id);
    $stmt->execute();
    
    // Log inventory change
    $sql = "INSERT INTO inventory_logs (product_id, admin_id, action, old_quantity, new_quantity, notes) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $notes = "Manual inventory adjustment";
    $stmt->bind_param("iisiii", $product_id, $_SESSION['user_id'], $action, $current_stock, $new_stock, $notes);
    $stmt->execute();
    
    echo json_encode([
        'success' => true, 
        'message' => 'Inventory updated successfully',
        'product_name' => $product['name'],
        'old_stock' => $current_stock,
        'new_stock' => $new_stock,
        'action' => $action
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Error updating inventory: ' . $e->getMessage()
    ]);
}
?>