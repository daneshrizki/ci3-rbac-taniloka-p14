<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $is_edit = ($role !== NULL); ?>
<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header pb-0"><h6><?= $is_edit ? 'Ubah Role' : 'Tambah Role' ?></h6></div>
      <div class="card-body">
        <?= form_open($is_edit ? 'roles/update/'.$role->id : 'roles/store') ?>
          <div class="mb-3">
            <label class="form-control-label" for="role_name">Nama role</label>
            <input type="text" id="role_name" name="role_name" class="form-control <?= form_error('role_name') ? 'is-invalid' : '' ?>"
                   value="<?= set_value('role_name', $is_edit ? $role->role_name : '') ?>" maxlength="50" <?= ($is_edit && $role->role_name === 'Administrator') ? 'readonly' : '' ?>>
            <?= form_error('role_name', '<div class="invalid-feedback d-block">', '</div>') ?>
            <?php if ($is_edit && $role->role_name === 'Administrator'): ?><div class="form-text">Nama role Administrator dikunci karena dipakai oleh sistem.</div><?php endif; ?>
          </div>
          <div class="mb-3">
            <label class="form-control-label" for="description">Deskripsi tanggung jawab</label>
            <textarea id="description" name="description" rows="3" class="form-control <?= form_error('description') ? 'is-invalid' : '' ?>" maxlength="255"><?= set_value('description', $is_edit ? $role->description : '') ?></textarea>
            <?= form_error('description', '<div class="invalid-feedback d-block">', '</div>') ?>
          </div>
          <div class="d-flex justify-content-end">
            <a href="<?= site_url('roles') ?>" class="btn btn-outline-secondary me-2 mb-0">Batal</a>
            <button type="submit" class="btn btn-tl mb-0">Simpan</button>
          </div>
        <?= form_close() ?>
      </div>
    </div>
  </div>
</div>
