<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
include '../database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nik           = $_POST['nik'];
    $nama          = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $alamat        = $_POST['alamat'];
    $pekerjaan     = $_POST['pekerjaan'];
    $created_at    = date("Y-m-d H:i:s");

    $sql = "INSERT INTO data_penduduk (nik, nama, jenis_kelamin, tanggal_lahir, alamat, pekerjaan, created_at)
            VALUES ('$nik', '$nama', '$jenis_kelamin', '$tanggal_lahir', '$alamat', '$pekerjaan', '$created_at')";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Tambah Penduduk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    .content {
      margin-left: 250px;
      padding: 20px;
      transition: all 0.3s;
    }

    .sidebar-hidden {
      margin-left: -250px;
    }

    .content-expanded {
      margin-left: 0;
    }
  </style>
</head>

<body>

<?php include '../templates/nav.php';?>

  <!-- Konten -->
  <div class="content" id="content">
    <div class="container mt-5">
      <h3 class="mb-4"><i class="fa-solid fa-plus-circle"></i> Tambah Penduduk</h3>

      <form action="create.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label>NIK</label>
          <input type="text" name="nik" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Nama</label>
          <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Jenis Kelamin</label>
          <select name="jenis_kelamin" class="form-control" required>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
          </select>
        </div>
        <div class="mb-3">
          <label>Tanggal Lahir</label>
          <input type="date" name="tanggal_lahir" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Alamat</label>
          <textarea name="alamat" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
          <label>Pekerjaan</label>
          <input type="text" name="pekerjaan" class="form-control" required>
        </div>

        <div class="d-flex justify-content-between">
          <a href="index.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
          <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Simpan</button>
        </div>
      </form>
    </div>
  </div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const toggleBtn = document.getElementById('toggleSidebar');
    const sidebar = document.getElementById('sidebar');
    const content = document.getElementById('content');
    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('sidebar-hidden');
      content.classList.toggle('content-expanded');
    });
  </script>
</body>

</html>