<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

require_once '../config.php';

$data = json_decode(file_get_contents("php://input"));

if(!isset($data->login_id) || !isset($data->password)) {
    echo json_encode(["status" => "error", "message" => "Missing credentials"]);
    exit();
}

$login_id = $data->login_id;
$password = $data->password; // In our seed we used BCRYPT

// Check Student
$stmt = $pdo->prepare("SELECT * FROM students WHERE login_id = ?");
$stmt->execute([$login_id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if($student && password_verify($password, $student['password'])) {
    
    // Fetch advisor details
    $adv_stmt = $pdo->prepare("SELECT name, mobile_number FROM faculty WHERE faculty_id = ?");
    $adv_stmt->execute([$student['faculty_id']]);
    $advisor = $adv_stmt->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode([
        "status" => "success", 
        "role" => "student", 
        "data" => [
            "id" => $student['student_id'],
            "login_id" => $student['login_id'],
            "name" => $student['name'],
            "roll_no" => $student['roll_no'],
            "year" => $student['year'],
            "department" => $student['course'],
            "section" => $student['section'],
            "year_of_passing" => $student['year_of_passing'],
            "mobile_number" => $student['mobile_number'],
            "advisor_name" => $advisor['name'] ?? null,
            "advisor_contact" => $advisor['mobile_number'] ?? null
        ]
    ]);
    exit();
}

// Check Faculty
$stmt = $pdo->prepare("SELECT * FROM faculty WHERE login_id = ?");
$stmt->execute([$login_id]);
$faculty = $stmt->fetch(PDO::FETCH_ASSOC);

if($faculty && password_verify($password, $faculty['password'])) {
    echo json_encode([
        "status" => "success", 
        "role" => "staff", 
        "data" => [
            "id" => $faculty['faculty_id'],
            "login_id" => $faculty['login_id'],
            "name" => $faculty['name'],
            "roll_no" => $faculty['roll_no'],
            "department" => $faculty['department'],
            "advisor_class" => $faculty['advisor_class'],
            "mobile_number" => $faculty['mobile_number'],
            "handling_subject" => $faculty['handling_subject']
        ]
    ]);
    exit();
}

echo json_encode(["status" => "error", "message" => "Invalid credentials"]);
?>
