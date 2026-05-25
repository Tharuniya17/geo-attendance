<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

// For a demo calendar we just return a static list of events
$calendar = [
    ["date" => "2026-01-01", "event" => "New Year's Day (Holiday)"],
    ["date" => "2026-01-26", "event" => "Republic Day (Holiday)"],
    ["date" => "2026-05-01", "event" => "Labor Day (Holiday)"],
    ["date" => "2026-08-15", "event" => "Independence Day (Holiday)"],
    ["date" => "2026-10-02", "event" => "Gandhi Jayanti (Holiday)"],
    ["date" => "2026-11-09", "event" => "Diwali (Holiday)"],
    ["date" => "2026-12-25", "event" => "Christmas (Holiday)"]
];

echo json_encode(["status" => "success", "data" => $calendar]);
?>
