<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransaksiModel;
use App\Models\ProdukModel;

class Transaksi extends BaseController
{
    protected $transaksiModel;
    protected $produkModel;

    public function __construct()
    {
        $this->transaksiModel = new TransaksiModel();
        $this->produkModel = new ProdukModel();
    }

    // Menampilkan riwayat transaksi
    public function index()
    {
        $data = [
            'title'     => 'Riwayat Transaksi',
            'transaksi' => $this->transaksiModel->getTransaksiLengkap()
        ];

        return view('transaksi/index', $data);
    }

    // Menampilkan form kasir
    public function create()
    {
        $data = [
            'title' => 'Kasir - Transaksi Baru',

            // Mengambil data produk yang stoknya lebih dari 0 untuk dipilih di dropdown
            'produk' => $this->produkModel->where('stok >', 0)->findAll()
        ];

        return view('transaksi/create', $data);
    }

    // Menyimpan beberapa item sebagai satu pesanan dan mengurangi stoknya.
    public function save()
    {
        $items = $this->request->getPost('items');
        if (! \is_array($items) || empty($items)) {
            return $this->redirectWithError('Tambahkan setidaknya satu produk ke transaksi.');
        }

        $quantities = [];
        foreach ($items as $item) {
            if (
                ! \is_array($item)
                || ! isset($item['id_produk'], $item['jumlah'])
                || ! \is_string($item['id_produk']) && ! \is_int($item['id_produk'])
                || ! \is_string($item['jumlah']) && ! \is_int($item['jumlah'])
            ) {
                return $this->redirectWithError('Data produk tidak valid. Periksa kembali transaksi.');
            }

            $productId = filter_var($item['id_produk'], FILTER_VALIDATE_INT);
            $quantity  = filter_var($item['jumlah'], FILTER_VALIDATE_INT);

            if ($productId === false || $productId < 1 || $quantity === false || $quantity < 1) {
                return $this->redirectWithError('Pilih produk dan masukkan jumlah minimal satu.');
            }

            if (! isset($quantities[$productId])) {
                $quantities[$productId] = 0;
            }

            if ($quantity > PHP_INT_MAX - $quantities[$productId]) {
                return $this->redirectWithError('Jumlah produk tidak valid.');
            }

            $quantities[$productId] += $quantity;
        }

        $db = \Config\Database::connect();
        if (! $db->transBegin()) {
            return $this->redirectWithError('Transaksi tidak dapat dimulai. Silakan coba kembali.');
        }

        foreach ($quantities as $productId => $quantity) {
            $product = $this->produkModel->find($productId);

            if (! \is_array($product)) {
                $db->transRollback();
                return $this->redirectWithError('Salah satu produk tidak ditemukan. Muat ulang halaman lalu coba kembali.');
            }

            if ((int) $product['stok'] < $quantity) {
                $db->transRollback();
                return $this->redirectWithError('Stok salah satu produk tidak mencukupi. Periksa jumlah pesanan.');
            }

            $savedTransaction = $this->transaksiModel->save([
                'id_produk'   => $productId,
                'jumlah'      => $quantity,
                'total_harga' => $product['harga'] * $quantity,
            ]);

            if ($savedTransaction === false) {
                $db->transRollback();
                return $this->redirectWithError('Transaksi gagal disimpan. Tidak ada stok yang diubah.');
            }

            $savedProduct = $this->produkModel->save([
                'id_produk' => $productId,
                'stok'      => $product['stok'] - $quantity,
            ]);

            if ($savedProduct === false) {
                $db->transRollback();
                return $this->redirectWithError('Stok gagal diperbarui. Seluruh transaksi dibatalkan.');
            }
        }

        if (! $db->transStatus()) {
            $db->transRollback();
            return $this->redirectWithError('Penyimpanan transaksi gagal. Tidak ada perubahan yang disimpan.');
        }

        if (! $db->transCommit()) {
            return $this->redirectWithError('Transaksi gagal diselesaikan. Silakan coba kembali.');
        }

        session()->setFlashdata('pesan', 'Transaksi berhasil disimpan dan stok semua produk telah diperbarui.');

        return redirect()->to('/transaksi');
    }

    private function redirectWithError($message)
    {
        session()->setFlashdata('error', $message);

        return redirect()->back();
    }
}