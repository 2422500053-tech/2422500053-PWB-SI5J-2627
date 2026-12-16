<div class="container mt-4 mb-5">
    <div class="p-5 mb-4 bg-light rounded-3 text-center">
        <h4>Login</h4>
        <a href="<?= base_url() ?>">Home</a> / login
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <?= $this->session->flashdata('message') ?>
            <form method="POST">
                <div class="form-floating">
                    <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
                    <label for="email">Alamat Email</label>
                </div>
                <div class="form-floating mt-3">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                    <label for="password">Password</label>
                </div>
                <div class="checkbox mt-3 mb-3">
                    <label><input type="checkbox" value="remember-me"> Remember me</label>
                </div>
                <button class="w-100 btn btn-lg btn-success" type="submit">Login</button>
                <hr>
                <a href="<?= base_url('register') ?>" class="w-100 btn btn-lg btn-primary">Register</a>
            </form>
        </div>
    </div>
</div>