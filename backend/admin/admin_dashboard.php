<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
include '../database.php';

// Ambil data berita terbaru (limit 5 misalnya)
$sql = "SELECT * FROM berita ORDER BY id DESC LIMIT 5";
$result = mysqli_query($conn, $sql);
if (!$result) {
  die("Query Error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
        .sidebar-hidden {
            margin-left: -250px;
        }

        .content-expanded {
            margin-left: 0;
        }

        .card {
            border-radius: 12px;
        }
  .content {
      margin-left: 250px;
      padding: 20px;
      transition: all 0.3s;
    }
    .sidebar-hidden { margin-left: -250px; }
    .content-expanded { margin-left: 0; }
    .card { border-radius: 12px; }
  </style>
</head>
<body>
<?php include "../templates/nav.php"?>

<!-- Konten -->
<div class="content" id="content">
  <h3 class="mb-4">Selamat Datang di Dashboard Desa</h3>

  <!-- Tabel Berita Terbaru -->
  <div class="card p-3 shadow-sm">
    <h6 class="mb-3">Berita Terbaru</h6>
    <table class="table table-bordered table-striped align-middle">
      <thead class="table-success text-center">
        <tr>
          <th>No</th>
          <th>Judul</th>
          <th>Tanggal</th>
          <th>Penulis</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (mysqli_num_rows($result) > 0): ?>
          <?php $no=1; while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
              <td class="text-center"><?= $no++; ?></td>
              <td><?= $row['judul']; ?></td>
              <td class="text-center"><?= $row['tanggal']; ?></td>
              <td class="text-center"><?= $row['penulis']; ?></td>
              <td class="text-center"><span class="badge bg-success">Publikasi</span></td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="5" class="text-center">Belum ada berita</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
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
