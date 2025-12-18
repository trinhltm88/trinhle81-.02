<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "❌ Email không hợp lệ.";
    } elseif (strlen($password) < 6) {
        $message = "❌ Mật khẩu phải có ít nhất 6 ký tự.";
    } else {
        include 'includes/db_connect.php';
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $message = "❌ Email này đã được đăng ký.";
        } else {
            // In real app: password_hash($password, PASSWORD_DEFAULT)
            // For demo: store plain (NOT secure!)
            $stmt = $pdo->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
            $stmt->execute([$email, $password]); // ⚠️ Demo only!
            $message = "✅ Đăng ký thành công! Bạn có thể đăng nhập ngay.";
        }
    }
}

$page_title = "Đăng ký";
include 'includes/header.php';
?>

<main>
    <div class="container mt-30 mb-20" style="max-width:500px; margin:40px auto;">
        <h2 class="text-center">Tạo tài khoản mới</h2>
        <?php if ($message): ?>
            <div style="padding:10px; margin-bottom:20px; background:<?= strpos($message, '✅') !== false ? '#48bb78' : '#feb2b2' ?>; color:white; border-radius:5px;">
                <?= $message ?>
            </div>
        <?php endif; ?>
        <form method="POST" style="margin-top:20px;">
            <div style="margin-bottom:15px;">
                <label>Email:</label><br>
                <input type="email" name="email" required style="width:100%; padding:10px; margin-top:5px;">
            </div>
            <div style="margin-bottom:15px;">
                <label>Mật khẩu (ít nhất 6 ký tự):</label><br>
                <input type="password" name="password" required style="width:100%; padding:10px; margin-top:5px;">
            </div>
            <button type="submit" class="btn" style="width:100%;">Đăng ký</button>
        </form>
        <div class="text-center mt-30">
            Đã có tài khoản? <a href="login.php" style="color:#c8102e;">Đăng nhập ngay</a>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>