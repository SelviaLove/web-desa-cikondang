<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include '../database.php';

// ====== PROSES HAPUS UMKM ======
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Cek apakah ada foto
    $check = $conn->query("SELECT foto FROM umkm WHERE id=$id");
    $data = $check->fetch_assoc();

    if ($data && !empty($data['foto']) && file_exists("../assets/" . $data['foto'])) {
        unlink("../assets/" . $data['foto']); // hapus file foto
    }

    // Hapus data dari tabel
    $sql = "DELETE FROM umkm WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php?msg=deleted");
        exit;
    } else {
        echo "Gagal menghapus data: " . $conn->error;
    }
}

// ====== PROSES TAMBAH UMKM ======
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_umkm  = $_POST['nama_umkm'];
    $deskripsi  = $_POST['deskripsi'];
    $alamat     = $_POST['alamat'];

    // Upload foto
    $foto = "";
    if (!empty($_FILES['foto']['name'])) {
        $target_dir  = "../assets/";
        $foto        = time() . "_" . basename($_FILES["foto"]["name"]);
        $target_file = $target_dir . $foto;
        move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file);
    }

    $sql = "INSERT INTO umkm (nama_umkm, deskripsi, alamat, foto) 
            VALUES ('$nama_umkm', '$deskripsi', '$alamat', '$foto')";
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php?msg=added");
        exit;
    } else {
        echo "Gagal menambah data: " . $conn->error;
    }
}

// Ambil data UMKM
$sql = "SELECT * FROM umkm ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen UMKM - Admin Website Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        .sidebar-hidden {
            margin-left: -250px;
        }

        .content-expanded {
            margin-left: 0;
        }

        .card {
            border-radius: 12px;
        }
  .content {
      margin-left: 250px;
      padding: 20px;
      transition: all 0.3s;
    }
    .sidebar-hidden { margin-left: -250px; }
    .content-expanded { margin-left: 0; }
    .card { border-radius: 12px; }
    </style>
</head>

<body>
    <?php include '../templates/nav.php'; ?>

    <div class="container-fluid p-4 mt-5">
        <!-- <h3 class="fw-bold mb-4 ">Manajemen UMKM</h3> -->

        <div class="content" id="content">
            <!-- Form Tambah UMKM -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    Tambah Data UMKM
                </div>
                <div class="card-body">
                    <form action="index.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Nama UMKM</label>
                            <input type="text" name="nama_umkm" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <input type="text" name="alamat" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Foto</label>
                            <input type="file" name="foto" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-success">+ Tambah UMKM</button>
                    </form>
                </div>
            </div>

            <!-- Daftar UMKM -->
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    Daftar UMKM
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Nama UMKM</th>
                                <th>Alamat</th>
                                <th>Deskripsi</th>
                                <th>Foto</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['nama_umkm']); ?></td>
                                    <td><?= htmlspecialchars($row['alamat']); ?></td>
                                    <td><?= htmlspecialchars(substr($row['deskripsi'], 0, 50)); ?>...</td>
                                    <td>
                                        <?php if (!empty($row['foto']) && file_exists("../assets/" . $row['foto'])): ?>
                                            <img src="../assets/<?= $row['foto']; ?>" width="80">
                                        <?php else: ?>
                                            <img src="../ssets/default.jpg" width="80">
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="index.php?id=<?= $row['id']; ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Yakin ingin menghapus data ini?')">
                                           Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const content = document.getElementById('content');
  toggleBtn.addEventListener('click', () => {
    content.classList.toggle('content-expanded');
  });
</script>
</body>
</html>