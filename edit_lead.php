<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../config.php';

$pdo = new PDO(
    "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
    DB_USER,
    DB_PASS,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$id = (int) ($_GET['id'] ?? 0);
if (!$id) {
    header('Location: dashboard.php');
    exit;
}

// Fetch lead data
$stmt = $pdo->prepare("SELECT * FROM site_visit_requests WHERE id = ?");
$stmt->execute([$id]);
$lead = $stmt->fetch();
if (!$lead) {
    header('Location: dashboard.php');
    exit;
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $phone    = trim($_POST['phone']);
    $email    = trim($_POST['email']);
    $budget   = trim($_POST['budget']);
    $plot_int = trim($_POST['plot_interest']);
    $status   = $_POST['status'];

    $update = $pdo->prepare("
        UPDATE site_visit_requests 
        SET name = ?, phone = ?, email = ?, budget = ?, plot_interest = ?, status = ?
        WHERE id = ?
    ");
    $update->execute([$name, $phone, $email, $budget, $plot_int, $status, $id]);

    $_SESSION['message'] = "Lead updated successfully.";
    header("Location: dashboard.php#leads-section");
    exit;
}

$page_title = "Edit Lead";
include 'includes/header.php';
?>

<div class="form-container" style="max-width:700px; margin:40px auto; background:#1e1e2f; padding:30px; border-radius:16px;">
    <h2>✏️ Edit Lead (ID: <?= $lead['id'] ?>)</h2>
    <form method="post">
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="name" value="<?= htmlspecialchars($lead['name']) ?>" required>
        </div>
        <div class="form-group">
            <label>Phone</label>
            <input type="tel" name="phone" value="<?= htmlspecialchars($lead['phone']) ?>" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($lead['email']) ?>">
        </div>
        <div class="form-group">
            <label>Budget</label>
            <input type="text" name="budget" value="<?= htmlspecialchars($lead['budget']) ?>">
        </div>
        <div class="form-group">
            <label>Plot Interest</label>
            <input type="text" name="plot_interest" value="<?= htmlspecialchars($lead['plot_interest']) ?>">
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="new" <?= $lead['status'] == 'new' ? 'selected' : '' ?>>New</option>
                <option value="contacted" <?= $lead['status'] == 'contacted' ? 'selected' : '' ?>>Contacted</option>
                <option value="visited" <?= $lead['status'] == 'visited' ? 'selected' : '' ?>>Visited</option>
                <option value="converted" <?= $lead['status'] == 'converted' ? 'selected' : '' ?>>Converted</option>
                <option value="dead" <?= $lead['status'] == 'dead' ? 'selected' : '' ?>>Dead</option>
            </select>
        </div>
        <button type="submit" class="btn-save">💾 Save Changes</button>
        <a href="dashboard.php" class="btn-cancel">Cancel</a>
    </form>
</div>

<style>
.form-group { margin-bottom: 20px; }
.form-group label { display: block; margin-bottom: 6px; font-weight: bold; color: #D4AF37; }
.form-group input, .form-group select { width: 100%; padding: 10px; background: #2a2a3a; border: 1px solid #3a3a4a; color: white; border-radius: 8px; }
.btn-save { background: #D4AF37; color: #000; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; }
.btn-cancel { background: #555; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; margin-left: 10px; }
</style>

<?php include 'includes/footer.php'; ?>