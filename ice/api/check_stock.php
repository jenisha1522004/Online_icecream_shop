<?php
require_once '../includes/db_connect.php';
header('Content-Type: application/json');

// Get product IDs from request
$input = json_decode(file_get_contents('php://input'), true);
$product_ids = $input['product_ids'] ?? [];

if (empty($product_ids)) {
    echo json_encode(['success' => false, 'message' => 'Product IDs are required']);
    exit();
}

// Validate product IDs are integers
$product_ids = array_filter($product_ids, function($id) {
    return is_numeric($id) && $id > 0;
});

if (empty($product_ids)) {
    echo json_encode(['success' => false, 'message' => 'Invalid product IDs']);
    exit();
}

// Create placeholders for SQL query
$placeholders = implode(',', array_fill(0, count($product_ids), '?'));
$types = str_repeat('i', count($product_ids));

try {
    // Get stock information for products
    $sql = "SELECT id, name, stock_quantity, price FROM products WHERE id IN ($placeholders)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$product_ids);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $stock_info = [];
    while ($product = $result->fetch_assoc()) {
        $stock_info[$product['id']] = [
            'name' => $product['name'],
            'stock_quantity' => $product['stock_quantity'],
            'price' => $product['price'],
            'in_stock' => $product['stock_quantity'] > 0
        ];
    }
    
    // Check if all requested products were found
    $missing_products = array_diff($product_ids, array_keys($stock_info));
    
    echo json_encode([
        'success' => true,
        'stock_info' => $stock_info,
        'missing_products' => array_values($missing_products),
        'all_available' => empty($missing_products)
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error checking stock: ' . $e->getMessage()
    ]);
}
?>