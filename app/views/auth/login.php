<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <link rel="stylesheet" href="<?= $this->base_url('assets/css/style.css') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body style="background:#f5f5f5">

<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="col-md-4">

        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-4">

                <div class="text-center mb-4">
                    <h3 class="fw-bold">Welcome</h3>
                    <p class="text-muted mb-0">Silakan login untuk melanjutkan</p>
                </div>

                <?php if (!empty($_SESSION['error'])): ?>
                    <div class="alert alert-danger text-center">
                        <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input
                            type="text"
                            name="username"
                            class="form-control rounded-3"
                            placeholder="Masukkan username"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input
                            type="password"
                            name="password"
                            class="form-control rounded-3"
                            placeholder="Masukkan password"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-3 py-2 fw-semibold">
                        Login
                    </button>
                </form>

                <!-- <div class="text-center mt-3">
                    <small class="text-muted">
                        Belum punya akun?
                        <a href="<?= $this->base_url('auth/register') ?>" class="fw-semibold text-decoration-none">
                            Daftar
                        </a>
                    </small>
                </div> -->

            </div>
        </div>

    </div>
</div>

</body>
</html>
