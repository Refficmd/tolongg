<?php
// app/Views/layouts/main.php
$pageLabels = [
    'dashboard'  => ['Healthcare Dashboard', 'Ringkasan analitik nasional'],
    'analytics'  => ['Deep Analytics',        'Kapasitas & SDM mendalam'],
    'hospitals'  => ['Data Rumah Sakit',       'Direktori lengkap · klik baris untuk detail'],
    'top'        => ['Top Analysis',           'Peringkat fasilitas terbaik'],
    'regional'   => ['Peta Regional',          'Sebaran geografis fasilitas kesehatan'],
    'insights'   => ['Smart Insights',         'Temuan strategis berbasis data'],
    'comparison' => ['Komparatif',             'Perbandingan multi-dimensi'],
    'reports'    => ['Laporan & Export',       'Unduh laporan terformat'],
    'settings'   => ['Pengaturan',             'Konfigurasi platform & preferensi'],
];
$pLabel = $pageLabels[$pageKey] ?? ['Lensa Medika', ''];
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0,maximum-scale=1.0"/>
<title><?= htmlspecialchars($pLabel[0]) ?> — <?= APP_NAME ?></title>
<link rel="stylesheet" href="/public/css/main.css"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://cdn.jsdelivr.net/npm/vue@3/dist/vue.global.prod.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.45.2/dist/apexcharts.min.js" defer></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" defer></script>
<script src="/public/js/app.js" defer></script>
</head>
<body>

<div class="mob-ov" id="mobOv"></div>

<div class="layout" id="lensa-app">

  <!-- ════ SIDEBAR ════ -->
  <aside class="sidebar" id="sidebar">
    <div class="sb-brand">
      <div class="sb-logo">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
          <path d="M9 12l2 2 4-4"/>
        </svg>
      </div>
      <div class="sb-title">
        <h2><?= APP_NAME ?></h2>
        <p>Healthcare Analytics</p>
      </div>
    </div>

    <nav class="sb-nav">
      <div class="sb-section">ANALITIK</div>
      <?php
      $navItems = [
        ['dashboard',  'Dashboard',   '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>', 'Live'],
        ['analytics',  'Analytics',   '<path d="M3 3v18h18"/><path d="m7 16 4-4 4 4 4-4"/>', null],
        ['hospitals',  'Data RS',     '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 21V9M12 3v6M12 3h-3m3 0h3"/>', null],
        ['top',        'Top Analysis','<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>', null],
      ];
      $geoItems = [
        ['regional','Peta Regional','<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 4 10 15 15 0 0 1-4 10 15 15 0 0 1-4-10 15 15 0 0 1 4-10z"/>', null],
      ];
      $intelItems = [
        ['insights',  'Smart Insights','<path d="M9.663 17h4.673M12 3v1m6.364 1.636-.707.707M21 12h-1M4 12H3m3.343-5.657-.707-.707m2.828 9.9a5 5 0 1 1 7.072 0l-.548.547A3.374 3.374 0 0 0 14 18.469V19a2 2 0 1 1-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>',null],
        ['comparison','Komparatif',    '<path d="M9 3H5a2 2 0 0 0-2 2v4m6-6h10a2 2 0 0 1 2 2v4M9 3v18m0 0h10a2 2 0 0 0 2-2V9M9 21H5a2 2 0 0 1-2-2V9m0 0h18"/>',null],
        ['reports',   'Laporan',       '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>',null],
        ['settings',  'Pengaturan',    '<path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/>',null],
      ];
      function navLink(array $item, string $current): void {
        [$key, $label, $icon, $badge] = $item;
        $active = $key === $current ? 'active' : '';
        echo '<a href="/'.$key.'" class="nav-item '.$active.'" aria-label="'.$label.'">';
        echo '<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">'.$icon.'</svg>';
        echo '<span class="nav-label">'.$label.'</span>';
        if ($badge) echo '<span class="nav-badge">'.$badge.'</span>';
        echo '</a>';
      }
      foreach ($navItems    as $item) navLink($item, $pageKey);
      echo '<div class="sb-section" style="margin-top:6px">GEOGRAFI</div>';
      foreach ($geoItems    as $item) navLink($item, $pageKey);
      echo '<div class="sb-section" style="margin-top:6px">INTELIJEN</div>';
      foreach ($intelItems  as $item) navLink($item, $pageKey);
      ?>
    </nav>

    <div class="sb-footer">
      <button class="collapse-btn" id="collapseBtn" onclick="LensaApp.toggleSidebar()">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
        <span class="collapse-lbl">Sembunyikan</span>
      </button>
    </div>
  </aside>

  <!-- ════ MAIN ════ -->
  <div class="main" id="mainWrap">

    <!-- TOPBAR -->
    <header class="topbar">
      <button class="tb-icon-btn mob-menu-btn" onclick="LensaApp.toggleMobile()" aria-label="Menu">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M3 12h18M3 6h18M3 18h18"/></svg>
      </button>

      <div class="tb-page">
        <h1><?= htmlspecialchars($pLabel[0]) ?></h1>
        <p><?= htmlspecialchars($pLabel[1]) ?></p>
      </div>

      <div class="tb-search">
        <svg class="tb-search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
        <input type="search" id="globalSearch" placeholder="Cari rumah sakit, provinsi…" autocomplete="off" onkeydown="LensaApp.onSearchKey(event)"/>
      </div>

      <div class="tb-right">

        <!-- NOTIFICATIONS -->
        <div class="dropdown-wrap" id="notifWrap">
          <button class="tb-icon-btn" onclick="LensaApp.toggleDropdown('notif')" aria-label="Notifikasi">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
            <span class="notif-dot" id="notifDot"></span>
          </button>
          <div class="dropdown-menu hidden" id="notifMenu" style="min-width:300px">
            <div class="dropdown-header" style="display:flex;justify-content:space-between;align-items:center">
              <span class="dropdown-title">Notifikasi</span>
              <button onclick="LensaApp.markAllRead()" style="font-size:11px;color:var(--teal);background:none;border:none;cursor:pointer;font-weight:600">Tandai semua dibaca</button>
            </div>
            <?php $notifs = [
              ['Pembaruan Data','Dataset Kaggle diperbarui — 2.873 RS tercatat','2 jam lalu',true],
              ['Laporan Siap','Dashboard Eksekutif Q4 telah dirender','5 jam lalu',true],
              ['Alert Kapasitas','3 provinsi di bawah rata-rata nasional TT/RS','1 hari lalu',false],
              ['Sistem','Backup database berhasil dijalankan','2 hari lalu',false],
            ]; foreach($notifs as [$t,$s,$ts,$unread]): ?>
            <div class="notif-item" style="display:flex;gap:10px;align-items:flex-start">
              <?php if($unread): ?><div class="notif-dot-unread" style="margin-top:4px;flex-shrink:0"></div><?php else: ?><div style="width:7px;flex-shrink:0"></div><?php endif; ?>
              <div style="flex:1">
                <div class="notif-title"><?= $t ?></div>
                <div class="notif-sub"><?= $s ?></div>
                <div style="font-size:10.5px;color:var(--txt-m);margin-top:3px"><?= $ts ?></div>
              </div>
            </div>
            <?php endforeach; ?>
            <div class="dropdown-divider"></div>
            <div style="padding:10px 16px;text-align:center"><a href="#" style="font-size:12px;font-weight:600;color:var(--teal)">Lihat semua notifikasi</a></div>
          </div>
        </div>

        <!-- EXPORT -->
        <div class="dropdown-wrap" id="exportWrap">
          <button class="tb-icon-btn" onclick="LensaApp.toggleDropdown('export')" aria-label="Export">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
          </button>
          <div class="dropdown-menu hidden" id="exportMenu">
            <div class="dropdown-header"><span class="dropdown-title">Export Data</span></div>
            <div class="dropdown-item" onclick="LensaApp.exportCSV()">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
              <span class="di-label">Export CSV</span><span class="di-badge" style="background:rgba(16,185,129,.1);color:var(--ok)">CSV</span>
            </div>
            <div class="dropdown-item" onclick="LensaApp.exportJSON()">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
              <span class="di-label">Export JSON</span><span class="di-badge" style="background:rgba(59,130,246,.1);color:#3B82F6">JSON</span>
            </div>
            <div class="dropdown-item" onclick="LensaApp.printPage()">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
              <span class="di-label">Cetak Halaman</span>
            </div>
          </div>
        </div>

        <!-- SETTINGS QUICK -->
        <div class="dropdown-wrap" id="settingsWrap">
          <button class="tb-icon-btn" onclick="LensaApp.toggleDropdown('settings')" aria-label="Pengaturan">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
          <div class="dropdown-menu hidden" id="settingsMenu">
            <div class="dropdown-header"><span class="dropdown-title">Pengaturan Cepat</span></div>
            <!-- Dark Mode Toggle -->
            <div class="dropdown-item theme-toggle" onclick="LensaApp.toggleTheme()">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
              <span class="di-label">Dark Mode</span>
              <div class="toggle-track" id="themeTrack"><div class="toggle-thumb"></div></div>
            </div>
            <div class="dropdown-divider"></div>
            <div class="dropdown-item" onclick="LensaApp.toggleSidebar()">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18"/></svg>
              <span class="di-label">Toggle Sidebar</span>
            </div>
            <div class="dropdown-item" onclick="window.location.href='/settings'">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/><circle cx="12" cy="12" r="3"/></svg>
              <span class="di-label">Pengaturan Lengkap</span>
            </div>
          </div>
        </div>

        <div class="tb-divider"></div>

        <!-- USER PROFILE -->
        <div class="dropdown-wrap" id="profileWrap">
          <div class="avatar" onclick="LensaApp.toggleDropdown('profile')" title="Admin Kemenkes">KM</div>
          <div class="dropdown-menu hidden" id="profileMenu">
            <div class="dropdown-header">
              <div style="font-size:13px;font-weight:700;color:var(--txt)">Kemenkes Admin</div>
              <div style="font-size:12px;color:var(--txt-m);margin-top:1px">admin@kemkes.go.id</div>
            </div>
            <div class="dropdown-item"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg><span class="di-label">Profil Pengguna</span></div>
            <div class="dropdown-item"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path d="M3 9h18M3 15h18M12 3v18"/></svg><span class="di-label">Kelola Akses</span></div>
            <div class="dropdown-divider"></div>
            <div class="dropdown-item" style="color:var(--err)"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="color:var(--err)"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg><span class="di-label">Keluar</span></div>
          </div>
        </div>
      </div>
    </header>

    <!-- PAGE CONTENT -->
    <main class="page" role="main">
      <?php require __DIR__ . "/../pages/$pageKey.php"; ?>
    </main>

  </div><!-- /main -->
</div><!-- /layout -->

<!-- HOSPITAL MODAL -->
<div class="modal-ov" id="hospitalModal">
  <div class="modal" id="modalContent">
    <div class="modal-hdr">
      <div>
        <div class="modal-ttl" id="modalName">—</div>
        <div class="modal-sub-txt" id="modalLocation">—</div>
      </div>
      <button class="modal-close" onclick="LensaApp.closeModal()" aria-label="Tutup">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
      </button>
    </div>
    <div class="modal-body">
      <div class="modal-stats">
        <div class="m-stat"><div class="m-stat-val" id="modalBeds">—</div><div class="m-stat-lbl">Tempat Tidur</div></div>
        <div class="m-stat"><div class="m-stat-val" id="modalSvc">—</div><div class="m-stat-lbl">Layanan</div></div>
        <div class="m-stat"><div class="m-stat-val" id="modalWf">—</div><div class="m-stat-lbl">Tenaga Kerja</div></div>
      </div>
      <!-- Ratio -->
      <div id="modalRatioWrap" style="background:var(--bg-alt);border:1px solid var(--border);border-radius:var(--r-sm);padding:13px;margin-bottom:16px">
        <div style="display:flex;justify-content:space-between;margin-bottom:7px">
          <span style="font-size:12px;font-weight:600;color:var(--txt-2)">Rasio Tenaga Kerja / Tempat Tidur</span>
          <span class="mono" style="font-size:13px;font-weight:700;color:var(--teal)" id="modalRatioVal">—</span>
        </div>
        <div style="height:6px;background:var(--border);border-radius:3px;overflow:hidden">
          <div id="modalRatioBar" style="height:100%;background:linear-gradient(90deg,var(--teal),var(--teal-lt));border-radius:3px;transition:width .6s;width:0%"></div>
        </div>
        <div style="font-size:11px;color:var(--txt-m);margin-top:6px" id="modalRatioNote">—</div>
      </div>
      <div class="m-info-grid" id="modalInfo"></div>
    </div>
  </div>
</div>

<!-- TOAST -->
<div id="toast" style="position:fixed;bottom:24px;right:24px;z-index:500;transition:all .3s;opacity:0;transform:translateY(10px)">
  <div style="background:var(--navy);color:#fff;padding:12px 18px;border-radius:var(--r);font-size:13px;font-weight:500;box-shadow:var(--sh-lg);display:flex;align-items:center;gap:10px;max-width:320px">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
    <span id="toastMsg">—</span>
  </div>
</div>

<script>
// ── PHP-injected data for JS ──
window.LensaConfig = {
  dbConnected: <?= $dbOk ? 'true' : 'false' ?>,
  pageKey: <?= json_encode($pageKey) ?>,
  perPageOptions: <?= json_encode(PER_PAGE_OPTIONS) ?>,
  perPageDefault: <?= PER_PAGE_DEFAULT ?>,
  filterOpts: <?= json_encode($filterOpts ?? []) ?>,
  kpi: <?= json_encode($kpi ?? []) ?>,
};
</script>
</body>
</html>