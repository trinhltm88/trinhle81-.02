<?php
try {
    $pdo = new PDO("mysql:host=localhost;charset=utf8mb4", 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->exec("CREATE DATABASE IF NOT EXISTS canifa_db");
    $pdo->exec("USE canifa_db");
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        category VARCHAR(100),
        price INT,
        image_url VARCHAR(255),
        season VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    $products = [
        ['Áo Canifa-S Basic', 'canifa-s', 199000, 'assets/images/products/canifa-s/canifa-s_1.jpg', 'summer'],
        ['Áo Canifa-S Premium', 'canifa-s', 249000, 'assets/images/products/canifa-s/canifa-s_2.jpg', 'summer'],
        ['Quần Canifa-S Comfort', 'canifa-s', 299000, 'assets/images/products/canifa-s/canifa-s_3.jpg', 'summer'],
        ['Áo Canifa-S Sport', 'canifa-s', 229000, 'assets/images/products/canifa-s/canifa-s_4.jpg', 'summer'],
        ['Quần Canifa-S Casual', 'canifa-s', 279000, 'assets/images/products/canifa-s/canifa-s_5.jpg', 'summer'],
        ['Áo Canifa-S Elegant', 'canifa-s', 259000, 'assets/images/products/canifa-s/canifa-s_6.jpg', 'summer'],
        ['Quần Canifa-S Slim', 'canifa-s', 289000, 'assets/images/products/canifa-s/canifa-s_7.jpg', 'summer'],
        ['Áo Canifa-S Classic', 'canifa-s', 219000, 'assets/images/products/canifa-s/canifa-s_8.jpg', 'summer'],
        ['Vợt Pickleball Pro', 'pickleball', 899000, 'assets/images/products/pickleball/pickleball_1.jpg', 'summer'],
        ['Bộ bóng Pickleball cao cấp', 'pickleball', 129000, 'assets/images/products/pickleball/pickleball_2.jpg', 'summer'],
        ['Túi đựng vợt Pickleball', 'pickleball', 199000, 'assets/images/products/pickleball/pickleball_3.jpg', 'summer'],
        ['Áo thun Pickleball Unisex', 'pickleball', 259000, 'assets/images/products/pickleball/pickleball_4.jpg', 'summer'],
    ];
    
    $stmt = $pdo->prepare("INSERT INTO products (name, category, price, image_url, season) VALUES (?, ?, ?, ?, ?)");
    
    foreach ($products as $p) {
        $stmt->execute($p);
    }
    
    echo "Database created and products inserted successfully!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
