<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="container">
    <section class="portal-banner" aria-labelledby="home-heading">
        <div>
            <h1 id="home-heading" class="portal-banner-title">
                Koleksi Komik <span class="brand-accent-text">Tania Kirana</span>
            </h1>
            <p class="portal-banner-lead">
                Jasa baca dan katalog koleksi komik dunia. Temukan judul favorit Anda, lihat detail penulis dan penerbit, atau tambahkan koleksi baru.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="/komik" class="btn-accent">Jelajahi Katalog</a>
            <a href="/komik/create" class="btn-dark-outline">Tambah Komik</a>
        </div>
    </section>

    <section class="portal-panel" aria-labelledby="sorotan-heading">
        <div class="portal-panel-header">
            <div class="portal-panel-title-wrap">
                <span class="portal-title-marker" aria-hidden="true"></span>
                <div>
                    <h2 id="sorotan-heading" class="portal-panel-title">Sorotan Koleksi</h2>
                    <p class="portal-panel-subtitle">
                        Menampilkan <?= isset($komik) ? count($komik) : 0; ?> dari <?= esc($totalKomik ?? 0); ?> judul tersedia
                    </p>
                </div>
            </div>
            <a href="/komik" class="btn-accent">Lihat Semua</a>
        </div>

        <div class="portal-panel-body">
            <?php if (! empty($komik)) : ?>
                <div class="poster-grid">
                    <?php foreach ($komik as $idx => $k) : ?>
                        <a href="/komik/<?= esc($k['slug']); ?>" class="poster-card">
                            <div class="poster-cover-box">
                                <img
                                    src="/img/<?= rawurlencode($k['sampul']); ?>"
                                    alt="Sampul komik <?= esc($k['judul']); ?>"
                                    class="poster-cover-img"
                                    width="300"
                                    height="400"
                                    <?= $idx === 0 ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
                                <?php if (! empty(trim((string) ($k['penerbit'] ?? '')))) : ?>
                                    <span class="poster-publisher-tag"><?= esc($k['penerbit']); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="poster-info">
                                <h3 class="poster-title"><?= esc($k['judul']); ?></h3>
                                <p class="poster-meta">
                                    <?= ! empty(trim((string) ($k['penulis'] ?? ''))) ? esc($k['penulis']) : 'Penulis belum diisi'; ?>
                                </p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="empty-state">
                    <h3>Belum ada komik di koleksi</h3>
                    <p>Tambahkan judul komik pertama Anda untuk menampilkannya di rak utama.</p>
                    <a href="/komik/create" class="btn-accent">Tambah Komik Pertama</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>
<?= $this->endSection(); ?>
