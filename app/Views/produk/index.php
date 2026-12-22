<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <section class="col-12">
        <div class="produk-header bg-white rounded-4 shadow-sm p-4 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">
            <div class="d-flex align-items-center gap-3">
                <span class="bg-primary-subtle text-primary rounded-4 p-3 fs-4 flex-shrink-0"><i class="bi bi-box-seam"></i></span>
                <div>
                    <small class="text-uppercase text-muted">Katalog / Inventaris</small>
                    <h2 class="h3 mb-1">Daftar Produk</h2>
                    <p class="text-muted mb-0">Periksa informasi, harga, dan jumlah stok produk.</p>
                </div>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-3">
                <div class="text-center px-3 border-start">
                    <small class="text-muted d-block text-nowrap">Jenis produk</small>
                    <strong class="fs-4"><?= count($produk); ?></strong>
                </div>
                <a href="/produk/create" class="btn btn-primary rounded-pill px-4 py-2 d-inline-flex align-items-center gap-2 text-nowrap">
                    <i class="bi bi-plus-lg"></i><span>Tambah Produk</span>
                </a>
            </div>
        </div>

        <?php if (session()->getFlashdata('pesan')) : ?>
            <div class="alert alert-success d-flex align-items-center" role="alert" data-auto-dismiss>
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= session()->getFlashdata('pesan'); ?>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0 rounded-4 overflow-hidden produk-card">
            <div class="card-header bg-white border-0 px-4 py-3 d-flex justify-content-between">
                <strong>Inventaris produk</strong>
                <small class="text-muted"><?= count($produk); ?> jenis</small>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No</th>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($produk as $p) : ?>
                            <tr>
                                <td class="ps-3"><?= $i++; ?></td>
                                <td><span class="badge text-bg-light border"><?= $p['kode_produk']; ?></span></td>
                                <td class="fw-semibold"><?= $p['nama_produk']; ?></td>
                                <td class="text-end">Rp <?= number_format($p['harga'], 0, ',', '.'); ?></td>
                                <td class="text-center">
                                    <span class="badge rounded-pill text-bg-<?= $p['stok'] > 5 ? 'success' : 'danger' ?>">
                                        <?= $p['stok']; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="/produk/edit/<?= $p['id_produk']; ?>" class="btn btn-outline-warning btn-sm rounded-pill">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="/produk/<?= $p['id_produk']; ?>" method="post" class="d-inline form-hapus">
                                        <?= csrf_field(); ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($produk)) : ?>
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada produk.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        $('.produk-header').css({ opacity: 0, marginTop: '12px' }).animate({
            opacity: 1,
            marginTop: 0
        }, 400);

        $('.produk-card').css({ opacity: 0, marginTop: '16px' }).delay(150).animate({
            opacity: 1,
            marginTop: 0
        }, 500);

        $('.produk-card tbody tr').each(function(index) {
            $(this)
                .css({ opacity: 0, position: 'relative', top: '10px' })
                .delay(650 + index * 75)
                .animate({ opacity: 1, top: 0 }, 350);
        });

        $('.produk-card .btn').on('mouseenter', function() {
            $(this).stop(true).animate({ opacity: 0.75 }, 120);
        }).on('mouseleave', function() {
            $(this).stop(true).animate({ opacity: 1 }, 120);
        });

        $('.form-hapus').on('submit', function(e) {
            if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                e.preventDefault();
                return;
            }

            $(this).find('button[type="submit"]')
                .prop('disabled', true)
                .html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Menghapus...');
        });
    });
</script>
<?= $this->endSection() ?>