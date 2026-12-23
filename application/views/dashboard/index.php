<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$cards = array(
  array('Total Produk', $summary['total'], 'produk terdaftar', 'fas fa-box', 'bg-gradient-success'),
  array('Stok Kritis', $summary['kritis'], 'stok di bawah atau sama dengan minimum', 'fas fa-triangle-exclamation', 'bg-gradient-warning'),
  array('Stok Habis', $summary['habis'], 'perlu segera diisi ulang', 'fas fa-circle-xmark', 'bg-gradient-danger'),
  array('Nilai Persediaan', rupiah($summary['nilai']), 'harga jual dikali stok saat ini', 'fas fa-coins', 'bg-gradient-info'),
);
?>
<div class="row">
  <?php foreach ($cards as $c): ?>
  <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
    <div class="card">
      <div class="card-body p-3">
        <div class="row">
          <div class="col-8">
            <div class="numbers">
              <p class="text-sm mb-0 text-uppercase font-weight-bold"><?= html_escape($c[0]) ?></p>
              <h5 class="font-weight-bolder mb-0"><?= html_escape((string) $c[1]) ?></h5>
              <p class="mb-0 text-xs text-secondary"><?= html_escape($c[2]) ?></p>
            </div>
          </div>
          <div class="col-4 text-end">
            <div class="icon icon-shape <?= $c[4] ?> shadow text-center rounded-circle">
              <i class="<?= $c[3] ?> opacity-10" aria-hidden="true" style="line-height:48px"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="row mt-4">
  <div class="col-lg-5 mb-lg-0 mb-4">
    <div class="card z-index-2 h-100">
      <div class="card-header pb-0 pt-3 bg-transparent">
        <h6 class="text-capitalize">Total Stok per Kategori</h6>
        <p class="text-sm mb-0 text-secondary">Jumlah unit stok dari seluruh produk di tiap kategori</p>
      </div>
      <div class="card-body p-3">
        <div class="chart"><canvas id="chart-stock" class="chart-canvas" height="300"></canvas></div>
      </div>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="card h-100">
      <div class="card-header pb-0">
        <h6>Produk yang Perlu Restok</h6>
        <p class="text-sm mb-0 text-secondary">Stok sama dengan atau di bawah batas minimum</p>
      </div>
      <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Produk</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kategori</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Stok / Min</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Status</th>
              </tr>
            </thead>
            <tbody>
              <?php if ( ! $restock): ?>
                <tr><td colspan="4" class="text-center text-secondary py-4">Semua stok aman.</td></tr>
              <?php endif; ?>
              <?php foreach ($restock as $p): list($label, $cls) = stock_status($p->stock, $p->min_stock); ?>
              <tr>
                <td class="ps-4"><h6 class="mb-0 text-sm"><?= html_escape($p->product_name) ?></h6><p class="text-xs text-secondary mb-0"><?= html_escape($p->sku) ?></p></td>
                <td class="text-sm"><?= html_escape($p->category_name) ?></td>
                <td class="text-center text-sm"><?= (int) $p->stock ?> / <?= (int) $p->min_stock ?> <?= html_escape($p->unit) ?></td>
                <td class="text-center"><span class="badge badge-sm <?= $cls ?>"><?= $label ?></span></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row mt-4">
  <div class="<?= is_admin() ? 'col-lg-8 mb-lg-0 mb-4' : 'col-12' ?>">
    <div class="card h-100">
      <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <div>
          <h6 class="mb-0">Mutasi Stok Terbaru</h6>
          <p class="text-sm mb-0 text-secondary">Enam pencatatan terakhir</p>
        </div>
        <?php if (has_access('stok')): ?>
          <a href="<?= site_url('stok') ?>" class="btn btn-sm btn-outline-secondary mb-0">Lihat semua</a>
        <?php endif; ?>
      </div>
      <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">Waktu</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Produk</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Jenis</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Perubahan</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Petugas</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($latest as $m): ?>
              <tr>
                <td class="ps-4 text-sm"><?= tgl_indo($m->created_at) ?></td>
                <td class="text-sm"><?= html_escape($m->product_name) ?></td>
                <td class="text-center"><?php $this->load->view('stok/_type_badge', array('type' => $m->movement_type)); ?></td>
                <td class="text-center text-sm font-weight-bold <?= $m->qty_change < 0 ? 'text-danger' : 'text-success' ?>"><?= ($m->qty_change > 0 ? '+' : '').(int) $m->qty_change ?> <?= html_escape($m->unit) ?></td>
                <td class="text-sm"><?= html_escape($m->user_name) ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <?php if (is_admin()): ?>
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-header pb-0">
        <h6 class="mb-0">Ringkasan Hak Akses</h6>
        <p class="text-sm mb-0 text-secondary"><?= (int) $users_active ?> user aktif, <?= count($roles_summary) ?> role</p>
      </div>
      <div class="card-body pt-3">
        <ul class="list-group">
          <?php foreach ($roles_summary as $r): ?>
          <li class="list-group-item border-0 d-flex justify-content-between ps-0 mb-2 border-radius-lg">
            <div class="d-flex flex-column">
              <h6 class="mb-1 text-dark text-sm"><?= html_escape($r->role_name) ?></h6>
              <span class="text-xs"><?= (int) $r->user_count ?> user &middot; <?= (int) $r->menu_count ?> menu</span>
            </div>
          </li>
          <?php endforeach; ?>
        </ul>
        <a href="<?= site_url('roles') ?>" class="btn btn-sm btn-outline-success w-100 mb-0">Kelola role dan hak akses</a>
      </div>
    </div>
  </div>
  <?php endif; ?>
</div>

<?php
$scripts = '<script src="'.base_url('assets/js/plugins/chartjs.min.js').'"></script>'
  .'<script>(function(){var el=document.getElementById("chart-stock");if(!el||typeof Chart==="undefined"){return;}'
  .'var ctx=el.getContext("2d");var g=ctx.createLinearGradient(0,230,0,50);g.addColorStop(1,"rgba(47,158,107,0.35)");g.addColorStop(0,"rgba(47,158,107,0)");'
  .'new Chart(ctx,{type:"bar",data:{labels:'.json_encode($chart_labels).',datasets:[{label:"Total stok",data:'.json_encode($chart_values).',backgroundColor:"#2f9e6b",borderRadius:4,maxBarThickness:28}]},'
  .'options:{responsive:true,maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{y:{beginAtZero:true,grid:{drawBorder:false,borderDash:[5,5]},ticks:{color:"#67748e"}},x:{grid:{display:false},ticks:{color:"#67748e"}}}}});})();</script>';
$this->load->vars('scripts', $scripts);
?>
