<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
    <div>
        <h5 class="sec mb-1">Galeri Kegiatan</h5>
        <p class="text-muted small mb-0">Kelola album dan foto kegiatan sekolah.</p>
    </div>
</div>

<div class="card p-3 p-md-4 mb-3">
    <h6 class="fw-semibold">Buat album</h6>
    <form action="<?= base_url('admin/galleries') ?>" method="post" class="row g-3">
        <?= csrf_field() ?>
        <div class="col-md-5">
            <label class="form-label" for="albumTitle">Nama album</label>
            <input id="albumTitle" name="title" class="form-control" maxlength="200" required value="<?= esc(old('title') ?? '') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="albumSlug">Slug (opsional)</label>
            <input id="albumSlug" name="slug" class="form-control" maxlength="220" value="<?= esc(old('slug') ?? '') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label" for="albumStatus">Status</label>
            <select id="albumStatus" name="status" class="form-select">
                <option value="draft">Draft</option>
                <?php if (can('media.publish')): ?><option value="publish">Publikasikan</option><?php endif; ?>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label" for="albumDescription">Deskripsi</label>
            <textarea id="albumDescription" name="description" rows="2" class="form-control"><?= esc(old('description') ?? '') ?></textarea>
        </div>
        <div class="col-12"><button class="btn btn-primary btn-sm" type="submit"><i class="bi bi-plus-lg"></i> Buat album</button></div>
    </form>
</div>

<?php if (! $albums): ?>
    <div class="card p-4 text-center text-muted">Belum ada album galeri.</div>
<?php else: ?>
    <div class="table-responsive card">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Album</th><th>Foto</th><th>Status</th><th>Dibuat</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($albums as $album): ?>
                <tr>
                    <td><a class="fw-semibold text-decoration-none" href="<?= base_url('admin/galleries/' . (int) $album['id']) ?>"><?= esc($album['title']) ?></a><div class="small text-muted">/galeri/<?= esc($album['slug']) ?></div></td>
                    <td><?= (int) $album['photo_count'] ?></td>
                    <td><span class="badge text-bg-<?= $album['status'] === 'publish' ? 'success' : 'secondary' ?>"><?= esc(ucfirst($album['status'])) ?></span></td>
                    <td class="small text-muted"><?= esc($album['created_at']) ?></td>
                    <td>
                        <form action="<?= base_url('admin/galleries/' . (int) $album['id'] . '/delete') ?>" method="post" onsubmit="return confirm('Hapus album ini? File foto tetap tersimpan di Media Library.')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus album"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
