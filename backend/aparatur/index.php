<?php
include '../database.php';

$sql = "SELECT * FROM aparatur_desa ORDER BY jabatan ASC";
$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Aparatur - Admin Desa</title>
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

        .table td,
        .table th {
            vertical-align: middle;
        }
    </style>
</head>

<body>
<?php include "../templates/nav.php" ?>

    <!-- Content -->
    <div class="content" id="content">
        <div class="container mt-5">
            <div class="card p-4">
                <h3 class="mb-4">Daftar Aparatur Desa</h3>
                <a href="create.php" class="btn btn-success mb-3">+ Tambah Aparatur</a>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Jabatan</th>
                                <th>NIP</th>
                                <th>Email</th>
                                <th>Alamat</th>
                                <th>Foto</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td><?= htmlspecialchars($row['nama']); ?></td>
                                    <td><?= htmlspecialchars($row['jabatan']); ?></td>
                                    <td><?= $row['nip'] ?: '-'; ?></td>
                                    <td><?= $row['email'] ?: '-'; ?></td>
                                    <td><?= $row['alamat'] ?: '-'; ?></td>
                                    <td>
                                        <?php if ($row['foto']): ?>
                                            <img src="<?= $row['foto']; ?>" width="60" class="rounded">
                                        <?php else: ?>
                                            <span>-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="edit.php?id=<?= $row['id_aparatur']; ?>"
                                            class="btn btn-warning btn-sm me-1">Edit</a>
                                        <a href="delete.php?id=<?= $row['id_aparatur']; ?>"
                                            class="btn btn-danger btn-sm me-1"
                                            onclick="return confirm('Yakin hapus data ini?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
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