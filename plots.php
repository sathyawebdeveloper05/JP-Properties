<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../config.php';

$pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

// Handle Add with image upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_plot'])) {
    $title = trim($_POST['title']);
    $size = trim($_POST['size']);
    $price = floatval(str_replace(',', '', $_POST['price']));
    $status = $_POST['status'];
    $description = trim($_POST['description']);
    $location = trim($_POST['location'] ?? '');
    $badge = trim($_POST['badge'] ?? '');
    $facing = trim($_POST['facing'] ?? '');
    $approval = trim($_POST['approval'] ?? '');

    $main_image = '';
    if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = __DIR__ . '/../uploads/plots/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $ext = strtolower(pathinfo($_FILES['main_image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (in_array($ext, $allowed) && $_FILES['main_image']['size'] <= 5 * 1024 * 1024) {
            $main_image = time() . '_' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['main_image']['tmp_name'], $uploadDir . $main_image);
        } else {
            $_SESSION['msg'] = "Invalid image (max 5MB, JPG/PNG/GIF/WEBP)";
            header("Location: plots.php");
            exit;
        }
    }

    $stmt = $pdo->prepare("INSERT INTO plots (title, size, price, status, description, location, badge, facing, approval, main_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$title, $size, $price, $status, $description, $location, $badge, $facing, $approval, $main_image]);
    $_SESSION['msg'] = "Plot added successfully.";
    header("Location: plots.php");
    exit;
}

// Handle Delete (also delete image file)
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT main_image FROM plots WHERE id = ?");
    $stmt->execute([$id]);
    $plot = $stmt->fetch();
    if ($plot && $plot['main_image']) {
        $file = __DIR__ . '/../uploads/plots/' . $plot['main_image'];
        if (file_exists($file)) unlink($file);
    }
    $pdo->prepare("DELETE FROM plots WHERE id = ?")->execute([$id]);
    $_SESSION['msg'] = "Plot deleted.";
    header("Location: plots.php");
    exit;
}

// Filters
$filter_status = $_GET['status'] ?? 'all';
$where = "WHERE 1=1";
$params = [];
if ($filter_status !== 'all') {
    $where .= " AND status = ?";
    $params[] = $filter_status;
}
$sql = "SELECT * FROM plots $where ORDER BY id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$plots = $stmt->fetchAll();

$page_title = "Plot Management";
include 'includes/header.php';
?>

<div class="page-header">
    <h1>🏡 Plot Management</h1>
    <button class="btn-add" onclick="toggleAddForm()">+ Add New Plot</button>
</div>

<?php if (isset($_SESSION['msg'])): ?>
    <div class="alert alert-success"><?= htmlspecialchars($_SESSION['msg']) ?></div>
    <?php unset($_SESSION['msg']); ?>
<?php endif; ?>

<!-- Add Plot Form -->
<div id="addForm" style="display:none; background:#1e1e2f; padding:20px; border-radius:16px; margin-bottom:30px;">
    <h3>➕ Add Plot</h3>
    <form method="post" enctype="multipart/form-data">
        <div class="form-row">
            <input type="text" name="title" placeholder="Plot title / number" required>
            <input type="text" name="size" placeholder="Size (sq.yds / sq.ft)" required>
            <input type="text" name="price" placeholder="Price (₹) - numeric only" required>
            <select name="status">
                <option value="Available">Available</option>
                <option value="Reserved">Reserved</option>
                <option value="Sold">Sold</option>
            </select>
        </div>
        <div class="form-row">
            <input type="text" name="location" placeholder="Location (e.g. Emerald Heights, Coimbatore)">
            <input type="text" name="badge" placeholder="Badge (e.g. Few Plots Left)">
            <input type="text" name="facing" placeholder="Facing (East/West/North/South)">
            <input type="text" name="approval" placeholder="Approval (DTCP / RERA)">
        </div>
        <textarea name="description" placeholder="Description (optional)" rows="2"></textarea>
        <div class="form-group">
            <label>Main Image (JPG, PNG, GIF, WEBP, max 5MB)</label>
            <input type="file" name="main_image" accept="image/*">
        </div>
        <button type="submit" name="add_plot" class="btn-save">Save Plot</button>
        <button type="button" class="btn-cancel" onclick="toggleAddForm()">Cancel</button>
    </form>
</div>

<!-- Plots Table -->
<div class="table-responsive">
    <table class="leads-table">
        <thead>
            <tr><th>ID</th><th>Image</th><th>Title</th><th>Size</th><th>Price (₹)</th><th>Status</th><th>Location</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php if (count($plots) === 0): ?>
                <tr><td colspan="8" class="text-center">No plots found. Add your first plot!</td></tr>
            <?php else: ?>
                <?php foreach ($plots as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td class="plot-thumb">
                        <?php if (!empty($p['main_image']) && file_exists(__DIR__ . '/../uploads/plots/' . $p['main_image'])): ?>
                            <img src="../uploads/plots/<?= htmlspecialchars($p['main_image']) ?>" style="width:60px; height:45px; object-fit:cover; border-radius:4px;">
                        <?php else: ?>
                            <span style="color:#666;">No image</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($p['title']) ?></td>
                    <td><?= htmlspecialchars($p['size']) ?></td>
                    <td><?= is_numeric($p['price']) ? '₹' . number_format($p['price'], 2) : htmlspecialchars($p['price']) ?></td>
                    <td><span class="status-badge status-<?= strtolower($p['status']) ?>"><?= $p['status'] ?></span></td>
                    <td><?= htmlspecialchars($p['location'] ?: '—') ?></td>
                    <td class="actions">
                        <a href="plot_edit.php?id=<?= $p['id'] ?>">Edit</a>
                        <a href="?delete=<?= $p['id'] ?>" class="btn-delete" onclick="return confirm('Delete this plot?')">🗑️ Del</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
     </table>
</div>

<script>
function toggleAddForm() {
    let f = document.getElementById('addForm');
    f.style.display = f.style.display === 'none' ? 'block' : 'none';
}
</script>

<style>
.form-row { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 12px; }
.form-row input, .form-row select { flex: 1; padding: 8px; background: #2a2a3a; border: 1px solid #3a3a4a; color: white; border-radius: 8px; }
textarea { width: 100%; background: #2a2a3a; border: 1px solid #3a3a4a; color: white; border-radius: 8px; margin-bottom: 12px; }
.btn-add { background: #D4AF37; color: black; padding: 8px 18px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; }
.btn-cancel { background: #555; color: white; padding: 8px 18px; border: none; border-radius: 8px; cursor: pointer; margin-left: 8px; }
.alert-success { background: #2e7d32; color: white; padding: 10px; border-radius: 8px; margin-bottom: 20px; }
.text-center { text-align: center; }
.status-available { background: #0066cc20; color: #66b5ff; border: 1px solid #0066cc; }
.status-reserved { background: #ffaa0020; color: #ffcc44; border: 1px solid #ffaa00; }
.status-sold { background: #ef444420; color: #f87171; border: 1px solid #ef4444; }
.plot-thumb img { border: 1px solid #333; }
</style>

<?php include 'includes/footer.php'; ?>