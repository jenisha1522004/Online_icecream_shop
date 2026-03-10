<?php
session_start();
require_once '../includes/db_connect.php';

// Check admin login
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Handle update customer
$message = '';
$message_type = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_customer'])) {
    $customer_id = $_POST['customer_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $sql = "UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ? AND role = 'customer'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $name, $email, $phone, $customer_id);

    if ($stmt->execute()) {
        $message = "Customer updated successfully!";
        $message_type = "success";
    } else {
        $message = "Error updating customer: " . $conn->error;
        $message_type = "danger";
    }
}

// Search customers
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$sql = "SELECT * FROM users WHERE role = 'customer'";
$params = [];
$types = '';
if ($search_query) {
    $sql .= " AND (name LIKE ? OR email LIKE ? OR phone LIKE ?)";
    $search_param = "%$search_query%";
    $params = [$search_param, $search_param, $search_param];
    $types = 'sss';
}
$sql .= " ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$customers = $stmt->get_result();

// View customer details
$customer_details = null;
$customer_orders = null;
if (isset($_GET['action'], $_GET['id']) && $_GET['action'] === 'view') {
    $customer_id = (int)$_GET['id'];
    $sql = "SELECT * FROM users WHERE id = ? AND role = 'customer'";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $customer_details = $stmt->get_result()->fetch_assoc();

    $sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $customer_id);
    $stmt->execute();
    $customer_orders = $stmt->get_result();
}
?>
 <?php include 'admin_navbar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers - Sweet Scoops</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="container-fluid p-0">
   
    <main class="p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-primary"><i class="fa-solid fa-users"></i> Manage Customers</h1>
        </div>

        <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?>"> <?php echo $message; ?> </div>
        <?php endif; ?>

        <?php if (isset($_GET['action']) && $_GET['action'] === 'view' && $customer_details): ?>
        <div class="card shadow-sm mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Customer: <?php echo htmlspecialchars($customer_details['name']); ?></h5>
                <a href="manage_customers.php" class="btn btn-sm btn-secondary"><i class="fa-solid fa-arrow-left"></i> Back</a>
            </div>
            <div class="card-body row">
                <div class="col-md-6">
                    <form method="POST">
                        <input type="hidden" name="customer_id" value="<?php echo $customer_details['id']; ?>">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="name" value="<?php echo htmlspecialchars($customer_details['name']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($customer_details['email']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="tel" class="form-control" name="phone" value="<?php echo htmlspecialchars($customer_details['phone'] ?? ''); ?>">
                        </div>
                        <button type="submit" name="update_customer" class="btn btn-primary"><i class="fa-solid fa-save"></i> Update</button>
                    </form>
                </div>
                <div class="col-md-6">
                    <h6>Order History</h6>
                    <?php if ($customer_orders && $customer_orders->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Payment</th>
                                    <th>Date</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($order = $customer_orders->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                    <td><span class="badge bg-info"><?php echo ucfirst($order['status']); ?></span></td>
                                    <td><span class="badge bg-secondary"><?php echo ucfirst($order['payment_status']); ?></span></td>
                                    <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                                    <td><a href="manage_orders.php?action=view&id=<?php echo $order['id']; ?>" class="btn btn-sm btn-outline-primary">View</a></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <p>No orders yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">All Customers</h5>
                <form class="d-flex" method="GET">
                    <input type="text" class="form-control me-2" name="search" placeholder="Search..." value="<?php echo htmlspecialchars($search_query); ?>">
                    <button class="btn btn-primary" type="submit"><i class="fa-solid fa-search"></i></button>
                    <a href="manage_customers.php" class="btn btn-secondary ms-2">Clear</a>
                </form>
            </div>
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Joined</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($customer = $customers->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($customer['name']); ?></td>
                            <td><?php echo htmlspecialchars($customer['email']); ?></td>
                            <td><?php echo htmlspecialchars($customer['phone'] ?? 'N/A'); ?></td>
                            <td><?php echo date('M j, Y', strtotime($customer['created_at'])); ?></td>
                            <td><a href="manage_customers.php?action=view&id=<?php echo $customer['id']; ?>" class="btn btn-sm btn-info">View</a></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </main>
</div>
<?php include '../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
