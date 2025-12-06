<?php
session_start();

if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
    header("Location: dashboard.php");
    exit();
} elseif(isset($_SESSION['role']) && $_SESSION['role'] == 'rider') {
    header("Location: manage_orders.php");
    exit();
}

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
            if(strpos($name, 'matcha') !== false) 
                return 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1561047029-3000c6b36c1a?w=400&h=400&fit=crop&auto=format';
        }
        
        // CAPPUCCINO FAMILY
        if(strpos($name, 'cappuccino') !== false) {
            if(strpos($name, 'dry') !== false) 
                return 'https://images.unsplash.com/photo-1545665225-b2545dcf3bc73?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'wet') !== false) 
                return 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'iced') !== false) 
                return 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=400&h=400&fit=crop&auto=format';
        }
        
        // AMERICANO FAMILY
        if(strpos($name, 'americano') !== false) {
            if(strpos($name, 'iced') !== false) 
                return 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'long') !== false) 
                return 'https://images.unsplash.com/photo-1497935586351-b67a49e012bf?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1497935586351-b67a49e012bf?w=400&h=400&fit=crop&auto=format';
        }
        
        // MOCHA FAMILY
        if(strpos($name, 'mocha') !== false) {
            if(strpos($name, 'white') !== false) 
                return 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'dark') !== false) 
                return 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'iced') !== false) 
                return 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=400&fit=crop&auto=format';
        }
        
        // MACCHIATO FAMILY
        if(strpos($name, 'macchiato') !== false) {
            if(strpos($name, 'caramel') !== false) 
                return 'https://images.unsplash.com/photo-1509042239860-090222c6600c?w=400&h=400&fit=crop&auto=format'; // Corrected URL for Caramel Macchiato
            if(strpos($name, 'vanilla') !== false) 
                return 'https://images.unsplash.com/photo-1546173159-315724a31696?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?w=400&h=400&fit=crop&auto=format';
        }
        
        // COLD COFFEE DRINKS
        if(strpos($name, 'frappuccino') !== false || strpos($name, 'frappe') !== false) {
            if(strpos($name, 'chocolate') !== false || strpos($name, 'mocha') !== false) 
                return 'https://images.unsplash.com/photo-1572490122747-3968b75cc699?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'vanilla') !== false) 
                return 'https://images.unsplash.com/photo-1546173159-315724a31696?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'caramel') !== false) 
                return 'https://images.unsplash.com/photo-1485808191679-5f86510681a2?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&h=400&fit=crop&auto=format';
        }
        
        if(strpos($name, 'cold brew') !== false) {
            if(strpos($name, 'nitro') !== false) 
                return 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'vanilla') !== false) 
                return 'https://images.unsplash.com/photo-1570968915860-54d5c301fa9f?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&h=400&fit=crop&auto=format';
        }
        
        if(strpos($name, 'iced coffee') !== false || (strpos($name, 'iced') !== false && strpos($name, 'coffee') !== false)) {
            if(strpos($name, 'vanilla') !== false) 
                return 'https://images.unsplash.com/photo-1517701604599-bb29b565090c?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'caramel') !== false) 
                return 'https://images.unsplash.com/photo-1485808191679-5f86510681a2?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400&h=400&fit=crop&auto=format';
        }
        
        // SPECIALTY COFFEE
        if(strpos($name, 'turkish') !== false) 
            return 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=400&h=400&fit=crop&auto=format';
        if(strpos($name, 'french press') !== false) 
            return 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=400&h=400&fit=crop&auto=format';
        if(strpos($name, 'pour over') !== false) 
            return 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400&h=400&fit=crop&auto=format';
        if(strpos($name, 'drip') !== false) 
            return 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400&h=400&fit=crop&auto=format';
        
        // FLAVORED COFFEE
        if(strpos($name, 'vanilla') !== false) 
            return 'https://images.unsplash.com/photo-1570968915860-54d5c301fa9f?w=400&h=400&fit=crop&auto=format';
        if(strpos($name, 'caramel') !== false) 
            return 'https://images.unsplash.com/photo-1485808191679-5f86510681a2?w=400&h=400&fit=crop&auto=format';
        if(strpos($name, 'hazelnut') !== false) 
            return 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?w=400&h=400&fit=crop&auto=format';
        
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
                return 'https://images.unsplash.com/photo-1586444248902-2f64eddc13df?w=400&h=400&fit=crop&auto=format';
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
        
        // BAGEL FAMILY
        if(strpos($name, 'bagel') !== false) {
            if(strpos($name, 'everything') !== false) 
                return 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'sesame') !== false) 
                return 'https://images.unsplash.com/photo-1571167530149-c7b4d756a55c?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'plain') !== false) 
                return 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400&h=400&fit=crop&auto=format';
        }
        
        // SANDWICH FAMILY
        if(strpos($name, 'sandwich') !== false) {
            if(strpos($name, 'club') !== false) 
                return 'https://images.unsplash.com/photo-1553909489-cd47e0ef937f?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'grilled') !== false) 
                return 'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'panini') !== false) 
                return 'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1553909489-cd47e0ef937f?w=400&h=400&fit=crop&auto=format';
        }
        
        // BREAD FAMILY
        if(strpos($name, 'bread') !== false) {
            if(strpos($name, 'sourdough') !== false) 
                return 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'baguette') !== false) 
                return 'https://images.unsplash.com/photo-1549931319-a545dcf3bc73?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'focaccia') !== false) 
                return 'https://images.unsplash.com/photo-1549931319-a545dcf3bc73?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1509440159596-0249088772ff?w=400&h=400&fit=crop&auto=format';
        }
        
        // DANISH FAMILY
        if(strpos($name, 'danish') !== false) {
            if(strpos($name, 'cheese') !== false) 
                return 'https://images.unsplash.com/photo-1586444248902-2f64eddc13df?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'fruit') !== false || strpos($name, 'berry') !== false) 
                return 'https://images.unsplash.com/photo-1571115764595-644a1f56a55c?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1555507036-ab794f4afe5e?w=400&h=400&fit=crop&auto=format';
        }
        
        // SCONE FAMILY
        if(strpos($name, 'scone') !== false) {
            if(strpos($name, 'blueberry') !== false) 
                return 'https://images.unsplash.com/photo-1571115764595-644a1f56a55c?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'cranberry') !== false) 
                return 'https://images.unsplash.com/photo-1571115764595-644a1f56a55c?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1555507036-ab794f4afe5e?w=400&h=400&fit=crop&auto=format';
        }
        
        // PIE FAMILY
        if(strpos($name, 'pie') !== false) {
            if(strpos($name, 'apple') !== false) 
                return 'https://images.unsplash.com/photo-1621303837174-89787a7d4729?w=400&h=400&fit=crop&auto=format';
            if(strpos($name, 'cherry') !== false) 
                return 'https://images.unsplash.com/photo-1571115764595-644a1f56a55c?w=400&h=400&fit=crop&auto=format';
            return 'https://images.unsplash.com/photo-1621303837174-89787a7d4729?w=400&h=400&fit=crop&auto=format';
        }
        
        // TART FAMILY
        if(strpos($name, 'tart') !== false) {
            if(strpos($name, 'fruit') !== false) 
                return 'https://images.unsplash.com/photo-1571115764595-644a1f56a55c?w=400&h=400&fit=crop&auto=format';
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

// Get all products
$products_sql = "SELECT * FROM products ORDER BY category, name";
$products_result = $conn->query($products_sql);

// Handle add to cart with modal options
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

$sizePrices = [
    'Regular' => 0,
    'Large' => 20,
    'Extra Large' => 40
];

$extrasPrices = [
    'Extra Shot' => 20,
    'Extra Cream' => 10,
    'Whipped Cream' => 15
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etched Cafe☕ - Premium Coffee & Pastries</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #432818 0%, #6f4e37 50%, #8b5a3c 100%);
            color: white;
            padding: 4rem 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="coffee" patternUnits="userSpaceOnUse" width="20" height="20"><circle cx="10" cy="10" r="2" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23coffee)"/></svg>');
            opacity: 0.3;
        }
        
        .product-card {
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(67, 40, 24, 0.15);
            transition: all 0.3s ease;
            overflow: hidden;
            background: white;
            height: 100%;
            cursor: pointer;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(67, 40, 24, 0.25);
        }
        
        .product-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.3s ease;
            background: linear-gradient(135deg, #f0ebe5 0%, #e8ddd2 100%);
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
        
        .product-category {
            background: linear-gradient(135deg, #6f4e37, #432818);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
            position: absolute;
            top: 1rem;
            left: 1rem;
            z-index: 2;
        }
        
        .price-tag {
            font-size: 1.5rem;
            font-weight: 700;
            color: #432818;
        }
        
        .add-to-cart-btn {
            background: linear-gradient(135deg, #6f4e37, #432818);
            border: none;
            border-radius: 15px;
            padding: 0.75rem 1.5rem;
            color: white;
            font-weight: 600;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .add-to-cart-btn:hover {
            background: linear-gradient(135deg, #8b5a3c, #6f4e37);
            transform: translateY(-2px);
            color: white;
        }
        
        .quantity-selector {
            border: 2px solid #6f4e37;
            border-radius: 10px;
            padding: 0.5rem;
            width: 80px;
            text-align: center;
        }
        
        .section-title {
            color: #432818;
            font-weight: 700;
            margin-bottom: 3rem;
            position: relative;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #6f4e37, #8b5a3c);
            border-radius: 2px;
        }
        
        .products-section {
            padding: 4rem 0;
            background: linear-gradient(135deg, #f8f5f2 0%, #e8e0d7 100%);
        }
        
        .image-overlay {
            position: relative;
            overflow: hidden;
        }
        
        .image-overlay::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.1) 100%);
            pointer-events: none;
        }
        
        /* Add modal styles for product details */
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
        
        .product-modal-image {
            width: 100%;
            max-height: 300px;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #f0ebe5 0%, #e8ddd2 100%);
        }
        
        .product-modal-image.loading {
            background: linear-gradient(90deg, #f0ebe5 0%, #e8ddd2 50%, #f0ebe5 100%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }
        
        /* Add styles for dynamic price display */
        .price-breakdown {
            background: #f8f5f2;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }
        
        .price-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid #e0d5c7;
        }
        
        .price-row:last-child {
            border-bottom: none;
        }
        
        .price-label {
            color: #666;
        }
        
        .price-amount {
            font-weight: 600;
            color: #432818;
        }
        
        .total-price {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-top: 2px solid #432818;
            margin-top: 0.5rem;
            font-weight: 700;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">Welcome to Etched Cafe☕</h1>
                    <p class="lead mb-4">Discover our premium selection of freshly brewed coffee and artisanal pastries, delivered right to your doorstep.</p>
                    <div class="d-flex gap-3">
                        <a href="#products" class="btn btn-light btn-lg px-4">
                            <i class="bi bi-cup-hot me-2"></i>Order Now
                        </a>
                        <a href="#about" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-info-circle me-2"></i>Learn More
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=500&h=500&fit=crop" 
                         alt="Coffee" class="img-fluid rounded-circle" style="max-width: 400px; border: 5px solid rgba(255,255,255,0.2); opacity: 0;" onerror="this.src='https://via.placeholder.com/400?text=Coffee'" onload="this.style.opacity='1'" style="transition: opacity 0.3s;">
                </div>
            </div>
        </div>
    </section>
    
    <!-- Products Section -->
    <section id="products" class="products-section">
        <div class="container">
            <?php if(isset($success)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i><?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            
            <h2 class="section-title text-center">Our Premium Menu</h2>
            
            <div class="row">
                <?php if($products_result->num_rows > 0): ?>
                    <?php while($product = $products_result->fetch_assoc()): ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="product-card" data-bs-toggle="modal" data-bs-target="#productModal<?php echo $product['id']; ?>">
                                <div class="image-overlay">
                                    <!-- Add proper image loading with error handling and shimmer effect -->
                                    <img src="<?php echo getProductImage($product['name'], $product['category']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                         class="product-image loading"
                                         loading="lazy"
                                         onerror="this.src='https://via.placeholder.com/400?text=<?php echo urlencode($product['name']); ?>'"
                                         onload="this.classList.remove('loading')">
                                    <span class="product-category"><?php echo ucfirst($product['category']); ?></span>
                                </div>
                                <div class="card-body p-4">
                                    <h5 class="card-title mb-2" style="color: #432818;"><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <p class="card-text text-muted mb-3"><?php echo htmlspecialchars($product['description']); ?></p>
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div class="price-tag">₱<?php echo number_format($product['price'], 2); ?></div>
                                        <div class="rating">
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-fill text-warning"></i>
                                            <i class="bi bi-star-half text-warning"></i>
                                            <small class="text-muted ms-1">(4.5)</small>
                                        </div>
                                    </div>
                                    
                                    <button type="button" class="add-to-cart-btn" data-bs-toggle="modal" data-bs-target="#productModal<?php echo $product['id']; ?>">
                                        <i class="bi bi-eye me-2"></i>View Details
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Enhanced product modal with dynamic pricing -->
                            <div class="modal fade product-details-modal" id="productModal<?php echo $product['id']; ?>" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form method="post" class="d-contents">
                                            <div class="modal-body">
                                                <!-- Add product image with proper loading and error handling -->
                                                <img src="<?php echo getProductImage($product['name'], $product['category']); ?>" 
                                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                                     class="product-modal-image loading"
                                                     loading="lazy"
                                                     onerror="this.src='https://via.placeholder.com/500?text=<?php echo urlencode($product['name']); ?>'"
                                                     onload="this.classList.remove('loading')">
                                                
                                                <p class="lead"><?php echo htmlspecialchars($product['description']); ?></p>
                                                
                                                <h6 class="fw-bold mb-3">Base Price: <span class="text-danger">₱<?php echo number_format($product['price'], 2); ?></span></h6>
                                                
                                                <!-- Size Options -->
                                                <div class="option-group">
                                                    <label class="option-label"><i class="bi bi-cup-hot me-2"></i>Size</label>
                                                    <div class="option-item">
                                                        <input type="radio" id="size_regular<?php echo $product['id']; ?>" name="size" value="Regular" checked onchange="updatePrice(<?php echo $product['id']; ?>)">
                                                        <label for="size_regular<?php echo $product['id']; ?>">Regular (+₱0)</label>
                                                    </div>
                                                    <div class="option-item">
                                                        <input type="radio" id="size_large<?php echo $product['id']; ?>" name="size" value="Large" onchange="updatePrice(<?php echo $product['id']; ?>)">
                                                        <label for="size_large<?php echo $product['id']; ?>">Large (+₱20)</label>
                                                    </div>
                                                    <div class="option-item">
                                                        <input type="radio" id="size_extra<?php echo $product['id']; ?>" name="size" value="Extra Large" onchange="updatePrice(<?php echo $product['id']; ?>)">
                                                        <label for="size_extra<?php echo $product['id']; ?>">Extra Large (+₱40)</label>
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
                                                
                                                <!-- Extras (Extra shots, cream, etc.) -->
                                                <div class="option-group">
                                                    <label class="option-label"><i class="bi bi-plus-circle me-2"></i>Add Extras</label>
                                                    <div class="option-item">
                                                        <input type="checkbox" id="extra_shot<?php echo $product['id']; ?>" name="extras[]" value="Extra Shot" onchange="updatePrice(<?php echo $product['id']; ?>)">
                                                        <label for="extra_shot<?php echo $product['id']; ?>">Extra Shot (+₱20)</label>
                                                    </div>
                                                    <div class="option-item">
                                                        <input type="checkbox" id="extra_cream<?php echo $product['id']; ?>" name="extras[]" value="Extra Cream" onchange="updatePrice(<?php echo $product['id']; ?>)">
                                                        <label for="extra_cream<?php echo $product['id']; ?>">Extra Cream (+₱10)</label>
                                                    </div>
                                                    <div class="option-item">
                                                        <input type="checkbox" id="extra_whip<?php echo $product['id']; ?>" name="extras[]" value="Whipped Cream" onchange="updatePrice(<?php echo $product['id']; ?>)">
                                                        <label for="extra_whip<?php echo $product['id']; ?>">Whipped Cream (+₱15)</label>
                                                    </div>
                                                </div>
                                                <?php endif; ?>
                                                
                                                <!-- Price breakdown section -->
                                                <div class="price-breakdown" id="priceBreakdown<?php echo $product['id']; ?>">
                                                    <div class="price-row">
                                                        <span class="price-label">Base Price:</span>
                                                        <span class="price-amount">₱<?php echo number_format($product['price'], 2); ?></span>
                                                    </div>
                                                    <div class="price-row" id="sizePriceRow<?php echo $product['id']; ?>" style="display: none;">
                                                        <span class="price-label">Size Upgrade:</span>
                                                        <span class="price-amount" id="sizePrice<?php echo $product['id']; ?>">₱0</span>
                                                    </div>
                                                    <div class="price-row" id="extrasPriceRow<?php echo $product['id']; ?>" style="display: none;">
                                                        <span class="price-label">Extras:</span>
                                                        <span class="price-amount" id="extrasPrice<?php echo $product['id']; ?>">₱0</span>
                                                    </div>
                                                    <div class="total-price">
                                                        <span>Total Price:</span>
                                                        <span id="totalPrice<?php echo $product['id']; ?>" style="color: #d9534f;">₱<?php echo number_format($product['price'], 2); ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer" style="padding: 1.5rem;">
                                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                                <div class="d-flex gap-2 w-100">
                                                    <div class="input-group">
                                                        <button type="button" class="btn btn-outline-secondary" onclick="decrementQuantity(this)">-</button>
                                                        <input type="number" name="quantity" class="form-control text-center" value="1" min="1" max="10" style="max-width: 80px;">
                                                        <button type="button" class="btn btn-outline-secondary" onclick="incrementQuantity(this)">+</button>
                                                    </div>
                                                    <?php if(isset($_SESSION['user_id'])): ?>
                                                        <button type="submit" name="add_to_cart" class="add-to-cart-btn flex-grow-1" style="padding: 0.75rem;">
                                                            <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                                        </button>
                                                    <?php else: ?>
                                                        <a href="login.php" class="add-to-cart-btn flex-grow-1 d-flex align-items-center justify-content-center text-decoration-none">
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
                        <div class="text-center py-5">
                            <i class="bi bi-cup-hot" style="font-size: 4rem; color: #8b5a3c;"></i>
                            <h3 style="color: #432818;">No products available</h3>
                            <p class="text-muted">Check back soon for our delicious offerings!</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    
    <?php include 'footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
        
        function setupImageLoading() {
            const images = document.querySelectorAll('.product-image, .product-modal-image');
            images.forEach(img => {
                if (!img.complete) {
                    img.classList.add('loading');
                    img.style.opacity = '0';
                    img.style.transition = 'opacity 0.3s ease';
                }
                
                img.addEventListener('load', function() {
                    this.classList.remove('loading');
                    this.style.opacity = '1';
                });
                
                img.addEventListener('error', function() {
                    this.classList.remove('loading');
                });
            });
        }
        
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

        // Price calculation JavaScript
        const sizePrices = {
            'Regular': 0,
            'Large': 20,
            'Extra Large': 40
        };
        
        const extrasPrices = {
            'Extra Shot': 20,
            'Extra Cream': 10,
            'Whipped Cream': 15
        };
        
        function updatePrice(productId) {
            // Get base price from the text (simplified approach)
            const modalBody = document.querySelector(`#productModal${productId} .modal-body`);
            const basePriceElement = modalBody.querySelector('.text-danger'); // Find the element displaying base price
            const basePriceText = basePriceElement ? basePriceElement.textContent.replace('₱', '').replace(',', '') : '0';
            const basePrice = parseFloat(basePriceText);
            
            // Get selected size
            const selectedSize = document.querySelector(`#productModal${productId} input[name="size"]:checked`).value;
            const sizePrice = sizePrices[selectedSize] || 0;
            
            // Get selected extras
            let extrasTotal = 0;
            const extras = document.querySelectorAll(`#productModal${productId} input[name="extras[]"]:checked`);
            extras.forEach(extra => {
                extrasTotal += extrasPrices[extra.value] || 0;
            });
            
            // Calculate total
            const totalPrice = basePrice + sizePrice + extrasTotal;
            
            // Update display
            document.getElementById(`totalPrice${productId}`).textContent = `₱${totalPrice.toLocaleString('en-PH', {minimumFractionDigits: 2})}`;
            
            // Show/hide size price row
            const sizePriceRow = document.getElementById(`sizePriceRow${productId}`);
            if(sizePrice > 0) {
                sizePriceRow.style.display = 'flex';
                document.getElementById(`sizePrice${productId}`).textContent = `₱${sizePrice.toFixed(2)}`;
            } else {
                sizePriceRow.style.display = 'none';
            }
            
            // Show/hide extras price row
            const extrasPriceRow = document.getElementById(`extrasPriceRow${productId}`);
            if(extrasTotal > 0) {
                extrasPriceRow.style.display = 'flex';
                document.getElementById(`extrasPrice${productId}`).textContent = `₱${extrasTotal.toFixed(2)}`;
            } else {
                extrasPriceRow.style.display = 'none';
            }
        }
        
        // Initialize price display when modal is shown
        document.querySelectorAll('.product-details-modal').forEach(modal => {
            modal.addEventListener('shown.bs.modal', function() {
                const productId = this.id.replace('productModal', '');
                updatePrice(productId);
            });
        });
    </script>
</body>
</html>
