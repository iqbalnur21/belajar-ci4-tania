<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="editorial-header">
        <div>
            <h1 class="editorial-title">Daftar Komik</h1>
            <p class="editorial-subtitle">
                <?= isset($komik) ? count($komik) : 0; ?> judul tersimpan dalam koleksi.
            </p>
        </div>
        <a href="/komik/create" class="btn-accent">Tambah Komik</a>
    </div>

    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="editorial-alert" role="status">
            <?= esc(session()->getFlashdata('pesan')); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($komik) && ! empty($komik)) : ?>
        <div class="catalog-wrap">
            <table class="catalog-table">
                <thead>
                    <tr>
                        <th scope="col" style="width: 64px;">No</th>
                        <th scope="col" style="width: 108px;">Sampul</th>
                        <th scope="col">Judul &amp; Ringkasan</th>
                        <th scope="col" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; ?>
                    <?php foreach ($komik as $k) : ?>
                        <?php
                        $metaParts = array_filter([
                            trim((string) ($k['penulis'] ?? '')),
                            trim((string) ($k['penerbit'] ?? '')),
                        ]);
                        ?>
                        <tr>
                            <th scope="row" class="catalog-num"><?= $i++; ?></th>
                            <td class="col-cover">
                                <img
                                    src="/img/<?= rawurlencode($k['sampul']); ?>"
                                    alt="Sampul komik <?= esc($k['judul']); ?>"
                                    class="comic-thumb"
                                    width="72"
                                    height="100"
                                    <?= $i === 2 ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
                            </td>
                            <td>
                                <a href="/komik/<?= esc($k['slug']); ?>" class="comic-row-title">
                                    <?= esc($k['judul']); ?>
                                </a>
                                <?php if (! empty($metaParts)) : ?>
                                    <div class="comic-row-meta"><?= esc(implode(' · ', $metaParts)); ?></div>
                                <?php else : ?>
                                    <div class="comic-row-meta">Penulis &amp; penerbit belum diisi</div>
                                <?php endif; ?>
                                <?php if (! empty($k['sinopsis'])) : ?>
                                    <p class="comic-row-synopsis"><?= esc($k['sinopsis']); ?></p>
                                <?php endif; ?>
                            </td>
                            <td class="col-action">
                                <a href="/komik/<?= esc($k['slug']); ?>" class="btn-ink-outline">Lihat Detail</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else : ?>
        <div class="editorial-surface empty-state">
            <h2>Belum ada komik di koleksi</h2>
            <p>Tambahkan judul komik pertama Anda untuk mulai menyusun daftar bacaan.</p>
            <a href="/komik/create" class="btn-accent">Tambah Komik Pertama</a>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
