<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../config.php';

$pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
]);

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header('Location: plots.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM plots WHERE id = ?");
$stmt->execute([$id]);
$plot = $stmt->fetch();
if (!$plot) {
    header('Location: plots.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title'] ?? '');
    $size        = trim($_POST['size'] ?? '');
    $price       = trim($_POST['price'] ?? '');
    $status      = $_POST['status'] ?? 'Available';
    $description = trim($_POST['description'] ?? '');
    $location    = trim($_POST['location'] ?? '');
    $badge       = trim($_POST['badge'] ?? '');
    $facing      = trim($_POST['facing'] ?? '');
    $approval    = trim($_POST['approval'] ?? '');
    $main_image  = $plot['main_image'];

    if (empty($title) || empty($size) || empty($price)) {
        $error = "Title, Size, and Price are required.";
    } else {
        // Handle new image upload
        if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/plots/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            $ext = strtolower(pathinfo($_FILES['main_image']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','gif','webp'];
            if (in_array($ext, $allowed) && $_FILES['main_image']['size'] <= 5*1024*1024) {
                // Delete old image if exists
                if ($plot['main_image'] && file_exists($uploadDir . $plot['main_image'])) {
                    unlink($uploadDir . $plot['main_image']);
                }
                $main_image = time() . '_' . uniqid() . '.' . $ext;
                move_uploaded_file($_FILES['main_image']['tmp_name'], $uploadDir . $main_image);
            } else {
                $error = "Invalid image. Use JPG, PNG, GIF, WEBP (max 5MB).";
            }
        }

        // Remove existing image if checkbox is ticked
        if (isset($_POST['remove_image']) && $_POST['remove_image'] == '1') {
            $oldFile = __DIR__ . '/../uploads/plots/' . $plot['main_image'];
            if ($plot['main_image'] && file_exists($oldFile)) {
                unlink($oldFile);
            }
            $main_image = '';
        }

        if (empty($error)) {
            $update = $pdo->prepare("UPDATE plots SET title=?, size=?, price=?, status=?, description=?, location=?, badge=?, facing=?, approval=?, main_image=? WHERE id=?");
            $update->execute([$title, $size, $price, $status, $description, $location, $badge, $facing, $approval, $main_image, $id]);
            $success = "Plot updated successfully.";
            // Refresh plot data
            $stmt = $pdo->prepare("SELECT * FROM plots WHERE id = ?");
            $stmt->execute([$id]);
            $plot = $stmt->fetch();
        }
    }
}

function safePriceValue($price) {
    return is_numeric($price) ? number_format((float)$price, 2) : htmlspecialchars($price);
}

include 'includes/header.php';
?>

<div class="edit-card" style="max-width:700px; margin:40px auto;">
    <h2>✏️ Edit Plot #<?= $id ?></h2>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="form-group"><label>Title</label><input type="text" name="title" value="<?= htmlspecialchars($plot['title']) ?>" required></div>
        <div class="form-group"><label>Size</label><input type="text" name="size" value="<?= htmlspecialchars($plot['size']) ?>" required></div>
        <div class="form-group"><label>Price (₹)</label><input type="text" name="price" value="<?= safePriceValue($plot['price']) ?>" required></div>
        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="Available" <?= $plot['status'] == 'Available' ? 'selected' : '' ?>>Available</option>
                <option value="Reserved" <?= $plot['status'] == 'Reserved' ? 'selected' : '' ?>>Reserved</option>
                <option value="Sold" <?= $plot['status'] == 'Sold' ? 'selected' : '' ?>>Sold</option>
            </select>
        </div>
        <div class="form-group"><label>Location</label><input type="text" name="location" value="<?= htmlspecialchars($plot['location']) ?>"></div>
        <div class="form-group"><label>Badge</label><input type="text" name="badge" value="<?= htmlspecialchars($plot['badge']) ?>"></div>
        <div class="form-group"><label>Facing</label><input type="text" name="facing" value="<?= htmlspecialchars($plot['facing']) ?>"></div>
        <div class="form-group"><label>Approval</label><input type="text" name="approval" value="<?= htmlspecialchars($plot['approval']) ?>"></div>
        <div class="form-group"><label>Description</label><textarea name="description" rows="3"><?= htmlspecialchars($plot['description']) ?></textarea></div>

        <div class="form-group">
            <label>Current Image</label>
            <?php if (!empty($plot['main_image']) && file_exists(__DIR__ . '/../uploads/plots/' . $plot['main_image'])): ?>
                <div><img src="../uploads/plots/<?= urlencode($plot['main_image']) ?>" style="max-width:200px; border-radius:8px; margin:10px 0;"></div>
                <label><input type="checkbox" name="remove_image" value="1"> Remove this image</label>
            <?php else: ?>
                <p>No image uploaded.</p>
            <?php endif; ?>
        </div>
        <div class="form-group"><label>Upload New Image (leave empty to keep current)</label><input type="file" name="main_image" accept="image/*"></div>

        <button type="submit" class="btn-save">💾 Update Plot</button>
        <a href="plots.php" class="btn-cancel" style="background:#555; padding:10px 20px; border-radius:8px; margin-left:10px; text-decoration:none;">Cancel</a>
    </form>
</div>

<?php include 'includes/footer.php'; ?>