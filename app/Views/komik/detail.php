<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container">
    <a href="/komik" class="back-link">&larr; Kembali ke Daftar Komik</a>

    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="portal-alert" role="status">
            <?= esc(session()->getFlashdata('pesan')); ?>
        </div>
    <?php endif; ?>

    <article class="portal-panel">
        <div class="portal-panel-header">
            <div class="portal-panel-title-wrap">
                <span class="portal-title-marker" aria-hidden="true"></span>
                <span class="portal-panel-title">Detail Komik</span>
            </div>
        </div>

        <div class="portal-panel-body">
            <div class="row g-4 align-items-start">
                <div class="col-md-4 col-lg-3 text-center text-md-start">
                    <div class="detail-cover-frame">
                        <img
                            src="/img/<?= rawurlencode($komik['sampul']); ?>"
                            class="detail-cover"
                            alt="Sampul komik <?= esc($komik['judul']); ?>"
                            width="280"
                            height="373"
                            fetchpriority="high">
                    </div>
                </div>

                <div class="col-md-8 col-lg-9">
                    <h1 class="detail-title"><?= esc($komik['judul']); ?></h1>

                    <div class="detail-meta-grid">
                        <div>
                            <span class="meta-label">Penulis</span>
                            <span class="meta-value">
                                <?= ! empty(trim((string) $komik['penulis'])) ? esc($komik['penulis']) : 'Belum diisi'; ?>
                            </span>
                        </div>
                        <div>
                            <span class="meta-label">Penerbit</span>
                            <span class="meta-value">
                                <?= ! empty(trim((string) $komik['penerbit'])) ? esc($komik['penerbit']) : 'Belum diisi'; ?>
                            </span>
                        </div>
                    </div>

                    <section aria-labelledby="sinopsis-heading">
                        <h2 id="sinopsis-heading" class="h5 mb-2">Sinopsis</h2>
                        <?php if (! empty(trim((string) ($komik['sinopsis'] ?? '')))) : ?>
                            <p class="detail-synopsis mb-0"><?= esc($komik['sinopsis']); ?></p>
                        <?php else : ?>
                            <p class="detail-synopsis mb-0">Sinopsis untuk komik ini belum ditambahkan.</p>
                        <?php endif; ?>
                    </section>

                    <div class="detail-actions">
                        <a href="/komik/edit/<?= esc($komik['slug']); ?>" class="btn-edit">Edit Komik</a>

                        <form action="/komik/<?= esc($komik['id']); ?>" method="post" class="d-inline">
                            <?= csrf_field(); ?>
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn-delete" onclick="return confirm('Hapus komik <?= esc($komik['judul'], 'js'); ?> dari koleksi?')">
                                Hapus Komik
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </article>
</div>
<?= $this->endSection(); ?>
