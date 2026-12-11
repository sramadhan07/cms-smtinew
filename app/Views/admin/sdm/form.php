<?= $this->extend('admin/layouts/main') ?>

<?= $this->section('content') ?>
<?php $isEdit = $row !== null; ?>
<div class="card shadow-sm border-0" style="max-width:760px">
    <div class="card-body p-4">
        <form action="<?= $isEdit ? base_url('admin/sdm/' . $slug . '/' . (int) $row['id'] . '/update') : base_url('admin/sdm/' . $slug . '/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label for="staffName" class="form-label">Nama lengkap</label>
                <input id="staffName" name="name" class="form-control" maxlength="150" value="<?= esc(old('name', $row['name'] ?? '')) ?>" required>
            </div>
            <div class="mb-3">
                <label for="staffPosition" class="form-label">Jabatan</label>
                <input id="staffPosition" name="position" class="form-control" maxlength="150" placeholder="Contoh: Kepala Sekolah" value="<?= esc(old('position', $row['position'] ?? '')) ?>" required>
            </div>
            <?php if ($section['key'] === 'teachers'): ?>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="staffSubject" class="form-label">Mata pelajaran / bidang</label>
                        <input id="staffSubject" name="subject" class="form-control" maxlength="150" value="<?= esc(old('subject', $row['subject'] ?? '')) ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="staffHomeroom" class="form-label">Wali kelas</label>
                        <input id="staffHomeroom" name="homeroom_class" class="form-control" maxlength="50" placeholder="Contoh: X Kimia Industri 1" value="<?= esc(old('homeroom_class', $row['homeroom_class'] ?? '')) ?>">
                    </div>
                </div>
            <?php endif; ?>
            <div class="mb-3">
                <label for="staffBio" class="form-label">Profil singkat <span class="text-muted">(opsional)</span></label>
                <textarea id="staffBio" name="bio" class="form-control" rows="4" maxlength="5000"><?= esc(old('bio', $row['bio'] ?? '')) ?></textarea>
            </div>
            <div class="mb-3">
                <label for="staffPhoto" class="form-label">Foto <span class="text-muted">(JPG, PNG, atau WebP; maks. 5 MB)</span></label>
                <?php if ($isEdit && $row['photo_path']): ?>
                    <div class="mb-2"><img src="<?= esc(base_url('uploads/' . $row['photo_path'])) ?>" alt="Foto <?= esc($row['name']) ?>" style="width:88px;height:88px;object-fit:cover;border-radius:12px"></div>
                <?php endif; ?>
                <input id="staffPhoto" type="file" name="photo" class="form-control" accept="image/jpeg,image/png,image/webp">
                <?php if ($isEdit && $row['photo_path']): ?><div class="form-text">Kosongkan jika ingin menggunakan foto saat ini.</div><?php endif; ?>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="staffSortOrder" class="form-label">Urutan tampil</label>
                    <input id="staffSortOrder" type="number" min="0" name="sort_order" class="form-control" value="<?= esc(old('sort_order', $row['sort_order'] ?? '0')) ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="staffStatus" class="form-label">Status</label>
                    <?php $status = old('status', $row['status'] ?? 'draft'); ?>
                    <select id="staffStatus" name="status" class="form-select">
                        <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <?php if (can('school_profile.publish')): ?><option value="publish" <?= $status === 'publish' ? 'selected' : '' ?>>Publikasikan</option><?php endif; ?>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('admin/sdm/' . $slug) ?>" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
