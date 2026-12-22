<?php
$uri = service('request')->getUri();
$seg = $uri->getSegment(1); // menu yang sedang aktif
$isTransaksiCreate = $seg === 'transaksi' && $uri->getSegment(2) === 'create';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $title ?? 'Sistem Informasi Toko' ?></title>

    <!-- Bootstrap CSS dan Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --warm:#FFF9F5; --side:#F7E9E5; --rose:#B77B8B; --rose-dark:#805765; --line:#EEDDE0; --heading:#59464D; --muted:#947D84; --sage:#8EAA91; --peach:#E9B477; --danger:#D98282; }
        body { background:var(--warm)!important; color:var(--heading); }
        h1,h2,h3,h4,h5,h6 { color:var(--heading); }
        .sidebar { background:var(--side)!important; border-color:var(--line)!important; }
        .topbar { background:#FFFFFF!important; border-color:var(--line)!important; }
        .card,.list-group-item,.table-light { background:#FFFFFF; border-color:var(--line); --bs-table-bg:#FFFFFF; --bs-table-color:var(--heading); --bs-table-border-color:var(--line); }
        .text-muted { color:var(--muted)!important; }
        .text-primary { color:var(--rose-dark)!important; }
        .nav-pills .nav-link { color:var(--heading); }
        .nav-pills .nav-link:hover { background:#FFFFFF; color:var(--rose-dark); }
        .nav-pills .nav-link.active { background:var(--rose)!important; color:#FFFFFF!important; }
        .btn-primary,.bg-primary { background:var(--rose)!important; border-color:var(--rose)!important; }
        .btn-primary:hover { background:var(--rose-dark)!important; border-color:var(--rose-dark)!important; }
        .btn-success,.bg-success,.text-bg-success { background:var(--sage)!important; border-color:var(--sage)!important; color:#344A37!important; }
        .btn-warning,.bg-warning { background:var(--peach)!important; border-color:var(--peach)!important; color:var(--heading)!important; }
        .btn-danger,.bg-danger,.text-bg-danger { background:var(--danger)!important; border-color:var(--danger)!important; color:var(--heading)!important; }
        .btn-outline-warning { color:#9B6B37; border-color:var(--peach); }
        .btn-outline-danger { color:var(--danger); border-color:var(--danger); }
        .table-dark { --bs-table-bg:var(--rose); --bs-table-color:#FFFFFF; --bs-table-border-color:var(--rose); }
        .bg-primary-subtle { background:#F4E5E9!important; }
        .input-group-text { background:var(--side); border-color:var(--line); color:var(--heading); }
        .form-control:focus,.form-select:focus { border-color:var(--rose); }
        .alert-success { background:#EDF3ED; border-color:#D7E3D8; color:#536C56; } .alert-warning { background:#FBF1E5; border-color:#F0DEC5; color:#8A633A; } .alert-danger { background:#FBECEC; border-color:#EFD2D2; color:#8E5555; }
    </style>
</head>
<body>

    <div class="container-fluid p-0">
        <div class="row g-0 min-vh-100">
            <aside class="sidebar col-12 col-md-3 col-lg-2 p-3 p-lg-4 d-flex flex-column">
                <a href="/" class="d-flex align-items-center gap-2 text-decoration-none mb-5">
                    <span class="bg-white text-primary rounded-circle p-2"><i class="bi bi-shop fs-4"></i></span>
                    <span class="lh-sm"><strong class="d-block text-dark">MielleShop</strong><small class="text-muted">Store management</small></span>
                </a>
                <small class="text-uppercase text-muted px-3 mb-2">Menu utama</small>
                <ul class="nav nav-pills flex-column gap-2">
                    <li class="nav-item">
                        <a class="nav-link rounded-4 px-3 py-2 <?= $seg == '' ? 'active' : '' ?>" href="/">
                            <i class="bi bi-grid-1x2 me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rounded-4 px-3 py-2 <?= $seg == 'produk' ? 'active' : '' ?>" href="/produk">
                            <i class="bi bi-box-seam me-2"></i>Produk
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rounded-4 px-3 py-2 <?= $seg == 'transaksi' ? 'active' : '' ?>" href="/transaksi">
                            <i class="bi bi-bag-check me-2"></i>Transaksi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link rounded-4 px-3 py-2 <?= $seg == 'laporan' ? 'active' : '' ?>" href="/laporan">
                            <i class="bi bi-clipboard-data me-2"></i>Laporan
                        </a>
                    </li>
                </ul>
            </aside>

            <div class="col-12 col-md-9 col-lg-10 d-flex flex-column">
                <header class="topbar border-bottom px-3 px-lg-4 py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-uppercase text-muted">MielleShop / workspace</small>
                        <h1 class="h5 mb-0 mt-1"><?= $title ?? 'Dashboard' ?></h1>
                    </div>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                        <i class="bi bi-calendar3 me-1"></i><?= date('d M Y') ?>
                    </span>
                </header>
                <main class="page-content container-fluid flex-grow-1 p-3 p-lg-4">
                    <?= $this->renderSection('content') ?>
                </main>
                <footer class="px-4 pb-3 small text-muted">MielleShop <span class="mx-1">·</span> Kelola toko dengan rapi</footer>
            </div>
        </div>
    </div>

    <!-- jQuery CDN & Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script Global jQuery -->
    <script>
        $(document).ready(function() {
            <?php if (! $isTransaksiCreate) : ?>
            $('.page-content').hide().fadeIn(500);
            <?php endif; ?>

            $('.alert[data-auto-dismiss]').each(function() {
                var alert = $(this);

                setTimeout(function() {
                    alert.stop(true, true).fadeTo(500, 0).slideUp(300, function() {
                        alert.remove();
                    });
                }, 3000);
            });
        });
    </script>

    <?= $this->renderSection('scripts') ?>

</body>
</html>