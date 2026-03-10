<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Stats queries
$sql_orders = "SELECT COUNT(*) as total_orders FROM orders";
$total_orders = $conn->query($sql_orders)->fetch_assoc()['total_orders'];

$sql_customers = "SELECT COUNT(*) as total_customers FROM users WHERE role = 'customer'";
$total_customers = $conn->query($sql_customers)->fetch_assoc()['total_customers'];

$sql_products = "SELECT COUNT(*) as total_products FROM products";
$total_products = $conn->query($sql_products)->fetch_assoc()['total_products'];

// In dashboard.php, replace the revenue query with:
$sql_revenue = "SELECT SUM(total_amount) as total_revenue FROM orders WHERE payment_status IN ('paid', 'completed')";
$total_revenue = $conn->query($sql_revenue)->fetch_assoc()['total_revenue'] ?? 0;
// Recent orders
$sql_recent_orders = "SELECT o.*, u.name as customer_name FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5";
$recent_orders = $conn->query($sql_recent_orders);

// Low stock
$sql_low_stock = "SELECT * FROM products WHERE stock_quantity < 10 ORDER BY stock_quantity ASC LIMIT 5";
$low_stock_products = $conn->query($sql_low_stock);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Sweet Scoops</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container-fluid p-0">
    <?php include 'admin_navbar.php'; ?>

    <main class="container py-4">
        <h1 class="mb-4 fw-bold">Admin Dashboard</h1>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card shadow-sm text-center p-3">
                    <i class="fas fa-shopping-cart fa-2x text-primary mb-2"></i>
                    <h3><?= $total_orders; ?></h3>
                    <p class="text-muted">Total Orders</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm text-center p-3">
                    <i class="fas fa-users fa-2x text-success mb-2"></i>
                    <h3><?= $total_customers; ?></h3>
                    <p class="text-muted">Total Customers</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm text-center p-3">
                    <i class="fas fa-ice-cream fa-2x text-warning mb-2"></i>
                    <h3><?= $total_products; ?></h3>
                    <p class="text-muted">Total Products</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm text-center p-3">
                    <i class="fas fa-dollar-sign fa-2x text-danger mb-2"></i>
                    <h3>$<?= number_format($total_revenue, 2); ?></h3>
                    <p class="text-muted">Total Revenue</p>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="mb-5">
            <h2 class="mb-3">Recent Orders</h2>
            <div class="table-responsive shadow-sm">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($order = $recent_orders->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= $order['id']; ?></td>
                            <td><?= $order['customer_name'] ?? 'Guest'; ?></td>
                            <td>$<?= number_format($order['total_amount'], 2); ?></td>
                            <td>
                                <span class="badge bg-<?= $order['status'] === 'completed' ? 'success' : ($order['status'] === 'pending' ? 'warning' : 'secondary'); ?>">
                                    <?= ucfirst($order['status']); ?>
                                </span>
                            </td>
                            <td><?= date('M j, Y', strtotime($order['created_at'])); ?></td>
                            <td>
                                <a href="manage_orders.php?action=view&id=<?= $order['id']; ?>" class="btn btn-sm btn-info">View</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Low Stock -->
        <div>
            <h2 class="mb-3">Low Stock Alert</h2>
            <?php if ($low_stock_products->num_rows > 0): ?>
                <div class="table-responsive shadow-sm">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-danger">
                            <tr>
                                <th>Product</th>
                                <th>Stock Quantity</th>
                                <th>Price</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php while ($product = $low_stock_products->fetch_assoc()): ?>
                            <tr>
                                <td><?= $product['name']; ?></td>
                                <td><span class="badge bg-danger"><?= $product['stock_quantity']; ?> left</span></td>
                                <td>$<?= number_format($product['price'], 2); ?></td>
                                <td>
                                    <a href="manage_inventory.php?action=edit&id=<?= $product['id']; ?>" class="btn btn-sm btn-warning">Restock</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-success fw-semibold">All products have sufficient stock.</p>
            <?php endif; ?>
        </div>
    </main>
</div>
<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
