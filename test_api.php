<?php
// backend/test_api.php

function post($url, $data) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
}

function get($url) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
}

$base = "http://localhost:8000/api";

echo "--- Testing Login ---\n";
echo post("$base/login.php", ["login_id" => "threveni-csa23173", "password" => "csa23173"]) . "\n";

echo "\n--- Testing Timetable ---\n";
echo get("$base/timetable.php?user_type=student&user_id=threveni-csa23173") . "\n";

echo "\n--- Testing Calendar ---\n";
echo get("$base/calendar.php") . "\n";

echo "\n--- Testing Location (Inside Campus) ---\n";
// Close to campus: 10.790483, 78.704673
echo post("$base/location.php", ["student_id" => "threveni-csa23173", "latitude" => 10.790000, "longitude" => 78.704000]) . "\n";

echo "\n--- Testing Location (Outside Campus) ---\n";
// Far from campus
echo post("$base/location.php", ["student_id" => "threveni-csa23173", "latitude" => 12.000000, "longitude" => 79.000000]) . "\n";

echo "\n--- Testing Support Contacts ---\n";
echo get("$base/support.php") . "\n";

?>
