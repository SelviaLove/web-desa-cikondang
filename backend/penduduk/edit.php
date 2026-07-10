<?php
include '../database.php';
$id = $_GET['id'];
$data = $conn->query("SELECT * FROM data_penduduk WHERE id='$id'")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nik = $_POST['nik'];
  $nama = $_POST['nama'];
  $jk = $_POST['jenis_kelamin'];
  $tgl = $_POST['tanggal_lahir'];
  $alamat = $_POST['alamat'];
  $pekerjaan = $_POST['pekerjaan'];

  $conn->query("UPDATE data_penduduk SET nik='$nik', nama='$nama', jenis_kelamin='$jk', 
                  tanggal_lahir='$tgl', alamat='$alamat', pekerjaan='$pekerjaan' WHERE id='$id'");
  header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Edit Penduduk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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

<body class="p-4">

  <?php include '../templates/nav.php'; ?>

  <div class="content" id="content">
    <h2 class="mt-4">Edit Penduduk</h2>
    <form method="POST">
      <div class="mb-3">
        <label>NIK</label>
        <input type="text" name="nik" class="form-control" value="<?= $data['nik'] ?>" required>
      </div>
      <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>" required>
      </div>
      <div class="mb-3">
        <label>Jenis Kelamin</label>
        <select name="jenis_kelamin" class="form-control" required>
          <option value="Laki-laki" <?= $data['jenis_kelamin'] == "Laki-laki" ? "selected" : "" ?>>Laki-laki</option>
          <option value="Perempuan" <?= $data['jenis_kelamin'] == "Perempuan" ? "selected" : "" ?>>Perempuan</option>
        </select>
      </div>
      <div class="mb-3">
        <label>Tanggal Lahir</label>
        <input type="date" name="tanggal_lahir" class="form-control" value="<?= $data['tanggal_lahir'] ?>" required>
      </div>
      <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" required><?= $data['alamat'] ?></textarea>
      </div>
      <div class="mb-3">
        <label>Pekerjaan</label>
        <input type="text" name="pekerjaan" class="form-control" value="<?= $data['pekerjaan'] ?>" required>
      </div>
      <button type="submit" class="btn btn-success">Update</button>
      <a href="index.php" class="btn btn-secondary">Kembali</a>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const content = document.getElementById('content');
    toggleBtn.addEventListener('click', () => {
      content.classList.toggle('content-expanded');
    });
  </script>

</body>

</html>