<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header pb-0">
        <div class="d-flex justify-content-between align-items-center flex-wrap">
          <div>
            <h6 class="mb-0">Daftar Produk</h6>
            <p class="text-sm text-secondary mb-0"><?= (int) $total ?> produk ditemukan</p>
          </div>
          <?php if ($can_write): ?>
            <a href="<?= site_url('produk/create') ?>" class="btn btn-sm btn-tl mb-0"><i class="fas fa-plus me-1"></i> Tambah Produk</a>
          <?php endif; ?>
        </div>
        <?= form_open('produk', array('method' => 'get', 'class' => 'row g-2 mt-2 align-items-end')) ?>
          <div class="col-md-4">
            <label class="form-control-label text-xs mb-1" for="q">Cari nama / SKU</label>
            <input type="text" id="q" name="q" class="form-control form-control-sm" value="<?= html_escape($filters['q']) ?>" placeholder="mis. urea atau PPK-001">
          </div>
          <div class="col-md-3">
            <label class="form-control-label text-xs mb-1" for="category_id">Kategori</label>
            <select id="category_id" name="category_id" class="form-select form-select-sm">
              <option value="">Semua kategori</option>
              <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c->id ?>" <?= ((int) $filters['category_id'] === (int) $c->id) ? 'selected' : '' ?>><?= html_escape($c->category_name) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <label class="form-control-label text-xs mb-1" for="status">Status stok</label>
            <select id="status" name="status" class="form-select form-select-sm">
              <option value="">Semua status</option>
              <?php foreach (array('tersedia' => 'Tersedia', 'kritis' => 'Kritis', 'habis' => 'Habis') as $k => $v): ?>
                <option value="<?= $k ?>" <?= ($filters['status'] === $k) ? 'selected' : '' ?>><?= $v ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-2">
            <button type="submit" class="btn btn-sm btn-tl w-100 mb-0">Terapkan</button>
          </div>
        <?= form_close() ?>
      </div>
      <div class="card-body px-0 pt-3 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">Produk</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kategori</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end">Harga</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Stok</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Min</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Status</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end pe-4">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php if ( ! $products): ?>
                <tr><td colspan="7" class="text-center text-secondary py-4">Tidak ada produk yang cocok dengan filter.</td></tr>
              <?php endif; ?>
              <?php foreach ($products as $p): list($label, $cls) = stock_status($p->stock, $p->min_stock); ?>
              <tr>
                <td class="ps-4"><h6 class="mb-0 text-sm"><?= html_escape($p->product_name) ?></h6><p class="text-xs text-secondary mb-0"><?= html_escape($p->sku) ?></p></td>
                <td class="text-sm"><?= html_escape($p->category_name) ?></td>
                <td class="text-sm text-end"><?= rupiah($p->price) ?> <span class="text-xs text-secondary">/ <?= html_escape($p->unit) ?></span></td>
                <td class="text-center text-sm font-weight-bold"><?= (int) $p->stock ?></td>
                <td class="text-center text-sm"><?= (int) $p->min_stock ?></td>
                <td class="text-center"><span class="badge badge-sm <?= $cls ?>"><?= $label ?></span></td>
                <td class="text-end pe-4">
                  <?php if (has_access('stok')): ?>
                    <a href="<?= site_url('stok/create/'.$p->id) ?>" class="btn btn-sm btn-outline-success mb-0 py-1">Catat Stok</a>
                  <?php endif; ?>
                  <?php if ($can_write): ?>
                    <a href="<?= site_url('produk/edit/'.$p->id) ?>" class="btn btn-sm btn-outline-secondary mb-0 py-1">Ubah</a>
                    <?= form_open('produk/delete/'.$p->id, array('class' => 'd-inline', 'data-confirm' => 'Hapus produk '.$p->product_name.' beserta seluruh riwayat stoknya?')) ?>
                      <button type="submit" class="btn btn-sm btn-outline-danger mb-0 py-1">Hapus</button>
                    <?= form_close() ?>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <div class="px-4 pt-3"><?= $pagination ?></div>
        <?php if ( ! $can_write): ?>
          <p class="text-xs text-secondary px-4 pt-2 mb-0">Role Anda dapat melihat produk dan mencatat stok. Penambahan, perubahan, dan penghapusan produk hanya untuk Administrator.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
