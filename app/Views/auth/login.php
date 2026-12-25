<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="<?= base_url('assets/img/favicon.svg') ?>">
    <title>Login - SIMASTREN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css?v=' . (filemtime(FCPATH . 'assets/css/style.css') ?: 1)) ?>" rel="stylesheet">
</head>
<body class="login-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card login-card">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <div class="login-icon"><i class="bi bi-book-half"></i></div>
                            <h5 class="fw-semibold mb-0">SIMASTREN</h5>
                            <small class="text-muted">Pondok Pesantren Al Huda Bonggah</small>
                        </div>
                        <?php if (!empty($error) || session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger alert-custom py-2 mb-3"><?= esc($error ?: session()->getFlashdata('error')) ?></div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success alert-custom py-2 mb-3"><?= esc(session()->getFlashdata('success')) ?></div>
                        <?php endif; ?>
                        <form method="post" action="<?= base_url('login') ?>">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="email@contoh.com" value="<?= esc($email ?? '') ?>" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2">Masuk</button>
                        </form>
                        <p class="mt-3 mb-0 text-center"><small class="text-muted">Akun dikelola oleh Admin pesantren.</small></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
