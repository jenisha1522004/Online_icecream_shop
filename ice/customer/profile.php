<?php
session_start();
require_once '../includes/db_connect.php';
require_once 'header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Get user details
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Handle profile update
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    $errors = [];
    
    // Validate required fields
    if (empty($name)) {
        $errors[] = "Name is required.";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }
    
    // Check if email already exists (excluding current user)
    $sql_check = "SELECT id FROM users WHERE email = ? AND id != ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("si", $email, $user_id);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();
    
    if ($result_check->num_rows > 0) {
        $errors[] = "Email already registered by another user.";
    }
    
    // Password change validation
    if (!empty($new_password)) {
        if (empty($current_password)) {
            $errors[] = "Current password is required to set a new password.";
        } elseif (!password_verify($current_password, $user['password'])) {
            $errors[] = "Current password is incorrect.";
        } elseif (strlen($new_password) < 6) {
            $errors[] = "New password must be at least 6 characters.";
        } elseif ($new_password !== $confirm_password) {
            $errors[] = "New passwords do not match.";
        }
    }
    
    if (empty($errors)) {
        if (!empty($new_password)) {
            // Update with new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET name = ?, email = ?, phone = ?, password = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssi", $name, $email, $phone, $hashed_password, $user_id);
        } else {
            // Update without changing password
            $sql = "UPDATE users SET name = ?, email = ?, phone = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $name, $email, $phone, $user_id);
        }
        
        if ($stmt->execute()) {
            // Update session with new name
            $_SESSION['user_name'] = $name;
            
            $message = "Profile updated successfully!";
            $message_type = "success";
            
            // Refresh user data
            $sql = "SELECT * FROM users WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
        } else {
            $message = "Error updating profile: " . $conn->error;
            $message_type = "error";
        }
    } else {
        $message = implode("<br>", $errors);
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'header.php'; ?>
    <title>My Profile - Sweet Scoops</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <section class="page-header">
        <div class="container">
            <h1>My Profile</h1>
            <p>Manage your account information and preferences</p>
        </div>
    </section>
    
    <section class="profile-section">
        <div class="container">
            <div class="profile-content">
                <?php if ($message): ?>
                <div class="alert alert-<?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
                <?php endif; ?>
                
                <div class="profile-card">
                    <h2>Personal Information</h2>
                    
                    <form method="POST" class="profile-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                        </div>
                        
                        <h3>Change Password</h3>
                        <p class="form-note">Leave these fields blank if you don't want to change your password.</p>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="current_password">Current Password</label>
                                <input type="password" id="current_password" name="current_password">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="new_password">New Password</label>
                                <input type="password" id="new_password" name="new_password">
                            </div>
                            
                            <div class="form-group">
                                <label for="confirm_password">Confirm New Password</label>
                                <input type="password" id="confirm_password" name="confirm_password">
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Update Profile</button>
                        </div>
                    </form>
                </div>
                
                <div class="profile-stats">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="stat-info">
                            <h3>
                                <?php
                                $sql_orders = "SELECT COUNT(*) as order_count FROM orders WHERE user_id = ?";
                                $stmt_orders = $conn->prepare($sql_orders);
                                $stmt_orders->bind_param("i", $user_id);
                                $stmt_orders->execute();
                                $order_count = $stmt_orders->get_result()->fetch_assoc()['order_count'];
                                echo $order_count;
                                ?>
                            </h3>
                            <p>Total Orders</p>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <div class="stat-info">
                            <h3>
                                <?php
                                $join_date = date('M j, Y', strtotime($user['created_at']));
                                echo $join_date;
                                ?>
                            </h3>
                            <p>Member Since</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <?php include '../includes/footer.php'; ?>
    
    <script src="../assets/js/validation.js"></script>
</body>
</html>
<style>/* Base setup */
body {
  font-family: 'Poppins', Arial, sans-serif;
  background: #f9f9fb;
  margin: 0;
  color: #333;
}

.page-header {
  background: linear-gradient(90deg, #ff6b81, #ff92a8);
  color: #fff;
  padding: 40px 0;
  text-align: center;
}
.page-header h1 {
  font-size: 2rem;
  margin-bottom: 10px;
}
.page-header p {
  font-size: 1rem;
  opacity: 0.9;
}

/* Profile section */
.profile-section {
  padding: 50px 20px;
}
.profile-content {
  max-width: 900px;
  margin: 0 auto;
}

/* Alerts */
.alert {
  padding: 12px 18px;
  border-radius: 8px;
  margin-bottom: 25px;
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

/* Profile card */
.profile-card {
  background: #fff;
  border-radius: 12px;
  padding: 25px 30px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.08);
  margin-bottom: 40px;
}
.profile-card h2 {
  margin-bottom: 20px;
  color: #ff6b81;
}

/* Form styles */
.profile-form .form-row {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
}
.profile-form .form-group {
  flex: 1;
  min-width: 220px;
}
.profile-form label {
  display: block;
  margin-bottom: 6px;
  font-weight: 500;
  color: #444;
}
.profile-form input {
  width: 100%;
  padding: 10px 12px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 0.95rem;
}
.profile-form input:focus {
  border-color: #ff6b81;
  outline: none;
}
.form-note {
  font-size: 0.85rem;
  color: #777;
  margin-bottom: 15px;
}

/* Buttons */
.btn {
  padding: 10px 18px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  transition: background 0.25s ease, transform 0.2s ease;
  display: inline-block;
  cursor: pointer;
}
.btn-primary {
  background: #ff6b81;
  color: #fff;
  border: none;
}
.btn-primary:hover {
  background: #e65570;
  transform: translateY(-1px);
}

/* Profile stats */
.profile-stats {
  display: flex;
  gap: 25px;
  flex-wrap: wrap;
  justify-content: center;
}
.stat-card {
  background: #fff;
  flex: 1;
  min-width: 250px;
  display: flex;
  align-items: center;
  gap: 15px;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}
.stat-icon {
  background: #ffe5ec;
  color: #ff6b81;
  font-size: 1.8rem;
  border-radius: 50%;
  padding: 14px;
}
.stat-info h3 {
  margin: 0;
  font-size: 1.3rem;
  color: #333;
}
.stat-info p {
  margin: 4px 0 0;
  font-size: 0.9rem;
  color: #777;
}

/* Responsive */
@media (max-width: 768px) {
  .profile-form .form-row {
    flex-direction: column;
  }
  .profile-stats {
    flex-direction: column;
  }
}
</style>