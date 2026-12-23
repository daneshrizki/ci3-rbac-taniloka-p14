<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $is_edit = ($user !== NULL); $is_self = ($is_edit && (int) $user->id === $me['id']); ?>
<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header pb-0"><h6><?= $is_edit ? 'Ubah User' : 'Tambah User' ?></h6></div>
      <div class="card-body">
        <?= form_open($is_edit ? 'users/update/'.$user->id : 'users/store') ?>
          <div class="mb-3">
            <label class="form-control-label" for="name">Nama lengkap</label>
            <input type="text" id="name" name="name" class="form-control <?= form_error('name') ? 'is-invalid' : '' ?>" value="<?= set_value('name', $is_edit ? $user->name : '') ?>" maxlength="100">
            <?= form_error('name', '<div class="invalid-feedback d-block">', '</div>') ?>
          </div>
          <div class="mb-3">
            <label class="form-control-label" for="email">Email (untuk login)</label>
            <input type="email" id="email" name="email" class="form-control <?= form_error('email') ? 'is-invalid' : '' ?>" value="<?= set_value('email', $is_edit ? $user->email : '') ?>" maxlength="100">
            <?= form_error('email', '<div class="invalid-feedback d-block">', '</div>') ?>
          </div>
          <div class="mb-3">
            <label class="form-control-label" for="role_id">Role</label>
            <?php if ($is_self): ?>
              <input type="hidden" name="role_id" value="<?= (int) $user->role_id ?>">
              <input type="text" class="form-control" value="<?= html_escape($me['role_name']) ?>" disabled>
              <div class="form-text">Anda tidak dapat mengubah role akun Anda sendiri.</div>
            <?php else: ?>
              <select id="role_id" name="role_id" class="form-select <?= form_error('role_id') ? 'is-invalid' : '' ?>">
                <option value="">— pilih role —</option>
                <?php foreach ($roles as $r): ?>
                  <option value="<?= (int) $r->id ?>" <?= set_select('role_id', (string) $r->id, $is_edit && (int) $user->role_id === (int) $r->id) ?>><?= html_escape($r->role_name) ?></option>
                <?php endforeach; ?>
              </select>
              <?= form_error('role_id', '<div class="invalid-feedback d-block">', '</div>') ?>
            <?php endif; ?>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-control-label" for="password">Password <?= $is_edit ? '(kosongkan jika tidak diganti)' : '' ?></label>
              <input type="password" id="password" name="password" class="form-control <?= form_error('password') ? 'is-invalid' : '' ?>" autocomplete="new-password">
              <?= form_error('password', '<div class="invalid-feedback d-block">', '</div>') ?>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-control-label" for="password_confirm">Konfirmasi password</label>
              <input type="password" id="password_confirm" name="password_confirm" class="form-control <?= form_error('password_confirm') ? 'is-invalid' : '' ?>" autocomplete="new-password">
              <?= form_error('password_confirm', '<div class="invalid-feedback d-block">', '</div>') ?>
            </div>
          </div>
          <?php if ( ! $is_self): ?>
          <div class="form-check form-switch mb-3">
            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
              <?= ($this->input->method() === 'post') ? set_checkbox('is_active', '1') : ((! $is_edit || $user->is_active) ? 'checked' : '') ?>>
            <label class="form-check-label" for="is_active">Akun aktif (dapat login)</label>
          </div>
          <?php endif; ?>
          <div class="d-flex justify-content-end">
            <a href="<?= site_url('users') ?>" class="btn btn-outline-secondary me-2 mb-0">Batal</a>
            <button type="submit" class="btn btn-tl mb-0">Simpan</button>
          </div>
        <?= form_close() ?>
      </div>
    </div>
  </div>
</div>
