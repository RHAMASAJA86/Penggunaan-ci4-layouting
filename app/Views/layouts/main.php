<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'SIAKAD') ?></title>
    <link rel="preload" as="image" href="<?= base_url('images/logo-itm-putih.png') ?>">
    <style>
        html { overflow-y: scroll; }
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; color: #243247; min-height: 100vh; display: flex; flex-direction: column; }
        header { background: #173b65; color: white; padding: 20px; }
        header h2, header p { margin: 0 0 6px; }
        .site-brand { position: relative; display: flex; align-items: center; min-height: 76px; gap: 16px; width: 100%; }
        .logo { display: block; flex: 0 0 auto; width: 190px; max-width: 40vw; height: auto; object-fit: contain; }
        .site-brand-text { position: absolute; left: 50%; min-width: 0; transform: translateX(-50%); text-align: center; }
        .site-brand-text h2 { color: white; margin: 0 0 5px; }
        .site-brand-text p { color: #dbeafe; margin: 0; }
        nav { display: flex; justify-content: center; align-items: center; flex-wrap: wrap; gap: 20px; background: #24588b; padding: 12px 20px; }
        nav a { color: white; text-decoration: none; }
        nav a:hover { text-decoration: underline; }
        main { flex: 1; padding: 25px; min-height: 350px; background: white; margin: 20px; border-radius: 6px; transition: opacity 0.15s ease; }
        main.is-loading { opacity: 0.45; }
        footer { background: #173b65; color: white; padding: 15px; text-align: center; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #e9eff6; }
        .page-heading { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 18px; }
        .page-heading h2 { margin: 0; }
        .button, button { display: inline-block; border: 0; border-radius: 4px; padding: 9px 13px; background: #24588b; color: white; text-decoration: none; font: inherit; cursor: pointer; }
        .button:hover, button:hover { background: #173b65; }
        .button-danger { background: #b42318; }
        .inline-form { display: inline; }
        .actions { white-space: nowrap; }
        .alert { padding: 12px 14px; border-radius: 4px; margin: 14px 0; }
        .alert-success { color: #14532d; background: #dcfce7; }
        .alert-error { color: #7f1d1d; background: #fee2e2; }
        .form-card { max-width: 620px; }
        .form-group { margin: 16px 0; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 6px; }
        .form-group input { box-sizing: border-box; width: 100%; padding: 10px; border: 1px solid #b8c3d1; border-radius: 4px; font: inherit; }
        .field-error { color: #b42318; margin: 5px 0 0; }
        @media (max-width: 640px) {
            header { padding: 16px; }
            .site-brand { align-items: center; flex-direction: column; gap: 10px; }
            .logo { width: 90px; max-width: 27vw; }
            .site-brand-text { position: static; transform: none; }
            .site-brand-text h2 { font-size: 16px; line-height: 1.25; }
            .site-brand-text p { font-size: 12px; }
            main { margin: 10px; padding: 16px; overflow-x: auto; }
            .page-heading { align-items: flex-start; flex-direction: column; }
            th, td { padding: 8px; }
        }
    </style>
</head>
<body>
    <header>
        <div class="site-brand">
            <img class="logo" src="<?= base_url('images/logo-itm-putih.png') ?>" alt="Lambang Institut Teknologi Mojosari Nganjuk" decoding="async" fetchpriority="high">
            <div class="site-brand-text">
                <h2>Sistem Informasi Akademik</h2>
                <p>Program Studi Sistem Informasi</p>
            </div>
        </div>
    </header>
    <nav>
        <a href="<?= site_url('/') ?>">Beranda</a>
        <?php if (session()->get('logged_in')): ?>
            <a href="<?= site_url('mahasiswa') ?>">Mahasiswa</a>
        <?php else: ?>
            <a href="<?= site_url('login') ?>">Login</a>
        <?php endif; ?>
        <?php if (session()->get('logged_in')): ?>
            <a href="<?= site_url('dosen') ?>">Dosen</a>
            <a href="<?= site_url('mata-kuliah') ?>">Mata Kuliah</a>
        <?php endif; ?>
        <a href="<?= site_url('tentang') ?>">Tentang</a>
    </nav>
    <main id="main-content">
        <?= $this->renderSection('content') ?>
    </main>
    <footer><p>Praktikum Pemrograman Web II - SIAKAD</p></footer>
    <!-- Script sederhana untuk mengganti isi main saat klik menu nav -->
    <script>
        const mainEl = document.getElementById('main-content');

        document.querySelectorAll('nav a[href]').forEach(link => {
            link.addEventListener('click', async (e) => {
                e.preventDefault();
                const url = link.href;
                mainEl.classList.add('is-loading');

                try {
                    const res = await fetch(url);
                    const html = await res.text();
                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const nextMain = doc.querySelector('#main-content');

                    if (!nextMain) return location.href = url;
                    mainEl.innerHTML = nextMain.innerHTML;
                    document.title = doc.title || document.title;
                    history.pushState(null, '', url);
                } catch {
                    location.href = url;
                } finally {
                    mainEl.classList.remove('is-loading');
                }
            });
        });
    </script>
</body>
</html>
