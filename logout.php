<?php
// logout.php — Destroy session and redirect
session_start();
$_SESSION = [];
session_destroy();

// Clear last page cookie
setcookie('last_page', '', time() - 3600, '/');

header('Location: login.php');
exit;
?>
