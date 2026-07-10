<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../login.php");
  exit;
}
include '../database.php';

// Ambil ID dari URL
if (isset($_GET['id'])) {
  $id = intval($_GET['id']);

  // Ambil data untuk cek foto lama
  $sql   = "SELECT foto FROM aparatur_desa WHERE id_aparatur = $id";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();

    // hapus data dari database
    $sql_delete = "DELETE FROM aparatur_desa WHERE id_aparatur = $id";
    if ($conn->query($sql_delete) === TRUE) {
      // hapus file foto jika ada
      if (!empty($data['foto']) && file_exists($data['foto'])) {
        unlink($data['foto']);
      }
      header("Location: index.php?msg=deleted");
      exit;
    } else {
      echo "Error: " . $conn->error;
    }
  } else {
    echo "Data tidak ditemukan!";
  }
} else {
  echo "ID tidak valid!";
}
?>
