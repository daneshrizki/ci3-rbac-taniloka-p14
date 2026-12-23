<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="row justify-content-center">
  <div class="col-lg-7">
    <div class="card">
      <div class="card-body text-center py-5">
        <div class="error-code mb-2">403</div>
        <h3 class="font-weight-bolder mb-2">Akses Ditolak</h3>
        <p class="text-secondary mb-1">
          Role <strong><?= html_escape($me['role_name']) ?></strong> tidak memiliki izin untuk membuka halaman
          <code>/<?= html_escape((string) $segment) ?></code>.
        </p>
        <p class="text-sm text-secondary">Jika Anda merasa perlu mengakses halaman ini, hubungi Administrator untuk mengatur hak akses role Anda.</p>
        <a href="<?= site_url(first_menu_url()) ?>" class="btn btn-tl mt-3 mb-0"><i class="fas fa-arrow-left me-1"></i> Kembali ke menu saya</a>
      </div>
    </div>
  </div>
</div>
