<?php // app/Views/pages/insights.php ?>
<div class="sec-hdr">
  <h2 class="sec-title">Smart Insights</h2>
  <p class="sec-sub">Temuan strategis berbasis data untuk pengambilan keputusan kebijakan kesehatan nasional</p>
</div>
<div class="insights-grid" id="insightsGrid">
  <?php for($i=0;$i<6;$i++): ?>
  <div class="ins-card">
    <div class="skel" style="width:34px;height:34px;border-radius:8px;margin-bottom:12px"></div>
    <div class="skel" style="height:11px;width:70%;margin-bottom:7px"></div>
    <div class="skel" style="height:22px;width:55%;margin-bottom:7px"></div>
    <div class="skel" style="height:11px;width:100%;margin-bottom:4px"></div>
    <div class="skel" style="height:11px;width:85%"></div>
  </div>
  <?php endfor; ?>
</div>