<?php
include "../backend/database.php";

// Ambil data berita dari database
//$result = $conn->query("SELECT * FROM berita ORDER BY tanggal DESC");

// jumlah data per halaman
$limit = 3;

$currentPage = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($currentPage - 1) * $limit;

// ambil total data
$total_result = $conn->query("SELECT COUNT(*) AS total FROM berita");
$total_row = $total_result->fetch_assoc();
$total = $total_row['total'];
$total_pages = ceil($total / $limit);

// ambil data sesuai halaman
$sql = "SELECT * FROM berita ORDER BY id ASC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Informasi Publik - Desa Cikondang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css"> <!-- pakai css frontend -->
</head>

<body>

  <!-- Navbar -->
  <?php $page = "berita"; ?>
  <?php include "page/navbar.php"; ?>

  <div class="container-fluid py-5 px-5">
    <header class="text-center mb-5">
      <h1 class="text-success fw-bold text-success">Informasi Publik Desa Cikondang</h1>
      <p class="text-muted">Berita, agenda, dan dokumentasi kegiatan terbaru Desa Cikondang.</p>
    </header>

    <!-- Berita -->
    <section class="py-5">
      <div class="container">
        <h2 class="text-success fw-bold text-center mb-4">Berita Terbaru</h2>
        <div class="row g-4">
          <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
              <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                  <img src="../backend/assets/images/<?= $row['gambar']; ?>" class="card-img-top"
                    alt="<?= $row['judul']; ?>" style="width:100%; height:200px; object-fit:cover; object-position:center;">
                  <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= $row['judul']; ?></h5>
                    <p class="card-text flex-grow-1"><?= substr($row['isi'], 0, 100); ?>...</p>

                    <!-- tombol selalu di bawah -->
                    <a href="detail_berita.php?id=<?= $row['id']; ?>" class="btn btn-outline-success mt-auto">
                      Baca Selengkapnya
                    </a>
                  </div>

                  <div class="card-footer">
                    <small class="text-muted">Oleh <?= $row['penulis']; ?></small>
                  </div>
                </div>
              </div>
            <?php endwhile; ?>
          <?php else: ?>
            <p class="text-center">Belum ada berita.</p>
          <?php endif; ?>
        </div>
      </div>
    </section>
    <!-- Navigasi Pagination -->
    <nav aria-label="Page navigation example">
      <ul class="pagination justify-content-center mt-4">
        <!-- Tombol Prev -->
        <li class="page-item <?= ($currentPage <= 1) ? 'disabled' : '' ?>">
          <a class="page-link" href="?page=<?= $currentPage - 1; ?>" tabindex="-1">Previous</a>
        </li>

        <!-- Nomor halaman -->
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
          <li class="page-item <?= ($i == $currentage) ? 'active' : '' ?>">
            <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
          </li>
        <?php endfor; ?>

        <!-- Tombol Next -->
        <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
          <a class="page-link" href="?page=<?= $currentPage + 1; ?>">Next</a>
        </li>
      </ul>
    </nav>
  </div>
  <div class="container-fluid py-5 px-5">

  </div>

  <!-- Footer -->
  <?php include "page/footer.php"; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>