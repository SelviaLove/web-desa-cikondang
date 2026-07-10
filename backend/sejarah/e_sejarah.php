<?php
include '../database.php';

// pastikan ada id
if (!isset($_GET['id'])) {
  header("Location: r_sejarah.php");
  exit;
}

$id = intval($_GET['id']);
$result = mysqli_query($conn, "SELECT * FROM sejarah_desa WHERE id = $id");
$data = mysqli_fetch_assoc($result);

if (!$data) {
  header("Location: r_sejarah.php");
  exit;
}

// proses update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $judul = $_POST['judul'];
  $deskripsi = $_POST['deskripsi'];
  $gambar = $data['gambar'];

  // jika upload gambar baru
  if (!empty($_FILES['gambar']['name'])) {
    $targetDir = "../uploads/";
    $gambarBaru = time() . "_" . basename($_FILES["gambar"]["name"]);
    $targetFilePath = $targetDir . $gambarBaru;

    if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFilePath)) {
      // hapus gambar lama kalau ada
      if (!empty($gambar) && file_exists($targetDir . $gambar)) {
        unlink($targetDir . $gambar);
      }
      $gambar = $gambarBaru;
    }
  }

  $sql = "UPDATE sejarah_desa SET judul='$judul', deskripsi='$deskripsi', gambar='$gambar' WHERE id=$id";
  mysqli_query($conn, $sql);

  header("Location: r_sejarah.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Sejarah Desa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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

<body class="bg-light">

  <?php include '../templates/nav.php'; ?>

  <div class="content" id="content">
    <div class="container mt-5">
      <h3 class="fw-bold mb-4"><i class="fa-solid fa-pen-to-square"></i> Edit Sejarah Desa</h3>

      <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Judul</label>
          <input type="text" name="judul" class="form-control" value="<?php echo htmlspecialchars($data['judul']); ?>" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Deskripsi</label>
          <textarea name="deskripsi" rows="5" class="form-control" required><?php echo htmlspecialchars($data['deskripsi']); ?></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Gambar</label><br>
          <?php if (!empty($data['gambar'])): ?>
            <img src="../uploads/<?php echo $data['gambar']; ?>" class="mb-2" style="max-width: 200px; border-radius:8px;">
          <?php endif; ?>
          <input type="file" name="gambar" class="form-control">
          <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar</small>
        </div>

        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Simpan Perubahan</button>
        <a href="r_sejarah.php" class="btn btn-secondary"><i class="fa-solid fa-arrow-left"></i> Batal</a>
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
