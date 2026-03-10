<?php
session_start();
require_once '../includes/db_connect.php';
require_once 'header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Get user information
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Get cart items from session
$cart_items = $_SESSION['cart'] ?? [];

// Redirect if cart is empty
if (empty($cart_items)) {
    header("Location: cart.php");
    exit();
}

// Calculate totals
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$tax = $subtotal * 0.08; // 8% tax
$total = $subtotal + $tax;

// Handle form submission
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate form data
    $required_fields = [
        'first_name' => 'First Name',
        'last_name' => 'Last Name',
        'email' => 'Email',
        'phone' => 'Phone',
        'address' => 'Address',
        'city' => 'City',
        'zip_code' => 'Zip Code',
        'payment_method' => 'Payment Method'
    ];
    
    foreach ($required_fields as $field => $name) {
        if (empty($_POST[$field])) {
            $errors[] = "$name is required.";
        }
    }
    
    // Validate email
    if (!empty($_POST['email']) && !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    // Replace the order creation code with this:
$payment_status = ($_POST['payment_method'] === 'cash_on_delivery') ? 'pending' : 'paid';

$sql = "INSERT INTO orders (user_id, total_amount, status, payment_method, payment_status) 
        VALUES (?, ?, 'processing', ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("idss", $user_id, $total, $_POST['payment_method'], $payment_status);
    // Validate payment method
    $valid_payment_methods = ['credit_card', 'debit_card', 'paypal', 'cash_on_delivery'];
    if (!empty($_POST['payment_method']) && !in_array($_POST['payment_method'], $valid_payment_methods)) {
        $errors[] = "Please select a valid payment method.";
    }
    
    // Validate card details if payment method is card
    if (in_array($_POST['payment_method'], ['credit_card', 'debit_card'])) {
        $card_required_fields = ['card_number', 'card_expiry', 'card_cvv', 'card_name'];
        foreach ($card_required_fields as $field) {
            if (empty($_POST[$field])) {
                $errors[] = "Card details are required for selected payment method.";
                break;
            }
        }
    }
    
    // If no errors, process order
    if (empty($errors)) {
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // Create order
            $sql = "INSERT INTO orders (user_id, total_amount, status, payment_method, payment_status) 
                    VALUES (?, ?, 'pending', ?, 'pending')";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ids", $user_id, $total, $_POST['payment_method']);
            $stmt->execute();
            
            $order_id = $conn->insert_id;
            
            // Add order items
            foreach ($cart_items as $product_id => $item) {
                $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                        VALUES (?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("iiid", $order_id, $product_id, $item['quantity'], $item['price']);
                $stmt->execute();
                
                // Update product stock
                $sql = "UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ii", $item['quantity'], $product_id);
                $stmt->execute();
            }
            
            // Save shipping address
            $sql = "INSERT INTO order_addresses (order_id, first_name, last_name, email, phone, 
                    address, city, state, zip_code, country) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("isssssssss", 
                $order_id,
                $_POST['first_name'],
                $_POST['last_name'],
                $_POST['email'],
                $_POST['phone'],
                $_POST['address'],
                $_POST['city'],
                $_POST['state'],
                $_POST['zip_code'],
                $_POST['country']
            );
            $stmt->execute();
            
            // Commit transaction
            $conn->commit();
            
            // Clear cart
            $_SESSION['cart'] = [];
            
            // Set success flag
            $success = true;
            $order_number = $order_id;
            
        } catch (Exception $e) {
            // Rollback transaction on error
            $conn->rollback();
            $errors[] = "Error processing order: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'header.php'; ?>
    <title>Checkout - Sweet Scoops</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .checkout-progress {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2rem;
            padding: 0;
            list-style: none;
        }
        
        .checkout-progress li {
            flex: 1;
            text-align: center;
            padding: 1rem;
            position: relative;
        }
        
        .checkout-progress li.active {
            color: #3498db;
            font-weight: 600;
        }
        
        .checkout-progress li.active .step-number {
            background: #3498db;
            color: white;
        }
        
        .checkout-progress li.completed .step-number {
            background: #27ae60;
            color: white;
        }
        
        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #ecf0f1;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem auto;
            font-weight: 600;
        }
        
        .checkout-container {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .checkout-form {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .order-summary {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            height: fit-content;
            position: sticky;
            top: 2rem;
        }
        
        .form-section {
            margin-bottom: 2rem;
        }
        
        .form-section h3 {
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #ecf0f1;
            color: #2c3e50;
        }
        
        .payment-method {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .payment-option {
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            padding: 1rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .payment-option:hover {
            border-color: #3498db;
        }
        
        .payment-option.selected {
            border-color: #3498db;
            background: #e8f4fd;
        }
        
        .payment-option i {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            display: block;
        }
        
        .card-details {
            display: none;
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-top: 1rem;
        }
        
        .card-details.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        
        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .item-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .item-image {
            width: 50px;
            height: 50px;
            border-radius: 5px;
            overflow: hidden;
        }
        
        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .success-message {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .success-icon {
            font-size: 4rem;
            color: #27ae60;
            margin-bottom: 1rem;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @media (max-width: 968px) {
            .checkout-container {
                grid-template-columns: 1fr;
            }
            
            .order-summary {
                position: static;
            }
            
            .payment-method {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include '../includes/navbar.php'; ?>
    
    <section class="page-header">
        <div class="container">
            <h1>Checkout</h1>
            <p>Complete your order with secure payment</p>
        </div>
    </section>
    
    <section class="checkout-section">
        <div class="container">
            <!-- Checkout Progress -->
            <ul class="checkout-progress">
                <li class="completed">
                    <div class="step-number">1</div>
                    <span>Cart</span>
                </li>
                <li class="active">
                    <div class="step-number">2</div>
                    <span>Checkout</span>
                </li>
                <li>
                    <div class="step-number">3</div>
                    <span>Confirmation</span>
                </li>
            </ul>
            
            <?php if ($success): ?>
            <!-- Success Message -->
            <div class="success-message">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2>Order Placed Successfully!</h2>
                <p>Thank you for your order. Your order number is: <strong>#<?php echo $order_number; ?></strong></p>
                <p>You will receive a confirmation email shortly.</p>
                <div class="success-actions">
                    <a href="../index.php" class="btn btn-primary">Continue Shopping</a>
                    <a href="orders.php" class="btn btn-outline">View Orders</a>
                </div>
            </div>
            
            <?php else: ?>
            
            <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                    <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
            
            <div class="checkout-container">
                <!-- Checkout Form -->
                <div class="checkout-form">
                    <form method="POST" id="checkoutForm">
                        <!-- Shipping Information -->
                        <div class="form-section">
                            <h3>Shipping Information</h3>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="first_name">First Name *</label>
                                    <input type="text" id="first_name" name="first_name" 
                                           value="<?php echo htmlspecialchars($_POST['first_name'] ?? $user['name']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="last_name">Last Name *</label>
                                    <input type="text" id="last_name" name="last_name" 
                                           value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>" required>
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="email">Email Address *</label>
                                    <input type="email" id="email" name="email" 
                                           value="<?php echo htmlspecialchars($_POST['email'] ?? $user['email']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="phone">Phone Number *</label>
                                    <input type="tel" id="phone" name="phone" 
                                           value="<?php echo htmlspecialchars($_POST['phone'] ?? ($user['phone'] ?? '')); ?>" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="address">Shipping Address *</label>
                                <input type="text" id="address" name="address" 
                                       value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>" required>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="city">City *</label>
                                    <input type="text" id="city" name="city" 
                                           value="<?php echo htmlspecialchars($_POST['city'] ?? ''); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="state">State</label>
                                    <input type="text" id="state" name="state" 
                                           value="<?php echo htmlspecialchars($_POST['state'] ?? ''); ?>">
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="zip_code">Zip Code *</label>
                                    <input type="text" id="zip_code" name="zip_code" 
                                           value="<?php echo htmlspecialchars($_POST['zip_code'] ?? ''); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="country">Country</label>
                                    <select id="country" name="country">
                                        <option value="USA" <?php echo ($_POST['country'] ?? 'USA') == 'USA' ? 'selected' : ''; ?>>United States</option>
                                        <option value="Canada" <?php echo ($_POST['country'] ?? '') == 'Canada' ? 'selected' : ''; ?>>Canada</option>
                                        <option value="UK" <?php echo ($_POST['country'] ?? '') == 'UK' ? 'selected' : ''; ?>>United Kingdom</option>
                                        <option value="Australia" <?php echo ($_POST['country'] ?? '') == 'Australia' ? 'selected' : ''; ?>>Australia</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Payment Method -->
                        <div class="form-section">
                            <h3>Payment Method</h3>
                            <div class="payment-method">
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="credit_card" required 
                                           <?php echo ($_POST['payment_method'] ?? '') == 'credit_card' ? 'checked' : ''; ?>>
                                    <i class="fas fa-credit-card"></i>
                                    <span>Credit Card</span>
                                </label>
                                
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="debit_card"
                                           <?php echo ($_POST['payment_method'] ?? '') == 'debit_card' ? 'checked' : ''; ?>>
                                    <i class="fas fa-credit-card"></i>
                                    <span>Debit Card</span>
                                </label>
                                
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="paypal"
                                           <?php echo ($_POST['payment_method'] ?? '') == 'paypal' ? 'checked' : ''; ?>>
                                    <i class="fab fa-paypal"></i>
                                    <span>PayPal</span>
                                </label>
                                
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="cash_on_delivery"
                                           <?php echo ($_POST['payment_method'] ?? '') == 'cash_on_delivery' ? 'checked' : ''; ?>>
                                    <i class="fas fa-money-bill-wave"></i>
                                    <span>Cash on Delivery</span>
                                </label>
                            </div>
                            
                            <!-- Card Details (shown only for card payments) -->
                            <div class="card-details" id="cardDetails">
                                <div class="form-group">
                                    <label for="card_name">Name on Card *</label>
                                    <input type="text" id="card_name" name="card_name" 
                                           value="<?php echo htmlspecialchars($_POST['card_name'] ?? ''); ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="card_number">Card Number *</label>
                                    <input type="text" id="card_number" name="card_number" 
                                           value="<?php echo htmlspecialchars($_POST['card_number'] ?? ''); ?>" 
                                           placeholder="1234 5678 9012 3456">
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="card_expiry">Expiry Date *</label>
                                        <input type="text" id="card_expiry" name="card_expiry" 
                                               value="<?php echo htmlspecialchars($_POST['card_expiry'] ?? ''); ?>" 
                                               placeholder="MM/YY">
                                    </div>
                                    <div class="form-group">
                                        <label for="card_cvv">CVV *</label>
                                        <input type="text" id="card_cvv" name="card_cvv" 
                                               value="<?php echo htmlspecialchars($_POST['card_cvv'] ?? ''); ?>" 
                                               placeholder="123">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Order Notes -->
                        <div class="form-section">
                            <h3>Additional Information</h3>
                            <div class="form-group">
                                <label for="order_notes">Order Notes (Optional)</label>
                                <textarea id="order_notes" name="order_notes" rows="3" 
                                          placeholder="Special instructions for delivery"><?php echo htmlspecialchars($_POST['order_notes'] ?? ''); ?></textarea>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg btn-block">Place Order</button>
                    </form>
                </div>
                
                <!-- Order Summary -->
                <div class="order-summary">
                    <h2>Order Summary</h2>
                    
                    <div class="order-items">
                        <?php foreach ($cart_items as $product_id => $item): ?>
                        <div class="order-item">
                            <div class="item-info">
                                <?php if ($item['image']): ?>
                                <div class="item-image">
                                    <img src="../assets/images/products/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                                </div>
                                <?php endif; ?>
                                <div>
                                    <h4><?php echo $item['name']; ?></h4>
                                    <p>Qty: <?php echo $item['quantity']; ?></p>
                                </div>
                            </div>
                            <div class="item-price">
                                $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="summary-totals">
                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <span>$<?php echo number_format($subtotal, 2); ?></span>
                        </div>
                        
                        <div class="summary-row">
                            <span>Tax (8%):</span>
                            <span>$<?php echo number_format($tax, 2); ?></span>
                        </div>
                        
                        <div class="summary-row total">
                            <span>Total:</span>
                            <span>$<?php echo number_format($total, 2); ?></span>
                        </div>
                    </div>
                    
                    <div class="security-badge">
                        <i class="fas fa-lock"></i>
                        <span>Secure checkout</span>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>
    
    <?php include '../includes/footer.php'; ?>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Show/hide card details based on payment method
        const paymentOptions = document.querySelectorAll('input[name="payment_method"]');
        const cardDetails = document.getElementById('cardDetails');
        
        function toggleCardDetails() {
            const selectedMethod = document.querySelector('input[name="payment_method"]:checked').value;
            if (selectedMethod === 'credit_card' || selectedMethod === 'debit_card') {
                cardDetails.classList.add('active');
                // Make card fields required
                document.getElementById('card_name').required = true;
                document.getElementById('card_number').required = true;
                document.getElementById('card_expiry').required = true;
                document.getElementById('card_cvv').required = true;
            } else {
                cardDetails.classList.remove('active');
                // Remove required attribute from card fields
                document.getElementById('card_name').required = false;
                document.getElementById('card_number').required = false;
                document.getElementById('card_expiry').required = false;
                document.getElementById('card_cvv').required = false;
            }
        }
        
        paymentOptions.forEach(option => {
            option.addEventListener('change', toggleCardDetails);
        });
        
        // Initialize on page load
        toggleCardDetails();
        
        // Add selected class to payment options
        paymentOptions.forEach(option => {
            option.addEventListener('change', function() {
                document.querySelectorAll('.payment-option').forEach(opt => {
                    opt.classList.remove('selected');
                });
                if (this.checked) {
                    this.parentElement.classList.add('selected');
                }
            });
            
            // Set initial selected state
            if (option.checked) {
                option.parentElement.classList.add('selected');
            }
        });
        
        // Form validation
        const form = document.getElementById('checkoutForm');
        form.addEventListener('submit', function(e) {
            let isValid = true;
            const requiredFields = form.querySelectorAll('[required]');
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('error');
                } else {
                    field.classList.remove('error');
                }
            });
            
            // Validate card number format
            const cardNumber = document.getElementById('card_number');
            if (cardNumber.required && cardNumber.value) {
                const cardRegex = /^[0-9]{16}$/;
                const cleanedNumber = cardNumber.value.replace(/\s+/g, '');
                if (!cardRegex.test(cleanedNumber)) {
                    isValid = false;
                    cardNumber.classList.add('error');
                    alert('Please enter a valid 16-digit card number.');
                }
            }
            
            // Validate expiry date format
            const expiryDate = document.getElementById('card_expiry');
            if (expiryDate.required && expiryDate.value) {
                const expiryRegex = /^(0[1-9]|1[0-2])\/([0-9]{2})$/;
                if (!expiryRegex.test(expiryDate.value)) {
                    isValid = false;
                    expiryDate.classList.add('error');
                    alert('Please enter expiry date in MM/YY format.');
                }
            }
            
            // Validate CVV format
            const cvv = document.getElementById('card_cvv');
            if (cvv.required && cvv.value) {
                const cvvRegex = /^[0-9]{3,4}$/;
                if (!cvvRegex.test(cvv.value)) {
                    isValid = false;
                    cvv.classList.add('error');
                    alert('Please enter a valid CVV (3-4 digits).');
                }
            }
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields correctly.');
            }
        });
        
        // Input formatting
        const cardNumberInput = document.getElementById('card_number');
        if (cardNumberInput) {
            cardNumberInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                value = value.replace(/(\d{4})/g, '$1 ').trim();
                e.target.value = value.substring(0, 19);
            });
        }
        
        const expiryInput = document.getElementById('card_expiry');
        if (expiryInput) {
            expiryInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                if (value.length > 2) {
                    value = value.substring(0, 2) + '/' + value.substring(2, 4);
                }
                e.target.value = value.substring(0, 5);
            });
        }
        
        const cvvInput = document.getElementById('card_cvv');
        if (cvvInput) {
            cvvInput.addEventListener('input', function(e) {
                e.target.value = e.target.value.replace(/\D/g, '').substring(0, 4);
            });
        }
    });
    </script>
</body>
</html>


<SCript>// Place order
fetch('/api/add_order.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        cart_items: [
            {id: 1, name: 'Vanilla', price: 4.99, quantity: 2},
            {id: 2, name: 'Chocolate', price: 5.99, quantity: 1}
        ],
        payment_method: 'credit_card',
        shipping_address: {
            first_name: 'John',
            last_name: 'Doe',
            email: 'john@example.com',
            address: '123 Main St',
            city: 'Anytown',
            state: 'CA',
            zip_code: '12345',
            country: 'USA'
        }
    })
})
.then(response => response.json())
.then(data => {
    if (data.success) {
        // Redirect to payment page
        window.location.href = `/checkout.php?order_id=${data.order_id}`;
    }
}); 

// Process payment
fetch('/api/payment_gateway.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json'
    },
    body: JSON.stringify({
        order_id: 456,
        payment_method: 'credit_card',
        payment_data: {
            card_number: '4111111111111111',
            expiry: '12/25',
            cvv: '123',
            card_holder: 'John Doe'
        }
    })
})
.then(response => response.json())
.then(data => {
    if (data.success) {
        showSuccessMessage('Payment successful!');
    } else {
        showErrorMessage(data.message);
    }
});</SCript>