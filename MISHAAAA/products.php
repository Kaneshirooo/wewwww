<?php
session_start();
include_once 'db_connect.php';

// Enhanced function to get highly specific product images with 100% coverage
function getProductImage($name, $category) {
    $name = strtolower(trim($name));
    $category = strtolower(trim($category));
    
    // COFFEE CATEGORY - Every coffee type gets a specific image
    if($category == 'coffee' || strpos($name, 'coffee') !== false) {
        
        // ESPRESSO FAMILY
        if(strpos($name, 'espresso') !== false) {
            if(strpos($name, 'double') !== false || strpos($name, 'doppio') !== false) 
                return 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'lungo') !== false) 
                return 'https://images.unsplash.com/photo-1497935586351-b67a49e012bf?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'ristretto') !== false) 
                return 'https://images.unsplash.com/photo-1510707577719-ae7c14805e3a?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1510707577719-ae7c14805e3a?w=400&h=400&fit=crop&auto=format';
        }
        
        // AMERICANO
        if(strpos($name, 'americano') !== false) {
            if(strpos($name, 'iced') !== false) 
                return 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1497935586351-b67a49e012bf?w=400&h=400&fit=crop&auto=format';
        }
        
        // LATTE FAMILY
        if(strpos($name, 'latte') !== false) {
            if(strpos($name, 'vanilla') !== false) 
                return 'https://images.unsplash.com/photo-1570968915860-54d5c301fa9f?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'caramel') !== false) 
                return 'https://images.unsplash.com/photo-1485808191679-5f86510681a2?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'hazelnut') !== false) 
                return 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'coconut') !== false) 
                return 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'pea') !== false || strpos($name, 'butterfly') !== false) 
                return 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1561047029-3000c68339ca?w=400&h=400&fit=crop&auto=format';
        }
        
        // CAPPUCCINO FAMILY
        if(strpos($name, 'cappuccino') !== false) {
            if(strpos($name, 'dry') !== false) 
                return 'https://images.unsplash.com/photo-1545665225-b23b99e4d45e?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'wet') !== false) 
                return 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'iced') !== false) 
                return 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'caramel') !== false) 
                return 'https://images.unsplash.com/photo-1485808191679-5f86510681a2?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=400&h=400&fit=crop&auto=format';
        }
        
        // MATCHA FAMILY
        if(strpos($name, 'matcha') !== false) {
            if(strpos($name, 'blue') !== false) 
                return 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'blueberry') !== false) 
                return 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w=400&h=400&fit=crop&auto=format';
        }
        
        // MILK DRINKS
        if(strpos($name, 'milk') !== false) {
            if(strpos($name, 'blueberry') !== false) 
                return 'https://images.unsplash.com/photo-1570968915860-54d5c301fa9f?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'chocolate') !== false) 
                return 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1570968915860-54d5c301fa9f?w=400&h=400&fit=crop&auto=format';
        }
        
        // MOCHA FAMILY
        if(strpos($name, 'mocha') !== false) {
            if(strpos($name, 'white') !== false) 
                return 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'dark') !== false) 
                return 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'iced') !== false) 
                return 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'delight') !== false) 
                return 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=400&fit=crop&auto=format';
        }
        
        // ICED COFFEE
        if(strpos($name, 'iced') !== false && strpos($name, 'coffee') !== false) {
            return 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&h=400&fit=crop&auto=format';
        }
        
        // DEFAULT COFFEE - Any coffee not matched above
        return 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400&h=400&fit=crop&auto=format';
    }
    
    // PASTRY CATEGORY - Every pastry type gets a specific image
    if($category == 'pastry' || strpos($name, 'pastry') !== false) {
        
        // CROISSANT FAMILY
        if(strpos($name, 'croissant') !== false) {
            if(strpos($name, 'chocolate') !== false || strpos($name, 'pain au chocolat') !== false) 
                return 'https://images.unsplash.com/photo-1549903072-7e6e0bedb7fb?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'almond') !== false) 
                return 'https://images.unsplash.com/photo-1586444248902-5f86510681a2?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'ham') !== false || strpos($name, 'cheese') !== false) 
                return 'https://images.unsplash.com/photo-1549931319-a545dcf3bc73?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'butter') !== false || strpos($name, 'plain') !== false) 
                return 'https://images.unsplash.com/photo-1555507036-ab794f4afe5e?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1555507036-ab794f4afe5e?w=400&h=400&fit=crop&auto=format';
        }
        
        // MUFFIN FAMILY
        if(strpos($name, 'muffin') !== false) {
            if(strpos($name, 'blueberry') !== false) 
                return 'https://images.unsplash.com/photo-1607958996333-41aef7caefaa?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'chocolate') !== false) 
                return 'https://images.unsplash.com/photo-1586985289688-ca3cf47d3e6e?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'banana') !== false) 
                return 'https://images.unsplash.com/photo-1571115764595-644a1f56a55c?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'bran') !== false) 
                return 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'lemon') !== false) 
                return 'https://images.unsplash.com/photo-1571115764595-644a1f56a55c?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1607958996333-41aef7caefaa?w=400&h=400&fit=crop&auto=format';
        }
        
        // DONUT FAMILY
        if(strpos($name, 'donut') !== false || strpos($name, 'doughnut') !== false) {
            if(strpos($name, 'glazed') !== false) 
                return 'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'chocolate') !== false) 
                return 'https://images.unsplash.com/photo-1576618148400-f54bed99fcfd?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'sprinkles') !== false || strpos($name, 'rainbow') !== false) 
                return 'https://images.unsplash.com/photo-1527515637462-cff94eecc1ac?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'jelly') !== false || strpos($name, 'filled') !== false) 
                return 'https://images.unsplash.com/photo-1576618148400-f54bed99fcfd?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=400&h=400&fit=crop&auto=format';
        }
        
        // CAKE FAMILY
        if(strpos($name, 'cake') !== false) {
            if(strpos($name, 'chocolate') !== false) 
                return 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'vanilla') !== false) 
                return 'https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'red velvet') !== false) 
                return 'https://images.unsplash.com/photo-1586985289688-ca3cf47d3e6e?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'cheesecake') !== false) 
                return 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'carrot') !== false) 
                return 'https://images.unsplash.com/photo-1621303837174-89787a7d4729?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'lemon') !== false) 
                return 'https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=400&h=400&fit=crop&auto=format';
        }
        
        // COOKIE FAMILY
        if(strpos($name, 'cookie') !== false) {
            if(strpos($name, 'chocolate chip') !== false) 
                return 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'oatmeal') !== false) 
                return 'https://images.unsplash.com/photo-1558961363-fa8fdf82db35?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'sugar') !== false) 
                return 'https://images.unsplash.com/photo-1548365328-8c6db3220e4c?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'snickerdoodle') !== false) 
                return 'https://images.unsplash.com/photo-1548365328-8c6db3220e4c?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1499636136210-6f4ee915583e?w=400&h=400&fit=crop&auto=format';
        }
        
        // ROLL FAMILY
        if(strpos($name, 'roll') !== false) {
            if(strpos($name, 'cinnamon') !== false) 
                return 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1555507036-ab794f4afe5e?w=400&h=400&fit=crop&auto=format';
        }
        
        // CHEESECAKE
        if(strpos($name, 'cheesecake') !== false) {
            return 'https://images.unsplash.com/photo-1533134242443-d4fd215305ad?w=400&h=400&fit=crop&auto=format';
        }
        
        // DEFAULT PASTRY - Any pastry not matched above
        return 'https://images.unsplash.com/photo-1555507036-ab794f4afe5e?w=400&h=400&fit=crop&auto=format';
    }
    
    // FALLBACK BASED ON KEYWORDS (if category is not set properly)
    if(strpos($name, 'coffee') !== false || strpos($name, 'espresso') !== false || 
       strpos($name, 'latte') !== false || strpos($name, 'cappuccino') !== false) {
        return 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400&h=400&fit=crop&auto=format';
    }
    
    if(strpos($name, 'cake') !== false || strpos($name, 'muffin') !== false || 
       strpos($name, 'cookie') !== false || strpos($name, 'bread') !== false) {
        return 'https://images.unsplash.com/photo-1555507036-ab794f4afe5e?w=400&h=400&fit=crop&auto=format';
    }
    
    // ABSOLUTE FALLBACK - Default food image
    return 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400&h=400&fit=crop&auto=format';
}

// Get category filter
$category_filter = isset($_GET['category']) ? $_GET['category'] : '';
$search_filter = isset($_GET['search']) ? $_GET['search'] : '';

// Build SQL query
$sql = "SELECT * FROM products WHERE 1=1";
if($category_filter) {
    $sql .= " AND category = '" . $conn->real_escape_string($category_filter) . "'";
}
if($search_filter) {
    $sql .= " AND (name LIKE '%" . $conn->real_escape_string($search_filter) . "%' OR description LIKE '%" . $conn->real_escape_string($search_filter) . "%')";
}
$sql .= " ORDER BY category, name";

$products_result = $conn->query($sql);

// Handle add to cart
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_to_cart'])) {
    if(!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
    
    $user_id = $_SESSION['user_id'];
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    
    $size = isset($_POST['size']) ? $_POST['size'] : 'Regular';
    $sweetness = isset($_POST['sweetness']) ? $_POST['sweetness'] : 'Normal';
    $extras = isset($_POST['extras']) ? implode(',', $_POST['extras']) : '';
    
    // Check if item already in cart
    $check_sql = "SELECT * FROM cart WHERE user_id = $user_id AND product_id = $product_id";
    $check_result = $conn->query($check_sql);
    
    if($check_result->num_rows > 0) {
        // Update quantity
        $update_sql = "UPDATE cart SET quantity = quantity + $quantity WHERE user_id = $user_id AND product_id = $product_id";
        $conn->query($update_sql);
    } else {
        // Add new item
        $insert_sql = "INSERT INTO cart (user_id, product_id, quantity) VALUES ($user_id, $product_id, $quantity)";
        $conn->query($insert_sql);
    }
    
    $success = "Item added to cart successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $category_filter ? ucfirst($category_filter) . ' Menu' : 'Menu'; ?> - Café Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: linear-gradient(135deg, #f8f5f2 0%, #e8e0d7 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .menu-header {
            background: linear-gradient(135deg, #432818 0%, #6f4e37 50%, #8b5a3c 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
        }
        
        .menu-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .menu-subtitle {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        .search-section {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 20px rgba(67, 40, 24, 0.1);
        }
        
        .search-box {
            border: 2px solid #6f4e37;
            border-radius: 25px;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
        }
        
        .search-btn {
            background: linear-gradient(135deg, #6f4e37, #432818);
            border: none;
            border-radius: 25px;
            padding: 0.75rem 2rem;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .search-btn:hover {
            background: linear-gradient(135deg, #8b5a3c, #6f4e37);
            transform: translateY(-2px);
            color: white;
        }
        
        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(67, 40, 24, 0.15);
            transition: all 0.3s ease;
            height: 100%;
            margin-bottom: 2rem;
            cursor: pointer;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(67, 40, 24, 0.25);
        }
        
        /* Add image placeholder and loading styles */
        .product-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.3s ease;
            background: linear-gradient(135deg, #f0ebe5 0%, #e8ddd2 100%);
            display: block;
        }
        
        .product-image.loading {
            background: linear-gradient(90deg, #f0ebe5 0%, #e8ddd2 50%, #f0ebe5 100%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }
        
        @keyframes shimmer {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        
        .product-card:hover .product-image {
            transform: scale(1.05);
        }
        
        .product-category-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: linear-gradient(135deg, #6f4e37, #432818);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
            z-index: 2;
        }
        
        .product-info {
            padding: 1.5rem;
        }
        
        .product-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: #432818;
            margin-bottom: 0.5rem;
        }
        
        .product-description {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            line-height: 1.5;
        }
        
        .product-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: #d32f2f;
            margin-bottom: 1rem;
        }
        
        .order-btn {
            background: linear-gradient(135deg, #6f4e37, #432818);
            border: none;
            border-radius: 15px;
            padding: 0.75rem 1.5rem;
            color: white;
            font-weight: 600;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .order-btn:hover {
            background: linear-gradient(135deg, #8b5a3c, #6f4e37);
            transform: translateY(-2px);
            color: white;
        }
        
        .quantity-input {
            border: 2px solid #6f4e37;
            border-radius: 10px;
            padding: 0.5rem;
            width: 80px;
            text-align: center;
            margin-right: 0.5rem;
        }
        
        .image-container {
            position: relative;
            overflow: hidden;
        }
        
        .image-container::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.1) 100%);
            pointer-events: none;
        }
        
        .no-products {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(67, 40, 24, 0.15);
        }
        
        .add-products-btn {
            background: linear-gradient(135deg, #28a745, #20c997);
            border: none;
            border-radius: 15px;
            padding: 0.75rem 2rem;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .add-products-btn:hover {
            background: linear-gradient(135deg, #20c997, #28a745);
            transform: translateY(-2px);
            color: white;
        }
        
        /* Add styles for product details modal */
        .product-details-modal .modal-content {
            border-radius: 20px;
            border: none;
            overflow: hidden;
        }
        
        .product-details-modal .modal-header {
            background: linear-gradient(135deg, #6f4e37, #432818);
            color: white;
            border: none;
            padding: 1.5rem;
        }
        
        .product-details-modal .modal-body {
            padding: 2rem;
            max-height: 70vh;
            overflow-y: auto;
        }
        
        .option-group {
            margin-bottom: 1.5rem;
        }
        
        .option-label {
            font-weight: 600;
            color: #432818;
            margin-bottom: 0.5rem;
            display: block;
        }
        
        .option-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
            padding: 0.5rem;
            border-radius: 8px;
            background: #f8f5f2;
        }
        
        .option-item input[type="radio"],
        .option-item input[type="checkbox"] {
            margin-right: 0.75rem;
            cursor: pointer;
            accent-color: #6f4e37;
        }
        
        .option-item label {
            margin: 0;
            cursor: pointer;
            flex: 1;
        }
        
        .option-item:hover {
            background: #f0ebe5;
        }
        
        /* Update product modal image loading with proper fallback */
        .product-modal-image {
            width: 100%;
            max-height: 300px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #f0ebe5 0%, #e8ddd2 100%);
            display: block;
        }
        
        .product-modal-image.loading {
            background: linear-gradient(90deg, #f0ebe5 0%, #e8ddd2 50%, #f0ebe5 100%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <!-- Menu Header -->
    <div class="menu-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="menu-title">
                        <?php if($category_filter == 'coffee'): ?>
                            ☕ Coffee Menu
                        <?php elseif($category_filter == 'pastry'): ?>
                            🥐 Pastries Menu
                        <?php else: ?>
                            🍽️ Our Menu
                        <?php endif; ?>
                    </h1>
                    <p class="menu-subtitle">Discover our premium selection of freshly brewed coffee and artisanal pastries</p>
                </div>
                <div class="col-md-4 text-end">
                    <img src="<?php echo $category_filter == 'pastry' ? 'https://images.unsplash.com/photo-1555507036-ab794f4afe5e?w=200&h=200&fit=crop' : 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=200&h=200&fit=crop'; ?>" 
                         alt="<?php echo $category_filter ? ucfirst($category_filter) : 'Menu'; ?>" class="img-fluid rounded-circle" style="max-width: 150px; border: 3px solid rgba(255,255,255,0.3);" onload="this.style.opacity='1'" onerror="this.src='https://via.placeholder.com/150?text=Menu'" style="opacity:0;transition:opacity 0.3s;">
                </div>
            </div>
        </div>
    </div>
    
    <div class="container">
        <?php if(isset($success)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i><?php echo $success; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Search Section -->
        <div class="search-section">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <form method="GET" class="d-flex gap-2">
                        <?php if($category_filter): ?>
                            <input type="hidden" name="category" value="<?php echo $category_filter; ?>">
                        <?php endif; ?>
                        <input type="text" name="search" class="form-control search-box" 
                               placeholder="Search our delicious menu..." value="<?php echo htmlspecialchars($search_filter); ?>">
                        <button type="submit" class="btn search-btn">
                            <i class="bi bi-search"></i> Search
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Products Grid -->
        <div class="row">
            <?php if($products_result->num_rows > 0): ?>
                <?php while($product = $products_result->fetch_assoc()): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="product-card" data-bs-toggle="modal" data-bs-target="#productModal<?php echo $product['id']; ?>">
                            <div class="image-container">
                                <!-- Add proper image loading with error handling and fallback -->
                                <img src="<?php echo getProductImage($product['name'], $product['category']); ?>" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     class="product-image loading"
                                     loading="lazy"
                                     onerror="this.src='https://via.placeholder.com/400?text=<?php echo urlencode($product['name']); ?>'"
                                     onload="this.classList.remove('loading')">
                                <span class="product-category-badge">
                                    <?php echo $product['category'] == 'coffee' ? '☕' : '🥐'; ?> 
                                    <?php echo ucfirst($product['category']); ?>
                                </span>
                            </div>
                            <div class="product-info">
                                <h3 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h3>
                                <p class="product-description"><?php echo htmlspecialchars($product['description']); ?></p>
                                <div class="product-price">₱<?php echo number_format($product['price'], 2); ?></div>
                                
                                <button type="button" class="btn order-btn" data-bs-toggle="modal" data-bs-target="#productModal<?php echo $product['id']; ?>">
                                    <i class="bi bi-eye me-2"></i>View Details
                                </button>
                            </div>
                        </div>
                        
                        <!-- Product Details Modal with options like FoodPanda -->
                        <div class="modal fade product-details-modal" id="productModal<?php echo $product['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="post" action="products.php">
                                        <div class="modal-body">
                                            <!-- Add proper image handling in modal -->
                                            <img src="<?php echo getProductImage($product['name'], $product['category']); ?>" 
                                                 alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                                 class="product-modal-image loading"
                                                 loading="lazy"
                                                 onerror="this.src='https://via.placeholder.com/500?text=<?php echo urlencode($product['name']); ?>'"
                                                 onload="this.classList.remove('loading')">
                                            
                                            <p class="lead"><?php echo htmlspecialchars($product['description']); ?></p>
                                            
                                            <h6 class="fw-bold mb-2">Price: <span class="text-danger">₱<?php echo number_format($product['price'], 2); ?></span></h6>
                                            
                                            <!-- Size Options -->
                                            <div class="option-group">
                                                <label class="option-label"><i class="bi bi-cup-hot me-2"></i>Size</label>
                                                <div class="option-item">
                                                    <input type="radio" id="size_regular<?php echo $product['id']; ?>" name="size" value="Regular" checked>
                                                    <label for="size_regular<?php echo $product['id']; ?>">Regular</label>
                                                </div>
                                                <div class="option-item">
                                                    <input type="radio" id="size_large<?php echo $product['id']; ?>" name="size" value="Large">
                                                    <label for="size_large<?php echo $product['id']; ?>">Large</label>
                                                </div>
                                                <div class="option-item">
                                                    <input type="radio" id="size_extra<?php echo $product['id']; ?>" name="size" value="Extra Large">
                                                    <label for="size_extra<?php echo $product['id']; ?>">Extra Large</label>
                                                </div>
                                            </div>
                                            
                                            <!-- Sweetness Level (for beverages) -->
                                            <?php if($product['category'] == 'coffee'): ?>
                                            <div class="option-group">
                                                <label class="option-label"><i class="bi bi-sugar me-2"></i>Sweetness Level</label>
                                                <div class="option-item">
                                                    <input type="radio" id="sweet_less<?php echo $product['id']; ?>" name="sweetness" value="Less Sweet">
                                                    <label for="sweet_less<?php echo $product['id']; ?>">Less Sweet</label>
                                                </div>
                                                <div class="option-item">
                                                    <input type="radio" id="sweet_normal<?php echo $product['id']; ?>" name="sweetness" value="Normal" checked>
                                                    <label for="sweet_normal<?php echo $product['id']; ?>">Normal Sweet</label>
                                                </div>
                                                <div class="option-item">
                                                    <input type="radio" id="sweet_extra<?php echo $product['id']; ?>" name="sweetness" value="Extra Sweet">
                                                    <label for="sweet_extra<?php echo $product['id']; ?>">Extra Sweet</label>
                                                </div>
                                            </div>
                                            
                                            <!-- Extras (Extra shots, etc.) -->
                                            <div class="option-group">
                                                <label class="option-label"><i class="bi bi-plus-circle me-2"></i>Add Extras</label>
                                                <div class="option-item">
                                                    <input type="checkbox" id="extra_shot<?php echo $product['id']; ?>" name="extras[]" value="Extra Shot">
                                                    <label for="extra_shot<?php echo $product['id']; ?>">Extra Shot (+₱20)</label>
                                                </div>
                                                <div class="option-item">
                                                    <input type="checkbox" id="extra_cream<?php echo $product['id']; ?>" name="extras[]" value="Extra Cream">
                                                    <label for="extra_cream<?php echo $product['id']; ?>">Extra Cream (+₱10)</label>
                                                </div>
                                                <div class="option-item">
                                                    <input type="checkbox" id="extra_whip<?php echo $product['id']; ?>" name="extras[]" value="Whipped Cream">
                                                    <label for="extra_whip<?php echo $product['id']; ?>">Whipped Cream (+₱15)</label>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="modal-footer">
                                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                            <div class="d-flex gap-2 w-100">
                                                <div class="input-group">
                                                    <button type="button" class="btn btn-outline-secondary" onclick="decrementQuantity(this)">-</button>
                                                    <input type="number" name="quantity" class="form-control text-center" value="1" min="1" max="10" style="max-width: 80px;">
                                                    <button type="button" class="btn btn-outline-secondary" onclick="incrementQuantity(this)">+</button>
                                                </div>
                                                <?php if(isset($_SESSION['user_id'])): ?>
                                                    <button type="submit" name="add_to_cart" class="btn order-btn flex-grow-1">
                                                        <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                                    </button>
                                                <?php else: ?>
                                                    <a href="login.php" class="btn order-btn flex-grow-1">
                                                        <i class="bi bi-box-arrow-in-right me-2"></i>Login to Order
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="no-products">
                        <i class="bi bi-cup-hot" style="font-size: 4rem; color: #8b5a3c;"></i>
                        <h3 style="color: #432818; margin-top: 1rem;">
                            <?php if($category_filter == 'pastry'): ?>
                                No pastries found
                            <?php elseif($category_filter == 'coffee'): ?>
                                No coffee found
                            <?php else: ?>
                                No products found
                            <?php endif; ?>
                        </h3>
                        <p class="text-muted">
                            <?php if($search_filter): ?>
                                Try adjusting your search criteria.
                            <?php else: ?>
                                <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                                    Add some products to get started!
                                <?php else: ?>
                                    Check back soon for our delicious offerings!
                                <?php endif; ?>
                            <?php endif; ?>
                        </p>
                        
                        <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                            <div class="mt-3">
                                <a href="add_sample_products.php" class="add-products-btn me-2">
                                    <i class="bi bi-plus-circle me-2"></i>Add Sample Products
                                </a>
                                <a href="manage_products.php" class="btn search-btn">
                                    <i class="bi bi-gear me-2"></i>Manage Products
                                </a>
                            </div>
                        <?php else: ?>
                            <a href="products.php" class="btn search-btn">
                                <i class="bi bi-arrow-left me-2"></i>View All Products
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function setupImageLoading() {
            const images = document.querySelectorAll('.product-image, .product-modal-image');
            images.forEach(img => {
                // Add loading class by default if the image is not already loaded
                if (!img.complete) {
                    img.classList.add('loading');
                    // Set opacity to 0 initially for fade-in effect
                    img.style.opacity = '0';
                    img.style.transition = 'opacity 0.3s ease';
                }
                
                // Handle successful load
                img.addEventListener('load', function() {
                    this.classList.remove('loading');
                    this.style.opacity = '1'; // Fade in the loaded image
                });
                
                // Handle errors
                img.addEventListener('error', function() {
                    this.classList.remove('loading');
                    console.warn('Image failed to load, using fallback');
                    // The 'onerror' attribute in HTML will handle setting the fallback src
                    // We ensure the 'loading' class is removed so shimmer effect stops
                });
            });
        }
        
        // Setup on page load and modal show
        document.addEventListener('DOMContentLoaded', setupImageLoading);
        document.addEventListener('shown.bs.modal', setupImageLoading);
        
        function incrementQuantity(btn) {
            const input = btn.parentElement.querySelector('input[type="number"]');
            if (input.value < 10) {
                input.value = parseInt(input.value) + 1;
            }
        }
        
        function decrementQuantity(btn) {
            const input = btn.parentElement.querySelector('input[type="number"]');
            if (input.value > 1) {
                input.value = parseInt(input.value) - 1;
            }
        }
        
        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>
