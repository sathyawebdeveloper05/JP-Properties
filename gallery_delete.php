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
    $stmt = $pdo->prepare("SELECT image FROM gallery WHERE id=?");
    $stmt->execute([$id]);
    $img = $stmt->fetchColumn();
    if ($img && file_exists(__DIR__ . '/../uploads/gallery/' . $img)) unlink(__DIR__ . '/../uploads/gallery/' . $img);
    $pdo->prepare("DELETE FROM gallery WHERE id=?")->execute([$id]);
}
header('Location: gallery.php');
exit;