<?php include '../backend/database.php';

// Ambil visi
$sqlVisi = "SELECT isi FROM visi_misi WHERE type='visi' LIMIT 1";
$resultVisi = $conn->query($sqlVisi);
$visi = $resultVisi->fetch_assoc();

// Ambil misi
$sqlMisi = "SELECT isi FROM visi_misi WHERE type='misi'";
$resultMisi = $conn->query($sqlMisi);

// Ambil data sejarah desa (misalnya ambil 1 data terbaru)
$sql = "SELECT * FROM sejarah_desa ORDER BY id DESC LIMIT 1";
$result = mysqli_query($conn, $sql);
$sejarah = mysqli_fetch_assoc($result);

// Ambil 3 foto terbaru dari galeri
$sql = $conn->query("SELECT * FROM galeri ORDER BY id DESC LIMIT 3");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Profil Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../frontend/css/profile.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

    <!-- Navbar -->
    <?php $page = "profile"; ?>
    <?php include "page/navbar.php"; ?>


    <section>
    <div id="carouselExample" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-inner">
            <?php 
            $isActive = true;
            while ($row = $sql->fetch_assoc()): 
            ?>
                <div class="carousel-item <?= $isActive ? 'active' : '' ?>">
                    <img src="../backend/galeri/uploads/<?= $row['foto'] ?>" 
                         class="d-block w-100 object-fit-cover"
                         style="height: 650px; object-position: bottom;" 
                         alt="<?= $row['judul'] ?>">
                    <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded">
                        <h5><?= $row['judul'] ?></h5>
                    </div>
                </div>
            <?php 
            $isActive = false;
            endwhile; 
            ?>
        </div>

        <!-- Tombol kontrol -->
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    </section>

    <!-- Visi Misi Desa -->
    <section class="py-5">
        <div class="container-fluid">
            <h2 class="text-success fw-bold text-center mb-5">Visi & Misi Desa</h2>
            <div class="row g-4">

                <!-- Card Visi -->
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <i class="bi bi-lightbulb-fill text-success" style="font-size: 3rem;"></i>
                            </div>
                            <h4 class="fw-bold card-title mb-3">Visi</h4>
                            <p class="card-text">
                                <?= $visi['isi']; ?>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Card Misi -->
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <div class="mb-3 text-center">
                                <i class="bi bi-flag-fill text-primary" style="font-size: 3rem;"></i>
                            </div>
                            <h4 class="card-title text-center mb-3 fw-bold">Misi</h4>
                            <ul class="list-unstyled ms-3">
                                <?php while ($row = $resultMisi->fetch_assoc()): ?>
                                    <li>✅ <?= $row['isi']; ?></li>
                                <?php endwhile; ?>
                            </ul>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </section>

    <section class="sejarah-section py-5">
    <div class="content container-fluid">
        <h2 class="text-success fw-bold text-center mb-4">Sejarah Desa</h2>
        <div class="row align-items-center g-4">

            <!-- Kiri: Foto Desa -->
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <?php if (!empty($sejarah['gambar'])): ?>
                        <img src="../backend/uploads/<?php echo $sejarah['gambar']; ?>" 
                             alt="Foto Sejarah Desa" 
                             class="img-fluid rounded">
                    <?php else: ?>
                        <img src="images/default-desa.jpg" 
                             alt="Foto Desa Default" 
                             class="img-fluid rounded">
                    <?php endif; ?>
                </div>
            </div>

            <!-- Kanan: Penjelasan Sejarah -->
            <div class="col-md-6">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">
                            <?php echo htmlspecialchars($sejarah['judul'] ?? 'Sejarah Desa'); ?>
                        </h5>
                        <p>
                            <?php echo nl2br(htmlspecialchars($sejarah['deskripsi'] ?? 'Belum ada data sejarah desa.')); ?>
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

    <!-- Letak Geografis -->
    <section class="geografis-section">
        <div class=" content container-fluid">
            <h2 class="text-success fw-bold text-center mt-4 mb-4">Letak Geografis & Peta</h2>
            <p class="card-text">
                Secara geografis, <b>Desa Cikondang</b> terletak di timur Kabupaten Tasikmalaya,
                di daerah pegunungan dengan suhu rata-rata <b>25°C</b> dan luas wilayah
                <b>629,200 Km²</b>.
            </p>

            <div class="row g-4 align-items-stretch">
                <!-- Card Kiri: Penjelasan -->
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <h5 class="card-title fw-bold mb-3">Batas-batas Desa</h5>

                            <div class="row text-center mt-3">
                                <div class="col-6">
                                    <div class="text-success batas-item north">Utara <br><span>Desa Batusumur Kec.
                                            Manonjaya</span></div>
                                </div>
                                <div class="col-6">
                                    <div class="text-success batas-item south">Selatan <br><span>Desa Pasirmukti
                                            Kec.
                                            Cineam</span></div>
                                </div>
                                <div class="col-6 mt-3">
                                    <div class="text-success batas-item west">Barat <br><span>Desa Malatisuka Kec.
                                            Gunungtanjung</span></div>
                                </div>
                                <div class="col-6 mt-3">
                                    <div class="text-success batas-item east">Timur <br><span>Desa Cijulang Kec.
                                            Cineam</span>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <p><b>Jumlah Penduduk:</b> 1.890 Jiwa</p>
                        </div>
                    </div>
                </div>

                <!-- Card Kanan: Peta -->
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <div class="map-frame">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31650.52552947825!2d108.2990019421332!3d-7.430274918283257!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e65f5d6816ab14f%3A0x1f4701d8638dd1fc!2sCikondang%2C%20Kec.%20Cineam%2C%20Kabupaten%20Tasikmalaya%2C%20Jawa%20Barat!5e0!3m2!1sid!2sid!4v1756295274144!5m2!1sid!2sid"
                                    width="100%" height="350" style="border:0;" allowfullscreen=""
                                    loading="lazy"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Prestasi Desa -->
    <div class="content container-fluid mb-5">
        <h2 class="mt-4 text-success text-center fw-bold">Prestasi Desa</h2>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-lg rounded-4 p-4 text-center">
                    <div class="card-body">
                        <i class="bi bi-trophy-fill text-warning fs-1 mb-3"></i>
                        <h5 class="card-title fw-bold text-success">Penghargaan Desa Mandiri 2023</h5>
                        <p class="card-text text-muted">
                            Desa Cikondang berhasil meraih <strong>penghargaan Desa Mandiri 2023</strong>
                            dan
                            menjadi
                            <strong>juara lomba desa tingkat Kabupaten</strong>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Footer -->
    <?php include '../frontend/page/footer.php'; ?>

    <!-- Script Chart.js -->
    <script>
        // ===== DATA DUMMY (nanti bisa ambil dari database) =====
        const dataJumlah = [1200, 1300, 500, 1500, 300];
        const dataGender = [1200, 1300];
        const dataUsia = [500, 800, 900, 700, 300];
        const dataPekerjaan = [600, 400, 300, 500, 700, 200];
        const dataPendidikan = [300, 600, 700, 400, 200];

        // ===== Chart Jumlah Penduduk =====
        new Chart(document.getElementById("chartJumlah"), {
            type: "bar",
            data: {
                labels: ["Laki-laki", "Perempuan", "Anak-anak", "Dewasa", "Lansia"],
                datasets: [{
                    label: "Jumlah",
                    data: dataJumlah,
                    backgroundColor: ["#00695c", "#00897b", "#29b6f6", "#fbc02d", "#d32f2f"]
                }]
            }
        });

        // ===== Chart Gender =====
        new Chart(document.getElementById("chartGender"), {
            type: "pie",
            data: {
                labels: ["Laki-laki", "Perempuan"],
                datasets: [{
                    data: dataGender,
                    backgroundColor: ["#1565c0", "#e91e63"]
                }]
            }
        });

        // ===== Chart Usia =====
        new Chart(document.getElementById("chartUsia"), {
            type: "bar",
            data: {
                labels: ["Balita", "Anak-anak", "Remaja", "Dewasa", "Lansia"],
                datasets: [{
                    label: "Jumlah",
                    data: dataUsia,
                    backgroundColor: "#ff9800"
                }]
            }
        });

        // ===== Chart Pekerjaan =====
        new Chart(document.getElementById("chartPekerjaan"), {
            type: "bar",
            data: {
                labels: ["Petani", "Pedagang", "PNS", "Wiraswasta", "Pelajar", "Lainnya"],
                datasets: [{
                    label: "Jumlah",
                    data: dataPekerjaan,
                    backgroundColor: "#00acc1"
                }]
            }
        });

        // ===== Chart Pendidikan =====
        new Chart(document.getElementById("chartPendidikan"), {
            type: "doughnut",
            data: {
                labels: ["SD", "SMP", "SMA", "Diploma", "Sarjana"],
                datasets: [{
                    data: dataPendidikan,
                    backgroundColor: ["#43a047", "#1e88e5", "#fdd835", "#fb8c00", "#8e24aa"]
                }]
            }
        });
    </script>

</body>

</html>