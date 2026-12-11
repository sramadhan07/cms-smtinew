<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
    <div>
        <h5 class="sec mb-1">Media Library</h5>
        <p class="text-muted small mb-0">Kelola gambar dan dokumen yang digunakan di website.</p>
    </div>
</div>

<div class="card p-3 p-md-4 mb-3">
    <form action="<?= base_url('admin/media/upload') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <label for="mediaFiles" class="form-label fw-semibold">Unggah file</label>
        <input id="mediaFiles" type="file" name="media[]" class="form-control" accept="image/jpeg,image/png,image/webp,application/pdf" multiple required>
        <div class="form-text">Gambar JPG, PNG, WebP maksimal 10 MB per file; PDF maksimal 20 MB. JPG/PNG akan dikonversi ke WebP bila server mendukungnya.</div>
        <button class="btn btn-primary btn-sm mt-3" type="submit"><i class="bi bi-cloud-arrow-up"></i> Unggah ke Pustaka</button>
    </form>
</div>

<form method="get" class="d-flex gap-2 mb-3">
    <input type="search" name="q" value="<?= esc($q) ?>" class="form-control" placeholder="Cari nama file, alt text, atau keterangan" aria-label="Cari media">
    <button class="btn btn-outline-primary" type="submit">Cari</button>
</form>

<?php if (! $items): ?>
    <div class="card p-4 text-center text-muted">Belum ada file media yang cocok.</div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($items as $item): ?>
        <div class="col-12 col-md-6 col-xl-4">
            <article class="card h-100 overflow-hidden">
                <div class="bg-body-secondary d-flex align-items-center justify-content-center" style="height:190px">
                    <?php if (str_starts_with($item['mime_type'], 'image/')): ?>
                        <img src="<?= base_url('uploads/media/' . rawurlencode($item['file_name'])) ?>" alt="<?= esc($item['alt_text']) ?>" style="width:100%;height:100%;object-fit:contain">
                    <?php else: ?>
                        <a href="<?= base_url('uploads/media/' . rawurlencode($item['file_name'])) ?>" target="_blank" rel="noopener noreferrer" class="text-center text-decoration-none">
                            <i class="bi bi-file-earmark-pdf text-danger" style="font-size:4rem"></i>
                            <span class="d-block small">Lihat PDF</span>
                        </a>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <div class="fw-semibold text-truncate" title="<?= esc($item['original_name']) ?>"><?= esc($item['original_name']) ?></div>
                    <div class="small text-muted mb-3"><?= esc(strtoupper($item['mime_type'])) ?> · <?= number_format(((int) $item['file_size']) / 1024, 0, ',', '.') ?> KB · <?= esc($item['created_at']) ?></div>
                    <form action="<?= base_url("admin/media/{$item['id']}/update") ?>" method="post">
                        <?= csrf_field() ?>
                        <label class="form-label small mb-1" for="alt-<?= (int) $item['id'] ?>">Alt text</label>
                        <input id="alt-<?= (int) $item['id'] ?>" name="alt_text" class="form-control form-control-sm mb-2" maxlength="255" value="<?= esc($item['alt_text']) ?>">
                        <label class="form-label small mb-1" for="caption-<?= (int) $item['id'] ?>">Keterangan</label>
                        <textarea id="caption-<?= (int) $item['id'] ?>" name="caption" class="form-control form-control-sm mb-2" rows="2" maxlength="5000"><?= esc($item['caption'] ?? '') ?></textarea>
                        <button class="btn btn-sm btn-outline-primary" type="submit">Simpan metadata</button>
                    </form>
                    <div class="input-group input-group-sm mt-3">
                        <input class="form-control media-url" readonly value="<?= esc(base_url('uploads/media/' . rawurlencode($item['file_name']))) ?>" aria-label="URL media">
                        <button class="btn btn-outline-secondary copy-media-url" type="button">Salin URL</button>
                    </div>
                    <form action="<?= base_url("admin/media/{$item['id']}/delete") ?>" method="post" class="mt-2" onsubmit="return confirm('Hapus file media ini? File yang digunakan konten tidak dapat dihapus.')">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash"></i> Hapus file</button>
                    </form>
                </div>
            </article>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="mt-3"><?= $pager->links() ?></div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.querySelectorAll('.copy-media-url').forEach(function (button) {
    button.addEventListener('click', async function () {
        var input = button.parentElement.querySelector('.media-url');
        try {
            await navigator.clipboard.writeText(input.value);
            button.textContent = 'Tersalin';
        } catch (error) {
            input.select();
            button.textContent = document.execCommand('copy') ? 'Tersalin' : 'Salin manual';
        }
    });
});
</script>
<?= $this->endSection() ?>
