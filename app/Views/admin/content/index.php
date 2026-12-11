<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('content') ?>
<?php
$R     = $cfg['route'];
$tabs  = ['all' => 'Semua', 'publish' => 'Terbit', 'draft' => 'Draf', 'review' => 'Menunggu Review', 'trash' => 'Sampah'];
$badge = ['publish' => 'success', 'draft' => 'secondary', 'review' => 'warning', 'trash' => 'danger'];
$sname = ['publish' => 'Terbit', 'draft' => 'Draf', 'review' => 'Review', 'trash' => 'Sampah'];
$n     = static fn ($k) => $k === 'all' ? array_sum(array_diff_key($counts, ['trash' => 1])) : (int) ($counts[$k] ?? 0);
?>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h5 class="sec"><?= esc($cfg['label']) ?></h5>
    <?php if (can($R . '.create')): ?><a href="<?= base_url("admin/$R/create") ?>" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Baru</a><?php endif; ?>
</div>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="d-flex gap-3 flex-wrap">
        <?php foreach ($tabs as $k => $l): ?>
            <a href="<?= base_url("admin/$R") . ($k === 'all' ? '' : "?status=$k") ?>" class="text-decoration-none <?= $status === $k ? 'fw-bold' : 'text-muted' ?>"><?= $l ?> <span class="text-muted">(<?= $n($k) ?>)</span></a>
        <?php endforeach; ?>
    </div>
    <form method="get" class="d-flex gap-2">
        <input type="hidden" name="status" value="<?= esc($status) ?>">
        <input type="text" name="q" value="<?= esc($q) ?>" class="form-control form-control-sm" placeholder="Cari judul">
        <button class="btn btn-sm btn-outline-primary">Cari</button>
    </form>
</div>

<?php if (can($R . '.edit')): ?>
<form id="bulkForm" action="<?= base_url("admin/$R/bulk") ?>" method="post" class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <?= csrf_field() ?>
    <select name="bulk_action" class="form-select form-select-sm" style="width:auto" required aria-label="Aksi massal">
        <option value="">Aksi massal...</option>
        <option value="draft">Jadikan draf</option>
        <?php if (can($R . '.publish')): ?><option value="publish">Terbitkan sekarang</option><?php endif; ?>
        <?php if (can($R . '.delete')): ?>
            <option value="trash">Pindahkan ke Sampah</option>
            <?php if ($status === 'trash'): ?><option value="restore">Pulihkan ke Draf</option><?php endif; ?>
        <?php endif; ?>
    </select>
    <button class="btn btn-sm btn-outline-primary" type="submit">Terapkan</button>
    <span class="small text-muted">Pilih konten menggunakan kotak centang pada daftar.</span>
</form>
<?php endif; ?>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light"><tr>
                <th style="width:38px"><input type="checkbox" class="form-check-input" id="selectAllContent" aria-label="Pilih semua konten pada halaman" <?= can($R . '.edit') ? '' : 'disabled' ?>></th>
                <th>Judul</th><th>Penulis</th><th><?= $cfg['isPage'] ? 'Induk' : 'Kategori' ?></th><th>Status</th><th>Tanggal</th>
            </tr></thead>
            <tbody>
            <?php if (! $rows): ?><tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr><?php endif; ?>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td><input type="checkbox" class="form-check-input content-select" name="ids[]" value="<?= (int) $r['id'] ?>" form="bulkForm" aria-label="Pilih <?= esc($r['title']) ?>" <?= can($R . '.edit') ? '' : 'disabled' ?>></td>
                    <td>
                        <?php if ($r['status'] === 'trash'): ?><strong><?= esc($r['title']) ?></strong>
                        <?php else: ?><a class="fw-semibold text-decoration-none" href="<?= base_url("admin/$R/{$r['id']}/edit") ?>"><?= esc($r['title']) ?></a><?php endif; ?>
                        <div class="small d-flex gap-2 mt-1">
                            <?php if ($r['status'] === 'trash'): ?>
                                <?php if (can($R . '.delete')): ?>
                                    <form action="<?= base_url("admin/$R/{$r['id']}/restore") ?>" method="post" class="m-0"><?= csrf_field() ?><button class="btn btn-link btn-sm p-0">Pulihkan</button></form>
                                    <form action="<?= base_url("admin/$R/{$r['id']}/delete") ?>" method="post" class="m-0" onsubmit="return confirm('Hapus permanen?')"><?= csrf_field() ?><button class="btn btn-link btn-sm p-0 text-danger">Hapus Permanen</button></form>
                                <?php endif; ?>
                            <?php else: ?>
                                <?php if (can($R . '.edit')): ?><a href="<?= base_url("admin/$R/{$r['id']}/edit") ?>">Edit</a><?php endif; ?>
                                <?php if (can($R . '.edit')): ?><a href="#quick-edit-<?= (int) $r['id'] ?>" onclick="document.getElementById('quick-edit-<?= (int) $r['id'] ?>').open = !document.getElementById('quick-edit-<?= (int) $r['id'] ?>').open; return false;">Quick Edit</a><?php endif; ?>
                                <?php if (can($R . '.delete')): ?>
                                    <form action="<?= base_url("admin/$R/{$r['id']}/trash") ?>" method="post" class="m-0"><?= csrf_field() ?><button class="btn btn-link btn-sm p-0 text-danger">Sampah</button></form>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        <?php if ($r['status'] !== 'trash' && can($R . '.edit')): ?>
                        <details class="mt-2 border rounded p-3" id="quick-edit-<?= (int) $r['id'] ?>">
                            <summary class="small fw-semibold">Edit cepat: judul, slug, status, dan tanggal</summary>
                            <form action="<?= base_url("admin/$R/{$r['id']}/quick-update") ?>" method="post" class="row g-2 mt-2">
                                <?= csrf_field() ?>
                                <div class="col-md-4">
                                    <label class="form-label small" for="quick-title-<?= (int) $r['id'] ?>">Judul</label>
                                    <input id="quick-title-<?= (int) $r['id'] ?>" name="title" class="form-control form-control-sm" value="<?= esc($r['title']) ?>" maxlength="200" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small" for="quick-slug-<?= (int) $r['id'] ?>">Slug</label>
                                    <input id="quick-slug-<?= (int) $r['id'] ?>" name="slug" class="form-control form-control-sm" value="<?= esc($r['slug']) ?>" maxlength="220">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small" for="quick-status-<?= (int) $r['id'] ?>">Status</label>
                                    <select id="quick-status-<?= (int) $r['id'] ?>" name="status" class="form-select form-select-sm">
                                        <?php foreach (['publish' => 'Terbit', 'draft' => 'Draf', 'review' => 'Menunggu Review'] as $value => $label): ?>
                                            <?php if ($value !== 'publish' || can($R . '.publish') || $r['status'] === 'publish'): ?>
                                            <option value="<?= $value ?>" <?= $r['status'] === $value ? 'selected' : '' ?>><?= $label ?></option>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small" for="quick-date-<?= (int) $r['id'] ?>">Tanggal publikasi</label>
                                    <input id="quick-date-<?= (int) $r['id'] ?>" type="datetime-local" name="published_at" class="form-control form-control-sm" value="<?= ! empty($r['published_at']) ? esc(date('Y-m-d\TH:i', strtotime($r['published_at']))) : '' ?>">
                                </div>
                                <?php if (! $cfg['isPage']): ?>
                                <div class="col-md-4">
                                    <label class="form-label small" for="quick-category-<?= (int) $r['id'] ?>">Kategori</label>
                                    <select id="quick-category-<?= (int) $r['id'] ?>" name="category_id" class="form-select form-select-sm">
                                        <option value="">Tanpa kategori</option>
                                        <?php foreach ($categories as $category): ?>
                                            <option value="<?= (int) $category['id'] ?>" <?= (int) ($r['category_id'] ?? 0) === (int) $category['id'] ? 'selected' : '' ?>><?= esc($category['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <?php endif; ?>
                                <div class="col-12"><button class="btn btn-sm btn-primary" type="submit">Simpan Perubahan</button></div>
                            </form>
                        </details>
                        <?php endif; ?>
                    </td>
                    <td><?= esc($r['author'] ?? '-') ?></td>
                    <td><?= esc(($cfg['isPage'] ? $r['parent_title'] : $r['category']) ?? '-') ?></td>
                    <td><span class="badge text-bg-<?= $badge[$r['status']] ?? 'secondary' ?>"><?= $sname[$r['status']] ?? $r['status'] ?></span></td>
                    <td class="text-muted small"><?= esc($r['published_at'] ?? $r['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3"><?= $pager->links() ?></div>
<script>
document.getElementById('selectAllContent')?.addEventListener('change', function () {
    document.querySelectorAll('.content-select:not(:disabled)').forEach(function (checkbox) {
        checkbox.checked = document.getElementById('selectAllContent').checked;
    });
});
</script>
<?= $this->endSection() ?>
