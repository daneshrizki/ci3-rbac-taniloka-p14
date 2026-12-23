<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
      <footer class="footer pt-3">
        <div class="container-fluid">
          <div class="row align-items-center justify-content-lg-between">
            <div class="col-lg-8 mb-lg-0 mb-4">
              <div class="copyright text-center text-sm text-secondary text-lg-start">
                TaniLoka Inventory &middot; Starterkit CodeIgniter 3 berbasis RBAC &middot; Template Argon Dashboard (MIT)
              </div>
            </div>
          </div>
        </div>
      </footer>
    </div>
  </main>

  <script src="<?= base_url('assets/js/core/popper.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/core/bootstrap.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/plugins/perfect-scrollbar.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/plugins/smooth-scrollbar.min.js') ?>"></script>
  <?php if (isset($scripts)) { echo $scripts; } ?>
  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), { damping: '0.5' });
    }
    document.querySelectorAll('form[data-confirm]').forEach(function (f) {
      f.addEventListener('submit', function (e) { if (!window.confirm(f.getAttribute('data-confirm'))) { e.preventDefault(); } });
    });
  </script>
  <script src="<?= base_url('assets/js/argon-dashboard.min.js') ?>"></script>
</body>
</html>
