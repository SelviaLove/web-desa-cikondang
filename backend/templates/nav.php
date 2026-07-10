<html lang="en">
<head>
    <style>
        body {
            background: #f8f9fa;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            width: 250px;
            background: linear-gradient(180deg, #1c9b60ff, #146c43);
            position: fixed;
            top: 0;
            left: 0;
            transition: all 0.3s;
            color: white;
            padding-top: 60px;
        }

        .sidebar .nav-link {
            color: white;
        }

        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 6px;
        }
    

    </style>
</head>

<body>
    <!-- navbar -->
    <nav class="navbar navbar-dark bg-success fixed-top">
        <div class="container-fluid">
            <button class="btn btn-outline-light" id="toggleSidebar">
                <i class="fa-solid fa-bars"></i>
            </button>
            <span class="navbar-brand ms-2">Admin Website Desa</span>
            <a href="../logout.php" class="btn btn-outline-light btn-sm">Logout</a>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <ul class="nav flex-column px-2">
            <li class="nav-item">
                <a href="../admin/admin_dashboard.php" class="nav-link active">
                    <i class="fa-solid fa-gauge"></i> Dashboard
                </a>
            </li>

            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
                        href="#ProfileMenu" role="button" aria-expanded="false" aria-controls="ProfileMenu">
                        <span><i class="fa-solid fa-user-group"></i> Profil Desa</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </a>
                    <div class="collapse ps-3" id="ProfileMenu">
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="../profile/kelola.php"
                                        class="nav-link">Visi Misi</a></li>
                            </ul>
                     </div>
                    <div class="collapse ps-3" id="ProfileMenu">
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="../sejarah/r_sejarah.php"
                                        class="nav-link">Sejarah</a></li>
                            </ul>
                     </div>
                </li>
            </ul>
                
            <li class="nav-item">
                <a href="../aparatur/index.php" class="nav-link">
                    <i class="fa-solid fa-users-gear"></i>
                    Aparatur</a>
                </li>

            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
                        href="#pendudukMenu" role="button" aria-expanded="false" aria-controls="pendudukMenu">
                        <span><i class="fa-solid fa-people-group"></i> Kependudukan</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </a>
                    <div class="collapse ps-3" id="pendudukMenu">
                            <ul class="nav flex-column">
                                <li class="nav-item"><a href="../penduduk/index.php"
                                        class="nav-link">Data Penduduk</a></li>
                            </ul>
                     </div>
                </li>
            </ul> 
            
            <li class="nav-item">
                <a href="../keuangan/index.php" class="nav-link">
                    <i class="fa-solid fa-wallet"></i> Keuangan
                </a>
            </li>
            

            <li class="nav-item">
                <a href="../berita/list_berita.php" class="nav-link">
                    <i class="fa-solid fa-newspaper"></i> Berita Desa
                </a>
            </li>


            <li class="nav-item">
                <a href="../galeri/tampil.php" class="nav-link">
                    <i class="fa-solid fa-images"></i>
                    Galeri</a>
                </li>

            <li class="nav-item">
                <a href="../fasilitas/r_fasilitas.php" class="nav-link">
                    <i class="fa-solid fa-building-columns"></i></i>
                    Fasilitas Desa</a>
                </li>

             <li class="nav-item">
                <a href="../user/r_user.php" class="nav-link">
                    <i class="fa-solid fa-circle-user"></i>
                    Kelola Admin</a>
                </li> 

            <ul class="nav flex-column">
                <!-- Menu Statistik dengan Dropdown -->
                <li class="nav-item">
                    <a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse"
                        href="#statistikMenu" role="button" aria-expanded="false" aria-controls="statistikMenu">
                        <span><i class="fa-solid fa-sun-plant-wilt"></i> Potensi Desa</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </a>
                    <div class="collapse ps-3" id="statistikMenu">
                        <ul class="nav flex-column">
                            <li class="nav-item"><a href="../potensi_desa/index.php"
                                    class="nav-link">Pertanian</a></li>
                            <li class="nav-item"><a href="../umkm/index.php"
                                    class="nav-link">UMKM</a></li>
                        </ul>
                    </div>
                </li>
            </ul>

            <li class="nav-item">
                <a href="../statistik/r_statistik.php" class="nav-link">
                    <i class="fa-solid fa-chart-simple"></i>
                    Statistik</a>
                </li> 

        </ul>
    </div>

<script>
  const toggleBtn = document.getElementById('toggleSidebar');
  const sidebar = document.getElementById('sidebar');
  toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('sidebar-hidden');
  });
</script>
</body>
</html>