
<?php
session_start();
require_once 'includes/db_connect.php';
require_once 'includes/header.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Check if order_id is provided
if (!isset($_GET['order_id'])) {
    header("Location: orders.php");
    exit();
}

$order_id = intval($_GET['order_id']);
$user_id = $_SESSION['user_id'];

// Verify that the order belongs to the user
$sql = "SELECT * FROM orders WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $order_id, $user_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    header("Location: orders.php");
    exit();
}

// Check if order is completed
if ($order['status'] !== 'completed') {
    header("Location: orders.php");
    exit();
}

// Check if feedback already submitted for this order
$sql_check = "SELECT * FROM feedback WHERE order_id = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("i", $order_id);
$stmt_check->execute();
$existing_feedback = $stmt_check->get_result()->fetch_assoc();

if ($existing_feedback) {
    $feedback_submitted = true;
    $rating = $existing_feedback['rating'];
    $comment = $existing_feedback['comment'];
} else {
    $feedback_submitted = false;
}

// Handle form submission
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !$feedback_submitted) {
    $rating = isset($_POST['rating']) ? intval($_POST['rating']) : 0;
    $comment = trim($_POST['comment']);
    
    // Validate inputs
    if ($rating < 1 || $rating > 5) {
        $errors[] = "Please select a rating between 1 and 5 stars.";
    }
    
    if (empty($comment)) {
        $errors[] = "Please provide your feedback comments.";
    } elseif (strlen($comment) < 10) {
        $errors[] = "Feedback comments must be at least 10 characters long.";
    }
    
    if (empty($errors)) {
        // Insert feedback into database
        $sql_insert = "INSERT INTO feedback (user_id, order_id, rating, comment, created_at) 
                      VALUES (?, ?, ?, ?, NOW())";
        $stmt_insert = $conn->prepare($sql_insert);
        $stmt_insert->bind_param("iiis", $user_id, $order_id, $rating, $comment);
        
        if ($stmt_insert->execute()) {
            $success = true;
            $feedback_submitted = true;
            
            // Update order items to mark feedback as submitted
            $sql_update = "UPDATE order_items SET feedback_submitted = TRUE WHERE order_id = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("i", $order_id);
            $stmt_update->execute();
            
            // Update product ratings (average)
            $sql_avg = "SELECT AVG(rating) as avg_rating FROM feedback 
                       WHERE order_id IN (SELECT id FROM orders WHERE status = 'completed')";
            $result_avg = $conn->query($sql_avg);
            $avg_rating = $result_avg->fetch_assoc()['avg_rating'];
            
            // You could also update individual product ratings here if needed
        } else {
            $errors[] = "Error submitting feedback. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <?php include 'includes/header.php'; ?>
    <title>Feedback - Sweet Scoops</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .feedback-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .feedback-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .feedback-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }
        
        .order-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
        }
        
        .rating-stars {
            display: flex;
            justify-content: center;
            margin: 20px 0;
            direction: rtl;
        }
        
        .rating-stars input {
            display: none;
        }
        
        .rating-stars label {
            cursor: pointer;
            width: 40px;
            height: 40px;
            background: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 24px;
            transition: all 0.3s ease;
            border-radius: 50%;
            margin: 0 5px;
        }
        
        .rating-stars label:hover,
        .rating-stars label:hover ~ label,
        .rating-stars input:checked ~ label {
            background: #ffc107;
        }
        
        .rating-stars input:checked + label {
            background: #ff6b6b;
        }
        
        .star-icon {
            color: inherit;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .form-group textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            resize: vertical;
            min-height: 120px;
            transition: border-color 0.3s ease;
        }
        
        .form-group textarea:focus {
            border-color: #ff6b6b;
            outline: none;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, #ff6b6b 0%, #ff4757 100%);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.3);
        }
        
        .btn-submit:disabled {
            background: #bdc3c7;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        .thank-you-message {
            text-align: center;
            padding: 40px 20px;
        }
        
        .thank-you-icon {
            font-size: 60px;
            color: #27ae60;
            margin-bottom: 20px;
        }
        
        .rating-summary {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 20px 0;
        }
        
        .rating-display {
            font-size: 24px;
            font-weight: bold;
            color: #ff6b6b;
            margin-right: 10px;
        }
        
        .stars-display {
            color: #ffc107;
            font-size: 20px;
        }
        
        .error-message {
            color: #e74c3c;
            background: #ffeaea;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        
        .success-message {
            color: #27ae60;
            background: #eaffea;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        
        @media (max-width: 768px) {
            .feedback-container {
                padding: 15px;
            }
            
            .feedback-card {
                padding: 20px;
            }
            
            .rating-stars label {
                width: 35px;
                height: 35px;
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    
    <section class="page-header">
        <div class="container">
            <h1>Order Feedback</h1>
            <p>Share your experience with us</p>
        </div>
    </section>
    
    <section class="feedback-section">
        <div class="container feedback-container">
            <?php if ($feedback_submitted && !$success): ?>
            <div class="feedback-card">
                <div class="thank-you-message">
                    <div class="thank-you-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2>Feedback Already Submitted</h2>
                    <p>Thank you for your feedback on order #<?php echo $order_id; ?>.</p>
                    
                    <div class="rating-summary">
                        <span class="rating-display"><?php echo $rating; ?>/5</span>
                        <div class="stars-display">
                            <?php
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= $rating) {
                                    echo '<i class="fas fa-star"></i>';
                                } else {
                                    echo '<i class="far fa-star"></i>';
                                }
                            }
                            ?>
                        </div>
                    </div>
                    
                    <div class="feedback-comment">
                        <p>"<?php echo htmlspecialchars($comment); ?>"</p>
                    </div>
                    
                    <a href="orders.php" class="btn-submit" style="text-decoration: none; display: inline-block; margin-top: 20px;">
                        Back to Orders
                    </a>
                </div>
            </div>
            
            <?php elseif ($success): ?>
            <div class="feedback-card">
                <div class="thank-you-message">
                    <div class="thank-you-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2>Thank You for Your Feedback!</h2>
                    <p>We appreciate you taking the time to share your experience with order #<?php echo $order_id; ?>.</p>
                    
                    <div class="rating-summary">
                        <span class="rating-display"><?php echo $rating; ?>/5</span>
                        <div class="stars-display">
                            <?php
                            for ($i = 1; $i <= 5; $i++) {
                                if ($i <= $rating) {
                                    echo '<i class="fas fa-star"></i>';
                                } else {
                                    echo '<i class="far fa-star"></i>';
                                }
                            }
                            ?>
                        </div>
                    </div>
                    
                    <a href="orders.php" class="btn-submit" style="text-decoration: none; display: inline-block; margin-top: 20px;">
                        Back to Orders
                    </a>
                </div>
            </div>
            
            <?php else: ?>
            <div class="feedback-card">
                <div class="order-info">
                    <h3>Order #<?php echo $order_id; ?></h3>
                    <p>Placed on <?php echo date('F j, Y', strtotime($order['created_at'])); ?></p>
                    <p>Total: $<?php echo number_format($order['total_amount'], 2); ?></p>
                </div>
                
                <?php if (!empty($errors)): ?>
                <div class="error-message">
                    <?php foreach ($errors as $error): ?>
                    <p><?php echo $error; ?></p>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" id="feedbackForm">
                    <div class="form-group">
                        <label>How would you rate your experience?</label>
                        <div class="rating-stars">
                            <input type="radio" id="star5" name="rating" value="5">
                            <label for="star5"><i class="fas fa-star star-icon"></i></label>
                            
                            <input type="radio" id="star4" name="rating" value="4">
                            <label for="star4"><i class="fas fa-star star-icon"></i></label>
                            
                            <input type="radio" id="star3" name="rating" value="3">
                            <label for="star3"><i class="fas fa-star star-icon"></i></label>
                            
                            <input type="radio" id="star2" name="rating" value="2">
                            <label for="star2"><i class="fas fa-star star-icon"></i></label>
                            
                            <input type="radio" id="star1" name="rating" value="1">
                            <label for="star1"><i class="fas fa-star star-icon"></i></label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="comment">Your Feedback</label>
                        <textarea id="comment" name="comment" placeholder="Please share your experience with this order. What did you like? How can we improve?" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">Submit Feedback</button>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </section>
    
    <?php include 'includes/footer.php'; ?>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('feedbackForm');
        if (form) {
            form.addEventListener('submit', function(e) {
                const rating = document.querySelector('input[name="rating"]:checked');
                const comment = document.getElementById('comment');
                
                if (!rating) {
                    e.preventDefault();
                    alert('Please select a rating before submitting.');
                    return false;
                }
                
                if (comment.value.trim().length < 10) {
                    e.preventDefault();
                    alert('Please provide more detailed feedback (at least 10 characters).');
                    comment.focus();
                    return false;
                }
            });
        }
        
        // Add hover effect to stars
        const stars = document.querySelectorAll('.rating-stars label');
        stars.forEach(star => {
            star.addEventListener('mouseenter', function() {
                const ratingValue = this.htmlFor.replace('star', '');
                highlightStars(ratingValue);
            });
            
            star.addEventListener('mouseleave', function() {
                const checkedStar = document.querySelector('input[name="rating"]:checked');
                if (checkedStar) {
                    highlightStars(checkedStar.value);
                } else {
                    resetStars();
                }
            });
            
            star.addEventListener('click', function() {
                const ratingValue = this.htmlFor.replace('star', '');
                highlightStars(ratingValue);
            });
        });
        
        function highlightStars(rating) {
            stars.forEach(star => {
                const starValue = star.htmlFor.replace('star', '');
                if (starValue <= rating) {
                    star.style.background = '#ffc107';
                } else {
                    star.style.background = '#e0e0e0';
                }
            });
        }
        
        function resetStars() {
            stars.forEach(star => {
                star.style.background = '#e0e0e0';
            });
        }
    });
    </script>
</body>
</html>
[file content end]