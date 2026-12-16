<div class="container mt-4 mb-5">
    <div class="p-5 mb-4 bg-light rounded-3 text-center">
        <h4>Register</h4>
        <a href="<?= base_url() ?>">Home</a> / register
    </div>
    <?= $this->session->flashdata('message') ?>
    <form method="POST">
        <div class="row justify-content-center">
            <?php
            $fields = array(
                'nama' => array('text', 'Nama Lengkap'),
                'kodepos' => array('number', 'Kode Pos'),
                'nopon' => array('number', 'No Telpon'),
                'provinsi' => array('text', 'Provinsi'),
                'alamat' => array('text', 'Alamat Jalan'),
                'email' => array('email', 'Email'),
                'kota' => array('text', 'Kota'),
                'password' => array('password', 'Password')
            );
            foreach ($fields as $name => $f) : ?>
                <div class="col-lg-5 mb-3">
                    <div class="form-floating">
                        <input type="<?= $f[0] ?>" name="<?= $name ?>" id="<?= $name ?>" class="form-control" placeholder="<?= $f[1] ?>" required>
                        <label for="<?= $name ?>"><?= $f[1] ?></label>
                    </div>
                </div>
            <?php endforeach ?>
            <div class="col-lg-10">
                <button class="w-100 btn btn-lg btn-primary" type="submit">Register</button>
                <hr>
                <a href="<?= base_url('login') ?>" class="w-100 btn btn-lg btn-success">Login</a>
            </div>
        </div>
    </form>
</div>