<?php
$ch = curl_init('http://localhost/geo_attendance_system/api/login.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    'login_id' => 'sathya - 10123',
    'password' => '10123',
    'role' => 'staff'
]));
$response = curl_exec($ch);
echo $response;
?>
