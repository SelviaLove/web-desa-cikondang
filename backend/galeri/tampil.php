<?php
include '../database.php';

// Ambil data galeri
$sql = "SELECT * FROM galeri ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Desa</title>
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

<body class="bg-light">

   <?php include "../templates/nav.php"?>

        <!-- Content -->
        <div class="content" id="content">
            <div class="container mt-5">
                <h2 class="mb-">Daftar Galeri Foto</h2>
                <div class="card shadow">
                    <div class="card-body">
                        <a href="create.php" class="btn btn-success btn-sm me-3">+ Tambah Foto</a>
                        <table class="table mt-3">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Judul</th>
                                    <th>Foto</th>
                                    <th>Tanggal Upload</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= $row['judul'] ?></td>
                                        <td><img src="uploads/<?= $row['foto'] ?>" width="100"></td>
                                        <td><?= $row['created_at'] ?></td>
                                        <td>
                                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Yakin hapus foto ini?')">Delete</a>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const content = document.getElementById('content');
        toggleBtn.addEventListener('click', () => {
            content.classList.toggle('content-expanded');
        });
    </script>
</body>

</html>