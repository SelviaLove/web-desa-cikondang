<?php
include "../database.php";
$id = $_GET['id'];
$conn->query("DELETE FROM apbdes WHERE id='$id'");
header("Location: index.php");
?>
