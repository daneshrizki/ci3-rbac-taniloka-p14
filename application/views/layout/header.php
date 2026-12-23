<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="icon" type="image/png" href="<?= base_url('assets/img/favicon.png') ?>">
  <title><?= html_escape($page_title) ?> · TaniLoka Inventory</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/fontawesome/css/all.min.css') ?>" rel="stylesheet">
  <link id="pagestyle" href="<?= base_url('assets/css/argon-dashboard.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/taniloka.css') ?>" rel="stylesheet">
</head>
<body class="g-sidenav-show bg-gray-100">
  <div class="min-height-300 bg-tl-band position-absolute w-100"></div>

  <aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4" id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-xmark p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
      <a class="navbar-brand m-0 d-flex align-items-center" href="<?= site_url('dashboard') ?>">
        <span class="brand-mark"><i class="fas fa-seedling"></i></span>
        <span class="ms-2 font-weight-bold">TaniLoka</span>
      </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
      <ul class="navbar-nav">
        <?php foreach ($menus as $m): ?>
        <li class="nav-item">
          <a class="nav-link <?= ($active === $m->url) ? 'active' : '' ?>" href="<?= site_url($m->url) ?>">
            <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="<?= html_escape($m->icon) ?> text-dark text-sm opacity-10"></i>
            </div>
            <span class="nav-link-text ms-1"><?= html_escape($m->menu_name) ?></span>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>
    <div class="sidenav-footer mx-3">
      <div class="card card-plain shadow-none">
        <div class="card-body text-center p-3 w-100 pt-0">
          <p class="text-xs text-secondary mb-1">Masuk sebagai</p>
          <h6 class="mb-0"><?= html_escape($me['name']) ?></h6>
          <span class="badge badge-sm bg-gradient-success mt-1"><?= html_escape($me['role_name']) ?></span>
        </div>
      </div>
    </div>
  </aside>

  <main class="main-content position-relative border-radius-lg">
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" data-scroll="false">
      <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm"><a class="opacity-5 text-white" href="<?= site_url('dashboard') ?>">TaniLoka</a></li>
            <li class="breadcrumb-item text-sm text-white active" aria-current="page"><?= html_escape($crumb) ?></li>
          </ol>
          <h6 class="font-weight-bolder text-white mb-0"><?= html_escape($page_title) ?></h6>
        </nav>
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
          <ul class="navbar-nav ms-md-auto justify-content-end align-items-center">
            <li class="nav-item d-flex align-items-center pe-3">
              <span class="text-white text-sm font-weight-bold"><i class="fas fa-user me-1"></i><?= html_escape($me['name']) ?> <span class="opacity-7">(<?= html_escape($me['role_name']) ?>)</span></span>
            </li>
            <li class="nav-item d-flex align-items-center">
              <?= form_open('auth/logout', array('class' => 'd-inline')) ?>
                <button type="submit" class="btn btn-sm btn-outline-white mb-0 me-2"><i class="fas fa-right-from-bracket me-1"></i> Keluar</button>
              <?= form_close() ?>
            </li>
            <li class="nav-item d-xl-none ps-2 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-white p-0" id="iconNavbarSidenav">
                <div class="sidenav-toggler-inner">
                  <i class="sidenav-toggler-line bg-white"></i>
                  <i class="sidenav-toggler-line bg-white"></i>
                  <i class="sidenav-toggler-line bg-white"></i>
                </div>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container-fluid py-4">
      <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success text-white alert-dismissible fade show" role="alert">
          <span class="alert-icon"><i class="fas fa-circle-check"></i></span>
          <span class="alert-text"><?= html_escape($this->session->flashdata('success')) ?></span>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
        </div>
      <?php endif; ?>
      <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger text-white alert-dismissible fade show" role="alert">
          <span class="alert-icon"><i class="fas fa-circle-exclamation"></i></span>
          <span class="alert-text"><?= html_escape($this->session->flashdata('error')) ?></span>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
        </div>
      <?php endif; ?>
