<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <div>
          <h6 class="mb-0">Kategori Produk</h6>
          <p class="text-sm text-secondary mb-0">Master data pengelompokan produk</p>
        </div>
        <a href="<?= site_url('kategori/create') ?>" class="btn btn-sm btn-tl mb-0"><i class="fas fa-plus me-1"></i> Tambah Kategori</a>
      </div>
      <div class="card-body px-0 pt-3 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">Kategori</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Deskripsi</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Produk</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end pe-4">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($categories as $c): ?>
              <tr>
                <td class="ps-4"><h6 class="mb-0 text-sm"><?= html_escape($c->category_name) ?></h6></td>
                <td class="text-sm text-wrap" style="min-width:240px"><?= html_escape($c->description) ?></td>
                <td class="text-center text-sm"><?= (int) $c->product_count ?></td>
                <td class="text-end pe-4">
                  <a href="<?= site_url('kategori/edit/'.$c->id) ?>" class="btn btn-sm btn-outline-secondary mb-0 py-1">Ubah</a>
                  <?= form_open('kategori/delete/'.$c->id, array('class' => 'd-inline', 'data-confirm' => 'Hapus kategori '.$c->category_name.'?')) ?>
                    <button type="submit" class="btn btn-sm btn-outline-danger mb-0 py-1">Hapus</button>
                  <?= form_close() ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
