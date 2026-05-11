<?php // app/Views/pages/dashboard.php ?>
<div class="sec-hdr">
  <div class="flex-between">
    <div>
      <h2 class="sec-title">Healthcare Overview</h2>
      <p class="sec-sub">Ringkasan analitik fasilitas kesehatan Indonesia · <?= number_format($kpi['total_hospitals'] ?? 0, 0, ',', '.') ?> RS tercatat</p>
    </div>
    <div class="live-badge"><span class="live-dot"></span>Data Aktif</div>
  </div>
</div>

<!-- DB STATUS -->
<?php if($dbOk): ?>
<div class="db-banner db-ok"><span class="db-dot-ok"></span>Terhubung ke database <strong>lensa_medika</strong> · <?= number_format($kpi['total_hospitals'] ?? 0, 0, ',', '.') ?> rumah sakit tersedia</div>
<?php else: ?>
<div class="db-banner db-err"><span class="db-dot-err"></span>Database tidak terhubung — menampilkan data demo. Konfigurasi di <code>config/database.php</code></div>
<?php endif; ?>

<!-- KPI CARDS -->
<div class="kpi-grid" id="kpiGrid">
  <?php
  $kpiDef = [
    ['total_hospitals', 'Total Rumah Sakit', 'Di '.($kpi['total_provinces']??34).' provinsi', '+3.2%', '#14B8A6', 'rgba(20,184,166,.08)', '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 21V9M12 3v6M12 3h-3m3 0h3"/>'],
    ['total_provinces', 'Total Provinsi',    'Seluruh wilayah Indonesia',                   null,    '#3B82F6', 'rgba(59,130,246,.08)',  '<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 010 20"/>'],
    ['total_beds',      'Total Tempat Tidur','Kapasitas rawat inap nasional',                '+1.8%', '#8B5CF6', 'rgba(139,92,246,.08)', '<path d="M3 9v7a2 2 0 002 2h14a2 2 0 002-2V9"/><path d="M3 9V5a2 2 0 012-2h14a2 2 0 012 2v4"/><path d="M9 9v6"/>'],
    ['total_services',  'Total Layanan',     'Jenis layanan aktif terdaftar',               null,    '#F59E0B', 'rgba(245,158,11,.08)',  '<path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>'],
    ['total_workforce', 'Total Tenaga Kerja','SDM kesehatan terdaftar',                     '+4.1%', '#10B981', 'rgba(16,185,129,.08)', '<path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>'],
  ];
  foreach($kpiDef as $i => [$key,$label,$sub,$trend,$color,$bg,$icon]): $val = $kpi[$key] ?? 0; ?>
  <div class="kpi-card" style="--kpi-color:<?= $color ?>;--kpi-bg:<?= $bg ?>">
    <div class="kpi-head">
      <div class="kpi-icon">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><?= $icon ?></svg>
      </div>
      <?php if($trend): ?>
      <div class="kpi-trend">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="18 15 12 9 6 15"/></svg>
        <?= $trend ?>
      </div>
      <?php endif; ?>
    </div>
    <div class="kpi-val" data-target="<?= $val ?>" id="kv<?= $i ?>">
      <?= number_format($val, 0, ',', '.') ?>
    </div>
    <div class="kpi-lbl"><?= $label ?></div>
    <div class="kpi-sub"><?= $sub ?></div>
    <div class="kpi-spark"><canvas id="sp<?= $i ?>" style="width:100%;height:34px"></canvas></div>
  </div>
  <?php endforeach; ?>
</div>

<!-- FILTER BAR -->
<?php require __DIR__.'/../components/filter_bar.php'; ?>

<!-- CHARTS GRID -->
<div class="charts-grid" id="chartsGrid">
  <div class="card chart-full">
    <div class="card-hdr">
      <div><div class="card-ttl">Distribusi Rumah Sakit per Provinsi</div><div class="card-sub">15 provinsi teratas berdasarkan jumlah fasilitas</div></div>
    </div>
    <div class="card-body" style="padding:14px 18px"><canvas id="ch-prov" height="230"></canvas></div>
  </div>
  <div class="card">
    <div class="card-hdr"><div><div class="card-ttl">Tipe Rumah Sakit</div><div class="card-sub">Distribusi jenis layanan</div></div></div>
    <div class="card-body"><canvas id="ch-type" height="210"></canvas></div>
  </div>
  <div class="card">
    <div class="card-hdr"><div><div class="card-ttl">Kelas Rumah Sakit</div><div class="card-sub">Distribusi akreditasi kelas</div></div></div>
    <div class="card-body"><canvas id="ch-class" height="210"></canvas></div>
  </div>
  <div class="card">
    <div class="card-hdr"><div><div class="card-ttl">Kepemilikan Institusi</div><div class="card-sub">Pemerintah vs Swasta</div></div></div>
    <div class="card-body"><canvas id="ch-own" height="210"></canvas></div>
  </div>
  <div class="card">
    <div class="card-hdr"><div><div class="card-ttl">Status BLU</div><div class="card-sub">Badan Layanan Umum</div></div></div>
    <div class="card-body"><canvas id="ch-blu" height="210"></canvas></div>
  </div>
</div>