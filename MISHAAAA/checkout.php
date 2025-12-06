<?php
session_start();
include_once 'db_connect.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if($_SESSION['role'] != 'customer') {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get user details
$user_sql = "SELECT * FROM users WHERE id = $user_id";
$user_result = $conn->query($user_sql);
$user = $user_result->fetch_assoc();

// Get cart items
$cart_sql = "SELECT c.*, p.name, p.price 
             FROM cart c 
             JOIN products p ON c.product_id = p.id 
             WHERE c.user_id = $user_id";
$cart_result = $conn->query($cart_sql);

$total = 0;
$cart_items = [];
while($item = $cart_result->fetch_assoc()) {
    $cart_items[] = $item;
    $total += $item['price'] * $item['quantity'];
}

// Handle checkout submission
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['place_order'])) {
    $payment_method = $conn->real_escape_string($_POST['payment_method']);
    $delivery_fee = 50;
    $service_fee = 15;
    $final_total = $total + $delivery_fee + $service_fee;
    
    // Insert order
    $order_sql = "INSERT INTO orders (user_id, total_amount, payment_method, status, created_at) 
                  VALUES ($user_id, $final_total, '$payment_method', 'pending', NOW())";
    
    if($conn->query($order_sql) === TRUE) {
        $order_id = $conn->insert_id;
        
        // Insert order items
        foreach($cart_items as $item) {
            $product_id = $item['product_id'];
            $quantity = $item['quantity'];
            $price = $item['price'];
            
            $order_item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                             VALUES ($order_id, $product_id, $quantity, $price)";
            $conn->query($order_item_sql);
        }
        
        // Clear cart
        $clear_cart_sql = "DELETE FROM cart WHERE user_id = $user_id";
        $conn->query($clear_cart_sql);
        
        // Redirect to order confirmation
        header("Location: orders.php?order_id=$order_id&status=success");
        exit();
    } else {
        $error = "Error placing order: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Café Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .checkout-page { background: #f8f5f2; min-height: 100vh; padding: 2rem 0; }
        .checkout-header { background: linear-gradient(135deg, #432818 0%, #6f4e37 100%); color: white; padding: 2rem 0; margin-bottom: 2rem; }
        .checkout-card { background: white; border-radius: 15px; padding: 2rem; box-shadow: 0 5px 15px rgba(67, 40, 24, 0.1); margin-bottom: 2rem; }
        .order-summary { background: #f8f5f2; border-radius: 10px; padding: 1.5rem; }
        .payment-option { border: 2px solid #e0d5c7; border-radius: 10px; padding: 1rem; margin-bottom: 1rem; cursor: pointer; transition: all 0.3s; }
        .payment-option:hover { border-color: #6f4e37; background: rgba(111, 78, 55, 0.05); }
        .payment-option.selected { border-color: #6f4e37; background: rgba(111, 78, 55, 0.1); }
        .order-item { border-bottom: 1px solid #e0d5c7; padding: 1rem 0; }
        .order-item:last-child { border-bottom: none; }
        .summary-row { display: flex; justify-content: space-between; padding: 0.5rem 0; }
        .total-row { border-top: 2px solid #432818; padding-top: 1rem; font-weight: 700; font-size: 1.2rem; }
    </style>
</head>
<body class="checkout-page">
    <?php include 'header.php'; ?>
    
    <div class="checkout-header">
        <div class="container">
            <h1><i class="bi bi-credit-card me-2"></i>Checkout</h1>
            <p class="mb-0">Complete your order</p>
        </div>
    </div>
    
    <div class="container">
        <?php if(isset($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if(count($cart_items) > 0): ?>
        <div class="row">
            <div class="col-lg-8">
                <!-- Delivery Address Section -->
                <div class="checkout-card">
                    <h5 class="mb-3"><i class="bi bi-geo-alt me-2"></i>Delivery Address</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" value="<?php echo $user['username']; ?>" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" value="<?php echo $user['email']; ?>" readonly>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" value="<?php echo $user['phone'] ?? '+63 912 345 6789'; ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" class="form-control" value="<?php echo $user['address'] ?? '123 Coffee Street, Manila'; ?>">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Special Instructions (Optional)</label>
                            <textarea class="form-control" rows="2" placeholder="Any special requests..."></textarea>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Method Section -->
                <div class="checkout-card">
                    <h5 class="mb-3"><i class="bi bi-wallet2 me-2"></i>Payment Method</h5>
                    <form method="post">
                        <div class="payment-option selected" onclick="selectPayment('cash', this)">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="cash" value="Cash on Delivery" checked>
                                <label class="form-check-label" for="cash">
                                    <strong>Cash on Delivery</strong>
                                    <br><small class="text-muted">Pay when your order arrives</small>
                                </label>
                            </div>
                        </div>
                        
                        <div class="payment-option" onclick="selectPayment('card', this)">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="card" value="Credit/Debit Card">
                                <label class="form-check-label" for="card">
                                    <strong><i class="bi bi-credit-card me-2"></i>Credit/Debit Card</strong>
                                    <br><small class="text-muted">Visa, Mastercard, or other card</small>
                                </label>
                            </div>
                        </div>
                        
                        <div class="payment-option" onclick="selectPayment('online', this)">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="online" value="Online Payment">
                                <label class="form-check-label" for="online">
                                    <strong><i class="bi bi-phone me-2"></i>Online Payment</strong>
                                    <br><small class="text-muted">GCash, PayMaya, or Bank Transfer</small>
                                </label>
                            </div>
                        </div>
                        
                        <div class="alert alert-info mt-3">
                            <i class="bi bi-info-circle me-2"></i>
                            All transactions are secure and encrypted.
                        </div>
                </div>
            </div>
            
            <!-- Order Summary Sidebar -->
            <div class="col-lg-4">
                <div class="checkout-card" style="position: sticky; top: 2rem;">
                    <h5 class="mb-3"><i class="bi bi-receipt me-2"></i>Order Summary</h5>
                    
                    <div class="order-summary mb-3">
                        <?php foreach($cart_items as $item): ?>
                        <div class="order-item">
                            <div class="d-flex justify-content-between mb-2">
                                <strong><?php echo htmlspecialchars($item['name']); ?></strong>
                                <span>x<?php echo $item['quantity']; ?></span>
                            </div>
                            <div class="summary-row">
                                <span class="text-muted">₱<?php echo number_format($item['price'], 2); ?> each</span>
                                <strong>₱<?php echo number_format($item['price'] * $item['quantity'], 2); ?></strong>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="order-summary">
                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <span>₱<?php echo number_format($total, 2); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Delivery Fee:</span>
                            <span>₱50.00</span>
                        </div>
                        <div class="summary-row">
                            <span>Service Fee:</span>
                            <span>₱15.00</span>
                        </div>
                        <div class="summary-row total-row" style="color: #d9534f;">
                            <span>Total Amount:</span>
                            <span>₱<?php echo number_format($total + 65, 2); ?></span>
                        </div>
                    </div>
                    
                    <button type="submit" name="place_order" class="btn btn-primary btn-lg w-100 mt-4">
                        <i class="bi bi-check-circle me-2"></i>Place Order
                    </button>
                    <a href="cart.php" class="btn btn-outline-secondary w-100 mt-2">
                        <i class="bi bi-arrow-left me-2"></i>Back to Cart
                    </a>
                </div>
                    </form>
            </div>
        </div>
        <?php else: ?>
            <div class="alert alert-warning text-center py-5">
                <i class="bi bi-cart-x" style="font-size: 3rem;"></i>
                <h4 class="mt-3">Your cart is empty</h4>
                <p>Add items to your cart before checkout</p>
                <a href="index.php" class="btn btn-primary">Continue Shopping</a>
            </div>
        <?php endif; ?>
    </div>
    
    <?php include 'footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function selectPayment(method, element) {
            document.querySelectorAll('.payment-option').forEach(el => {
                el.classList.remove('selected');
            });
            element.classList.add('selected');
            document.getElementById(method).checked = true;
        }
    </script>
</body>
</html>
