<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="container">
    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="portal-alert" role="status">
            <?= esc(session()->getFlashdata('pesan')); ?>
        </div>
    <?php endif; ?>

    <section class="portal-panel" aria-labelledby="daftar-komik-heading">
        <div class="portal-panel-header">
            <div class="portal-panel-title-wrap">
                <span class="portal-title-marker" aria-hidden="true"></span>
                <div>
                    <h1 id="daftar-komik-heading" class="portal-panel-title">Daftar Komik</h1>
                    <p class="portal-panel-subtitle">
                        <?php if (! empty($keyword)) : ?>
                            Ditemukan <?= isset($komik) ? count($komik) : 0; ?> hasil untuk "<?= esc($keyword); ?>"
                        <?php else : ?>
                            <?= isset($komik) ? count($komik) : 0; ?> judul tersimpan dalam koleksi
                        <?php endif; ?>
                    </p>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <?php if (! empty($keyword)) : ?>
                    <a href="/komik" class="btn-dark-outline">Reset Pencarian</a>
                <?php endif; ?>
                <a href="/komik/create" class="btn-accent">Tambah Komik</a>
            </div>
        </div>

        <div class="portal-panel-body">
            <?php if (isset($komik) && ! empty($komik)) : ?>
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
                                <h2 class="poster-title"><?= esc($k['judul']); ?></h2>
                                <p class="poster-meta">
                                    <?= ! empty(trim((string) ($k['penulis'] ?? ''))) ? esc($k['penulis']) : 'Penulis belum diisi'; ?>
                                </p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php elseif (! empty($keyword)) : ?>
                <div class="empty-state">
                    <h2>Tidak ada komik yang cocok</h2>
                    <p>Pencarian "<?= esc($keyword); ?>" tidak ditemukan pada judul, penulis, maupun penerbit.</p>
                    <a href="/komik" class="btn-accent">Tampilkan Semua Komik</a>
                </div>
            <?php else : ?>
                <div class="empty-state">
                    <h2>Belum ada komik di koleksi</h2>
                    <p>Tambahkan judul komik pertama Anda untuk mulai menyusun daftar bacaan.</p>
                    <a href="/komik/create" class="btn-accent">Tambah Komik Pertama</a>
                </div>
            <?php endif; ?>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
