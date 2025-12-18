<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Demo login: any email/password logs in as user ID 1 (admin)
if ($_POST['email'] ?? null) {
    $_SESSION['user_id'] = 1;
    $redirect = $_GET['redirect'] ?? 'index.php';
    header('Location: ' . $redirect);
    exit;
}

$page_title = "Đăng nhập";
include 'includes/header.php';
?>

<main>
    <div class="container mt-30 mb-20" style="max-width:500px; margin:40px auto;">
        <h2 class="text-center">Đăng nhập tài khoản</h2>
        <form method="POST" style="margin-top:20px;">
            <div style="margin-bottom:15px;">
                <label>Email:</label><br>
                <input type="email" name="email" required style="width:100%; padding:10px; margin-top:5px;">
            </div>
            <div style="margin-bottom:15px;">
                <label>Mật khẩu:</label><br>
                <input type="password" name="password" required style="width:100%; padding:10px; margin-top:5px;">
            </div>
            <button type="submit" class="btn" style="width:100%;">Đăng nhập</button>
        </form>
        <div class="text-center mt-30">
            Chưa có tài khoản? <a href="register.php" style="color:#c8102e;">Đăng ký ngay</a>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>