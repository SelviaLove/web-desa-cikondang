<?php 
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../login.php");
  exit;
}
include '../database.php';

// Validasi ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
  die("ID berita tidak valid.");
}

// Ambil data berita lama
$stmt = $conn->prepare("SELECT * FROM potensi_desa WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$potensi = $result->fetch_assoc();

if (!$potensi) {
  die("Data berita tidak ditemukan.");
}

// Proses update berita
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $judul   = $_POST['judul'];
  $deskripsi     = $_POST['deskripsi'];

  // Default gambar lama
  $gambar = $potensi['gambar'];

  // Jika upload foto baru
  if (!empty($_FILES['gambar']['name'])) {
    $gambar = time() . "_" . basename($_FILES['gambar']['name']); // rename biar unik
    $target = "../assets/images/" . $gambar;

    if (!move_uploaded_file($_FILES['gambar']['tmp_name'], $target)) {
      die("Upload gambar gagal.");
    }
  }

  // Update berita pakai prepared statement
  $sql = "UPDATE potensi_desa SET judul=?, deskripsi=?, gambar=? WHERE id=?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("sssssi", $judul, $deskripsi, $gambar, $id);

  if ($stmt->execute()) {
    header("Location: ../potensi_desa/index.php");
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
  <title>Pertanian - Admin Desa</title>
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
    .table td, .table th { vertical-align: middle; }
  </style>
</head>
<body>
<!-- nav -->
 <?php include "../templates/nav.php"?>

<!-- Konten -->
<div class="content" id="content">
  <div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-3">
      <div class="card-header text-dark">
        <h5 class="mb-0"><i class="fa-solid fa-pen-to-square"></i> Edit </h5>
      </div>
      <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
          <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($potensi['judul']); ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="5" required><?= htmlspecialchars($potensi['deskripsi']); ?></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Foto Saat Ini</label><br>
            <img src="../assets/images/<?= htmlspecialchars($potensi['gambar']); ?>" class="img-thumbnail mb-2" width="200">
            <input type="file" name="gambar" class="form-control" accept="image/*">
          </div>


          <div class="d-flex justify-content-between">
            <a href="../potensi_desa/index.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
            <button type="submit" class="btn btn-warning"><i class="fa-solid fa-save"></i> Update</button>
          </div>
        </form>
      </div>
    </div>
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