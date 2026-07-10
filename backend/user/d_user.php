<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
include '../database.php';


// Fungsi untuk menghapus data admin
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM admin WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data admin berhasil dihapus.');</script>";
        header("Location: ../user/r_user.php");
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    header("Location: ../user/r_user.php");
    exit;
}
?>