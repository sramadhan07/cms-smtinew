<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<article>
  <header class="phero">
    <a class="back" href="<?= base_url() ?>#keahlian">&larr; Keahlian</a>
    <span class="tag">KEAHLIAN · TMI</span>
    <h1 class="serif"><?= esc($title) ?></h1>
    <p class="meta"><?= esc($description) ?></p>
  </header>
  <div class="prose">
    <p>Teknik Mekanik Industri berfokus pada keterampilan mekanik yang mendukung kegiatan produksi dan pemeliharaan di lingkungan industri. Peserta didik mempelajari cara memahami gambar teknis, menggunakan peralatan kerja, dan menerapkan prosedur yang aman.</p>
    <h2>Ruang lingkup pembelajaran</h2>
    <ul>
      <li>Gambar teknik, pengukuran, dan penggunaan alat kerja mekanik.</li>
      <li>Dasar proses manufaktur, perakitan, dan fabrikasi.</li>
      <li>Pemeriksaan kondisi, perawatan, dan perbaikan mesin industri.</li>
      <li>Keselamatan kerja, ketelitian, dan pemeliharaan area kerja.</li>
    </ul>
    <h2>Bekal untuk dunia kerja</h2>
    <p>Kompetensi Teknik Mekanik Industri dapat menjadi bekal untuk berkembang pada bidang pemeliharaan mesin, produksi, fabrikasi, atau perakitan di sektor industri yang sesuai. Penempatan dan tanggung jawab kerja ditentukan oleh kebutuhan perusahaan dan kompetensi yang dimiliki.</p>
    <p>Selain keterampilan teknis, peserta didik membangun disiplin, kemampuan membaca instruksi kerja, kolaborasi, dan kebiasaan mengutamakan keselamatan.</p>
  </div>
</article>

<section class="sec" style="padding-top:0">
  <h2 class="serif">Jelajahi keahlian lainnya</h2>
  <div class="grid">
    <a class="card" href="<?= base_url('keahlian/teknik-kimia-industri') ?>"><span class="n">TKI</span><h3 class="serif">Teknik Kimia Industri</h3><p>Kenali pembelajaran proses produksi industri kimia.</p></a>
    <a class="card" href="<?= base_url('keahlian/analisis-pengujian-laboratorium') ?>"><span class="n">APL</span><h3 class="serif">Analisis Pengujian Laboratorium</h3><p>Kenali pembelajaran analisis dan pengujian sampel.</p></a>
  </div>
</section>
<section class="band">
  <h2>Siap mengenal lebih jauh SMK SMTI Banda Aceh?</h2>
  <a href="<?= base_url('spmb') ?>" class="btn white-glass">Informasi SPMB &rarr;</a>
</section>
<?= $this->endSection() ?>
