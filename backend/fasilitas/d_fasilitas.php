<?php
include '../database.php';

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM fasilitas_desa WHERE id_fasilitas=$id");

header("Location: r_fasilitas.php");
exit;
?>
