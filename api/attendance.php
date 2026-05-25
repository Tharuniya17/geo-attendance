<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST");

require_once '../config.php';

$method = $_SERVER['REQUEST_METHOD'];

// Helper to resolve string ID to int
function getRealStudentId($pdo, $string_id) {
    if (is_numeric($string_id) && strlen((string)$string_id) <= 6) { 
        $stmt = $pdo->prepare("SELECT student_id FROM students WHERE student_id = ?");
        $stmt->execute([$string_id]);
        if ($stmt->fetchColumn()) return $string_id;
    }
    
    $stmt = $pdo->prepare("SELECT student_id FROM students WHERE login_id = ? OR roll_no = ?");
    $stmt->execute([$string_id, $string_id]);
    return $stmt->fetchColumn();
}

// GET: Student fetching their attendance
if ($method === 'GET') {
    $student_id_param = $_GET['student_id'] ?? '';
    
    if(empty($student_id_param)) {
        echo json_encode(["status" => "error", "message" => "Missing student_id"]);
        exit();
    }
    
    $real_student_id = getRealStudentId($pdo, $student_id_param);
    if (!$real_student_id) {
        echo json_encode(["status" => "error", "message" => "Student not found"]);
        exit();
    }
    
    // Updated to include 'period' column
    $stmt = $pdo->prepare("SELECT date, time, status, period FROM attendance_log WHERE student_id = ? ORDER BY date DESC, time DESC");
    $stmt->execute([$real_student_id]);
    $attendance = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode(["status" => "success", "data" => $attendance]);
}
// POST: Staff marking attendance
elseif ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"));
    
    // Updated to require period parameter
    if(!isset($data->student_id) || !isset($data->status) || !isset($data->period)) {
        echo json_encode(["status" => "error", "message" => "Missing parameters"]);
        exit();
    }
    
    $real_student_id = getRealStudentId($pdo, $data->student_id);
    if (!$real_student_id) {
        echo json_encode(["status" => "error", "message" => "Student not found for id: " . $data->student_id]);
        exit();
    }
    
    $date = date('Y-m-d');
    $time = date('H:i:s');
    $period = $data->period;
    
    // Check if attendance already marked for the specific period today
    $check = $pdo->prepare("SELECT id FROM attendance_log WHERE student_id = ? AND date = ? AND period = ?");
    $check->execute([$real_student_id, $date, $period]);
    
    if($check->rowCount() > 0) {
        // Update existing record for that period in the day
        $update = $pdo->prepare("UPDATE attendance_log SET status = ?, time = ? WHERE student_id = ? AND date = ? AND period = ?");
        $update->execute([$data->status, $time, $real_student_id, $date, $period]);
        echo json_encode(["status" => "success", "message" => "Attendance updated for $period"]);
    } else {
        // Insert new record for the specific period
        $insert = $pdo->prepare("INSERT INTO attendance_log (student_id, date, time, status, period) VALUES (?, ?, ?, ?, ?)");
        $insert->execute([$real_student_id, $date, $time, $data->status, $period]);
        echo json_encode(["status" => "success", "message" => "Attendance marked for $period"]);
    }
}
?>
