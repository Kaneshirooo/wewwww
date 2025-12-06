<?php
session_start();
include_once 'db_connect.php';

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_url'] = $_SERVER['REQUEST_URI'];
    header("Location: login.php");
    exit();
}

// Get product ID from URL parameter
if(!isset($_GET['id'])) {
    header("Location: products.php");
    exit();
}

$product_id = intval($_GET['id']);
$sql = "SELECT * FROM products WHERE id = $product_id";
$result = $conn->query($sql);

if($result->num_rows == 0) {
    header("Location: products.php");
    exit();
}

$product = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Café Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <div class="container mt-5 mb-5">
        <div class="card">
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-5">
                        <img src="<?php echo htmlspecialchars($product['image']); ?>" class="img-fluid rounded" alt="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                    <div class="col-md-7">
                        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                        <p class="lead"><?php echo htmlspecialchars($product['description']); ?></p>
                        
                        <div class="mb-3">
                            <h3 class="text-primary">Base Price: ₱<?php echo number_format($product['price'], 2); ?></h3>
                        </div>
                        
                        <form action="add_to_cart.php" method="POST" id="addToCartForm" class="mb-4">
                            <input type="hidden" name="product_id" value="<?php echo intval($product['id']); ?>">
                            
                            <!-- SIZE SELECTION -->
                            <div class="mb-4">
                                <label class="form-label"><strong>Select Size:</strong></label>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="size" value="Regular" id="sizeRegular" checked onchange="updatePrice()">
                                            <label class="form-check-label" for="sizeRegular">
                                                Regular (Base Price)
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="size" value="Large" id="sizeLarge" onchange="updatePrice()">
                                            <label class="form-check-label" for="sizeLarge">
                                                Large (+15%)
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="size" value="Extra Large" id="sizeXL" onchange="updatePrice()">
                                            <label class="form-check-label" for="sizeXL">
                                                Extra Large (+30%)
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- SWEETNESS LEVEL (Coffee only) -->
                            <?php if($product['category'] == 'coffee'): ?>
                            <div class="mb-4">
                                <label for="sweetness" class="form-label"><strong>Sweetness Level:</strong></label>
                                <select name="sweetness" id="sweetness" class="form-select" onchange="updatePrice()">
                                    <option value="Normal">Normal Sweetness</option>
                                    <option value="Less Sweet">Less Sweet</option>
                                    <option value="Extra Sweet">Extra Sweet</option>
                                    <option value="No Sugar">No Sugar</option>
                                </select>
                            </div>
                            <?php else: ?>
                            <input type="hidden" name="sweetness" value="N/A">
                            <?php endif; ?>
                            
                            <!-- ADD EXTRAS -->
                            <div class="mb-4">
                                <label><strong>Add Extras (Optional):</strong></label>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input extra-check" type="checkbox" name="extras" value="Extra Shot" id="extraShot" data-price="20" onchange="updatePrice()">
                                            <label class="form-check-label" for="extraShot">
                                                Extra Shot (+₱20)
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input extra-check" type="checkbox" name="extras" value="Extra Cream" id="extraCream" data-price="10" onchange="updatePrice()">
                                            <label class="form-check-label" for="extraCream">
                                                Extra Cream (+₱10)
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-check">
                                            <input class="form-check-input extra-check" type="checkbox" name="extras" value="Whipped Cream" id="whippedCream" data-price="15" onchange="updatePrice()">
                                            <label class="form-check-label" for="whippedCream">
                                                Whipped Cream (+₱15)
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- QUANTITY -->
                            <div class="mb-4">
                                <label for="quantity" class="form-label"><strong>Quantity:</strong></label>
                                <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" max="10">
                            </div>
                            
                            <!-- PRICE DISPLAY -->
                            <div class="mb-4 p-3 bg-light rounded">
                                <h4>Final Price: ₱<span id="finalPrice"><?php echo number_format($product['price'], 2); ?></span></h4>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="bi bi-cart-plus"></i> Add to Cart
                            </button>
                        </form>
                        
                        <a href="products.php?category=<?php echo htmlspecialchars($product['category']); ?>" class="btn btn-outline-secondary w-100">
                            <i class="bi bi-arrow-left"></i> Back to Menu
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let basePrice = <?php echo floatval($product['price']); ?>;
        
        function updatePrice() {
            // Get selected size
            const sizeElement = document.querySelector('input[name="size"]:checked');
            const size = sizeElement ? sizeElement.value : 'Regular';
            
            // Calculate size multiplier
            let price = basePrice;
            if(size === 'Large') price *= 1.15;
            else if(size === 'Extra Large') price *= 1.30;
            
            // Add extras cost
            const extras = document.querySelectorAll('.extra-check:checked');
            extras.forEach(extra => {
                price += parseFloat(extra.getAttribute('data-price'));
            });
            
            // Update display
            document.getElementById('finalPrice').textContent = price.toFixed(2);
        }
    </script>
</body>
</html>
