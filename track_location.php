<?php
include 'db_connect.php';

$student_id = $_POST['student_id'];
$latitude = $_POST['latitude'];
$longitude = $_POST['longitude'];
$date = date("Y-m-d");
$time = date("H:i:s");

// Example campus location
$campus_lat = 12.9716;
$campus_long = 77.5946;
$radius = 0.5; // km

// Distance calculation
function distance($lat1, $lon1, $lat2, $lon2){
    $theta = $lon1 - $lon2;
    $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
    $dist = acos($dist);
    $dist = rad2deg($dist);
    $km = $dist * 60 * 1.1515 * 1.609344;
    return $km;
}

$status = (distance($latitude, $longitude, $campus_lat, $campus_long) <= $radius) ? "present" : "absent";

// Insert attendance
$sql = "INSERT INTO attendance_log (student_id, date, time, status) VALUES ('$student_id', '$date', '$time', '$status')";
$conn->query($sql);

// Notify faculty if absent
if($status == "absent"){
    $faculty_sql = "SELECT email, faculty_id FROM faculty f JOIN students s ON f.faculty_id = s.faculty_id WHERE s.student_id='$student_id'";
    $result = $conn->query($faculty_sql);
    if($row = $result->fetch_assoc()){
        $to = $row['email'];
        $faculty_id = $row['faculty_id'];
        $subject = "Student Absent Alert";
        $message = "Student ID $student_id is absent on $date at $time.";
        mail($to, $subject, $message);

        // Save notification
        $notif_sql = "INSERT INTO notifications (faculty_id, student_id, message, date_time) VALUES ('$faculty_id', '$student_id', '$message', NOW())";
        $conn->query($notif_sql);
    }
}

echo json_encode(["status" => $status]);
$conn->close();
?>
