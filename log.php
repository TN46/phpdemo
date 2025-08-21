<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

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

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

// Fetch logs from database instead of file
$sql = "SELECT log_time, username, action FROM activity_log ORDER BY log_time DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Activity Log</title>
    <link rel="stylesheet" href="style.css" />
    <style>
        .logs {
            background: #efefef;
            padding: 20px;
            border-radius: 8px;
            font-family: monospace, monospace;
            white-space: pre-wrap;
            max-width: 700px;
            margin: 20px auto;
        }
        h1 {
            text-align: center;
            margin-top: 40px;
            font-family: Arial, sans-serif;
            color: #333;
        }
    </style>
</head>
<body>
    <h1>Activity Log</h1>
    <div class="logs">
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo htmlspecialchars($row['log_time']) . " - " .
                     htmlspecialchars($row['username']) . " - " .
                     htmlspecialchars($row['action']) . "\n";
            }
        } else {
            echo "No log entries found.";
        }
        ?>
    </div>
</body>
</html>