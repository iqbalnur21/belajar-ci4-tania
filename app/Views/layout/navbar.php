<?php
$currentUri = trim(uri_string(), '/');
$isHome     = ($currentUri === '' || $currentUri === 'pages');
$isAbout    = ($currentUri === 'pages/about');
$isContact  = ($currentUri === 'pages/contact');
$isKomik    = ($currentUri === 'komik' || str_starts_with($currentUri, 'komik/'));
?>
<nav class="navbar navbar-expand-lg site-navbar" aria-label="Navigasi utama">
    <div class="container">
        <a class="navbar-brand site-brand" href="/">
            <span class="brand-mark" aria-hidden="true">TK</span>
            <span>Tania Kirana</span>
        </a>

        <button class="navbar-toggler site-toggler" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNavMain"
            aria-controls="navbarNavMain"
            aria-expanded="false"
            aria-label="Buka menu navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNavMain">
            <div class="navbar-nav ms-auto site-nav-links">
                <a class="nav-link <?= $isHome ? 'active' : '' ?>" <?= $isHome ? 'aria-current="page"' : '' ?> href="/">Home</a>
                <a class="nav-link <?= $isKomik ? 'active' : '' ?>" <?= $isKomik ? 'aria-current="page"' : '' ?> href="/komik">Komik</a>
                <a class="nav-link <?= $isAbout ? 'active' : '' ?>" <?= $isAbout ? 'aria-current="page"' : '' ?> href="/pages/about">About</a>
                <a class="nav-link <?= $isContact ? 'active' : '' ?>" <?= $isContact ? 'aria-current="page"' : '' ?> href="/pages/contact">Contact</a>
            </div>
        </div>
    </div>
</nav>
