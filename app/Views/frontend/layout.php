<?php
helper('site');
$identity = [
    'school_name' => 'SMK SMTI',
    'location_name' => 'BANDA ACEH',
    'logo_mark' => 'SMTI',
    'logo_image_url' => '',
    'primary_color' => '#003366',
    'accent_color' => '#009b4d',
];
try {
    $db = db_connect();
    if ($db->tableExists('settings')) {
        $settings = $db->table('settings')->select('setting_key, setting_value')
            ->whereIn('setting_key', array_keys($identity))->get()->getResultArray();
        foreach ($settings as $setting) {
            $identity[$setting['setting_key']] = (string) $setting['setting_value'];
        }
    }
} catch (\Throwable $e) {
    log_message('warning', 'Public site identity settings could not be loaded: {0}', [$e->getMessage()]);
}
$identity['primary_color'] = preg_match('/^#[0-9A-Fa-f]{6}$/', $identity['primary_color']) ? $identity['primary_color'] : '#003366';
$identity['accent_color'] = preg_match('/^#[0-9A-Fa-f]{6}$/', $identity['accent_color']) ? $identity['accent_color'] : '#009b4d';
$identity['logo_image_url'] = preg_match('#^/uploads/media/[A-Za-z0-9._-]+\.(?:jpe?g|png|webp)$#i', $identity['logo_image_url'])
    || preg_match('#^https://[A-Za-z0-9.-]+(?::[0-9]+)?/[^\s\'"<>\\\\()]*$#i', $identity['logo_image_url'])
    ? $identity['logo_image_url']
    : '';
$logoImageUrl = $identity['logo_image_url'] === ''
    ? ''
    : (str_starts_with($identity['logo_image_url'], '/') ? base_url(ltrim($identity['logo_image_url'], '/')) : $identity['logo_image_url']);

$navLinks = [
    ['title' => 'Beranda', 'href' => base_url(), 'path' => ''],
    ['title' => 'Berita', 'href' => base_url('berita'), 'path' => 'berita'],
];
$navigationGroups = [
    [
        'title' => 'Profil Sekolah',
        'children' => [
            ['title' => 'Visi, Misi & Tujuan', 'href' => base_url('visi-misi-tujuan'), 'path' => 'visi-misi-tujuan'],
            ['title' => 'Sejarah & Tugas Fungsi', 'href' => base_url('sejarah-tugas-fungsi'), 'path' => 'sejarah-tugas-fungsi'],
            ['title' => 'Struktur Organisasi & Profil Pimpinan', 'href' => base_url('struktur-organisasi'), 'path' => 'struktur-organisasi'],
            ['title' => 'Akreditasi & Prestasi Sekolah', 'href' => base_url('akreditasi-prestasi-sekolah'), 'path' => 'akreditasi-prestasi-sekolah'],
        ],
    ],
    [
        'title' => 'Program Keahlian',
        'children' => [
            ['title' => 'Teknik Kimia Industri', 'href' => base_url('keahlian/teknik-kimia-industri'), 'path' => 'keahlian/teknik-kimia-industri'],
            ['title' => 'Analisis Pengujian Laboratorium', 'href' => base_url('keahlian/analisis-pengujian-laboratorium'), 'path' => 'keahlian/analisis-pengujian-laboratorium'],
            ['title' => 'Teknik Mekanik Industri', 'href' => base_url('keahlian/teknik-mekanik-industri'), 'path' => 'keahlian/teknik-mekanik-industri'],
        ],
    ],
];

$full = ($title ?? ($identity['school_name'] . ' ' . $identity['location_name'])) . (($home ?? false) ? ' | Mencetak Generasi Unggul Teknologi Industri' : ' | ' . $identity['school_name'] . ' ' . $identity['location_name']);
$desc = $desc ?? 'SMK SMTI Banda Aceh membekali siswa dengan kompetensi teknologi industri, karakter profesional, dan pengalaman praktik nyata.';
$currentUri = trim(uri_string(), '/');
$ic = [
    'home'  => '<path d="M3 11l9-8 9 8v9a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
    'news'  => '<path d="M4 4h13a2 2 0 0 1 2 2v13H6a2 2 0 0 1-2-2z"/><path d="M8 8h7M8 12h7M8 16h4"/>',
    'info'  => '<circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 7.5v.01"/>',
    'spmb'  => '<path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c0 1.5 3 3 6 3s6-1.5 6-3v-5"/>',
    'menu'  => '<rect x="4" y="4" width="6.5" height="6.5" rx="1.8"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1.8"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1.8"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.8"/>',
    'doc'   => '<path d="M6 3h8l4 4v14H6z"/><path d="M14 3v5h4M9 13h6M9 17h6"/>',
    'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
];
$svg = static fn (string $n, string $cls = 'i') => '<svg class="' . $cls . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $ic[$n] . '</svg>';
$isHome = $currentUri === '';
$isNews = str_starts_with($currentUri, 'berita');
$isPpid = $currentUri === 'ppid';
$isSpmb = $currentUri === 'spmb';
$isGallery = str_starts_with($currentUri, 'galeri');
$isNavigationPathActive = static fn (string $path): bool => $path !== ''
    && ($currentUri === $path || str_starts_with($currentUri, $path . '/'));
$isNavigationGroupActive = static function (array $group) use ($isNavigationPathActive): bool {
    foreach ($group['children'] as $child) {
        if ($isNavigationPathActive($child['path'])) {
            return true;
        }
    }

    return false;
};
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#003366">
<meta name="mobile-web-app-capable" content="yes"><meta name="apple-mobile-web-app-capable" content="yes"><meta name="apple-mobile-web-app-status-bar-style" content="default">
<title><?= esc($full) ?></title>
<meta name="description" content="<?= esc($desc) ?>">
<meta property="og:title" content="<?= esc($full) ?>"><meta property="og:description" content="<?= esc($desc) ?>"><meta property="og:type" content="website">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<link rel="stylesheet" href="<?= base_url('assets/css/site.css?v=22') ?>">
</head>
<body style="--kmp-navy: <?= esc($identity['primary_color']) ?>; --blue: <?= esc($identity['primary_color']) ?>; --green: <?= esc($identity['accent_color']) ?>;">
<?php if ($preloader ?? false): ?><div id="pre"><div><b>SMTI</b><span></span></div></div><?php endif; ?>

<nav id="mainNav">
  <!-- KIRI: Logo -->
  <a href="<?= base_url() ?>" class="logo">
    <?php if ($logoImageUrl !== ''): ?>
      <img src="<?= esc($logoImageUrl) ?>" alt="<?= esc($identity['school_name']) ?>" style="width:42px;height:42px;object-fit:contain">
    <?php else: ?>
      <em><?= esc($identity['logo_mark']) ?></em>
    <?php endif; ?>
    <div class="logo-sub">
      <strong><?= esc($identity['school_name']) ?></strong>
      <span><?= esc($identity['location_name']) ?></span>
    </div>
  </a>

  <!-- TENGAH: Menu utama desktop -->
  <div class="nav-center">
    <ul id="navMenu">
      <li class="nav-pill-indicator" id="navIndicator" aria-hidden="true"></li>
      <?php foreach ($navLinks as $link): ?>
        <?php $isLinkActive = $link['path'] === '' ? $isHome : $isNavigationPathActive($link['path']); ?>
        <li><a href="<?= esc($link['href']) ?>" class="<?= $isLinkActive ? 'active' : '' ?>"<?= $isLinkActive ? ' aria-current="page"' : '' ?>><?= esc($link['title']) ?></a></li>
      <?php endforeach; ?>
      <?php foreach ($navigationGroups as $groupIndex => $group): ?>
      <?php $groupId = 'navigationSubmenu' . $groupIndex; ?>
      <li class="nav-dropdown">
        <button type="button" class="nav-dropdown-toggle<?= $isNavigationGroupActive($group) ? ' active' : '' ?>" aria-expanded="false" aria-controls="<?= esc($groupId) ?>"<?= $isNavigationGroupActive($group) ? ' aria-current="page"' : '' ?>><?= esc($group['title']) ?> <span aria-hidden="true">⌄</span></button>
        <ul class="nav-dropdown-panel" id="<?= esc($groupId) ?>" aria-label="<?= esc('Submenu ' . $group['title']) ?>">
          <?php foreach ($group['children'] as $child): ?>
            <li><a href="<?= esc($child['href']) ?>" class="<?= $isNavigationPathActive($child['path']) ? 'active' : '' ?>"<?= $isNavigationPathActive($child['path']) ? ' aria-current="page"' : '' ?>><?= esc($child['title']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </li>
      <?php endforeach; ?>
      <li><a href="<?= base_url('ppid') ?>" class="<?= $isPpid ? 'active' : '' ?>"<?= $isPpid ? ' aria-current="page"' : '' ?>>PPID</a></li>
    </ul>
  </div>

  <!-- KANAN: Tombol SPMB animasi -->
  <div class="nav-right">
    <button type="button" class="nav-menu-toggle" id="navMenuToggle" aria-expanded="false" aria-controls="navMenu" aria-label="Buka menu navigasi">
      <?= $svg('menu') ?>
    </button>
    <a href="<?= base_url('spmb') ?>" class="btn-nav-spmb" aria-label="Informasi SPMB">
      <span class="dot"></span>
      <span class="lbl">SPMB</span>
      <?= $svg('arrow', 'ar') ?>
    </a>
  </div>
</nav>

<main><?= $this->renderSection('content') ?></main>

<footer>
  <span>&copy; <?= date('Y') ?> <?= esc($identity['school_name'] . ' ' . $identity['location_name']) ?> &middot; Kementerian Perindustrian RI.</span>
  <span><a href="<?= base_url() ?>">Beranda</a> &middot; <a href="<?= base_url('berita') ?>">Berita</a> &middot; <a href="<?= base_url('galeri') ?>">Galeri</a> &middot; <a href="<?= base_url('struktur-organisasi') ?>">Profil SDM</a> &middot; <a href="<?= base_url('ppid') ?>">PPID</a> &middot; <a href="<?= base_url('spmb') ?>">SPMB</a></span>
  <span><?= esc($identity['location_name']) ?> &middot; Indonesia</span>
</footer>

<!-- ===== MOBILE: tab bar ala aplikasi ===== -->
<div class="tabbar" role="navigation" aria-label="Navigasi utama">
  <a href="<?= base_url() ?>" class="tb<?= $isHome ? ' active' : '' ?>"><span class="tb-ic"><?= $svg('home') ?></span><small>Beranda</small></a>
  <a href="<?= base_url('berita') ?>" class="tb<?= $isNews ? ' active' : '' ?>"><span class="tb-ic"><?= $svg('news') ?></span><small>Berita</small></a>
  <a href="<?= base_url('spmb') ?>" class="tb tb-fab<?= $isSpmb ? ' active' : '' ?>"><span class="tb-ic"><?= $svg('spmb') ?></span><small>SPMB</small></a>
  <a href="<?= base_url('ppid') ?>" class="tb<?= $isPpid ? ' active' : '' ?>"><span class="tb-ic"><?= $svg('info') ?></span><small>PPID</small></a>
  <button type="button" class="tb" id="sheetOpen" aria-haspopup="dialog" aria-controls="sheet"><span class="tb-ic"><?= $svg('menu') ?></span><small>Menu</small></button>
</div>

<div class="sheet" id="sheet" role="dialog" aria-modal="true" aria-label="Menu lengkap" aria-hidden="true">
  <div class="sheet-bg" data-close></div>
  <div class="sheet-panel" id="sheetPanel">
    <div class="sheet-grab" id="sheetGrab"><i></i></div>
    <div class="sheet-head">
      <div class="logo">
        <?php if ($logoImageUrl !== ''): ?><img src="<?= esc($logoImageUrl) ?>" alt="<?= esc($identity['school_name']) ?>" style="width:38px;height:38px;object-fit:contain"><?php else: ?><em><?= esc($identity['logo_mark']) ?></em><?php endif; ?>
        <div class="logo-sub"><strong><?= esc($identity['school_name']) ?></strong><span><?= esc($identity['location_name']) ?></span></div>
      </div>
      <button type="button" class="sheet-x" data-close aria-label="Tutup">&times;</button>
    </div>
    <div class="sheet-list">
      <a href="<?= base_url() ?>" class="<?= $isHome ? 'active' : '' ?>"<?= $isHome ? ' aria-current="page"' : '' ?>><span class="si"><?= $svg('home') ?></span>Beranda<?= $svg('arrow', 'go') ?></a>
      <a href="<?= base_url('berita') ?>" class="<?= $isNews ? 'active' : '' ?>"<?= $isNews ? ' aria-current="page"' : '' ?>><span class="si"><?= $svg('news') ?></span>Berita<?= $svg('arrow', 'go') ?></a>
      <a href="<?= base_url('galeri') ?>" class="<?= $isGallery ? 'active' : '' ?>"><span class="si"><?= $svg('doc') ?></span>Galeri Kegiatan<?= $svg('arrow', 'go') ?></a>
      <?php foreach ($navigationGroups as $group): ?>
        <details class="sheet-group" <?= $isNavigationGroupActive($group) ? 'open' : '' ?>>
          <summary><span class="si"><?= $svg($group['title'] === 'Profil Sekolah' ? 'info' : ($group['title'] === 'Program Keahlian' ? 'spmb' : 'doc')) ?></span><?= esc($group['title']) ?><span class="sheet-chevron" aria-hidden="true">⌄</span></summary>
          <div class="sheet-submenu">
            <?php foreach ($group['children'] as $child): ?>
              <a href="<?= esc($child['href']) ?>" class="<?= $isNavigationPathActive($child['path']) ? 'active' : '' ?>"<?= $isNavigationPathActive($child['path']) ? ' aria-current="page"' : '' ?>><?= esc($child['title']) ?></a>
            <?php endforeach; ?>
            <a href="<?= base_url('ppid') ?>" class="<?= $isPpid ? 'active' : '' ?>"><span class="si"><?= $svg('info') ?></span>Layanan PPID<?= $svg('arrow', 'go') ?></a>
          </div>
        </details>
      <?php endforeach; ?>
    </div>
    <a href="<?= base_url('spmb') ?>" class="btn-nav-spmb sheet-cta"><span class="dot"></span><span class="lbl">Daftar SPMB Sekarang</span><?= $svg('arrow', 'ar') ?></a>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="<?= base_url('assets/js/site.js?v=11') ?>"></script>
</body></html>