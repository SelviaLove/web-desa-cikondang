<?php
include '../database.php';

$id = $_GET['id'] ?? null;
$data = [
    'judul' => '',
    'foto' => ''
];

// Ambil data lama
if ($id) {
    $sql = $conn->query("SELECT * FROM galeri WHERE id='$id'");
    if ($sql->num_rows > 0) {
        $data = $sql->fetch_assoc();
    }
}

// Proses update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $_POST['judul'];

    if (!empty($_FILES["foto"]["name"])) {
        $targetDir = "uploads/";
        $fileName = time() . "_" . basename($_FILES["foto"]["name"]);
        $targetFilePath = $targetDir . $fileName;

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFilePath)) {
            $sql = "UPDATE galeri SET judul='$judul', foto='$fileName' WHERE id='$id'";
        }
    } else {
        $sql = "UPDATE galeri SET judul='$judul' WHERE id='$id'";
    }

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Data berhasil diperbarui'); window.location.href='tampil.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Foto Galeri</title>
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

<body class="bg-light">

<?php include '../templates/nav.php';?>

  <!-- Content -->
  <div class="content" id="content">
    <div class="container mt-5">
      <h2 class="mb-4">Edit Foto Galeri</h2>
      <div class="card shadow">
        <div class="card-body">
          <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
              <label for="judul" class="form-label">Judul Foto</label>
              <input type="text" name="judul" id="judul" class="form-control" 
                     value="<?= htmlspecialchars($data['judul']) ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Foto Saat Ini</label><br>
              <?php if (!empty($data['foto'])): ?>
                <img src="uploads/<?= $data['foto'] ?>" width="200" class="rounded shadow mb-2">
              <?php else: ?>
                <p class="text-muted">Belum ada foto</p>
              <?php endif; ?>
            </div>

            <div class="mb-3">
              <label for="foto" class="form-label">Ganti Foto</label>
              <input type="file" name="foto" id="foto" class="form-control" accept="image/*">
              <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
            </div>

            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
            <a href="tampil.php" class="btn btn-secondary">Kembali</a>
          </form>
        </div>
      </div>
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
