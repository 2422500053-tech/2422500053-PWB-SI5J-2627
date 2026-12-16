<style>
@media print {
    .main-header, .main-sidebar, .main-footer, .no-print { display: none !important; }
    .content-wrapper { margin-left: 0 !important; background: #fff !important; }
}
</style>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Surat Jalan Pesanan #<?= (int) $pesanan['id_pesanan'] ?></h1>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">

                    <p><strong>Tanggal Pesanan:</strong> <?= htmlspecialchars($pesanan['tanggal_pesanan'] ?? '-') ?></p>
                    <p><strong>Pelanggan:</strong> <?= htmlspecialchars($pesanan['nama_pelanggan'] ?? '-') ?></p>
                    <p><strong>Alamat:</strong> <?= htmlspecialchars(($pesanan['alamat'] ?? '-') . ', ' . ($pesanan['kota'] ?? '')) ?></p>
                    <p><strong>Tanggal Kirim:</strong> <?= htmlspecialchars($pengiriman['tanggal_kirim'] ?? '-') ?></p>
                    <p><strong>Ekspedisi:</strong> <?= htmlspecialchars($pengiriman['ekspedisi'] ?? '-') ?></p>
                    <p><strong>No Resi:</strong> <?= htmlspecialchars($pengiriman['no_resi'] ?? '-') ?></p>

                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Produk</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1;
                            foreach ($items as $item) : ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($item['nama_produk'] ?? '-') ?></td>
                                    <td><?= (int) ($item['jumlah'] ?? 0) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <div class="no-print">
                        <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-secondary">Kembali</a>
                        <button onclick="window.print()" class="btn btn-success">Cetak</button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>