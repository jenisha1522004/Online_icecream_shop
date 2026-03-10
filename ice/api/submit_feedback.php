<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'];
    $product_id = $_POST['product_id'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
    
    // Insert feedback
    $sql = "INSERT INTO feedback (user_id, order_id, product_id, rating, comment) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiiis", $_SESSION['user_id'], $order_id, $product_id, $rating, $comment);
    
    if ($stmt->execute()) {
        // Mark feedback as submitted for this order item
        $sql = "UPDATE order_items SET feedback_submitted = TRUE 
                WHERE order_id = ? AND product_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $order_id, $product_id);
        $stmt->execute();
        
        header("Location: orders.php?feedback=success");
    } else {
        header("Location: orders.php?feedback=error");
    }
    exit();
}