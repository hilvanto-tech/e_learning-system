<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'E-Learning SMP Yapenthom II' ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
    
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-graduation-cap me-2"></i>
                E-Learning SMP Yapenthom II
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $dashboard_url ?>">
                            <i class="fas fa-home me-1"></i>Dashboard
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i>
                            <?= htmlspecialchars($_SESSION['nama']) ?>
                            <span class="badge bg-light text-dark ms-1"><?= ucfirst($_SESSION['role']) ?></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= $profile_url ?>">
                                <i class="fas fa-user-edit me-2"></i>Profil
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="../../logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <?php if ($_SESSION['role'] == 'admin'): ?>
                            <!-- Menu Admin -->
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'dashboard' ? 'active' : '' ?>" href="dashboard.php">
                                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'users' ? 'active' : '' ?>" href="users.php">
                                    <i class="fas fa-users me-2"></i>Manajemen User
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'guru' ? 'active' : '' ?>" href="guru.php">
                                    <i class="fas fa-chalkboard-teacher me-2"></i>Data Guru
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'siswa' ? 'active' : '' ?>" href="siswa.php">
                                    <i class="fas fa-user-graduate me-2"></i>Data Siswa
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'kelas' ? 'active' : '' ?>" href="kelas.php">
                                    <i class="fas fa-door-open me-2"></i>Data Kelas
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'pembagian_kelas' ? 'active' : '' ?>" href="pembagian_kelas.php">
                                    <i class="fas fa-users-cog me-2"></i>Pembagian Kelas
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'mapel' ? 'active' : '' ?>" href="mapel.php">
                                    <i class="fas fa-book me-2"></i>Mata Pelajaran
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'tahun_ajaran' ? 'active' : '' ?>" href="tahun_ajaran.php">
                                    <i class="fas fa-calendar-alt me-2"></i>Tahun Ajaran
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'pengumuman' ? 'active' : '' ?>" href="pengumuman.php">
                                    <i class="fas fa-bullhorn me-2"></i>Pengumuman
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'kalender' ? 'active' : '' ?>" href="kalender.php">
                                    <i class="fas fa-calendar me-2"></i>Kalender Akademik
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'laporan' ? 'active' : '' ?>" href="laporan.php">
                                    <i class="fas fa-chart-bar me-2"></i>Laporan
                                </a>
                            </li>
                            
                        <?php elseif ($_SESSION['role'] == 'guru'): ?>
                            <!-- Menu Guru -->
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'dashboard' ? 'active' : '' ?>" href="dashboard.php">
                                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'materi' ? 'active' : '' ?>" href="materi.php">
                                    <i class="fas fa-file-alt me-2"></i>Materi Ajar
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'tugas' ? 'active' : '' ?>" href="tugas.php">
                                    <i class="fas fa-tasks me-2"></i>Tugas
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'ujian' ? 'active' : '' ?>" href="ujian.php">
                                    <i class="fas fa-clipboard-list me-2"></i>Ujian
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'presensi' ? 'active' : '' ?>" href="presensi.php">
                                    <i class="fas fa-user-check me-2"></i>Presensi Siswa
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'nilai' ? 'active' : '' ?>" href="nilai.php">
                                    <i class="fas fa-star me-2"></i>Penilaian
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'diskusi' ? 'active' : '' ?>" href="diskusi.php">
                                    <i class="fas fa-comments me-2"></i>Forum Diskusi
                                </a>
                            </li>
                            
                        <?php elseif ($_SESSION['role'] == 'siswa'): ?>
                            <!-- Menu Siswa -->
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'dashboard' ? 'active' : '' ?>" href="dashboard.php">
                                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'materi' ? 'active' : '' ?>" href="materi.php">
                                    <i class="fas fa-book-open me-2"></i>Materi Ajar
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'tugas' ? 'active' : '' ?>" href="tugas.php">
                                    <i class="fas fa-tasks me-2"></i>Tugas Saya
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'ujian' ? 'active' : '' ?>" href="ujian.php">
                                    <i class="fas fa-clipboard-list me-2"></i>Ujian Saya
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'presensi' ? 'active' : '' ?>" href="presensi.php">
                                    <i class="fas fa-user-check me-2"></i>Presensi Mandiri
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'nilai' ? 'active' : '' ?>" href="nilai.php">
                                    <i class="fas fa-star me-2"></i>Nilai Saya
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current_page == 'diskusi' ? 'active' : '' ?>" href="diskusi.php">
                                    <i class="fas fa-comments me-2"></i>Forum Diskusi
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2"><?= $page_title ?? 'Dashboard' ?></h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-calendar me-1"></i>
                                <?= date('d M Y') ?>
                            </button>
                        </div>
                    </div>
                </div>
