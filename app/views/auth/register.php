<div class="container mt-5" style="max-width:400px">
    <h4 class="text-center mb-4">Register Akun</h4>

    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= $this->base_url('auth/registerProcess') ?>">
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button class="btn btn-success w-100">Register</button>
        <p class="text-center mt-3">
            Sudah punya akun? <a href="<?= $this->base_url('auth/login') ?>">Login</a>
        </p>
    </form>
</div>
