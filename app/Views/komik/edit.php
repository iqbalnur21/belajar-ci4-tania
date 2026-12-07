<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container">
    <a href="/komik/<?= esc($komik['slug']); ?>" class="back-link">&larr; Kembali ke Detail Komik</a>

    <section class="portal-panel form-panel" aria-labelledby="edit-heading">
        <div class="portal-panel-header">
            <div class="portal-panel-title-wrap">
                <span class="portal-title-marker" aria-hidden="true"></span>
                <div>
                    <h1 id="edit-heading" class="portal-panel-title">Ubah Data Komik</h1>
                    <p class="portal-panel-subtitle">Perbarui informasi untuk <?= esc($komik['judul']); ?>.</p>
                </div>
            </div>
        </div>

        <div class="portal-panel-body">
            <form action="/komik/update/<?= esc($komik['id']); ?>" method="post" enctype="multipart/form-data">
                <?= csrf_field(); ?>
                <input type="hidden" name="sampulLama" value="<?= esc($komik['sampul']); ?>">

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Komik</label>
                    <input
                        type="text"
                        class="form-control <?= ($validation->hasError('judul')) ? 'is-invalid' : ''; ?>"
                        id="judul"
                        name="judul"
                        value="<?= esc(old('judul') ?? $komik['judul']); ?>"
                        autofocus
                        required>
                    <div class="invalid-feedback">
                        <?= esc($validation->getError('judul')); ?>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="penulis" class="form-label">Penulis</label>
                        <input
                            type="text"
                            class="form-control"
                            id="penulis"
                            name="penulis"
                            value="<?= esc(old('penulis') ?? $komik['penulis']); ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="penerbit" class="form-label">Penerbit</label>
                        <input
                            type="text"
                            class="form-control"
                            id="penerbit"
                            name="penerbit"
                            value="<?= esc(old('penerbit') ?? $komik['penerbit']); ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="sampul" class="form-label">Ganti Gambar Sampul (opsional)</label>
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <img
                            src="/img/<?= rawurlencode($komik['sampul']); ?>"
                            alt="Sampul saat ini untuk <?= esc($komik['judul']); ?>"
                            class="comic-thumb"
                            width="72"
                            height="100">
                        <div class="small" style="color: var(--ink-secondary);">
                            File saat ini: <strong style="color: var(--ink-primary);"><?= esc($komik['sampul']); ?></strong><br>
                            Biarkan kosong jika tidak ingin mengganti sampul.
                        </div>
                    </div>
                    <input
                        type="file"
                        class="form-control <?= ($validation->hasError('sampul')) ? 'is-invalid' : ''; ?>"
                        id="sampul"
                        name="sampul"
                        accept="image/jpeg,image/png,image/webp">
                    <div class="invalid-feedback">
                        <?= esc($validation->getError('sampul')); ?>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="sinopsis" class="form-label">Sinopsis</label>
                    <textarea
                        class="form-control"
                        id="sinopsis"
                        name="sinopsis"
                        rows="4"
                        placeholder="Tuliskan ringkasan singkat cerita komik..."><?= esc(old('sinopsis') ?? ($komik['sinopsis'] ?? '')); ?></textarea>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn-accent">Simpan Perubahan</button>
                    <a href="/komik/<?= esc($komik['slug']); ?>" class="btn-dark-outline">Batal</a>
                </div>
            </form>
        </div>
    </section>
</div>
<?= $this->endSection(); ?>
