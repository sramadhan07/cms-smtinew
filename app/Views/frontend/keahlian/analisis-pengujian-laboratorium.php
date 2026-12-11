<?= $this->extend('frontend/layout') ?>

<?= $this->section('content') ?>
<article>
  <header class="phero">
    <a class="back" href="<?= base_url() ?>#keahlian">&larr; Keahlian</a>
    <span class="tag">KEAHLIAN · APL</span>
    <h1 class="serif"><?= esc($title) ?></h1>
    <p class="meta"><?= esc($description) ?></p>
  </header>
  <div class="prose">
    <p>Analisis Pengujian Laboratorium membekali peserta didik dengan ketelitian dan keterampilan untuk menyiapkan sampel, melakukan pengujian, serta mencatat dan menafsirkan hasil sesuai prosedur. Keahlian ini menghubungkan dasar ilmu kimia dengan praktik pengujian dan pengendalian mutu.</p>
    <h2>Ruang lingkup pembelajaran</h2>
    <ul>
      <li>Teknik pengambilan, penanganan, dan penyiapan sampel.</li>
      <li>Dasar analisis kimia dan metode pengujian laboratorium.</li>
      <li>Penggunaan peralatan laboratorium serta pencatatan hasil secara teliti.</li>
      <li>Jaminan mutu, keselamatan kerja, dan penanganan bahan sesuai prosedur.</li>
    </ul>
    <h2>Bekal untuk dunia kerja</h2>
    <p>Kompetensi ini relevan untuk pekerjaan awal di laboratorium pengujian, pengawasan mutu, dan layanan analisis pada berbagai sektor industri. Jenis pekerjaan dan ruang lingkup tugas mengikuti kebutuhan serta ketentuan tempat kerja.</p>
    <p>Ketelitian, tanggung jawab terhadap data, kemampuan mengikuti instruksi, dan komunikasi hasil menjadi bagian penting dari kesiapan kerja di bidang laboratorium.</p>
  </div>
</article>

<section class="sec" style="padding-top:0">
  <h2 class="serif">Jelajahi keahlian lainnya</h2>
  <div class="grid">
    <a class="card" href="<?= base_url('keahlian/teknik-kimia-industri') ?>"><span class="n">TKI</span><h3 class="serif">Teknik Kimia Industri</h3><p>Kenali pembelajaran proses produksi industri kimia.</p></a>
    <a class="card" href="<?= base_url('keahlian/teknik-mekanik-industri') ?>"><span class="n">TMI</span><h3 class="serif">Teknik Mekanik Industri</h3><p>Kenali pembelajaran manufaktur dan perawatan mesin.</p></a>
  </div>
</section>
<section class="band">
  <h2>Siap mengenal lebih jauh SMK SMTI Banda Aceh?</h2>
  <a href="<?= base_url('spmb') ?>" class="btn white-glass">Informasi SPMB &rarr;</a>
</section>
<?= $this->endSection() ?>
