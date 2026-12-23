<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" type="image/png" href="<?= base_url('assets/img/favicon.png') ?>">
  <title>Masuk · TaniLoka Inventory</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/fontawesome/css/all.min.css') ?>" rel="stylesheet">
  <link id="pagestyle" href="<?= base_url('assets/css/argon-dashboard.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/taniloka.css') ?>" rel="stylesheet">
</head>
<body class="">
  <main class="main-content mt-0">
    <section>
      <div class="page-header min-vh-100">
        <div class="container">
          <div class="row">
            <div class="col-xl-4 col-lg-5 col-md-7 d-flex flex-column mx-lg-0 mx-auto">
              <div class="card card-plain">
                <div class="card-header pb-0 text-start">
                  <div class="d-flex align-items-center mb-3">
                    <span class="brand-mark"><i class="fas fa-seedling"></i></span>
                    <span class="ms-2 font-weight-bolder text-lg">TaniLoka Inventory</span>
                  </div>
                  <h4 class="font-weight-bolder">Masuk</h4>
                  <p class="mb-0">Masukkan email dan password untuk masuk ke sistem</p>
                </div>
                <div class="card-body">
                  <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger text-white" role="alert"><?= html_escape($this->session->flashdata('error')) ?></div>
                  <?php endif; ?>
                  <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success text-white" role="alert"><?= html_escape($this->session->flashdata('success')) ?></div>
                  <?php endif; ?>
                  <?= form_open('auth/login', array('role' => 'form', 'novalidate' => 'novalidate')) ?>
                    <div class="mb-3">
                      <input type="email" name="email" class="form-control form-control-lg <?= form_error('email') ? 'is-invalid' : '' ?>" placeholder="Email" aria-label="Email" value="<?= set_value('email') ?>" autocomplete="username" autofocus>
                      <?= form_error('email', '<div class="invalid-feedback d-block">', '</div>') ?>
                    </div>
                    <div class="mb-3">
                      <input type="password" name="password" class="form-control form-control-lg <?= form_error('password') ? 'is-invalid' : '' ?>" placeholder="Password" aria-label="Password" autocomplete="current-password">
                      <?= form_error('password', '<div class="invalid-feedback d-block">', '</div>') ?>
                    </div>
                    <div class="text-center">
                      <button type="submit" class="btn btn-lg btn-tl w-100 mt-4 mb-0">Masuk</button>
                    </div>
                  <?= form_close() ?>
                </div>
                <div class="card-footer text-center pt-0 px-lg-2 px-1">
                  <p class="mb-4 text-sm mx-auto text-secondary">Akun dibuat oleh Administrator. Hubungi Administrator jika belum memiliki akun.</p>
                </div>
              </div>
            </div>
            <div class="col-6 d-lg-flex d-none h-100 my-auto pe-0 position-absolute top-0 end-0 text-center justify-content-center flex-column">
              <div class="position-relative bg-gradient-success h-100 m-3 px-7 border-radius-lg d-flex flex-column justify-content-center overflow-hidden login-side">
                <span class="mask bg-gradient-success opacity-6"></span>
                <h4 class="mt-5 text-white font-weight-bolder position-relative">Sistem Informasi Inventori Produk dan Stok Toko Pertanian</h4>
                <p class="text-white position-relative">Kelola produk, kategori, dan mutasi stok dengan hak akses berbasis peran (RBAC).</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
  <script src="<?= base_url('assets/js/core/popper.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/core/bootstrap.min.js') ?>"></script>
</body>
</html>
