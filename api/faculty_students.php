<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

require_once '../config.php';

if (!isset($_GET['faculty_id'])) {
    echo json_encode(["status" => "error", "message" => "Missing faculty_id"]);
    exit();
}

$faculty_id = $_GET['faculty_id'];

// Get the integer faculty_id from the faculty table using their string login_id/roll_no
$stmtFac = $pdo->prepare("SELECT faculty_id FROM faculty WHERE login_id = ? OR roll_no = ?");
$stmtFac->execute([$faculty_id, $faculty_id]);
$real_fac_id = $stmtFac->fetchColumn();

if (!$real_fac_id) {
    echo json_encode(["status" => "error", "message" => "Faculty not found"]);
    exit();
}

// Fetch all students mapped to this faculty
$stmt = $pdo->prepare("SELECT login_id as roll, name FROM students WHERE faculty_id = ?");
$stmt->execute([$real_fac_id]);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Return list with default present status for the app
foreach ($students as &$student) {
    $student['present'] = false;
}

echo json_encode(["status" => "success", "data" => $students]);
?>
