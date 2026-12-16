<style>
    .product-img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 6px;
    }
</style>

<div class="container mb-4 mt-4">

    <h2 class="mb-4">Data Pesanan</h2>

    <?php if ($this->session->flashdata('message')): ?>
        <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <?php foreach (array_reverse($pesanan) as $order): ?>

        <?php $sudah_bayar = (($order['status_pembayaran'] ?? '') === 'Bayar'); ?>

        <div class="card mb-4 shadow-sm">

            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Pesanan #<?= (int) $order['id_pesanan']; ?></strong>
                <small class="text-muted">
                    Tanggal Pesanan:
                    <?= date('d-m-Y H:i', strtotime($order['tanggal_pesanan'])); ?>
                </small>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['produk'] as $item): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if (!empty($item['gambar'])): ?>
                                            <img src="<?= $item['gambar']; ?>"
                                                 alt="<?= htmlspecialchars($item['nama_produk']); ?>"
                                                 class="me-3 product-img">
                                        <?php endif; ?>
                                        <strong><?= htmlspecialchars($item['nama_produk']); ?></strong>
                                    </div>
                                </td>
                                <td>Rp <?= number_format($item['harga'] ?? 0); ?></td>
                                <td><?= (int) $item['jumlah']; ?></td>
                                <td>Rp <?= number_format(($item['harga'] ?? 0) * $item['jumlah']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

                        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>
                    Status:
                    <?php if ($sudah_bayar): ?>
                        <span class="badge bg-success">Sudah Dibayar</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark">Menunggu Pembayaran</span>
                    <?php endif; ?>

                    <div class="mt-1">
                        <?php if ($sudah_bayar): ?>
                            <?php if (!empty($order['pengiriman'])): ?>
                                <small class="text-muted">Pengiriman:</small>
                                <span class="badge bg-info text-dark">
                                    <?= htmlspecialchars($order['pengiriman']['ekspedisi'] ?? '-') ?>
                                    - <?= htmlspecialchars($order['pengiriman']['no_resi'] ?? '-') ?>
                                </span>
                                <small class="text-muted">
                                    (<?= htmlspecialchars($order['pengiriman']['tanggal_kirim'] ?? '-') ?>)
                                </small>
                            <?php else: ?>
                                <small class="text-muted">Sudah bayar, menunggu pengiriman.</small>
                            <?php endif; ?>
                        <?php else: ?>
                            <small class="text-muted">Status kirim muncul setelah bayar.</small>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <strong>Total Pesanan: Rp <?= number_format($order['total_pesanan']); ?></strong>

                    <?php if ($sudah_bayar): ?>
                        <button type="button" class="btn btn-secondary btn-sm" disabled>
                            <i class="fas fa-check-circle"></i> Sudah Bayar
                        </button>
                    <?php else: ?>
                        <a href="<?= base_url('pembayaran/' . $order['id_pesanan']); ?>"
                           class="btn btn-success btn-sm">
                            <i class="fas fa-money-bill-wave"></i> Bayar Pesanan
                        </a>
                    <?php endif; ?>
                </div>

            </div>