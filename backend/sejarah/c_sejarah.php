<?php
include '../database.php';

// proses simpan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $judul = $_POST['judul'];
  $deskripsi = $_POST['deskripsi'];

  // upload gambar
  $gambar = null;
  if (!empty($_FILES['gambar']['name'])) {
    $targetDir = "../uploads/";
    $gambar = time() . "_" . basename($_FILES["gambar"]["name"]);
    move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetDir . $gambar);
  }

  $sql = "INSERT INTO sejarah_desa (judul, deskripsi, gambar) VALUES ('$judul', '$deskripsi', '$gambar')";
  mysqli_query($conn, $sql);
  header("Location: r_sejarah.php");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Sejarah Desa</title>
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
      <h3 class="fw-bold mb-4"><i class="fa-solid fa-plus-circle"></i> Tambah Sejarah Desa</h3>

      <form action="c_sejarah.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
          <label class="form-label">Judul</label>
          <input type="text" name="judul" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Deskripsi</label>
          <textarea name="deskripsi" rows="5" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label">Gambar</label>
          <input type="file" name="gambar" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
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