<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <section class="col-12">
        <div class="bg-white rounded-4 shadow-sm p-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">
            <div class="d-flex align-items-center gap-3">
                <span class="bg-primary-subtle text-primary rounded-4 p-3 fs-4 flex-shrink-0"><i class="bi bi-clipboard-data"></i></span>
                <div>
                    <small class="text-uppercase text-muted">Laporan / Inventaris</small>
                    <h2 class="h3 mb-1">Stok dan Nilai Aset</h2>
                    <p class="text-muted mb-0">Nilai aset dihitung dari harga produk dikalikan jumlah stok.</p>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-3">
                <div class="text-center px-3 border-start">
                    <small class="text-muted d-block text-nowrap">Produk terdaftar</small>
                    <strong class="fs-4"><?= count($produk); ?></strong>
                </div>
                <a href="/laporan/cetak_produk" target="_blank" class="btn btn-primary rounded-pill px-4 py-2 d-inline-flex align-items-center gap-2 text-nowrap">
                    <i class="bi bi-printer"></i><span>Cetak laporan</span>
                </a>
            </div>
        </div>
        <div class="card rounded-4 border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-white border-0 px-4 py-3"><strong>Rincian produk</strong></div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Kode Produk</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Nilai Aset (Harga x Stok)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        $grand_total = 0;

                        foreach ($produk as $p) :
                            $subtotal = $p['harga'] * $p['stok'];
                            $grand_total += $subtotal;
                        ?>
                            <tr>
                                <td><?= $i++; ?></td>
                                <td><?= $p['kode_produk']; ?></td>
                                <td><?= $p['nama_produk']; ?></td>
                                <td>Rp <?= number_format($p['harga'], 0, ',', '.'); ?></td>
                                <td><?= $p['stok']; ?></td>
                                <td>Rp <?= number_format($subtotal, 0, ',', '.'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-light fw-bold">
                            <td colspan="5" class="text-end">Total Nilai Aset Keseluruhan:</td>
                            <td>Rp <?= number_format($grand_total, 0, ',', '.'); ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </section>
</div>

<?= $this->endSection() ?>
