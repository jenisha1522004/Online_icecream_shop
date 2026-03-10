
<?php
session_start();
require_once '../includes/db_connect.php';
require_once 'header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Get user orders
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$orders = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'header.php'; ?>
    <title>My Orders - Sweet Scoops</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Add styles for feedback button */
        .feedback-btn {
            background: linear-gradient(135deg, #ff6b6b 0%, #ff4757 100%);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .feedback-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(255, 107, 107, 0.3);
        }
        
        .order-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <section class="page-header">
        <div class="container">
            <h1>My Orders</h1>
            <p>View your order history and track current orders</p>
        </div>
    </section>
    
    <section class="orders-section">
        <div class="container">
            <?php if ($orders->num_rows > 0): ?>
            <div class="orders-list">
                <?php while ($order = $orders->fetch_assoc()): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div class="order-info">
                            <h3>Order #<?php echo $order['id']; ?></h3>
                            <p class="order-date">Placed on <?php echo date('F j, Y', strtotime($order['created_at'])); ?></p>
                        </div>
                        
                        <div class="order-status">
                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="order-details">
                        <?php
                        // Get order items
                        $order_id = $order['id'];
                        $sql_items = "SELECT oi.*, p.name as product_name, p.image as product_image 
                                    FROM order_items oi 
                                    LEFT JOIN products p ON oi.product_id = p.id 
                                    WHERE oi.order_id = ?";
                        $stmt_items = $conn->prepare($sql_items);
                        $stmt_items->bind_param("i", $order_id);
                        $stmt_items->execute();
                        $order_items = $stmt_items->get_result();
                        ?>
                        
                        <div class="order-items">
                            <?php while ($item = $order_items->fetch_assoc()): ?>
                            <div class="order-item">
                                <div class="item-image">
                                    <?php if ($item['product_image']): ?>
                                    <img src="../assets/images/products/<?php echo $item['product_image']; ?>" alt="<?php echo $item['product_name']; ?>" width="60">
                                    <?php else: ?>
                                    <div class="no-image">No Image</div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="item-info">
                                    <h4><?php echo $item['product_name']; ?></h4>
                                    <p>Quantity: <?php echo $item['quantity']; ?></p>
                                </div>
                                
                                <div class="item-price">
                                    $<?php echo number_format($item['price'], 2); ?>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                        
                        <div class="order-total">
                            <div class="total-row">
                                <span>Subtotal:</span>
                                <span>$<?php echo number_format($order['total_amount'] / 1.08, 2); ?></span>
                            </div>
                            
                            <div class="total-row">
                                <span>Tax (8%):</span>
                                <span>$<?php echo number_format($order['total_amount'] * 0.08, 2); ?></span>
                            </div>
                            
                            <div class="total-row grand-total">
                                <span>Total:</span>
                                <span>$<?php echo number_format($order['total_amount'], 2); ?></span>
                            </div>
                            
                            <div class="payment-info">
                                <p>Payment Method: <?php echo ucfirst($order['payment_method']); ?></p>
                                <p>Payment Status: 
                                    <span class="status-badge status-<?php echo $order['payment_status']; ?>">
                                        <?php echo ucfirst($order['payment_status']); ?>
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="order-actions">
                        <?php if ($order['status'] == 'pending' || $order['status'] == 'processing'): ?>
                        <a href="contact.php" class="btn btn-outline">Contact Support</a>
                        <?php endif; ?>
                        
                        <?php if ($order['status'] == 'completed'): ?>
                        <button class="btn btn-outline" onclick="alert('Reorder feature coming soon!')">Reorder</button>
                        
                        <!-- Feedback button - only show for completed orders -->
                        <a href="../feedback.php?order_id=<?php echo $order['id']; ?>" class="feedback-btn">
                            <i class="fas fa-star"></i> Leave Feedback
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="empty-orders">
                <i class="fas fa-shopping-bag"></i>
                <h2>No orders yet</h2>
                <p>You haven't placed any orders with us yet.</p>
                <a href="../index.php#menu" class="btn btn-primary">Start Shopping</a>
            </div>
            <?php endif; ?>
        </div>
    </section>
    
    <?php include '../includes/footer.php'; ?>
    
    <script src="../assets/js/main.js"></script>
</body>
</html>


