<?php
session_start();
require_once 'includes/db_connect.php';
require_once 'includes/header.php';
require_once 'includes/navbar.php';

// Handle Add to Cart requests
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    
    // Fetch product details from database
    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    
    if ($product) {
        // Initialize cart if not exists
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        
        // Check if product already in cart
        if (isset($_SESSION['cart'][$product_id])) {
            // Increment quantity
            $_SESSION['cart'][$product_id]['quantity'] += 1;
        } else {
            // Add new product to cart
            $_SESSION['cart'][$product_id] = [
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => 1
            ];
        }
        
        // Set success message
        $_SESSION['cart_message'] = [
            'type' => 'success',
            'text' => $product['name'] . ' added to cart!'
        ];
    }
    
    // Redirect back to prevent form resubmission
    header("Location: index.php#menu");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sweet Scoops Ice Cream Parlour</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Base */
        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
        }

        /* Hero Section */
        .hero {
             background-image: url('ice.jpeg'); 
            display: flex;
            justify-content: center;
            align-items: center;
            height: 80vh;
            position: relative;
            overflow: hidden;
            text-align: center;
        }

        .hero h1 {
            font-size: 3rem;
            color: #ff6b6b;
            margin-bottom: 20px;
            animation: fadeInDown 1s ease forwards;
        }

        .hero p {
            font-size: 1.2rem;
            color: #000000ff;
            margin-bottom: 30px;
            animation: fadeInUp 1s ease forwards;
        }

        .btn-primary {
            background-color: #ff6b6b;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            cursor: pointer;
            animation: fadeIn 1s ease forwards;
            transition: transform 0.3s;
        }

        .btn-primary:hover {
            transform: scale(1.05);
            background-color: #ff4757;
        }

        /* Floating Ice Creams */
        .ice-cream-float {
            position: absolute;
            width: 50px;
            height: 50px;
            background-image: url('https://png.pngtree.com/png-clipart/20250213/original/pngtree-ice-cream-cone-desert-realistic-detailed-3d-with-shinny-look-in-png-image_20426392.png'); /* small ice cream icon */
            background-size: contain;
            background-repeat: no-repeat;
            animation: floatIceCream 6s ease-in-out infinite;
        }

        /* Keyframes */
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes floatIceCream {
            0% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(10deg); }
            100% { transform: translateY(0) rotate(0deg); }
        }

        /* Featured Products */
        .featured-products {
            padding: 60px 20px;
            background: #fff3f3;
        }

        .featured-products h2 {
            text-align: center;
            color: #ff6b6b;
            margin-bottom: 40px;
            font-size: 2.2rem;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 30px;
        }

        .product-card {
            background: #fff;
            padding: 20px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        .product-card img {
            max-width: 100%;
            border-radius: 15px;
            margin-bottom: 15px;
        }

        .product-card h3 {
            color: #ff6b6b;
            margin-bottom: 10px;
        }

        .product-card .price {
            font-weight: bold;
            color: #ff4757;
            margin-bottom: 15px;
        }

        .btn-secondary {
            background-color: #ffe66d;
            color: #ff6b6b;
            padding: 10px 20px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-secondary:hover {
            background-color: #ffd93d;
        }

        /* About & Testimonials */
        .about-preview, .testimonials {
            padding: 60px 20px;
            text-align: center;
        }

        .about-preview h2, .testimonials h2 {
            color: #ff6b6b;
            margin-bottom: 25px;
        }

        .testimonial-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .testimonial {
            background: #fff;
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .testimonial p {
            font-style: italic;
            margin-bottom: 15px;
        }

        .testimonial span {
            font-weight: bold;
            color: #ff6b6b;
        }
    </style>
</head>
<body>
    <!-- Floating ice cream icons -->
    <div class="ice-cream-float" style="top: 20%; left: 10%; animation-delay: 0s;"></div>
    <div class="ice-cream-float" style="top: 50%; left: 80%; animation-delay: 2s;"></div>
    <div class="ice-cream-float" style="top: 70%; left: 30%; animation-delay: 4s;"></div>

    <!-- Display cart messages if any -->
    <?php if (isset($_SESSION['cart_message'])): ?>
    <div class="alert alert-<?php echo $_SESSION['cart_message']['type']; ?>" style="position: fixed; top: 80px; right: 20px; z-index: 1000;">
        <?php echo $_SESSION['cart_message']['text']; ?>
    </div>
    <?php unset($_SESSION['cart_message']); ?>
    <?php endif; ?>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Welcome to Sweet Scoops</h1>
            <p>Discover our delicious handcrafted ice creams made with love</p>
            <a href="menu.php" class="btn btn-primary">View Our Menu</a>
        </div>
    </section>

    <!-- Featured Products -->
    <section id="menu" class="featured-products">
        <div class="container">
            <h2>Our Signature Flavors</h2>
            <div class="product-grid">
                <?php
                // Fetch featured products from database
                $sql = "SELECT * FROM products WHERE featured = 1 LIMIT 4";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo '<div class="product-card">';
                        echo '<img src="assets/images/products/' . $row['image'] . '" alt="' . $row['name'] . '">';
                        echo '<h3>' . $row['name'] . '</h3>';
                        echo '<p>' . $row['description'] . '</p>';
                        echo '<p class="price">$' . $row['price'] . '</p>';
                        echo '<form method="POST" style="margin:0;">';
                        echo '<input type="hidden" name="product_id" value="' . $row['id'] . '">';
                        echo '<button type="submit" name="add_to_cart" class="btn btn-secondary">Add to Cart</button>';
                        echo '</form>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>No featured products found.</p>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- About Preview -->
    <section class="about-preview">
        <div class="container">
            <h2>Our Story</h2>
            <p>Since 1995, Sweet Scoops has been serving premium ice cream made from locally sourced ingredients. Family owned and operated, we take pride in creating unique flavors that keep our customers coming back for more.</p>
            <a href="about.php" class="btn btn-secondary">Learn More</a>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials">
        <div class="container">
            <h2>What Our Customers Say</h2>
            <div class="testimonial-grid">
                <div class="testimonial">
                    <p>"The best ice cream I've ever had! The salted caramel is to die for."</p>
                    <span>- Sarah M.</span>
                </div>
                <div class="testimonial">
                    <p>"Friendly service and amazing flavors. My kids love the bubblegum ice cream!"</p>
                    <span>- John D.</span>
                </div>
                <div class="testimonial">
                    <p>"Perfect place to cool down on a hot summer day. Highly recommend!"</p>
                    <span>- Lisa T.</span>
                </div>
            </div>
        </div>
    </section>

    <?php require_once 'includes/footer.php'; ?>
    
    <script src="assets/js/main.js"></script>
    <script src="assets/js/validation.js"></script>
</body>
</html>
