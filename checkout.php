<?php
session_start();
include 'includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT c.quantity, p.* FROM cart c JOIN products p ON c.product_id = p.id WHERE c.user_id = ?");
$stmt->execute([$user_id]);
$items = $stmt->fetchAll();

if (empty($items)) {
    header('Location: cart.php');
    exit;
}

$total = array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $items));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'paid')");
    $stmt->execute([$user_id, $total]);
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $pdo->commit();
    $_SESSION['order_success'] = true;
    header('Location: order_success.php');
    exit;
}

$page_title = "Thanh toán";
include 'includes/header.php';
?>

<main>
    <div class="container mt-30 mb-20">
        <h1 class="text-center">Xác nhận đơn hàng</h1>
        <div style="background:white; padding:20px; border-radius:10px; max-width:700px; margin:0 auto;">
            <?php foreach ($items as $item): ?>
                <p><?= $item['name'] ?> × <?= $item['quantity'] ?> = <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>đ</p>
            <?php endforeach; ?>
            <p style="font-size:1.3em; color:#c8102e; margin:15px 0;"><strong>Tổng: <?= number_format($total, 0, ',', '.') ?>đ</strong></p>
            <form method="POST" class="text-center">
                <p><strong>Phương thức:</strong> Thanh toán khi nhận hàng</p>
                <button type="submit" class="btn btn-success" style="padding:12px 30px; font-size:18px;">Xác nhận thanh toán</button>
            </form>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>