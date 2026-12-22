<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="mb-4">
    <small class="text-uppercase text-muted">Katalog / Edit produk</small>
    <h2 class="mb-1">Ubah Data Produk</h2>
    <p class="text-muted mb-0">Perbarui informasi agar inventaris tetap akurat.</p>
</div>

<div class="row g-4 align-items-start">
    <div class="col-xl-8">
        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="card-header bg-warning rounded-0 border-0 px-4 py-3">
                <i class="bi bi-pencil-square me-2"></i>Informasi yang diperbarui
            </div>

            <form action="/produk/update/<?= $produk['id_produk']; ?>" method="post">
                <?= csrf_field(); ?>

                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="kode_produk" class="form-label">Kode Produk</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-upc"></i></span>
                                <input type="text" class="form-control" id="kode_produk" name="kode_produk"
                                    value="<?= $produk['kode_produk']; ?>" required>
                            </div>
                        </div>

                        <div class="col-md-8 mb-3">
                            <label for="nama_produk" class="form-label">Nama Produk</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-tag"></i></span>
                                <input type="text" class="form-control" id="nama_produk" name="nama_produk"
                                    value="<?= $produk['nama_produk']; ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label">Harga</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="harga" name="harga"
                                    value="<?= $produk['harga']; ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="stok" class="form-label">Stok</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-boxes"></i></span>
                                <input type="number" class="form-control" id="stok" name="stok"
                                    value="<?= $produk['stok']; ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-white border-0 px-4 pb-4 text-end">
                    <a href="/produk" class="btn btn-light border rounded-pill px-4">Kembali</a>
                    <button type="submit" class="btn btn-warning rounded-pill px-4">
                        <i class="bi bi-check-lg me-1"></i>Ubah Data
                    </button>
                </div>
            </form>
        </div>
    </div>
    <aside class="col-xl-4">
        <div class="card rounded-4 border-0 shadow-sm">
            <div class="card-body p-4">
                <span class="bg-primary-subtle text-primary rounded-circle p-3"><i class="bi bi-tag"></i></span>
                <p class="small text-muted text-uppercase mt-4 mb-1">Produk yang diedit</p>
                <h5><?= $produk['nama_produk']; ?></h5>
                <p class="text-muted mb-1">Kode: <strong><?= $produk['kode_produk']; ?></strong></p>
                <p class="text-muted mb-0">Stok saat ini: <strong><?= $produk['stok']; ?></strong></p>
            </div>
        </div>
    </aside>
</div>

<?= $this->endSection() ?>
