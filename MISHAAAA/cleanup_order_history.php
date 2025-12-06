<?php
/**
 * Order History Cleanup Script
 * Automatically deletes orders older than 30 days
 * This file should be called via a cron job or scheduler
 */

session_start();
require_once __DIR__ . '/db_connect.php';

// Function to clean old orders (30+ days)
function cleanupOldOrderHistory($pdo_or_conn) {
    try {
        // Calculate date 30 days ago
        $thirty_days_ago = date('Y-m-d H:i:s', strtotime('-30 days'));
        
        $delete_items_sql = "DELETE FROM order_items 
                             WHERE order_id IN (
                                 SELECT id FROM orders 
                                 WHERE created_at < '$thirty_days_ago' 
                                 AND status IN ('completed', 'cancelled')
                             )";
        
        $delete_orders_sql = "DELETE FROM orders 
                             WHERE created_at < '$thirty_days_ago' 
                             AND status IN ('completed', 'cancelled')";
        
        if($pdo_or_conn->query($delete_items_sql) === TRUE) {
            $items_deleted = $pdo_or_conn->affected_rows;
        }
        
        if($pdo_or_conn->query($delete_orders_sql) === TRUE) {
            $orders_deleted = $pdo_or_conn->affected_rows;
            
            // Log the cleanup activity
            $log_entry = "
            Cleanup completed at " . date('Y-m-d H:i:s') . "\n
            Orders deleted: $orders_deleted\n
            Order items deleted: $items_deleted\n
            Threshold date: $thirty_days_ago\n
            ";
            
            error_log($log_entry, 3, __DIR__ . '/logs/cleanup.log');
            
            return [
                'success' => true,
                'orders_deleted' => $orders_deleted,
                'items_deleted' => $items_deleted
            ];
        }
        
        return ['success' => false, 'error' => 'Failed to delete orders'];
    } catch (Exception $e) {
        error_log("Cleanup error: " . $e->getMessage());
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// Run cleanup if accessed directly
if (basename(__FILE__) === basename($_SERVER['PHP_SELF'])) {
    if(isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
        $result = cleanupOldOrderHistory($conn);
        header('Content-Type: application/json');
        echo json_encode($result);
    } else {
        header('HTTP/1.0 403 Forbidden');
        echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    }
    exit;
}
?>
