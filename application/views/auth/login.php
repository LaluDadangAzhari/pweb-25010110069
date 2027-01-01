<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Rinjani Gear</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body class="login-page">
<div class="login-box">
    <div class="login-logo">
        <i class="bi bi-compass login-brand-icon"></i>
        <b>Rinjani</b> Gear
    </div>
    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Masuk untuk melanjutkan</p>

            <?php if ($this->session->flashdata('error')) : ?>
                <div class="alert alert-danger">
                    <?= html_escape($this->session->flashdata('error')) ?>
                </div>
            <?php endif; ?>

            <?= form_open('auth/login') ?>
                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                    <div class="input-group-text"><i class="bi bi-envelope"></i></div>
                </div>
                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    <div class="input-group-text"><i class="bi bi-lock-fill"></i></div>
                </div>
                <button type="submit" class="btn btn-primary w-100">Masuk</button>
            <?= form_close() ?>
        </div>
    </div>
</div>
</body>
</html>