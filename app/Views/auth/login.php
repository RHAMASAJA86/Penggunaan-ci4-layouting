<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siakad</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f1f5f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 20px; color: #243247; }
        .login-box { background: white; padding: 22px 30px 30px; width: 100%; max-width: 360px; border-radius: 10px; box-shadow: 0 4px 18px rgba(15, 23, 42, .12); }
        .login-logo { display: block; width: 200px; max-width: 100%; max-height: 72px; height: auto; object-fit: contain; margin: 0 auto 32px; }
        h2 { text-align: center; margin: 0 0 22px; }
        label { display: block; font-weight: bold; margin: 14px 0 6px; }
        input { width: 100%; padding: 11px; border: 1px solid #b8c3d1; border-radius: 4px; font: inherit; }
        button { width: 100%; padding: 11px; margin-top: 20px; background: #2563eb; color: white; border: 0; border-radius: 4px; font: inherit; cursor: pointer; }
        .alert { padding: 12px; border-radius: 4px; margin: 12px 0; }
        .error { color: #7f1d1d; background: #fee2e2; }
        .success { color: #14532d; background: #dcfce7; }
    </style>
</head>
<body>
    <main class="login-box">
        <img class="login-logo" src="<?= base_url('images/logo-itm.png') ?>" alt="Logo ITM">
        <h2>Login Siakad</h2>

        <?php if ($message = session()->getFlashdata('error')): ?>
            <p class="alert error" role="alert"><?= esc($message) ?></p>
        <?php endif; ?>
        <?php if ($message = session()->getFlashdata('success')): ?>
            <p class="alert success" role="status"><?= esc($message) ?></p>
        <?php endif; ?>

        <form action="<?= site_url('proses-login') ?>" method="post">
            <?= csrf_field() ?>
            <label for="username">Username</label>
            <input id="username" type="text" name="username" value="<?= esc(old('username')) ?>" autocomplete="username" required autofocus>

            <label for="password">Password</label>
            <input id="password" type="password" name="password" autocomplete="current-password" required>

            <button type="submit">Login</button>
        </form>
    </main>
</body>
</html>