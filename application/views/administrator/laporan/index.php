<style>
@media print {
    .main-header, .main-sidebar, .main-footer, .no-print { display: none !important; }
    .content-wrapper { margin-left: 0 !important; background: #fff !important; }
}
</style>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="m-0">Laporan Penjualan</h1>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-body">

                    <form method="post" class="no-print mb-4">
                        <div class="form-row align-items-end">
                            <div class="col-md-3 mb-2">
                                <label for="tgl_mulai">Tanggal Mulai</label>
                                <input type="date" class="form-control" name="tgl_mulai" id="tgl_mulai"
                                       value="<?= htmlspecialchars($tgl_mulai ?? '') ?>" required>
                            </div>
                            <div class="col-md-3 mb-2">
                                <label for="tgl_akhir">Tanggal Akhir</label>
                                <input type="date" class="form-control" name="tgl_akhir" id="tgl_akhir"
                                       value="<?= htmlspecialchars($tgl_akhir ?? '') ?>" required>
                            </div>
                            <div class="col-md-4 mb-2">
                                <button type="submit" class="btn btn-primary">Tampil</button>
                                <button onclick="window.print()" type="button" class="btn btn-success">Cetak</button>
                            </div>
                        </div>
                    </form>

                    <?php if (!empty($tgl_mulai) && !empty($tgl_akhir)) : ?>
                        <p>
                            <strong>Periode:</strong>
                            <?= htmlspecialchars($tgl_mulai) ?> s/d <?= htmlspecialchars($tgl_akhir) ?>
                        </p>
                    <?php endif; ?>

                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Nama</th>
                                <th>Total Pesanan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($list_laporan)) : ?>
                                <tr>
                                    <td colspan="4" class="text-center">
                                        Belum ada data. Silakan pilih tanggal mulai dan tanggal akhir.
                                    </td>
                                </tr>
                            <?php else : ?>
                                <?php $no = 1; $total = 0;
                                foreach ($list_laporan as $laporan) :
                                    $total += (int) ($laporan['total_pesanan'] ?? 0); ?>
                                    <tr>
                                        <td><?= $no ?></td>
                                        <td><?= htmlspecialchars($laporan['tanggal_pesanan']) ?></td>
                                        <td><?= htmlspecialchars($laporan['nama_pelanggan'] ?? '-') ?></td>
                                        <td>Rp. <?= number_format($laporan['total_pesanan'] ?? 0) ?></td>
                                    </tr>
                                <?php $no++;
                                endforeach; ?>
                                <tr>
                                    <td colspan="3" class="text-right"><strong>Grand Total</strong></td>
                                    <td><strong>Rp. <?= number_format($total) ?></strong></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>