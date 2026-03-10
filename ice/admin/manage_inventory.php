<?php
session_start();
require_once '../includes/db_connect.php';

// Security: Ensure only admins can access
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = '';
$message_type = '';

// Helper function for file upload
function uploadProductImage($file) {
    if (!empty($file['name']) && $file['error'] === 0) {
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png','gif','webp'];
        if (in_array(strtolower($ext), $allowed)) {
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/','', basename($file['name']));
            $target = "../assets/images/products/" . $filename;
            if (move_uploaded_file($file['tmp_name'], $target)) {
                return $filename;
            }
        }
    }
    return '';
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $category = trim($_POST['category'] ?? '');
    $stock_quantity = (int)($_POST['stock_quantity'] ?? 0);
    $featured = isset($_POST['featured']) ? 1 : 0;

    if (isset($_POST['add_product'])) {
        $image_name = uploadProductImage($_FILES['image']);
        $stmt = $conn->prepare("INSERT INTO products (name, description, price, image, category, stock_quantity, featured) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdssii", $name, $description, $price, $image_name, $category, $stock_quantity, $featured);
        $stmt->execute();
        $message = $stmt->affected_rows > 0 ? "Product added successfully!" : "Error adding product.";
        $message_type = $stmt->affected_rows > 0 ? "success" : "error";
    }

    if (isset($_POST['update_product'])) {
        $id = (int)$_POST['id'];
        $sql = "UPDATE products SET name=?, description=?, price=?, category=?, stock_quantity=?, featured=?";
        $params = [$name, $description, $price, $category, $stock_quantity, $featured];
        $types = "ssdssi";
        
        if (!empty($_FILES['image']['name'])) {
            $image_name = uploadProductImage($_FILES['image']);
            if ($image_name) {
                $sql .= ", image=?";
                $params[] = $image_name;
                $types .= "s";
            }
        }

        $sql .= " WHERE id=?";
        $params[] = $id;
        $types .= "i";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $message = $stmt->affected_rows >= 0 ? "Product updated successfully!" : "Error updating product.";
        $message_type = $stmt->affected_rows >= 0 ? "success" : "error";
    }

    if (isset($_POST['delete_product'])) {
        $id = (int)$_POST['id'];
        $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $message = $stmt->affected_rows > 0 ? "Product deleted successfully!" : "Error deleting product.";
        $message_type = $stmt->affected_rows > 0 ? "success" : "error";
    }
}

// Fetch products
$products = $conn->query("SELECT * FROM products ORDER BY name");

// Editing a product
$edit_product = null;
if ($_GET['action'] ?? '' === 'edit' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows) {
        $edit_product = $result->fetch_assoc();
    } else {
        $message = "Product not found!";
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Inventory - Sweet Scoops</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <style>
    body { background-color: #f9fafb; font-family: 'Poppins', sans-serif; }
    h1, h2 { color: #e85d75; }
    .card { border-radius: 12px; box-shadow: 0 3px 10px rgba(0,0,0,0.05); }
    .table img { border-radius: 6px; }
    .stock-alert { color: #e53e3e; font-weight: bold; }
  </style>
</head>
<body>
<?php include 'admin_navbar.php'; ?>
<div class="container my-4">
  <h1 class="mb-4">Manage Inventory</h1>
  <?php if ($message): ?>
    <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'danger'; ?>">
      <?php echo htmlspecialchars($message); ?>
    </div>
  <?php endif; ?>

  <!-- Product Form -->
  <div class="card p-4 mb-4">
    <h2><?php echo $edit_product ? 'Edit Product' : 'Add New Product'; ?></h2>
    <form method="POST" enctype="multipart/form-data">
      <?php if ($edit_product): ?><input type="hidden" name="id" value="<?php echo $edit_product['id']; ?>"><?php endif; ?>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Product Name *</label>
          <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($edit_product['name'] ?? ''); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">Category *</label>
          <select name="category" class="form-select" required>
            <option value="">Select</option>
            <?php
              $categories = ['classic','chocolate','fruit','nut','specialty','seasonal'];
              foreach ($categories as $cat) {
                $sel = ($edit_product['category'] ?? '') === $cat ? 'selected' : '';
                echo "<option value='$cat' $sel>".ucfirst($cat)."</option>";
              }
            ?>
          </select>
        </div>
        <div class="col-12">
          <label class="form-label">Description *</label>
          <textarea name="description" class="form-control" rows="3" required><?php echo htmlspecialchars($edit_product['description'] ?? ''); ?></textarea>
        </div>
        <div class="col-md-4">
          <label class="form-label">Price *</label>
          <input type="number" step="0.01" name="price" class="form-control" required value="<?php echo htmlspecialchars($edit_product['price'] ?? ''); ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">Stock Quantity *</label>
          <input type="number" name="stock_quantity" class="form-control" required value="<?php echo htmlspecialchars($edit_product['stock_quantity'] ?? 0); ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">Featured</label>
          <div class="form-check">
            <input type="checkbox" name="featured" class="form-check-input" value="1" <?php echo (isset($edit_product['featured']) && $edit_product['featured']) ? 'checked' : ''; ?>>
            <label class="form-check-label">Mark as Featured</label>
          </div>
        </div>
        <div class="col-12">
          <label class="form-label">Product Image</label>
          <input type="file" name="image" class="form-control">
          <?php if (!empty($edit_product['image'])): ?>
            <img src="../assets/images/products/<?php echo $edit_product['image']; ?>" alt="" class="mt-2" width="100">
          <?php endif; ?>
        </div>
        <div class="col-12">
          <?php if ($edit_product): ?>
            <button class="btn btn-primary" name="update_product">Update</button>
            <a href="manage_inventory.php" class="btn btn-secondary">Cancel</a>
          <?php else: ?>
            <button class="btn btn-success" name="add_product">Add Product</button>
          <?php endif; ?>
        </div>
      </div>
    </form>
  </div>

  <!-- Products Table -->
  <div class="card p-4">
    <h2>All Products</h2>
    <div class="table-responsive">
      <table class="table align-middle">
        <thead class="table-light">
          <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Featured</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($p = $products->fetch_assoc()): ?>
            <tr>
              <td><?php echo $p['image'] ? '<img src="../assets/images/products/'.htmlspecialchars($p['image']).'" width="50">' : 'No Image'; ?></td>
              <td><?php echo htmlspecialchars($p['name']); ?></td>
              <td><?php echo ucfirst($p['category']); ?></td>
              <td>$<?php echo number_format($p['price'], 2); ?></td>
              <td><?php echo $p['stock_quantity'] < 10 ? '<span class="stock-alert">'.$p['stock_quantity'].'</span>' : $p['stock_quantity']; ?></td>
              <td><?php echo $p['featured'] ? '<span class="badge ">Yes</span>' : '<span class="badge ">No</span>'; ?></td>
              <td>
                <a href="manage_inventory.php?action=edit&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                <form method="POST" class="d-inline" onsubmit="return confirm('Delete this product?');">
                  <input type="hidden" name="id" value="<?php echo $p['id']; ?>">
                  <button class="btn btn-sm btn-danger" name="delete_product">Delete</button>
                </form>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
