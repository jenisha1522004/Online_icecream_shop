<?php
// Footer component
?>
<style>
/* Footer base */
.footer {
    background: #fff3f3;
    color: #555;
    padding: 40px 20px 30px 20px;
    font-family: 'Poppins', sans-serif;
    position: relative;
}

.footer-container {
    display: flex;
    flex-wrap: wrap;
    gap: 40px;
    max-width: 1200px;
    margin: 0 auto;
    justify-content: space-between;
}

.footer-section h3 {
    color: #ff6b6b;
    margin-bottom: 15px;
    font-size: 20px;
    position: relative;
}

.footer-section h3::after {
    content: '';
    display: block;
    width: 50px;
    height: 3px;
    background: #ff6b6b;
    margin-top: 5px;
    border-radius: 2px;
}

.footer-section p, .footer-section li, .footer-section a {
    font-size: 14px;
    color: #555;
    line-height: 1.6;
}

.footer-section ul {
    list-style: none;
    padding: 0;
}

.footer-section ul li {
    margin-bottom: 10px;
}

.footer-section ul li a {
    text-decoration: none;
    color: #555;
    transition: 0.3s;
}

.footer-section ul li a:hover {
    color: #ff6b6b;
}

.social-links a {
    padding: 11px;
    display: inline-block;
    margin-right: 12px;
    color: #ff6b6b;
    font-size: 18px;
    transition: transform 0.3s, color 0.3s;
}

.social-links a:hover {
    transform: translateY(-5px);
    color: #ff4757;
}

.footer-section {
    flex: 1 1 200px;
}

/* Copyright */
.copyright {
    text-align: center;
    padding-top: 20px;
    border-top: 1px solid #ffd6d6;
    margin-top: 30px;
    font-size: 13px;
    color: #999;
}

/* Responsive */
@media (max-width: 768px) {
    .footer-container {
        flex-direction: column;
        gap: 30px;
    }
}
</style>

<footer class="footer">
    <div class="container footer-container">
        <div class="footer-section">
            <h3>Sweet Scoops</h3>
            <p>We serve the finest ice cream made with locally sourced ingredients and lots of love.</p>
        </div>
        
        <div class="footer-section">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#menu">Menu</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="contact.php">Contact</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h3>Contact Info</h3>
            <p><i class="fas fa-map-marker-alt"></i> 123 Ice Cream Street, Sweet City</p>
            <p><i class="fas fa-phone"></i> (555) 123-4567</p>
            <p><i class="fas fa-envelope"></i> info@sweetscoops.com</p>
        </div>
        
        <div class="footer-section">
            <h3>Follow Us</h3>
            <div class="social-links">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-pinterest"></i></a>
            </div>
        </div>
    </div>
    
    <div class="copyright">
        <p>&copy; <?php echo date('Y'); ?> Sweet Scoops Ice Cream Parlour. All rights reserved.</p>
    </div>
</footer>
