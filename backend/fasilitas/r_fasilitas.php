<?php
include '../database.php';

// Ambil data fasilitas
$sql = "SELECT * FROM fasilitas_desa ORDER BY id_fasilitas DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Fasilitas Desa</title>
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
    <h4 class="mt-5">Daftar Fasilitas Desa</h4>
    <a href="c_fasilitas.php" class="btn btn-success mb-3">+ Tambah Fasilitas</a>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-success">
                    <tr>
                        <th style="width:50px;">No</th>
                        <th style="width:180px;">Nama</th>
                        <th>Deskripsi</th>
                        <th style="width:150px;">Foto</th>
                        <th style="width:120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['nama_fasilitas']); ?></td>
                                <td><?= htmlspecialchars($row['deskripsi']); ?></td>
                                <td>
                                    <?php if ($row['foto']): ?>
                                        <img src="../assets/images/<?= $row['foto']; ?>" width="100" class="rounded">
                                    <?php else: ?>
                                        <span class="text-muted">Belum ada foto</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="e_fasilitas.php?id=<?= $row['id_fasilitas']; ?>" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="d_fasilitas.php?id=<?= $row['id_fasilitas']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada data fasilitas</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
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
