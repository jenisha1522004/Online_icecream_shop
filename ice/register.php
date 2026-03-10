<?php
session_start();
require_once 'includes/db_connect.php';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validate inputs
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required.";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }
    
    if (empty($password) || strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }
    
    // Check if email already exists
    $sql = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $errors[] = "Email already registered.";
    }
    
    // If no errors, create user
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'customer')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $name, $email, $hashed_password);
        
        if ($stmt->execute()) {
            $success = "Account created successfully. You can now login.";
        } else {
            $errors[] = "Error creating account: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'includes/header.php'; ?>
    <title>Register - Sweet Scoops</title>
    <style>
        /* Base & body */
        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(to bottom, #fceabb, #f8b500);
            min-height: 100vh;
        }

        /* Navbar placeholder */
        nav {
            background-color: #fff3f3;
            padding: 15px 30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        /* Auth section */
        .auth-section {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 60px 20px;
        }

        .auth-form {
            background: #fff;
            padding: 40px 30px;
            border-radius: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            max-width: 450px;
            width: 100%;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        /* Decorative circles for ice cream effect */
        .auth-form::before, .auth-form::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            opacity: 0.3;
        }
        .auth-form::before {
            width: 150px;
            height: 150px;
            background: #ff6b6b;
            top: -50px;
            right: -50px;
        }
        .auth-form::after {
            width: 100px;
            height: 100px;
            background: #ffe66d;
            bottom: -30px;
            left: -30px;
        }

        /* Form heading */
        .auth-form h2 {
            margin-bottom: 25px;
            color: #ff6b6b;
            font-size: 28px;
            font-weight: 600;
        }

        /* Form groups */
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #555;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border-radius: 12px;
            border: 1px solid #ddd;
            font-size: 16px;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #ff6b6b;
            outline: none;
            box-shadow: 0 0 5px rgba(255,107,107,0.3);
        }

        /* Buttons */
        .btn-primary {
            background-color: #ff6b6b;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            width: 100%;
        }

        .btn-primary:hover {
            background-color: #ff4757;
        }

        /* Alerts */
        .alert-error {
            background-color: #ffcccc;
            color: #a70000;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: #ccffcc;
            color: #007a00;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        /* Links */
        .auth-form p {
            margin-top: 15px;
            font-size: 14px;
        }

        .auth-form p a {
            color: #ff6b6b;
            text-decoration: none;
            font-weight: 500;
        }

        .auth-form p a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media(max-width: 500px) {
            .auth-form {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>

    <section class="auth-section">
        <div class="auth-form">
            <h2>🍦 Create an Account 🍦</h2>

            <?php if (!empty($errors)): ?>
                <div class="alert-error">
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo $error; ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($success)): ?>
                <div class="alert-success">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>

                <button type="submit" class="btn-primary">Register</button>
            </form>

            <p>Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
