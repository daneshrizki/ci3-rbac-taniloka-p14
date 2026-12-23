<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $is_edit = ($category !== NULL); ?>
<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="card">
      <div class="card-header pb-0"><h6><?= $is_edit ? 'Ubah Kategori' : 'Tambah Kategori' ?></h6></div>
      <div class="card-body">
        <?= form_open($is_edit ? 'kategori/update/'.$category->id : 'kategori/store') ?>
          <div class="mb-3">
            <label class="form-control-label" for="category_name">Nama kategori</label>
            <input type="text" id="category_name" name="category_name" class="form-control <?= form_error('category_name') ? 'is-invalid' : '' ?>" value="<?= set_value('category_name', $is_edit ? $category->category_name : '') ?>" maxlength="80">
            <?= form_error('category_name', '<div class="invalid-feedback d-block">', '</div>') ?>
          </div>
          <div class="mb-3">
            <label class="form-control-label" for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="3" class="form-control" maxlength="255"><?= set_value('description', $is_edit ? $category->description : '') ?></textarea>
            <?= form_error('description', '<div class="invalid-feedback d-block">', '</div>') ?>
          </div>
          <div class="d-flex justify-content-end">
            <a href="<?= site_url('kategori') ?>" class="btn btn-outline-secondary me-2 mb-0">Batal</a>
            <button type="submit" class="btn btn-tl mb-0">Simpan</button>
          </div>
        <?= form_close() ?>
      </div>
    </div>
  </div>
</div>
