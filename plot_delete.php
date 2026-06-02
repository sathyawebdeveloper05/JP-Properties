<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../config.php';
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    // optionally delete image file
    $stmt = $pdo->prepare("SELECT main_image FROM plots WHERE id=?");
    $stmt->execute([$id]);
    $img = $stmt->fetchColumn();
    if ($img && file_exists(__DIR__ . '/../uploads/plots/' . $img)) unlink(__DIR__ . '/../uploads/plots/' . $img);
    $pdo->prepare("DELETE FROM plots WHERE id=?")->execute([$id]);
}
header('Location: plots.php');
exit;