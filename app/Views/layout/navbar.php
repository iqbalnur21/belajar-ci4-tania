<?php
$currentUri  = trim(uri_string(), '/');
$isHome      = ($currentUri === '' || $currentUri === 'pages');
$isAbout     = ($currentUri === 'pages/about');
$isContact   = ($currentUri === 'pages/contact');
$isCreate    = ($currentUri === 'komik/create');
$isKomikList = ($currentUri === 'komik' || (str_starts_with($currentUri, 'komik/') && ! $isCreate));
$searchQuery = service('request')->getGet('q') ?? '';
?>
<div class="topbar-dark">
    <div class="container">
        <div class="topbar-inner">
            <a class="site-brand" href="/">
                <span class="brand-mark" aria-hidden="true">TK</span>
                <span class="brand-stack">
                    <span class="brand-name">TANIA <span class="brand-accent-text">KOMIK</span></span>
                    <span class="brand-tagline">Katalog Koleksi Komik</span>
                </span>
            </a>

            <form action="/komik" method="get" class="header-search" role="search">
                <label for="header-search-input" class="visually-hidden">Cari komik</label>
                <input
                    type="search"
                    id="header-search-input"
                    name="q"
                    value="<?= esc($searchQuery); ?>"
                    class="header-search-input"
                    placeholder="Cari judul, penulis, atau penerbit...">
                <button type="submit" class="header-search-btn" aria-label="Cari komik">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>

<nav class="navbar navbar-expand-lg orange-nav" aria-label="Navigasi utama">
    <div class="container">
        <span class="d-lg-none orange-nav-label">Menu</span>
        <button class="navbar-toggler orange-toggler ms-auto" type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNavMain"
            aria-controls="navbarNavMain"
            aria-expanded="false"
            aria-label="Buka menu navigasi">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNavMain">
            <div class="navbar-nav orange-nav-links">
                <a class="nav-link <?= $isHome ? 'active' : '' ?>" <?= $isHome ? 'aria-current="page"' : '' ?> href="/">Beranda</a>
                <a class="nav-link <?= $isKomikList ? 'active' : '' ?>" <?= $isKomikList ? 'aria-current="page"' : '' ?> href="/komik">Daftar Komik</a>
                <a class="nav-link <?= $isCreate ? 'active' : '' ?>" <?= $isCreate ? 'aria-current="page"' : '' ?> href="/komik/create">Tambah Komik</a>
                <a class="nav-link <?= $isAbout ? 'active' : '' ?>" <?= $isAbout ? 'aria-current="page"' : '' ?> href="/pages/about">Tentang</a>
                <a class="nav-link <?= $isContact ? 'active' : '' ?>" <?= $isContact ? 'aria-current="page"' : '' ?> href="/pages/contact">Kontak</a>
            </div>
        </div>
    </div>
</nav>
