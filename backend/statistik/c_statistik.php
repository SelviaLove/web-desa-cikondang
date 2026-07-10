<?php 
include '../database.php'; 

// proses simpan data jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $dusun          = $_POST['dusun'];
    $belum_sekolah  = $_POST['belum_sekolah'];
    $tamat_sd       = $_POST['tamat_sd'];
    $tamat_smp      = $_POST['tamat_smp'];
    $tamat_sma      = $_POST['tamat_sma'];
    $diploma_ii     = $_POST['diploma_ii'];
    $diploma_iii    = $_POST['diploma_iii'];
    $s1             = $_POST['s1'];
    $s2             = $_POST['s2'];
    $s3             = $_POST['s3'];

    $pns            = $_POST['pns'];
    $karyawan       = $_POST['karyawan'];
    $buruh          = $_POST['buruh'];
    $petani         = $_POST['petani'];
    $peternak       = $_POST['peternak'];
    $wiraswasta     = $_POST['wiraswasta'];
    $pelajar        = $_POST['pelajar'];
    $tidak_bekerja  = $_POST['tidak_bekerja'];

    $islam          = $_POST['islam'];
    $kristen        = $_POST['kristen'];
    $hindu          = $_POST['hindu'];
    $budha          = $_POST['budha'];

    $sql = "INSERT INTO statistik_dusun 
        (dusun, belum_sekolah, tamat_sd, tamat_smp, tamat_sma, diploma_ii, diploma_iii, s1, s2, s3,
         pns, karyawan, buruh, petani, peternak, wiraswasta, pelajar, tidak_bekerja,
         islam, kristen, hindu, budha)
        VALUES 
        ('$dusun', '$belum_sekolah', '$tamat_sd', '$tamat_smp', '$tamat_sma', '$diploma_ii', '$diploma_iii', '$s1', '$s2', '$s3',
         '$pns', '$karyawan', '$buruh', '$petani', '$peternak', '$wiraswasta', '$pelajar', '$tidak_bekerja',
         '$islam', '$kristen', '$hindu', '$budha')";
    
    if ($conn->query($sql) === TRUE) {
        // redirect setelah simpan
        echo "<script>
                alert('Data berhasil disimpan!');
                window.location.href = 'r_statistik.php';
              </script>";
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Input Data Statistik Desa</title>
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

    .card {
      border-radius: 12px;
    }
  </style>
</head>

<body class="bg-light">

  <?php include '../templates/nav.php'; ?>
  <div class="content" id="content">
    <div class="container mt-5">
      <h3 class="mb-4 text-center">Form Input Statistik Data Desa</h3>
      <form action="c_statistik.php" method="POST" class="row g-3">

        <!-- Dusun -->
        <div class="col-md-6">
          <label class="form-label">Dusun</label>
          <select name="dusun" class="form-select" required>
            <option value="">-- Pilih Dusun --</option>
            <option value="Margamulya">Margamulya</option>
            <option value="Mekarjaya">Mekarjaya</option>
            <option value="Sukahurip">Sukahurip</option>
            <option value="Cigalagah">Cigalagah</option>
            <option value="Campaka">Campaka</option>
          </select>
        </div>

        <!-- Pendidikan -->
        <h5 class="mt-4">Data Pendidikan</h5>
        <div class="col-md-2"><label>Tidak/Belum Sekolah</label><input type="number" class="form-control" name="belum_sekolah"></div>
        <div class="col-md-2"><label>Tamat SD</label><input type="number" class="form-control" name="tamat_sd"></div>
        <div class="col-md-2"><label>Tamat SMP</label><input type="number" class="form-control" name="tamat_smp"></div>
        <div class="col-md-2"><label>Tamat SMA</label><input type="number" class="form-control" name="tamat_sma"></div>
        <div class="col-md-2"><label>Diploma I/II</label><input type="number" class="form-control" name="diploma_ii"></div>
        <div class="col-md-2"><label>Diploma III</label><input type="number" class="form-control" name="diploma_iii"></div>
        <div class="col-md-2"><label>S1</label><input type="number" class="form-control" name="s1"></div>
        <div class="col-md-2"><label>S2</label><input type="number" class="form-control" name="s2"></div>
        <div class="col-md-2"><label>S3</label><input type="number" class="form-control" name="s3"></div>

        <!-- Pekerjaan -->
        <h5 class="mt-4">Data Pekerjaan</h5>
        <div class="col-md-2"><label>PNS/TNI/Polri</label><input type="number" class="form-control" name="pns"></div>
        <div class="col-md-2"><label>Karyawan</label><input type="number" class="form-control" name="karyawan"></div>
        <div class="col-md-2"><label>Buruh</label><input type="number" class="form-control" name="buruh"></div>
        <div class="col-md-2"><label>Petani</label><input type="number" class="form-control" name="petani"></div>
        <div class="col-md-2"><label>Peternak</label><input type="number" class="form-control" name="peternak"></div>
        <div class="col-md-2"><label>Wiraswasta</label><input type="number" class="form-control" name="wiraswasta"></div>
        <div class="col-md-2"><label>Pelajar/Mahasiswa</label><input type="number" class="form-control" name="pelajar"></div>
        <div class="col-md-2"><label>Tidak Bekerja</label><input type="number" class="form-control" name="tidak_bekerja"></div>

        <!-- Agama -->
        <h5 class="mt-4">Data Agama</h5>
        <div class="col-md-2"><label>Islam</label><input type="number" class="form-control" name="islam"></div>
        <div class="col-md-2"><label>Kristen</label><input type="number" class="form-control" name="kristen"></div>
        <div class="col-md-2"><label>Hindu</label><input type="number" class="form-control" name="hindu"></div>
        <div class="col-md-2"><label>Budha</label><input type="number" class="form-control" name="budha"></div>

        <!-- Tombol Submit -->
        <div class="col-12 mt-3">
          <button type="submit" class="btn btn-success w-100">Simpan Data</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    const content = document.getElementById('content');
    if (typeof toggleBtn !== 'undefined') {
      toggleBtn.addEventListener('click', () => {
        content.classList.toggle('content-expanded');
      });
    }
  </script>

</body>
</html>
