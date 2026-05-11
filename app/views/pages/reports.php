<?php // app/Views/pages/reports.php ?>
<div class="sec-hdr">
  <h2 class="sec-title">Laporan & Export</h2>
  <p class="sec-sub">Template laporan analitik terformat untuk distribusi internal, audit, dan kebutuhan kebijakan kesehatan</p>
</div>

<!-- Report stats -->
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px">
  <?php $stats=[['12','Laporan Tersedia','#14B8A6'],['4','Format Didukung','#3B82F6'],['2.4 GB','Total Ukuran','#8B5CF6'],['2025','Tahun Data','#F59E0B']];
  foreach($stats as [$v,$l,$c]): ?>
  <div class="card" style="padding:16px;border-top:3px solid <?= $c ?>">
    <div class="mono" style="font-size:22px;font-weight:800;color:<?= $c ?>"><?= $v ?></div>
    <div style="font-size:12px;color:var(--txt-2);margin-top:3px"><?= $l ?></div>
  </div>
  <?php endforeach; ?>
</div>

<div class="reports-grid">
<?php
$reports = [
  [1,'Distribusi Nasional','Sebaran RS seluruh Indonesia per provinsi, kelas, kepemilikan.','2.4 MB','PDF','<path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>','rgba(20,184,166,.1)','#14B8A6'],
  [2,'Kapasitas Tempat Tidur','Perbandingan rawat inap per provinsi dengan proyeksi kebutuhan.','1.8 MB','PDF','<path d="M3 9v7a2 2 0 002 2h14a2 2 0 002-2V9"/><path d="M3 9V5a2 2 0 012-2h14a2 2 0 012 2v4"/>','rgba(139,92,246,.1)','#8B5CF6'],
  [3,'Laporan SDM Kesehatan','Data tenaga kerja, rasio TT, distribusi SDM per wilayah.','3.1 MB','Excel','<path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/>','rgba(16,185,129,.1)','#10B981'],
  [4,'Dashboard Eksekutif','KPI utama, tren, dan rekomendasi kebijakan untuk pimpinan.','856 KB','PDF','<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>','rgba(59,130,246,.1)','#3B82F6'],
  [5,'Ketimpangan Layanan','Identifikasi gap layanan antar wilayah untuk alokasi anggaran.','2.2 MB','PDF','<path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>','rgba(245,158,11,.1)','#F59E0B'],
  [6,'Data Mentah RS (CSV)','Export lengkap seluruh data untuk pengolahan lebih lanjut.','4.7 MB','CSV','<path d="M4 6h16M4 10h16M4 14h16M4 18h16"/>','rgba(236,72,153,.1)','#EC4899'],
  [7,'Analisis BLU','Distribusi dan performa Badan Layanan Umum RS pemerintah.','1.4 MB','PDF','<path d="M3 9h18M3 15h18M12 3v18"/>','rgba(14,165,233,.1)','#0EA5E9'],
  [8,'Top 50 RS Terbaik','Peringkat nasional berdasarkan kapasitas, SDM, dan layanan.','980 KB','PDF','<path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>','rgba(168,85,247,.1)','#A855F7'],
  [9,'Profil Provinsi Lengkap','Analisis mendalam per provinsi — 34 halaman, 1 laporan.','8.2 MB','PDF','<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 010 20"/>','rgba(20,184,166,.1)','#14B8A6'],
];
foreach($reports as [$id,$title,$desc,$size,$fmt,$icon,$ibg,$ic]):
?>
<div class="rep-card" onclick="LensaApp.downloadReport('<?= htmlspecialchars($title) ?>','<?= $fmt ?>')">
  <div class="rep-icon" style="background:<?= $ibg ?>">
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="color:<?= $ic ?>"><?= $icon ?></svg>
  </div>
  <div class="rep-ttl"><?= htmlspecialchars($title) ?></div>
  <div class="rep-desc"><?= htmlspecialchars($desc) ?></div>
  <div class="rep-foot">
    <div class="rep-meta"><?= $size ?> · <?= $fmt ?></div>
    <button class="btn-dl">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
      Unduh
    </button>
  </div>
</div>
<?php endforeach; ?>
</div>