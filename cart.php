<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = "Giỏ hàng";
$extra_css = ['cart'];
$extra_js = ['cart'];

$user_id = $_SESSION['user_id'];


// Xử lý cập nhật số lượng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    foreach ($_POST['quantity'] as $cart_id => $qty) {
        if ($qty > 0) {
            $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?");
            $stmt->execute([$qty, $cart_id, $user_id]);
        }
    }
    header('Location: cart.php');
    exit;
}

// Xử lý xóa sản phẩm khỏi giỏ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove'])) {
    $remove_id = (int)$_POST['remove'];
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([$remove_id, $user_id]);
    header('Location: cart.php');
    exit;
}

$stmt = $pdo->prepare("SELECT c.id as cart_id, c.quantity, p.* 
                       FROM cart c JOIN products p ON c.product_id = p.id 
                       WHERE c.user_id = ?");
$stmt->execute([$user_id]);
$items = $stmt->fetchAll();

$total = 0;
foreach ($items as $item) $total += $item['price'] * $item['quantity'];

include 'includes/header.php';
?>

<main class="cart-container">
    <div class="container">
        <h1 class="cart-title">Giỏ hàng của bạn</h1>
        <?php if (empty($items)): ?>
            <p class="text-center mt-30">Giỏ hàng trống. <a href="index.php">Tiếp tục mua sắm</a>.</p>
        <?php else: ?>
            <form method="POST">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                                <tr style="vertical-align: middle;">
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 16px; min-width: 220px;">
                                            <?php
                                                $img = $item['image_url'] ?? '';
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
                                                $cat = $item['category'] ?? '';
                                                $img_show = $img ?: ($default_imgs[$cat] ?? 'https://via.placeholder.com/70x70/e2e8f0/2d3748?text=Img');
                                            ?>
                                            <img src="<?= $img_show ?>" alt="<?= htmlspecialchars($item['name']) ?>" style="width:70px; height:70px; object-fit:cover; border-radius:6px; box-shadow:0 2px 8px #eee;">
                                            <span style="font-weight: 500; font-size: 16px; color: #222; line-height: 1.3;">
                                                <?= htmlspecialchars($item['name']) ?>
                                            </span>
                                        </div>
                                    </td>
                                    <td style="font-size: 15px; color: #c8102e; font-weight: 600;">
                                        <?= number_format($item['price'], 0, ',', '.') ?>đ
                                    </td>
                                    <td>
                                        <input type="number" name="quantity[<?= $item['cart_id'] ?>]" 
                                               value="<?= $item['quantity'] ?>" min="1" style="width:60px; padding:7px 10px; border-radius:6px; border:1px solid #ddd; font-size:15px; text-align:center;">
                                    </td>
                                    <td style="font-size: 15px; font-weight: 600;">
                                        <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>đ
                                        <form method="POST" style="display:inline-block; margin-left:14px; vertical-align:middle;">
                                            <input type="hidden" name="remove" value="<?= $item['cart_id'] ?>">
                                            <button type="submit" class="btn btn-danger" style="padding:4px 14px; font-size:14px; background:#e53e3e; color:white; border:none; border-radius:6px; cursor:pointer; margin-top:2px;" onclick="return confirm('Xóa sản phẩm này khỏi giỏ?')">Xóa</button>
                                        </form>
                                    </td>
                                </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" style="text-align:right;"><strong>Tổng:</strong></td>
                            <td><strong><?= number_format($total, 0, ',', '.') ?>đ</strong></td>
                        </tr>
                    </tfoot>
                </table>
                <div class="cart-actions">
                    <button type="submit" name="update" class="btn">Cập nhật</button>
                    <a href="checkout.php" class="btn btn-success">Thanh toán</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>