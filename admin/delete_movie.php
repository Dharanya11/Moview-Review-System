
<?php
include '../config.php';

$id=$_GET['id'];

$conn->query("DELETE FROM movies WHERE id=$id");

header("Location: dashboard.php");
?>
