<?php // app/Views/pages/comparison.php
$filterOpts = $filterOpts ?? [];
?>
<div class="sec-hdr">
  <div class="flex-between">
    <div>
      <h2 class="sec-title">Analisis Komparatif</h2>
      <p class="sec-sub">Bandingkan kapasitas, SDM, dan layanan antar provinsi, kelas, atau kepemilikan</p>
    </div>
    <div class="seg" id="cmpTypeSeg">
      <button class="seg-btn active" onclick="LensaApp.setCmpType('province',this)">Provinsi</button>
      <button class="seg-btn"        onclick="LensaApp.setCmpType('class',this)">Kelas RS</button>
      <button class="seg-btn"        onclick="LensaApp.setCmpType('ownership',this)">Kepemilikan</button>
    </div>
  </div>
</div>

<div class="card" style="margin-bottom:18px">
  <div class="card-hdr"><div><div class="card-ttl">Pilih Item untuk Dibandingkan</div><div class="card-sub">Pilih minimal 2 item · maksimal 6</div></div></div>
  <div class="card-body" style="display:flex;flex-wrap:wrap;gap:7px" id="cmpOptionsList">
    <?php foreach($filterOpts['provinces'] ?? [] as $p): ?>
    <button class="seg-btn cmp-opt" style="border:1px solid var(--border)" data-val="<?= htmlspecialchars($p) ?>" onclick="LensaApp.toggleComp(this)"><?= htmlspecialchars($p) ?></button>
    <?php endforeach; ?>
  </div>
</div>

<div id="cmpResultsWrap">
  <div class="empty" style="margin-top:10px">
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
    <div class="empty-ttl">Pilih item untuk membandingkan</div>
    <div class="empty-sub">Pilih 2+ item dari daftar di atas</div>
  </div>
</div>

<div id="cmpChartWrap" style="display:none;margin-top:18px">
  <div class="card"><div class="card-hdr"><div class="card-ttl">Perbandingan Visual</div></div><div class="card-body"><div id="ax-cmp" style="min-height:300px"></div></div></div>
</div>