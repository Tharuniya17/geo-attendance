<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

require_once '../config.php';

$user_type = $_GET['user_type'] ?? '';
$user_id = $_GET['user_id'] ?? '';

if(empty($user_type) || empty($user_id)) {
    echo json_encode(["status" => "error", "message" => "Missing parameters"]);
    exit();
}

$stmt = $pdo->prepare("SELECT day_of_week, period_1, period_2, period_3 FROM timetable WHERE user_type = ? AND user_id = ? ORDER BY FIELD(day_of_week, 'MON', 'TUE', 'WED', 'THU', 'FRI')");
$stmt->execute([$user_type, $user_id]);
$timetable = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(["status" => "success", "data" => $timetable]);
?>
