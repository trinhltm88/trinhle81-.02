<?php
session_start();
include 'includes/db_connect.php';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    header('Location: index.php');
    exit;
}

$page_title = htmlspecialchars($product['name']);
$extra_css = ['product'];
include 'includes/header.php';
?>

<main>
    <div class="container">
        <div class="product-layout">
            <div class="product-main-image">
                <?php
                    $img = $product['image_url'] ?? '';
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
                    $cat = $product['category'] ?? '';
                    $img_show = $img ?: ($default_imgs[$cat] ?? 'https://via.placeholder.com/500x500/e2e8f0/2d3748?text=Sản+Phẩm');
                ?>
                <img src="<?= $img_show ?>" alt="<?= htmlspecialchars($product['name']) ?>">
            </div>
            <div class="product-info-box">
                    <h1><?= htmlspecialchars($product['name']) ?></h1>
                    <div class="product-price"><?= number_format($product['price'], 0, ',', '.') ?>đ</div>
                    <?php if (!empty($product['season'])): ?>
                        <div style="margin: 8px 0 12px 0; font-size: 16px; font-weight: 600; color: #fff; display: inline-block; background: linear-gradient(90deg,#3182ce,#38b2ac); padding: 5px 16px; border-radius: 20px; box-shadow:0 2px 8px #e0e0e0;">
                            <span style="margin-right:7px; vertical-align:middle;">
                                <?php
                                    $season_icon = [
                                        'summer' => '☀️',
                                        'winter' => '❄️',
                                        'spring' => '🌸',
                                        'autumn' => '🍂'
                                    ];
                                    echo $season_icon[$product['season']] ?? '🗓️';
                                ?>
                            </span>
                            Mùa phù hợp: 
                            <span style="margin-left:4px;">
                                <?php
                                    $season_map = [
                                        'summer' => 'Hè',
                                        'winter' => 'Đông',
                                        'spring' => 'Xuân',
                                        'autumn' => 'Thu'
                                    ];
                                    echo $season_map[$product['season']] ?? ucfirst($product['season']);
                                ?>
                            </span>
                        </div>
                    <?php endif; ?>
                    <p class="product-description"><?= htmlspecialchars($product['description']) ?></p>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <form method="POST" action="add_to_cart.php">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        <div class="quantity-control">
                            <label>Số lượng:</label>
                            <input type="number" name="quantity" value="1" min="1" max="99">
                        </div>
                        <button type="submit" class="btn add-to-cart-btn" style="background: linear-gradient(90deg,#c8102e,#ff416c); color: #fff; font-weight: 700; font-size: 18px; border: none; border-radius: 8px; padding: 12px 32px; box-shadow: 0 2px 8px #e0e0e0; transition: background 0.2s, transform 0.2s; display: flex; align-items: center; gap: 10px;">
                            <span style="font-size: 22px;">🛒</span> Thêm vào giỏ
                        </button>
                        <style>
                        .add-to-cart-btn:hover {
                            background: linear-gradient(90deg,#ff416c,#c8102e);
                            color: #fff;
                            transform: translateY(-2px) scale(1.04);
                            box-shadow: 0 6px 18px #e0e0e0;
                        }
                        </style>
                    </form>
                <?php else: ?>
                    <a href="login.php" class="btn">Đăng nhập để mua hàng</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>