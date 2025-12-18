<?php
include 'includes/db_connect.php';

$updates = [
    ['Áo Canifa-S Basic', 'assets/images/products/canifa-s/canifa-s1.jpg'],
    ['Áo Canifa-S Premium', 'assets/images/products/canifa-s/canifa-s2.jpg'],
    ['Quần Canifa-S Comfort', 'assets/images/products/canifa-s/canifa-s3.jpg'],
    ['Áo Canifa-S Sport', 'assets/images/products/canifa-s/canifa-s4.jpg'],
    ['Quần Canifa-S Casual', 'assets/images/products/canifa-s/canifa-s5.jpg'],
    ['Áo Canifa-S Elegant', 'assets/images/products/canifa-s/canifa-s6.jpg'],
    ['Quần Canifa-S Slim', 'assets/images/products/canifa-s/canifa-s7.jpg'],
    ['Áo Canifa-S Classic', 'assets/images/products/canifa-s/canifa-s8.jpg']
];

$stmt = $pdo->prepare("UPDATE products SET image_url = ? WHERE name = ?");

foreach ($updates as $u) {
    $stmt->execute([$u[1], $u[0]]);
    echo "✓ Updated: {$u[0]}<br>";
}

echo "<br>✓ All images updated!<br><a href='index.php'>View homepage</a>";
?>
