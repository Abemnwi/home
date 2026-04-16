<?php
require_once 'includes/db.php';
// Destory session to log out
session_destroy();
header("Location: index.php");
exit;
?>
