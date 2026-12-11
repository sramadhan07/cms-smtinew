<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<article>
  <header class="phero">
    <a class="back" href="<?= base_url() ?>#program">&larr; Program Keahlian</a>
    <span class="tag">PROGRAM KEAHLIAN · TKI</span>
    <h1 class="serif"><?= esc($title) ?></h1>
    <p class="meta"><?= esc($description) ?></p>
  </header>
  <div class="prose">
    <p>Teknik Kimia Industri mengenalkan peserta didik pada cara bahan baku diolah menjadi produk melalui rangkaian proses industri. Pembelajaran menggabungkan pemahaman proses, keterampilan praktik, ketelitian, dan budaya kerja yang aman.</p>
    <h2>Ruang lingkup pembelajaran</h2>
    <ul>
      <li>Dasar proses kimia dan alur produksi industri.</li>
      <li>Pengoperasian serta pemantauan unit dan peralatan proses.</li>
      <li>Pengukuran kondisi proses, pencatatan data, dan pengendalian mutu.</li>
      <li>Keselamatan dan kesehatan kerja serta kepedulian terhadap lingkungan.</li>
    </ul>
    <h2>Bekal untuk dunia kerja</h2>
    <p>Lulusan dapat mengembangkan karier pada bidang operasi proses, produksi, pemantauan mutu, atau pengelolaan utilitas di industri yang relevan. Kesempatan kerja bergantung pada kebutuhan perusahaan, kompetensi, dan persyaratan yang berlaku.</p>
    <p>Peserta didik juga membangun kemampuan bekerja dalam tim, mengikuti prosedur, membaca data teknis, dan menyelesaikan masalah secara sistematis.</p>
  </div>
</article>

<section class="sec" style="padding-top:0">
  <h2 class="serif">Jelajahi program lainnya</h2>
  <div class="grid">
    <a class="card" href="<?= base_url('program/analisis-pengujian-laboratorium') ?>"><span class="n">APL</span><h3 class="serif">Analisis Pengujian Laboratorium</h3><p>Kenali pembelajaran analisis dan pengujian sampel.</p></a>
    <a class="card" href="<?= base_url('program/teknik-mekanik-industri') ?>"><span class="n">TMI</span><h3 class="serif">Teknik Mekanik Industri</h3><p>Kenali pembelajaran manufaktur dan perawatan mesin.</p></a>
  </div>
</section>
<section class="band">
  <h2>Siap mengenal lebih jauh SMK SMTI Banda Aceh?</h2>
  <a href="<?= base_url('spmb') ?>" class="btn white-glass">Informasi SPMB &rarr;</a>
</section>
<?= $this->endSection() ?>
