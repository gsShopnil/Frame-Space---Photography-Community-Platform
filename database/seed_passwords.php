<?php

if (PHP_SAPI !== "cli") {
    http_response_code(403);
    exit("Forbidden: CLI access only.");
}

require_once __DIR__ . "/../config/db.php";

$defaultPassword = "framespace123";
$hash = password_hash($defaultPassword, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE CHAR_LENGTH(password_hash) = 0");
$stmt->bind_param("s", $hash);
$stmt->execute();

echo "Updated " . $stmt->affected_rows . " user(s).\n";