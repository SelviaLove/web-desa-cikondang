<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include '../database.php';

// Ambil data berita dari database
$sql = "SELECT * FROM berita ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Daftar Berita - Admin Desa</title>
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
    <h2 class="mb-4">Daftar Berita</h2>
    <div class="card shadow">
      <div class="card-body">
        <a href="create_berita.php" class="btn btn-success btn-sm mb-3">+ Tambah Berita</a>
        <div class="table-responsive">
          <table class="table table-bordered table-striped align-middle">
            <thead class="table-success text-center">
              <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Isi</th>
                <th>Gambar</th>
                <th>Tanggal</th>
                <th>Penulis</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if (mysqli_num_rows($result) > 0): ?>
                <?php $no=1; while ($row = mysqli_fetch_assoc($result)): ?>
                  <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td class="text-truncate" style="max-width:200px;"><?= $row['judul']; ?></td>
                    <td class="text-truncate" style="max-width:150px;">
                      <?= substr($row['isi'], 0, 50) ?>...
                      <button class="btn btn-link btn-sm p-0" data-bs-toggle="modal" data-bs-target="#detailModal<?= $row['id']; ?>">Lihat</button>
                    </td>
                    <td class="text-center">
                      <img src="../assets/images/<?= $row['gambar']; ?>" class="img-thumbnail" style="width:80px;height:60px;object-fit:cover;">
                    </td>
                    <td class="text-center"><?= $row['tanggal']; ?></td>
                    <td class="text-center"><?= $row['penulis']; ?></td>
                    <td class="text-center">
                      <a href="edit_berita.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm me-1">Edit</a>
                      <a href="delete_berita.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Delete</a>
                    </td>
                  </tr>

                  <!-- Modal Detail -->
                  <div class="modal fade" id="detailModal<?= $row['id']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                      <div class="modal-content">
                        <div class="modal-header bg-success text-white">
                          <h5 class="modal-title">Detail Berita</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                          <h4><?= $row['judul']; ?></h4>
                          <p class="text-muted"><i class="fa-solid fa-calendar"></i> <?= $row['tanggal']; ?> | <i class="fa-solid fa-user"></i> <?= $row['penulis']; ?></p>
                          <img src="../assets/images/<?= $row['gambar']; ?>" class="img-fluid rounded mb-3" style="max-height:300px;object-fit:cover;">
                          <p style="text-align:justify;"><?= nl2br($row['isi']); ?></p>
                        </div>
                        <div class="modal-footer">
                          <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- End Modal -->
                <?php endwhile; ?>
              <?php else: ?>
                <tr>
                  <td colspan="7" class="text-center">Belum ada berita</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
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
