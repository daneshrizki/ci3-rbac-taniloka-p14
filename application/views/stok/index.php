<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header pb-0">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
          <div>
            <h6 class="mb-0">Riwayat Mutasi Stok</h6>
            <p class="text-sm text-secondary mb-0"><?= (int) $total ?> pencatatan</p>
          </div>
          <a href="<?= site_url('stok/create') ?>" class="btn btn-sm btn-tl mb-0"><i class="fas fa-plus me-1"></i> Catat Mutasi Stok</a>
        </div>
        <?= form_open('stok', array('method' => 'get', 'class' => 'row g-2 mt-2 align-items-end')) ?>
          <div class="col-md-5">
            <label class="form-control-label text-xs mb-1" for="product_id">Produk</label>
            <select id="product_id" name="product_id" class="form-select form-select-sm">
              <option value="">Semua produk</option>
              <?php foreach ($products as $p): ?>
                <option value="<?= (int) $p->id ?>" <?= ((int) $filters['product_id'] === (int) $p->id) ? 'selected' : '' ?>><?= html_escape($p->product_name) ?> (<?= html_escape($p->sku) ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-control-label text-xs mb-1" for="type">Jenis</label>
            <select id="type" name="type" class="form-select form-select-sm">
              <option value="">Semua jenis</option>
              <?php foreach (array('masuk' => 'Masuk', 'keluar' => 'Keluar', 'koreksi' => 'Koreksi') as $k => $v): ?>
                <option value="<?= $k ?>" <?= ($filters['type'] === $k) ? 'selected' : '' ?>><?= $v ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-2"><button type="submit" class="btn btn-sm btn-tl w-100 mb-0">Terapkan</button></div>
        <?= form_close() ?>
      </div>
      <div class="card-body px-0 pt-3 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">Waktu</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Produk</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Jenis</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Perubahan</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Stok</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Catatan</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Petugas</th>
              </tr>
            </thead>
            <tbody>
              <?php if ( ! $movements): ?>
                <tr><td colspan="7" class="text-center text-secondary py-4">Belum ada mutasi stok.</td></tr>
              <?php endif; ?>
              <?php foreach ($movements as $m): ?>
              <tr>
                <td class="ps-4 text-sm"><?= tgl_indo($m->created_at) ?></td>
                <td><h6 class="mb-0 text-sm"><?= html_escape($m->product_name) ?></h6><p class="text-xs text-secondary mb-0"><?= html_escape($m->sku) ?></p></td>
                <td class="text-center"><?php $this->load->view('stok/_type_badge', array('type' => $m->movement_type)); ?></td>
                <td class="text-center text-sm font-weight-bold <?= $m->qty_change < 0 ? 'text-danger' : ($m->qty_change > 0 ? 'text-success' : 'text-secondary') ?>"><?= ($m->qty_change > 0 ? '+' : '').(int) $m->qty_change ?> <?= html_escape($m->unit) ?></td>
                <td class="text-center text-sm"><?= (int) $m->stock_before ?> &rarr; <?= (int) $m->stock_after ?></td>
                <td class="text-sm text-wrap" style="min-width:160px"><?= html_escape($m->note) ?></td>
                <td class="text-sm"><?= html_escape($m->user_name) ?></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="px-4 pt-3"><?= $pagination ?></div>
      </div>
    </div>
  </div>
</div>
