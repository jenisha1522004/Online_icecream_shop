<?php
session_start();
require_once '../includes/db_connect.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = '';
$message_type = '';

// Update order status and payment status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $payment_status = $_POST['payment_status'];

    $sql = "UPDATE orders SET status = ?, payment_status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ssi", $status, $payment_status, $order_id);

    if ($stmt->execute()) {
        $message = "Order updated successfully!";
        $message_type = "success";
    } else {
        $message = "Error updating order: " . $stmt->error;
        $message_type = "error";
    }
    $stmt->close();
}

// Get orders with filters
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$search_query = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT o.*, u.name AS customer_name
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        WHERE 1=1";
$params = [];
$types = '';

if ($status_filter) {
    $sql .= " AND o.status = ?";
    $params[] = $status_filter;
    $types .= 's';
}

if ($search_query) {
    $sql .= " AND (o.id LIKE ? OR u.name LIKE ? OR u.email LIKE ?)";
    $search_param = "%$search_query%";
    $params = array_merge($params, [$search_param, $search_param, $search_param]);
    $types .= 'sss';
}

$sql .= " ORDER BY o.created_at DESC";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$orders = $stmt->get_result();
$stmt->close();

// View order details
$order_details = null;
$order_items = null;

if (isset($_GET['action']) && $_GET['action'] == 'view' && isset($_GET['id'])) {
    $order_id = $_GET['id'];

    // Order info
$sql = "SELECT o.*, u.name AS customer_name, u.email AS customer_email
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        WHERE o.id = ?";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $order_details = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // Order items
    $sql = "SELECT oi.*, p.name AS product_name, p.image AS product_image
            FROM order_items oi
            LEFT JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $order_items = $stmt->get_result();
    $stmt->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Sweet Scoops</title>
    <style>
        /* General layout */
        body {
            font-family: 'Poppins', Arial, sans-serif;
            background: #f9fafb;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .admin-main {
            flex: 1;
            padding: 20px 30px;
        }

        /* Headings */
        h1, h2, h3 {
            color: #ff6b81;
            margin-bottom: 15px;
        }

        /* Alerts */
        .alert {
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 0.95rem;
        }
        .alert-success {
            background: #e6ffed;
            color: #057a55;
        }
        .alert-error {
            background: #ffe5e5;
            color: #c53030;
        }

        /* Cards */
        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.05);
            padding: 20px;
            margin-bottom: 20px;
        }
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        /* Filters */
        .filter-form .form-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .filter-form select, 
        .filter-form input[type="text"] {
            padding: 6px 10px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        /* Buttons */
        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.9rem;
            text-decoration: none;
            display: inline-block;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .btn-primary {
            background: #ff6b81;
            color: #fff;
            border: none;
        }
        .btn-primary:hover {
            background: #e65570;
        }
        .btn-secondary {
            background: #f1f1f1;
            color: #333;
        }
        .btn-info {
            background: #4dabf7;
            color: #fff;
        }
        .btn-sm {
            padding: 4px 8px;
            font-size: 0.8rem;
        }

        /* Tables */
        .table-responsive {
            overflow-x: auto;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table th, .data-table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }
        .data-table th {
            background: #fafafa;
            font-weight: 600;
        }

        /* Status badges */
        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
            color: #fff;
            text-transform: capitalize;
        }
        .status-pending { background: #f6ad55; }
        .status-processing { background: #3182ce; }
        .status-completed { background: #38a169; }
        .status-cancelled { background: #e53e3e; }
        .status-paid { background: #38a169; }
        .status-unpaid { background: #e53e3e; }

        /* Order details */
        .order-details {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .order-info {
            display: flex;
            gap: 40px;
            flex-wrap: wrap;
        }
        .info-group h3 {
            margin-bottom: 10px;
            font-size: 1.1rem;
            color: #444;
        }
        .info-group p {
            margin: 4px 0;
        }

        /* Product info in table */
        .product-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .product-info img {
            border-radius: 5px;
        }

        /* Update form */
        .order-actions .form-row {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .order-actions select {
            padding: 6px 10px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        /* Responsive */
        @media(max-width: 768px) {
            .order-info {
                flex-direction: column;
                gap: 20px;
            }
            .card-header {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>

    <div class="admin-container">
        <?php include 'admin_navbar.php'; ?>
        
        <main class="admin-main">
            <h1>Manage Orders</h1>
            
            <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?>">
                <?php echo $message; ?>
            </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['action']) && $_GET['action'] == 'view' && $order_details): ?>
            <!-- Order Details View -->
            <div class="card">
                <div class="card-header">
                    <h2>Order #<?php echo $order_details['id']; ?></h2>
                    <a href="manage_orders.php" class="btn btn-secondary">Back to Orders</a>
                </div>
                
                <div class="order-details">
                    <div class="order-info">
                        <div class="info-group">
                            <h3>Order Information</h3>
                            <p><strong>Order Date:</strong> <?php echo date('F j, Y, g:i a', strtotime($order_details['created_at'])); ?></p>
                            <p><strong>Status:</strong> 
                                <span class="status-badge status-<?php echo $order_details['status']; ?>">
                                    <?php echo ucfirst($order_details['status']); ?>
                                </span>
                            </p>
                            <p><strong>Total Amount:</strong> $<?php echo number_format($order_details['total_amount'], 2); ?></p>
                            <p><strong>Payment Method:</strong> <?php echo ucfirst($order_details['payment_method']); ?></p>
                            <p><strong>Payment Status:</strong> 
                                <span class="status-badge status-<?php echo $order_details['payment_status']; ?>">
                                    <?php echo ucfirst($order_details['payment_status']); ?>
                                </span>
                            </p>
                        </div>
                        
                        <div class="info-group">
                            <h3>Customer Information</h3>
                            <p><strong>Name:</strong> <?php echo $order_details['customer_name']; ?></p>
                            <p><strong>Email:</strong> <?php echo $order_details['customer_email']; ?></p>
                            <p><strong>Phone:</strong> <?php echo $order_details['customer_phone'] ?? 'N/A'; ?></p>
                        </div>
                    </div>
                    
                    <div class="order-items">
                        <h3>Order Items</h3>
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($item = $order_items->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <div class="product-info">
                                            <?php if ($item['product_image']): ?>
                                            <img src="../assets/images/products/<?php echo $item['product_image']; ?>" alt="<?php echo $item['product_name']; ?>" width="50">
                                            <?php endif; ?>
                                            <span><?php echo $item['product_name']; ?></span>
                                        </div>
                                    </td>
                                    <td>$<?php echo number_format($item['price'], 2); ?></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Total:</strong></td>
                                    <td><strong>$<?php echo number_format($order_details['total_amount'], 2); ?></strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="order-actions">
                        <h3>Update Order</h3>
                        <form method="POST">
                            <input type="hidden" name="order_id" value="<?php echo $order_details['id']; ?>">
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="status">Order Status</label>
                                    <select name="status" id="status" required>
                                        <option value="pending" <?php echo $order_details['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="processing" <?php echo $order_details['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                        <option value="completed" <?php echo $order_details['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                        <option value="cancelled" <?php echo $order_details['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="payment_status">Payment Status</label>
                                    <select name="payment_status" id="payment_status" required>
                                        <option value="pending" <?php echo $order_details['payment_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="paid" <?php echo $order_details['payment_status'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                                        <option value="failed" <?php echo $order_details['payment_status'] == 'failed' ? 'selected' : ''; ?>>Failed</option>
                                    </select>
                                </div>
                            </div>
                            
                            <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                        </form>
                    </div>
                </div>
            </div>
            
            <?php else: ?>
            <!-- Orders List -->
            <div class="card">
                <div class="card-header">
                    <h2>All Orders</h2>
                    <div class="filters">
                        <form method="GET" class="filter-form">
                            <div class="form-row">
                                <div class="form-group">
                                    <select name="status" onchange="this.form.submit()">
                                        <option value="">All Statuses</option>
                                        <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="processing" <?php echo $status_filter == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                        <option value="completed" <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>Completed</option>
                                        <option value="cancelled" <?php echo $status_filter == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <input type="text" name="search" placeholder="Search orders..." value="<?php echo htmlspecialchars($search_query); ?>">
                                </div>
                                <button type="submit" class="btn btn-primary">Filter</button>
                                <a href="manage_orders.php" class="btn btn-secondary">Clear</a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($order = $orders->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $order['id']; ?></td>
                                <td><?php echo $order['customer_name'] ?? 'Guest'; ?></td>
                                <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $order['status']; ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo $order['payment_status']; ?>">
                                        <?php echo ucfirst($order['payment_status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <a href="manage_orders.php?action=view&id=<?php echo $order['id']; ?>" class="btn btn-sm btn-info">View</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </main>
    </div>
    
    <?php include 'footer.php'; ?>
    
    <script src="../assets/js/admin.js"></script>
</body>
</html>