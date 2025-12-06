<?php
/**
 * Automatic Order History Cleanup - Deletes orders older than 30 days
 * Run via AJAX or cron job
 */
session_start();
include_once 'db_connect.php';

// Security: only allow admin to execute cleanup
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Content-Type: application/json');
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized access']);
    exit;
}

// Handle AJAX requests
if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    if($_POST['action'] === 'cleanup_old_orders') {
        try {
            // Calculate date 30 days ago
            $cutoff_date = date('Y-m-d H:i:s', strtotime('-30 days'));
            
            // First, get count and info about orders to be deleted
            $count_sql = "SELECT COUNT(*) as order_count, 
                                MIN(created_at) as oldest_date,
                                MAX(created_at) as newest_date,
                                SUM(total_amount) as total_amount
                         FROM orders 
                         WHERE created_at < ? AND status IN ('completed', 'cancelled')";
            $count_stmt = $conn->prepare($count_sql);
            $count_stmt->bind_param('s', $cutoff_date);
            $count_stmt->execute();
            $info = $count_stmt->get_result()->fetch_assoc();
            
            // Delete order items first (foreign key constraint)
            $delete_items_sql = "DELETE FROM order_items 
                                WHERE order_id IN (
                                    SELECT id FROM orders 
                                    WHERE created_at < ? AND status IN ('completed', 'cancelled')
                                )";
            $delete_items_stmt = $conn->prepare($delete_items_sql);
            $delete_items_stmt->bind_param('s', $cutoff_date);
            $delete_items_stmt->execute();
            $items_deleted = $conn->affected_rows;
            
            // Delete orders
            $delete_orders_sql = "DELETE FROM orders 
                                 WHERE created_at < ? AND status IN ('completed', 'cancelled')";
            $delete_orders_stmt = $conn->prepare($delete_orders_sql);
            $delete_orders_stmt->bind_param('s', $cutoff_date);
            $delete_orders_stmt->execute();
            $orders_deleted = $conn->affected_rows;
            
            echo json_encode([
                'success' => true,
                'message' => 'Order history cleaned up successfully',
                'orders_deleted' => $orders_deleted,
                'items_deleted' => $items_deleted,
                'oldest_order' => $info['oldest_date'],
                'newest_order' => $info['newest_date'],
                'total_amount_deleted' => $info['total_amount']
            ]);
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => 'Cleanup failed: ' . $e->getMessage()
            ]);
        }
        exit;
    }
    
    if($_POST['action'] === 'get_cleanup_stats') {
        try {
            $cutoff_date = date('Y-m-d H:i:s', strtotime('-30 days'));
            
            $stats_sql = "SELECT 
                            COUNT(*) as order_count,
                            SUM(total_amount) as total_amount,
                            MIN(created_at) as oldest_date,
                            MAX(created_at) as newest_date
                         FROM orders 
                         WHERE created_at < ? AND status IN ('completed', 'cancelled')";
            $stats_stmt = $conn->prepare($stats_sql);
            $stats_stmt->bind_param('s', $cutoff_date);
            $stats_stmt->execute();
            $stats = $stats_stmt->get_result()->fetch_assoc();
            
            echo json_encode([
                'success' => true,
                'orders_to_delete' => $stats['order_count'] ?? 0,
                'oldest_order' => $stats['oldest_date'] ?? null,
                'newest_order' => $stats['newest_date'] ?? null,
                'total_amount' => $stats['total_amount'] ?? 0
            ]);
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
        exit;
    }
}

http_response_code(400);
echo json_encode(['error' => 'Invalid request']);
?>
