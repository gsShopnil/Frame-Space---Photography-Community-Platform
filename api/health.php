<?php

header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/../config/db.php";

$stmtUsers = $conn->prepare("SELECT COUNT(*) AS total_users FROM users");
$stmtUsers->execute();
$usersRow = $stmtUsers->get_result()->fetch_assoc();

$stmtPhotos = $conn->prepare("SELECT COUNT(*) AS total_photos FROM photos");
$stmtPhotos->execute();
$photosRow = $stmtPhotos->get_result()->fetch_assoc();

echo json_encode([
    "success" => true,
    "database" => $dbName,
    "total_users" => (int) $usersRow["total_users"],
    "total_photos" => (int) $photosRow["total_photos"]
]);