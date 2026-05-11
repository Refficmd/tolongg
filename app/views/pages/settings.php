<?php // app/Views/pages/settings.php ?>
<div class="sec-hdr">
  <h2 class="sec-title">Pengaturan Platform</h2>
  <p class="sec-sub">Konfigurasi tampilan, data, dan preferensi dashboard Lensa Medika</p>
</div>

<div class="settings-grid">

  <!-- Appearance -->
  <div class="card">
    <div class="card-hdr"><div><div class="card-ttl">Tampilan</div><div class="card-sub">Tema dan preferensi visual</div></div></div>
    <div class="card-body" style="padding:8px 18px">
      <div class="setting-row">
        <div><div class="setting-lbl">Dark Mode</div><div class="setting-sub">Tema gelap untuk penggunaan malam hari</div></div>
        <div class="toggle-track" id="darkModeToggle" onclick="LensaApp.toggleTheme()" style="cursor:pointer"><div class="toggle-thumb"></div></div>
      </div>
      <div class="setting-row">
        <div><div class="setting-lbl">Sidebar Kompak</div><div class="setting-sub">Tampilkan sidebar dalam mode ikon saja</div></div>
        <div class="toggle-track" id="sidebarToggle" onclick="LensaApp.toggleSidebar()" style="cursor:pointer"><div class="toggle-thumb"></div></div>
      </div>
      <div class="setting-row">
        <div><div class="setting-lbl">Animasi</div><div class="setting-sub">Aktifkan transisi dan animasi UI</div></div>
        <div class="toggle-track on" id="animToggle" onclick="LensaApp.toggleSetting('anim',this)" style="cursor:pointer"><div class="toggle-thumb"></div></div>
      </div>
    </div>
  </div>

  <!-- Data & Display -->
  <div class="card">
    <div class="card-hdr"><div><div class="card-ttl">Data & Tampilan</div><div class="card-sub">Konfigurasi format data dan pagination</div></div></div>
    <div class="card-body" style="padding:8px 18px">
      <div class="setting-row">
        <div><div class="setting-lbl">Baris per Halaman Default</div><div class="setting-sub">Jumlah RS yang ditampilkan per halaman</div></div>
        <select class="perpage-select" id="defaultPerPage" onchange="LensaApp.savePerPage(this.value)" style="height:32px;padding:0 24px 0 8px">
          <?php foreach(PER_PAGE_OPTIONS as $opt): ?>
          <option value="<?= $opt ?>" <?= PER_PAGE_DEFAULT==$opt?'selected':'' ?>><?= $opt ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="setting-row">
        <div><div class="setting-lbl">Format Angka</div><div class="setting-sub">Pemisah ribuan dan desimal</div></div>
        <select class="perpage-select" style="height:32px;padding:0 24px 0 8px">
          <option>1.000.000 (ID)</option>
          <option>1,000,000 (EN)</option>
        </select>
      </div>
      <div class="setting-row">
        <div><div class="setting-lbl">Auto-refresh Data</div><div class="setting-sub">Perbarui chart otomatis setiap 5 menit</div></div>
        <div class="toggle-track" id="autoRefreshToggle" onclick="LensaApp.toggleSetting('autoRefresh',this)" style="cursor:pointer"><div class="toggle-thumb"></div></div>
      </div>
    </div>
  </div>

  <!-- Database Info -->
  <div class="card">
    <div class="card-hdr"><div><div class="card-ttl">Koneksi Database</div><div class="card-sub">Status dan informasi koneksi</div></div></div>
    <div class="card-body">
      <?php if($dbOk): ?>
      <div class="db-banner db-ok" style="margin-bottom:14px"><span class="db-dot-ok"></span>Terhubung ke <strong>lensa_medika</strong></div>
      <?php else: ?>
      <div class="db-banner db-err" style="margin-bottom:14px"><span class="db-dot-err"></span>Database tidak terhubung — mode demo aktif</div>
      <?php endif; ?>
      <div style="display:grid;gap:8px;font-size:12px">
        <?php $dbInfo=[['Host',DB_HOST],['Database',DB_NAME],['Charset',DB_CHARSET],['Mode',$dbOk?'Production (MySQL)':'Demo (Mock Data)'],['Total RS',number_format($kpi['total_hospitals']??0,0,',','.')]];
        foreach($dbInfo as [$k,$v]): ?>
        <div style="display:flex;gap:10px;padding:8px 12px;background:var(--bg-alt);border-radius:var(--r-sm)">
          <span style="color:var(--txt-m);font-weight:600;min-width:80px"><?= $k ?></span>
          <span style="color:var(--txt);font-family:var(--mono)"><?= htmlspecialchars($v) ?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- About -->
  <div class="card">
    <div class="card-hdr"><div><div class="card-ttl">Tentang Platform</div><div class="card-sub">Informasi versi dan teknologi</div></div></div>
    <div class="card-body">
      <div style="display:flex;flex-direction:column;gap:10px">
        <div style="display:flex;align-items:center;gap:12px;padding:12px;background:var(--bg-alt);border-radius:var(--r)">
          <div style="width:40px;height:40px;border-radius:10px;background:linear-gradient(135deg,var(--teal),var(--teal-dk));display:flex;align-items:center;justify-content:center">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#fff" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>
          </div>
          <div>
            <div style="font-size:14px;font-weight:800"><?= APP_NAME ?> v<?= APP_VERSION ?></div>
            <div style="font-size:12px;color:var(--txt-m)">Indonesia Healthcare Analytics Platform</div>
          </div>
        </div>
        <?php $tech=[['Backend','PHP 8+ Native MVC'],['Frontend','Vanilla JS + Chart.js + ApexCharts'],['Database','MySQL / MariaDB'],['Maps','Leaflet.js'],['Animasi','GSAP 3'],['Dataset','Kaggle Indonesian Hospital Dataset']];
        foreach($tech as [$k,$v]): ?>
        <div style="display:flex;justify-content:space-between;padding:7px 0;border-bottom:1px solid var(--border);font-size:12.5px">
          <span style="color:var(--txt-m)"><?= $k ?></span><span style="font-weight:600"><?= $v ?></span>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

</div>