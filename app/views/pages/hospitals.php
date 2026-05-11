<?php // app/Views/pages/hospitals.php
$pg        = $pagination ?? ['total'=>0,'page'=>1,'per_page'=>20,'total_pages'=>1];
$hospitals = $hospitals  ?? [];
$sortBy    = $sortBy     ?? 'nama';
$sortDir   = $sortDir    ?? 'ASC';

function sortLink(string $col, string $label, string $current, string $dir, string $page): string {
    $newDir = ($current === $col && $dir === 'ASC') ? 'DESC' : 'ASC';
    $icon   = '';
    if ($current === $col) $icon = $dir === 'ASC' ? ' ↑' : ' ↓';
    $qs = http_build_query(array_filter(array_merge($_GET, ['sort_by'=>$col,'sort_dir'=>$newDir,'page'=>1])));
    return '<a href="?'.$qs.'" style="color:inherit;text-decoration:none;white-space:nowrap">'.$label.$icon.'</a>';
}

// Generate page URL preserving all filters
function pageUrl(int $p): string {
    $q = array_merge($_GET, ['page' => $p]);
    return '?' . http_build_query(array_filter($q));
}

function kelasClass(string $k): string {
    return match($k) { 'A'=>'b-purple','B'=>'b-blue','C'=>'b-teal','D'=>'b-orange', default=>'b-gray' };
}
?>
<div class="sec-hdr">
  <div class="flex-between">
    <div>
      <h2 class="sec-title">Data Rumah Sakit</h2>
      <p class="sec-sub">Database lengkap fasilitas kesehatan Indonesia · Klik baris untuk detail</p>
    </div>
    <div style="font-size:12px;color:var(--txt-m)"><?= number_format($pg['total'],0,',','.') ?> hasil ditemukan</div>
  </div>
</div>

<!-- FILTERS -->
<div class="filter-bar" style="margin-bottom:14px">
  <form method="GET" action="/hospitals" id="hospitalFilterForm">
    <div class="filter-row">
      <select class="f-select" name="provinsi" onchange="this.form.submit()">
        <option value="">Semua Provinsi</option>
        <?php foreach($filterOpts['provinces'] ?? [] as $p): ?>
        <option value="<?= htmlspecialchars($p) ?>" <?= (($filters['provinsi']??'') === $p)?'selected':'' ?>><?= htmlspecialchars($p) ?></option>
        <?php endforeach; ?>
      </select>
      <select class="f-select" name="kelas" onchange="this.form.submit()">
        <option value="">Semua Kelas</option>
        <?php foreach($filterOpts['classes'] ?? [] as $c): ?>
        <option value="<?= htmlspecialchars($c) ?>" <?= (($filters['kelas']??'') === $c)?'selected':'' ?>>Kelas <?= htmlspecialchars($c) ?></option>
        <?php endforeach; ?>
      </select>
      <select class="f-select" name="jenis" onchange="this.form.submit()">
        <option value="">Semua Tipe</option>
        <?php foreach($filterOpts['types'] ?? [] as $t): ?>
        <option value="<?= htmlspecialchars($t) ?>" <?= (($filters['jenis']??'') === $t)?'selected':'' ?>><?= htmlspecialchars($t) ?></option>
        <?php endforeach; ?>
      </select>
      <select class="f-select" name="kepemilikan" onchange="this.form.submit()">
        <option value="">Semua Kepemilikan</option>
        <?php foreach($filterOpts['ownerships'] ?? [] as $o): ?>
        <option value="<?= htmlspecialchars($o) ?>" <?= (($filters['kepemilikan']??'') === $o)?'selected':'' ?>><?= htmlspecialchars($o) ?></option>
        <?php endforeach; ?>
      </select>
      <input class="f-input" type="search" name="search" value="<?= htmlspecialchars($filters['search']??'') ?>" placeholder="Cari nama RS, kota, provinsi…" oninput="clearTimeout(window._st);window._st=setTimeout(()=>this.form.submit(),400)"/>
      <input type="hidden" name="sort_by"  value="<?= htmlspecialchars($sortBy) ?>"/>
      <input type="hidden" name="sort_dir" value="<?= htmlspecialchars($sortDir) ?>"/>
      <input type="hidden" name="page"     value="1"/>
      <a href="/hospitals" class="btn-reset" style="display:inline-flex;align-items:center;height:34px;text-decoration:none">↺ Reset</a>
    </div>
  </form>
</div>

<div class="card">
  <div class="tbl-scroll" style="max-height:62vh">
    <table class="tbl" role="grid">
      <thead>
        <tr>
          <th><?= sortLink('nama',              'Nama RS',      $sortBy,$sortDir,'hospitals') ?></th>
          <th><?= sortLink('provinsi',          'Provinsi',     $sortBy,$sortDir,'hospitals') ?></th>
          <th><?= sortLink('kab_kota',               'kab_kota',     $sortBy,$sortDir,'hospitals') ?></th>
          <th>Tipe</th>
          <th>Kelas</th>
          <th>BLU</th>
          <th>Kepemilikan</th>
          <th><?= sortLink('total_tempat_tidur','Tempat Tidur', $sortBy,$sortDir,'hospitals') ?></th>
          <th><?= sortLink('total_layanan',     'Layanan',      $sortBy,$sortDir,'hospitals') ?></th>
          <th><?= sortLink('total_tenaga_kerja','Tenaga Kerja', $sortBy,$sortDir,'hospitals') ?></th>
        </tr>
      </thead>
      <tbody>
        <?php if(empty($hospitals)): ?>
        <tr><td colspan="10">
          <div class="empty">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <div class="empty-ttl">Tidak ada data</div>
            <div class="empty-sub">Coba ubah filter pencarian</div>
          </div>
        </td></tr>
        <?php else: foreach($hospitals as $h): ?>
        <tr onclick="LensaApp.openModal(<?= htmlspecialchars(json_encode($h), ENT_QUOTES) ?>)"
            role="button" style="cursor:pointer"
            title="Klik untuk detail <?= htmlspecialchars($h['nama']) ?>">
          <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"
              title="<?= htmlspecialchars($h['nama']) ?>"><?= htmlspecialchars($h['nama']) ?></td>
          <td><span class="badge b-teal"><?= htmlspecialchars($h['provinsi']) ?></span></td>
          <td style="color:var(--txt-2);font-size:12px"><?= htmlspecialchars($h['kab_kota']) ?></td>
          <td><span class="badge b-blue" style="max-width:130px;overflow:hidden;text-overflow:ellipsis;display:block"><?= htmlspecialchars($h['jenis']) ?></span></td>
          <td><span class="badge <?= kelasClass($h['kelas']) ?>"><?= htmlspecialchars($h['kelas']) ?></span></td>
          <td><span class="badge <?= $h['status_blu']==='BLU'?'b-green':'b-gray' ?>"><?= htmlspecialchars($h['status_blu'] ?? '—') ?></span></td>
          <td style="font-size:11.5px;color:var(--txt-2);max-width:130px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($h['kepemilikan']) ?></td>
          <td class="mono" style="font-weight:700"><?= number_format($h['total_tempat_tidur']??0,0,',','.') ?></td>
          <td class="mono"><?= number_format($h['total_layanan']??0,0,',','.') ?></td>
          <td class="mono"><?= number_format($h['total_tenaga_kerja']??0,0,',','.') ?></td>
        </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>

  <!-- PAGINATION FOOTER -->
  <div class="card-ft" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
    <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap">
      <span style="font-size:12px;color:var(--txt-m)">
        Halaman <strong><?= $pg['page'] ?></strong> dari <strong><?= $pg['total_pages'] ?></strong>
        &nbsp;·&nbsp; <?= number_format($pg['total'],0,',','.') ?> total
      </span>

      <!-- Per-page selector -->
      <form method="GET" action="/hospitals" id="perPageForm" style="display:inline">
        <?php foreach(array_filter($_GET, fn($k)=>$k!=='per_page'&&$k!=='page', ARRAY_FILTER_USE_KEY) as $k=>$v): ?>
        <input type="hidden" name="<?= htmlspecialchars($k) ?>" value="<?= htmlspecialchars($v) ?>"/>
        <?php endforeach; ?>
        <input type="hidden" name="page" value="1"/>
        <div class="perpage-wrap">
          <label for="perPageSel">Tampilkan:</label>
          <select class="perpage-select" id="perPageSel" name="per_page" onchange="this.form.submit()">
            <?php foreach(PER_PAGE_OPTIONS as $opt): ?>
            <option value="<?= $opt ?>" <?= $pg['per_page']==$opt?'selected':'' ?>><?= $opt ?></option>
            <?php endforeach; ?>
          </select>
          <span>per halaman</span>
        </div>
      </form>
    </div>

    <!-- Page buttons -->
    <nav class="pager" aria-label="Pagination">
      <?php
      $cur   = $pg['page'];
      $total = $pg['total_pages'];
      // First / Prev
      if($cur>1): ?>
      <a class="pg-btn" href="<?= pageUrl(1) ?>" aria-label="Halaman pertama">«</a>
      <a class="pg-btn" href="<?= pageUrl($cur-1) ?>" aria-label="Sebelumnya">‹</a>
      <?php else: ?>
      <button class="pg-btn" disabled>«</button>
      <button class="pg-btn" disabled>‹</button>
      <?php endif;

      // Page range
      $start = max(1, $cur-2);
      $end   = min($total, $start+4);
      $start = max(1, $end-4);
      for($p=$start; $p<=$end; $p++): ?>
      <a class="pg-btn <?= $p===$cur?'active':'' ?>" href="<?= pageUrl($p) ?>" aria-label="Halaman <?= $p ?>"
         <?= $p===$cur?'aria-current="page"':'' ?>><?= $p ?></a>
      <?php endfor;

      // Next / Last
      if($cur<$total): ?>
      <a class="pg-btn" href="<?= pageUrl($cur+1) ?>" aria-label="Berikutnya">›</a>
      <a class="pg-btn" href="<?= pageUrl($total) ?>" aria-label="Halaman terakhir">»</a>
      <?php else: ?>
      <button class="pg-btn" disabled>›</button>
      <button class="pg-btn" disabled>»</button>
      <?php endif; ?>
    </nav>
  </div>
</div>