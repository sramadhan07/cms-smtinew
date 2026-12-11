<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
    <div>
        <h5 class="sec mb-1">Tag Berita & Artikel</h5>
        <p class="text-muted small mb-0">Kelompokkan konten dengan kata kunci yang fleksibel.</p>
    </div>
</div>

<div class="row g-3">
    <?php if (can('posts.edit')): ?>
    <div class="col-lg-4">
        <div class="card p-4">
            <h6 class="fw-bold mb-3">Tambah Tag</h6>
            <form action="<?= base_url('admin/tags/store') ?>" method="post">
                <?= csrf_field() ?>
                <label for="tagName" class="form-label">Nama tag</label>
                <input id="tagName" type="text" name="name" class="form-control mb-3" placeholder="Contoh: Prestasi Siswa" maxlength="100" required value="<?= esc(old('name') ?? '') ?>">
                <button class="btn btn-primary w-100" type="submit"><i class="bi bi-plus-lg"></i> Tambah Tag</button>
            </form>
        </div>
    </div>
    <?php endif; ?>
    <div class="<?= can('posts.edit') ? 'col-lg-8' : 'col-12' ?>">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th>Nama</th><th>Slug</th><th>Berita</th><th></th></tr></thead>
                    <tbody>
                    <?php if (! $rows): ?><tr><td colspan="4" class="text-center text-muted py-4">Belum ada tag. Tambahkan kata kunci untuk mulai mengelompokkan berita.</td></tr><?php endif; ?>
                    <?php foreach ($rows as $tag): ?>
                        <tr>
                            <td class="fw-semibold"><?= esc($tag['name']) ?></td>
                            <td class="text-muted"><code><?= esc($tag['slug']) ?></code></td>
                            <td><?= (int) $tag['total'] ?></td>
                            <td class="text-end">
                                <?php if (can('posts.edit')): ?>
                                <form action="<?= base_url('admin/tags/' . (int) $tag['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus tag ini dari seluruh berita?')">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
