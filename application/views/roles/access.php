<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card">
      <div class="card-header pb-0">
        <h6 class="mb-0">Hak Akses Menu — <?= html_escape($role->role_name) ?></h6>
        <p class="text-sm text-secondary mb-0">Centang menu yang boleh dibuka oleh role ini. Perubahan langsung memengaruhi sidebar dan proteksi URL (HTTP 403).</p>
      </div>
      <div class="card-body">
        <?= form_open('roles/save_access/'.$role->id) ?>
          <ul class="list-group">
            <?php foreach ($menus_all as $m): $is_locked = in_array($m->url, $locked, TRUE); ?>
            <li class="list-group-item border-0 d-flex align-items-center px-0">
              <div class="form-check form-switch ps-0 d-flex align-items-center w-100">
                <input class="form-check-input ms-0 me-3" type="checkbox" role="switch" id="menu<?= (int) $m->id ?>"
                       name="menu_ids[]" value="<?= (int) $m->id ?>"
                       <?= (in_array((int) $m->id, $granted, TRUE) || $is_locked) ? 'checked' : '' ?> <?= $is_locked ? 'disabled' : '' ?>>
                <label class="form-check-label mb-0 w-100" for="menu<?= (int) $m->id ?>">
                  <i class="<?= html_escape($m->icon) ?> me-2"></i><strong><?= html_escape($m->menu_name) ?></strong>
                  <span class="text-secondary text-sm ms-2"><code>/<?= html_escape($m->url) ?></code></span>
                  <?php if ($is_locked): ?><span class="badge badge-sm bg-gradient-secondary ms-2">dikunci</span><?php endif; ?>
                </label>
              </div>
            </li>
            <?php endforeach; ?>
          </ul>
          <?php if ($locked): ?>
            <p class="text-xs text-secondary mt-3 mb-0">Menu Dashboard, Manajemen Role, dan Manajemen User selalu aktif untuk Administrator agar tidak terkunci dari sistem.</p>
          <?php endif; ?>
          <div class="d-flex justify-content-end mt-4">
            <a href="<?= site_url('roles') ?>" class="btn btn-outline-secondary me-2 mb-0">Kembali</a>
            <button type="submit" class="btn btn-tl mb-0">Simpan Hak Akses</button>
          </div>
        <?= form_close() ?>
      </div>
    </div>
  </div>
</div>
