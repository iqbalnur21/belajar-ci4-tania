<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="container">
    <section class="portal-panel" aria-labelledby="about-heading">
        <div class="portal-panel-header">
            <div class="portal-panel-title-wrap">
                <span class="portal-title-marker" aria-hidden="true"></span>
                <div>
                    <h1 id="about-heading" class="portal-panel-title">Tentang Tania Kirana</h1>
                    <p class="portal-panel-subtitle">Profil singkat pengelola koleksi dan layanan baca komik.</p>
                </div>
            </div>
        </div>

        <div class="portal-panel-body">
            <h2 class="h4 mb-3">Halo, saya Tania Amanda Kirana Sembiring</h2>
            <p class="detail-synopsis mb-4">
                Saya membuka jasa baca dan koleksi komik dunia. Melalui katalog web ini, pembaca dapat menelusuri daftar judul yang tersedia, mencari berdasarkan penulis atau penerbit, serta memantau koleksi terbaru dengan lebih nyaman.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="/komik" class="btn-accent">Lihat Koleksi Komik</a>
                <a href="/pages/contact" class="btn-dark-outline">Hubungi Saya</a>
            </div>
        </div>
    </section>
</div>
<?= $this->endSection(); ?>
