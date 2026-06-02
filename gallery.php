<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../config.php';
$pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

// Handle image upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['gallery_image'])) {
    $title = trim($_POST['title']);
    $allowed = ['jpg','jpeg','png','gif','webp'];
    $ext = strtolower(pathinfo($_FILES['gallery_image']['name'], PATHINFO_EXTENSION));
    if ($title && in_array($ext, $allowed) && $_FILES['gallery_image']['size'] <= 5*1024*1024) {
        $imageName = time() . '_' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['gallery_image']['tmp_name'], __DIR__ . '/../uploads/gallery/' . $imageName);
        $pdo->prepare("INSERT INTO gallery (title, image) VALUES (?, ?)")->execute([$title, $imageName]);
    }
}
$images = $pdo->query("SELECT * FROM gallery ORDER BY created_at DESC")->fetchAll();
$page_title = "Gallery Management";
include 'includes/header.php';
?>
<div class="page-header"><h1><i class="fas fa-images"></i> Gallery Management</h1></div>
<form method="POST" enctype="multipart/form-data" class="filter-form" style="margin-bottom:30px;">
    <input type="text" name="title" placeholder="Image Title" required style="flex:2;">
    <input type="file" name="gallery_image" accept="image/*" required>
    <button type="submit" class="btn-filter">Upload Image</button>
</form>
<div class="gallery-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:20px;">
    <?php foreach($images as $img): ?>
    <div style="background:#111;border:1px solid #2a2a2a;border-radius:12px;overflow:hidden;">
        <img src="../uploads/gallery/<?php echo htmlspecialchars($img['image']); ?>" style="width:100%;height:160px;object-fit:cover;">
        <div style="padding:12px;">
            <p><?php echo htmlspecialchars($img['title']); ?></p>
            <a href="gallery_delete.php?id=<?php echo $img['id']; ?>" class="btn-delete" style="display:inline-block;margin-top:8px;" onclick="return confirm('Delete this image?')">Delete</a>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php include 'includes/footer.php'; ?>