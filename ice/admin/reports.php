<?php
session_start();
require_once '../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$end_date = date('Y-m-d');
$start_date = date('Y-m-d', strtotime('-30 days'));

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (!empty($_GET['start_date'])) {
        $start_date = $_GET['start_date'];
    }
    if (!empty($_GET['end_date'])) {
        $end_date = $_GET['end_date'];
    }
}

$sql_sales = "SELECT DATE(created_at) as order_date, COUNT(*) as order_count, SUM(total_amount) as total_sales, AVG(total_amount) as avg_order_value FROM orders WHERE created_at BETWEEN ? AND ? + INTERVAL 1 DAY AND payment_status = 'paid' GROUP BY DATE(created_at) ORDER BY order_date DESC";
$stmt_sales = $conn->prepare($sql_sales);
$stmt_sales->bind_param("ss", $start_date, $end_date);
$stmt_sales->execute();
$sales_data = $stmt_sales->get_result();

$sql_products = "SELECT p.name, SUM(oi.quantity) as total_quantity, SUM(oi.quantity * oi.price) as total_revenue FROM order_items oi JOIN products p ON oi.product_id = p.id JOIN orders o ON oi.order_id = o.id WHERE o.created_at BETWEEN ? AND ? + INTERVAL 1 DAY AND o.payment_status = 'paid' GROUP BY p.id ORDER BY total_revenue DESC LIMIT 10";
$stmt_products = $conn->prepare($sql_products);
$stmt_products->bind_param("ss", $start_date, $end_date);
$stmt_products->execute();
$top_products = $stmt_products->get_result();

$sql_customers = "SELECT COUNT(DISTINCT user_id) as total_customers, COUNT(*) as total_orders, AVG(total_amount) as avg_order_value, SUM(total_amount) as total_revenue FROM orders WHERE created_at BETWEEN ? AND ? + INTERVAL 1 DAY AND payment_status = 'paid'";
$stmt_customers = $conn->prepare($sql_customers);
$stmt_customers->bind_param("ss", $start_date, $end_date);
$stmt_customers->execute();
$customer_stats = $stmt_customers->get_result()->fetch_assoc();

$prev_start = date('Y-m-d', strtotime($start_date . ' -1 month'));
$prev_end = date('Y-m-d', strtotime($end_date . ' -1 month'));

$sql_prev = "SELECT SUM(total_amount) as total_revenue, COUNT(*) as order_count FROM orders WHERE created_at BETWEEN ? AND ? + INTERVAL 1 DAY AND payment_status = 'paid'";
$stmt_prev = $conn->prepare($sql_prev);
$stmt_prev->bind_param("ss", $prev_start, $prev_end);
$stmt_prev->execute();
$prev_stats = $stmt_prev->get_result()->fetch_assoc();

$revenue_growth = $prev_stats['total_revenue'] > 0 ? (($customer_stats['total_revenue'] - $prev_stats['total_revenue']) / $prev_stats['total_revenue']) * 100 : 0;
$orders_growth = $prev_stats['order_count'] > 0 ? (($customer_stats['total_orders'] - $prev_stats['order_count']) / $prev_stats['order_count']) * 100 : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Sweet Scoops</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container-fluid">
        <?php include 'admin_navbar.php'; ?>
        <main class="mt-4">
            <h1 class="mb-4">Sales Reports</h1>

            <div class="card mb-4 p-3">
                <h2>Date Range</h2>
                <form method="GET" class="row g-3">
                    <div class="col-md-4">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="<?php echo $start_date; ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="<?php echo $end_date; ?>" required>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">Generate Report</button>
                    </div>
                </form>
            </div>

            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card text-center p-3">
                        <h3>$<?php echo number_format($customer_stats['total_revenue'], 2); ?></h3>
                        <p>Total Revenue</p>
                        <span class="<?php echo $revenue_growth >= 0 ? 'text-success' : 'text-danger'; ?>">
                            <?php echo $revenue_growth >= 0 ? '↑' : '↓'; ?><?php echo number_format(abs($revenue_growth), 1); ?>%
                        </span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center p-3">
                        <h3><?php echo $customer_stats['total_orders']; ?></h3>
                        <p>Total Orders</p>
                        <span class="<?php echo $orders_growth >= 0 ? 'text-success' : 'text-danger'; ?>">
                            <?php echo $orders_growth >= 0 ? '↑' : '↓'; ?><?php echo number_format(abs($orders_growth), 1); ?>%
                        </span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center p-3">
                        <h3><?php echo $customer_stats['total_customers']; ?></h3>
                        <p>Unique Customers</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card text-center p-3">
                        <h3>$<?php echo number_format($customer_stats['avg_order_value'], 2); ?></h3>
                        <p>Avg Order Value</p>
                    </div>
                </div>
            </div>

            <div class="card mb-4 p-3">
                <h2>Sales Trend</h2>
                <canvas id="salesChart" height="100"></canvas>
            </div>

            <div class="card mb-4 p-3">
                <h2>Top Selling Products</h2>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity Sold</th>
                                <th>Revenue</th>
                                <th>% of Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($product = $top_products->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $product['name']; ?></td>
                                <td><?php echo $product['total_quantity']; ?></td>
                                <td>$<?php echo number_format($product['total_revenue'], 2); ?></td>
                                <td><?php echo number_format(($customer_stats['total_revenue'] > 0 ? $product['total_revenue'] / $customer_stats['total_revenue'] * 100 : 0), 1); ?>%</td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card p-3">
                <h2>Export Reports</h2>
                <button class="btn btn-outline-primary me-2"><i class="fas fa-file-csv"></i> Sales CSV</button>
                <button class="btn btn-outline-danger me-2"><i class="fas fa-file-pdf"></i> Sales PDF</button>
                <button class="btn btn-outline-success"><i class="fas fa-file-excel"></i> Products Excel</button>
            </div>
        </main>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('salesChart');
        if (!ctx) return;
        const data = [
            <?php $sales_data->data_seek(0); while ($row = $sales_data->fetch_assoc()) { echo "{date: '".$row['order_date']."', sales: ".$row['total_sales'].", orders: ".$row['order_count']."},"; } ?>
        ].reverse();
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.map(d => d.date),
                datasets: [
                    {label: 'Sales ($)', data: data.map(d => d.sales), borderColor: '#3498db', fill: true},
                    {label: 'Orders', data: data.map(d => d.orders), borderColor: '#2ecc71', fill: true}
                ]
            },
            options: {responsive: true, interaction: {mode: 'index', intersect: false}}
        });
    });
    </script>
</body>
</html>
