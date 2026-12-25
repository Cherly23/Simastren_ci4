<?php
$uri = service('uri');
$seg1 = $uri->getSegment(1) ?? '';
$role = session('role') ?? '';
$isAdmin = strtolower($role) === 'admin';
$username = session('username') ?? 'User';
$userId = session('user_id') ?? 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/img/favicon.svg') ?>">
    <title><?= esc($title ?? 'SIMASTREN - Pondok Pesantren Al Huda Bonggah') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css?v=' . (filemtime(FCPATH . 'assets/css/style.css') ?: 1)) ?>" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark navbar-expand-lg fixed-top" style="background:#264653">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= base_url('/') ?>">
            <i class="bi bi-book-half"></i>
            <span>SIMASTREN</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-1 py-1" href="#" role="button" data-bs-toggle="dropdown" style="font-size:0.85rem">
                        <i class="bi bi-person-circle"></i>
                        <?= esc($username) ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" style="font-size:0.85rem;min-width:160px">
                        <li><a class="dropdown-item py-1" href="<?= base_url('user/' . $userId . '/edit') ?>"><i class="bi bi-gear me-2"></i>Profil</a></li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li><a class="dropdown-item py-1 text-danger" href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="d-flex">
    <nav id="sidebar" class="sidebar">
        <div class="sidebar-inner">
            <div class="sidebar-header px-3 py-2">
                <small class="text-uppercase fw-semibold" style="color:#fff;font-size:0.7rem;letter-spacing:0.05em">Menu</small>
            </div>
            <ul class="nav flex-column py-1">
                <li class="nav-item">
                    <a class="nav-link <?= ($seg1 === '' || $seg1 === 'dashboard') ? 'active' : '' ?>" href="<?= base_url('/') ?>">
                        <i class="bi bi-speedometer2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($seg1 === 'ustadz') ? 'active' : '' ?>" href="<?= base_url('ustadz') ?>">
                        <i class="bi bi-person-badge"></i>Ustadz
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($seg1 === 'pengurus') ? 'active' : '' ?>" href="<?= base_url('pengurus') ?>">
                        <i class="bi bi-clipboard-check"></i>Pengurus
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($seg1 === 'kelas') ? 'active' : '' ?>" href="<?= base_url('kelas') ?>">
                        <i class="bi bi-door-open"></i>Kelas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($seg1 === 'santri') ? 'active' : '' ?>" href="<?= base_url('santri') ?>">
                        <i class="bi bi-people"></i>Santri
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($seg1 === 'kitab') ? 'active' : '' ?>" href="<?= base_url('kitab') ?>">
                        <i class="bi bi-journal-text"></i>Kitab
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($seg1 === 'jadwal') ? 'active' : '' ?>" href="<?= base_url('jadwal') ?>">
                        <i class="bi bi-calendar3"></i>Jadwal
                    </a>
                </li>
                <?php if ($isAdmin): ?>
                <li class="nav-item">
                    <a class="nav-link <?= ($seg1 === 'user') ? 'active' : '' ?>" href="<?= base_url('user') ?>">
                        <i class="bi bi-person-gear"></i>User
                    </a>
                </li>
                <?php endif; ?>
                <li class="nav-item">
                    <a class="nav-link <?= ($seg1 === 'log') ? 'active' : '' ?>" href="<?= base_url('log/login') ?>">
                        <i class="bi bi-clock-history"></i>Log
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($seg1 === 'laporan') ? 'active' : '' ?>" href="<?= base_url('laporan') ?>">
                        <i class="bi bi-filetype-pdf"></i>Laporan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($seg1 === 'tentang') ? 'active' : '' ?>" href="<?= base_url('tentang') ?>">
                        <i class="bi bi-info-circle"></i>Tentang
                    </a>
                </li>
            </ul>
        </div>
    </nav>
    <main class="main-content flex-grow-1">
        <div class="container-fluid py-3 px-4">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-custom alert-dismissible fade show">
                    <?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-custom alert-dismissible fade show">
                    <?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </main>
</div>

<footer class="border-top py-2 mt-auto" style="background:#fff">
    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">&copy; <?= date('Y') ?> SIMASTREN</small>
            <small class="text-muted">v1.0</small>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="<?= base_url('assets/js/script.js?v=' . (filemtime(FCPATH . 'assets/js/script.js') ?: 1)) ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
