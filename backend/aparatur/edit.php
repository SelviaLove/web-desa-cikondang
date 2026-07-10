<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: ../login.php");
  exit;
}
include '../database.php';

// Ambil data berdasarkan ID
$id = $_GET['id'];
$sql = "SELECT * FROM aparatur_desa WHERE id_aparatur = $id";
$result = $conn->query($sql);
if ($result->num_rows == 0) {
  die("Data tidak ditemukan!");
}
$data = $result->fetch_assoc();

// Update data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nama    = $_POST['nama'];
  $jabatan = $_POST['jabatan'];
  $nip     = !empty($_POST['nip']) ? $_POST['nip'] : NULL;
  $alamat  = !empty($_POST['alamat']) ? $_POST['alamat'] : NULL;
  $email   = $_POST['email'];

  $foto = $_FILES['foto']['name'];
  $updated_at = date("Y-m-d H:i:s");

  if (!empty($foto)) {
    $target_dir  = "../assets/images/";
    $target_file = $target_dir . basename($foto);
    if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
      // hapus foto lama jika ada
      if (!empty($data['foto']) && file_exists($data['foto'])) {
        unlink($data['foto']);
      }
      $foto_sql = ", foto='$target_file'";
    } else {
      echo "Upload foto gagal!";
      $foto_sql = "";
    }
  } else {
    $foto_sql = "";
  }

  $sql_update = "UPDATE aparatur_desa SET nama='$nama', jabatan='$jabatan', nip=" . ($nip ? "'$nip'" : "NULL") . ", 
     alamat=" . ($alamat ? "'$alamat'" : "NULL") . ",  email='$email', updated_at='$updated_at' $foto_sql  WHERE id_aparatur=$id";

  if ($conn->query($sql_update) === TRUE) {
    header("Location: index.php");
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
  <title>Edit Aparatur Desa</title>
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

<?php include '../templates/nav.php';?>

<!-- Konten -->
<div class="content" id="content">
  <div class="container mt-5">
    <h3 class="mb-4"><i class="fa-solid fa-pen-to-square"></i> Edit Aparatur Desa</h3>

    <form action="edit.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data">
      <div class="mb-3">
        <label for="nama" class="form-label">Nama Aparatur</label>
        <input type="text" class="form-control" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required>
      </div>
      <div class="mb-3">
        <label for="jabatan" class="form-label">Jabatan</label>
        <input type="text" class="form-control" name="jabatan" value="<?= htmlspecialchars($data['jabatan']); ?>" required>
      </div>
      <div class="mb-3">
        <label for="nip" class="form-label">NIP (opsional)</label>
        <input type="text" class="form-control" name="nip" value="<?= htmlspecialchars($data['nip']); ?>">
      </div>
      <div class="mb-3">
        <label for="alamat" class="form-label">Alamat (opsional)</label>
        <input type="text" class="form-control" name="alamat" value="<?= htmlspecialchars($data['alamat']); ?>">
      </div>
      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($data['email']); ?>" required>
      </div>
      <div class="mb-3">
        <label for="foto" class="form-label">Upload Foto</label>
        <?php if (!empty($data['foto'])): ?>
          <div class="mb-2">
            <img src="<?= $data['foto']; ?>" width="100" class="rounded">
          </div>
        <?php endif; ?>
        <input type="file" class="form-control" name="foto" accept="image/*">
        <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
      </div>

      <div class="d-flex justify-content-between">
        <a href="index.php" class="btn btn-secondary">
          <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
        <button type="submit" class="btn btn-primary">
          <i class="fa-solid fa-save"></i> Simpan Perubahan
        </button>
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
