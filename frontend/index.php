<?php 
include '../backend/database.php'; 

// Query berita terbaru (ambil 3 berita terakhir)
$beritaResult = $conn->query("SELECT * FROM berita ORDER BY id DESC LIMIT 3");

// Konfigurasi pagination galeri
$limit = 3; // jumlah foto per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Hitung total data galeri
$totalQuery = $conn->query("SELECT COUNT(*) AS total FROM galeri");
$row = $totalQuery->fetch_assoc();
$totalData = $row['total'];
$totalPages = ceil($totalData / $limit);

// Ambil data galeri sesuai halaman
$galeriResult = $conn->query("SELECT * FROM galeri ORDER BY id DESC LIMIT $start, $limit");
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Beranda | Desa Cikondang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="../frontend/css/index.css" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body>

  <!-- Navbar -->
  <?php $page = "beranda"; ?>
  <?php include "page/navbar.php"; ?>

  <!-- Hero Section -->
  <section>
    <div id="carouselExample" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
      <div class="carousel-inner">
        <div class="carousel-item active">
          <img src="images/paskib.jpeg" class="d-block w-100 object-fit-cover"
            style="height: 650px; object-position: bottom;" alt="...">
        </div>
        <div class="carousel-item">
          <img src="images/pkk.jpeg" class="d-block w-100 object-fit-cover"
            style="height: 650px; object-position: bottom;" alt="...">
        </div>
        <div class="carousel-item">
          <img src="images/WhatsApp Image 2025-08-12 at 9.13.15 AM.jpeg" class="d-block w-100 object-fit-cover"
            style="height: 650px; object-position: bottom;" alt="...">
        </div>
      </div>
      <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </section>

  <!-- Berita -->
  <section class="py-5">
    <div class="container">
      <h2 class="text-success fw-bold text-center mb-4">Berita Terbaru</h2>
      <div class="row g-4">
        <?php if ($beritaResult && $beritaResult->num_rows > 0): ?>
          <?php while ($row = $beritaResult->fetch_assoc()): ?>
            <div class="col-md-4">
              <div class="card h-100 shadow-sm">
                <img src="../backend/assets/images/<?= $row['gambar']; ?>" class="card-img-top" alt="<?= $row['judul']; ?>"
                  style="width:100%; height:200px; object-fit:cover; object-position:center;">
                <div class="card-body d-flex flex-column">
                  <h5 class="card-title"><?= $row['judul']; ?></h5>
                  <p class="card-text flex-grow-1"><?= substr($row['isi'], 0, 100); ?>...</p>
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

  <!-- Sambutan Kades -->
  <section class="py-5 bg-light">
    <div class="container d-flex flex-column flex-md-row align-items-center gap-4">
      <img src="../backend/assets/images/Kades1.png" alt="Kepala Desa" class="rounded shadow kades-img">
      <div>
        <h2 class="fw-bold">Sambutan Kepala Desa</h2>
        <p>Selamat datang di website resmi Desa Cikondang. Kami hadirkan keterbukaan informasi untuk masyarakat dan
          pelayanan publik yang efisien dan modern.</p>
      </div>
    </div>
  </section>

  <!-- Galeri -->
  <section class="py-5 bg-light">
    <div class="container">
      <h2 class="text-center mb-4" style="color:#146c43; font-weight:700;">Galeri Desa</h2>
      <div class="row g-4">
        <?php if ($galeriResult && $galeriResult->num_rows > 0): ?>
          <?php while ($row = $galeriResult->fetch_assoc()): ?>
            <div class="col-md-4">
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

      <!-- Tombol Lihat Semua -->
      <div class="text-center mt-4">
        <a href="galeri.php" class="btn btn-success px-4 py-2 rounded-pill">
          <i class="fa-solid fa-images"></i> Lihat Semua
        </a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <?php include '../frontend/page/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
