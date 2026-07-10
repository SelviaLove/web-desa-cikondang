<?php
include '../backend/database.php';

// Ambil data UMKM dari database
$sql = "SELECT * FROM umkm ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UMKM Desa Cikondang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

  <?php $page = "statistik"; ?>
  <?php include 'page/navbar.php'; ?>

  <div class="container-fluid px-4 py-4">
    <h2 class="text-center fw-bold text-success">Usaha Mikro, Kecil dan Menengah</h2>
    <p class="text-center mb-5">Informasi UMKM Desa Cikondang</p>

    <div class="row">
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <div class="col-12 mb-4 d-flex align-items-start border-bottom pb-3">
            <!-- Foto UMKM -->
            <div style="width:180px; flex-shrink:0;">
              <?php if (!empty($row['foto'])): ?>
                <img src="../backend/assets/<?= $row['foto']; ?>" alt="<?= $row['nama_umkm']; ?>" class="img-fluid rounded"
                  style="height:12jj-0px; object-fit:cover; width:100%;">
              <?php else: ?>
                <img src="../uploads/default.jpg" alt="UMKM" class="img-fluid rounded"
                  style="height:120px; object-fit:cover; width:100%;">
              <?php endif; ?>
            </div>

            <!-- Deskripsi UMKM -->
            <div class="ms-3 flex-grow-1">
              <h5 class="mb-1 text-success"><?= $row['nama_umkm']; ?></h5>
              <p class="mb-1"><?= nl2br(htmlspecialchars($row['deskripsi'])); ?></p>
              <p class="text-muted mb-2"><i class="bi bi-geo-alt"></i> <?= $row['alamat']; ?></p>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p class="text-center">Belum ada data UMKM yang ditambahkan.</p>
      <?php endif; ?>
    </div>

  </div>

  <?php include 'page/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>