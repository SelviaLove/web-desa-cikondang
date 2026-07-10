<?php
include '../database.php';

// Ambil semua data penduduk
$result = $conn->query("SELECT * FROM data_penduduk");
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

    .card {
      border-radius: 12px;
    }
  </style>
</head>

<body>
  <?php include '../templates/nav.php' ?>


  <div class="content" id="content">
    <div class="container mt-5">
      <h2>Data Penduduk</h2>
      <div class="card shadow">
        <div class="card-body">
          <a href="create.php" class="btn btn-success mb-1">+ Tambah Penduduk</a>
          <table class="table mt-3">
            <thead>
              <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Tanggal Lahir</th>
                <th>Alamat</th>
                <th>Pekerjaan</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              while ($row = $result->fetch_assoc()): ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= $row['nik'] ?></td>
                  <td><?= $row['nama'] ?></td>
                  <td><?= $row['jenis_kelamin'] ?></td>
                  <td><?= $row['tanggal_lahir'] ?></td>
                  <td><?= $row['alamat'] ?></td>
                  <td><?= $row['pekerjaan'] ?></td>
                  <td>
                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
                      onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                  </td>
                </tr>
              <?php endwhile; ?>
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

</body >

</html >