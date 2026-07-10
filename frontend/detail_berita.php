<?php
include '../backend/database.php';

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    die("Berita tidak ditemukan!");
}
$id = intval($_GET['id']);

// Query data berita berdasarkan ID
$sql = "SELECT * FROM berita WHERE id = $id LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Berita tidak ditemukan!");
}

$berita = $result->fetch_assoc();

// Query data berita berdasarkan ID
$sql = "SELECT * FROM berita WHERE id = $id LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Berita tidak ditemukan!");
}

$berita = $result->fetch_assoc();

// 🔹 Query berita terbaru (5 berita terakhir, kecuali yang sedang dibuka)
$sql_latest = "SELECT * FROM berita WHERE id != $id ORDER BY tanggal DESC LIMIT 5";
$result_latest = $conn->query($sql_latest);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($berita['judul']); ?> | Desa Cikondang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- Navbar -->
    <?php $page = "berita"; ?>
    <?php include "page/navbar.php"; ?>

    <div class="container my-5">
        <div class="row g-4">

            <!-- Konten Utama -->
            <div class="col-lg-8">
                <div class="mb-3 text-muted text-uppercase small">Berita</div>
                <h2 class="fw-bold mb-2"><?= htmlspecialchars($berita['judul']); ?></h2>
                <p class="text-muted mb-4">
                    Posted on <?= date("d F Y", strtotime($berita['tanggal'])); ?>
                    by <?= htmlspecialchars($berita['penulis']); ?>
                </p>

                <?php if (!empty($berita['gambar'])): ?>
                    <img src="../backend/assets/images/<?= htmlspecialchars($berita['gambar']); ?>"
                        class="img-fluid rounded mb-4" style="max-height: 450px; object-fit: cover; width: 100%;">
                <?php endif; ?>

                <p class="card-text" style="white-space: pre-line;"><?= nl2br(htmlspecialchars($berita['isi'])); ?></p>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <h5 class="fw-bold mb-3">Terbaru</h5>
                <?php while ($row = $result_latest->fetch_assoc()): ?>
                    <a href="detail_berita.php?id=<?= $row['id']; ?>"
                        class="d-flex align-items-center mb-3 text-decoration-none text-dark">

                        <!-- Thumbnail -->
                        <?php if (!empty($row['gambar'])): ?>
                            <img src="../backend/assets/images/<?= htmlspecialchars($row['gambar']); ?>" class="me-2 rounded"
                                style="width:60px; height:60px; object-fit:cover;">
                        <?php else: ?>
                            <img src="../backend/assets/images/default.png" class="me-2 rounded"
                                style="width:60px; height:60px; object-fit:cover;">
                        <?php endif; ?>

                        <!-- Judul + Tanggal -->
                        <div>
                            <div class="fw-semibold small mb-1"><?= htmlspecialchars($row['judul']); ?></div>
                            <div class="text-muted small"><?= date("d M Y", strtotime($row['tanggal'])); ?></div>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>

        </div>
    </div>

    <!-- Footer -->
    <?php include "page/footer.php"; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>