<?php
include '../database.php'; // pastikan koneksi sudah benar

// Query ambil data APBDes
$sql = "SELECT * FROM apbdes ORDER BY tahun DESC";
$result = mysqli_query($conn, $sql);

// Cek error query
if (!$result) {
  die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Manajemen APBDes</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    .content {
      margin-left: 250px;
      padding: 20px;
      transition: all 0.3s;
    }

    .sidebar-hidden {
      margin-left: -250px;
    }

    .content-expanded {
      margin-left: 0;
    }
  </style>
</head>

<body>

  <?php include '../templates/nav.php'; ?>

  <div class="content" id="content">
    <!-- Tabel APBDes -->
    <div class="card p-3 shadow-sm mt-5">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="mb-0">Data APBDes</h6>
        <!-- Tombol Tambah Data -->
        <a href="create.php" class="btn btn-success btn-sm">
          + Tambah Data
        </a>
      </div>

      <table class="table table-bordered table-striped align-middle">
        <thead class="table-success text-center">
          <tr>
            <th>No</th>
            <th>Tahun</th>
            <th>Pendapatan</th>
            <th>Belanja</th>
            <th>Penerimaan</th>
            <th>Pengeluaran</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (mysqli_num_rows($result) > 0): ?>
            <?php $no = 1;
            while ($row = mysqli_fetch_assoc($result)): ?>
              <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td class="text-center"><?= $row['tahun']; ?></td>
                <td class="text-end">Rp <?= number_format($row['pendapatan'], 0, ',', '.'); ?></td>
                <td class="text-end">Rp <?= number_format($row['belanja'], 0, ',', '.'); ?></td>
                <td class="text-end">Rp <?= number_format($row['penerimaan'], 0, ',', '.'); ?></td>
                <td class="text-end">Rp <?= number_format($row['pengeluaran'], 0, ',', '.'); ?></td>
                <td class="text-center">
                  <!-- Tombol Edit -->
                  <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm me-1">
                    <i class="fa fa-edit"></i> Edit
                  </a>
                  <!-- Tombol Delete -->
                  <a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin hapus data ini?')">
                    <i class="fa fa-trash"></i> Delete
                  </a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="7" class="text-center">Belum ada data APBDes</td>
            </tr>
          <?php endif; ?>

        </tbody>
      </table>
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