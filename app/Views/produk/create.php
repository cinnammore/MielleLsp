<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="mb-4">
    <small class="text-uppercase text-muted">Katalog / Produk baru</small>
    <h2 class="mb-1">Tambah Produk</h2>
    <p class="text-muted mb-0">Masukkan informasi produk untuk menambahkannya ke inventaris.</p>
</div>

<div class="row g-4 align-items-start">
    <div class="col-xl-8">
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="card-header bg-primary text-white rounded-0 border-0 px-4 py-3">
                <i class="bi bi-plus-circle me-2"></i>Informasi produk
            </div>

            <form action="/produk/save" method="post">
                <?= csrf_field(); ?>

                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="kode_produk" class="form-label">Kode Produk</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-upc"></i></span>
                                <input type="text" class="form-control" id="kode_produk" name="kode_produk" required autofocus>
                            </div>
                        </div>

                        <div class="col-md-8 mb-3">
                            <label for="nama_produk" class="form-label">Nama Produk</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-tag"></i></span>
                                <input type="text" class="form-control" id="nama_produk" name="nama_produk" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label">Harga</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="harga" name="harga" min="0" required>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="stok" class="form-label">Stok</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-boxes"></i></span>
                                <input type="number" class="form-control" id="stok" name="stok" min="0" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white border-0 px-4 pb-4 text-end">
                    <a href="/produk" class="btn btn-light border rounded-pill px-4">Kembali</a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="bi bi-save me-1"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
    <aside class="col-xl-4">
        <div class="card rounded-4 border-0 shadow-sm">
            <div class="card-body p-4">
                <span class="bg-primary-subtle text-primary rounded-circle p-3"><i class="bi bi-lightbulb"></i></span>
                <h5 class="mt-4">Panduan pengisian</h5>
                <p class="text-muted">Data ini digunakan pada katalog, kasir, dan laporan stok.</p>
                <ul class="small text-muted ps-3 mb-0">
                    <li class="mb-2">Kode produk harus mudah dibedakan.</li>
                    <li class="mb-2">Harga diisi dalam rupiah.</li>
                    <li>Stok menunjukkan jumlah barang tersedia.</li>
                </ul>
            </div>
        </div>
    </aside>
</div>

<?= $this->endSection() ?>
