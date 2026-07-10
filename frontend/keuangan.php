<?php
include "../backend/database.php"; 

// Ambil data APBDes
$result = $conn->query("SELECT * FROM apbdes ORDER BY tahun DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Transparansi Anggaran - Desa Cikondang</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../frontend/css/style.css">
</head>
<body>

  <!-- Navbar -->
  <?php $page = "keuangan"; ?>
  <?php include "page/navbar.php"; ?>

  <div class="container-fluid ">
    <header class="text-center mb-5">
      <h1 class="text-success fw-bold text-success mt-5">Anggaran Desa</h1>
      <p class="text-muted">Informasi APBDes, laporan pendapatan & belanja Desa Cikondang.</p>
    </header>

    <div class="mb-5">
      <h2 class="text-success fw-bold mb-4 text-success">Data APBDes</h2>
      <div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead class="table-success">
            <tr>
              <th>Tahun</th>
              <th>Pendapatan</th>
              <th>Belanja</th>
              <th>Penerimaan</th>
              <th>Pengeluaran</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($result->num_rows > 0): ?>
              <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><?= $row['tahun']; ?></td>
                  <td>Rp <?= number_format($row['pendapatan'], 0, ',', '.'); ?></td>
                  <td>Rp <?= number_format($row['belanja'], 0, ',', '.'); ?></td>
                  <td>Rp <?= number_format($row['penerimaan'], 0, ',', '.'); ?></td>
                  <td>Rp <?= number_format($row['pengeluaran'], 0, ',', '.'); ?></td>
                </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="5" class="text-center text-muted">Belum ada data APBDes yang tersedia</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="mb-5">
      <h2 class="text-success fw-bold mb-4 text-success">Dokumen Resmi Desa</h2>
      <ul class="list-group">
        <li class="list-group-item">
          <strong>📜 Perdes No. 01/2024:</strong> RPJMDes 2025-2030
          <a href="#" class="btn btn-sm btn-outline-success float-end">Unduh</a>
        </li>
        <li class="list-group-item">
          <strong>📜 SK Kepala Desa No. 10/SK/2025:</strong> Pembentukan TPK Jalan Desa
          <a href="#" class="btn btn-sm btn-outline-success float-end">Unduh</a>
        </li>
        <li class="list-group-item">
          <strong>📜 SOP Layanan Desa</strong>
          <a href="#" class="btn btn-sm btn-outline-success float-end">Unduh</a>
        </li>
      </ul>
    </div>
  </div>

  <!-- Footer -->
  <?php include "page/footer.php"; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
