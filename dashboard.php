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

// ---------- STATS ----------
// Lead stats
$leadStats = $pdo->query("SELECT status, COUNT(*) as cnt FROM site_visit_requests GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
$totalLeads = array_sum($leadStats);

// Plot stats
$plotStats = $pdo->query("SELECT status, COUNT(*) as cnt FROM plots GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
$totalPlots = array_sum($plotStats);
$galleryCount = $pdo->query("SELECT COUNT(*) FROM gallery")->fetchColumn();

// Recent leads (last 5)
$recentLeads = $pdo->query("SELECT id, name, phone, status, created_at FROM site_visit_requests ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Recent plot enquiries (joins plots)
$recentEnquiries = $pdo->query("
    SELECT s.id, s.name, s.phone, p.title as plot_name, s.status, s.created_at
    FROM site_visit_requests s
    LEFT JOIN plots p ON s.plot_id = p.id
    ORDER BY s.created_at DESC
    LIMIT 5
")->fetchAll();

// Recent gallery images
$recentGallery = $pdo->query("SELECT id, title, image FROM gallery ORDER BY created_at DESC LIMIT 5")->fetchAll();

// Original leads table logic (unchanged but uses same $pdo)
$where = "WHERE 1=1";
$params = [];
if (!empty($_GET['search'])) {
    $where .= " AND (name LIKE :search OR phone LIKE :search OR email LIKE :search)";
    $params[':search'] = '%' . $_GET['search'] . '%';
}
if (!empty($_GET['status']) && $_GET['status'] !== 'all') {
    $where .= " AND status = :status";
    $params[':status'] = $_GET['status'];
}
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page - 1) * $limit;

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM site_visit_requests $where");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$totalPages = (int)ceil($total / $limit);

$sql = "SELECT * FROM site_visit_requests $where ORDER BY created_at DESC LIMIT :limit OFFSET :offset";
$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) { $stmt->bindValue($k, $v); }
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$leads = $stmt->fetchAll();

$page_title = "Dashboard";
include 'includes/header.php';
?>

<!-- Statistics Row (Lead + Plot) -->
<div class="stats-row">
    <div class="stat-card"><h3><?php echo $totalLeads; ?></h3><span>Total Leads</span></div>
    <div class="stat-card"><h3><?php echo $leadStats['new'] ?? 0; ?></h3><span>New Leads</span></div>
<!--     <div class="stat-card"><h3><?php echo $leadStats['contacted'] ?? 0; ?></h3><span>Contacted</span></div>
    <div class="stat-card"><h3><?php echo $leadStats['visited'] ?? 0; ?></h3><span>Visited</span></div>
    <div class="stat-card"><h3><?php echo $leadStats['converted'] ?? 0; ?></h3><span>Converted</span></div> -->
    <div class="stat-card"><h3><?php echo $totalPlots; ?></h3><span>Total Plots</span></div>
    <div class="stat-card"><h3><?php echo $plotStats['Available'] ?? 0; ?></h3><span>Available Plots</span></div>
<!--     <div class="stat-card"><h3><?php echo $plotStats['Reserved'] ?? 0; ?></h3><span>Reserved</span></div>
    <div class="stat-card"><h3><?php echo $plotStats['Sold'] ?? 0; ?></h3><span>Sold</span></div> -->
    <div class="stat-card"><h3><?php echo $galleryCount; ?></h3><span>Gallery Images</span></div>
</div>

<!-- Lead Status Chart -->
<div style="margin-bottom: 40px;">
    <canvas id="leadStatusChart" style="max-height: 300px; width:100%;"></canvas>
</div>

<!-- Recent Items Grid -->
<div class="recent-grid">
    <div class="recent-card">
        <h4>📋 Recent Leads</h4>
        <table class="recent-table">
            <?php foreach($recentLeads as $lead): ?>
            <tr>
                <td><?php echo htmlspecialchars($lead['name']); ?></td>
                <td><?php echo htmlspecialchars($lead['phone']); ?></td>
                <td><span class="status-badge status-<?php echo $lead['status']; ?>"><?php echo ucfirst($lead['status']); ?></span></td>
                <td><?php echo date('d M', strtotime($lead['created_at'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <div class="recent-card">
        <h4>🏡 Recent Plot Enquiries</h4>
        <table class="recent-table">
            <?php foreach($recentEnquiries as $enq): ?>
            <tr>
                <td><?php echo htmlspecialchars($enq['name']); ?></td>
                <td><?php echo htmlspecialchars($enq['phone']); ?></td>
                <td><?php echo htmlspecialchars($enq['plot_name'] ?? '—'); ?></td>
                <td><?php echo date('d M', strtotime($enq['created_at'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <div class="recent-card">
        <h4>🖼️ Recent Gallery Uploads</h4>
        <?php foreach($recentGallery as $img): ?>
        <div style="display: flex; align-items:center; gap:10px; margin-bottom:12px;">
            <img src="../uploads/gallery/<?php echo htmlspecialchars($img['image']); ?>" class="gallery-thumb" alt="">
            <span><?php echo htmlspecialchars($img['title']); ?></span>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Original Leads Management Section (fully preserved) -->
<div id="leads-section">
    <div class="page-header">
        <h1><i class="fas fa-calendar-check"></i> Site Visit Requests</h1>
    </div>
    <form method="GET" class="filter-form">
        <input type="text" name="search" placeholder="Search name, phone, email…" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
        <select name="status">
            <option value="all">All Status</option>
            <?php foreach (['new','contacted','visited','converted','dead'] as $s): ?>
                <option value="<?php echo $s; ?>" <?php echo (($_GET['status'] ?? '') === $s) ? 'selected' : ''; ?>><?php echo ucfirst($s); ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn-filter"><i class="fas fa-search"></i> Filter</button>
        <a href="dashboard.php" class="btn-reset"><i class="fas fa-undo-alt"></i> Reset</a>
    </form>
    <div class="table-responsive">
        <table class="leads-table">
            <thead>
                <tr><th>ID</th><th>Name</th><th>Phone</th><th>Email</th><th>Budget</th><th>Plot Interest</th><th>Status</th><th>Submitted</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php if(count($leads) === 0): ?>
                <tr><td colspan="9" class="text-center">No leads found.</td></tr>
            <?php else: ?>
                <?php foreach($leads as $lead): ?>
                <tr>
                    <td><?php echo $lead['id']; ?></td>
                    <td><?php echo htmlspecialchars($lead['name']); ?></td>
                    <td><a href="tel:<?php echo htmlspecialchars($lead['phone']); ?>" style="color:#D4AF37;"><?php echo htmlspecialchars($lead['phone']); ?></a></td>
                    <td><?php echo htmlspecialchars($lead['email'] ?? '—'); ?></td>
                    <td><?php echo htmlspecialchars($lead['budget']); ?></td>
                    <td><?php echo htmlspecialchars($lead['plot_interest'] ?? '—'); ?></td>
                    <td><span class="status-badge status-<?php echo $lead['status']; ?>"><?php echo ucfirst($lead['status']); ?></span></td>
                    <td><?php echo date('d M Y, h:i A', strtotime($lead['created_at'])); ?></td>
                    <td class="actions">
                        <a href="edit_lead.php?id=<?php echo $lead['id']; ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                        <a href="delete_lead.php?id=<?php echo $lead['id']; ?>" class="btn-delete" onclick="return confirm('Delete lead?')"><i class="fas fa-trash-alt"></i> Del</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if($totalPages > 1): ?>
    <div class="pagination">
        <?php
        $qs = http_build_query(['search' => $_GET['search'] ?? '', 'status' => $_GET['status'] ?? '']);
        for ($i = 1; $i <= $totalPages; $i++): ?>
            <a href="?page=<?php echo $i; ?>&<?php echo $qs; ?>" class="<?php echo $i === $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
</div>

<script>
    // Chart.js for lead status
    const ctx = document.getElementById('leadStatusChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['New', 'Contacted', 'Visited', 'Converted', 'Dead'],
            datasets: [{
                label: 'Number of Leads',
                data: [<?php echo $leadStats['new'] ?? 0; ?>, <?php echo $leadStats['contacted'] ?? 0; ?>, <?php echo $leadStats['visited'] ?? 0; ?>, <?php echo $leadStats['converted'] ?? 0; ?>, <?php echo $leadStats['dead'] ?? 0; ?>],
                backgroundColor: 'rgba(212, 175, 55, 0.7)',
                borderColor: '#D4AF37',
                borderWidth: 1
            }]
        },
        options: { responsive: true, maintainAspectRatio: true }
    });
</script>

<?php include 'includes/footer.php'; ?>