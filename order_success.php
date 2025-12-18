<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Optional: Clear session flag if you used one
unset($_SESSION['order_success']);

$page_title = "Cảm ơn bạn! - CANIFA";
include 'includes/header.php';
?>

<main>
    <div class="container" style="max-width: 600px; margin: 60px auto; text-align: center;">
        <div style="font-size: 80px; color: #48bb78; margin-bottom: 20px;">🎉</div>
        <h1>Cảm ơn bạn đã mua sắm tại CANIFA!</h1>
        <p style="margin: 20px 0; line-height: 1.7; color: #4a5568;">
            Đơn hàng của bạn đã được xác nhận.<br>
            Chúng tôi sẽ xử lý và giao hàng trong 1-3 ngày làm việc.
        </p>
        <div style="background: white; padding: 20px; border-radius: 12px; margin: 25px 0; box-shadow: 0 4px 12px rgba(0,0,0,0.06);">
            <p style="margin: 5px 0; color: #c8102e;">Mã đơn: #<?= rand(10000, 99999) ?></p>
            <p style="margin: 5px 0;">Tổng: <?= number_format($_SESSION['last_order_total'] ?? 0, 0, ',', '.') ?>đ</p>
        </div>
        <a href="index.php" class="btn" style="padding: 12px 30px; font-size: 16px; background: #c8102e; color: white; text-decoration: none; border-radius: 6px; font-weight: bold;">
            Tiếp tục mua sắm
        </a>
    </div>
</main>

<?php include 'includes/footer.php'; ?>