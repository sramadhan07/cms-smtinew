<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<?php
$featuredNews = $featuredNews ?? [];
$mostRead = $mostRead ?? [];
$rows = $rows ?? [];
$archiveRows = $archiveRows ?? [];
$archiveTotal = $archiveTotal ?? count($archiveRows);
$archivePage = $archivePage ?? 1;
$archivePages = $archivePages ?? 1;
$cats = $cats ?? [];
$tags = $tags ?? [];
$cat = $cat ?? '';
$tag = $tag ?? '';
$q = $q ?? '';
$hasViewCount = $hasViewCount ?? false;
$weather = $weather ?? null;
$prayerSchedule = $prayerSchedule ?? null;

$pageUrl = static function (int $targetPage) use ($cat, $tag, $q): string {
    $params = array_filter([
        'kategori' => $cat !== '' ? $cat : null,
        'tag' => $tag !== '' ? $tag : null,
        'q' => $q !== '' ? $q : null,
        'page' => $targetPage > 1 ? $targetPage : null,
    ], static fn ($value): bool => $value !== null && $value !== '');

    return base_url('berita') . ($params !== [] ? '?' . http_build_query($params) : '') . '#arsip';
};
$categoryUrl = static function (string $slug) use ($tag, $q): string {
    $params = array_filter([
        'kategori' => $slug !== '' ? $slug : null,
        'tag' => $tag !== '' ? $tag : null,
        'q' => $q !== '' ? $q : null,
    ], static fn ($value): bool => $value !== null && $value !== '');

    return base_url('berita') . ($params !== [] ? '?' . http_build_query($params) : '') . '#kategori';
};
$tagUrl = static function (string $slug) use ($cat, $q): string {
    $params = array_filter([
        'kategori' => $cat !== '' ? $cat : null,
        'tag' => $slug !== '' ? $slug : null,
        'q' => $q !== '' ? $q : null,
    ], static fn ($value): bool => $value !== null && $value !== '');

    return base_url('berita') . ($params !== [] ? '?' . http_build_query($params) : '') . '#tag';
};
?>

<section class="news-hub">
  <header class="news-hub-header">
    <div>
      <span class="news-hub-eyebrow">KABAR TERKINI · SMK SMTI BANDA ACEH</span>
      <h1>Berita yang <span>menggerakkan.</span></h1>
      <p>Berita, prestasi, dan informasi penting dari sekolah kita.</p>
    </div>
    <form class="news-hub-search" method="get" action="<?= base_url('berita') ?>" role="search">
      <?php if ($cat !== ''): ?><input type="hidden" name="kategori" value="<?= esc($cat) ?>"><?php endif; ?>
      <?php if ($tag !== ''): ?><input type="hidden" name="tag" value="<?= esc($tag) ?>"><?php endif; ?>
      <label class="sr-only" for="newsSearch">Cari berita</label>
      <input id="newsSearch" type="search" name="q" value="<?= esc($q) ?>" placeholder="Cari berita...">
      <button type="submit" aria-label="Cari berita">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>
      </button>
    </form>
  </header>

  <div class="news-dashboard">
    <section class="news-dashboard-feature" aria-labelledby="featuredHeading">
      <div class="news-featured-heading">
        <div>
          <span class="news-hub-eyebrow">SOROTAN SEKOLAH</span>
          <h2 id="featuredHeading">Berita Utama</h2>
        </div>
      </div>
      <?php if ($featuredNews): ?>
      <div class="swiper news-featured-swiper" id="newsFeaturedSlider" aria-label="Berita utama">
        <div class="swiper-wrapper">
          <?php foreach ($featuredNews as $index => $featured): ?>
          <div class="swiper-slide">
            <a class="news-lead-card" href="<?= base_url('berita/' . $featured['slug']) ?>">
              <?php if (! empty($featured['thumbnail'])): ?>
                <img class="news-lead-image" src="<?= base_url('uploads/' . esc($featured['thumbnail'])) ?>" alt="<?= esc($featured['title']) ?>">
              <?php else: ?>
                <div class="news-lead-image news-lead-fallback" aria-hidden="true"><span>SMTI<br>ACEH</span></div>
              <?php endif; ?>
              <div class="news-lead-overlay">
                <span class="news-lead-label">BERITA UTAMA <?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
                <span class="news-lead-meta"><?= esc(strtoupper($featured['category'] ?? 'Berita')) ?> <i>·</i> <?= esc(tgl_id($featured['published_at'])) ?></span>
                <h2><?= esc($featured['title']) ?></h2>
                <p><?= esc(ringkas($featured, 145)) ?></p>
                <span class="news-lead-link">Baca selengkapnya <b aria-hidden="true">→</b></span>
              </div>
            </a>
          </div>
          <?php endforeach; ?>
        </div>
        <?php if (count($featuredNews) > 1): ?>
        <div class="news-featured-overlay-controls" aria-label="Navigasi berita utama">
          <button type="button" class="news-featured-prev" aria-label="Berita utama sebelumnya">&larr;</button>
          <button type="button" class="news-featured-next" aria-label="Berita utama berikutnya">&rarr;</button>
        </div>
        <?php endif; ?>
      </div>
      <?php else: ?>
      <div class="news-lead-card news-lead-empty">
        <span class="news-lead-label">BERITA UTAMA</span>
        <h2>Belum ada berita terbaru</h2>
        <p>Berita yang diterbitkan akan tampil di sini.</p>
      </div>
      <?php endif; ?>

      <?php if (count($featuredNews) > 1): ?>
      <div class="news-featured-thumbnails" role="group" aria-label="Pilih berita utama">
        <?php foreach ($featuredNews as $index => $featured): ?>
        <button
          type="button"
          class="news-featured-thumb<?= $index === 0 ? ' is-active' : '' ?>"
          data-news-slide="<?= $index ?>"
          aria-label="Tampilkan berita utama: <?= esc($featured['title']) ?>"
          aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>">
          <span class="news-featured-thumb-image">
            <?php if (! empty($featured['thumbnail'])): ?>
              <img src="<?= base_url('uploads/' . esc($featured['thumbnail'])) ?>" alt="" loading="lazy">
            <?php else: ?>
              <span aria-hidden="true">SMTI</span>
            <?php endif; ?>
          </span>
          <span class="news-featured-thumb-title"><?= esc($featured['title']) ?></span>
        </button>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </section>

    <aside class="news-dashboard-aside" aria-label="Artikel populer">
      <section class="news-most-read">
        <div class="news-panel-heading">
          <div>
            <h2>Most Read</h2>
            <p><?= $hasViewCount ? 'Paling banyak dibaca' : 'Daftar terbaru sementara' ?></p>
          </div>
          <span class="news-live-dot" aria-hidden="true"></span>
        </div>
        <?php if ($mostRead): ?>
        <ol class="news-most-read-list">
          <?php foreach ($mostRead as $index => $article): ?>
          <li>
            <a href="<?= base_url('berita/' . $article['slug']) ?>">
              <span class="news-most-rank"><?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?></span>
              <span class="news-most-copy">
                <strong><?= esc($article['title']) ?></strong>
                <small><?= esc($article['category'] ?? 'Berita') ?> <i>·</i> <?= esc(tgl_id($article['published_at'])) ?></small>
              </span>
              <span class="news-most-arrow" aria-hidden="true">↗</span>
            </a>
          </li>
          <?php endforeach; ?>
        </ol>
        <?php else: ?>
          <p class="news-sidebar-empty">Artikel populer akan tampil setelah berita diterbitkan.</p>
        <?php endif; ?>
      </section>
    </aside>
  </div>

  <div class="news-info-widgets news-info-widgets-wide">
    <section class="news-info-widget weather-widget" aria-label="Widget cuaca Banda Aceh">
      <div class="news-weather-copy">
        <span class="news-widget-label">CUACA LOKAL</span>
        <div class="news-weather-summary">
          <strong>Banda Aceh</strong>
          <?php if ($weather): ?>
            <span class="news-weather-reading"><?= esc($weather['temperature']) ?>°C</span>
          <?php endif; ?>
        </div>
        <?php if ($weather): ?>
          <span class="news-widget-status"><?= esc($weather['condition']) ?><?= ! empty($weather['updatedAt']) ? ' · ' . esc($weather['updatedAt']) . ' WIB' : '' ?></span>
        <?php else: ?>
          <span class="news-widget-status">Data cuaca sementara tidak tersedia</span>
        <?php endif; ?>
        <a class="news-weather-source" href="https://open-meteo.com/" target="_blank" rel="noopener noreferrer">Data Open-Meteo</a>
      </div>
      <span class="news-widget-icon" aria-hidden="true"><?= esc($weather['icon'] ?? '☁') ?></span>
    </section>

    <section class="news-prayer-widget" aria-labelledby="prayerHeading">
      <div class="news-prayer-copy">
        <div class="news-prayer-heading">
          <div>
            <span class="news-widget-label">JADWAL SHALAT</span>
            <h2 id="prayerHeading">Banda Aceh</h2>
          </div>
          <span class="news-prayer-method">KEMENAG RI</span>
        </div>
        <?php if ($prayerSchedule && ! empty($prayerSchedule['times'])): ?>
          <p class="news-prayer-date"><?= esc(tgl_id($prayerSchedule['date'])) ?> <span>WIB</span></p>
          <p class="news-prayer-source">Perhitungan Kemenag RI · <a href="https://aladhan.com/prayer-times-api" target="_blank" rel="noopener noreferrer">sumber data</a></p>
        <?php endif; ?>
      </div>
      <?php if ($prayerSchedule && ! empty($prayerSchedule['times'])): ?>
        <div class="news-prayer-times">
          <?php foreach ($prayerSchedule['times'] as $prayer): ?>
            <div class="news-prayer-time">
              <span><?= esc($prayer['name']) ?></span>
              <strong><?= esc($prayer['time']) ?></strong>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p class="news-prayer-unavailable">Jadwal salat hari ini belum dapat dimuat. Silakan coba beberapa saat lagi.</p>
      <?php endif; ?>
    </section>
  </div>

  <section class="news-feed" id="artikel">
    <div class="news-feed-heading">
      <div>
        <span class="news-hub-eyebrow">PILIHAN EDITOR</span>
        <h2>Jelajahi berita</h2>
      </div>
      <?php if ($rows): ?>
        <span class="news-feed-count"><?= count($rows) ?> berita terbaru</span>
      <?php endif; ?>
    </div>

    <nav class="news-category-tabs" id="kategori" aria-label="Filter kategori berita">
      <a href="<?= esc($categoryUrl('')) ?>" class="<?= $cat === '' ? 'active' : '' ?>" <?= $cat === '' ? 'aria-current="page"' : '' ?>>Semua</a>
      <?php foreach ($cats as $category): ?>
        <a href="<?= esc($categoryUrl($category['slug'])) ?>" class="<?= $cat === $category['slug'] ? 'active' : '' ?>" <?= $cat === $category['slug'] ? 'aria-current="page"' : '' ?>>
          <?= esc($category['name']) ?>
          <span><?= (int) $category['total'] ?></span>
        </a>
      <?php endforeach; ?>
    </nav>
    <?php if ($tags): ?>
    <nav class="news-category-tabs" id="tag" aria-label="Filter tag berita">
      <a href="<?= esc($tagUrl('')) ?>" class="<?= $tag === '' ? 'active' : '' ?>" <?= $tag === '' ? 'aria-current="page"' : '' ?>>Semua tag</a>
      <?php foreach ($tags as $availableTag): ?>
        <a href="<?= esc($tagUrl($availableTag['slug'])) ?>" class="<?= $tag === $availableTag['slug'] ? 'active' : '' ?>" <?= $tag === $availableTag['slug'] ? 'aria-current="page"' : '' ?>>
          <?= esc($availableTag['name']) ?> <span><?= (int) $availableTag['total'] ?></span>
        </a>
      <?php endforeach; ?>
    </nav>
    <?php endif; ?>

    <?php if ($q !== ''): ?>
      <p class="news-search-summary">Hasil pencarian untuk <strong><?= esc($q) ?></strong></p>
    <?php endif; ?>

    <?php if ($rows): ?>
    <div class="news-feed-grid">
      <?php foreach ($rows as $article): ?>
      <a class="news-feed-card" href="<?= base_url('berita/' . $article['slug']) ?>">
        <div class="news-feed-thumb">
          <?php if (! empty($article['thumbnail'])): ?>
            <img src="<?= base_url('uploads/' . esc($article['thumbnail'])) ?>" alt="<?= esc($article['title']) ?>" loading="lazy">
          <?php else: ?>
            <span aria-hidden="true">SMTI ACEH</span>
          <?php endif; ?>
          <?php if (strtolower((string) ($article['category_slug'] ?? '')) === 'pengumuman' || strtolower((string) ($article['category'] ?? '')) === 'pengumuman'): ?>
            <span class="news-feed-announcement">Pengumuman</span>
          <?php endif; ?>
        </div>
        <div class="news-feed-card-body">
          <span class="news-feed-meta"><?= esc(strtoupper($article['category'] ?? 'Berita')) ?> <i>·</i> <?= esc(tgl_id($article['published_at'])) ?></span>
          <h3><?= esc($article['title']) ?></h3>
          <p><?= esc(ringkas($article, 125)) ?></p>
          <span class="news-feed-read">Baca artikel <b aria-hidden="true">→</b></span>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
      <p class="news-feed-empty">Belum ada berita yang cocok dengan pilihan ini.</p>
    <?php endif; ?>

  </section>

  <section class="news-archive" id="arsip" aria-labelledby="archiveHeading">
    <div class="news-archive-heading">
      <div>
        <span class="news-hub-eyebrow">JELAJAHI KEMBALI</span>
        <h2 id="archiveHeading">Daftar Berita Arsip</h2>
        <p>Temukan kembali informasi dan cerita dari sekolah.</p>
      </div>
      <?php if ($archiveTotal > 0): ?>
        <span class="news-archive-count"><?= number_format($archiveTotal, 0, ',', '.') ?> arsip</span>
      <?php endif; ?>
    </div>

    <?php if ($archiveRows): ?>
    <div class="news-archive-list">
      <?php foreach ($archiveRows as $article): ?>
      <a class="news-archive-item" href="<?= base_url('berita/' . $article['slug']) ?>">
        <div class="news-archive-copy">
          <div class="news-archive-meta">
            <span class="news-archive-category"><?= esc($article['category'] ?? 'Berita') ?></span>
            <time datetime="<?= esc(str_replace(' ', 'T', $article['published_at'])) ?>"><?= esc(tgl_id($article['published_at'])) ?></time>
          </div>
          <h3><?= esc($article['title']) ?></h3>
          <p><?= esc(ringkas($article, 145)) ?></p>
        </div>
        <span class="news-archive-arrow" aria-hidden="true">↗</span>
      </a>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
      <p class="news-archive-empty">Belum ada berita arsip yang cocok dengan pilihan ini.</p>
    <?php endif; ?>

    <?php if ($archiveTotal > 0): ?>
    <nav class="news-pager" aria-label="Navigasi halaman arsip berita">
      <?php if ($archivePage > 1): ?>
        <a class="pager-btn" rel="prev" href="<?= esc($pageUrl($archivePage - 1)) ?>">&larr; Sebelumnya</a>
      <?php else: ?>
        <span class="pager-btn is-disabled" aria-disabled="true">&larr; Sebelumnya</span>
      <?php endif; ?>
      <div class="news-pager-center">
        <div class="pager-pages" aria-label="Pilih halaman arsip">
          <?php for ($number = 1; $number <= $archivePages; $number++): ?>
            <?php if ($number === $archivePage): ?>
              <span class="pager-num active" aria-current="page"><?= $number ?></span>
            <?php else: ?>
              <a class="pager-num" href="<?= esc($pageUrl($number)) ?>"><?= $number ?></a>
            <?php endif; ?>
          <?php endfor; ?>
        </div>
        <span class="news-pager-status">Halaman <?= $archivePage ?> dari <?= $archivePages ?></span>
      </div>
      <?php if ($archivePage < $archivePages): ?>
        <a class="pager-btn" rel="next" href="<?= esc($pageUrl($archivePage + 1)) ?>">Berikutnya &rarr;</a>
      <?php else: ?>
        <span class="pager-btn is-disabled" aria-disabled="true">Berikutnya &rarr;</span>
      <?php endif; ?>
    </nav>
    <?php endif; ?>
  </section>
</section>
<?= $this->endSection() ?>
