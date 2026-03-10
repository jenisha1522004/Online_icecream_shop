<?php
session_start();
require_once 'includes/db_connect.php';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Validate user credentials
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            
            // Redirect based on role
            if ($user['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No account found with that email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'includes/header.php'; ?>
    <title>Login - Sweet Scoops</title>
    <style>
        /* Reset and base */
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

        /* Auth section styling */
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
            max-width: 400px;
            width: 100%;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        /* Ice cream decoration circles */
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

        .auth-form h2 {
            margin-bottom: 25px;
            color: #ff6b6b;
            font-size: 28px;
            font-weight: 600;
        }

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

        .alert-error {
            background-color: #ffcccc;
            color: #a70000;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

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
            <h2>🍦 Sweet Scoops Login 🍦</h2>

            <?php if (isset($error)): ?>
                <div class="alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn-primary">Login</button>
            </form>

            <p>Don't have an account? <a href="register.php">Register here</a></p>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
