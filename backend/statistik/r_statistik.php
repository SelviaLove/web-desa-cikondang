<?php include '../database.php';

// ambil data dari database
$sql = "SELECT * FROM statistik_dusun ORDER BY id DESC";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Data Statistik Desa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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

<body class="bg-light">

  <?php include '../templates/nav.php' ?>

  <div class="content" id="content">
    <div class="container mt-5">
      <h3 class="mb-4 text-center">Data Statistik Desa Cikondang</h3>

      <a href="c_statistik.php" class="btn btn-success mb-3">+ Tambah Data</a>

      <div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead class="table-light text-center align-middle">
            <tr>
              <th rowspan="2">No</th>
              <th rowspan="2">Dusun</th>
              <th colspan="9">Pendidikan</th>
              <th colspan="8">Pekerjaan</th>
              <th colspan="4">Agama</th>
              <th rowspan="2">Tanggal Input</th>
              <th rowspan="9">Aksi</th>
            </tr>
            <tr>
              <th>Belum Sekolah</th>
              <th>SD</th>
              <th>SMP</th>
              <th>SMA</th>
              <th>Diploma II</th>
              <th>Diploma III</th>
              <th>S1</th>
              <th>S2</th>
              <th>S3</th>

              <th>PNS/TNI/Polri</th>
              <th>Karyawan</th>
              <th>Buruh</th>
              <th>Petani</th>
              <th>Peternak</th>
              <th>Wiraswasta</th>
              <th>Pelajar</th>
              <th>Tidak Bekerja</th>

              <th>Islam</th>
              <th>Kristen</th>
              <th>Hindu</th>
              <th>Budha</th>
            </tr>
          </thead>
          <tbody>
            <?php
            if ($result->num_rows > 0) {
              $no = 1;
              while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" . $row['dusun'] . "</td>";
                echo "<td>" . $row['belum_sekolah'] . "</td>";
                echo "<td>" . $row['tamat_sd'] . "</td>";
                echo "<td>" . $row['tamat_smp'] . "</td>";
                echo "<td>" . $row['tamat_sma'] . "</td>";
                echo "<td>" . $row['diploma_ii'] . "</td>";
                echo "<td>" . $row['diploma_iii'] . "</td>";
                echo "<td>" . $row['s1'] . "</td>";
                echo "<td>" . $row['s2'] . "</td>";
                echo "<td>" . $row['s3'] . "</td>";

                echo "<td>" . $row['pns'] . "</td>";
                echo "<td>" . $row['karyawan'] . "</td>";
                echo "<td>" . $row['buruh'] . "</td>";
                echo "<td>" . $row['petani'] . "</td>";
                echo "<td>" . $row['peternak'] . "</td>";
                echo "<td>" . $row['wiraswasta'] . "</td>";
                echo "<td>" . $row['pelajar'] . "</td>";
                echo "<td>" . $row['tidak_bekerja'] . "</td>";

                echo "<td>" . $row['islam'] . "</td>";
                echo "<td>" . $row['kristen'] . "</td>";
                echo "<td>" . $row['hindu'] . "</td>";
                echo "<td>" . $row['budha'] . "</td>";

                echo "<td>" . $row['created_at'] . "</td>";
                echo "<td class='text-center'>
                  <a href='e_statistik.php?id=" . $row['id'] . "' class='btn btn-warning btn-sm'>
                    <i class='fa fa-edit'></i> Edit
                  </a>
                  <a href='d_statistik.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm' 
                    onclick=\"return confirm('Yakin ingin menghapus data ini?');\">
                    <i class='fa fa-trash'></i> Hapus
                  </a>
                  </td>";
                echo "</tr>";
              }
            } else {
              echo "<tr><td colspan='25' class='text-center'>Belum ada data</td></tr>";
            }
            ?>
          </tbody>
        </table>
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