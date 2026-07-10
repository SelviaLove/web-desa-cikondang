<?php include '../backend/database.php';

// ambil data fasilitas
$sql = "SELECT * FROM fasilitas_desa ORDER BY id_fasilitas ASC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Statistik & Potensi Desa | Desa Cikondang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="../frontend/css/index.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <!-- Navbar -->
    <?php $page = "statistik"; ?>
    <?php include "page/navbar.php"; ?>

    <!-- Hero -->
    <header class=" d-flex align-items-center">
        <div class="container text-center mt-4">
            <h1 class=" text-success fw-bold">Statistik & Potensi Desa</h1>
            <p class="lead">Informasi lengkap potensi pertanian, peternakan, UMKM, wisata, SDA, dan BUMDes</p>
        </div>
    </header>

    <!-- Konten -->
    <div class="container-fluid py-5 ps-5">

        <!-- Demografi -->
        <div class="content container-fluid">
            <h2 class="text-success fw-bold mb-4">Statistik Demografi Desa</h2>

            <div class="mb-4 text-end">
                <label for="filterDesa" class="me-2 fw-bold">Pilih Desa:</label>
                <select id="filterDesa" class="form-select d-inline-block w-auto">
                    <option value="0">Semua Desa</option>
                    <?php
                    // ambil daftar dusun dari database
                    $sql_dusun = "SELECT id, dusun FROM statistik_dusun ORDER BY dusun ASC";
                    $result_dusun = mysqli_query($conn, $sql_dusun);

                    while ($row = mysqli_fetch_assoc($result_dusun)) {
                        echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['dusun']) . '</option>';
                    }
                    ?>
                </select>
            </div>



            <div class="row">
                <!-- Perbandingan Gender -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-primary text-white">Berdasarkan Jenis Kelamin</div>
                        <div class="card-body">
                            <?php include 'coba.php' ?>
                        </div>
                    </div>
                </div>

                <!-- Berdasarkan Usia -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-warning text-dark">Berdasarkan Usia</div>
                        <div class="card-body">
                            <canvas id="usiaChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Berdasarkan Pekerjaan -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-info text-dark">Berdasarkan Pekerjaan</div>
                        <div class="card-body">
                            <canvas id="chartPekerjaan"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Berdasarkan Pendidikan -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-success text-white">Berdasarkan Pendidikan</div>
                        <div class="card-body">
                            <canvas id="chartPendidikan"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Berdasarkan Agama -->
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-danger text-white">Agama</div>
                        <div class="card-body">
                            <canvas id="chartAgama"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Fasilitas Desa -->
        <div class="content container-fluid">
            <h2 class="mt-5 text-success text-center fw-bold">Fasilitas Desa</h2>
            <div class="row">
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm h-100 border-0 rounded-3">
                                <div class="card-body text-center">
                                    <?php if (!empty($row['foto'])): ?>
                                        <!-- Jika ada foto -->
                                        <img src="../backend/assets/images/<?= $row['foto']; ?>"
                                            alt="<?= htmlspecialchars($row['nama_fasilitas']); ?>"
                                            class="img-fluid w-100 object-fit-cover rounded mb-3" style="height:180px;">
                                    <?php elseif (!empty($row['icon'])): ?>
                                        <!-- Jika pakai icon bootstrap -->
                                        <i class="<?= $row['icon']; ?> text-success fs-1 mb-3"></i>
                                    <?php else: ?>
                                        <!-- Placeholder default -->
                                        <i class="bi bi-image text-secondary fs-1 mb-3"></i>
                                    <?php endif; ?>

                                    <h5 class="card-title"><?= htmlspecialchars($row['nama_fasilitas']); ?></h5>
                                    <p class="text-muted small"><?= htmlspecialchars($row['deskripsi']); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-center text-muted">Belum ada data fasilitas desa.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>


    <!-- Footer -->
    <?php include "page/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>



        // fungsi mengambil usia
        fetch('../backend/get_usia.php')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Jaringan tidak merespons dengan baik');
                }
                return response.json();
            })
            .then(data => {
                const ctx = document.getElementById('usiaChart').getContext('2d');

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: 'Jumlah Penduduk',
                            data: data.jumlah,
                            backgroundColor: [
                                'rgba(255, 99, 132, 0.6)',
                                'rgba(54, 162, 235, 0.6)',
                                'rgba(255, 206, 86, 0.6)',
                                'rgba(75, 192, 192, 0.6)',
                                'rgba(153, 102, 255, 0.6)',
                                'rgba(255, 159, 64, 0.6)'
                            ],
                            borderColor: [
                                'rgba(255, 99, 132, 1)',
                                'rgba(54, 162, 235, 1)',
                                'rgba(255, 206, 86, 1)',
                                'rgba(75, 192, 192, 1)',
                                'rgba(153, 102, 255, 1)',
                                'rgba(255, 159, 64, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true,
                                suggestedMax: Math.max(...data.jumlah) + 20, // naikkan sedikit dari nilai max
                                title: {
                                    display: true,
                                    text: 'Jumlah Penduduk'
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Kelompok Usia'
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                enabled: true
                            }
                        }
                    }

                });
            })
            .catch(error => console.error('Ada masalah dengan pengambilan data:', error));


        let chartPendidikan, chartPekerjaan, chartAgama;

        function loadStatistik(idDesa = 0) {
            fetch('../backend/get_statistik.php?id=' + idDesa)
                .then(response => response.json())
                .then(data => {
                    // Hapus chart lama biar tidak dobel
                    if (chartPendidikan) chartPendidikan.destroy();
                    if (chartPekerjaan) chartPekerjaan.destroy();
                    if (chartAgama) chartAgama.destroy();

                    // Pendidikan
                    chartPendidikan = new Chart(document.getElementById('chartPendidikan'), {
                        type: 'bar',
                        data: {
                            labels: data.pendidikan.labels,
                            datasets: [{
                                label: 'Jumlah',
                                data: data.pendidikan.jumlah,
                                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                                borderColor: 'rgba(54, 162, 235, 1)',
                                borderWidth: 1
                            }]
                        }
                    });

                    // Pekerjaan
                    chartPekerjaan = new Chart(document.getElementById('chartPekerjaan'), {
                        type: 'pie',
                        data: {
                            labels: data.pekerjaan.labels,
                            datasets: [{
                                data: data.pekerjaan.jumlah,
                                backgroundColor: [
                                    'rgba(255, 99, 132, 0.6)',
                                    'rgba(54, 162, 235, 0.6)',
                                    'rgba(255, 206, 86, 0.6)',
                                    'rgba(75, 192, 192, 0.6)'
                                ]
                            }]
                        }
                    });

                    // Agama
                    chartAgama = new Chart(document.getElementById('chartAgama'), {
                        type: 'doughnut',
                        data: {
                            labels: data.agama.labels,
                            datasets: [{
                                data: data.agama.jumlah,
                                backgroundColor: [
                                    'rgba(54, 162, 235, 0.6)',
                                    'rgba(255, 99, 132, 0.6)',
                                    'rgba(255, 206, 86, 0.6)',
                                    'rgba(75, 192, 192, 0.6)'
                                ]
                            }]
                        }
                    });
                });
        }

        // load default (semua desa)
        loadStatistik();

        // event listener dropdown
        document.getElementById('filterDesa').addEventListener('change', function () {
            loadStatistik(this.value);
        });

    </script>
</body>

</html>
<?php $conn->close(); ?>