<?php

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        "lifetime" => 0,
        "path" => "/",
        "httponly" => true,
        "samesite" => "Lax"
    ]);
    session_start();
}

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

function getCurrentUserId() {
    return isset($_SESSION["user_id"]) ? (int) $_SESSION["user_id"] : null;
}

function requireAuth() {
    $userId = getCurrentUserId();
    if (!$userId) {
        http_response_code(401);
        header("Content-Type: application/json; charset=UTF-8");
        echo json_encode([
            "success" => false,
            "message" => "Please log in to continue."
        ]);
        exit;
    }
    return $userId;
}

function verifyCsrfToken() {
    $headerToken = $_SERVER["HTTP_X_CSRF_TOKEN"] ?? "";
    $sessionToken = $_SESSION["csrf_token"] ?? "";

    if (!$headerToken || !$sessionToken || !hash_equals($sessionToken, $headerToken)) {
        http_response_code(403);
        header("Content-Type: application/json; charset=UTF-8");
        echo json_encode([
            "success" => false,
            "message" => "Invalid security token. Please refresh the page."
        ]);
        exit;
    }
}