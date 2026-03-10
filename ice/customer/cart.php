<?php
session_start();
require_once '../includes/db_connect.php';
require_once 'header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Initialize variables
$message = '';
$message_type = '';
$cart_items = $_SESSION['cart'] ?? [];

// Handle cart actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_quantity'])) {
        $product_id = $_POST['product_id'];
        $quantity = (int)$_POST['quantity'];
        
        if ($quantity <= 0) {
            unset($cart_items[$product_id]);
            $message = "Item removed from cart!";
            $message_type = "success";
        } else {
            // Check stock availability
            $sql = "SELECT stock_quantity FROM products WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $product = $result->fetch_assoc();
                if ($quantity > $product['stock_quantity']) {
                    $message = "Only " . $product['stock_quantity'] . " items available in stock!";
                    $message_type = "error";
                    $quantity = $product['stock_quantity']; // Set to max available
                }
            }
            
            $cart_items[$product_id]['quantity'] = $quantity;
            $message = "Cart updated successfully!";
            $message_type = "success";
        }
        
        $_SESSION['cart'] = $cart_items;
        
    } elseif (isset($_POST['remove_item'])) {
        $product_id = $_POST['product_id'];
        if (isset($cart_items[$product_id])) {
            $item_name = $cart_items[$product_id]['name'];
            unset($cart_items[$product_id]);
            $_SESSION['cart'] = $cart_items;
            $message = "$item_name removed from cart!";
            $message_type = "success";
        }
        
    } elseif (isset($_POST['clear_cart'])) {
        $_SESSION['cart'] = [];
        $cart_items = [];
        $message = "Cart cleared successfully!";
        $message_type = "success";
    }
}

// Calculate totals
$subtotal = 0;
$item_count = 0;

foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
    $item_count += $item['quantity'];
}

$tax = $subtotal * 0.08;
$total = $subtotal + $tax;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'header.php'; ?>
    <title>Shopping Cart - Sweet Scoops</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .cart-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .cart-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .cart-content {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
            margin-bottom: 40px;
        }
        
        .cart-items {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }
        
        .cart-summary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px;
            padding: 25px;
            color: white;
            height: fit-content;
            position: sticky;
            top: 100px;
        }
        
        .cart-item {
            display: grid;
            grid-template-columns: 100px 1fr auto auto;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid #f1f3f4;
            align-items: center;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .item-image {
            width: 100px;
            height: 100px;
            border-radius: 10px;
            overflow: hidden;
            background: #f8f9fa;
        }
        
        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .item-details h3 {
            margin: 0 0 8px 0;
            color: #2c3e50;
            font-size: 1.1em;
        }
        
        .item-price {
            color: #e74c3c;
            font-weight: 600;
            font-size: 1.1em;
        }
        
        .item-quantity {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .quantity-btn {
            width: 35px;
            height: 35px;
            border: 2px solid #3498db;
            background: white;
            color: #3498db;
            border-radius: 50%;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .quantity-btn:hover {
            background: #3498db;
            color: white;
        }
        
        .quantity-input {
            width: 60px;
            text-align: center;
            padding: 8px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-weight: 600;
        }
        
        .item-total {
            font-weight: 700;
            font-size: 1.2em;
            color: #2c3e50;
        }
        
        .item-actions {
            display: flex;
            gap: 10px;
        }
        
        .remove-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        
        .remove-btn:hover {
            background: #c0392b;
        }
        
        .cart-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 2px solid #f1f3f4;
        }
        
        .summary-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            padding: 20px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .summary-row.total {
            border-bottom: none;
            border-top: 2px solid rgba(255, 255, 255, 0.3);
            font-size: 1.3em;
            font-weight: 700;
            margin-top: 15px;
        }
        
        .checkout-btn {
            width: 100%;
            padding: 15px;
            background: white;
            color: #667eea;
            border: none;
            border-radius: 10px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s ease;
            margin-top: 20px;
        }
        
        .checkout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .payment-methods {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .payment-icons {
            display: flex;
            justify-content: center;
            gap: 15px;
            font-size: 1.5em;
            margin-top: 10px;
        }
        
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }
        
        .empty-cart i {
            font-size: 4em;
            color: #bdc3c7;
            margin-bottom: 20px;
        }
        
        .empty-cart h2 {
            color: #2c3e50;
            margin-bottom: 15px;
        }
        
        .empty-cart p {
            color: #7f8c8d;
            margin-bottom: 25px;
        }
        
        .continue-shopping {
            display: inline-block;
            padding: 12px 30px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.3s ease;
        }
        
        .continue-shopping:hover {
            background: #2980b9;
        }
        
        .cart-badge {
            background: #e74c3c;
            color: white;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.8em;
            font-weight: 600;
            margin-left: 8px;
        }
        
        @media (max-width: 968px) {
            .cart-content {
                grid-template-columns: 1fr;
            }
            
            .cart-item {
                grid-template-columns: 80px 1fr;
                grid-template-rows: auto auto;
                gap: 15px;
            }
            
            .item-quantity, .item-total, .item-actions {
                grid-column: 2;
            }
            
            .cart-summary {
                position: static;
            }
        }
        
        @media (max-width: 576px) {
            .cart-container {
                padding: 15px;
            }
            
            .cart-items, .cart-summary {
                padding: 20px;
            }
            
            .cart-item {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .item-image {
                margin: 0 auto;
            }
            
            .cart-actions {
                flex-direction: column;
                gap: 15px;
            }
        }
        
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .loading-overlay.show {
            opacity: 1;
            visibility: visible;
        }
        
        .loading-spinner {
            text-align: center;
        }
        
        .loading-spinner i {
            font-size: 3em;
            color: #3498db;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner">
            <i class="fas fa-spinner"></i>
            <p>Updating cart...</p>
        </div>
    </div>
    
    <div class="cart-container">
        <div class="cart-header">
            <h1>Your Shopping Cart</h1>
            <p>Review your items and proceed to checkout</p>
        </div>
        
        <?php if (!empty($message)): ?>
        <div class="alert alert-<?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>
        
        <?php if (empty($cart_items)): ?>
        <div class="empty-cart">
            <i class="fas fa-shopping-cart"></i>
            <h2>Your cart is empty</h2>
            <p>Looks like you haven't added any delicious ice cream to your cart yet.</p>
            <a href="../index.php#menu" class="continue-shopping">
                <i class="fas fa-ice-cream"></i> Browse Flavors
            </a>
        </div>
        <?php else: ?>
        <div class="cart-content">
            <!-- Cart Items -->
            <div class="cart-items">
                <div class="cart-header-inner">
                    <h2>Cart Items <span class="cart-badge"><?php echo $item_count; ?> item(s)</span></h2>
                </div>
                
                <form method="POST" id="cartForm">
                    <?php foreach ($cart_items as $product_id => $item): ?>
                    <div class="cart-item">
                        <div class="item-image">
                            <?php if ($item['image']): ?>
                            <img src="../assets/images/products/<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <?php else: ?>
                            <div style="display: flex; align-items: center; justify-content: center; height: 100%; background: #f8f9fa; color: #bdc3c7;">
                                <i class="fas fa-ice-cream"></i>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="item-details">
                            <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                            <p class="item-price">$<?php echo number_format($item['price'], 2); ?> each</p>
                        </div>
                        
                        <div class="item-quantity">
                            <button type="button" class="quantity-btn minus" data-product="<?php echo $product_id; ?>">-</button>
                            <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" 
                                   class="quantity-input" data-product="<?php echo $product_id; ?>">
                            <button type="button" class="quantity-btn plus" data-product="<?php echo $product_id; ?>">+</button>
                            <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                        </div>
                        
                        <div class="item-total">
                            $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                        </div>
                        
                        <div class="item-actions">
                            <button type="submit" name="remove_item" class="remove-btn" 
                                    onclick="setProductId(<?php echo $product_id; ?>)">
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    
                    <input type="hidden" name="update_quantity" id="updateQuantity">
                    <input type="hidden" name="product_id" id="productIdInput">
                </form>
                
                <div class="cart-actions">
                    <form method="POST">
                        <button type="submit" name="clear_cart" class="btn btn-secondary" 
                                onclick="return confirm('Are you sure you want to clear your entire cart?')">
                            <i class="fas fa-broom"></i> Clear Entire Cart
                        </button>
                    </form>
                    
                    <a href="../index.php#menu" class="btn btn-outline">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="cart-summary">
                <div class="summary-card">
                    <h2>Order Summary</h2>
                    
                    <div class="summary-row">
                        <span>Subtotal (<?php echo $item_count; ?> items):</span>
                        <span>$<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Tax (8%):</span>
                        <span>$<?php echo number_format($tax, 2); ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Shipping:</span>
                        <span>FREE</span>
                    </div>
                    
                    <div class="summary-row total">
                        <span>Total:</span>
                        <span>$<?php echo number_format($total, 2); ?></span>
                    </div>
                    
                    <a href="checkout.php" class="checkout-btn">
                        <i class="fas fa-lock"></i> Proceed to Checkout
                    </a>
                    
                    <div class="payment-methods">
                        <p>Secure payment with:</p>
                        <div class="payment-icons">
                            <i class="fab fa-cc-visa"></i>
                            <i class="fab fa-cc-mastercard"></i>
                            <i class="fab fa-cc-amex"></i>
                            <i class="fab fa-cc-paypal"></i>
                            <i class="fab fa-apple-pay"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
    
    <?php include '../includes/footer.php'; ?>
    
    <script>
    // Cart functionality
    document.addEventListener('DOMContentLoaded', function() {
        const loadingOverlay = document.getElementById('loadingOverlay');
        const cartForm = document.getElementById('cartForm');
        const productIdInput = document.getElementById('productIdInput');
        const updateQuantityInput = document.getElementById('updateQuantity');
        
        // Quantity buttons
        document.querySelectorAll('.quantity-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const productId = this.dataset.product;
                const input = document.querySelector(`.quantity-input[data-product="${productId}"]`);
                let quantity = parseInt(input.value);
                
                if (this.classList.contains('plus')) {
                    quantity++;
                } else if (this.classList.contains('minus')) {
                    quantity = Math.max(1, quantity - 1);
                }
                
                input.value = quantity;
                updateCartItem(productId, quantity);
            });
        });
        
        // Quantity input change
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('change', function() {
                const productId = this.dataset.product;
                let quantity = parseInt(this.value);
                
                if (isNaN(quantity) || quantity < 1) {
                    quantity = 1;
                    this.value = 1;
                }
                
                updateCartItem(productId, quantity);
            });
        });
        
        // Input validation - allow only numbers
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
                
                if (this.value === '' || parseInt(this.value) < 1) {
                    this.value = '1';
                }
            });
        });
        
        function updateCartItem(productId, quantity) {
            showLoading();
            
            productIdInput.value = productId;
            updateQuantityInput.value = '1';
            
            // Create a temporary form submit
            const tempForm = document.createElement('form');
            tempForm.method = 'POST';
            tempForm.style.display = 'none';
            
            const productIdField = document.createElement('input');
            productIdField.type = 'hidden';
            productIdField.name = 'product_id';
            productIdField.value = productId;
            
            const quantityField = document.createElement('input');
            quantityField.type = 'hidden';
            quantityField.name = 'quantity';
            quantityField.value = quantity;
            
            const updateField = document.createElement('input');
            updateField.type = 'hidden';
            updateField.name = 'update_quantity';
            updateField.value = '1';
            
            tempForm.appendChild(productIdField);
            tempForm.appendChild(quantityField);
            tempForm.appendChild(updateField);
            document.body.appendChild(tempForm);
            
            tempForm.submit();
        }
        
        function setProductId(productId) {
            productIdInput.value = productId;
        }
        
        function showLoading() {
            loadingOverlay.classList.add('show');
        }
        
        // Hide loading when page is fully loaded
        window.addEventListener('load', function() {
            loadingOverlay.classList.remove('show');
        });
        
        // Smooth scrolling for any anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Add animation to cart items
        const cartItems = document.querySelectorAll('.cart-item');
        cartItems.forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = 'all 0.5s ease';
            
            setTimeout(() => {
                item.style.opacity = '1';
                item.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
    
    // Prevent form resubmission on page refresh
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
    </script>
</body>
</html>



<SCript>// Add product to cart
fetch('/api/update_cart.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        action: 'add',
        product_id: 123,
        quantity: 2
    })
})
.then(response => response.json())
.then(data => {
    if (data.success) {
        console.log('Product added to cart');
        updateCartCount(data.cart_count);
    }
});</SCript>