<?php
session_start();
include_once 'db_connect.php';

// Check if user is logged in and is admin or staff
if(!isset($_SESSION['user_id']) || ($_SESSION['role'] != 'admin' && $_SESSION['role'] != 'staff')) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'];

$end_date = date('Y-m-d');
$start_date = date('Y-m-d', strtotime('-30 days'));

if(isset($_GET['start_date']) && isset($_GET['end_date'])) {
    $start_date = $_GET['start_date'];
    $end_date = $_GET['end_date'];
}

// Get sales data
$sales_sql = "SELECT DATE(created_at) as order_date, SUM(total_amount) as daily_sales, COUNT(*) as order_count 
             FROM orders 
             WHERE created_at BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'
             AND status != 'cancelled'
             GROUP BY DATE(created_at)
             ORDER BY order_date ASC";
$sales_result = $conn->query($sales_sql);

$sales_data = [];
$total_sales = 0;
$total_orders = 0;

if($sales_result->num_rows > 0) {
    while($row = $sales_result->fetch_assoc()) {
        $sales_data[] = $row;
        $total_sales += $row['daily_sales'];
        $total_orders += $row['order_count'];
    }
}

// Get top products
$top_products_sql = "SELECT p.name, p.category, SUM(oi.quantity) as total_quantity, SUM(oi.quantity * oi.price) as total_sales
                    FROM order_items oi
                    JOIN products p ON oi.product_id = p.id
                    JOIN orders o ON oi.order_id = o.id
                    WHERE o.created_at BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'
                    AND o.status != 'cancelled'
                    GROUP BY oi.product_id
                    ORDER BY total_quantity DESC
                    LIMIT 10";
$top_products_result = $conn->query($top_products_sql);

// Category sales
$category_sales_sql = "SELECT p.category, SUM(oi.quantity) as total_quantity, SUM(oi.quantity * oi.price) as total_sales
                      FROM order_items oi
                      JOIN products p ON oi.product_id = p.id
                      JOIN orders o ON oi.order_id = o.id
                      WHERE o.created_at BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'
                      AND o.status != 'cancelled'
                      GROUP BY p.category
                      ORDER BY total_sales DESC";
$category_sales_result = $conn->query($category_sales_sql);

// Payment method
$payment_method_sql = "SELECT payment_method, COUNT(*) as order_count, SUM(total_amount) as total_sales
                      FROM orders
                      WHERE created_at BETWEEN '$start_date 00:00:00' AND '$end_date 23:59:59'
                      AND status != 'cancelled'
                      GROUP BY payment_method
                      ORDER BY total_sales DESC";
$payment_method_result = $conn->query($payment_method_sql);

$avg_order_value = $total_orders > 0 ? $total_sales / $total_orders : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sales Analytics - Café Online</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
<link rel="stylesheet" href="style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* Coffee-themed background */
body.admin-page {
    background: linear-gradient(135deg, #8b5a3c 0%, #6f4e37 50%, #432818 100%);
    min-height: 100vh;
}

/* Sidebar */
.list-group {
    background-color: #5c3a21; /* Dark coffee brown */
    border-radius: 0.5rem;
}

.list-group-item {
    background-color: #5c3a21;
    color: #f5e1c8; /* Light coffee text */
    border: none;
}

.list-group-item:hover, .list-group-item.active {
    background-color: #8b5a3c;
    color: white;
}

/* Cards */
.card {
    background-color: #f5f0ea; /* Light beige card */
    border-radius: 0.5rem;
}

/* Table headers */
.table thead th {
    background-color: #d9c3a6;
}
</style>
</head>

<body class="admin-page">

<?php include 'header.php'; ?>

<div class="container-fluid mt-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3">
            <div class="list-group shadow-sm">
                <a href="dashboard.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
                <a href="manage_products.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-cup-hot me-2"></i> Manage Products
                </a>
                <a href="manage_orders.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-bag me-2"></i> Manage Orders
                </a>
                <a href="sales_analytics.php" class="list-group-item list-group-item-action active">
                    <i class="bi bi-graph-up me-2"></i> Sales Analytics
                </a>
                <?php if($role == 'admin'): ?>
                <a href="manage_users.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-people me-2"></i> Manage Users
                </a>
                <a href="inventory_management.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-box-seam me-2"></i> Inventory Management
                </a>
                <?php endif; ?>
                <a href="customer_loyalty.php" class="list-group-item list-group-item-action">
                    <i class="bi bi-award me-2"></i> Customer Loyalty
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-4 text-light">
                <h1>Sales Analytics</h1>
                <button onclick="window.print()" class="btn btn-outline-light no-print">
                    <i class="bi bi-printer"></i> Print Report
                </button>
            </div>

            <!-- Date Filter -->
            <div class="card mb-4 p-3 shadow-sm">
                <form action="sales_analytics.php" method="get" class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Start Date</label>
                        <input type="date" class="form-control" name="start_date" value="<?php echo $start_date; ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">End Date</label>
                        <input type="date" class="form-control" name="end_date" value="<?php echo $end_date; ?>">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button class="btn btn-dark w-100">Apply Filter</button>
                    </div>
                </form>
            </div>

            <!-- Sales Summary Cards -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card stats-card bg-primary text-white">
                        <div class="card-body">
                            <h5 class="card-title">Total Sales</h5>
                            <h2>₱<?php echo number_format($total_sales, 2); ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stats-card bg-success text-white">
                        <div class="card-body">
                            <h5 class="card-title">Total Orders</h5>
                            <h2><?php echo $total_orders; ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stats-card bg-info text-white">
                        <div class="card-body">
                            <h5 class="card-title">Avg Order Value</h5>
                            <h2>₱<?php echo number_format($avg_order_value, 2); ?></h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts and tables go here -->
            <!-- Your original chart/table code can remain unchanged -->
            
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</body>
</html>
