<?php
session_start();
header('Content-Type: application/json');

// Get cart action from request
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';
$product_id = $input['product_id'] ?? null;
$quantity = $input['quantity'] ?? 1;

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

try {
    switch ($action) {
        case 'add':
            if (!$product_id) {
                throw new Exception('Product ID is required');
            }
            
            // In a real application, you would validate product existence and stock here
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity'] += $quantity;
            } else {
                // For demo purposes, we'll use minimal product info
                // In real app, you'd fetch this from database
                $_SESSION['cart'][$product_id] = [
                    'quantity' => $quantity,
                    'added_at' => time()
                ];
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Product added to cart',
                'cart_count' => array_sum(array_column($_SESSION['cart'], 'quantity'))
            ]);
            break;
            
        case 'update':
            if (!$product_id) {
                throw new Exception('Product ID is required');
            }
            
            if (isset($_SESSION['cart'][$product_id])) {
                if ($quantity <= 0) {
                    unset($_SESSION['cart'][$product_id]);
                } else {
                    $_SESSION['cart'][$product_id]['quantity'] = $quantity;
                }
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Cart updated',
                'cart_count' => array_sum(array_column($_SESSION['cart'], 'quantity'))
            ]);
            break;
            
        case 'remove':
            if (!$product_id) {
                throw new Exception('Product ID is required');
            }
            
            if (isset($_SESSION['cart'][$product_id])) {
                unset($_SESSION['cart'][$product_id]);
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Product removed from cart',
                'cart_count' => array_sum(array_column($_SESSION['cart'], 'quantity'))
            ]);
            break;
            
        case 'clear':
            $_SESSION['cart'] = [];
            
            echo json_encode([
                'success' => true,
                'message' => 'Cart cleared',
                'cart_count' => 0
            ]);
            break;
            
        case 'get':
            echo json_encode([
                'success' => true,
                'cart' => $_SESSION['cart'],
                'cart_count' => array_sum(array_column($_SESSION['cart'], 'quantity'))
            ]);
            break;
            
        default:
            throw new Exception('Invalid action');
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>