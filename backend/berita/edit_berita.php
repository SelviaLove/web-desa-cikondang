<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../login.php");
  exit;
}
include('../database.php');

// Validasi ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
  die("ID berita tidak valid.");
}

// Ambil data berita lama
$stmt = $conn->prepare("SELECT * FROM berita WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$berita = $result->fetch_assoc();

if (!$berita) {
  die("Data berita tidak ditemukan.");
}

// Proses update berita
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $judul   = $_POST['judul'];
  $isi     = $_POST['isi'];
  $tanggal = $_POST['tanggal'];
  $penulis = $_POST['penulis'];

  // Default gambar lama
  $gambar = $berita['gambar'];

  // Jika upload foto baru
  if (!empty($_FILES['gambar']['name'])) {
    $gambar = time() . "_" . basename($_FILES['gambar']['name']); // rename biar unik
    $target = "../assets/images/" . $gambar;

    if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {
      die("Upload gambar gagal.");
    }
  }

  // Update berita pakai prepared statement
  $sql = "UPDATE berita SET judul=?, isi=?, gambar=?, tanggal=?, penulis=? WHERE id=?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sssssi", $judul, $isi, $gambar, $tanggal, $penulis, $id);

  if ($stmt->execute()) {
    header("Location: list_berita.php");
    exit;
  } else {
    echo "Error: " . $conn->error;
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Berita</title>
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
        <h3 class="mb-3 mt-3"><i class="fa-solid fa-pen-to-square"></i> Edit Berita</h3>
      </div>
      <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($berita['judul']); ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Isi</label>
            <textarea name="isi" class="form-control" rows="5" required><?= htmlspecialchars($berita['isi']); ?></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Foto Saat Ini</label><br>
            <img src="../assets/images/<?= htmlspecialchars($berita['gambar']); ?>" class="img-thumbnail mb-2" width="200">
            <input type="file" name="gambar" class="form-control" accept="image/*">
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Tanggal</label>
              <input type="date" name="tanggal" class="form-control" value="<?= htmlspecialchars($berita['tanggal']); ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Penulis</label>
              <input type="text" name="penulis" class="form-control" value="<?= htmlspecialchars($berita['penulis']); ?>" required>
            </div>
          </div>

          <div class="d-flex justify-content-between">
            <a href="list_berita.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
            <button type="submit" class="btn btn-warning"><i class="fa-solid fa-save"></i> Update</button>
          </div>
        </form>
      </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const content = document.getElementById('content');
    if (typeof toggleBtn !== 'undefined') {
      toggleBtn.addEventListener('click', () => {
        content.classList.toggle('content-expanded');
      });
    }
  </script>
</body>
</html>
