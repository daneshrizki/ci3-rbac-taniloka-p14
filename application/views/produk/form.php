<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $is_edit = ($product !== NULL); ?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header pb-0"><h6><?= $is_edit ? 'Ubah Produk' : 'Tambah Produk' ?></h6></div>
      <div class="card-body">
        <?= form_open($is_edit ? 'produk/update/'.$product->id : 'produk/store') ?>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-control-label" for="sku">Kode produk (SKU)</label>
              <input type="text" id="sku" name="sku" class="form-control <?= form_error('sku') ? 'is-invalid' : '' ?>" value="<?= set_value('sku', $is_edit ? $product->sku : '') ?>" maxlength="30" placeholder="PPK-009">
              <?= form_error('sku', '<div class="invalid-feedback d-block">', '</div>') ?>
            </div>
            <div class="col-md-8 mb-3">
              <label class="form-control-label" for="product_name">Nama produk</label>
              <input type="text" id="product_name" name="product_name" class="form-control <?= form_error('product_name') ? 'is-invalid' : '' ?>" value="<?= set_value('product_name', $is_edit ? $product->product_name : '') ?>" maxlength="120">
              <?= form_error('product_name', '<div class="invalid-feedback d-block">', '</div>') ?>
            </div>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-control-label" for="category_id">Kategori</label>
              <select id="category_id" name="category_id" class="form-select <?= form_error('category_id') ? 'is-invalid' : '' ?>">
                <option value="">— pilih kategori —</option>
                <?php foreach ($categories as $c): ?>
                  <option value="<?= (int) $c->id ?>" <?= set_select('category_id', (string) $c->id, $is_edit && (int) $product->category_id === (int) $c->id) ?>><?= html_escape($c->category_name) ?></option>
                <?php endforeach; ?>
              </select>
              <?= form_error('category_id', '<div class="invalid-feedback d-block">', '</div>') ?>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-control-label" for="unit">Satuan</label>
              <select id="unit" name="unit" class="form-select <?= form_error('unit') ? 'is-invalid' : '' ?>">
                <?php foreach ($units as $u): ?>
                  <option value="<?= $u ?>" <?= set_select('unit', $u, $is_edit && $product->unit === $u) ?>><?= $u ?></option>
                <?php endforeach; ?>
              </select>
              <?= form_error('unit', '<div class="invalid-feedback d-block">', '</div>') ?>
            </div>
          </div>
          <div class="row">
            <div class="col-md-4 mb-3">
              <label class="form-control-label" for="price">Harga jual (Rp)</label>
              <input type="number" id="price" name="price" min="0" step="1" class="form-control <?= form_error('price') ? 'is-invalid' : '' ?>" value="<?= set_value('price', $is_edit ? (int) $product->price : '') ?>">
              <?= form_error('price', '<div class="invalid-feedback d-block">', '</div>') ?>
            </div>
            <div class="col-md-4 mb-3">
              <label class="form-control-label" for="min_stock">Stok minimum</label>
              <input type="number" id="min_stock" name="min_stock" min="0" step="1" class="form-control <?= form_error('min_stock') ? 'is-invalid' : '' ?>" value="<?= set_value('min_stock', $is_edit ? (int) $product->min_stock : 5) ?>">
              <?= form_error('min_stock', '<div class="invalid-feedback d-block">', '</div>') ?>
            </div>
            <div class="col-md-4 mb-3">
              <?php if ($is_edit): ?>
                <label class="form-control-label">Stok saat ini</label>
                <input type="text" class="form-control" value="<?= (int) $product->stock ?> <?= html_escape($product->unit) ?>" disabled>
                <div class="form-text">Ubah stok lewat menu Mutasi Stok agar tercatat.</div>
              <?php else: ?>
                <label class="form-control-label" for="stock">Stok awal</label>
                <input type="number" id="stock" name="stock" min="0" step="1" class="form-control <?= form_error('stock') ? 'is-invalid' : '' ?>" value="<?= set_value('stock', 0) ?>">
                <?= form_error('stock', '<div class="invalid-feedback d-block">', '</div>') ?>
              <?php endif; ?>
            </div>
          </div>
          <div class="d-flex justify-content-end">
            <a href="<?= site_url('produk') ?>" class="btn btn-outline-secondary me-2 mb-0">Batal</a>
            <button type="submit" class="btn btn-tl mb-0">Simpan</button>
          </div>
        <?= form_close() ?>
      </div>
    </div>
  </div>
</div>
