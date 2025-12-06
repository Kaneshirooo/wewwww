<?php
/**
 * AJAX Endpoint for manual cleanup trigger
 * Allows admin to manually trigger 30-day order cleanup
 */

session_start();
require_once __DIR__ . '/db_connect.php';

// Verify admin access
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'Unauthorized access']);
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    
    if($_POST['action'] === 'cleanup_orders') {
        try {
            $thirty_days_ago = date('Y-m-d H:i:s', strtotime('-30 days'));
            
            // Delete order items first
            $delete_items = "DELETE FROM order_items 
                            WHERE order_id IN (
                                SELECT id FROM orders 
                                WHERE created_at < '$thirty_days_ago' 
                                AND status IN ('completed', 'cancelled')
                            )";
            $conn->query($delete_items);
            $items_affected = $conn->affected_rows;
            
            // Delete orders
            $delete_orders = "DELETE FROM orders 
                            WHERE created_at < '$thirty_days_ago' 
                            AND status IN ('completed', 'cancelled')";
            $conn->query($delete_orders);
            $orders_affected = $conn->affected_rows;
            
            echo json_encode([
                'success' => true,
                'message' => "Cleaned up $orders_affected old orders",
                'orders_deleted' => $orders_affected,
                'items_deleted' => $items_affected,
                'cleanup_date' => $thirty_days_ago
            ]);
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }
    
    if($_POST['action'] === 'get_cleanup_stats') {
        try {
            $thirty_days_ago = date('Y-m-d H:i:s', strtotime('-30 days'));
            
            $stats_sql = "SELECT 
                            COUNT(*) as old_orders,
                            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                            SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
                            MIN(created_at) as oldest_date
                        FROM orders 
                        WHERE created_at < '$thirty_days_ago'";
            
            $result = $conn->query($stats_sql);
            $stats = $result->fetch_assoc();
            
            echo json_encode([
                'success' => true,
                'old_orders' => $stats['old_orders'] ?? 0,
                'completed' => $stats['completed'] ?? 0,
                'cancelled' => $stats['cancelled'] ?? 0,
                'oldest_date' => $stats['oldest_date'],
                'cleanup_threshold' => $thirty_days_ago
            ]);
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    }
} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}
?>
