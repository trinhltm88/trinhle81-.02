<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 1) {
    header('Location: ../login.php');
    exit;
}
include '../includes/header.php';
?>
<main class="container" style="margin: 40px 0; text-align: center;">
    <h1>🌟 Admin Dashboard</h1>
    <div style="margin-top: 30px;">
        <a href="manage_products.php" class="btn" style="padding: 15px 30px; font-size: 18px;">🛠️ Quản lý sản phẩm</a>
    </div>
</main>
<?php include '../includes/footer.php'; ?>