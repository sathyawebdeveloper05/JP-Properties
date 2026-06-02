<?php
/**
 * AurumEstate – One-time Password Reset Utility
 * Path: admin/reset_password.php
 *
 * USE THIS if you don't know the current admin password.
 * DELETE THIS FILE immediately after use.
 *
 * Open in browser: http://yourdomain.com/admin/reset_password.php
 * It will set the admin password to: Admin@1234
 */

// Restrict to localhost only for safety
$ip = $_SERVER['REMOTE_ADDR'] ?? '';
if (!in_array($ip, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    die('Access denied. This tool only works from localhost.');
}

require_once __DIR__ . '/../config.php';

$new_password = 'Admin@1234';
$hash         = password_hash($new_password, PASSWORD_BCRYPT, ['cost' => 12]);

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $pdo->prepare("UPDATE admin_users SET password_hash = :hash WHERE username = 'admin'")
        ->execute([':hash' => $hash]);

    echo '<div style="font-family:sans-serif;max-width:500px;margin:60px auto;padding:30px;
               background:#1a1a1a;color:#fff;border:1px solid #D4AF37;border-radius:10px;">
        <h2 style="color:#D4AF37">Password Reset Successful</h2>
        <p>Username: <strong>admin</strong></p>
        <p>New Password: <strong>' . htmlspecialchars($new_password) . '</strong></p>
        <p style="color:#ff9999;margin-top:20px;">
            ⚠️ DELETE this file immediately after logging in!
        </p>
        <a href="login.php" style="display:inline-block;margin-top:16px;background:#D4AF37;
           color:#000;padding:10px 20px;border-radius:6px;text-decoration:none;font-weight:700;">
            Go to Login →
        </a>
    </div>';

} catch (PDOException $e) {
    echo '<p style="color:red;padding:20px;">Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
}