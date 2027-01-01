<?php

header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../config/session.php";

$action = $_GET["action"] ?? "";
$method = $_SERVER["REQUEST_METHOD"];

if ($method === "GET" && $action === "me") {
    $userId = getCurrentUserId();
    if (!$userId) {
        echo json_encode([
            "success" => true,
            "authenticated" => false,
            "user" => null,
            "csrf_token" => $_SESSION["csrf_token"]
        ]);
        exit;
    }

    $stmt = $conn->prepare("SELECT id, username, full_name, email, location, bio, interests, avatar FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user) {
        $_SESSION = [];
        session_destroy();
        echo json_encode([
            "success" => true,
            "authenticated" => false,
            "user" => null,
            "csrf_token" => ""
        ]);
        exit;
    }

    echo json_encode([
        "success" => true,
        "authenticated" => true,
        "user" => formatUserResponse($user),
        "csrf_token" => $_SESSION["csrf_token"]
    ]);
    exit;
}

if ($method === "POST" && $action === "register") {
    $input = json_decode(file_get_contents("php://input"), true);
    if (!is_array($input)) {
        sendJsonError(400, "Invalid JSON payload.");
    }

    $fullName = trim($input["full_name"] ?? "");
    $username = ltrim(trim($input["username"] ?? ""), "@");
    $email = trim($input["email"] ?? "");
    $password = $input["password"] ?? "";
    $confirmPassword = $input["confirm_password"] ?? "";
    $location = trim($input["location"] ?? "");
    $bio = trim($input["bio"] ?? "");
    $interests = trim($input["interests"] ?? "");

    if (strlen($fullName) < 2 || strlen($fullName) > 100) {
        sendJsonError(400, "Full name must be between 2 and 100 characters.");
    }
    if (!preg_match("/^[a-zA-Z0-9_]{3,30}$/", $username)) {
        sendJsonError(400, "Username must be 3-30 characters (letters, numbers, or underscores only).");
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        sendJsonError(400, "Please enter a valid email address.");
    }
    if (strlen($password) < 6) {
        sendJsonError(400, "Password must be at least 6 characters long.");
    }
    if ($password !== $confirmPassword) {
        sendJsonError(400, "Passwords do not match.");
    }

    $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
    $checkStmt->bind_param("ss", $email, $username);
    $checkStmt->execute();
    if ($checkStmt->get_result()->num_rows > 0) {
        sendJsonError(409, "An account with this email or username already exists.");
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $defaultAvatar = "assets/images/avatars/spotlight-photographer.jpg";

    $insertStmt = $conn->prepare(
        "INSERT INTO users (username, full_name, email, password_hash, location, bio, interests, avatar) VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $insertStmt->bind_param(
        "ssssssss",
        $username,
        $fullName,
        $email,
        $passwordHash,
        $location,
        $bio,
        $interests,
        $defaultAvatar
    );
    $insertStmt->execute();

    $newUserId = (int) $conn->insert_id;

    session_regenerate_id(true);
    $_SESSION["user_id"] = $newUserId;
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

    $userStmt = $conn->prepare("SELECT id, username, full_name, email, location, bio, interests, avatar FROM users WHERE id = ?");
    $userStmt->bind_param("i", $newUserId);
    $userStmt->execute();
    $newUser = $userStmt->get_result()->fetch_assoc();

    http_response_code(201);
    echo json_encode([
        "success" => true,
        "message" => "Registration successful! Welcome to FrameSpace.",
        "user" => formatUserResponse($newUser),
        "csrf_token" => $_SESSION["csrf_token"]
    ]);
    exit;
}

if ($method === "POST" && $action === "login") {
    $input = json_decode(file_get_contents("php://input"), true);
    if (!is_array($input)) {
        sendJsonError(400, "Invalid JSON payload.");
    }

    $identifier = ltrim(trim($input["identifier"] ?? ""), "@");
    $password = $input["password"] ?? "";

    if ($identifier === "" || $password === "") {
        sendJsonError(400, "Please enter your email or username and password.");
    }

    $stmt = $conn->prepare(
        "SELECT id, username, full_name, email, password_hash, location, bio, interests, avatar FROM users WHERE email = ? OR username = ?"
    );
    $stmt->bind_param("ss", $identifier, $identifier);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if (!$user || empty($user["password_hash"]) || !password_verify($password, $user["password_hash"])) {
        sendJsonError(401, "Invalid email/username or password.");
    }

    session_regenerate_id(true);
    $_SESSION["user_id"] = (int) $user["id"];
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));

    echo json_encode([
        "success" => true,
        "message" => "Login successful.",
        "user" => formatUserResponse($user),
        "csrf_token" => $_SESSION["csrf_token"]
    ]);
    exit;
}

if ($method === "POST" && $action === "logout") {
    verifyCsrfToken();

    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            "",
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }
    session_destroy();

    echo json_encode([
        "success" => true,
        "message" => "Logged out successfully."
    ]);
    exit;
}

sendJsonError(405, "Method or action not allowed.");

function formatUserResponse($row) {
    return [
        "id" => (int) $row["id"],
        "username" => "@" . $row["username"],
        "raw_username" => $row["username"],
        "full_name" => $row["full_name"],
        "email" => $row["email"],
        "location" => $row["location"] ?? "",
        "bio" => $row["bio"] ?? "",
        "interests" => $row["interests"] ?? "",
        "avatar" => $row["avatar"]
    ];
}

function sendJsonError($statusCode, $message) {
    http_response_code($statusCode);
    echo json_encode([
        "success" => false,
        "message" => $message
    ]);
    exit;
}