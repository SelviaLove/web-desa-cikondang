<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include '../database.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // ambil data berita untuk hapus file gambarnya juga
    $result = $conn->query("SELECT gambar FROM potensi_desa WHERE id = $id");
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $gambar = $row['gambar'];

        // hapus file gambar dari folder
        $filePath = "../assets/images/" . $gambar;
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    // hapus berita dari database
    $sql = "DELETE FROM berita WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        header("Location: ../potensi_desa/index.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    header("Location: ../potensi_desa/index_php");
    exit;
}
?>