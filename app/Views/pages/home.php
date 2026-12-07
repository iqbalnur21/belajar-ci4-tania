<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="container">
    <section class="home-hero" aria-labelledby="home-heading">
        <h1 id="home-heading" class="home-hero-title">Koleksi Komik Tania Kirana</h1>
        <p class="home-hero-lead">
            Jasa baca dan katalog koleksi komik pilihan. Jelajahi judul yang tersedia, baca sinopsis, atau kelola daftar bacaan langsung dari sini.
        </p>
        <div class="d-flex flex-wrap align-items-center gap-3">
            <a href="/komik" class="btn-accent">Buka Daftar Komik</a>
            <a href="/komik/create" class="btn-ink-outline">Tambah Komik Baru</a>
        </div>
    </section>

    <section aria-labelledby="koleksi-terbaru-heading">
        <div class="d-flex flex-wrap align-items-baseline justify-content-between gap-2 mb-4">
            <div>
                <h2 id="koleksi-terbaru-heading" class="h3 mb-1">Sorotan Koleksi</h2>
                <p class="home-catalog-count mb-0">
                    Menampilkan <?= isset($komik) ? count($komik) : 0; ?> dari <?= esc($totalKomik ?? 0); ?> judul di database.
                </p>
            </div>
            <a href="/komik" class="back-link mb-0">Lihat semua komik &rarr;</a>
        </div>

        <?php if (! empty($komik)) : ?>
            <div class="row g-4">
                <?php foreach ($komik as $idx => $k) : ?>
                    <div class="col-6 col-md-3">
                        <a href="/komik/<?= esc($k['slug']); ?>" class="shelf-card">
                            <img
                                src="/img/<?= rawurlencode($k['sampul']); ?>"
                                alt="Sampul komik <?= esc($k['judul']); ?>"
                                class="shelf-card-cover"
                                width="300"
                                height="400"
                                <?= $idx === 0 ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
                            <div class="shelf-card-body">
                                <h3 class="shelf-card-title"><?= esc($k['judul']); ?></h3>
                                <p class="shelf-card-author">
                                    <?= ! empty(trim((string) $k['penulis'])) ? esc($k['penulis']) : 'Penulis belum diisi'; ?>
                                </p>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="editorial-surface empty-state">
                <h3>Belum ada koleksi komik</h3>
                <p>Mulai tambahkan komik pertama Anda untuk menampilkannya di halaman utama.</p>
                <a href="/komik/create" class="btn-accent">Tambah Komik</a>
            </div>
        <?php endif; ?>
    </section>
</div>
<?= $this->endSection(); ?>
