<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../config.php';
$pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $location = trim($_POST['location']);
    $price = trim($_POST['price']);
    $size = trim($_POST['size']);
    $badge = trim($_POST['badge']);
    $facing = trim($_POST['facing']);
    $approval = trim($_POST['approval']);
    $description = trim($_POST['description']);
    $status = $_POST['status'];
    $imageName = '';

    // Handle file upload
    if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg','jpeg','png','gif','webp'];
        $ext = strtolower(pathinfo($_FILES['main_image']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed) && $_FILES['main_image']['size'] <= 5*1024*1024) {
            $imageName = time() . '_' . uniqid() . '.' . $ext;
            $uploadPath = __DIR__ . '/../uploads/plots/' . $imageName;
            move_uploaded_file($_FILES['main_image']['tmp_name'], $uploadPath);
        } else {
            $error = "Invalid image file. Use JPG, PNG, GIF, WEBP (max 5MB).";
        }
    }

    if (empty($error)) {
        $stmt = $pdo->prepare("INSERT INTO plots (title, location, price, size, badge, facing, approval, description, status, main_image) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$title, $location, $price, $size, $badge, $facing, $approval, $description, $status, $imageName]);
        $success = "Plot added successfully!";
    }
}
$page_title = "Add Plot";
include 'includes/header.php';
?>
<div class="edit-card">
    <h2>Add New Plot</h2>
    <?php if($success): ?><div class="alert success"><?php echo $success; ?> <a href="plots.php">View all</a></div><?php endif; ?>
    <?php if($error): ?><div class="alert error"><?php echo $error; ?></div><?php endif; ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-row"><div class="form-group"><label>Title *</label><input type="text" name="title" required></div><div class="form-group"><label>Location *</label><input type="text" name="location" required></div></div>
        <div class="form-row"><div class="form-group"><label>Price *</label><input type="text" name="price" placeholder="₹48 Lakhs" required></div><div class="form-group"><label>Size *</label><input type="text" name="size" placeholder="2,400 sq.ft" required></div></div>
        <div class="form-row"><div class="form-group"><label>Badge (e.g. Few Plots Left)</label><input type="text" name="badge"></div><div class="form-group"><label>Facing</label><input type="text" name="facing" placeholder="East"></div></div>
        <div class="form-row"><div class="form-group"><label>Approval</label><input type="text" name="approval" value="DTCP & RERA Approved"></div><div class="form-group"><label>Status</label><select name="status"><option>Available</option><option>Reserved</option><option>Sold</option></select></div></div>
        <div class="form-group"><label>Description</label><textarea name="description" rows="3"></textarea></div>
        <div class="form-group"><label>Main Image (JPG, PNG, GIF, WEBP, max 5MB)</label><input type="file" name="main_image" accept="image/*"></div>
        <button type="submit" class="btn-save">Save Plot</button>
    </form>
</div>
<?php include 'includes/footer.php'; ?>