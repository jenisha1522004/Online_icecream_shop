<?php
session_start();
require_once '../includes/db_connect.php';
header('Content-Type: application/json');

// Get feedback data from request
$input = json_decode(file_get_contents('php://input'), true);
$rating = $input['rating'] ?? null;
$comment = $input['comment'] ?? '';
$user_id = $_SESSION['user_id'] ?? null;
$order_id = $input['order_id'] ?? null;

if (!$rating || $rating < 1 || $rating > 5) {
    echo json_encode(['success' => false, 'message' => 'Please provide a valid rating (1-5 stars)']);
    exit();
}

// Validate that user has purchased the product if order_id is provided
if ($order_id && $user_id) {
    $sql = "SELECT * FROM orders o 
            JOIN order_items oi ON o.id = oi.order_id 
            WHERE o.id = ? AND o.user_id = ? AND o.payment_status = 'paid'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $order_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'You can only review purchased products']);
        exit();
    }
}

try {
    // Insert feedback
    $sql = "INSERT INTO feedback (user_id, order_id, rating, comment) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiis", $user_id, $order_id, $rating, $comment);
    $stmt->execute();
    
    $feedback_id = $conn->insert_id;
    
    // Update average rating for products if order_id is provided
    if ($order_id) {
        // Get products from this order
        $sql = "SELECT product_id FROM order_items WHERE order_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        $products = $stmt->get_result();
        
        while ($product = $products->fetch_assoc()) {
            // Calculate new average rating for each product
            $sql = "UPDATE products 
                    SET average_rating = (
                        SELECT AVG(rating) FROM feedback f 
                        JOIN order_items oi ON f.order_id = oi.order_id 
                        WHERE oi.product_id = ?
                    )
                    WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ii", $product['product_id'], $product['product_id']);
            $stmt->execute();
        }
    }
    
    echo json_encode([
        'success' => true, 
        'message' => 'Thank you for your feedback!',
        'feedback_id' => $feedback_id
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Error submitting feedback: ' . $e->getMessage()
    ]);
}
?>