<?php
include '../database.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM fasilitas_desa WHERE id_fasilitas=$id");
$fasilitas = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama_fasilitas'];
    $deskripsi = $_POST['deskripsi'];
    $foto = $fasilitas['foto'];

    // Cek kalau ada upload foto baru
    if (!empty($_FILES['foto']['name'])) {
        $targetDir = "../asstests/images/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $foto = time() . "_" . basename($_FILES['foto']['name']);
        $targetFile = $targetDir . $foto;
        move_uploaded_file($_FILES['foto']['tmp_name'], $targetFile);
    }

    $sql = "UPDATE fasilitas_desa 
            SET nama_fasilitas='$nama', deskripsi='$deskripsi', foto='$foto' 
            WHERE id_fasilitas=$id";
    mysqli_query($conn, $sql);

    header("Location: r_fasilitas.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Fasilitas Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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

<?php include '../templates/nav.php'; ?>

<div class="content" id="content">
    <div class="container mt-4">
    <h3 class="mt-5">Edit Fasilitas Desa</h3>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Nama Fasilitas</label>
            <input type="text" name="nama_fasilitas" value="<?= $fasilitas['nama_fasilitas'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" required><?= $fasilitas['deskripsi'] ?></textarea>
        </div>
        <div class="mb-3">
            <label>Foto Saat Ini</label><br>
            <?php if ($fasilitas['foto']): ?>
                <img src="../assets/images/<?= $fasilitas['foto'] ?>" width="120" class="mb-2">
            <?php endif; ?>
            <input type="file" name="foto" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="fasilitas_list.php" class="btn btn-secondary">Kembali</a>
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
