<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Data Pengiriman Pesanan #<?= (int) $pesanan['id_pesanan'] ?></h1>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">

                    <p><strong>Tanggal Pesanan:</strong> <?= htmlspecialchars($pesanan['tanggal_pesanan'] ?? '-') ?></p>
                    <p><strong>Pelanggan:</strong> <?= htmlspecialchars($pesanan['nama_pelanggan'] ?? '-') ?></p>
                    <p><strong>Alamat:</strong> <?= htmlspecialchars(($pesanan['alamat'] ?? '-') . ', ' . ($pesanan['kota'] ?? '')) ?></p>
                    <hr>

                    <?php if (!empty($pengiriman)) : ?>
                        <p><strong>Tanggal Kirim:</strong> <?= htmlspecialchars($pengiriman['tanggal_kirim'] ?? '-') ?></p>
                        <p><strong>Ekspedisi:</strong> <?= htmlspecialchars($pengiriman['ekspedisi'] ?? '-') ?></p>
                        <p><strong>No Resi:</strong> <?= htmlspecialchars($pengiriman['no_resi'] ?? '-') ?></p>
                    <?php else : ?>
                        <div class="alert alert-info">Belum ada data pengiriman.</div>
                    <?php endif; ?>

                    <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-secondary">Kembali</a>
                    <a href="<?= base_url('admin/pesanan/input-kirim/' . (int) $pesanan['id_pesanan']) ?>" class="btn btn-primary">
                        <?= !empty($pengiriman) ? 'Ubah Pengiriman' : 'Input Pengiriman' ?>
                    </a>

                </div>
            </div>
        </div>
    </div>
</div>