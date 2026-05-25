<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $student_id = $_POST['student_id'] ?? '';
    $latitude = $_POST['latitude'] ?? '';
    $longitude = $_POST['longitude'] ?? '';

    if ($student_id == '' || $latitude == '' || $longitude == '') {
        echo "Missing data";
        exit();
    }

    echo "Success: Data received";
}
?>
