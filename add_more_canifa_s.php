<?php
$conn = new mysqli("localhost", "root", "", "canifa_db");
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

$products = [
    ['Áo polo Canifa S', 'Thiết kế cổ bẻ, thoáng mát, phong cách tối giản', 429000, 'canifa-s', 'assets/css/images/products/canifa-s/canifa-s8.webp', 100, 'summer'],
    ['Chân váy chữ A Canifa S', 'Form chuẩn, dễ phối đồ, chất liệu cotton pha', 349000, 'canifa-s', 'assets/css/images/products/canifa-s/canifa-s6.webp', 100, 'summer'],
    ['Áo khoác blazer Canifa S', 'Thanh lịch, nhẹ nhàng, dùng được công sở', 699000, 'canifa-s', 'assets/css/images/products/canifa-s/canifa-s7.webp', 100, 'summer'],
    ['Quần shorts Canifa S', 'Form ôm vừa phải, thoải mái, chất co giãn', 299000, 'canifa-s', 'assets/css/images/products/canifa-s/canifa-s8.webp', 100, 'summer']
];

$stmt = $conn->prepare("INSERT INTO products (name, description, price, category, image_url, stock, season) VALUES (?, ?, ?, ?, ?, ?, ?)");
foreach ($products as $p) {
    $stmt->bind_param("ssissis", $p[0], $p[1], $p[2], $p[3], $p[4], $p[5], $p[6]);
    $stmt->execute();
}
$stmt->close();
$conn->close();

echo "Đã thêm 4 sản phẩm Canifa-S mới!<br><a href='index.php'>Xem trang chủ</a>";
?>
