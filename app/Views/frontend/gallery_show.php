<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<section style="max-width:1180px;margin:0 auto;padding:clamp(2rem,6vw,5rem) 1.25rem 5rem">
    <a href="<?= base_url('galeri') ?>" style="display:inline-block;margin-bottom:1.5rem;color:#174e83;text-decoration:none;font-weight:700">← Kembali ke Galeri</a>
    <header style="margin-bottom:2rem">
        <p style="color:#d18a28;font-weight:700;letter-spacing:.12em;text-transform:uppercase;margin-bottom:.5rem">Galeri Kegiatan</p>
        <h1 style="font-size:clamp(2rem,5vw,3.5rem);margin:0 0 .75rem"><?= esc($album['title']) ?></h1>
        <?php if ($album['description']): ?><p style="max-width:760px;color:#667085;margin:0"><?= esc($album['description']) ?></p><?php endif; ?>
    </header>
    <?php if (! $photos): ?>
        <div style="padding:2rem;border:1px solid #e6eaf0;border-radius:1rem;color:#667085;background:#fff">Foto untuk album ini belum tersedia.</div>
    <?php else: ?>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,250px),1fr));gap:1rem">
            <?php foreach ($photos as $photo): ?>
                <figure style="margin:0;border-radius:1rem;overflow:hidden;background:#f2f4f7">
                    <img src="<?= base_url('uploads/media/' . rawurlencode($photo['file_name'])) ?>" alt="<?= esc($photo['alt_text'] ?: $album['title']) ?>" loading="lazy" style="width:100%;height:280px;object-fit:cover;display:block">
                    <?php if ($photo['caption']): ?><figcaption style="padding:.75rem 1rem;color:#475467"><?= esc($photo['caption']) ?></figcaption><?php endif; ?>
                </figure>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
