<?php // app/Views/pages/analytics.php ?>
<div class="sec-hdr">
  <h2 class="sec-title">Deep Analytics</h2>
  <p class="sec-sub">Analisis mendalam kapasitas tempat tidur, distribusi SDM, dan layanan per provinsi.</p>
</div>
<div class="charts-grid">
  <div class="card chart-full">
    <div class="card-hdr">
      <div><div class="card-ttl">Kapasitas Tempat Tidur per Provinsi</div><div class="card-sub">Total kapasitas rawat inap berdasarkan wilayah</div></div>
      <div class="seg" id="bedMetricSeg">
        <button class="seg-btn active" onclick="LensaApp.setBedMetric('total',this)">Total</button>
        <button class="seg-btn" onclick="LensaApp.setBedMetric('avg',this)">Rata-rata/RS</button>
      </div>
    </div>
    <div class="card-body"><div id="ax-beds" style="min-height:300px"></div></div>
  </div>
  <div class="card">
    <div class="card-hdr"><div><div class="card-ttl">Distribusi TT per Kelas RS</div><div class="card-sub">Kapasitas rawat inap per akreditasi kelas</div></div></div>
    <div class="card-body"><div id="ax-class-beds" style="min-height:260px"></div></div>
  </div>
  <div class="card">
    <div class="card-hdr"><div><div class="card-ttl">Tenaga Kerja per Provinsi</div><div class="card-sub">Distribusi SDM kesehatan terdaftar</div></div></div>
    <div class="card-body"><div id="ax-workforce" style="min-height:260px"></div></div>
  </div>
  <div class="card chart-full">
    <div class="card-hdr"><div><div class="card-ttl">Distribusi Layanan per Provinsi</div><div class="card-sub">Jumlah jenis layanan kesehatan aktif</div></div></div>
    <div class="card-body"><div id="ax-services" style="min-height:260px"></div></div>
  </div>
</div>