<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <div>
          <h6 class="mb-0">Daftar Role</h6>
          <p class="text-sm text-secondary mb-0">Peran pengguna dan jumlah menu yang boleh diakses</p>
        </div>
        <a href="<?= site_url('roles/create') ?>" class="btn btn-sm btn-tl mb-0"><i class="fas fa-plus me-1"></i> Tambah Role</a>
      </div>
      <div class="card-body px-0 pt-3 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">Role</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Deskripsi</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">User</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Menu</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-end pe-4">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($roles as $r): ?>
              <tr>
                <td class="ps-4"><h6 class="mb-0 text-sm"><?= html_escape($r->role_name) ?></h6></td>
                <td class="text-sm text-wrap" style="min-width:220px"><?= html_escape($r->description) ?></td>
                <td class="text-center text-sm"><?= (int) $r->user_count ?></td>
                <td class="text-center text-sm"><?= (int) $r->menu_count ?></td>
                <td class="text-end pe-4">
                  <a href="<?= site_url('roles/access/'.$r->id) ?>" class="btn btn-sm btn-outline-success mb-0 py-1">Atur Akses</a>
                  <a href="<?= site_url('roles/edit/'.$r->id) ?>" class="btn btn-sm btn-outline-secondary mb-0 py-1">Ubah</a>
                  <?php if ($r->role_name !== 'Administrator'): ?>
                    <?= form_open('roles/delete/'.$r->id, array('class' => 'd-inline', 'data-confirm' => 'Hapus role '.$r->role_name.'?')) ?>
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

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header pb-0">
        <h6 class="mb-0">Matriks Hak Akses Menu</h6>
        <p class="text-sm text-secondary mb-0">Baris = menu sidebar (segmen URL controller), kolom = role. Tanda centang berarti role boleh membuka menu tersebut.</p>
      </div>
      <div class="card-body px-0 pt-3 pb-2">
        <div class="table-responsive p-0">
          <table class="table align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-4">Menu</th>
                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Segmen URL</th>
                <?php foreach ($roles as $r): ?>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center"><?= html_escape($r->role_name) ?></th>
                <?php endforeach; ?>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($menus_all as $m): ?>
              <tr>
                <td class="ps-4 text-sm"><i class="<?= html_escape($m->icon) ?> me-2 text-sm"></i><?= html_escape($m->menu_name) ?></td>
                <td class="text-sm"><code>/<?= html_escape($m->url) ?></code></td>
                <?php foreach ($roles as $r): ?>
                  <td class="text-center">
                    <?php if (isset($matrix[(int) $r->id][(int) $m->id])): ?>
                      <span class="badge badge-sm bg-gradient-success"><i class="fas fa-check"></i></span>
                    <?php else: ?>
                      <span class="badge badge-sm bg-gradient-secondary opacity-5"><i class="fas fa-xmark"></i></span>
                    <?php endif; ?>
                  </td>
                <?php endforeach; ?>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
