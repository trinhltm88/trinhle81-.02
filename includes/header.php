<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title : SITE_NAME . ' | Thời trang cho mọi nhà' ?></title>
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/header.css">
    <?php if (!empty($extra_css)): ?>
        <?php foreach ((array)$extra_css as $file): ?>
            <link rel="stylesheet" href="assets/css/<?= htmlspecialchars($file) ?>.css">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body>
<header>
    <div class="top-banner">DUY NHẤT 12/12 • FREESHIP Toàn bộ đơn từ 99K</div>
    <div class="main-header">
        <div class="logo"><a href="index.php" style="text-decoration:none;"><span style="font-size:32px;font-weight:900;background:linear-gradient(135deg,#c8102e,#ff4757);-webkit-background-clip:text;-webkit-text-fill-color:transparent;letter-spacing:2px;text-shadow:2px 2px 4px rgba(0,0,0,0.1);">CANIFA</span></a></div>
        <div class="search-bar">
            <form method="GET" action="search.php">
                <input type="text" name="q" placeholder="Tìm sản phẩm..." value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
                <button type="submit">🔍</button>
            </form>
        </div>
        <div class="user-actions">
            <div id="weather" style="cursor: pointer; padding: 8px 12px; background: #f0f0f0; border-radius: 5px; font-weight: bold;">☀️ Hè</div>
            <a href="cart.php">🛒 Giỏ hàng</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="logout.php">👋 Đăng xuất</a>
            <?php else: ?>
                <a href="login.php">👤 Đăng nhập</a>
            <?php endif; ?>
        </div>
        <script>
            const weatherEl = document.getElementById('weather');
            const weathers = [
                {emoji: '☀️', text: 'Hè', season: 'summer'},
                {emoji: '🍂', text: 'Thu', season: 'autumn'},
                {emoji: '❄️', text: 'Đông', season: 'winter'},
                {emoji: '🌸', text: 'Xuân', season: 'spring'}
            ];
            let currentWeather = 0;
            weatherEl.addEventListener('click', () => {
                currentWeather = (currentWeather + 1) % weathers.length;
                const w = weathers[currentWeather];
                weatherEl.textContent = w.emoji + ' ' + w.text;
            });
        </script>
    </div>
    <?php include 'nav.php'; ?>
</header>