<?php
require_once '../includes/db_connect.php';
header('Content-Type: application/json');

// Get query parameters
$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$sort_by = $_GET['sort_by'] ?? 'name';
$sort_order = $_GET['sort_order'] ?? 'ASC';
$page = $_GET['page'] ?? 1;
$limit = $_GET['limit'] ?? 12;

// Validate and sanitize parameters
$page = max(1, (int)$page);
$limit = max(1, min(50, (int)$limit));
$offset = ($page - 1) * $limit;

$allowed_sort = ['name', 'price', 'created_at', 'average_rating'];
$sort_by = in_array($sort_by, $allowed_sort) ? $sort_by : 'name';
$sort_order = strtoupper($sort_order) === 'DESC' ? 'DESC' : 'ASC';

// Build SQL query
$sql = "SELECT * FROM products WHERE 1=1";
$count_sql = "SELECT COUNT(*) as total FROM products WHERE 1=1";
$params = [];
$types = '';

if (!empty($category)) {
    $sql .= " AND category = ?";
    $count_sql .= " AND category = ?";
    $params[] = $category;
    $types .= 's';
}

if (!empty($search)) {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $count_sql .= " AND (name LIKE ? OR description LIKE ?)";
    $search_param = "%$search%";
    $params = array_merge($params, [$search_param, $search_param]);
    $types .= 'ss';
}

if (is_numeric($min_price)) {
    $sql .= " AND price >= ?";
    $count_sql .= " AND price >= ?";
    $params[] = (float)$min_price;
    $types .= 'd';
}

if (is_numeric($max_price)) {
    $sql .= " AND price <= ?";
    $count_sql .= " AND price <= ?";
    $params[] = (float)$max_price;
    $types .= 'd';
}

// Get total count
$stmt = $conn->prepare($count_sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$total_result = $stmt->get_result();
$total = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total / $limit);

// Get products with sorting and pagination
$sql .= " ORDER BY $sort_by $sort_order LIMIT ? OFFSET ?";
$params = array_merge($params, [$limit, $offset]);
$types .= 'ii';

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result();

$result = [];
while ($product = $products->fetch_assoc()) {
    $result[] = $product;
}

echo json_encode([
    'success' => true,
    'data' => $result,
    'pagination' => [
        'page' => $page,
        'limit' => $limit,
        'total' => $total,
        'total_pages' => $total_pages
    ],
    'filters' => [
        'category' => $category,
        'search' => $search,
        'min_price' => $min_price,
        'max_price' => $max_price,
        'sort_by' => $sort_by,
        'sort_order' => $sort_order
    ]
]);
?>