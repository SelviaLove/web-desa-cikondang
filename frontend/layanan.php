<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Publik - Desa Cikondang</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>

    <!-- Navbar -->
    <?php $page = "layanan"; ?>
    <?php include "page/navbar.php"; ?>

    <div class="container-xxl py-5 px-5">
        <section>
            <div class="container-xxl px-5">
                <h2 class="text-success fw-bold text-center mb-3">Layanan Publik Desa Cikondang</h2>
                <p class="text-muted text-center mb-5">Informasi dan prosedur untuk berbagai layanan administrasi desa.</p>

                <div class="row g-4">
                    <!-- contoh card masih statis, nanti bisa dibuat dinamis juga -->
                    <div class="col-md-4">
                        <a href="layanan_surat.php" class="text-decoration-none text-dark">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="bi bi-envelope-paper text-success" style="font-size:40px;"></i>
                                    </div>
                                    <h5 class="fw-bold">Layanan Surat Menyurat</h5>
                                    <p class="text-muted small">Panduan pembuatan surat keterangan di kantor desa.</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Card 2 -->
                    <div class="col-md-4">
                        <a href="layanan_ktp.php" class="text-decoration-none text-dark">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="bi bi-person-vcard text-success" style="font-size:40px;"></i>
                                    </div>
                                    <h5 class="fw-bold">Layanan KTP</h5>
                                    <p class="text-muted small">Informasi pembuatan dan perpanjangan KTP.</p>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- Card 3 -->
                    <div class="col-md-4">
                        <a href="layanan_kk.php" class="text-decoration-none text-dark">
                            <div class="card h-100 shadow-sm border-0">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="bi bi-people text-success" style="font-size:40px;"></i>
                                    </div>
                                    <h5 class="fw-bold">Layanan Kartu Keluarga</h5>
                                    <p class="text-muted small">Prosedur pembuatan dan pembaruan KK.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <?php include "page/footer.php"; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
