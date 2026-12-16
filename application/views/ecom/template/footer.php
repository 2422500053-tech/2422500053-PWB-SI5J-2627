<footer class="af-footer">
    <div class="container">
        <div class="row">
            <div class="col-md-5 mb-3">
                <h5><i class="fas fa-heart"></i> Another Fashion</h5>
                <p class="mb-0">Fashion pilihan untuk kamu yang ingin tampil beda dan percaya diri setiap hari.</p>
            </div>
            <div class="col-6 col-md-3 mb-3">
                <h5>Menu</h5>
                <ul class="list-unstyled mb-0">
                    <li><a href="<?= base_url() ?>">Home</a></li>
                    <li><a href="<?= base_url() ?>#produk">Koleksi</a></li>
                    <li><a href="<?= base_url('keranjang') ?>">Keranjang</a></li>
                    <li><a href="<?= base_url('pesanan') ?>">Pesanan</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4 mb-3">
                <h5>Ikuti Kami</h5>
                <a href="#" class="me-3 fs-4"><i class="fab fa-instagram"></i></a>
                <a href="#" class="me-3 fs-4"><i class="fab fa-facebook"></i></a>
                <a href="#" class="fs-4"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>
        <div class="af-copy text-center">
            <small>&copy; <?= date('Y') ?> Another Fashion. All rights reserved.</small>
        </div>
    </div>
</footer>

<script src="<?= base_url() ?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="<?= base_url() ?>assets/js/scripts.js"></script>

</body>

</html>