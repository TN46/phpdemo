<?php
include 'functions.php';
require_once 'config.php';
require_once 'session_handler.php';

$handler = new MySessionHandler($conn);
session_set_save_handler($handler, true);
session_start();

$timeout_duration = 1800;

if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity']) > $timeout_duration) {
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit;
}

$_SESSION['last_activity'] = time();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $login = login($_POST['username'], $_POST['password']);
    if ($login) {
        $_SESSION['login_time'] = time();
        echo '<p class="welcome-message">Login successful</p>';
    } else {
        echo '<p style="color:red;">Login failed</p>';
    }
}

if (isset($_SESSION['user'])) {
    echo '<div class="welcome-message">Welcome, ' . htmlspecialchars($_SESSION['user']) . '</div>';
    echo '<a href="logout.php">Logout</a>';
} else {
    echo '<form method="POST">
        <input name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button name="login" type="submit">Login</button>
    </form>';
}
?>