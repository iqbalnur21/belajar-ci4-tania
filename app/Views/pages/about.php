<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="editorial-header">
        <div>
            <h1 class="editorial-title">Tentang Tania Kirana</h1>
            <p class="editorial-subtitle">Profil singkat pengelola koleksi dan layanan baca komik.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <article class="detail-panel">
                <h2 class="h4 mb-3">Halo, saya Tania Amanda Kirana Sembiring</h2>
                <p class="detail-synopsis mb-4">
                    Saya membuka jasa baca dan koleksi komik dunia. Melalui katalog web ini, pembaca dapat menelusuri daftar judul yang tersedia, melihat informasi penulis dan penerbit, serta memantau koleksi terbaru dengan lebih rapi.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="/komik" class="btn-accent">Lihat Koleksi Komik</a>
                    <a href="/pages/contact" class="btn-ink-outline">Hubungi Saya</a>
                </div>
            </article>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
