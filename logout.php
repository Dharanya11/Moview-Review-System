<?php
session_start();
include 'config.php';

// Simple logout - destroy session and redirect
session_destroy();
header("Location: index.php");
exit;
?>
