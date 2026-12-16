<div class="container mb-3" id="produk">

    <h2 class="af-section-title">Koleksi Pilihan</h2>
    <p class="af-section-sub">Temukan gaya favoritmu di Another Fashion</p>

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">

        <?php foreach ($list_produk as $key => $value) : ?>
            <?php $gambar = $gambar_model->get_by_produk_id($value['id_produk']); ?>
            <div class="col">
                <div class="card af-card">
                    <a href="<?= base_url('produk/') . $value['id_produk'] ?>">
                        <?php if (!empty($gambar)) : ?>
                            <img src="<?= base_url('uploads/produk/') . $gambar[0]['nama_gambar']; ?>"
                                 alt="<?= htmlspecialchars($value['pd_nama']) ?>">
                        <?php else : ?>
                            <div class="af-noimg"><i class="fas fa-image"></i></div>
                        <?php endif ?>
                    </a>
                    <div class="card-body">
                        <h5 class="card-title mb-2">
                            <a href="<?= base_url('produk/') . $value['id_produk'] ?>">
                                <?= htmlspecialchars($value['pd_nama']) ?>
                            </a>
                        </h5>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="af-price">Rp <?= number_format($value['harga']) ?></span>
                            <a href="<?= base_url('produk/') . $value['id_produk'] ?>" class="btn btn-af btn-sm">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach ?>

    </div>
</div>