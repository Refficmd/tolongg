<?php // app/Views/components/filter_bar.php ?>
<div class="filter-bar sticky" id="filterBar">
  <form id="filterForm" method="GET" action="" onsubmit="return false;">
    <div class="filter-row">
      <select class="f-select" id="fprovinsi" name="provinsi" onchange="LensaApp.applyFilters()">
        <option value="">Semua Provinsi</option>
        <?php foreach($filterOpts['provinces'] ?? [] as $p): ?>
        <option value="<?= htmlspecialchars($p) ?>"
          <?= (($_GET['provinsi'] ?? '') === $p) ? 'selected' : '' ?>>
          <?= htmlspecialchars($p) ?>
        </option>
        <?php endforeach; ?>
      </select>

      <select class="f-select" id="fKelas" name="kelas" onchange="LensaApp.applyFilters()">
        <option value="">Semua Kelas</option>
        <?php foreach($filterOpts['classes'] ?? [] as $c): ?>
        <option value="<?= htmlspecialchars($c) ?>"
          <?= (($_GET['kelas'] ?? '') === $c) ? 'selected' : '' ?>>
          Kelas <?= htmlspecialchars($c) ?>
        </option>
        <?php endforeach; ?>
      </select>

      <select class="f-select" id="fJenis" name="jenis" onchange="LensaApp.applyFilters()">
        <option value="">Semua Tipe</option>
        <?php foreach($filterOpts['types'] ?? [] as $t): ?>
        <option value="<?= htmlspecialchars($t) ?>"
          <?= (($_GET['jenis'] ?? '') === $t) ? 'selected' : '' ?>>
          <?= htmlspecialchars($t) ?>
        </option>
        <?php endforeach; ?>
      </select>

      <select class="f-select" id="fKepemilikan" name="kepemilikan" onchange="LensaApp.applyFilters()">
        <option value="">Semua Kepemilikan</option>
        <?php foreach($filterOpts['ownerships'] ?? [] as $o): ?>
        <option value="<?= htmlspecialchars($o) ?>"
          <?= (($_GET['kepemilikan'] ?? '') === $o) ? 'selected' : '' ?>>
          <?= htmlspecialchars($o) ?>
        </option>
        <?php endforeach; ?>
      </select>

      <select class="f-select" id="fBlu" name="status_blu" onchange="LensaApp.applyFilters()">
        <option value="">Status BLU</option>
        <?php foreach($filterOpts['blu_statuses'] ?? [] as $b): ?>
        <option value="<?= htmlspecialchars($b) ?>"
          <?= (($_GET['status_blu'] ?? '') === $b) ? 'selected' : '' ?>>
          <?= htmlspecialchars($b) ?>
        </option>
        <?php endforeach; ?>
      </select>

      <input class="f-input" type="search" id="fSearch" name="search"
        value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
        placeholder="🔍 Cari nama RS, kota, provinsi…"
        oninput="LensaApp.debounceFilter()" autocomplete="off"/>

      <button type="button" class="btn-reset" onclick="LensaApp.resetFilters()">↺ Reset</button>
    </div>

    <!-- Active chips -->
    <div class="chips" id="filterChips"></div>
  </form>
</div>