<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="container">
    <div class="editorial-header">
        <div>
            <h1 class="editorial-title">Hubungi Kami</h1>
            <p class="editorial-subtitle">Silakan hubungi melalui informasi kontak atau formulir pesan di bawah ini.</p>
        </div>
    </div>

    <?php if (session()->getFlashdata('contact_pesan')) : ?>
        <div class="editorial-alert" role="status">
            <?= esc(session()->getFlashdata('contact_pesan')); ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-5">
            <aside class="detail-panel h-100" aria-labelledby="info-kontak-heading">
                <h2 id="info-kontak-heading" class="h4 mb-4">Informasi Kontak</h2>

                <dl class="mb-0">
                    <div class="mb-3 pb-3 border-bottom">
                        <dt class="meta-label">Alamat</dt>
                        <dd class="meta-value mb-0">Pekanbaru, Riau, Indonesia</dd>
                    </div>
                    <div class="mb-3 pb-3 border-bottom">
                        <dt class="meta-label">Telepon</dt>
                        <dd class="meta-value mb-0">
                            <a href="tel:+6281234567890" class="text-decoration-none text-reset">+62 812-3456-7890</a>
                        </dd>
                    </div>
                    <div class="mb-3 pb-3 border-bottom">
                        <dt class="meta-label">Email</dt>
                        <dd class="meta-value mb-0">
                            <a href="mailto:info@mywebsite.com" class="text-decoration-none text-reset">info@mywebsite.com</a>
                        </dd>
                    </div>
                    <div>
                        <dt class="meta-label">Jam Operasional</dt>
                        <dd class="meta-value mb-0">Senin - Jumat, 08.00 - 17.00 WIB</dd>
                    </div>
                </dl>
            </aside>
        </div>

        <div class="col-lg-7">
            <div class="detail-panel">
                <h2 class="h4 mb-4">Kirim Pesan</h2>

                <form action="/pages/contact" method="post">
                    <?= csrf_field(); ?>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="contact-nama" class="form-label fw-semibold">Nama</label>
                            <input
                                type="text"
                                id="contact-nama"
                                name="nama"
                                class="form-control"
                                placeholder="Nama lengkap Anda"
                                required>
                        </div>
                        <div class="col-md-6">
                            <label for="contact-email" class="form-label fw-semibold">Email</label>
                            <input
                                type="email"
                                id="contact-email"
                                name="email"
                                class="form-control"
                                placeholder="email@example.com"
                                required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="contact-subject" class="form-label fw-semibold">Subjek</label>
                        <input
                            type="text"
                            id="contact-subject"
                            name="subject"
                            class="form-control"
                            placeholder="Topik pesan Anda"
                            required>
                    </div>

                    <div class="mb-4">
                        <label for="contact-pesan" class="form-label fw-semibold">Pesan</label>
                        <textarea
                            id="contact-pesan"
                            name="pesan"
                            class="form-control"
                            rows="5"
                            placeholder="Tuliskan pesan Anda di sini..."
                            required></textarea>
                    </div>

                    <button type="submit" class="btn-accent">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
