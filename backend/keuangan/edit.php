<?php
include '../database.php'; // sesuaikan path koneksi

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

// Ambil data APBDes berdasarkan ID
$sql = "SELECT * FROM apbdes WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    echo "Data tidak ditemukan!";
    exit;
}

$data = mysqli_fetch_assoc($result);

// Proses update data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tahun = $_POST['tahun'];
    $pendapatan = $_POST['pendapatan'];
    $belanja = $_POST['belanja'];
    $penerimaan = $_POST['penerimaan'];
    $pengeluaran = $_POST['pengeluaran'];

    $update = "UPDATE apbdes SET 
                tahun = '$tahun',
                pendapatan = '$pendapatan',
                belanja = '$belanja',
                penerimaan = '$penerimaan',
                pengeluaran = '$pengeluaran'
               WHERE id = $id";

    if (mysqli_query($conn, $update)) {
        header("Location: index.php?msg=updated");
        exit;
    } else {
        echo "Gagal update data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Data APBDes</title>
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
      <div class="content" id="content">
        <div class="col-md-9 col-lg-10 py-5">
          <h2 class="mb-4">
            <i class="fa-solid fa-pen-to-square"></i> Edit Data APBDes
          </h2>

          <form method="post">
            <div class="mb-3">
              <label>Tahun</label>
              <input type="number" name="tahun" class="form-control" value="<?= $data['tahun'] ?>" required>
            </div>

            <div class="mb-3">
              <label>Pendapatan</label>
              <input type="number" name="pendapatan" class="form-control" value="<?= $data['pendapatan'] ?>" required>
            </div>

            <div class="mb-3">
              <label>Belanja</label>
              <input type="number" name="belanja" class="form-control" value="<?= $data['belanja'] ?>" required>
            </div>

            <div class="mb-3">
              <label>Penerimaan</label>
              <input type="number" name="penerimaan" class="form-control" value="<?= $data['penerimaan'] ?>" required>
            </div>

            <div class="mb-3">
              <label>Pengeluaran</label>
              <input type="number" name="pengeluaran" class="form-control" value="<?= $data['pengeluaran'] ?>" required>
            </div>

            <div class="d-flex justify-content-between">
              <a href="index.php" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Kembali
              </a>
              <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-save"></i> Update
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
    if (typeof toggleBtn !== 'undefined') {
      toggleBtn.addEventListener('click', () => {
        content.classList.toggle('content-expanded');
      });
    }
  </script>
</body>
</html>
