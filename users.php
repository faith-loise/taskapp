<?php
require_once 'conf.php';

try {
    $dsn = "mysql:host=127.0.0.1;port=3307;dbname={$conf['db_name']};charset=utf8mb4";
    $myPdo = new PDO($dsn, $conf['db_user'], $conf['db_pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Query all users in ascending order by name
$stmt = $myPdo->query("SELECT name, email FROM users ORDER BY name ASC");
$rows = $stmt->fetchAll();

if ($rows) {
    echo "<h2>Registered Users</h2>";
    echo "<ol>"; // ordered list = numbered
    foreach ($rows as $row) {
        echo "<li>" . htmlspecialchars($row['name']) . " (" . htmlspecialchars($row['email']) . ")</li>";
    }
    echo "</ol>";
} else {
    echo "No users have signed up yet.";
}
?>
