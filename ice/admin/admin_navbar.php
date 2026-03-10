<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<header class="admin-header">
  <div class="header-left">
    <h1 class="brand">🍦 Sweet Scoops</h1>
  </div>

  <nav class="header-nav">
    <ul>
      <li><a href="dashboard.php" class="<?php echo $current_page == 'dashboard.php' ? 'active' : ''; ?>">Dashboard</a></li>
      <li><a href="manage_orders.php" class="<?php echo $current_page == 'manage_orders.php' ? 'active' : ''; ?>">Orders</a></li>
      <li><a href="manage_inventory.php" class="<?php echo $current_page == 'manage_inventory.php' ? 'active' : ''; ?>">Inventory </a></li>
      <li><a href="manage_customers.php" class="<?php echo $current_page == 'manage_customers.php' ? 'active' : ''; ?>">Customers</a></li>
      <li><a href="reports.php" class="<?php echo $current_page == 'reports.php' ? 'active' : ''; ?>">Reports</a></li>
     
  </nav>

  <div class="header-right">
    <a href="../index.php" target="_blank" class="btn">View Store</a>
    <a href="../logout.php" class="btn logout">Logout</a>
  </div>
</header>

<style>
.admin-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: linear-gradient(90deg, #ff6b81, #ff92a8);
  color: #fff;
  padding: 12px 30px;
  font-family: 'Poppins', Arial, sans-serif;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.brand {
  font-size: 1.6rem;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 8px;
}
.header-nav ul {
  list-style: none;
  display: flex;
  gap: 25px;
  margin: 0;
  padding: 0;
}
.header-nav a {
  color: #fff;
  text-decoration: none;
  font-size: 1rem;
  font-weight: 500;
  position: relative;
  transition: color 0.3s ease;
}
.header-nav a:hover {
  color: #ffe5ec;
}
.header-nav a.active {
  border-bottom: 2px solid #fff;
}
.badge {
  background: #fff;
  color: #ff6b81;
  padding: 2px 8px;
  border-radius: 50px;
  font-size: 0.8rem;
  margin-left: 5px;
  font-weight: 600;
}
.badge.warning { background: #ffd166; color: #333; }
.badge.success { background: #06d6a0; color: #fff; }
.header-right .btn {
  background: #fff;
  color: #ff6b81;
  padding: 6px 12px;
  margin-left: 10px;
  border-radius: 25px;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.3s ease;
}
.header-right .btn:hover {
  background: #ffe5ec;
}
.header-right .btn.logout {
  background: #ef476f;
  color: #fff;
}
.header-right .btn.logout:hover {
  background: #d43f5c;
}
</style>
