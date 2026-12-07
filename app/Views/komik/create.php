<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
<div class="container">
    <a href="/komik" class="back-link">&larr; Kembali ke Daftar Komik</a>

    <section class="portal-panel form-panel" aria-labelledby="create-heading">
        <div class="portal-panel-header">
            <div class="portal-panel-title-wrap">
                <span class="portal-title-marker" aria-hidden="true"></span>
                <div>
                    <h1 id="create-heading" class="portal-panel-title">Tambah Data Komik</h1>
                    <p class="portal-panel-subtitle">Lengkapi informasi komik baru untuk ditambahkan ke katalog.</p>
                </div>
            </div>
        </div>

        <div class="portal-panel-body">
            <form action="/komik/save" method="post" enctype="multipart/form-data">
                <?= csrf_field(); ?>

                <div class="mb-3">
                    <label for="judul" class="form-label">Judul Komik</label>
                    <input
                        type="text"
                        class="form-control <?= ($validation->hasError('judul')) ? 'is-invalid' : ''; ?>"
                        id="judul"
                        name="judul"
                        value="<?= esc(old('judul')); ?>"
                        placeholder="Contoh: Horimiya"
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
                            value="<?= esc(old('penulis')); ?>"
                            placeholder="Nama penulis">
                    </div>
                    <div class="col-md-6">
                        <label for="penerbit" class="form-label">Penerbit</label>
                        <input
                            type="text"
                            class="form-control"
                            id="penerbit"
                            name="penerbit"
                            value="<?= esc(old('penerbit')); ?>"
                            placeholder="Nama penerbit">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="sampul" class="form-label">Gambar Sampul</label>
                    <input
                        type="file"
                        class="form-control <?= ($validation->hasError('sampul')) ? 'is-invalid' : ''; ?>"
                        id="sampul"
                        name="sampul"
                        accept="image/jpeg,image/png,image/webp"
                        required>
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
                        placeholder="Tuliskan ringkasan singkat cerita komik..."><?= esc(old('sinopsis')); ?></textarea>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn-accent">Simpan Komik</button>
                    <a href="/komik" class="btn-dark-outline">Batal</a>
                </div>
            </form>
        </div>
    </section>
</div>
<?= $this->endSection(); ?>
