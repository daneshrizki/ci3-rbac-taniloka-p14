<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header pb-0">
        <h6 class="mb-0">Catat Mutasi Stok</h6>
        <p class="text-sm text-secondary mb-0">Setiap perubahan stok disimpan sebagai riwayat dan memperbarui stok produk.</p>
      </div>
      <div class="card-body">
        <?= form_open('stok/store') ?>
          <div class="mb-3">
            <label class="form-control-label" for="product_id">Produk</label>
            <select id="product_id" name="product_id" class="form-select <?= form_error('product_id') ? 'is-invalid' : '' ?>">
              <option value="">— pilih produk —</option>
              <?php foreach ($products as $p): ?>
                <option value="<?= (int) $p->id ?>" <?= set_select('product_id', (string) $p->id, (int) $selected_id === (int) $p->id) ?>><?= html_escape($p->product_name) ?> (<?= html_escape($p->sku) ?>) — stok <?= (int) $p->stock ?> <?= html_escape($p->unit) ?></option>
              <?php endforeach; ?>
            </select>
            <?= form_error('product_id', '<div class="invalid-feedback d-block">', '</div>') ?>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-control-label" for="movement_type">Jenis mutasi</label>
              <select id="movement_type" name="movement_type" class="form-select <?= form_error('movement_type') ? 'is-invalid' : '' ?>">
                <option value="masuk" <?= set_select('movement_type', 'masuk', TRUE) ?>>Masuk (penerimaan barang)</option>
                <option value="keluar" <?= set_select('movement_type', 'keluar') ?>>Keluar (penjualan / pemakaian)</option>
                <option value="koreksi" <?= set_select('movement_type', 'koreksi') ?>>Koreksi (hasil penghitungan fisik)</option>
              </select>
              <?= form_error('movement_type', '<div class="invalid-feedback d-block">', '</div>') ?>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-control-label" for="quantity">Jumlah</label>
              <input type="number" id="quantity" name="quantity" min="0" step="1" class="form-control <?= form_error('quantity') ? 'is-invalid' : '' ?>" value="<?= set_value('quantity') ?>">
              <?= form_error('quantity', '<div class="invalid-feedback d-block">', '</div>') ?>
              <div class="form-text">Untuk jenis Koreksi, isi dengan stok hasil penghitungan fisik (menggantikan stok sistem).</div>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-control-label" for="note">Catatan (opsional)</label>
            <input type="text" id="note" name="note" class="form-control <?= form_error('note') ? 'is-invalid' : '' ?>" value="<?= set_value('note') ?>" maxlength="255" placeholder="mis. Penerimaan dari supplier / penjualan harian">
            <?= form_error('note', '<div class="invalid-feedback d-block">', '</div>') ?>
          </div>
          <div class="d-flex justify-content-end">
            <a href="<?= site_url('stok') ?>" class="btn btn-outline-secondary me-2 mb-0">Batal</a>
            <button type="submit" class="btn btn-tl mb-0">Simpan Mutasi</button>
          </div>
        <?= form_close() ?>
      </div>
    </div>
  </div>
</div>
