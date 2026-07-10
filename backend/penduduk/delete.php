<?php
include '../database.php';
$id = $_GET['id'];
$conn->query("DELETE FROM data_penduduk WHERE id='$id'");
header("Location: index.php");
