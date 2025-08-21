<?php
// functions.php

require_once 'config.php';
require_once 'session_handler.php';

// Example multidimensional array (users)
$users = [
    [
        'username' => 'admin',
        'password' => password_hash('admin123', PASSWORD_DEFAULT),
        'role' => 'admin'
    ],
    [
        'username' => 'user',
        'password' => password_hash('user123', PASSWORD_DEFAULT),
        'role' => 'user'
    ]
];

// Authenticate user
function login($username, $password) {
    global $users;
    foreach ($users as $user) {
        if ($user['username'] == $username && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $username;
            $_SESSION['role'] = $user['role'];
            log_action("$username logged in.");
            return true;
        }
    }
    log_action("Failed login attempt for $username");
    return false;
}

function logout() {
    session_destroy();
    log_action("User logged out.");
}

// Logging function
function log_action($action) {
    global $conn;
    $username = isset($_SESSION['user']) ? $_SESSION['user'] : 'Unknown';

    $stmt = $conn->prepare("INSERT INTO activity_log (log_time, username, action) VALUES (?, ?, ?)");
    $now = date('Y-m-d H:i:s');
    $stmt->bind_param('sss', $now, $username, $action);
    $stmt->execute();
    $stmt->close();
}

// Example DB function
function get_users_from_db() {
    global $conn;
    $result = $conn->query("SELECT id, username, role FROM users");
    return $result->fetch_all(MYSQLI_ASSOC);
}
?>