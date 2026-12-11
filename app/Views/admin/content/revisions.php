<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
    <div>
        <h5 class="sec mb-1">Riwayat Revisi</h5>
        <div class="text-muted small"><?= esc($row['title']) ?> · Maksimal 5 revisi terbaru</div>
    </div>
    <a class="btn btn-outline-secondary btn-sm" href="<?= base_url("admin/{$cfg['route']}/{$row['id']}/edit") ?>">
        <i class="bi bi-arrow-left"></i> Kembali ke Editor
    </a>
</div>

<?php if (! $revisions): ?>
    <div class="card p-4 text-center text-muted">Belum ada revisi tersimpan. Perubahan berikutnya akan tersimpan otomatis saat editor terbuka.</div>
<?php else: ?>
    <div class="d-grid gap-3">
        <?php foreach ($revisions as $revision): ?>
        <article class="card p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                <div>
                    <div class="fw-semibold"><?= esc($revision['snapshot']['title'] ?? '(Tanpa judul)') ?></div>
                    <div class="text-muted small mt-1">
                        <?= esc($revision['created_at']) ?> · <?= esc($revision['editor'] ?? 'Pengguna') ?>
                    </div>
                </div>
                <?php if (can($cfg['route'] . '.edit')): ?>
                <form action="<?= base_url("admin/{$cfg['route']}/{$row['id']}/revisions/{$revision['id']}/restore") ?>" method="post" class="m-0" onsubmit="return confirm('Pulihkan revisi ini? Konten editor saat ini akan diganti.')">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-primary" type="submit"><i class="bi bi-clock-history"></i> Pulihkan Revisi</button>
                </form>
                <?php endif; ?>
            </div>
            <p class="small text-muted mt-3 mb-0">
                <?= esc(mb_substr(trim(strip_tags((string) ($revision['snapshot']['content'] ?? ''))), 0, 260)) ?>
            </p>
        </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
