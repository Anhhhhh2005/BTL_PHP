<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db_connection.php';

function auth_login($username, $password): bool {
    $conn = getDbConnection();
    $stmt = $conn->prepare("SELECT id, username, passwordHash FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($row = $res->fetch_assoc()) {
        // So khớp password nhập với hash trong DB
        if (password_verify($password, $row['passwordHash'])) {
            $_SESSION['user_id'] = (int)$row['id'];
            $_SESSION['username'] = $row['username'];
            return true;
        }
    }
    return false;
}