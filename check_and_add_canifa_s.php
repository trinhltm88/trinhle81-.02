<?php
include 'includes/db_connect.php';

// Check if Canifa-S products exist
$stmt = $pdo->query("SELECT COUNT(*) FROM products WHERE category = 'canifa-s'");
$count = $stmt->fetchColumn();

if ($count > 0) {
    echo "✓ Canifa-S products already exist in database ($count products found).<br>";
} else {
    echo "✗ No Canifa-S products found. Adding them now...<br>";
    
    $products = [
        ['Áo Canifa-S Classic', 'canifa-s', 219000, 'assets/images/products/canifa-s/canifa-s_8.jpg', 'summer'],
        ['Quần Canifa-S Slim', 'canifa-s', 289000, 'assets/images/products/canifa-s/canifa-s_7.jpg', 'summer'],
        ['Áo Canifa-S Elegant', 'canifa-s', 259000, 'assets/images/products/canifa-s/canifa-s_6.jpg', 'summer'],
        ['Quần Canifa-S Casual', 'canifa-s', 279000, 'assets/images/products/canifa-s/canifa-s_5.jpg', 'summer'],
        ['Áo Canifa-S Sport', 'canifa-s', 229000, 'assets/images/products/canifa-s/canifa-s_4.jpg', 'summer'],
        ['Quần Canifa-S Comfort', 'canifa-s', 299000, 'assets/images/products/canifa-s/canifa-s_3.jpg', 'summer'],
        ['Áo Canifa-S Premium', 'canifa-s', 249000, 'assets/images/products/canifa-s/canifa-s_2.jpg', 'summer'],
        ['Áo Canifa-S Basic', 'canifa-s', 199000, 'assets/images/products/canifa-s/canifa-s_1.jpg', 'summer'],
    ];
    
    $stmt = $pdo->prepare("INSERT INTO products (name, category, price, image_url, season) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($products as $p) {
        $stmt->execute($p);
        echo "✓ Added: {$p[0]}<br>";
    }
    
    echo "<br>✓ All Canifa-S products added successfully!<br>";
}

echo "<br><a href='index.php'>Go to homepage</a>";
?>
