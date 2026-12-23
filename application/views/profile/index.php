<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="row">
  <div class="col-lg-5 mb-4">
    <div class="card">
      <div class="card-body text-center">
        <span class="brand-mark" style="width:64px;height:64px;font-size:1.6rem;border-radius:1rem"><i class="fas fa-user"></i></span>
        <h5 class="mt-3 mb-0"><?= html_escape($user->name) ?></h5>
        <p class="text-sm text-secondary mb-2"><?= html_escape($user->email) ?></p>
        <span class="badge bg-gradient-success"><?= html_escape($user->role_name) ?></span>
        <hr class="horizontal dark">
        <div class="text-start text-sm">
          <p class="mb-1"><strong>Status akun:</strong> <?= $user->is_active ? 'Aktif' : 'Nonaktif' ?></p>
          <p class="mb-1"><strong>Terdaftar:</strong> <?= tgl_indo($user->created_at, FALSE) ?></p>
          <p class="mb-0"><strong>Login terakhir:</strong> <?= tgl_indo($user->last_login) ?></p>
        </div>
      </div>
    </div>
  </div>
  <div class="col-lg-7">
    <div class="card mb-4">
      <div class="card-header pb-0"><h6>Ubah Data Profil</h6></div>
      <div class="card-body">
        <?= form_open('profile/update') ?>
          <div class="mb-3">
            <label class="form-control-label" for="name">Nama lengkap</label>
            <input type="text" id="name" name="name" class="form-control <?= form_error('name') ? 'is-invalid' : '' ?>" value="<?= set_value('name', $user->name) ?>" maxlength="100">
            <?= form_error('name', '<div class="invalid-feedback d-block">', '</div>') ?>
          </div>
          <div class="text-end"><button type="submit" class="btn btn-tl mb-0">Simpan Profil</button></div>
        <?= form_close() ?>
      </div>
    </div>
    <div class="card">
      <div class="card-header pb-0"><h6>Ganti Password</h6></div>
      <div class="card-body">
        <?= form_open('profile/password') ?>
          <div class="mb-3">
            <label class="form-control-label" for="current_password">Password saat ini</label>
            <input type="password" id="current_password" name="current_password" class="form-control <?= form_error('current_password') ? 'is-invalid' : '' ?>" autocomplete="current-password">
            <?= form_error('current_password', '<div class="invalid-feedback d-block">', '</div>') ?>
          </div>
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-control-label" for="new_password">Password baru</label>
              <input type="password" id="new_password" name="new_password" class="form-control <?= form_error('new_password') ? 'is-invalid' : '' ?>" autocomplete="new-password">
              <?= form_error('new_password', '<div class="invalid-feedback d-block">', '</div>') ?>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-control-label" for="new_password_confirm">Konfirmasi password baru</label>
              <input type="password" id="new_password_confirm" name="new_password_confirm" class="form-control <?= form_error('new_password_confirm') ? 'is-invalid' : '' ?>" autocomplete="new-password">
              <?= form_error('new_password_confirm', '<div class="invalid-feedback d-block">', '</div>') ?>
            </div>
          </div>
          <div class="text-end"><button type="submit" class="btn btn-tl mb-0">Ganti Password</button></div>
        <?= form_close() ?>
      </div>
    </div>
  </div>
</div>
