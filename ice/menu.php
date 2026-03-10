<?php
session_start();
require_once 'includes/db_connect.php';
require_once 'includes/header.php';
require_once 'includes/navbar.php';

// Handle Add to Cart requests
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    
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
            $_SESSION['cart'][$product_id]['quantity'] += $quantity;
        } else {
            // Add new product to cart
            $_SESSION['cart'][$product_id] = [
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => $quantity
            ];
        }
        
        // Set success message
        $_SESSION['cart_message'] = [
            'type' => 'success',
            'text' => $product['name'] . ' added to cart!'
        ];
        
        // Redirect to prevent form resubmission
        header("Location: menu.php");
        exit();
    }
}

// Get category filter
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$search_query = isset($_GET['search']) ? $_GET['search'] : '';

// Build SQL query with filters
$sql = "SELECT * FROM products WHERE 1=1";
$params = [];
$types = '';

if ($category_filter && $category_filter !== 'all') {
    $sql .= " AND category = ?";
    $params[] = $category_filter;
    $types .= 's';
}

if ($search_query) {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $search_param = "%$search_query%";
    $params = array_merge($params, [$search_param, $search_param]);
    $types .= 'ss';
}

$sql .= " ORDER BY featured DESC, name ASC";

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result();

// Get all categories for filter
$categories_sql = "SELECT DISTINCT category FROM products WHERE category IS NOT NULL ORDER BY category";
$categories_result = $conn->query($categories_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ice Cream Menu - Sweet Scoops</title>
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/responsive.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    /* Page Base */
    body, html { margin:0; padding:0; font-family: 'Poppins', sans-serif; background: #fff8f5; }

    /* Floating Ice Creams */
    .ice-cream-float {
        position: absolute;
        width: 50px;
        height: 50px;
        background-image: url('assets/images/ice-cream-icon.png');
        background-size: contain;
        background-repeat: no-repeat;
        animation: floatIceCream 6s ease-in-out infinite;
        z-index: 0;
    }
    @keyframes floatIceCream {
        0% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(10deg); }
        100% { transform: translateY(0) rotate(0deg); }
    }

    /* Header */
    .menu-header {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
        color: white;
        padding: 5rem 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .menu-header h1 { font-size: 3rem; margin-bottom: 1rem; animation: fadeInDown 1s ease forwards; }
    .menu-header p { font-size: 1.3rem; animation: fadeInUp 1s ease forwards; }

    @keyframes fadeInDown { from {opacity:0; transform: translateY(-50px);} to {opacity:1; transform: translateY(0);} }
    @keyframes fadeInUp { from {opacity:0; transform: translateY(50px);} to {opacity:1; transform: translateY(0);} }

    /* Filters */
    .filters { background: #fff; padding: 2rem; border-radius: 15px; box-shadow: 0 5px 25px rgba(0,0,0,0.1); margin: -80px auto 3rem auto; max-width: 1100px; position: relative; z-index: 1; }
    .filter-form { display: grid; grid-template-columns: 1fr 1fr auto; gap: 1rem; align-items: end; }
    .filter-group label { font-weight: 600; margin-bottom: 0.5rem; color: #2c3e50; }
    .filter-group input, .filter-group select { padding: 0.8rem; border-radius: 10px; border: 1px solid #ddd; font-size: 1rem; }

    .btn-primary { background: #ff6b6b; color: white; padding: 0.8rem 1.5rem; border-radius: 12px; font-weight: 600; transition: transform 0.3s, background 0.3s; cursor: pointer; }
    .btn-primary:hover { background: #ff4757; transform: scale(1.05); }
    .btn-secondary { background: #ffe66d; color: #ff6b6b; padding: 0.7rem 1.2rem; border-radius: 12px; font-weight: 600; text-decoration: none; display: inline-block; margin-top: 0.5rem; transition: background 0.3s; }
    .btn-secondary:hover { background: #ffd93d; }

    /* Product Grid */
    .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px,1fr)); gap: 2rem; }
    .product-card { background: white; border-radius: 20px; overflow: hidden; position: relative; box-shadow: 0 5px 20px rgba(0,0,0,0.1); transition: transform 0.3s, box-shadow 0.3s; }
    .product-card:hover { transform: translateY(-8px); box-shadow: 0 15px 35px rgba(0,0,0,0.15); }

    .product-image { width: 100%; height: 220px; object-fit: cover; }
    .product-content { padding: 1.5rem; }
    .product-title { font-size: 1.4rem; margin:0 0 0.5rem; color:#2c3e50; }
    .product-description { font-size: 0.95rem; color:#7f8c8d; margin-bottom:1rem; line-height:1.5; }
    .product-price { font-size:1.4rem; font-weight:700; color:#e74c3c; margin-bottom:1rem; }
    .product-meta { display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem; font-size:0.9rem; }
    .product-category { background:#ecf0f1; padding:0.3rem 0.8rem; border-radius:20px; font-weight:600; }
    .product-stock { display:flex; align-items:center; gap:0.3rem; font-weight:600; }
    .stock-low { color:#e74c3c; }
    .stock-good { color:#27ae60; }

    .add-to-cart-form { display:flex; gap:0.8rem; align-items:center; flex-wrap: wrap; }
    .quantity-input { width: 70px; padding:0.6rem; border-radius:8px; border:2px solid #ecf0f1; text-align:center; font-weight:600; }
    .add-to-cart-btn { flex:1; background:#3498db; color:white; border:none; padding:0.7rem 1.2rem; border-radius:10px; cursor:pointer; font-weight:600; transition:background 0.3s; }
    .add-to-cart-btn:hover { background:#2980b9; }

    /* Featured Badge */
    .featured-badge { position:absolute; top:1rem; right:1rem; background:#f39c12; color:white; padding:0.5rem 1rem; border-radius:20px; font-weight:600; font-size:0.8rem; }

    /* No products */
    .no-products { grid-column: 1 / -1; text-align:center; padding:3rem; background:white; border-radius:20px; box-shadow:0 5px 25px rgba(0,0,0,0.1); }
    .no-products i { font-size:4rem; color:#bdc3c7; margin-bottom:1rem; }

    /* Responsive */
    @media(max-width:768px) { .filter-form { grid-template-columns: 1fr; } .menu-grid { grid-template-columns: 1fr; } .add-to-cart-form { flex-direction: column; } .quantity-input { width:100%; } }
</style>
</head>
<body>

<!-- Floating Ice Creams -->
<div class="ice-cream-float" style="top:10%; left:10%; animation-delay:0s;"></div>
<div class="ice-cream-float" style="top:50%; left:85%; animation-delay:2s;"></div>
<div class="ice-cream-float" style="top:75%; left:30%; animation-delay:4s;"></div>

<!-- Display cart messages if any -->
<?php if (isset($_SESSION['cart_message'])): ?>
<div class="alert alert-<?php echo $_SESSION['cart_message']['type']; ?>" style="position: fixed; top: 80px; right: 20px; z-index: 1000;">
    <?php echo $_SESSION['cart_message']['text']; ?>
</div>
<?php unset($_SESSION['cart_message']); endif; ?>

<!-- Menu Header -->
<section class="menu-header">
    <div class="container">
        <h1>Our Delicious Ice Cream Menu</h1>
        <p>Discover our handcrafted ice creams made with the finest ingredients</p>
    </div>
</section>

<!-- Filters -->
<section class="filters">
    <div class="container">
        <form method="GET" class="filter-form">
            <div class="filter-group">
                <label for="category">Category</label>
                <select id="category" name="category">
                    <option value="all">All Categories</option>
                    <?php while ($category = $categories_result->fetch_assoc()): ?>
                    <option value="<?php echo $category['category']; ?>" <?php echo $category_filter == $category['category'] ? 'selected':''; ?>>
                        <?php echo ucfirst($category['category']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="filter-group">
                <label for="search">Search Products</label>
                <input type="text" id="search" name="search" placeholder="Search ice cream..." value="<?php echo htmlspecialchars($search_query); ?>">
            </div>
            <div class="filter-group">
                <button type="submit" class="btn-primary">Apply Filters</button>
                <a href="menu.php" class="btn-secondary">Clear Filters</a>
            </div>
        </form>
    </div>
</section>

<!-- Products Grid -->
<section class="menu-products">
<div class="container">
<?php if($products->num_rows > 0): ?>
<div class="menu-grid">
<?php while($product = $products->fetch_assoc()): ?>
<div class="product-card">
    <?php if($product['featured']): ?><div class="featured-badge">Featured</div><?php endif; ?>
    <img src="assets/images/products/<?php echo $product['image']; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image" onerror="this.src='assets/images/placeholder.jpg'">
    <div class="product-content">
        <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
        <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
        <div class="product-meta">
            <span class="product-category"><?php echo ucfirst($product['category']); ?></span>
            <span class="product-stock <?php echo $product['stock_quantity']<10?'stock-low':'stock-good'; ?>">
                <i class="fas fa-<?php echo $product['stock_quantity']<10?'exclamation-triangle':'check-circle'; ?>"></i> <?php echo $product['stock_quantity']; ?> in stock
            </span>
        </div>
        <p class="product-price">$<?php echo number_format($product['price'],2); ?></p>
        <form method="POST" class="add-to-cart-form">
            <input type="number" name="quantity" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>" class="quantity-input" required>
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <button type="submit" name="add_to_cart" class="add-to-cart-btn"><i class="fas fa-cart-plus"></i> Add to Cart</button>
        </form>
    </div>
</div>
<?php endwhile; ?>
</div>
<?php else: ?>
<div class="no-products">
    <i class="fas fa-ice-cream"></i>
    <h2>No products found</h2>
    <p>Try adjusting your search filters or browse all categories.</p>
    <a href="menu.php" class="btn-primary">View All Products</a>
</div>
<?php endif; ?>
</div>
</section>

<?php include 'includes/footer.php'; ?>



    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-hide alerts
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            }, 5000);
        });
        
        // Quantity input validation
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('input', function() {
                const max = parseInt(this.max);
                const value = parseInt(this.value);
                
                if (isNaN(value) || value < 1) {
                    this.value = 1;
                } else if (value > max) {
                    this.value = max;
                }
            });
        });
        
        // Add smooth scrolling for category filter
        const categorySelect = document.getElementById('category');
        if (categorySelect) {
            categorySelect.addEventListener('change', function() {
                this.form.submit();
            });
        }
    });
    </script>
</body>
</html>