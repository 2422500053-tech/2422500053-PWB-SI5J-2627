<style>
    .product-img {
        width: 60px;
        height: auto;
    }

    .qty-btn {
        width: 30px;
        height: 30px;
        text-align: center;
        padding: 0;
    }
</style>

<div class="container mb-3 mt-4">
    <h2 class="mb-4">Keranjang Belanja</h2>
    <?= $this->session->flashdata('message') ?>

    <?php if (empty($produk)) : ?>
        <div class="alert alert-warning">Keranjang kosong!</div>
        <a href="<?= base_url() ?>" class="btn btn-primary">Belanja Sekarang</a>
    <?php else : ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($produk as $item) : ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php if (!empty($item['gambar'])) : ?>
                                        <img src="<?= base_url('uploads/produk/') . $item['gambar'][0]['nama_gambar'] ?>" alt="" class="me-3 product-img">
                                    <?php endif ?>
                                    <strong><?= html_escape($item['nama']) ?></strong>
                                </div>
                            </td>
                            <td>Rp <?= number_format($item['harga']) ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-1">
                                    <form action="<?= base_url('keranjang/ubah') ?>" method="post" class="d-inline">
                                        <input type="hidden" name="id_keranjang_produk" value="<?= $item['id_keranjang_produk'] ?>">
                                        <input type="hidden" name="jumlah" value="<?= $item['jumlah'] - 1 ?>">
                                        <button type="submit" class="btn btn-outline-secondary btn-sm qty-btn" <?= $item['jumlah'] <= 1 ? 'disabled' : '' ?>>-</button>
                                    </form>

                                    <span><?= $item['jumlah'] ?></span>

                                    <form action="<?= base_url('keranjang/ubah') ?>" method="post" class="d-inline">
                                        <input type="hidden" name="id_keranjang_produk" value="<?= $item['id_keranjang_produk'] ?>">
                                        <input type="hidden" name="jumlah" value="<?= $item['jumlah'] + 1 ?>">
                                        <button type="submit" class="btn btn-outline-secondary btn-sm qty-btn" <?= $item['jumlah'] >= $item['stok'] ? 'disabled' : '' ?>>+</button>
                                    </form>
                                </div>
                            </td>
                            <td>Rp <?= number_format($item['harga'] * $item['jumlah']) ?></td>
                            <td>
                                <form action="<?= base_url('keranjang/hapus') ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk ini dari keranjang?');">
                                    <input type="hidden" name="id_keranjang_produk" value="<?= $item['id_keranjang_produk'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>

                    <tr class="table-light">
                        <td colspan="3" class="text-end"><strong>Total Keseluruhan:</strong></td>
                        <td><strong>Rp <?= number_format($total) ?></strong></td>
                        <td>
                            <form action="<?= base_url('pesanan/tambah') ?>" method="post" onsubmit="return confirm('Yakin ingin checkout?');">
                                <input type="hidden" name="keranjang_id" value="<?= $keranjang_id ?>">
                                <button type="submit" class="btn btn-success btn-sm">Checkout</button>
                            </form>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    <?php endif ?>
</div>