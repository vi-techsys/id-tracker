<?php
require 'functions.php';
require_login();
$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM id_holders WHERE id = ?");
    $stmt->execute([$id]);
    set_flash('Deleted');
}
header('Location: index.php');
exit;
?>