<?php
// functions.php - common helpers
session_start();
require_once 'db.php';


function is_logged_in()
{
    return isset($_SESSION['user_id']);
}
function require_login()
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}


function flash()
{
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}
function set_flash($msg)
{
    $_SESSION['flash'] = $msg;
}


function gen_guid($len = 8)
{
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // avoid ambiguous
    $s = '';
    for ($i = 0; $i < $len; $i++)
        $s .= $chars[random_int(0, strlen($chars) - 1)];
    return $s;
}


function upload_image($file)
{
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK)
        return null;
    $allowed = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($file['type'], $allowed))
        return null;
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $name = uniqid() . '.' . $ext;
    $dest = __DIR__ . '/uploads/' . $name;
    if (move_uploaded_file($file['tmp_name'], $dest))
        return 'uploads/' . $name;
    return null;
}

function get_base_url()
{
    // Detect protocol
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";

    // Get host and current directory
    $host = $_SERVER['HTTP_HOST'];
    $dir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

    return $protocol . '://' . $host . $dir;
}


?>