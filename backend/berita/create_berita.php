<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
include '../database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $judul = $_POST['judul'];
  $isi = $_POST['isi'];
  $tanggal = $_POST['tanggal'];
  $penulis = $_POST['penulis'];

  $gambar = $_FILES['gambar']['name'];
  $target_dir = "../assets/images/";
  $target_file = $target_dir . basename($gambar);

  if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
    $sql = "INSERT INTO berita (judul, isi, gambar, penulis, tanggal)
            VALUES ('$judul', '$isi', '$gambar', '$penulis', '$tanggal')";
    if ($conn->query($sql) === TRUE) {
      header("Location: ../berita/list_berita.php");
      exit;
    } else {
      echo "Error: " . $conn->error;
    }
  } else {
    echo "Upload gambar gagal!";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Berita</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    .sidebar .nav-link { color: white; }
    .sidebar .nav-link:hover { background: rgba(255,255,255,0.2); border-radius: 6px; }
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

<?php include '../templates/nav.php'; ?>

<!-- Konten -->
<div class="content" id="content">
  <div class="container mt-5">
    <h3 class="mb-4"><i class="fa-solid fa-plus-circle"></i> Tambah Berita</h3>

    <form action="create_berita.php" method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label for="judul" class="form-label">Judul Berita</label>
        <input type="text" class="form-control" name="judul" required>
      </div>
      <div class="mb-3">
        <label for="isi" class="form-label">Isi Berita</label>
        <textarea class="form-control" name="isi" rows="5" required></textarea>
      </div>
      <div class="mb-3">
        <label for="tanggal" class="form-label">Tanggal</label>
        <input type="date" class="form-control" name="tanggal" required>
      </div>
      <div class="mb-3">
        <label for="penulis" class="form-label">Penulis</label>
        <input type="text" class="form-control" name="penulis" required>
      </div>
      <div class="mb-3">
        <label for="gambar" class="form-label">Upload Gambar</label>
        <input type="file" class="form-control" name="gambar" accept="image/*" required>
      </div>

      <div class="d-flex justify-content-between">
        <a href="../berita/list_berita.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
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
