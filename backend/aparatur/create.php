<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../login.php");
  exit;
}
include '../database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nama    = $_POST['nama'];
  $jabatan = $_POST['jabatan'];
  $nip     = !empty($_POST['nip']) ? $_POST['nip'] : NULL;
  $alamat  = !empty($_POST['alamat']) ? $_POST['alamat'] : NULL;
  $email   = $_POST['email'];

  $foto = $_FILES['foto']['name'];
  $target_dir  = "../assets/images/";
  $target_file = $target_dir . basename($foto);

  if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
    $created_at = date("Y-m-d H:i:s");
    $updated_at = date("Y-m-d H:i:s");

    $sql = "INSERT INTO aparatur_desa (nama, jabatan, nip, alamat, email, foto, created_at, updated_at)
            VALUES ('$nama', '$jabatan', " . 
            ($nip ? "'$nip'" : "NULL") . ", " . 
            ($alamat ? "'$alamat'" : "NULL") . ", 
            '$email', '$target_file', '$created_at', '$updated_at')";

    if ($conn->query($sql) === TRUE) {
      header("Location: index.php");
      exit;
    } else {
      echo "Error: " . $conn->error;
    }
  } else {
    echo "Upload foto gagal!";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Aparatur Desa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    .content {
      margin-left: 250px;
      padding: 20px;
      transition: all 0.3s;
    }
    .sidebar-hidden { margin-left: -250px; }
    .content-expanded { margin-left: 0; }
  </style>
</head>
<body>

<?php include '../templates/nav.php'?>
<!-- Konten -->
<div class="content" id="content">
  <div class="container mt-5">
    <h3 class="mb-4"><i class="fa-solid fa-plus-circle"></i> Tambah Aparatur Desa</h3>

    <form action="create.php" method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label for="nama" class="form-label">Nama Aparatur</label>
        <input type="text" class="form-control" name="nama" required>
      </div>
      <div class="mb-3">
        <label for="jabatan" class="form-label">Jabatan</label>
        <input type="text" class="form-control" name="jabatan" required>
      </div>
      <div class="mb-3">
        <label for="nip" class="form-label">NIP (opsional)</label>
        <input type="text" class="form-control" name="nip">
      </div>
      <div class="mb-3">
        <label for="alamat" class="form-label">Alamat (opsional)</label>
        <input type="text" class="form-control" name="alamat">
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" name="email" required>
      </div>
      <div class="mb-3">
        <label for="foto" class="form-label">Upload Foto</label>
        <input type="file" class="form-control" name="foto" accept="image/*" required>
      </div>

      <div class="d-flex justify-content-between">
        <a href="index.php" class="btn btn-secondary">
          <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
        <button type="submit" class="btn btn-primary">
          <i class="fa-solid fa-save"></i> Simpan
        </button>
      </div>
    </form>
  </div>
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
