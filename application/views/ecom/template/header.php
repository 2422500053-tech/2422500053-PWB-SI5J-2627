<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Another Fashion - toko fashion pilihan" />
    <title>Another Fashion</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="<?= base_url() ?>assets/css/styles.css" rel="stylesheet" />
    <link href="<?= base_url() ?>assets/css/another-fashion.css" rel="stylesheet" />
    <script src="<?= base_url() ?>assets/plugins/fontawesome/js/all.js" crossorigin="anonymous"></script>
    <script src="<?= base_url() ?>assets/plugins/jquery/jquery-1.11.0.min.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>assets/plugins/slick/slick.css" />
    <link rel="stylesheet" type="text/css" href="<?= base_url() ?>assets/plugins/slick/slick-theme.css" />
</head>

<body class="sb-nav-fixed">

    <nav class="navbar navbar-expand-lg af-navbar mb-4">
        <div class="container">
            <a class="navbar-brand af-brand" href="<?= base_url() ?>">
                <i class="fas fa-heart"></i> Another Fashion
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAF" aria-controls="navbarAF" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarAF">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="<?= base_url() ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url() ?>#produk">Koleksi</a>
                    </li>
                </ul>

                <form role="search" class="me-3 my-2 my-lg-0">
                    <input class="form-control af-search" type="search" placeholder="Cari fashion..." aria-label="Search">
                </form>

                <?php if ($this->session->has_userdata('pelanggan_login')) : ?>
                    <div class="text-end">
                        <a href="<?= base_url('profil') ?>" class="btn btn-af-outline btn-sm me-1"><i class="fas fa-user"></i> Profil</a>
                        <a href="<?= base_url('pesanan') ?>" class="btn btn-af-outline btn-sm me-1"><i class="fas fa-receipt"></i> Pesanan</a>
                        <a href="<?= base_url('keranjang') ?>" class="btn btn-af-outline btn-sm me-1"><i class="fas fa-shopping-bag"></i> Keranjang</a>
                        <a href="<?= base_url('logout') ?>" class="btn btn-af btn-sm">Logout</a>
                    </div>
                <?php else : ?>
                    <div class="text-end">
                        <a href="<?= base_url('login') ?>" class="btn btn-af-outline btn-sm me-1">Login</a>
                        <a href="<?= base_url('register') ?>" class="btn btn-af btn-sm">Register</a>
                    </div>
                <?php endif ?>
            </div>
        </div>
    </nav>