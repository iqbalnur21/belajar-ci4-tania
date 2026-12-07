<!doctype html>
<html lang="id" data-bs-theme="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Tania Kirana | Koleksi Komik'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="/css/style.css">
</head>

<body class="site-body">
    <a class="skip-link" href="#main-content">Lewati ke konten utama</a>

    <header class="site-header">
        <?= $this->include('layout/navbar'); ?>
    </header>

    <main id="main-content" class="site-main">
        <?= $this->renderSection('content'); ?>
    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-inner">
                <div>
                    <span class="footer-brand">TANIA <span class="brand-accent-text">KOMIK</span></span>
                    <p class="footer-note mb-0">Jasa baca dan koleksi komik dunia oleh Tania Amanda Kirana Sembiring.</p>
                </div>
                <nav class="footer-links" aria-label="Navigasi footer">
                    <a href="/">Beranda</a>
                    <a href="/komik">Daftar Komik</a>
                    <a href="/komik/create">Tambah Komik</a>
                    <a href="/pages/about">Tentang</a>
                    <a href="/pages/contact">Kontak</a>
                </nav>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous" defer></script>
</body>

</html>
