<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

require_once '../config.php';

$data = json_decode(file_get_contents("php://input"));

if(!isset($data->student_id) || !isset($data->latitude) || !isset($data->longitude)) {
    echo json_encode(["status" => "error", "message" => "Missing location data"]);
    exit();
}

$student_id = $data->student_id;
$lat = (float) $data->latitude;
$lng = (float) $data->longitude;

// Check time (only process location during college hours 9 AM to 4 PM)
$current_hour = (int) date('H');
if ($current_hour < 9 || $current_hour >= 16) {
    echo json_encode(["status" => "ignored", "message" => "Outside of college hours"]);
    exit();
}

// Check attendance status for today
$date = date('Y-m-d');
$att_check = $pdo->prepare("SELECT status FROM attendance_log WHERE student_id = ? AND date = ?");
$att_check->execute([$student_id, $date]);
$att_record = $att_check->fetch(PDO::FETCH_ASSOC);

if (!$att_record || strtolower($att_record['status']) !== 'present') {
    // If no attendance record, or marked absent, do not track
    echo json_encode(["status" => "ignored", "message" => "Student not marked present today"]);
    exit();
}

// Save location log
$stmt = $pdo->prepare("INSERT INTO student_locations (student_id, latitude, longitude) VALUES (?, ?, ?)");
$stmt->execute([$student_id, $lat, $lng]);

// College Coordinates (Mock Data)
// For example, latitude and longitude bounds of the college
$campus_lat = 10.790483; // Example lat
$campus_lng = 78.704673; // Example lng
$allowed_radius_km = 1.0; // 1km radius

// Calculate distance (Haversine formula approximation)
function calculateDistance($lat1, $lon1, $lat2, $lon2) {
    if (($lat1 == $lat2) && ($lon1 == $lon2)) return 0;
    
    $theta = $lon1 - $lon2;
    $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
    $dist = acos($dist);
    $dist = rad2deg($dist);
    $miles = $dist * 60 * 1.1515;
    return ($miles * 1.609344); // to KM
}

$distance = calculateDistance($lat, $lng, $campus_lat, $campus_lng);

$status_msg = "Location updated.";
$is_outside = false;

// We already verified the time above, but keeping logic consistent
if ($distance > $allowed_radius_km) {
        $is_outside = true;
        $status_msg = "Warning: Student is outside the campus during college hours.";
        
        // Find advisor to "alert"
        $student_q = $pdo->prepare("SELECT name, faculty_id FROM students WHERE login_id = ?");
        $student_q->execute([$student_id]);
        $student_data = $student_q->fetch(PDO::FETCH_ASSOC);

        if($student_data && $student_data['faculty_id']) {
            $msg = "Alert: Student {$student_data['name']} ($student_id) is currently outside the campus bounds.";
            
            // Log this as a notification to the advisor
            $insert_notif = $pdo->prepare("INSERT INTO notifications (faculty_id, student_id, message, date_time) VALUES (?, ?, ?, NOW())");
            // Assuming student_id in notifications table refers to internal DB ID, let's fetch it or just store string
            // Our DB schema from your provided phpMyAdmin has student_id as INT in notifications. 
            // So we need the INT ID of the student. We'll use the one we fetched
            
            $real_student_id_q = $pdo->prepare("SELECT student_id FROM students WHERE login_id = ?");
            $real_student_id_q->execute([$student_id]);
            $real_id = $real_student_id_q->fetchColumn();

            $insert_notif->execute([$student_data['faculty_id'], $real_id, $msg]);
        }
    }

echo json_encode([
    "status" => "success", 
    "message" => $status_msg,
    "distance_from_campus_km" => $distance,
    "is_outside" => $is_outside
]);
?>
