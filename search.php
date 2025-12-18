<?php
session_start();
include 'includes/db_connect.php';

$q = $_GET['q'] ?? '';
$products = [];

if ($q) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ? OR description LIKE ?");
    $stmt->execute(["%$q%", "%$q%"]);
    $products = $stmt->fetchAll();
}

$page_title = "Tìm kiếm: " . htmlspecialchars($q);
include 'includes/header.php';
?>

<main>
    <div class="container">
        <h1 class="mt-30">Kết quả tìm kiếm cho "<?= htmlspecialchars($q) ?>"</h1>
        <?php if (empty($products)): ?>
            <p class="mt-30">Không tìm thấy sản phẩm nào phù hợp.</p>
            <a href="index.php" class="btn" style="margin-top:20px;">← Quay lại trang chủ</a>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $p): ?>
                    <div class="product-card">
                        <?php
                            $img = $p['image_url'] ?? '';
                            if (!is_string($img)) $img = '';
                            if ($img && strpos($img, 'assets/images/products/nam/nam_') === 0) {
                                $img = str_replace(
                                    ['assets/images/products/nam/nam_', '.jpg'],
                                    ['assets/css/images/products/Nam/nam', '.jpg'],
                                    $img
                                );
                            }
                            if ($img && strpos($img, 'assets/images/products/school/school_') === 0) {
                                $img = str_replace(
                                    [
                                        'assets/images/products/school/school_1.jpg',
                                        'assets/images/products/school/school_2.jpg',
                                        'assets/images/products/school/school_3.jpg',
                                        'assets/images/products/school/school_4.jpg',
                                        'assets/images/products/school/school_5.jpg',
                                        'assets/images/products/school/school_6.jpg',
                                        'assets/images/products/school/school_7.jpg',
                                        'assets/images/products/school/school_8.jpg',
                                    ],
                                    [
                                        'assets/css/images/products/school/dongphuc1.webp',
                                        'assets/css/images/products/school/dongphuc2.webp',
                                        'assets/css/images/products/school/dongphuc3.webp',
                                        'assets/css/images/products/school/dongphuc4.webp',
                                        'assets/css/images/products/school/dongphuc5.webp',
                                        'assets/css/images/products/school/dongphuc6.webp',
                                        'assets/css/images/products/school/dongphuc7.webp',
                                        'assets/css/images/products/school/dongphuc8.webp',
                                    ],
                                    $img
                                );
                            }
                            $default_imgs = [
                                'nam' => 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png',
                                'nu' => 'https://cdn-icons-png.flaticon.com/512/3135/3135789.png',
                                'be-trai' => 'https://cdn-icons-png.flaticon.com/512/921/921347.png',
                                'be-gai' => 'https://cdn-icons-png.flaticon.com/512/921/921347.png',
                                'school' => 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png',
                                'pickleball' => 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png',
                                'new' => 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png',
                                'canifa-s' => 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png',
                            ];
                            $cat = $p['category'] ?? '';
                            $img_show = $img ?: ($default_imgs[$cat] ?? 'https://via.placeholder.com/220x220/e2e8f0/2d3748?text=Sản+Phẩm');
                        ?>
                        <img src="<?= $img_show ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="product-image">
                        <div class="product-info">
                            <div class="product-title"><?= htmlspecialchars($p['name']) ?></div>
                            <div class="product-price"><?= number_format($p['price'], 0, ',', '.') ?>đ</div>
                            <a href="product.php?id=<?= $p['id'] ?>" class="btn" style="width:100%; margin-top:10px; font-size:14px; text-align:center;">Xem chi tiết</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>