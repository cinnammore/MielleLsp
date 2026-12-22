<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="row g-4 align-items-stretch">
    <div class="col-xl-8">
        <section class="card bg-primary text-white h-100 rounded-4 border-0 shadow-sm overflow-hidden">
            <div class="card-body p-4 p-xl-5 d-flex flex-column">
                <span class="badge rounded-pill bg-white text-primary align-self-start px-3 py-2">Dashboard / MielleShop</span>
                <h1 class="text-white mt-4 mb-2">Selamat datang di MielleShop.</h1>
                <p class="mb-4">Kelola produk, pantau stok, dan catat penjualan hari ini dengan mudah.</p>
                <div class="d-flex flex-wrap gap-2 mt-auto">
                    <a href="/transaksi/create" class="btn btn-light rounded-pill px-4">
                        <i class="bi bi-cart-plus me-1"></i>Mulai transaksi
                    </a>
                    <a href="/produk/create" class="btn btn-outline-light rounded-pill px-4">
                        <i class="bi bi-plus-lg me-1"></i>Tambah produk
                    </a>
                </div>
            </div>
        </section>
    </div>
    <div class="col-xl-4">
        <section class="card h-100 rounded-4 border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-white border-0 px-4 pt-4">
                <span class="fw-semibold">Ikhtisar inventaris</span>
            </div>
            <div class="list-group list-group-flush">
                <a href="/produk" class="list-group-item list-group-item-action border-0 d-flex align-items-center px-4 py-3 text-decoration-none">
                    <span class="bg-primary-subtle text-primary rounded-circle p-3 me-3"><i class="bi bi-box-seam"></i></span>
                    <span class="flex-grow-1"><small class="text-muted d-block">Item produk</small><strong><?= $total_produk; ?></strong></span>
                    <i class="bi bi-chevron-right text-muted"></i>
                </a>
                <a href="/laporan" class="list-group-item list-group-item-action border-0 d-flex align-items-center px-4 py-3 text-decoration-none">
                    <span class="bg-primary-subtle text-primary rounded-circle p-3 me-3"><i class="bi bi-boxes"></i></span>
                    <span class="flex-grow-1"><small class="text-muted d-block">Total stok</small><strong><?= $total_stok; ?> unit</strong></span>
                    <i class="bi bi-chevron-right text-muted"></i>
                </a>
                <div class="list-group-item border-0 d-flex align-items-center px-4 py-3">
                    <span class="bg-primary-subtle text-primary rounded-circle p-3 me-3"><i class="bi bi-cash-stack"></i></span>
                    <span><small class="text-muted d-block">Estimasi nilai aset</small><strong>Rp <?= number_format($total_aset, 0, ',', '.'); ?></strong></span>
                </div>
            </div>
        </section>
    </div>
</div>

<?= $this->endSection() ?>
