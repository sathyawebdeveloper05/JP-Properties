<?php
header('Content-Type: application/json');
ini_set('display_errors', 0);
error_reporting(0);

require_once '../config.php';

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Database connection failed"]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
    exit;
}

$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$budget = trim($_POST['budget'] ?? '');
$plot_interest = trim($_POST['plot_interest'] ?? '');
$message = trim($_POST['message'] ?? '');
$plot_id = !empty($_POST['plot_id']) ? (int)$_POST['plot_id'] : null;

if ($name == '' || $phone == '' || $budget == '') {
    echo json_encode(["success" => false, "message" => "Please fill required fields"]);
    exit;
}

try {
    $sql = "INSERT INTO site_visit_requests (name, phone, email, budget, plot_interest, message, plot_id, created_at)
            VALUES (:name, :phone, :email, :budget, :plot_interest, :message, :plot_id, NOW())";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $name,
        ':phone' => $phone,
        ':email' => $email,
        ':budget' => $budget,
        ':plot_interest' => $plot_interest,
        ':message' => $message,
        ':plot_id' => $plot_id
    ]);
    echo json_encode(["success" => true, "message" => "Form submitted successfully"]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}