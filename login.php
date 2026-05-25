<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "geo_attendance");

if ($conn->connect_error) {
  echo json_encode(["status" => "error", "message" => "DB connection failed"]);
  exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['login_id'], $data['password'], $data['role'])) {
  echo json_encode(["status" => "error", "message" => "Missing login data"]);
  exit;
}

$loginId = $data['login_id'];
$password = $data['password'];
$role = $data['role'];

/* ROLE-BASED TABLE SELECTION */
if ($role === "student") {
  $table = "students";
} elseif ($role === "faculty") {
  $table = "faculty";
} else {
  echo json_encode(["status" => "error", "message" => "Invalid role"]);
  exit;
}

$stmt = $conn->prepare(
  "SELECT name FROM $table WHERE login_id=? AND password=?"
);
$stmt->bind_param("ss", $loginId, $password);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 1) {
  $row = $result->fetch_assoc();
  echo json_encode([
    "status" => "success",
    "role" => $role,
    "name" => $row['name'],
    "login_id" => $loginId
  ]);
} else {
  echo json_encode(["status" => "error", "message" => "Invalid login"]);
}