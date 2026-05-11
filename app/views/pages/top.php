<?php // app/Views/pages/top.php ?>
<div class="sec-hdr">
  <div class="flex-between">
    <div>
      <h2 class="sec-title">Top Analysis</h2>
      <p class="sec-sub">10 Rumah sakit terbaik berdasarkan metrik kapasitas dan SDM</p>
    </div>
    <div class="seg" id="topMetricSeg">
      <button class="seg-btn active"  onclick="LensaApp.setTopMetric('beds',this)">Tempat Tidur</button>
      <button class="seg-btn"         onclick="LensaApp.setTopMetric('services',this)">Layanan</button>
      <button class="seg-btn"         onclick="LensaApp.setTopMetric('workforce',this)">Tenaga Kerja</button>
      <button class="seg-btn"         onclick="LensaApp.setTopMetric('ratio',this)">Rasio TK/TT</button>
    </div>
  </div>
</div>
<div class="card">
  <div class="card-hdr">
    <div><div class="card-ttl" id="topMetricTitle">Top 10 — Tempat Tidur Terbanyak</div><div class="card-sub">Diurutkan berdasarkan nilai tertinggi secara nasional</div></div>
  </div>
  <div class="card-body" id="topListWrap">
    <div class="spin-center"><div class="spinner"></div></div>
  </div>
</div>