<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <div>
          <h6 class="mb-0">Daftar Akun Pengguna</h6>
          <p class="text-sm text-secondary mb-0"><?= count($users) ?> akun terdaftar</p>
        </div>
        <a href="<?= site_url('users/create') ?>" class="btn btn-sm btn-tl mb-0"><i class="fas fa-plus me-1"></i> Tambah User</a>
      </div>
      <div class="card-body px-0 pt-3 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">Pengguna</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Role</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Status</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Login Terakhir</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end pe-4">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($users as $u): ?>
              <tr>
                <td class="ps-4">
                  <h6 class="mb-0 text-sm"><?= html_escape($u->name) ?><?= ((int) $u->id === $me['id']) ? ' <span class="text-xs text-secondary">(Anda)</span>' : '' ?></h6>
                  <p class="text-xs text-secondary mb-0"><?= html_escape($u->email) ?></p>
                </td>
                <td class="text-sm"><?= html_escape($u->role_name) ?></td>
                <td class="text-center">
                  <span class="badge badge-sm <?= $u->is_active ? 'bg-gradient-success' : 'bg-gradient-secondary' ?>"><?= $u->is_active ? 'Aktif' : 'Nonaktif' ?></span>
                </td>
                <td class="text-sm"><?= tgl_indo($u->last_login) ?></td>
                <td class="text-end pe-4">
                  <a href="<?= site_url('users/edit/'.$u->id) ?>" class="btn btn-sm btn-outline-secondary mb-0 py-1">Ubah</a>
                  <?php if ((int) $u->id !== $me['id']): ?>
                    <?= form_open('users/delete/'.$u->id, array('class' => 'd-inline', 'data-confirm' => 'Hapus user '.$u->name.'?')) ?>
                      <button type="submit" class="btn btn-sm btn-outline-danger mb-0 py-1">Hapus</button>
                    <?= form_close() ?>
                  <?php endif; ?>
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
