<?php
/**
 * Sales Analytics Dashboard - Comprehensive reporting for business insights
 * Includes sales trends, peak hours, product performance, and preparation times
 */

session_start();
require_once __DIR__ . '/../config/database.php';

// Verify user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: /login.php');
    exit;
}

// Date range filter
$dateFrom = $_GET['date_from'] ?? date('Y-m-d', strtotime('-30 days'));
$dateTo = $_GET['date_to'] ?? date('Y-m-d');

try {
    // 1. Overall Statistics
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(DISTINCT id) as total_orders,
            SUM(total_amount) as total_revenue,
            COUNT(DISTINCT CASE WHEN status = 'completed' THEN 1 END) as completed_orders,
            COUNT(DISTINCT CASE WHEN status = 'cancelled' THEN 1 END) as cancelled_orders,
            AVG(EXTRACT(EPOCH FROM (completed_at - created_at))/60) as avg_prep_time_minutes
        FROM orders
        WHERE DATE(created_at) BETWEEN ? AND ?
    ");
    $stmt->execute([$dateFrom, $dateTo]);
    $stats = $stmt->fetch();
    
    // 2. Daily Revenue Trend
    $stmt = $pdo->prepare("
        SELECT 
            DATE(created_at) as date,
            COUNT(*) as order_count,
            SUM(total_amount) as revenue,
            COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed_count
        FROM orders
        WHERE DATE(created_at) BETWEEN ? AND ?
        GROUP BY DATE(created_at)
        ORDER BY date ASC
    ");
    $stmt->execute([$dateFrom, $dateTo]);
    $dailyTrends = $stmt->fetchAll();
    
    // 3. Hourly Orders (Peak Hours)
    $stmt = $pdo->prepare("
        SELECT 
            HOUR(created_at) as hour,
            COUNT(*) as order_count,
            SUM(total_amount) as revenue
        FROM orders
        WHERE DATE(created_at) BETWEEN ? AND ? AND HOUR(created_at) IS NOT NULL
        GROUP BY HOUR(created_at)
        ORDER BY hour ASC
    ");
    $stmt->execute([$dateFrom, $dateTo]);
    $hourlyOrders = $stmt->fetchAll();
    
    // 4. Top Selling Products
    $stmt = $pdo->prepare("
        SELECT 
            p.id,
            p.name,
            p.category,
            SUM(oi.quantity) as total_quantity,
            SUM(oi.quantity * oi.price) as total_revenue,
            COUNT(DISTINCT oi.order_id) as order_count
        FROM order_items oi
        JOIN products p ON oi.product_id = p.id
        JOIN orders o ON oi.order_id = o.id
        WHERE DATE(o.created_at) BETWEEN ? AND ? AND o.status = 'completed'
        GROUP BY p.id, p.name, p.category
        ORDER BY total_revenue DESC
        LIMIT 10
    ");
    $stmt->execute([$dateFrom, $dateTo]);
    $topProducts = $stmt->fetchAll();
    
    // 5. Order Status Distribution
    $stmt = $pdo->prepare("
        SELECT 
            status,
            COUNT(*) as count
        FROM orders
        WHERE DATE(created_at) BETWEEN ? AND ?
        GROUP BY status
    ");
    $stmt->execute([$dateFrom, $dateTo]);
    $statusDistribution = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
    // 6. Payment Methods Analysis
    $stmt = $pdo->prepare("
        SELECT 
            payment_method,
            COUNT(*) as count,
            SUM(total_amount) as total
        FROM orders
        WHERE DATE(created_at) BETWEEN ? AND ?
        GROUP BY payment_method
        ORDER BY count DESC
    ");
    $stmt->execute([$dateFrom, $dateTo]);
    $paymentMethods = $stmt->fetchAll();
    
    // 7. Customer Type Analysis
    $stmt = $pdo->prepare("
        SELECT 
            customer_type,
            COUNT(*) as count,
            SUM(total_amount) as revenue,
            AVG(total_amount) as avg_order_value
        FROM orders
        WHERE DATE(created_at) BETWEEN ? AND ?
        GROUP BY customer_type
    ");
    $stmt->execute([$dateFrom, $dateTo]);
    $customerTypes = $stmt->fetchAll();
    
    // 8. Payment Verification Stats
    $stmt = $pdo->prepare("
        SELECT 
            verification_status,
            COUNT(*) as count
        FROM payment_verification
        WHERE DATE(created_at) BETWEEN ? AND ?
        GROUP BY verification_status
    ");
    $stmt->execute([$dateFrom, $dateTo]);
    $paymentVerification = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    
} catch (Exception $e) {
    error_log("Analytics error: " . $e->getMessage());
}

// Format currency
function formatCurrency($amount) {
    return '₱' . number_format($amount, 2);
}

// Get hour name
function getHourName($hour) {
    return str_pad($hour, 2, '0', STR_PAD_LEFT) . ':00';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Analytics - Etched Cafe Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="admin-style.css">
    <style>
        .admin-container {
            max-width: 1600px;
            margin: 0 auto;
            padding: 2rem;
        }
        
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .date-filter {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .date-filter input {
            padding: 0.5rem 1rem;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 0.95rem;
        }
        
        .date-filter button {
            padding: 0.5rem 1.5rem;
            background: #432818;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }
        
        .date-filter button:hover {
            background: #6f4e37;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            border-left: 4px solid #432818;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #432818;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #999;
            font-size: 0.9rem;
        }
        
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .chart-card {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        
        .chart-title {
            font-weight: 700;
            color: #432818;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }
        
        .table-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        
        .table-card table {
            margin-bottom: 0;
        }
        
        .table-card thead {
            background: linear-gradient(135deg, #432818 0%, #6f4e37 100%);
            color: white;
        }
        
        .table-card thead th {
            border: none;
            padding: 1rem;
            font-weight: 600;
        }
        
        .table-card tbody td {
            padding: 1rem;
            border-top: 1px solid #f0f0f0;
        }
        
        .product-rank {
            background: #f8f5f2;
            color: #432818;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }
        
        .revenue-bar {
            background: linear-gradient(90deg, #432818, #6f4e37);
            height: 6px;
            border-radius: 3px;
            margin-top: 0.5rem;
        }
        
        .badge-success {
            background: #51cf66;
            color: #000;
        }
        
        .badge-warning {
            background: #ffc107;
            color: #000;
        }
        
        .badge-danger {
            background: #ff6b6b;
            color: white;
        }
        
        .metric-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .metric-row:last-child {
            border-bottom: none;
        }
        
        .metric-label {
            color: #666;
            font-size: 0.95rem;
        }
        
        .metric-value {
            font-weight: 700;
            color: #432818;
            font-size: 1.1rem;
        }
        
        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100%;
            background: #432818;
            color: white;
            padding: 1rem;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .sidebar-brand {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .cafe-icon {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        
        .admin-content {
            margin-left: 250px;
            padding: 1rem;
        }
    </style>
</head>
<body style="background: #faf8f5;">
    <?php include __DIR__ . '/../header.php'; ?>
    
    <!-- Admin Sidebar -->
    <div class="admin-sidebar">
        <div class="sidebar-brand">
            <span class="cafe-icon">☕</span>
            <h4>Café Admin</h4>
            <small>Management Portal</small>
        </div>
        
        <div class="list-group list-group-flush">
            <?php 
            $sidebar_links = [
                ['url' => 'dashboard.php', 'icon' => 'speedometer2', 'label' => 'Dashboard'],
                ['url' => 'manage_products.php', 'icon' => 'cup-hot', 'label' => 'Manage Products'],
                ['url' => 'manage_orders.php', 'icon' => 'bag', 'label' => 'Manage Orders'],
                ['url' => 'sales_analytics.php', 'icon' => 'graph-up', 'label' => 'Sales Analytics', 'active' => true],
                ['url' => 'daily_reports.php', 'icon' => 'file-text', 'label' => 'Daily Reports'],
                ['url' => 'manage_users.php', 'icon' => 'people', 'label' => 'Manage Users'],
                ['url' => 'inventory_management.php', 'icon' => 'box-seam', 'label' => 'Inventory Management'],
            ];
            
            foreach($sidebar_links as $link): 
            ?>
                <a href="<?php echo $link['url']; ?>" class="list-group-item list-group-item-action <?php echo isset($link['active']) ? 'active' : ''; ?>">
                    <i class="bi bi-<?php echo $link['icon']; ?>"></i> <?php echo $link['label']; ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Admin Content -->
    <div class="admin-content">
        <div class="admin-container">
            <!-- Header -->
            <div class="header-section">
                <div>
                    <h1 style="color: #432818; margin-bottom: 0.5rem;">
                        <i class="bi bi-graph-up me-2"></i>Sales Analytics
                    </h1>
                    <p class="text-muted mb-0">Comprehensive business insights and reporting</p>
                </div>
                
                <!-- Date Filter -->
                <form method="get" class="date-filter">
                    <input type="date" name="date_from" value="<?php echo $dateFrom; ?>">
                    <span style="color: #999;">to</span>
                    <input type="date" name="date_to" value="<?php echo $dateTo; ?>">
                    <button type="submit"><i class="bi bi-funnel me-2"></i>Filter</button>
                </form>
            </div>
            
            <!-- Key Statistics -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value"><?php echo number_format($stats['total_orders'] ?? 0); ?></div>
                    <div class="stat-label">Total Orders</div>
                </div>
                <div class="stat-card" style="border-left-color: #51cf66;">
                    <div class="stat-value" style="color: #51cf66;"><?php echo formatCurrency($stats['total_revenue'] ?? 0); ?></div>
                    <div class="stat-label">Total Revenue</div>
                </div>
                <div class="stat-card" style="border-left-color: #3b5998;">
                    <div class="stat-value" style="color: #3b5998;"><?php echo number_format($stats['completed_orders'] ?? 0); ?></div>
                    <div class="stat-label">Completed Orders</div>
                </div>
                <div class="stat-card" style="border-left-color: #ff6b6b;">
                    <div class="stat-value" style="color: #ff6b6b;"><?php echo number_format($stats['avg_prep_time_minutes'] ?? 0, 1); ?> min</div>
                    <div class="stat-label">Avg Preparation Time</div>
                </div>
            </div>
            
            <!-- Charts Grid -->
            <div class="charts-grid">
                <!-- Daily Revenue Trend -->
                <div class="chart-card">
                    <div class="chart-title"><i class="bi bi-calendar-range me-2"></i>Daily Revenue Trend</div>
                    <canvas id="dailyRevenueChart"></canvas>
                </div>
                
                <!-- Hourly Orders (Peak Times) -->
                <div class="chart-card">
                    <div class="chart-title"><i class="bi bi-clock-history me-2"></i>Hourly Orders</div>
                    <canvas id="hourlyOrdersChart"></canvas>
                </div>
                
                <!-- Order Status Distribution -->
                <div class="chart-card">
                    <div class="chart-title"><i class="bi bi-pie-chart me-2"></i>Order Status Distribution</div>
                    <canvas id="statusDistributionChart"></canvas>
                </div>
                
                <!-- Payment Methods -->
                <div class="chart-card">
                    <div class="chart-title"><i class="bi bi-credit-card me-2"></i>Payment Methods</div>
                    <canvas id="paymentMethodsChart"></canvas>
                </div>
            </div>
            
            <!-- Tables Section -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem;">
                <!-- Top Products -->
                <div class="table-card">
                    <table>
                        <thead>
                            <tr>
                                <th colspan="2">Top Selling Products</th>
                                <th text-align="right">Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $rank = 1;
                            foreach ($topProducts as $product): 
                            ?>
                                <tr>
                                    <td>
                                        <span class="product-rank"><?php echo $rank++; ?></span>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; color: #432818;"><?php echo htmlspecialchars($product['name']); ?></div>
                                        <div style="font-size: 0.85rem; color: #999;">
                                            <?php echo $product['total_quantity']; ?> sold • <?php echo $product['order_count']; ?> orders
                                        </div>
                                    </td>
                                    <td style="text-align: right;">
                                        <div style="font-weight: 700; color: #432818;">
                                            <?php echo formatCurrency($product['total_revenue']); ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Customer Type Breakdown -->
                <div class="table-card">
                    <table>
                        <thead>
                            <tr>
                                <th>Customer Type</th>
                                <th>Orders</th>
                                <th text-align="right">Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($customerTypes as $type): ?>
                                <tr>
                                    <td>
                                        <span class="badge" style="background: #432818; color: white;">
                                            <?php echo ucfirst(str_replace('-', ' ', $type['customer_type'])); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $type['count']; ?></td>
                                    <td style="text-align: right; font-weight: 700; color: #432818;">
                                        <?php echo formatCurrency($type['revenue']); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Additional Metrics -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
                <!-- Status Breakdown -->
                <div class="table-card" style="padding: 1.5rem;">
                    <h5 style="color: #432818; margin-bottom: 1rem; font-weight: 700;">
                        <i class="bi bi-diagram-3 me-2"></i>Order Status Breakdown
                    </h5>
                    <div>
                        <?php foreach ($statusDistribution as $status => $count): ?>
                            <div class="metric-row">
                                <span class="metric-label" style="text-transform: capitalize;"><?php echo str_replace('_', ' ', $status); ?></span>
                                <span class="metric-value"><?php echo $count; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Payment Verification -->
                <div class="table-card" style="padding: 1.5rem;">
                    <h5 style="color: #432818; margin-bottom: 1rem; font-weight: 700;">
                        <i class="bi bi-shield-check me-2"></i>Payment Verification Status
                    </h5>
                    <div>
                        <?php 
                        $totalPayments = array_sum($paymentVerification);
                        foreach ($paymentVerification as $status => $count): 
                            $percentage = $totalPayments > 0 ? round(($count / $totalPayments) * 100) : 0;
                        ?>
                            <div class="metric-row">
                                <span class="metric-label" style="text-transform: capitalize;"><?php echo $status; ?></span>
                                <span class="metric-value"><?php echo $count; ?> (<?php echo $percentage; ?>%)</span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include __DIR__ . '/../footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Chart configuration
        const chartOptions = {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    labels: {
                        color: '#666',
                        font: { weight: 600 }
                    }
                }
            },
            scales: {
                y: {
                    ticks: { color: '#666' },
                    grid: { color: '#f0f0f0' }
                },
                x: {
                    ticks: { color: '#666' },
                    grid: { display: false }
                }
            }
        };
        
        // Daily Revenue Chart
        const dailyRevenueCtx = document.getElementById('dailyRevenueChart').getContext('2d');
        new Chart(dailyRevenueCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_map(fn($d) => date('M d', strtotime($d['date'])), $dailyTrends)); ?>,
                datasets: [{
                    label: 'Revenue',
                    data: <?php echo json_encode(array_map(fn($d) => $d['revenue'], $dailyTrends)); ?>,
                    borderColor: '#432818',
                    backgroundColor: 'rgba(67, 40, 24, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 5,
                    pointBackgroundColor: '#432818',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: chartOptions
        });
        
        // Hourly Orders Chart
        const hourlyOrdersCtx = document.getElementById('hourlyOrdersChart').getContext('2d');
        new Chart(hourlyOrdersCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_map(fn($h) => getHourName($h['hour']), $hourlyOrders)); ?>,
                datasets: [{
                    label: 'Orders',
                    data: <?php echo json_encode(array_map(fn($h) => $h['order_count'], $hourlyOrders)); ?>,
                    backgroundColor: '#432818',
                    borderRadius: 6
                }]
            },
            options: chartOptions
        });
        
        // Status Distribution Chart
        const statusCtx = document.getElementById('statusDistributionChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_keys($statusDistribution)); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_values($statusDistribution)); ?>,
                    backgroundColor: ['#432818', '#51cf66', '#3b5998', '#ff6b6b']
                }]
            },
            options: { ...chartOptions, plugins: { ...chartOptions.plugins, legend: { position: 'bottom' } } }
        });
        
        // Payment Methods Chart
        const paymentCtx = document.getElementById('paymentMethodsChart').getContext('2d');
        new Chart(paymentCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_map(fn($p) => $p['payment_method'], $paymentMethods)); ?>,
                datasets: [{
                    label: 'Orders',
                    data: <?php echo json_encode(array_map(fn($p) => $p['count'], $paymentMethods)); ?>,
                    backgroundColor: '#6f4e37',
                    borderRadius: 6
                }]
            },
            options: chartOptions
        });
    </script>
</body>
</html>
