<?php
session_start();
session_destroy();

// Kembali ke halaman sebelumnya, atau default ke login_rentan.php
$redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'login_rentan.php';
header("Location: " . $redirect);
exit();
?>