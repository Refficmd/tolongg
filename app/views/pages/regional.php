<?php // app/Views/pages/regional.php ?>
<div class="sec-hdr">
  <h2 class="sec-title">Distribusi Regional</h2>
  <p class="sec-sub">Peta interaktif sebaran fasilitas kesehatan di seluruh wilayah Indonesia</p>
</div>
<div class="charts-grid" style="margin-bottom:18px">
  <div class="card">
    <div class="card-hdr"><div><div class="card-ttl">Provinsi Teratas</div><div class="card-sub">Berdasarkan jumlah RS</div></div></div>
    <div class="card-body">
      <div class="prov-list" id="provRankingList">
        <?php for($i=0;$i<8;$i++): ?>
        <div class="prov-row"><div class="skel" style="height:12px;width:100%"></div></div>
        <?php endfor; ?>
      </div>
    </div>
  </div>
  <div class="card">
    <div class="card-hdr"><div><div class="card-ttl">Distribusi per Pulau Besar</div><div class="card-sub">Perbandingan kapasitas wilayah</div></div></div>
    <div class="card-body"><div id="ax-island" style="min-height:260px"></div></div>
  </div>
</div>
<div class="card">
  <div class="card-hdr">
    <div><div class="card-ttl">Peta Sebaran Rumah Sakit Indonesia</div><div class="card-sub">Klik marker untuk detail provinsi · Ukuran marker menunjukkan kepadatan fasilitas</div></div>
  </div>
  <div id="indonesia-map"></div>
</div>