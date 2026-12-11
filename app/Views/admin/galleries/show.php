<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
    <div>
        <a href="<?= base_url('admin/galleries') ?>" class="small text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke album</a>
        <h5 class="sec mb-1 mt-2"><?= esc($album['title']) ?></h5>
        <p class="text-muted small mb-0"><?= esc($album['description'] ?? '') ?></p>
    </div>
    <form action="<?= base_url('admin/galleries/' . (int) $album['id'] . '/status') ?>" method="post" class="d-flex gap-2 align-items-center">
        <?= csrf_field() ?>
        <select name="status" class="form-select form-select-sm" aria-label="Status album">
            <option value="draft" <?= $album['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
            <?php if (can('media.publish') || $album['status'] === 'publish'): ?>
                <option value="publish" <?= $album['status'] === 'publish' ? 'selected' : '' ?>>Terbit</option>
            <?php endif; ?>
        </select>
        <button class="btn btn-sm btn-outline-primary" type="submit">Simpan status</button>
    </form>
</div>

<div class="card p-3 p-md-4 mb-3">
    <form action="<?= base_url('admin/galleries/' . (int) $album['id'] . '/images') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <label for="galleryPhotos" class="form-label fw-semibold">Tambah foto</label>
        <input id="galleryPhotos" type="file" name="photos[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple required>
        <div class="form-text">JPG, PNG, atau WebP. Maksimal 10 MB per foto.</div>
        <button class="btn btn-primary btn-sm mt-3" type="submit"><i class="bi bi-cloud-arrow-up"></i> Unggah foto</button>
    </form>
</div>

<?php if (! $photos): ?>
    <div class="card p-4 text-center text-muted">Album belum memiliki foto.</div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($photos as $photo): ?>
            <div class="col-6 col-md-4 col-xl-3">
                <article class="card h-100 overflow-hidden">
                    <img src="<?= base_url('uploads/media/' . rawurlencode($photo['file_name'])) ?>" alt="<?= esc($photo['alt_text']) ?>" style="width:100%;height:180px;object-fit:cover">
                    <div class="card-body p-2">
                        <div class="small text-truncate" title="<?= esc($photo['original_name']) ?>"><?= esc($photo['original_name']) ?></div>
                        <form action="<?= base_url('admin/galleries/' . (int) $album['id'] . '/photos/' . (int) $photo['item_id'] . '/remove') ?>" method="post" class="mt-2" onsubmit="return confirm('Lepaskan foto ini dari album?')">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-x-circle"></i> Lepas dari album</button>
                        </form>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
