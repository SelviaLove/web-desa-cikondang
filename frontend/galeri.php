<?php
include '../backend/database.php';

// Konfigurasi pagination
$limit = 9; // jumlah foto per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Hitung total data
$result = $conn->query("SELECT COUNT(*) AS total FROM galeri");
$row = $result->fetch_assoc();
$totalData = $row['total'];
$totalPages = ceil($totalData / $limit);

// Ambil data sesuai halaman
$sql = $conn->query("SELECT * FROM galeri ORDER BY id DESC LIMIT $start, $limit");
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Galeri Desa Cikondang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="../frontend/css/index.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body>
  <!-- Navbar -->
  <?php $page = "beranda"; ?>
  <?php include "../frontend/page/navbar.php"; ?>

  <!-- Galeri Section -->
  <section class="py-5 bg-light">
    <div class="container">
      <h2 class="text-center mb-4" style="color:#146c43; font-weight:700;">Galeri Desa</h2>
      <div class="row g-4">
        <?php if ($sql->num_rows > 0): ?>
          <?php while ($row = $sql->fetch_assoc()): ?>
            <div class="col-md-4 col-sm-6">
              <div class="card h-100 shadow-sm border-0">
                <img src="../backend/galeri/uploads/<?= $row['foto'] ?>" 
                     class="card-img-top" 
                     alt="<?= $row['judul'] ?>" 
                     style="height:220px; object-fit:cover; border-top-left-radius:12px; border-top-right-radius:12px;">
                <div class="card-body">
                  <h5 class="card-title"><?= $row['judul'] ?></h5>
                </div>
              </div>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <p class="text-center">Belum ada foto galeri.</p>
        <?php endif; ?>
      </div>

      <!-- Pagination -->
      <nav aria-label="Page navigation" class="mt-4">
        <ul class="pagination justify-content-center">
          <?php if ($page > 1): ?>
            <li class="page-item">
              <a class="page-link" href="?page=<?= $page - 1 ?>">Sebelumnya</a>
            </li>
          <?php endif; ?>

          <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
              <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
            </li>
          <?php endfor; ?>

          <?php if ($page < $totalPages): ?>
            <li class="page-item">
              <a class="page-link" href="?page=<?= $page + 1 ?>">Selanjutnya</a>
            </li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
  </section>

  <!-- Footer -->
<?php include 'page/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php $conn->close(); ?>
