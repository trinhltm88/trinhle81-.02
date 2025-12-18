<?php
session_start();
include 'includes/db_connect.php';

$stmt = $pdo->prepare("SELECT * FROM products WHERE season = 'summer' LIMIT 4");
$stmt->execute();
$summerProducts = $stmt->fetchAll();

$category = $_GET['category'] ?? null;
$search = $_GET['q'] ?? null;
$season = $_GET['season'] ?? null;

if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE ?");
    $stmt->execute(["%$search%"]);
} elseif ($season) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE season = ?");
    $stmt->execute([$season]);
} elseif ($category) {
    $stmt = $pdo->prepare("SELECT * FROM produc
    ts WHERE category = ?");
    $stmt->execute([$category]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM products ORDER BY id DESC LIMIT 12");
    $stmt->execute();
}

$products = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT * FROM products WHERE category = 'canifa-s' LIMIT 8");
$stmt->execute();
$canifahProducts = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT * FROM products WHERE category = 'pickleball' LIMIT 8");
$stmt->execute();
$pickleballProducts = $stmt->fetchAll();

$page_title = "CANIFA | Thời trang cho mọi nhà";
include 'includes/header.php';
?>

<main>
    <div class="container">
        <div style="text-align:center;margin:20px 0;">
            <a href="index.php" style="display:inline-block;padding:10px 20px;margin:5px;background:<?= !$season ? '#c8102e' : '#f0f0f0' ?>;color:<?= !$season ? 'white' : '#333' ?>;border-radius:25px;text-decoration:none;font-weight:600;">Tất cả</a>
            <a href="?season=summer" style="display:inline-block;padding:10px 20px;margin:5px;background:<?= $season=='summer' ? '#c8102e' : '#f0f0f0' ?>;color:<?= $season=='summer' ? 'white' : '#333' ?>;border-radius:25px;text-decoration:none;font-weight:600;">☀️ Hè</a>
            <a href="?season=autumn" style="display:inline-block;padding:10px 20px;margin:5px;background:<?= $season=='autumn' ? '#c8102e' : '#f0f0f0' ?>;color:<?= $season=='autumn' ? 'white' : '#333' ?>;border-radius:25px;text-decoration:none;font-weight:600;">🍂 Thu</a>
            <a href="?season=winter" style="display:inline-block;padding:10px 20px;margin:5px;background:<?= $season=='winter' ? '#c8102e' : '#f0f0f0' ?>;color:<?= $season=='winter' ? 'white' : '#333' ?>;border-radius:25px;text-decoration:none;font-weight:600;">❄️ Đông</a>
            <a href="?season=spring" style="display:inline-block;padding:10px 20px;margin:5px;background:<?= $season=='spring' ? '#c8102e' : '#f0f0f0' ?>;color:<?= $season=='spring' ? 'white' : '#333' ?>;border-radius:25px;text-decoration:none;font-weight:600;">🌸 Xuân</a>
        </div>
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
                        if ($img && strpos($img, 'assets/images/products/canifa-s/canifa-s') === 0) {
                            $img = str_replace(
                                ['assets/images/products/canifa-s/canifa-s', '.jpg'],
                                ['assets/css/images/products/canifa-s/canifa-s', '.webp'],
                                $img
                            );
                        }
                        if ($img && strpos($img, 'assets/images/products/pickleball/pickleball_') === 0) {
                            $img = str_replace(
                                [
                                    'assets/images/products/pickleball/pickleball_1.jpg',
                                    'assets/images/products/pickleball/pickleball_2.jpg',
                                    'assets/images/products/pickleball/pickleball_3.jpg',
                                    'assets/images/products/pickleball/pickleball_4.jpg',
                                    'assets/images/products/pickleball/pickleball_5.jpg',
                                    'assets/images/products/pickleball/pickleball_6.jpg',
                                    'assets/images/products/pickleball/pickleball_7.jpg',
                                    'assets/images/products/pickleball/pickleball_8.jpg'
                                ],
                                [
                                    'assets/css/images/products/Pickleball/Pickleball1.webp',
                                    'assets/css/images/products/Pickleball/Pickleball2.webp',
                                    'assets/css/images/products/Pickleball/Pickleball3.webp',
                                    'assets/css/images/products/Pickleball/Pickleball4.webp',
                                    'assets/css/images/products/Pickleball/Pickleball5.webp',
                                    'assets/css/images/products/Pickleball/Pickleball6.webp',
                                    'assets/css/images/products/Pickleball/Pickleball7.webp',
                                    'assets/css/images/products/Pickleball/Pickleball8.webp'
                                ],
                                $img
                            );
                        }
                        // Ảnh mặc định theo loại sản phẩm
                        $default_imgs = [
                            'nam' => 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png',
                            'nu' => 'https://cdn-icons-png.flaticon.com/512/3135/3135789.png',
                            'be-trai' => 'https://cdn-icons-png.flaticon.com/512/921/921347.png',
                            'be-gai' => 'https://cdn-icons-png.flaticon.com/512/921/921347.png',
                            'school' => 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png',
                            'pickleball' => 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png',
                            'new' => 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png',
                            'canifa-s' => 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png'
                        ];
                        $cat = $p['category'] ?? '';
                        // Nếu image_url rỗng hoặc NULL thì luôn lấy ảnh mặc định theo category
                        if (empty($img)) {
                            $img_show = $default_imgs[$cat] ?? 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png';
                        } else {
                            $img_show = $img;
                        }
                    ?>
                    <img src="<?= $img_show ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="product-image">
                    <div class="product-info">
                        <div class="product-title"><?= htmlspecialchars($p['name']) ?></div>
                            <?php if (!empty($p['season'])): ?>
                            <a href="?season=<?= $p['season'] ?>" style="display:inline-block;font-size:13px;color:#3182ce;margin:2px 0 6px 0;font-weight:500;text-decoration:none;cursor:pointer;">
                                Mùa: <?= ['summer'=>'Hè','winter'=>'Đông','spring'=>'Xuân','autumn'=>'Thu'][$p['season']] ?? ucfirst($p['season']) ?>
                            </a>
                            <?php endif; ?>
                        <div class="product-price"><?= number_format($p['price'], 0, ',', '.') ?>đ</div>
                        <a href="product.php?id=<?= $p['id'] ?>" class="btn" style="width:100%; margin-top:10px; font-size:14px; text-align:center;">Xem chi tiết</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (!empty($canifahProducts)): ?>
    <div class="container" style="margin-top: 40px;">
        <h2 style="margin-bottom: 20px; font-size: 24px; font-weight: bold;">Canifa-S</h2>
        <div class="product-grid">
            <?php foreach ($canifahProducts as $p): ?>
                <div class="product-card">
                    <?php
                        $img = $p['image_url'] ?? '';
                        if (!is_string($img)) $img = '';
                        if ($img && strpos($img, 'assets/images/products/canifa-s/canifa-s') === 0) {
                            $img = str_replace(
                                ['assets/images/products/canifa-s/canifa-s', '.jpg'],
                                ['assets/css/images/products/canifa-s/canifa-s', '.webp'],
                                $img
                            );
                        }
                        $img_show = !empty($img) ? $img : 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png';
                    ?>
                    <img src="<?= $img_show ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="product-image">
                    <div class="product-info">
                        <div class="product-title"><?= htmlspecialchars($p['name']) ?></div>
                        <?php if (!empty($p['season'])): ?>
                        <div style="font-size:13px; color:#3182ce; margin:2px 0 6px 0; font-weight:500;">
                            Mùa: <?= ['summer'=>'Hè','winter'=>'Đông','spring'=>'Xuân','autumn'=>'Thu'][$p['season']] ?? ucfirst($p['season']) ?>
                        </div>
                        <?php endif; ?>
                        <div class="product-price"><?= number_format($p['price'], 0, ',', '.') ?>đ</div>
                        <a href="product.php?id=<?= $p['id'] ?>" class="btn" style="width:100%; margin-top:10px; font-size:14px; text-align:center;">Xem chi tiết</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <?php if (!empty($pickleballProducts)): ?>
    <div class="container" style="margin-top: 40px;">
        <h2 style="margin-bottom: 20px; font-size: 24px; font-weight: bold;">Pickleball</h2>
        <div class="product-grid">
            <?php foreach ($pickleballProducts as $p): ?>
                <div class="product-card">
                    <?php
                        $img = $p['image_url'] ?? '';
                        if (!is_string($img)) $img = '';
                        if ($img && strpos($img, 'assets/images/products/pickleball/pickleball_') === 0) {
                            $img = str_replace(
                                [
                                    'assets/images/products/pickleball/pickleball_1.jpg',
                                    'assets/images/products/pickleball/pickleball_2.jpg',
                                    'assets/images/products/pickleball/pickleball_3.jpg',
                                    'assets/images/products/pickleball/pickleball_4.jpg',
                                    'assets/images/products/pickleball/pickleball_5.jpg',
                                    'assets/images/products/pickleball/pickleball_6.jpg',
                                    'assets/images/products/pickleball/pickleball_7.jpg',
                                    'assets/images/products/pickleball/pickleball_8.jpg',
                                    'assets/images/products/pickleball/pickleball_9.jpg',
                                ],
                                [
                                    'assets/css/images/products/Pickleball/Pickleball1.webp',
                                    'assets/css/images/products/Pickleball/Pickleball2.webp',
                                    'assets/css/images/products/Pickleball/Pickleball3.webp',
                                    'assets/css/images/products/Pickleball/Pickleball9.webp',
                                    'assets/css/images/products/Pickleball/Pickleball10.webp',
                                    'assets/css/images/products/Pickleball/Pickleball6.webp',
                                    'assets/css/images/products/Pickleball/Pickleball7.webp',
                                    'assets/css/images/products/Pickleball/Pickleball4.webp',
                                    'assets/css/images/products/Pickleball/Pickleball11.webp',
                                ],
                                $img
                            );
                        }
                        $default_imgs = [
                            'pickleball' => 'https://cdn-icons-png.flaticon.com/512/1048/1048953.png',
                        ];
                        $img_show = !empty($img) ? $img : $default_imgs['pickleball'];
                    ?>
                    <img src="<?= $img_show ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="product-image">
                    <div class="product-info">
                        <div class="product-title"><?= htmlspecialchars($p['name']) ?></div>
                        <?php if (!empty($p['season'])): ?>
                        <div style="font-size:13px; color:#3182ce; margin:2px 0 6px 0; font-weight:500;">
                            Mùa: 
                            <?php
                                $season_map = [
                                    'summer' => 'Hè',
                                    'winter' => 'Đông',
                                    'spring' => 'Xuân',
                                    'autumn' => 'Thu'
                                ];
                                echo $season_map[$p['season']] ?? ucfirst($p['season']);
                            ?>
                        </div>
                        <?php endif; ?>
                        <div class="product-price"><?= number_format($p['price'], 0, ',', '.') ?>đ</div>
                        <a href="product.php?id=<?= $p['id'] ?>" class="btn" style="width:100%; margin-top:10px; font-size:14px; text-align:center;">Xem chi tiết</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</main>

<?php include 'includes/footer.php'; ?>