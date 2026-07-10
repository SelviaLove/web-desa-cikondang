<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Beranda | Desa Cikondang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            color: #333;
        }

        /* Navbar */
        .custom-navbar {
            background: #0e6d2dff;
        }

        /* Dropdown custom style */
        .custom-dropdown {
            margin-top: 10px;
            /* jarak dropdown ke nav */
            border-radius: 10px;
            padding: 10px 0;
        }

        .custom-dropdown .dropdown-item {
            padding: 10px 20px;
            font-size: 14px;
        }

        .custom-dropdown .dropdown-item:hover {
            background-color: #f8f9fa;
            border-radius: 8px;
        }

        /* Panah kecil di atas dropdown */
        .custom-dropdown::before {
            content: "";
            position: absolute;
            top: -10px;
            left: 20px;
            border-width: 0 10px 10px 10px;
            border-style: solid;
            border-color: transparent transparent white transparent;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark custom-navbar sticky-top">
        <div class="container-fluid px-5">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="images/Seal_of_Tasikmalaya_Regency.svg.png" alt="Logo Desa" width="50" class="me-2">
                <div>
                    <div class="fw-bold">Desa Cikondang</div>
                    <small>Kabupaten Tasikmalaya</small>
                </div>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'beranda') ? 'active text-light fw-bold' : '' ?>"
                            href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'profile') ? 'active text-light fw-bold' : '' ?>"
                            href="profile.php">Profil Desa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'pemerintah') ? 'active text-light fw-bold' : '' ?>"
                            href="pemerintahan.php">Pemerintahan</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= ($page == 'statistik') ? 'active text-light fw-bold' : '' ?>"
                            href="statistik.php" id="potensiDropdown" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Statistik
                        </a>
                        <ul class="dropdown-menu custom-dropdown shadow border-0" aria-labelledby="potensiDropdown">
                            <li><a class="dropdown-item" href="pertanian.php">Pertanian</a></li>
                            <li><a class="dropdown-item" href="umkm.php">UMKM</a></li>
                        </ul>
                    </li>


                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'berita') ? 'active text-light fw-bold' : '' ?>"
                            href="berita.php">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= ($page == 'keuangan') ? 'active text-light fw-bold' : '' ?>"
                            href="keuangan.php">Keuangan</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= ($page == 'layanan') ? 'active text-light fw-bold' : '' ?>"
                            href="layanan.php" id="layananDropdown" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Layanan
                        </a>
                        <ul class="dropdown-menu custom-dropdown shadow border-0" aria-labelledby="layananDropdown">
                            <li><a class="dropdown-item" href="layanan_surat.php"> Layanan Surat</a></li>
                            <li><a class="dropdown-item" href="layanan_ktp.php">Layanan KTP</a></li>
                            <li><a class="dropdown-item" href="layanan_kk.php">Layanan KK</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="https://petabencana.desacikondang.id/" target="_blank"
                            rel="noopener noreferrer">
                            Peta Bencana
                        </a>
                    </li>



                </ul>
            </div>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
        </script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const dropdownLinks = document.querySelectorAll(".nav-item.dropdown > a");

            dropdownLinks.forEach(link => {
                let clickedOnce = false;

                link.addEventListener("click", function (e) {
                    if (!clickedOnce) {
                        e.preventDefault(); // cegah langsung pindah
                        clickedOnce = true;

                        // reset lagi setelah 800ms biar ga stuck
                        setTimeout(() => clickedOnce = false, 800);
                    } else {
                        window.location.href = this.getAttribute("href");
                    }
                });
            });
        });
    </script>


</body>

</html>