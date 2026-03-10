<?php
session_start();
require_once 'includes/db_connect.php';
require_once 'includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    // Validate inputs
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required.";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }
    
    if (empty($subject)) {
        $errors[] = "Subject is required.";
    }
    
    if (empty($message)) {
        $errors[] = "Message is required.";
    }
    
    // If no errors, save to database
    if (empty($errors)) {
        $sql = "INSERT INTO contacts (name, email, subject, message) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $email, $subject, $message);
        
        if ($stmt->execute()) {
            $success = "Thank you for your message. We'll get back to you soon!";
            
            // Clear form fields
            $name = $email = $subject = $message = '';
        } else {
            $errors[] = "Error sending message: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - Sweet Scoops</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body, html { margin:0; padding:0; font-family: 'Poppins', sans-serif; background:#fff8f5; color:#2c3e50; }
.page-header { background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%); color:white; text-align:center; padding:6rem 2rem; }
.page-header h1 { font-size:3rem; margin-bottom:1rem; animation: fadeInDown 1s ease forwards; }
.page-header p { font-size:1.2rem; animation: fadeInUp 1s ease forwards; }
@keyframes fadeInDown { from {opacity:0; transform: translateY(-50px);} to {opacity:1; transform: translateY(0);} }
@keyframes fadeInUp { from {opacity:0; transform: translateY(50px);} to {opacity:1; transform: translateY(0);} }

.contact-content { padding:4rem 2rem; max-width:1200px; margin:0 auto; display:grid; grid-template-columns:1fr 1fr; gap:3rem; }
.contact-info, .contact-form { background:white; padding:2rem; border-radius:20px; box-shadow:0 10px 25px rgba(0,0,0,0.1); transition: transform 0.3s ease; }
.contact-info:hover, .contact-form:hover { transform: translateY(-5px); }

.contact-info h2, .contact-form h2 { margin-bottom:2rem; }
.contact-item { display:flex; gap:1rem; margin-bottom:1.5rem; }
.contact-item i { font-size:1.8rem; color:#ff6b6b; flex-shrink:0; }
.contact-item h3 { margin:0; font-size:1.1rem; }
.contact-item p { margin:0; color:#7f8c8d; }

.contact-form form { display:flex; flex-direction:column; gap:1.5rem; }
.form-group { display:flex; flex-direction:column; }
.form-group label { font-weight:600; margin-bottom:0.5rem; }
.form-group input, .form-group textarea { padding:0.8rem 1rem; border-radius:10px; border:2px solid #ecf0f1; font-size:1rem; transition: border 0.3s ease; }
.form-group input:focus, .form-group textarea:focus { border-color:#ff6b6b; outline:none; }
.btn-primary { background:#ff6b6b; color:white; padding:0.8rem 2rem; border:none; border-radius:10px; font-weight:600; cursor:pointer; transition: background 0.3s ease; }
.btn-primary:hover { background:#ee5a52; }

.map-section { padding:4rem 2rem; text-align:center; }
.map-section h2 { margin-bottom:2rem; font-size:2rem; }
.map-section iframe { border-radius:15px; box-shadow:0 5px 25px rgba(0,0,0,0.1); }

.alert { padding:1rem 1.5rem; border-radius:10px; margin-bottom:1.5rem; animation: fadeIn 0.5s ease; }
.alert-success { background:#27ae60; color:white; }
.alert-error { background:#e74c3c; color:white; }
@keyframes fadeIn { from {opacity:0;} to {opacity:1;} }

@media(max-width:1024px){ .contact-content { grid-template-columns:1fr; } }
</style>
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Contact Us</h1>
        <p>We'd love to hear from you! Get in touch with any questions or feedback.</p>
    </div>
</section>

<!-- Contact Content -->
<section class="contact-content">
    <!-- Contact Info -->
    <div class="contact-info">
        <h2>Get In Touch</h2>
        <div class="contact-item">
            <i class="fas fa-map-marker-alt"></i>
            <div>
                <h3>Address</h3>
                <p>123 Ice Cream Street, Sweet City, SC 12345</p>
            </div>
        </div>
        <div class="contact-item">
            <i class="fas fa-phone"></i>
            <div>
                <h3>Phone</h3>
                <p>(555) 123-4567</p>
            </div>
        </div>
        <div class="contact-item">
            <i class="fas fa-envelope"></i>
            <div>
                <h3>Email</h3>
                <p>info@sweetscoops.com</p>
            </div>
        </div>
        <div class="contact-item">
            <i class="fas fa-clock"></i>
            <div>
                <h3>Hours</h3>
                <p>Mon-Fri: 11am-9pm</p>
                <p>Sat-Sun: 12pm-10pm</p>
            </div>
        </div>
    </div>

    <!-- Contact Form -->
    <div class="contact-form">
        <h2>Send Us a Message</h2>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <p><?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (isset($success)): ?>
        <div class="alert alert-success">
            <?php echo $success; ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="name">Your Name</label>
                <input type="text" id="name" name="name" value="<?php echo isset($name)?$name:'';?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" value="<?php echo isset($email)?$email:'';?>" required>
            </div>
            <div class="form-group">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" value="<?php echo isset($subject)?$subject:'';?>" required>
            </div>
            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" required><?php echo isset($message)?$message:'';?></textarea>
            </div>
            <button type="submit" class="btn-primary">Send Message</button>
        </form>
    </div>
</section>

<!-- Map Section -->
<section class="map-section">
    <h2>Find Us</h2>
    <iframe src="https://www.google.com/maps/embed?pb=!1m18..." width="100%" height="400" allowfullscreen="" loading="lazy"></iframe>
</section>

<?php include 'includes/footer.php'; ?>

</body>
</html>
