<?php
session_start();
include '../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 1) {
    header('Location: ../login.php');
    exit;
}

// Handle Delete
if (isset($_GET['del'])) {
    $del_id = (int)$_GET['del'];
    $pdo->prepare("DELETE FROM outfits WHERE id = ?")->execute([$del_id]);
    header('Location: manage_outfits.php');
    exit;
}

// Handle Save
$message = '';
if ($_POST['name'] ?? null) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $productIds = json_encode(array_filter($_POST['product_ids'] ?? [], 'is_numeric'));
    if (!empty($name) && $productIds !== '[]' && count(json_decode($productIds, true)) >= 2) {
        $stmt = $pdo->prepare("INSERT INTO outfits (name, description, product_ids) VALUES (?, ?, ?)");
        $stmt->execute([$name, $desc, $productIds]);
        $message = "✅ Tạo outfit thành công!";
    } else {
        $message = "❌ Vui lòng chọn ít nhất 2 sản phẩm.";
    }
}

// Fetch all outfits & products
$outfits = $pdo->query("SELECT * FROM outfits ORDER BY id DESC")->fetchAll();
$products = $pdo->query("SELECT id, name FROM products")->fetchAll();

$page_title = "Quản lý Outfit";
include '../includes/header.php';
?>
<main class="container" style="margin:30px 0;">
    <h2>➕ Tạo Outfit Mới</h2>
    <form method="POST" style="background:white; padding:20px; border-radius:10px; margin:20px 0;">
        <div style="margin:15px 0;">
            <label>Tên Outfit:</label>
            <input type="text" name="name" required style="width:100%; padding:8px;">
        </div>
        <div style="margin:15px 0;">
            <label>Mô tả:</label>
            <textarea name="description" style="width:100%; padding:8px;"></textarea>
        </div>
        <div style="margin:15px 0;">
            <label>Chọn sản phẩm (ít nhất 2):</label><br>
            <?php foreach ($products as $p): ?>
                <label style="display:inline-block; margin-right:15px;">
                    <input type="checkbox" name="product_ids[]" value="<?= $p['id'] ?>">
                    <?= htmlspecialchars($p['name']) ?>
                </label>
            <?php endforeach; ?>
        </div>
        <button type="submit" class="btn">Lưu Outfit</button>
    </form>

    <?php if ($message): ?>
        <div style="background:#48bb78; color:white; padding:10px; border-radius:5px; margin:20px 0;"><?= $message ?></div>
    <?php endif; ?>

    <h2>Danh sách Outfit</h2>
    <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(300px,1fr)); gap:20px; margin-top:20px;">
        <?php foreach ($outfits as $o): 
            $ids = json_decode($o['product_ids'], true);
            if (!$ids) continue;
        ?>
            <div style="background:#f8fafc; padding:15px; border-radius:10px; border:1px solid #e2e8f0;">
                <strong><?= htmlspecialchars($o['name']) ?></strong>
                <p style="font-size:14px; color:#666; margin:10px 0;"><?= htmlspecialchars($o['description']) ?></p>
                <div>Sản phẩm: <?= count($ids) ?></div>
                <div style="margin-top:10px;">
                    <a href="?del=<?= $o['id'] ?>" onclick="return confirm('Xóa?')" style="color:#e53e3e;">🗑️ Xóa</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>
<?php include '../includes/footer.php'; ?>
