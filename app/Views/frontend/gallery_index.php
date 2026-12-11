<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<section class="gallery-page" style="max-width:1180px;margin:0 auto;padding:clamp(2rem,6vw,5rem) 1.25rem 5rem">
    <header style="margin-bottom:2rem">
        <p style="color:#d18a28;font-weight:700;letter-spacing:.12em;text-transform:uppercase;margin-bottom:.5rem">Dokumentasi Sekolah</p>
        <h1 style="font-size:clamp(2rem,5vw,3.5rem);margin:0 0 .75rem">Galeri Kegiatan</h1>
        <p style="max-width:680px;color:#667085;margin:0">Momen pembelajaran, prestasi, dan kegiatan warga SMK SMTI Banda Aceh.</p>
    </header>

    <?php if (! $albums): ?>
        <div style="padding:2rem;border:1px solid #e6eaf0;border-radius:1rem;color:#667085;background:#fff">Belum ada album kegiatan yang dipublikasikan.</div>
    <?php else: ?>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,260px),1fr));gap:1.25rem">
            <?php foreach ($albums as $album): ?>
                <a href="<?= base_url('galeri/' . rawurlencode($album['slug'])) ?>" style="display:block;text-decoration:none;color:inherit;border:1px solid #e6eaf0;border-radius:1rem;overflow:hidden;background:#fff;box-shadow:0 10px 28px rgba(0,30,70,.07)">
                    <?php if ($album['cover_file']): ?>
                        <img src="<?= base_url('uploads/media/' . rawurlencode($album['cover_file'])) ?>" alt="<?= esc($album['title']) ?>" loading="lazy" style="width:100%;height:220px;object-fit:cover">
                    <?php else: ?>
                        <div style="height:220px;display:grid;place-items:center;background:linear-gradient(135deg,#e9f2fb,#f9f2e6);color:#315578"><span>Belum ada foto</span></div>
                    <?php endif; ?>
                    <div style="padding:1.1rem 1.2rem 1.3rem">
                        <h2 style="font-size:1.2rem;margin:0 0 .45rem"><?= esc($album['title']) ?></h2>
                        <p style="color:#667085;margin:0 0 .9rem"><?= esc(mb_strimwidth(strip_tags((string) ($album['description'] ?? '')), 0, 130, '…')) ?></p>
                        <span style="font-size:.9rem;color:#174e83;font-weight:700"><?= (int) $album['photo_count'] ?> foto <span aria-hidden="true">→</span></span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
