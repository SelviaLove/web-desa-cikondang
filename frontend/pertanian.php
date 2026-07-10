<?php 
include '../backend/database.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Statistik Pertanian Desa | Desa Cikondang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .umkm-item img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-radius: 10px;
    }
  </style>
</head>
<body>
  <?php include 'page/navbar.php'; ?> 

  <div class="container my-5">
    <h2 class="text-center fw-bold text-success">Statistik Pertanian Desa</h2>
    <p class="text-center text-muted mb-5">Informasi pertanian di Desa Cikondang</p>

    <?php
    // Ambil data dari tabel potensi_desa
    $sql = "SELECT * FROM potensi_desa ORDER BY id DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
    ?>
        <div class="row mb-5 umkm-item">
          <div class="col-md-3">
            <img src="../backend/assets/images/<?= $row['gambar'] ?>" alt="<?= $row['judul'] ?>">
          </div>
          <div class="col-md-9">
            <h5 class="fw-bold"><?= $row['judul'] ?></h5>
            <p><?= $row['deskripsi'] ?></p>
          </div>
        </div>
    <?php
      }
    } else {
      echo "<p class='text-center'>Belum ada data pertanian.</p>";
    }
    ?>
  </div>

  <!-- footer -->
  <?php include 'page/footer.php'; ?> 
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>
