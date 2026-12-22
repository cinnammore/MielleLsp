<?= $this->extend('layout/template') ?>
<?= $this->section('content') ?>

<?php if (session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger d-flex align-items-center" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?= session()->getFlashdata('error'); ?>
    </div>
<?php endif; ?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
    <div>
        <div class="small text-uppercase text-primary fw-semibold mb-2"><i class="bi bi-bag-check me-1"></i>Kasir</div>
        <h2 class="mb-1">Transaksi baru</h2>
        <p class="text-muted mb-0">Pilih produk dan atur jumlah pesanan.</p>
    </div>
    <span class="badge rounded-pill bg-white border text-muted px-3 py-2 fw-normal">
        <i class="bi bi-shield-check me-1 text-primary"></i>Stok diperbarui saat transaksi berhasil
    </span>
</div>

<form action="/transaksi/save" method="post" id="kasir-form">
    <?= csrf_field(); ?>
    <div class="row g-4 align-items-start">
        <div class="col-xl-8">
            <section class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom px-4 py-4 rounded-top-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">Daftar produk</h5>
                            <small class="text-muted">Produk berbeda dapat ditambahkan ke transaksi yang sama.</small>
                        </div>
                        <span class="rounded-circle bg-primary-subtle text-primary p-3">
                            <i class="bi bi-basket2 fs-5"></i>
                        </span>
                    </div>
                </div>

                <div class="card-body p-3 p-md-4">
                    <div id="items-container">
                        <div class="item-row border rounded-4 p-3 p-md-4 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="item-number fw-semibold">Produk 1</span>
                                <button type="button" class="btn btn-sm btn-outline-danger remove-item d-none" aria-label="Hapus produk">
                                    <i class="bi bi-trash3 me-1"></i>Hapus
                                </button>
                            </div>
                            <div class="row g-3 align-items-start">
                                <div class="col-md-6">
                                    <label for="id_produk_0" class="form-label small fw-semibold">Pilih produk</label>
                                    <select class="form-select product-select" id="id_produk_0" name="items[0][id_produk]" required>
                                        <option value="" data-harga="0" data-stok="0">Cari atau pilih produk</option>
                                        <?php foreach ($produk as $p) : ?>
                                            <option
                                                value="<?= $p['id_produk']; ?>"
                                                data-harga="<?= $p['harga']; ?>"
                                                data-stok="<?= $p['stok']; ?>"
                                            >
                                                <?= esc($p['nama_produk']); ?> (Stok: <?= $p['stok']; ?> · Rp <?= number_format($p['harga'], 0, ',', '.'); ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small class="product-stock text-muted d-block mt-2">Harga dan stok akan tampil setelah produk dipilih.</small>
                                </div>
                                <div class="col-6 col-md-3">
                                    <label for="jumlah_0" class="form-label small fw-semibold">Jumlah</label>
                                    <input type="number" class="form-control quantity-input" id="jumlah_0" name="items[0][jumlah]" min="1" step="1" placeholder="1" required>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="form-label small fw-semibold">Subtotal</div>
                                    <div class="form-control bg-light fw-semibold row-subtotal">Rp 0</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-2 pt-1">
                        <button type="button" id="add-item" class="btn btn-light border rounded-3 px-3">
                            <i class="bi bi-plus-lg me-2 text-primary"></i>Tambah produk
                        </button>
                        <small class="text-muted">Produk yang sama hanya dapat dipilih satu kali.</small>
                    </div>
                </div>
            </section>
        </div>

        <aside class="col-xl-4">
            <section class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="mb-0"><i class="bi bi-receipt me-2 text-primary"></i>Ringkasan</h5>
                        <span class="badge rounded-pill bg-primary-subtle text-primary" id="jumlah_item_terpilih">0 produk</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Total unit</span>
                        <strong id="jumlah_unit">0 item</strong>
                    </div>
                    <div class="rounded-4 bg-primary-subtle p-3 mb-3">
                        <div class="small text-muted mb-1">Total pembayaran</div>
                        <div class="h3 mb-0" id="tampil_total" aria-live="polite">Rp 0</div>
                    </div>
                    <p class="small text-muted mb-4">Total dihitung otomatis berdasarkan harga dan jumlah produk.</p>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary rounded-3 py-3 fw-semibold">
                            <i class="bi bi-check2-circle me-2"></i>Proses transaksi
                        </button>
                        <a href="/transaksi" class="btn btn-light border rounded-3 py-2">Kembali ke transaksi</a>
                    </div>
                </div>
            </section>
        </aside>
    </div>
</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        var nextItemIndex = 1;
        var $itemsContainer = $('#items-container');

        function formatRupiah(amount) {
            return 'Rp ' + amount.toLocaleString('id-ID');
        }

        function updateProductOptions() {
            var selectedProducts = {};

            $('.product-select').each(function() {
                if ($(this).val()) {
                    selectedProducts[$(this).val()] = true;
                }
            });

            $('.product-select').each(function() {
                var currentProduct = $(this).val();

                $(this).find('option').each(function() {
                    var productId = $(this).val();
                    if (productId) {
                        $(this).prop('disabled', productId !== currentProduct && selectedProducts[productId] === true);
                    }
                });
            });
        }

        function updateCart() {
            var total = 0;
            var selectedProducts = 0;
            var totalUnits = 0;

            $('.item-row').each(function(index) {
                var $row = $(this);
                var $select = $row.find('.product-select');
                var $selectedOption = $select.find('option:selected');
                var $quantity = $row.find('.quantity-input');
                var price = Number($selectedOption.data('harga')) || 0;
                var stock = Number($selectedOption.data('stok')) || 0;
                var quantity = parseInt($quantity.val(), 10) || 0;
                var subtotal = price * quantity;

                $row.find('.item-number').text('Produk ' + (index + 1));
                $row.find('.row-subtotal').text(formatRupiah(subtotal));
                if ($select.val()) {
                    selectedProducts++;
                    totalUnits += quantity;
                    $quantity.attr('max', stock);
                    $row.find('.product-stock').text('Stok: ' + stock + ' · Harga satuan: ' + formatRupiah(price));
                } else {
                    $quantity.removeAttr('max');
                    $row.find('.product-stock').text('Pilih produk untuk melihat harga dan stok.');
                }

                total += price * quantity;
            });

            $('#tampil_total').text(formatRupiah(total));
            $('#jumlah_item_terpilih').text(selectedProducts + ' produk');
            $('#jumlah_unit').text(totalUnits + ' item');
            $('.remove-item').toggleClass('d-none', $('.item-row').length === 1);
            updateProductOptions();
        }

        $('#add-item').on('click', function() {
            var $row = $('.item-row').first().clone();
            var productId = 'id_produk_' + nextItemIndex;
            var quantityId = 'jumlah_' + nextItemIndex;

            $row.find('option').prop('disabled', false);
            $row.find('.product-select')
                .attr('id', productId)
                .attr('name', 'items[' + nextItemIndex + '][id_produk]')
                .val('');
            $row.find('label[for^="id_produk_"]').attr('for', productId);
            $row.find('.quantity-input')
                .attr('id', quantityId)
                .attr('name', 'items[' + nextItemIndex + '][jumlah]')
                .val('')
                .removeAttr('max');
            $row.find('label[for^="jumlah_"]').attr('for', quantityId);
            $itemsContainer.append($row);
            nextItemIndex++;
            updateCart();
            $row.find('.product-select').trigger('focus');
        });

        $itemsContainer.on('click', '.remove-item', function() {
            $(this).closest('.item-row').remove();
            updateCart();
        });

        $itemsContainer.on('change', '.product-select', updateCart);
        $itemsContainer.on('input', '.quantity-input', updateCart);
        updateCart();
    });
</script>
<?= $this->endSection() ?>