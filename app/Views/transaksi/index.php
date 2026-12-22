<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <section class="col-12">
        <div class="bg-white rounded-4 shadow-sm p-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">
            <div class="d-flex align-items-center gap-3">
                <span class="bg-primary-subtle text-primary rounded-4 p-3 fs-4 flex-shrink-0"><i class="bi bi-receipt"></i></span>
                <div>
                    <small class="text-uppercase text-muted">Aktivitas / Penjualan</small>
                    <h2 class="h3 mb-1">Riwayat Transaksi</h2>
                    <p class="text-muted mb-0">Daftar penjualan yang sudah dicatat oleh kasir.</p>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-3">
                <div class="text-center px-3 border-start">
                    <small class="text-muted d-block text-nowrap">Transaksi</small>
                    <strong class="fs-4"><?= count($transaksi); ?></strong>
                </div>
                <a href="/transaksi/create" class="btn btn-success rounded-pill px-4 py-2 d-inline-flex align-items-center gap-2 text-nowrap">
                    <i class="bi bi-cart-plus"></i><span>Transaksi Baru</span>
                </a>
            </div>
        </div>

        <?php if (session()->getFlashdata('pesan')) : ?>
            <div class="alert alert-success d-flex align-items-center" role="alert" data-auto-dismiss>
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= session()->getFlashdata('pesan'); ?>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="card-header bg-white border-0 px-4 py-3"><strong>Catatan penjualan</strong></div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Waktu Transaksi</th>
                            <th>Nama Produk</th>
                            <th class="text-center">Jumlah Beli</th>
                            <th class="text-end pe-3">Total Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($transaksi as $t) : ?>
                            <tr>
                                <td class="ps-3"><?= $i++; ?></td>
                                <td><i class="bi bi-clock text-muted me-1"></i><?= date('d-m-Y H:i', strtotime($t['created_at'])); ?></td>
                                <td class="fw-semibold"><?= $t['nama_produk']; ?></td>
                                <td class="text-center"><span class="badge text-bg-secondary"><?= $t['jumlah']; ?></span></td>
                                <td class="text-end pe-3 fw-semibold text-success">Rp <?= number_format($t['total_harga'], 0, ',', '.'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($transaksi)) : ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<?= $this->endSection() ?>
