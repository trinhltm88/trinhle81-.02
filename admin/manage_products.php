<?php
session_start();
include '../includes/db_connect.php';

// 🔒 Admin protection: only user_id = 1 can access
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 1) {
    header('Location: ../login.php?redirect=admin/manage_products.php');
    exit;
}

$message = '';
$error = '';

// === DELETE PRODUCT ===
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    if ($stmt->execute([$id])) {
        $message = "✅ Đã xóa sản phẩm thành công!";
    }
}

// === HANDLE FORM SUBMISSION (ADD/EDIT) ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (int)$_POST['price'];
    $category = $_POST['category'];
    $stock = (int)$_POST['stock'];
    $image_url = trim($_POST['image_url']);
    $season = $_POST['season'] ?? null;

    // Validation
    if (empty($name) || empty($price) || empty($category)) {
        $error = "❌ Vui lòng điền đầy đủ thông tin bắt buộc.";
    } elseif ($price <= 0 || $stock < 0) {
        $error = "❌ Giá và số lượng phải hợp lệ.";
    } else {
        if ($id) {
            // 🔁 UPDATE
            $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, category=?, stock=?, image_url=?, season=? WHERE id=?");
            $success = $stmt->execute([$name, $description, $price, $category, $stock, $image_url, $season, $id]);
            $message = $success ? "✅ Cập nhật sản phẩm thành công!" : "❌ Lỗi khi cập nhật.";
        } else {
            // ➕ ADD
            $stmt = $pdo->prepare("INSERT INTO products (name, description, price, category, stock, image_url, season) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $success = $stmt->execute([$name, $description, $price, $category, $stock, $image_url, $season]);
            $message = $success ? "✅ Thêm sản phẩm mới thành công!" : "❌ Lỗi khi thêm sản phẩm.";
        }
    }
}

// === FETCH PRODUCTS ===
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
$products = $stmt->fetchAll();

// === FETCH PRODUCT TO EDIT ===
$edit_product = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $edit_product = $stmt->fetch();
}

$page_title = "Quản lý sản phẩm - Admin";
include '../includes/header.php';
?>

<main class="container" style="margin: 30px 0;">
    <h1 style="color: #c8102e; margin-bottom: 20px;">🛠️ Quản lý sản phẩm</h1>

    <!-- Messages -->
    <?php if ($message): ?>
        <div style="background: #48bb78; color: white; padding: 12px; border-radius: 6px; margin-bottom: 20px;"><?= $message ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div style="background: #feb2b2; color: #721c24; padding: 12px; border-radius: 6px; margin-bottom: 20px;"><?= $error ?></div>
    <?php endif; ?>

    <!-- Product Form (Add/Edit) -->
    <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 3px 10px rgba(0,0,0,0.08); margin-bottom: 30px;">
        <h2 style="margin-bottom: 20px; color: #2d3748;"><?= $edit_product ? '✏️ Sửa sản phẩm' : '➕ Thêm sản phẩm mới' ?></h2>
        <form method="POST" style="max-width: 700px;">
            <input type="hidden" name="id" value="<?= $edit_product['id'] ?? '' ?>">

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Tên sản phẩm *</label>
                <input type="text" name="name" value="<?= htmlspecialchars($edit_product['name'] ?? '') ?>" required 
                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Mô tả</label>
                <textarea name="description" rows="3" 
                          style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;"><?= htmlspecialchars($edit_product['description'] ?? '') ?></textarea>
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Giá (VND) *</label>
                <input type="number" name="price" value="<?= $edit_product['price'] ?? '' ?>" required min="1"
                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Danh mục *</label>
                <select name="category" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                    <option value="">-- Chọn --</option>
                    <option value="nu" <?= ($edit_product['category'] ?? '') == 'nu' ? 'selected' : '' ?>>NỮ</option>
                    <option value="nam" <?= ($edit_product['category'] ?? '') == 'nam' ? 'selected' : '' ?>>NAM</option>
                    <option value="be-gai" <?= ($edit_product['category'] ?? '') == 'be-gai' ? 'selected' : '' ?>>BÉ GÁI</option>
                    <option value="be-trai" <?= ($edit_product['category'] ?? '') == 'be-trai' ? 'selected' : '' ?>>BÉ TRAI</option>
                    <option value="new" <?= ($edit_product['category'] ?? '') == 'new' ? 'selected' : '' ?>>SẢN PHẨM MỚI</option>
                    <option value="canifa-s" <?= ($edit_product['category'] ?? '') == 'canifa-s' ? 'selected' : '' ?>>CANIFA S</option>
                    <option value="school" <?= ($edit_product['category'] ?? '') == 'school' ? 'selected' : '' ?>>ĐỒNG PHỤC</option>
                </select>
            </div>

                <div style="margin-bottom: 15px;">
                    <label>Mùa phù hợp:</label>
                    <select name="season" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                        <option value="summer" <?= ($edit_product['season'] ?? 'summer') == 'summer' ? 'selected' : '' ?>>Hè</option>
                        <option value="winter" <?= ($edit_product['season'] ?? '') == 'winter' ? 'selected' : '' ?>>Đông</option>
                        <option value="spring" <?= ($edit_product['season'] ?? '') == 'spring' ? 'selected' : '' ?>>Xuân</option>
                        <option value="autumn" <?= ($edit_product['season'] ?? '') == 'autumn' ? 'selected' : '' ?>>Thu</option>
                    </select>
                </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Số lượng tồn</label>
                <input type="number" name="stock" value="<?= $edit_product['stock'] ?? 100 ?>" min="0"
                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
            </div>

            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 5px; font-weight: 600;">Đường dẫn ảnh (optional)</label>
                <input type="text" name="image_url" value="<?= htmlspecialchars($edit_product['image_url'] ?? '') ?>"
                       placeholder="Ví dụ: assets/images/products/nam/nam1.jpg"
                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px;">
                <div style="font-size: 12px; color: #666; margin-top: 5px;">
                    Nếu để trống, sẽ dùng hình mặc định.
                </div>
            </div>

            <button type="submit" class="btn" style="padding: 12px 25px; font-size: 16px;">
                <?= $edit_product ? 'Cập nhật' : 'Thêm sản phẩm' ?>
            </button>
            <?php if ($edit_product): ?>
                <a href="manage_products.php" class="btn" style="background: #718096; padding: 12px 25px; font-size: 16px; margin-left: 10px;">Hủy</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- Product List -->
    <h2 style="margin: 30px 0 20px; color: #2d3748;">Danh sách sản phẩm (<?= count($products) ?>)</h2>
    <div style="overflow-x: auto; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.08);">
        <table style="width: 100%; border-collapse: collapse; background: white;">
            <thead>
                <tr style="background: #2d3748; color: white;">
                    <th>ID</th>
                    <th>Hình</th>
                    <th>Tên</th>
                    <th>Giá</th>
                    <th>Danh mục</th>
                    <th>Tồn kho</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                    <tr style="border-bottom: 1px solid #edf2f7;">
                        <td style="padding: 12px; text-align: center;"><?= $p['id'] ?></td>
                        <td style="padding: 12px; text-align: center;">
                            <?php if ($p['image_url']): ?>
                                <?php 
                                    $img = htmlspecialchars($p['image_url']);
                                    $is_external = (strpos($img, 'http') === 0);
                                ?>
                                <img src="<?= $is_external ? $img : '../' . $img ?>" 
                                     alt="Product" width="50" style="border-radius: 4px;">
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td><?= number_format($p['price'], 0, ',', '.') ?>đ</td>
                        <td><?= htmlspecialchars($p['category']) ?></td>
                        <td><?= $p['stock'] ?></td>
                        <td style="text-align: center;">
                            <a href="?edit=<?= $p['id'] ?>" style="color: #3182ce; margin-right: 15px;" title="Sửa">✏️</a>
                            <a href="?delete=<?= $p['id'] ?>" 
                               onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')" 
                               style="color: #e53e3e;" title="Xóa">🗑️</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<?php include '../includes/footer.php'; ?>