<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<section class="staff-directory">
    <header class="staff-directory-header">
        <span class="staff-directory-eyebrow">PROFIL SEKOLAH</span>
        <h1><?= esc($title) ?></h1>
        <p><?= esc($desc) ?></p>
        <nav class="staff-directory-nav" aria-label="Direktori SDM">
            <a href="<?= base_url('struktur-organisasi') ?>">Struktur Organisasi</a>
            <a href="<?= base_url('guru-wali-kelas') ?>">Guru & Wali Kelas</a>
            <a href="<?= base_url('staf-tata-usaha') ?>">Staf Tata Usaha</a>
        </nav>
    </header>

    <?php if (! $staffTableAvailable): ?>
        <div class="staff-directory-empty">Direktori SDM akan ditampilkan setelah migrasi database dijalankan.</div>
    <?php else: ?>
        <?php foreach ($groups as $sectionKey => $group): ?>
            <section class="staff-directory-section" aria-labelledby="staff-<?= esc($sectionKey) ?>">
                <div class="staff-section-heading">
                    <span><?= $sectionKey === 'leadership' ? 'PIMPINAN SEKOLAH' : ($sectionKey === 'teachers' ? 'TENAGA PENDIDIK' : 'TENAGA KEPENDIDIKAN') ?></span>
                    <h2 id="staff-<?= esc($sectionKey) ?>"><?= esc($group['title']) ?></h2>
                </div>
                <?php if ($group['rows']): ?>
                    <div class="staff-directory-grid">
                        <?php foreach ($group['rows'] as $person): ?>
                            <article class="staff-profile-card">
                                <?php if ($person['photo_path']): ?>
                                    <img class="staff-profile-photo" src="<?= esc(base_url('uploads/' . $person['photo_path'])) ?>" alt="Foto <?= esc($person['name']) ?>" loading="lazy">
                                <?php else: ?>
                                    <div class="staff-profile-placeholder" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr($person['name'], 0, 1))) ?></div>
                                <?php endif; ?>
                                <div class="staff-profile-copy">
                                    <span class="staff-profile-position"><?= esc($person['position']) ?></span>
                                    <h3><?= esc($person['name']) ?></h3>
                                    <?php if ($sectionKey === 'teachers' && $person['subject']): ?>
                                        <p><?= esc($person['subject']) ?></p>
                                    <?php endif; ?>
                                    <?php if ($sectionKey === 'teachers' && $person['homeroom_class']): ?>
                                        <p class="staff-homeroom">Wali Kelas <?= esc($person['homeroom_class']) ?></p>
                                    <?php endif; ?>
                                    <?php if ($person['bio']): ?>
                                        <div class="staff-profile-bio"><?= nl2br(esc($person['bio'])) ?></div>
                                    <?php endif; ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="staff-directory-empty">Informasi belum tersedia.</p>
                <?php endif; ?>
            </section>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
