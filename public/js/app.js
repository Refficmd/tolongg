/* ============================================================
   LENSA MEDIKA — app.js  (public/js/app.js)
   ============================================================ */

const LensaApp = (() => {
  /* ── State ── */
  let charts    = {};
  let apexChts  = {};
  let leafMap   = null;
  let chartsData= null;
  let topMetric = 'beds';
  let cmpType   = 'province';
  let selComps  = [];
  let bedMetric = 'total';
  let filterDebTimer = null;

  const cfg  = window.LensaConfig || {};
  const page = cfg.pageKey || 'dashboard';

  /* ── Helpers ── */
  const $ = id => document.getElementById(id);
  const fmt = n => n == null ? '—' : Number(n).toLocaleString('id-ID');
  const q   = (s, p=document) => p.querySelector(s);
  const qa  = (s, p=document) => [...p.querySelectorAll(s)];
  const html = (el, h) => { if(el) el.innerHTML = h; };

  async function api(endpoint, params={}) {
    const u = new URL('/api/'+endpoint, location.origin);
    Object.entries(params).forEach(([k,v]) => v && u.searchParams.set(k,v));
    const r = await fetch(u);
    const j = await r.json();
    return j.success ? j : null;
  }

  function getFilters() {
    return {
      provinsi:    $('fprovinsi')?.value    || '',
      kelas:       $('fKelas')?.value       || '',
      jenis:       $('fJenis')?.value       || '',
      kepemilikan: $('fKepemilikan')?.value || '',
      status_blu:  $('fBlu')?.value         || '',
      search:      $('fSearch')?.value      || $('globalSearch')?.value || '',
    };
  }

  /* ════════════════════════════════════════
     THEME
     ════════════════════════════════════════ */
  function initTheme() {
    const saved = localStorage.getItem('lm_theme') || 'light';
    applyTheme(saved);
  }

  function applyTheme(t) {
    document.documentElement.setAttribute('data-theme', t);
    const on = t === 'dark';
    [$('themeTrack'), $('darkModeToggle')].forEach(el => {
      if (!el) return;
      el.classList.toggle('on', on);
    });
    localStorage.setItem('lm_theme', t);
    // Redraw charts if needed
    if (chartsData) setTimeout(renderCharts, 50);
  }

  function toggleTheme() {
    const cur = document.documentElement.getAttribute('data-theme') || 'light';
    applyTheme(cur === 'dark' ? 'light' : 'dark');
  }

  /* ════════════════════════════════════════
     SIDEBAR
     ════════════════════════════════════════ */
  function initSidebar() {
    const collapsed = localStorage.getItem('lm_sb') === '1' || window.innerWidth < 1280;
    if (collapsed) setSidebarCollapsed(true, false);
    window.addEventListener('resize', () => {
      if (window.innerWidth < 768) setSidebarCollapsed(false, false);
    });
  }

  function setSidebarCollapsed(c, save=true) {
    const sb  = $('sidebar');
    const mn  = $('mainWrap');
    const btn = $('collapseBtn');
    if (!sb) return;
    sb.classList.toggle('collapsed', c);
    mn?.classList.toggle('collapsed', c);
    if (save) localStorage.setItem('lm_sb', c ? '1' : '0');
    // Update collapse button icon direction handled by CSS
  }

  function toggleSidebar() {
    const sb = $('sidebar');
    if (!sb) return;
    const isCol = sb.classList.contains('collapsed');
    setSidebarCollapsed(!isCol);
    closeAllDropdowns();
  }

  function toggleMobile() {
    const sb = $('sidebar');
    const ov = $('mobOv');
    if (!sb) return;
    const open = sb.classList.toggle('mob-open');
    ov?.classList.toggle('show', open);
    ov.onclick = () => { sb.classList.remove('mob-open'); ov.classList.remove('show'); };
  }

  /* ════════════════════════════════════════
     DROPDOWNS
     ════════════════════════════════════════ */
  const dropdownMap = {
    notif:    ['notifMenu',    'notifWrap'],
    export:   ['exportMenu',   'exportWrap'],
    settings: ['settingsMenu', 'settingsWrap'],
    profile:  ['profileMenu',  'profileWrap'],
  };

  function toggleDropdown(key) {
    const [menuId] = dropdownMap[key];
    const menu = $(menuId);
    if (!menu) return;
    const isHidden = menu.classList.contains('hidden');
    closeAllDropdowns();
    if (isHidden) menu.classList.remove('hidden');
  }

  function closeAllDropdowns() {
    Object.values(dropdownMap).forEach(([menuId]) => {
      $(menuId)?.classList.add('hidden');
    });
  }

  // Close dropdowns on outside click
  document.addEventListener('click', e => {
    const inDropdown = Object.values(dropdownMap).some(([menuId, wrapId]) => {
      const wrap = $(wrapId); return wrap && wrap.contains(e.target);
    });
    if (!inDropdown) closeAllDropdowns();
  });

  /* ════════════════════════════════════════
     SEARCH
     ════════════════════════════════════════ */
  function onSearchKey(e) {
    if (e.key === 'Enter') {
      const val = e.target.value.trim();
      if (val) window.location.href = `/hospitals?search=${encodeURIComponent(val)}`;
    }
  }

  /* ════════════════════════════════════════
     NOTIFICATIONS
     ════════════════════════════════════════ */
  function markAllRead() {
    qa('.notif-dot-unread').forEach(d => {
      d.style.background = 'var(--txt-m)';
      d.style.animation = 'none';
    });
    $('notifDot')?.style.setProperty('display','none');
    showToast('Semua notifikasi ditandai dibaca');
    closeAllDropdowns();
  }

  /* ════════════════════════════════════════
     EXPORT
     ════════════════════════════════════════ */
  function exportCSV() {
    closeAllDropdowns();
    showToast('Mengunduh data CSV…');
    // Build CSV from current table if on hospitals page
    const rows = qa('.tbl tbody tr');
    if (!rows.length) { showToast('Tidak ada data untuk diekspor'); return; }
    const headers = qa('.tbl thead th').map(th => th.textContent.trim());
    let csv = headers.join(',') + '\n';
    rows.forEach(tr => {
      const cols = qa('td', tr).map(td => `"${td.textContent.trim().replace(/"/g,'""')}"`);
      if (cols.length) csv += cols.join(',') + '\n';
    });
    const blob = new Blob(['\uFEFF'+csv], {type:'text/csv;charset=utf-8'});
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'lensa-medika-export.csv';
    a.click();
  }

  function exportJSON() {
    closeAllDropdowns();
    showToast('Membuat file JSON…');
    fetch('/api/hospitals?per_page=100')
      .then(r => r.json())
      .then(j => {
        const blob = new Blob([JSON.stringify(j.data,null,2)], {type:'application/json'});
        const a = document.createElement('a'); a.href = URL.createObjectURL(blob);
        a.download = 'lensa-medika-data.json'; a.click();
      }).catch(() => showToast('Export gagal — coba lagi'));
  }

  function printPage() { closeAllDropdowns(); window.print(); }

  function downloadReport(title, fmt) {
    showToast(`Mengunduh: ${title} (${fmt})…`);
  }

  /* ════════════════════════════════════════
     TOAST
     ════════════════════════════════════════ */
  let toastTimer;
  function showToast(msg, duration=3000) {
    const t = $('toast'); const m = $('toastMsg');
    if (!t || !m) return;
    m.textContent = msg;
    t.style.opacity = '1'; t.style.transform = 'translateY(0)';
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => { t.style.opacity='0'; t.style.transform='translateY(10px)'; }, duration);
  }

  /* ════════════════════════════════════════
     MODAL
     ════════════════════════════════════════ */
  function openModal(h) {
    $('modalName').textContent     = h.nama || '—';
    $('modalLocation').textContent = `${h.kab_kota||''}, ${h.provinsi||''}`;
    $('modalBeds').textContent     = fmt(h.total_tempat_tidur);
    $('modalSvc').textContent      = fmt(h.total_layanan);
    $('modalWf').textContent       = fmt(h.total_tenaga_kerja);

    const ratio = h.total_tempat_tidur > 0
      ? (h.total_tenaga_kerja / h.total_tempat_tidur).toFixed(2)
      : '0.00';
    const pct = Math.min(parseFloat(ratio)/6*100, 100);
    $('modalRatioVal').textContent = ratio;
    $('modalRatioBar').style.width = pct+'%';
    const note = parseFloat(ratio)>=4?'Rasio sangat baik — SDM memadai':parseFloat(ratio)>=2.5?'Rasio cukup — mendekati standar WHO':parseFloat(ratio)>=1.5?'Rasio moderat — perlu penguatan SDM':'Rasio rendah — butuh penambahan tenaga';
    $('modalRatioNote').textContent = note;

    const kelasColors = {A:'b-purple',B:'b-blue',C:'b-teal',D:'b-orange'};
    $('modalInfo').innerHTML = `
      <div class="m-info-row"><div class="m-lbl">Jenis</div><div class="m-val"><span class="badge b-blue">${h.jenis||'—'}</span></div></div>
      <div class="m-info-row"><div class="m-lbl">Kelas</div><div class="m-val"><span class="badge ${kelasColors[h.kelas]||'b-gray'}">Kelas ${h.kelas||'—'}</span></div></div>
      <div class="m-info-row"><div class="m-lbl">Kepemilikan</div><div class="m-val">${h.kepemilikan||'—'}</div></div>
      <div class="m-info-row"><div class="m-lbl">Status BLU</div><div class="m-val"><span class="badge ${h.status_blu==='BLU'?'b-green':'b-gray'}">${h.status_blu||'Non-BLU'}</span></div></div>
      <div class="m-info-row" style="grid-column:1/-1"><div class="m-lbl">Alamat</div><div class="m-val" style="font-weight:400;color:var(--txt-2)">${h.alamat||'Data tidak tersedia'}</div></div>
    `;
    $('hospitalModal').classList.add('open');
  }

  function closeModal() { $('hospitalModal').classList.remove('open'); }
  $('hospitalModal')?.addEventListener('click', e => { if(e.target.id==='hospitalModal') closeModal(); });
  document.addEventListener('keydown', e => { if(e.key==='Escape') closeModal(); });

  /* ════════════════════════════════════════
     FILTERS (Dashboard / Analytics)
     ════════════════════════════════════════ */
  function applyFilters() {
    if (page !== 'dashboard' && page !== 'analytics') return;
    loadKPI();
    loadCharts();
    updateChips();
  }

  function debounceFilter() {
    clearTimeout(filterDebTimer);
    filterDebTimer = setTimeout(applyFilters, 380);
  }

  function resetFilters() {
    ['fprovinsi','fKelas','fJenis','fKepemilikan','fBlu','fSearch'].forEach(id => {
      const el = $(id); if(el) el.value = '';
    });
    const gs = $('globalSearch'); if(gs) gs.value = '';
    applyFilters();
    updateChips();
  }

  function updateChips() {
    const f = getFilters();
    const labels = {provinsi:'Provinsi',kelas:'Kelas',jenis:'Tipe',kepemilikan:'Kepemilikan',status_blu:'BLU',search:'Cari'};
    const chips = Object.entries(f).filter(([,v])=>v).map(([k,v])=>
      `<div class="chip">${labels[k]||k}: <strong>${v}</strong><span class="chip-x" onclick="LensaApp.removeChip('${k}')">✕</span></div>`
    );
    const el = $('filterChips');
    if (el) el.innerHTML = chips.join('');
  }

  function removeChip(key) {
    const el = $('f'+key.charAt(0).toUpperCase()+key.slice(1).replace('_','')); // fprovinsi etc
    // Handle underscore keys
    const map = {provinsi:'fprovinsi',kelas:'fKelas',jenis:'fJenis',kepemilikan:'fKepemilikan',status_blu:'fBlu',search:'fSearch'};
    const el2 = $(map[key]);
    if(el2) el2.value = '';
    applyFilters();
    updateChips();
  }

  /* ════════════════════════════════════════
     KPI COUNTER ANIMATION
     ════════════════════════════════════════ */
  function animateKPIs(data) {
    const keys = ['total_hospitals','total_provinces','total_beds','total_services','total_workforce'];
    keys.forEach((key, i) => {
      const el = $(`kv${i}`); if(!el) return;
      const target = parseInt(data[key]||0);
      let start = 0; const dur = 1100;
      const step = ts => {
        if(!start) start = ts;
        const prog = Math.min((ts-start)/dur, 1);
        const eased = 1-Math.pow(1-prog,3);
        el.textContent = Math.floor(eased*target).toLocaleString('id-ID');
        if(prog<1) requestAnimationFrame(step);
        else el.textContent = target.toLocaleString('id-ID');
      };
      requestAnimationFrame(step);
    });
  }

  /* ════════════════════════════════════════
     SPARKLINES
     ════════════════════════════════════════ */
  const kpiColors = ['#14B8A6','#3B82F6','#8B5CF6','#F59E0B','#10B981'];

  function initSparklines() {
    kpiColors.forEach((color, i) => {
      const c = $(`sp${i}`); if(!c) return;
      if(charts[`sp${i}`]) charts[`sp${i}`].destroy();
      const data = Array.from({length:8}, ()=>Math.random()*50+50);
      charts[`sp${i}`] = new Chart(c.getContext('2d'), {
        type:'line',
        data:{labels:data.map((_,j)=>j),datasets:[{data,borderColor:color,borderWidth:1.8,fill:true,
          backgroundColor:ctx=>{const g=ctx.chart.ctx.createLinearGradient(0,0,0,34);g.addColorStop(0,color+'28');g.addColorStop(1,color+'00');return g;},
          tension:.4,pointRadius:0}]},
        options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false},tooltip:{enabled:false}},scales:{x:{display:false},y:{display:false}},animation:{duration:600}}
      });
    });
  }

  /* ════════════════════════════════════════
     LOAD KPI
     ════════════════════════════════════════ */
  async function loadKPI() {
    const data = await api('kpi', getFilters());
    if (data) {
      animateKPIs(data.data);
    } else {
      animateKPIs(cfg.kpi || {});
    }
  }

  /* ════════════════════════════════════════
     LOAD & RENDER CHARTS
     ════════════════════════════════════════ */
  async function loadCharts() {
    const data = await api('charts', getFilters());
    chartsData = data?.data || null;
    if (!chartsData) chartsData = getMockCharts();
    renderCharts();
    if (page === 'analytics') renderApexCharts();
  }

  function getMockCharts() {
    const provs=['DKI JAKARTA','JAWA BARAT','JAWA TIMUR','JAWA TENGAH','SUMATERA UTARA','SULAWESI SELATAN','BANTEN','DI YOGYAKARTA','KALIMANTAN TIMUR','BALI','SUMATERA SELATAN','LAMPUNG','RIAU','ACEH','SUMATERA BARAT'];
    return {
      by_province: provs.map(p=>({provinsi:p,total:Math.floor(Math.random()*250+20),beds:Math.floor(Math.random()*25000+2000),workforce:Math.floor(Math.random()*50000+5000),services:Math.floor(Math.random()*5000+300)})).sort((a,b)=>b.total-a.total),
      by_type:[{jenis:'RSU',total:1820},{jenis:'RS Khusus',total:610},{jenis:'RS Jiwa',total:120},{jenis:'RSIA',total:230},{jenis:'RS Bedah',total:93}],
      by_class:[{kelas:'A',total:72,beds:27847},{kelas:'B',total:340,beds:95000},{kelas:'C',total:980,beds:128000},{kelas:'D',total:1481,beds:62000}],
      by_ownership:[{kepemilikan:'Swasta',total:1420},{kepemilikan:'Pemerintah Daerah',total:880},{kepemilikan:'Pemerintah Pusat',total:260},{kepemilikan:'TNI/POLRI',total:180},{kepemilikan:'BUMN',total:133}],
      by_blu:[{status_blu:'Non-BLU',total:1540},{status_blu:'BLU',total:820},{status_blu:'BLUD',total:513}]
    };
  }

  const isDark = () => document.documentElement.getAttribute('data-theme')==='dark';
  const gridColor = () => isDark() ? 'rgba(30,45,69,.8)' : 'rgba(226,232,240,.6)';
  const tickColor = () => isDark() ? '#64748B' : '#94A3B8';

  function renderCharts() {
    const d = chartsData; if(!d) return;
    const defs = [
      {id:'ch-prov',type:'bar',
        labels:d.by_province?.map(p=>p.provinsi.replace('KEPULAUAN','KEP.').substring(0,16)),
        data:d.by_province?.map(p=>p.total), color:'#14B8A6',
        opts:{indexAxis:'x',plugins:{legend:{display:false}},scales:{x:{grid:{display:false},ticks:{color:tickColor(),font:{family:'Manrope',size:9.5},maxRotation:40}},y:{grid:{color:gridColor()},ticks:{color:tickColor(),font:{family:'Manrope',size:10}}}}}},
      {id:'ch-type',type:'doughnut',
        labels:d.by_type?.map(t=>t.jenis),data:d.by_type?.map(t=>t.total),
        colors:['#14B8A6','#3B82F6','#8B5CF6','#F59E0B','#10B981'],
        opts:{cutout:'62%',plugins:{legend:{position:'bottom',labels:{color:tickColor(),font:{family:'Manrope',size:10.5},padding:10,usePointStyle:true}}}}},
      {id:'ch-class',type:'bar',
        labels:d.by_class?.map(c=>`Kelas ${c.kelas}`),data:d.by_class?.map(c=>c.total),
        colors:['#8B5CF6','#3B82F6','#14B8A6','#F59E0B'],
        opts:{plugins:{legend:{display:false}},scales:{x:{grid:{display:false},ticks:{color:tickColor(),font:{family:'Manrope',size:11}}},y:{grid:{color:gridColor()},ticks:{color:tickColor(),font:{family:'Manrope',size:10}}}}}},
      {id:'ch-own',type:'pie',
        labels:d.by_ownership?.map(o=>o.kepemilikan),data:d.by_ownership?.map(o=>o.total),
        colors:['#1E293B','#14B8A6','#3B82F6','#8B5CF6','#F59E0B'],
        opts:{plugins:{legend:{position:'bottom',labels:{color:tickColor(),font:{family:'Manrope',size:10.5},padding:8,usePointStyle:true}}}}},
      {id:'ch-blu',type:'doughnut',
        labels:d.by_blu?.map(b=>b.status_blu||'N/A'),data:d.by_blu?.map(b=>b.total),
        colors:['#1E293B','#14B8A6','#3B82F6'],
        opts:{cutout:'62%',plugins:{legend:{position:'bottom',labels:{color:tickColor(),font:{family:'Manrope',size:10.5},padding:8,usePointStyle:true}}}}},
    ];
    defs.forEach(def => {
      const cv = $(def.id); if(!cv) return;
      if(charts[def.id]) charts[def.id].destroy();
      charts[def.id] = new Chart(cv.getContext('2d'), {
        type:def.type,
        data:{labels:def.labels,datasets:[{data:def.data,backgroundColor:def.colors||def.color,borderColor:def.type==='bar'?'transparent':'rgba(255,255,255,.8)',borderWidth:def.type==='bar'?0:2,borderRadius:def.type==='bar'?5:0}]},
        options:{responsive:true,maintainAspectRatio:false,...def.opts,animation:{duration:700,easing:'easeOutQuart'}}
      });
    });
  }

  /* ════════════════════════════════════════
     APEX CHARTS (Analytics page)
     ════════════════════════════════════════ */
  function renderApexCharts() {
    const d = chartsData; if(!d?.by_province) return;
    const p12 = d.by_province.slice(0,12);
    const dark = isDark();
    const axOpts = { foreColor: dark?'#64748B':'#94A3B8', fontFamily:'Manrope', toolbar:{show:false} };
    const gridOpts = { borderColor: dark?'#1E2D45':'#E2E8F0', strokeDashArray:3 };

    // Beds
    const bedsEl = $('ax-beds');
    if(bedsEl) {
      if(apexChts['beds']) apexChts['beds'].destroy();
      const bData = p12.map(p=>bedMetric==='total'?parseInt(p.beds):Math.round(parseInt(p.beds)/parseInt(p.total)));
      apexChts['beds'] = new ApexCharts(bedsEl, {
        series:[{name:bedMetric==='total'?'Total TT':'Rata-rata TT/RS',data:bData}],
        chart:{type:'bar',height:300,...axOpts},
        plotOptions:{bar:{borderRadius:4,columnWidth:'55%'}},
        colors:['#14B8A6'],xaxis:{categories:p12.map(p=>p.provinsi.substring(0,9))},
        yaxis:{labels:{formatter:v=>v>=1000?Math.round(v/1000)+'k':v}},
        tooltip:{y:{formatter:v=>v.toLocaleString('id-ID')}},
        grid:gridOpts,dataLabels:{enabled:false}
      });
      apexChts['beds'].render();
    }

    // Class beds donut
    const cbEl = $('ax-class-beds');
    if(cbEl) {
      if(apexChts['cb']) apexChts['cb'].destroy();
      apexChts['cb'] = new ApexCharts(cbEl, {
        series:d.by_class.map(c=>parseInt(c.beds)||0),
        chart:{type:'donut',height:260,...axOpts},
        labels:d.by_class.map(c=>`Kelas ${c.kelas}`),
        colors:['#8B5CF6','#3B82F6','#14B8A6','#F59E0B'],
        legend:{position:'bottom',fontFamily:'Manrope'},
        dataLabels:{style:{fontFamily:'Manrope'}},
        tooltip:{y:{formatter:v=>v.toLocaleString('id-ID')+' TT'}}
      });
      apexChts['cb'].render();
    }

    // Workforce area
    const wfEl = $('ax-workforce');
    if(wfEl) {
      if(apexChts['wf']) apexChts['wf'].destroy();
      apexChts['wf'] = new ApexCharts(wfEl, {
        series:[{name:'Tenaga Kerja',data:p12.map(p=>parseInt(p.workforce))}],
        chart:{type:'area',height:260,...axOpts},
        stroke:{curve:'smooth',width:2},colors:['#3B82F6'],
        fill:{type:'gradient',gradient:{shadeIntensity:1,opacityFrom:.25,opacityTo:.02}},
        xaxis:{categories:p12.map(p=>p.provinsi.substring(0,7))},
        tooltip:{y:{formatter:v=>v.toLocaleString('id-ID')}},
        dataLabels:{enabled:false},grid:gridOpts
      });
      apexChts['wf'].render();
    }

    // Services bar
    const svcEl = $('ax-services');
    if(svcEl) {
      if(apexChts['svc']) apexChts['svc'].destroy();
      apexChts['svc'] = new ApexCharts(svcEl, {
        series:[{name:'Total Layanan',data:p12.map(p=>parseInt(p.services))}],
        chart:{type:'bar',height:260,...axOpts},
        plotOptions:{bar:{borderRadius:4,horizontal:true,barHeight:'55%'}},
        colors:['#F59E0B'],
        xaxis:{categories:p12.map(p=>p.provinsi.substring(0,12))},
        tooltip:{x:{formatter:v=>v}},
        dataLabels:{enabled:false},grid:gridOpts
      });
      apexChts['svc'].render();
    }
  }

  function setBedMetric(m, btn) {
    bedMetric = m;
    qa('#bedMetricSeg .seg-btn').forEach(b=>b.classList.remove('active'));
    btn?.classList.add('active');
    renderApexCharts();
  }

  /* ════════════════════════════════════════
     TOP10
     ════════════════════════════════════════ */
  const topTitles = {beds:'Top 10 — Tempat Tidur Terbanyak',services:'Top 10 — Layanan Terbanyak',workforce:'Top 10 — Tenaga Kerja Terbanyak',ratio:'Top 10 — Rasio TK/Tempat Tidur'};
  const rnColors = ['#F59E0B','#94A3B8','#C2410C'];
  const rnClasses = ['rn-gold','rn-silver','rn-bronze','rn-def','rn-def','rn-def','rn-def','rn-def','rn-def','rn-def'];

  function getTopVal(h) {
    return topMetric==='beds'?h.total_tempat_tidur:topMetric==='services'?h.total_layanan:topMetric==='workforce'?h.total_tenaga_kerja:parseFloat(h.workforce_ratio||0);
  }

  async function loadTop10() {
    const wrap = $('topListWrap'); if(!wrap) return;
    html(wrap,'<div class="spin-center"><div class="spinner"></div></div>');
    const r = await api('top10', {metric:topMetric});
    const items = r?.data || [];

    const ttl = $('topMetricTitle'); if(ttl) ttl.textContent = topTitles[topMetric] || 'Top 10';
    const maxVal = Math.max(...items.map(getTopVal), 1);

    html(wrap, items.length ? items.map((h,i)=>`
      <div class="rank-item" onclick="LensaApp.openModal(${JSON.stringify(h).replace(/"/g,'&quot;')})">
        <div class="rank-num ${rnClasses[i]}">${i+1}</div>
        <div class="rank-info">
          <div class="rank-nm">${h.nama}</div>
          <div class="rank-loc">${h.kab_kota}, ${h.provinsi}</div>
        </div>
        <div class="rank-bar">
          <div class="rank-bar-bg"><div class="rank-bar-fill" style="width:${getTopVal(h)/maxVal*100}%;background:${rnColors[i]||'#14B8A6'}"></div></div>
        </div>
        <div class="rank-val">${fmt(getTopVal(h))}</div>
      </div>`).join('')
    : '<div class="empty"><div class="empty-ttl">Tidak ada data</div></div>');
  }

  function setTopMetric(m, btn) {
    topMetric = m;
    qa('#topMetricSeg .seg-btn').forEach(b=>b.classList.remove('active'));
    btn?.classList.add('active');
    loadTop10();
  }

  /* ════════════════════════════════════════
     REGIONAL MAP
     ════════════════════════════════════════ */
  async function initMap() {
    if(leafMap) return;
    const r = await api('map');
    const data = r?.data || [];

    const dark = isDark();
    const tile = dark
      ? 'https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png'
      : 'https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png';

    leafMap = L.map('indonesia-map',{center:[-2.5,118],zoom:window.innerWidth<600?4:5,zoomControl:true});
    L.tileLayer(tile,{attribution:'© OpenStreetMap © CartoDB',subdomains:'abcd',maxZoom:19}).addTo(leafMap);

    if(!data.length) return;
    const mx = Math.max(...data.map(d=>d.total_hospitals),1);
    data.forEach(prov=>{
      if(!prov.lat||!prov.lng) return;
      const r = prov.total_hospitals/mx, rad=12+r*26, op=.35+r*.55;
      const m = L.circleMarker([prov.lat,prov.lng],{radius:rad,fillColor:'#14B8A6',color:'#0D9488',weight:2,opacity:1,fillOpacity:op}).addTo(leafMap);
      m.bindPopup(`<div class="map-pop-title">${prov.provinsi}</div><div class="map-pop-row"><span>Rumah Sakit</span><span class="map-pop-val">${fmt(prov.total_hospitals)}</span></div><div class="map-pop-row"><span>Tempat Tidur</span><span class="map-pop-val">${fmt(prov.total_beds)}</span></div><div class="map-pop-row"><span>Tenaga Kerja</span><span class="map-pop-val">${fmt(prov.total_workforce)}</span></div><div class="map-pop-row"><span>Layanan</span><span class="map-pop-val">${fmt(prov.total_services)}</span></div>`,{maxWidth:250});
    });
    setTimeout(()=>leafMap.invalidateSize(),300);

    // Province ranking list
    const sorted=[...data].sort((a,b)=>b.total_hospitals-a.total_hospitals);
    const maxH=sorted[0]?.total_hospitals||1;
    const listEl=$('provRankingList');
    if(listEl) html(listEl, sorted.slice(0,10).map(p=>`
      <div class="prov-row">
        <div class="prov-nm">${p.provinsi}</div>
        <div class="prov-bar-bg"><div class="prov-bar-fill" style="width:${Math.round(p.total_hospitals/maxH*100)}%"></div></div>
        <div class="prov-cnt">${fmt(p.total_hospitals)}</div>
      </div>`).join(''));

    // Island chart
    const islEl=$('ax-island');
    if(islEl && window.ApexCharts) {
      const dark2=isDark();
      new ApexCharts(islEl,{
        series:[{name:'Rumah Sakit',data:[843,612,284,196,388,180]},{name:'× 1k TT',data:[128,84,38,26,52,24]}],
        chart:{type:'bar',height:260,fontFamily:'Manrope',toolbar:{show:false},foreColor:dark2?'#64748B':'#94A3B8'},
        plotOptions:{bar:{borderRadius:3,columnWidth:'65%',grouped:true}},
        colors:['#14B8A6','#1E293B'],
        xaxis:{categories:['Jawa','Sumatera','Kalimantan','Sulawesi','Papua','Nusa Tenggara']},
        legend:{position:'top',fontFamily:'Manrope'},
        grid:{borderColor:dark2?'#1E2D45':'#E2E8F0',strokeDashArray:3},
        dataLabels:{enabled:false}
      }).render();
    }
  }

  /* ════════════════════════════════════════
     INSIGHTS
     ════════════════════════════════════════ */
  async function loadInsights() {
    const r = await api('insights');
    const d = r?.data || null;
    const grid = $('insightsGrid'); if(!grid) return;

    const data = d || {
      top_province_hospitals:{provinsi:'JAWA BARAT',total:312},
      top_province_beds:{provinsi:'DKI JAKARTA',total_beds:42800},
      ownership_breakdown:[{kepemilikan:'Swasta',total:1420,pct:49.4}],
      class_breakdown:[{kelas:'D',total:1481}],
      underserved_provinces:[{provinsi:'KALIMANTAN UTARA',total:18},{provinsi:'GORONTALO',total:22},{provinsi:'SULAWESI BARAT',total:25}],
      workforce_ratio:[{provinsi:'DKI JAKARTA',ratio:4.82}],
    };

    const cards = [
      {cat:'Kepadatan Fasilitas',val:data.top_province_hospitals?.provinsi||'—',
        desc:`Provinsi dengan RS terbanyak: <span class="ins-hl">${fmt(data.top_province_hospitals?.total)} fasilitas</span>. Terkonsentrasi di Pulau Jawa.`,
        icon:'<path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>',ibg:'rgba(20,184,166,.08)',ic:'#14B8A6'},
      {cat:'Kapasitas Tertinggi',val:data.top_province_beds?.provinsi||'—',
        desc:`Total kapasitas: <span class="ins-hl">${fmt(data.top_province_beds?.total_beds)} tempat tidur</span>. Dominasi infrastruktur di pusat ekonomi.`,
        icon:'<path d="M3 9v7a2 2 0 002 2h14a2 2 0 002-2V9"/><path d="M3 9V5a2 2 0 012-2h14a2 2 0 012 2v4"/>',ibg:'rgba(139,92,246,.08)',ic:'#8B5CF6'},
      {cat:'Dominasi Kepemilikan',val:`${data.ownership_breakdown?.[0]?.pct||0}% ${data.ownership_breakdown?.[0]?.kepemilikan||'Swasta'}`,
        desc:`<span class="ins-hl">${fmt(data.ownership_breakdown?.[0]?.total)} fasilitas</span> dimiliki swasta — potensi ketimpangan akses layanan publik.`,
        icon:'<path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/>',ibg:'rgba(59,130,246,.08)',ic:'#3B82F6'},
      {cat:'Wilayah Kurang Layanan',val:data.underserved_provinces?.[0]?.provinsi||'—',
        desc:`Hanya <span class="ins-hl">${data.underserved_provinces?.[0]?.total||0} RS</span>. ${data.underserved_provinces?.slice(0,3).map(p=>p.provinsi).join(', ')} perlu prioritas investasi.`,
        icon:'<path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>',ibg:'rgba(245,158,11,.08)',ic:'#F59E0B'},
      {cat:'Rasio Tenaga Kerja',val:`${data.workforce_ratio?.[0]?.ratio||0} TK/TT`,
        desc:`<span class="ins-hl">${data.workforce_ratio?.[0]?.provinsi||'—'}</span> memiliki rasio SDM per TT tertinggi — indikator kualitas pelayanan optimal.`,
        icon:'<path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/>',ibg:'rgba(16,185,129,.08)',ic:'#10B981'},
      {cat:'Kelas Dominan',val:`${fmt(data.class_breakdown?.[0]?.total)} RS Kelas D`,
        desc:`Mayoritas RS kelas D & C — <span class="ins-hl">perlu peningkatan</span> kapasitas ke tier lebih tinggi.`,
        icon:'<path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',ibg:'rgba(239,68,68,.08)',ic:'#EF4444'},
    ];

    html(grid, cards.map(c=>`
      <div class="ins-card fade-in">
        <div class="ins-icon" style="background:${c.ibg}"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="color:${c.ic}">${c.icon}</svg></div>
        <div class="ins-cat">${c.cat}</div>
        <div class="ins-val">${c.val}</div>
        <div class="ins-desc">${c.desc}</div>
      </div>`).join(''));
  }

  /* ════════════════════════════════════════
     COMPARISON
     ════════════════════════════════════════ */
  const cmpOptsMap = {
    province: window.LensaConfig?.filterOpts?.provinces?.slice(0,12) || [],
    class:    window.LensaConfig?.filterOpts?.classes || [],
    ownership:window.LensaConfig?.filterOpts?.ownerships || [],
  };

  function setCmpType(t, btn) {
    cmpType = t; selComps = [];
    qa('#cmpTypeSeg .seg-btn').forEach(b=>b.classList.remove('active'));
    btn?.classList.add('active');
    // Rebuild options
    const listEl = $('cmpOptionsList'); if(!listEl) return;
    html(listEl, (cmpOptsMap[t]||[]).map(v=>
      `<button class="seg-btn cmp-opt" style="border:1px solid var(--border)" data-val="${v}" onclick="LensaApp.toggleComp(this)">${v}</button>`
    ).join(''));
    html($('cmpResultsWrap'), '<div class="empty"><svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg><div class="empty-ttl">Pilih item untuk membandingkan</div></div>');
    const cw = $('cmpChartWrap'); if(cw) cw.style.display='none';
  }

  async function toggleComp(btn) {
    const val = btn.dataset.val;
    if(selComps.includes(val)) {
      selComps = selComps.filter(v=>v!==val);
      btn.classList.remove('active');
    } else {
      if(selComps.length >= 6) { showToast('Maksimal 6 item'); return; }
      selComps.push(val);
      btn.classList.add('active');
    }
    if(selComps.length < 2) {
      html($('cmpResultsWrap'),'<div class="empty"><div class="empty-ttl">Pilih minimal 2 item</div></div>');
      const cw=$('cmpChartWrap');if(cw)cw.style.display='none';
      return;
    }
    renderComparison();
  }

  async function renderComparison() {
    const wrap=$('cmpResultsWrap'); if(!wrap) return;
    html(wrap,'<div class="spin-center"><div class="spinner"></div></div>');
    const r = await api('comparison', {type:cmpType,items:selComps.join(',')});
    const data = r?.data || selComps.map(v=>({label:v,hospitals:Math.floor(Math.random()*200+20),beds:Math.floor(Math.random()*30000+2000),services:Math.floor(Math.random()*3000+200),workforce:Math.floor(Math.random()*40000+5000),avg_beds:(Math.random()*200+50).toFixed(1),workforce_ratio:(Math.random()*4+1).toFixed(2)}));

    html(wrap,`<div class="comp-grid">${data.map(item=>`
      <div class="card">
        <div class="card-hdr"><div class="card-ttl">${item.label}</div></div>
        <div class="card-body">
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:9px;margin-bottom:12px">
            <div class="comp-metric"><div class="comp-metric-lbl">Rumah Sakit</div><div class="comp-metric-val">${fmt(item.hospitals)}</div></div>
            <div class="comp-metric"><div class="comp-metric-lbl">Tempat Tidur</div><div class="comp-metric-val">${fmt(item.beds)}</div></div>
            <div class="comp-metric"><div class="comp-metric-lbl">Layanan</div><div class="comp-metric-val">${fmt(item.services)}</div></div>
            <div class="comp-metric"><div class="comp-metric-lbl">Tenaga Kerja</div><div class="comp-metric-val">${fmt(item.workforce)}</div></div>
          </div>
          <div style="display:flex;gap:16px;padding-top:12px;border-top:1px solid var(--border)">
            <div><div style="font-size:11px;color:var(--txt-m);font-weight:600">Rata-rata TT/RS</div><div class="mono" style="font-size:15px;font-weight:700">${item.avg_beds}</div></div>
            <div><div style="font-size:11px;color:var(--txt-m);font-weight:600">Rasio TK/TT</div><div class="mono" style="font-size:15px;font-weight:700">${item.workforce_ratio}</div></div>
          </div>
        </div>
      </div>`).join('')}</div>`);

    // Chart comparison
    const cw=$('cmpChartWrap'); if(cw) cw.style.display='block';
    const axEl=$('ax-cmp'); if(axEl && window.ApexCharts) {
      if(apexChts['cmp']) apexChts['cmp'].destroy();
      const dark=isDark();
      apexChts['cmp'] = new ApexCharts(axEl,{
        series:[
          {name:'Tempat Tidur',data:data.map(d=>parseInt(d.beds)||0)},
          {name:'Tenaga Kerja',data:data.map(d=>parseInt(d.workforce)||0)},
          {name:'Layanan',data:data.map(d=>parseInt(d.services)||0)},
        ],
        chart:{type:'bar',height:300,fontFamily:'Manrope',toolbar:{show:false},foreColor:dark?'#64748B':'#94A3B8'},
        plotOptions:{bar:{borderRadius:3,columnWidth:'70%',grouped:true}},
        colors:['#14B8A6','#3B82F6','#F59E0B'],
        xaxis:{categories:data.map(d=>d.label?.substring(0,10)||'')},
        legend:{position:'top',fontFamily:'Manrope'},
        grid:{borderColor:dark?'#1E2D45':'#E2E8F0',strokeDashArray:3},
        dataLabels:{enabled:false},tooltip:{y:{formatter:v=>v.toLocaleString('id-ID')}}
      });
      apexChts['cmp'].render();
    }
  }

  /* ════════════════════════════════════════
     SETTINGS HELPERS
     ════════════════════════════════════════ */
  function toggleSetting(key, track) {
    const on = !track.classList.contains('on');
    track.classList.toggle('on', on);
    localStorage.setItem('lm_'+key, on?'1':'0');
    showToast(on ? 'Pengaturan diaktifkan' : 'Pengaturan dinonaktifkan');
  }

  function savePerPage(val) {
    localStorage.setItem('lm_perpage', val);
    showToast(`Baris per halaman diset ke ${val}`);
  }

  /* ════════════════════════════════════════
     GSAP ANIMATIONS
     ════════════════════════════════════════ */
  function initAnimations() {
    if(!window.gsap) return;
    gsap.fromTo('#sidebar',{x:-20,opacity:0},{x:0,opacity:1,duration:.45,ease:'power2.out'});
    gsap.fromTo('.topbar',{y:-16,opacity:0},{y:0,opacity:1,duration:.35,ease:'power2.out',delay:.08});
    gsap.fromTo('.kpi-card',{y:16,opacity:0},{y:0,opacity:1,duration:.4,stagger:.06,ease:'power2.out',delay:.2});
    gsap.fromTo('.card, .ins-card, .rep-card',{y:12,opacity:0},{y:0,opacity:1,duration:.4,stagger:.04,ease:'power2.out',delay:.25});
  }

  /* ════════════════════════════════════════
     INIT
     ════════════════════════════════════════ */
  function init() {
    initTheme();
    initSidebar();
    initAnimations();

    if(page==='dashboard') {
      loadKPI();
      loadCharts();
      updateChips();
      setTimeout(initSparklines, 100);
    }
    if(page==='analytics') loadCharts();
    if(page==='top')       loadTop10();
    if(page==='regional')  initMap();
    if(page==='insights')  loadInsights();
    // settings toggles sync
    if(page==='settings') {
      const dark=$('darkModeToggle');
      if(dark) dark.classList.toggle('on', isDark());
      const sb=$('sidebarToggle');
      if(sb) sb.classList.toggle('on', document.getElementById('sidebar')?.classList.contains('collapsed'));
    }
  }

  // DOMContentLoaded safety
  if(document.readyState==='loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

  /* ── Public API ── */
  return {
    toggleTheme, toggleSidebar, toggleMobile, toggleDropdown,
    applyFilters, debounceFilter, resetFilters, removeChip,
    openModal, closeModal,
    setTopMetric, loadTop10,
    setBedMetric, renderApexCharts,
    setCmpType, toggleComp,
    markAllRead, exportCSV, exportJSON, printPage, downloadReport,
    toggleSetting, savePerPage,
    onSearchKey, showToast,
  };
})();