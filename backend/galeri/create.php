<?php
include '../database.php';

// Proses simpan data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $judul = $_POST['judul'];

    // Upload file
    $targetDir = "uploads/";
    $fileName = basename($_FILES["foto"]["name"]);
    $targetFilePath = $targetDir . $fileName;

    // Cek folder uploads, kalau belum ada -> buat
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    if (move_uploaded_file($_FILES["foto"]["tmp_name"], $targetFilePath)) {
        $sql = "INSERT INTO galeri (judul, foto) VALUES ('$judul', '$fileName')";
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Foto berhasil ditambahkan'); window.location.href='tampil.php';</script>";
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        echo "Gagal upload foto.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Foto Galeri</title>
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

    </style>
</head>

<body class="bg-light">

<?php include '../templates/nav.php';?>

        <!-- Content -->
        <div class="content" id="content">
            <div class="container mt-5">
                <h2 class="mb-4">Tambah Foto Galeri</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <form action="" method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul Foto</label>
                                <input type="text" name="judul" id="judul" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="foto" class="form-label">Upload Foto</label>
                                <input type="file" name="foto" id="foto" class="form-control" accept="image/*" required>
                            </div>
                            <button type="submit" class="btn btn-success">Simpan</button>
                            <a href="list_galeri.php" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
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
  </script>>
</body>

</html>