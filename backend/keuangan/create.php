<?php
include "../database.php";

$id = $_GET['id'] ?? null;
$data = [
  'tahun' => '',
  'pendapatan' => '',
  'belanja' => '',
  'penerimaan' => '',
  'pengeluaran' => ''
];

if ($id) {
  $sql = $conn->query("SELECT * FROM apbdes WHERE id='$id'");
  $data = $sql->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $tahun = $_POST['tahun'];
  $pendapatan = $_POST['pendapatan'];
  $belanja = $_POST['belanja'];
  $penerimaan = $_POST['penerimaan'];
  $pengeluaran = $_POST['pengeluaran'];

  if ($id) {
    $conn->query("UPDATE apbdes SET 
      tahun='$tahun', pendapatan='$pendapatan', belanja='$belanja',
      penerimaan='$penerimaan', pengeluaran='$pengeluaran'
      WHERE id='$id'");
  } else {
    $conn->query("INSERT INTO apbdes (tahun, pendapatan, belanja, penerimaan, pengeluaran) 
      VALUES ('$tahun','$pendapatan','$belanja','$penerimaan','$pengeluaran')");
  }

  header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <title>Form APBDes</title>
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

  <div class="container-fluid">
    <div class="row">

      <!-- Konten -->
      <div class="content" id="content">
        <div class="col-md-9 col-lg-10 py-5">
          <h2 class="mb-4">
            <i class="fa-solid fa-plus-circle"></i> Tambah Data APBDes
          </h2>

          <form method="post">
            <div class="mb-3">
              <label>Tahun</label>
              <input type="number" name="tahun" class="form-control" value="<?= $data['tahun'] ?? '' ?>" required>
            </div>

            <div class="mb-3">
              <label>Pendapatan</label>
              <input type="number" name="pendapatan" class="form-control" value="<?= $data['pendapatan'] ?? '' ?>"
                required>
            </div>

            <div class="mb-3">
              <label>Belanja</label>
              <input type="number" name="belanja" class="form-control" value="<?= $data['belanja'] ?? '' ?>" required>
            </div>

            <div class="mb-3">
              <label>Penerimaan</label>
              <input type="number" name="penerimaan" class="form-control" value="<?= $data['penerimaan'] ?? '' ?>"
                required>
            </div>

            <div class="mb-3">
              <label>Pengeluaran</label>
              <input type="number" name="pengeluaran" class="form-control" value="<?= $data['pengeluaran'] ?? '' ?>"
                required>
            </div>

            <div class="d-flex justify-content-between">
              <a href="index.php" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Kembali
              </a>
              <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-save"></i> Simpan
              </button>
            </div>
          </form>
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

</body>

</html>