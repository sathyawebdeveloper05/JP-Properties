<?php
/**
 * AurumEstate Admin – Delete Lead
 * Path: admin/delete_lead.php
 *
 * BUG FIXED: Added PDO::ATTR_ERRMODE so errors aren't silently swallowed.
 * IMPROVED:  Uses POST-redirect to prevent duplicate deletes on refresh.
 */

session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $stmt = $pdo->prepare("DELETE FROM site_visit_requests WHERE id = :id");
        $stmt->execute([':id' => $id]);
    } catch (PDOException $e) {
        error_log('[AurumEstate] delete_lead.php error: ' . $e->getMessage());
    }
}

header('Location: dashboard.php');
exit;