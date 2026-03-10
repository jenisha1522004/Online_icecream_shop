<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Feedback - Sweet Scoops</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #ff6b81;
            --secondary-color: #ff92a8;
            --success-color: #38a169;
            --warning-color: #f6ad55;
            --danger-color: #e53e3e;
            --light-bg: #f9fafb;
        }
        
        body {
            background-color: var(--light-bg);
            font-family: 'Poppins', Arial, sans-serif;
            color: #333;
        }
        
        .navbar-custom {
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        
        .brand {
            font-size: 1.6rem;
            font-weight: 700;
            color: white;
        }
        
        .card {
            border-radius: 10px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.05);
            border: none;
            margin-bottom: 20px;
        }
        
        .card-header {
            background-color: white;
            border-bottom: 1px solid #eee;
            font-weight: 600;
        }
        
        .stats-card {
            text-align: center;
            padding: 20px;
            transition: transform 0.3s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }
        
        .stats-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        
        .rating-distribution {
            margin-top: 15px;
        }
        
        .distribution-bar {
            height: 20px;
            background-color: #f1f3f4;
            border-radius: 10px;
            margin-bottom: 10px;
            overflow: hidden;
        }
        
        .distribution-fill {
            height: 100%;
            background-color: #ffd166;
            border-radius: 10px;
        }
        
        .feedback-item {
            border-left: 4px solid transparent;
            padding: 15px;
            margin-bottom: 15px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        
        .feedback-item.rating-5 { border-left-color: #38a169; }
        .feedback-item.rating-4 { border-left-color: #68d391; }
        .feedback-item.rating-3 { border-left-color: #f6ad55; }
        .feedback-item.rating-2 { border-left-color: #fc8181; }
        .feedback-item.rating-1 { border-left-color: #e53e3e; }
        
        .stars {
            color: #ffd166;
            font-size: 1.1rem;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: #e65570;
            border-color: #e65570;
        }
        
        .badge {
            padding: 5px 10px;
            border-radius: 12px;
            font-weight: 500;
        }
        
        .filter-section {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        
        .pagination {
            justify-content: center;
            margin-top: 20px;
        }
        
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6b7280;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 20px;
            color: #d1d5db;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand brand" href="#">
                <i class="fas fa-ice-cream"></i> Sweet Scoops
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manage_orders.php">Orders</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manage_inventory.php">Inventory</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="manage_customers.php">Customers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="feedback.php">Feedback</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reports.php">Reports</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <a href="../index.php" target="_blank" class="btn btn-light btn-sm me-2">
                        <i class="fas fa-store"></i> View Store
                    </a>
                    <a href="../logout.php" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4"><i class="fas fa-comments"></i> Customer Feedback</h1>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="stats-icon text-warning">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>4.2/5</h3>
                    <p class="text-muted">Average Rating</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="stats-icon text-primary">
                        <i class="fas fa-comments"></i>
                    </div>
                    <h3>128</h3>
                    <p class="text-muted">Total Reviews</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="stats-icon text-success">
                        <i class="fas fa-smile"></i>
                    </div>
                    <h3>89</h3>
                    <p class="text-muted">Positive Reviews</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stats-card">
                    <div class="stats-icon text-danger">
                        <i class="fas fa-frown"></i>
                    </div>
                    <h3>12</h3>
                    <p class="text-muted">Critical Reviews</p>
                </div>
            </div>
        </div>

        <!-- Rating Distribution -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Rating Distribution</h5>
                    </div>
                    <div class="card-body">
                        <div class="rating-distribution">
                            <div class="d-flex align-items-center mb-2">
                                <div class="me-2" style="width: 90px;">
                                    <span class="stars">★★★★★</span>
                                </div>
                                <div class="flex-grow-1 distribution-bar">
                                    <div class="distribution-fill" style="width: 65%;"></div>
                                </div>
                                <span class="ms-2">65</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <div class="me-2" style="width: 90px;">
                                    <span class="stars">★★★★☆</span>
                                </div>
                                <div class="flex-grow-1 distribution-bar">
                                    <div class="distribution-fill" style="width: 20%;"></div>
                                </div>
                                <span class="ms-2">24</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <div class="me-2" style="width: 90px;">
                                    <span class="stars">★★★☆☆</span>
                                </div>
                                <div class="flex-grow-1 distribution-bar">
                                    <div class="distribution-fill" style="width: 8%;"></div>
                                </div>
                                <span class="ms-2">18</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <div class="me-2" style="width: 90px;">
                                    <span class="stars">★★☆☆☆</span>
                                </div>
                                <div class="flex-grow-1 distribution-bar">
                                    <div class="distribution-fill" style="width: 4%;"></div>
                                </div>
                                <span class="ms-2">8</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <div class="me-2" style="width: 90px;">
                                    <span class="stars">★☆☆☆☆</span>
                                </div>
                                <div class="flex-grow-1 distribution-bar">
                                    <div class="distribution-fill" style="width: 3%;"></div>
                                </div>
                                <span class="ms-2">4</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Recent Feedback Trends</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="feedbackTrendChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filter-section">
            <div class="row">
                <div class="col-md-6">
                    <h5>Filter Feedback</h5>
                    <form class="row g-2">
                        <div class="col-md-5">
                            <select class="form-select" id="ratingFilter">
                                <option value="">All Ratings</option>
                                <option value="5">5 Stars</option>
                                <option value="4">4 Stars</option>
                                <option value="3">3 Stars</option>
                                <option value="2">2 Stars</option>
                                <option value="1">1 Star</option>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <input type="text" class="form-control" placeholder="Search feedback..." id="searchInput">
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-primary w-100" id="applyFilters">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                        </div>
                    </form>
                </div>
                <div class="col-md-6 text-end">
                    <div class="btn-group">
                        <button type="button" class="btn btn-outline-primary">
                            <i class="fas fa-download"></i> Export
                        </button>
                        <button type="button" class="btn btn-outline-primary">
                            <i class="fas fa-print"></i> Print
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Feedback List -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Customer Feedback</h5>
                <span class="badge bg-primary">128 reviews</span>
            </div>
            <div class="card-body">
                <!-- Feedback Item -->
                <div class="feedback-item rating-5">
                    <div class="d-flex justify-content-between">
                        <h5>John D.</h5>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <p class="text-muted mb-2">October 15, 2023 • Vanilla Bean Delight</p>
                    <p class="mb-0">Absolutely loved the vanilla bean ice cream! The flavor was rich and creamy, just the way I like it. Will definitely order again!</p>
                </div>
                
                <div class="feedback-item rating-4">
                    <div class="d-flex justify-content-between">
                        <h5>Sarah M.</h5>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                    </div>
                    <p class="text-muted mb-2">October 14, 2023 • Chocolate Fudge</p>
                    <p class="mb-0">The chocolate fudge was delicious, but it melted a bit too quickly. Maybe better packaging would help?</p>
                </div>
                
                <div class="feedback-item rating-3">
                    <div class="d-flex justify-content-between">
                        <h5>Mike R.</h5>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                    </div>
                    <p class="text-muted mb-2">October 13, 2023 • Strawberry Swirl</p>
                    <p class="mb-0">The strawberry swirl was okay, but I expected more strawberry pieces. The delivery was prompt though.</p>
                </div>
                
                <div class="feedback-item rating-2">
                    <div class="d-flex justify-content-between">
                        <h5>Lisa T.</h5>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                            <i class="far fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                    </div>
                    <p class="text-muted mb-2">October 12, 2023 • Mint Chocolate Chip</p>
                    <p class="mb-0">The mint flavor was too strong and artificial tasting. The chocolate chips were sparse. Disappointing.</p>
                </div>
                
                <div class="feedback-item rating-1">
                    <div class="d-flex justify-content-between">
                        <h5>Robert K.</h5>
                        <div class="stars">
                            <i class="fas fa-star"></i>
                            <i class="far fa-star"></i>
                            <i class="far fa-star"></i>
                            <i class="far fa-star"></i>
                            <i class="far fa-star"></i>
                        </div>
                    </div>
                    <p class="text-muted mb-2">October 11, 2023 • Cookies & Cream</p>
                    <p class="mb-0">My order arrived melted and the cookies were soggy. Very disappointing experience.</p>
                </div>

                <!-- Pagination -->
                <nav aria-label="Feedback pagination">
                    <ul class="pagination">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <footer class="mt-5 py-4 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <p class="mb-0">&copy; 2023 Sweet Scoops. All rights reserved.</p>
                <div>
                    <a href="../index.php" class="text-decoration-none me-3">View Store</a>
                    <a href="reports.php" class="text-decoration-none me-3">Reports</a>
                    <a href="../logout.php" class="text-decoration-none">Logout</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize feedback trend chart
            const ctx = document.getElementById('feedbackTrendChart').getContext('2d');
            const feedbackChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct'],
                    datasets: [{
                        label: 'Average Rating',
                        data: [3.8, 4.0, 4.2, 4.1, 4.3, 4.2, 4.4, 4.3, 4.2, 4.2],
                        borderColor: '#ff6b81',
                        tension: 0.3,
                        fill: false
                    }, {
                        label: 'Number of Reviews',
                        data: [8, 10, 12, 9, 14, 16, 18, 15, 13, 11],
                        borderColor: '#3498db',
                        tension: 0.3,
                        fill: false
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: false,
                            min: 3,
                            max: 5
                        }
                    }
                }
            });

            // Filter functionality
            document.getElementById('applyFilters').addEventListener('click', function() {
                const ratingFilter = document.getElementById('ratingFilter').value;
                const searchTerm = document.getElementById('searchInput').value.toLowerCase();
                
                const feedbackItems = document.querySelectorAll('.feedback-item');
                
                feedbackItems.forEach(item => {
                    let showItem = true;
                    const rating = item.classList.contains('rating-5') ? 5 :
                                  item.classList.contains('rating-4') ? 4 :
                                  item.classList.contains('rating-3') ? 3 :
                                  item.classList.contains('rating-2') ? 2 : 1;
                    
                    const textContent = item.textContent.toLowerCase();
                    
                    // Apply rating filter
                    if (ratingFilter && parseInt(ratingFilter) !== rating) {
                        showItem = false;
                    }
                    
                    // Apply search filter
                    if (searchTerm && !textContent.includes(searchTerm)) {
                        showItem = false;
                    }
                    
                    // Show or hide based on filters
                    item.style.display = showItem ? 'block' : 'none';
                });
            });
        });
    </script>
</body>
</html>