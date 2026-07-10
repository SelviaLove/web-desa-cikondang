<?php
include '../database.php';

$id = $_GET['id'] ?? null;

if ($id) {
    // ambil data lama untuk hapus file
    $sql = $conn->query("SELECT * FROM galeri WHERE id='$id'");
    if ($sql->num_rows > 0) {
        $data = $sql->fetch_assoc();
        $foto = $data['foto'];

        // hapus data dari DB
        $delete = $conn->query("DELETE FROM galeri WHERE id='$id'");
        if ($delete) {
            // hapus file kalau ada
            if (!empty($foto) && file_exists("uploads/" . $foto)) {
                unlink("uploads/" . $foto);
            }
            echo "<script>alert('Data berhasil dihapus'); window.location.href='tampil.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "<script>alert('Data tidak ditemukan'); window.location.href='tampil.php';</script>";
    }
} else {
    echo "<script>alert('ID tidak valid'); window.location.href='tampil.php';</script>";
}
?>
