<?php
session_start();
include_once 'db_connect.php';

header('Content-Type: application/json');

// Check authorization - allow both admin and customers
if(!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$action = isset($_POST['action']) ? $_POST['action'] : '';

try {
    if($action === 'check') {
        // Get count of orders to be deleted (older than 30 days, completed or cancelled)
        $thirty_days_ago = date('Y-m-d H:i:s', strtotime('-30 days'));
        
        $check_sql = "SELECT COUNT(*) as order_count, MIN(created_at) as oldest_date, SUM(total_amount) as total_amount 
                      FROM orders 
                      WHERE created_at < '$thirty_days_ago' 
                      AND status IN ('completed', 'cancelled')
                      AND user_id = " . $_SESSION['user_id'];
        
        $result = $conn->query($check_sql);
        
        if(!$result) {
            throw new Exception($conn->error);
        }
        
        $row = $result->fetch_assoc();
        $order_count = (int)$row['order_count'];
        $oldest_date = $row['oldest_date'] ? date('M d, Y', strtotime($row['oldest_date'])) : 'N/A';
        $total_amount = $row['total_amount'] ?? 0;
        
        echo json_encode([
            'success' => true,
            'deleted' => $order_count,
            'oldest_date' => $oldest_date,
            'total_amount' => $total_amount
        ]);
        exit();
        
    } elseif($action === 'cleanup') {
        // Perform the actual cleanup
        $thirty_days_ago = date('Y-m-d H:i:s', strtotime('-30 days'));
        $user_id = $_SESSION['user_id'];
        
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // Get order IDs to delete
            $get_ids_sql = "SELECT id FROM orders 
                            WHERE created_at < '$thirty_days_ago' 
                            AND status IN ('completed', 'cancelled')
                            AND user_id = $user_id";
            
            $ids_result = $conn->query($get_ids_sql);
            
            if(!$ids_result) {
                throw new Exception("Error fetching order IDs: " . $conn->error);
            }
            
            $order_ids = [];
            while($row = $ids_result->fetch_assoc()) {
                $order_ids[] = $row['id'];
            }
            
            $deleted_count = 0;
            
            if(count($order_ids) > 0) {
                $ids_string = implode(',', $order_ids);
                
                // Delete order items first
                $delete_items_sql = "DELETE FROM order_items WHERE order_id IN ($ids_string)";
                if(!$conn->query($delete_items_sql)) {
                    throw new Exception("Error deleting order items: " . $conn->error);
                }
                
                // Delete orders
                $delete_orders_sql = "DELETE FROM orders 
                                     WHERE created_at < '$thirty_days_ago' 
                                     AND status IN ('completed', 'cancelled')
                                     AND user_id = $user_id";
                
                if(!$conn->query($delete_orders_sql)) {
                    throw new Exception("Error deleting orders: " . $conn->error);
                }
                
                $deleted_count = $conn->affected_rows;
            }
            
            // Commit transaction
            $conn->commit();
            
            echo json_encode([
                'success' => true,
                'message' => "Successfully deleted $deleted_count old orders",
                'deleted' => $deleted_count
            ]);
            
        } catch(Exception $e) {
            // Rollback transaction on error
            $conn->rollback();
            throw $e;
        }
        exit();
        
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        exit();
    }
    
} catch(Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

$conn->close();
?>
