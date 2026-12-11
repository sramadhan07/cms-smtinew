<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center gap-2 flex-wrap mb-3">
    <div>
        <h5 class="sec mb-1"><?= esc($title) ?></h5>
        <p class="text-muted small mb-0">Kelola profil, jabatan, dan status publikasi direktori SDM.</p>
    </div>
    <?php if (can('school_profile.create')): ?>
        <a href="<?= base_url('admin/sdm/' . $slug . '/create') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Data
        </a>
    <?php endif; ?>
</div>

<?php if (! $rows): ?>
    <div class="card p-4 text-center text-muted">Belum ada data pada bagian ini.</div>
<?php else: ?>
    <div class="table-responsive card">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Nama & Jabatan</th><th>Status</th><th>Urutan</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $person): ?>
                    <tr>
                        <td>
                            <strong><?= esc($person['name']) ?></strong>
                            <div class="small text-muted"><?= esc($person['position']) ?></div>
                            <?php if ($person['subject'] || $person['homeroom_class']): ?>
                                <div class="small text-muted">
                                    <?= esc(implode(' · ', array_filter([
                                        $person['subject'],
                                        $person['homeroom_class'] ? 'Wali Kelas ' . $person['homeroom_class'] : null,
                                    ]))) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge text-bg-<?= $person['status'] === 'publish' ? 'success' : 'secondary' ?>"><?= esc(ucfirst($person['status'])) ?></span></td>
                        <td><?= (int) $person['sort_order'] ?></td>
                        <td class="text-end">
                            <?php if (can('school_profile.edit')): ?>
                                <a class="btn btn-sm btn-outline-primary" href="<?= base_url('admin/sdm/' . $slug . '/' . (int) $person['id'] . '/edit') ?>" aria-label="Ubah data"><i class="bi bi-pencil"></i></a>
                            <?php endif; ?>
                            <?php if (can('school_profile.delete')): ?>
                                <form action="<?= base_url('admin/sdm/' . $slug . '/' . (int) $person['id'] . '/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus data <?= esc($person['name'], 'js') ?>?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus data"><i class="bi bi-trash"></i></button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
