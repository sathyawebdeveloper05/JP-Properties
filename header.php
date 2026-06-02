<?php
// Ensure session is already started and admin logged in before including this file
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // If this file is included without prior check, redirect
    header('Location: login.php');
    exit;
}
// Database connection – reuse existing PDO from parent file or create new?
// We assume the parent file already created $pdo. If not, we create it.
if (!isset($pdo)) {
    require_once __DIR__ . '/../../config.php';
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    } catch (PDOException $e) {
        die('<p style="color:red;">Database connection failed: ' . htmlspecialchars($e->getMessage()) . '</p>');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?? 'Admin Panel'; ?> – AurumEstate</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/admin-style.css">
    <!-- Chart.js for dashboard charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        /* Sidebar specific styles (added to existing admin-style.css) */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 280px;
            background: #0a0a0a;
            border-right: 1px solid #222;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar-brand {
            padding: 25px 20px;
            font-size: 20px;
            font-weight: 700;
            border-bottom: 1px solid #222;
            margin-bottom: 20px;
        }
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar-menu li a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: #ccc;
            text-decoration: none;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }
        .sidebar-menu li a i {
            width: 22px;
            font-size: 16px;
        }
        .sidebar-menu li a:hover,
        .sidebar-menu li.active a {
            background: rgba(212, 175, 55, 0.08);
            color: #D4AF37;
            border-left-color: #D4AF37;
        }
        .main-content {
            flex: 1;
            background: #0B0B0B;
        }
        .top-bar {
            background: #0a0a0a;
            padding: 12px 25px;
            border-bottom: 1px solid #222;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .stats-row {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }
        .stat-card {
            background: #111;
            border: 1px solid #2a2a2a;
            border-radius: 12px;
            padding: 18px 20px;
            flex: 1;
            min-width: 150px;
            transition: 0.2s;
        }
        .stat-card h3 {
            font-size: 24px;
            margin-bottom: 5px;
            color: #D4AF37;
        }
        .recent-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .recent-card {
            background: #111;
            border: 1px solid #2a2a2a;
            border-radius: 12px;
            padding: 20px;
        }
        .recent-card h4 {
            margin-bottom: 15px;
            color: #D4AF37;
        }
        .recent-table {
            width: 100%;
            font-size: 13px;
        }
        .recent-table td, .recent-table th {
            padding: 8px 0;
            border-bottom: 1px solid #222;
        }
        .gallery-thumb {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
        }
        @media (max-width: 992px) {
            .sidebar { width: 80px; }
            .sidebar-brand span, .sidebar-menu li a span { display: none; }
            .sidebar-menu li a i { margin-right: 0; }
            .sidebar-brand { text-align: center; }
        }
    </style>
</head>
<body>
<div class="admin-wrapper">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="main-content">
        <div class="top-bar">
            <h2 style="font-size: 18px;"><?php echo $page_title ?? 'Dashboard'; ?></h2>
            <div>
                <i class="fas fa-user-shield"></i> <?php echo htmlspecialchars($_SESSION['admin_username']); ?>
                &nbsp;|&nbsp;
                <a href="logout.php" style="color:#D4AF37;"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <div style="padding: 25px;">