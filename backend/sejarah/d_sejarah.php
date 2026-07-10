<?php include '../database.php'; 
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); 


    $sql = "SELECT gambar FROM sejarah_desa WHERE id = $id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (!empty($row['gambar']) && file_exists("../uploads/" . $row['gambar'])) {
            unlink("../uploads/" . $row['gambar']); 
        }
    }

    // Hapus data dari database
    $delete = "DELETE FROM sejarah_desa WHERE id = $id";
    if ($conn->query($delete) === TRUE) {
        echo "<script>
                alert('Data berhasil dihapus');
                window.location.href='r_sejarah.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus data: " . $conn->error . "');
                window.location.href='r_sejarah.php';
              </script>";
    }
} else {
    echo "<script>
            alert('ID tidak ditemukan');
            window.location.href='r_sejarah.php';
          </script>";
}
