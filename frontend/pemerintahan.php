<?php include '../backend/database.php';

//ambil data aparatur
$sql = "SELECT * FROM aparatur_desa ORDER BY jabatan ASC";
$result = $conn->query($sql);

// jumlah data per halaman
$limit = 4;

$currentPage = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($currentPage - 1) * $limit;

// ambil total data
$total_result = $conn->query("SELECT COUNT(*) AS total FROM aparatur_desa");
$total_row = $total_result->fetch_assoc();
$total = $total_row['total'];
$total_pages = ceil($total / $limit);

// ambil data sesuai halaman
$sql = "SELECT * FROM aparatur_desa ORDER BY id_aparatur ASC LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemerintahan Desa | Desa Cikondang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../frontend/css/pemerintah.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

</head>

<body>
    <?php $page = "pemerintah"; ?>
    <?php include "page/navbar.php"; ?>

    <!-- Konten -->
    <section class="content container-xxl py-5 ps-5">
        <!-- Struktur Organisasi -->
        <h3 class="text-success text-center fw-bold mb-3">Struktur Organisasi Pemerintah Desa</h3>
        <div class="struktur text-center mb-5">
            <img src="images\WhatsApp Image 2025-09-09 at 1.21.40 PM.jpeg" alt="Struktur Organisasi" class="img-fluid rounded shadow">
        </div>

        <!-- Profil Aparatur -->
        <h3 class="text-success fw-bold mb-5 mt-3">Profil Singkat Aparatur Desa</h3>
        <div class="row g-4">
            <?php
            // reset pointer hasil query untuk loop kedua
            $result->data_seek(0);
            while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        <?php if (!empty($row['foto'])): ?>
                            <img src="../backend/assets/<?= $row['foto']; ?>" class="card-img-top img-fluid mx-auto d-block"
                                style="max-width: 200px; max-height: 250px; object-fit: cover;" alt="<?= $row['nama']; ?>">
                        <?php else: ?>
                            <img src="../backend/assets/default.png" class="card-img-top img-fluid mx-auto d-block"
                                style="max-width: 200px; max-height: 250px; object-fit: cover;" alt="Default">
                        <?php endif; ?>
                        <div class="card-body text-center">
                            <h5 class="card-title"><?= htmlspecialchars($row['nama']); ?></h5>
                            <p class="card-text" style="margin-bottom:6px; line-height:1.4;">
                                <strong><?= htmlspecialchars($row['jabatan']); ?></strong></p>
                            <p class="card-text small" style="margin-bottom:6px; line-height:1.4;">NIP:
                                <?= $row['nip'] ?: '-'; ?></p>
                            <p class="card-text small"><?= $row['alamat'] ?: 'Alamat belum tersedia'; ?></p>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- Navigasi Pagination -->
        <nav aria-label="Page navigation example">
            <ul class="pagination justify-content-center mt-4">
                <!-- Tombol Prev -->
                <li class="page-item <?= ($currentPage <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $currentPage - 1; ?>" tabindex="-1">Previous</a>
                </li>

                <!-- Nomor halaman -->
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <li class="page-item <?= ($i == $currentPage) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
                    </li>
                <?php endfor; ?>

                <!-- Tombol Next -->
                <li class="page-item <?= ($currentPage >= $total_pages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $currentPage + 1; ?>">Next</a>
                </li>
            </ul>
        </nav>

        <!-- Jadwal Pelayanan -->
        <h3 class="text-success fw-bold mb-3">Jadwal Pelayanan Kantor Desa</h3>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-success">
                    <tr>
                        <th>Hari</th>
                        <th>Jam Pelayanan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Senin - Jumat</td>
                        <td>08.00 - 15.00 WIB</td>
                    </tr>
                    <tr>
                        <td>Sabtu</td>
                        <td>08.00 - 12.00 WIB</td>
                    </tr>
                    <tr>
                        <td>Minggu / Hari Libur</td>
                        <td>Tutup</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Footer -->
    <?php include '../frontend/page/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
<?php $conn->close(); ?>