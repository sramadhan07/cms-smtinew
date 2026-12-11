<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<article>
  <header class="phero">
    <a class="back" href="<?= base_url('berita') ?>">&larr; Semua Berita</a>
    <span class="tag"><?= esc($post['category'] ?? 'Berita') ?></span>
    <h1 class="serif"><?= esc($post['title']) ?></h1>
    <div class="meta"><?= esc(tgl_id($post['published_at'])) ?> &middot; <?= esc($post['author'] ?? 'Redaksi') ?> &middot; <?= $mins ?> menit baca</div>
    <?php if ($tags): ?>
      <nav class="news-category-tabs" aria-label="Tag berita" style="margin-top:1rem">
        <?php foreach ($tags as $tag): ?>
          <a href="<?= esc(base_url('berita') . '?' . http_build_query(['tag' => $tag['slug']])) ?>"><?= esc($tag['name']) ?></a>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>
  </header>
  <?php if (! empty($post['thumbnail'])): ?>
    <figure class="news-cover">
      <img src="<?= base_url('uploads/' . esc($post['thumbnail'])) ?>" alt="<?= esc($post['title']) ?>">
    </figure>
  <?php endif; ?>
  <div class="prose"><?= clean_html((string) $post['content']) ?></div>
</article>
<?php if ($related): ?>
<section class="sec" style="padding-top:0">
  <h2 class="serif" style="font-size:2rem">Baca juga</h2>
  <div class="grid">
    <?php foreach ($related as $a): ?>
    <a class="card rv" href="<?= base_url('berita/' . $a['slug']) ?>">
      <?php if (! empty($a['thumbnail'])): ?>
        <div class="news-related-thumb"><img src="<?= base_url('uploads/' . esc($a['thumbnail'])) ?>" alt="" loading="lazy"></div>
      <?php endif; ?>
      <span class="n"><?= esc(tgl_id($a['published_at'])) ?></span>
      <h3 class="serif"><?= esc($a['title']) ?></h3><p><?= esc(ringkas($a, 100)) ?></p>
    </a>
    <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>
<?= $this->endSection() ?>
