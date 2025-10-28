<?php
$host = '127.0.0.1';
$db = 'id-tracker';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (Exception $e) {
    error_log($e->getMessage());
    exit('Database connection failed');
}


// helper to create default admin if none exists
function ensure_admin($pdo)
{
    $stmt = $pdo->query("SELECT COUNT(*) as c FROM users");
    $row = $stmt->fetch();
    if ($row && $row['c'] == 0) {
        $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
        $ins = $pdo->prepare("INSERT INTO users (username, password) VALUES (?,?)");
        $ins->execute(['admin', $password_hash]);
    }
}
ensure_admin($pdo);


?>