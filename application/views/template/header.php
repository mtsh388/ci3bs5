<!doctype html>

<html
  lang="en"
  class="layout-menu-fixed layout-wide"
  data-assets-path="<?= base_url() ?>assets/"
  data-template="vertical-menu-template-free">

<head>
  <meta charset="utf-8" />
  <meta
    name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
  <meta name="robots" content="noindex, nofollow" />

  <title><?= $title ?></title>

  <meta name="description" content="" />

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="<?= base_url() ?>assets/img/favicon/favicon.ico" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&ampdisplay=swap"
    rel="stylesheet" />

  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/fonts/iconify-icons.css" />
  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/fonts/fontawesome/all.min.css" />
  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/fonts/fontawesome/fontawesome-iconpicker.min.css" />
  <script src="<?= base_url() ?>assets/vendor/fonts/fontawesome/all.min.js"></script>

  <!-- Core CSS -->
  <!-- build:css assets/vendor/css/theme.css -->

  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/libs/sweetalert2/sweetalert2.min.css" />
  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/libs/select2/select2.min.css" />
  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/libs/select2/select2-bootstrap-5-theme.min.css" />
  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/libs/node-waves/node-waves.css" />

  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/css/core.css" />
  <link rel="stylesheet" href="<?= base_url() ?>assets/css/demo.css" />


  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/libs/datatable/jquery.dataTables.min.css" />
  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/libs/datatable/dataTables.bootstrap5.min.css" />
  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/libs/datatable/buttons.bootstrap5.css" />
  <!-- <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/libs/jquery/jquery.fonticonpicker.min.css" />
  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/libs/jquery/jquery.fonticonpicker.grey.min.css" /> -->
  <script src="<?= base_url() ?>assets/vendor/js/helpers.js"></script>

  <script src="<?= base_url() ?>assets/js/config.js"></script>
</head>


<body>
  <style>
    .table th,
    .table td {
      /* Center horizontally */
      vertical-align: middle;
      /* Center vertically */
    }

    div.dataTables_wrapper div.dataTables_scrollBody {
      overflow: visible !important;
    }

    .swal2-container {
      z-index: 20000 !important;
      /* lebih tinggi dari modal bootstrap */
    }

    .akar-icons--gear {
      display: inline-block;
      width: 24px;
      height: 24px;
      --svg: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cg fill='none' stroke='%23000' stroke-width='2'%3E%3Cpath d='M14 3.269C14 2.568 13.432 2 12.731 2H11.27C10.568 2 10 2.568 10 3.269c0 .578-.396 1.074-.935 1.286q-.128.052-.253.106c-.531.23-1.162.16-1.572-.249a1.27 1.27 0 0 0-1.794 0L4.412 5.446a1.27 1.27 0 0 0 0 1.794c.41.41.48 1.04.248 1.572a8 8 0 0 0-.105.253c-.212.539-.708.935-1.286.935C2.568 10 2 10.568 2 11.269v1.462C2 13.432 2.568 14 3.269 14c.578 0 1.074.396 1.286.935q.052.128.105.253c.231.531.161 1.162-.248 1.572a1.27 1.27 0 0 0 0 1.794l1.034 1.034a1.27 1.27 0 0 0 1.794 0c.41-.41 1.04-.48 1.572-.249q.125.055.253.106c.539.212.935.708.935 1.286c0 .701.568 1.269 1.269 1.269h1.462c.701 0 1.269-.568 1.269-1.269c0-.578.396-1.074.935-1.287q.128-.05.253-.104c.531-.232 1.162-.161 1.571.248a1.27 1.27 0 0 0 1.795 0l1.034-1.034a1.27 1.27 0 0 0 0-1.794c-.41-.41-.48-1.04-.249-1.572q.055-.125.106-.253c.212-.539.708-.935 1.286-.935c.701 0 1.269-.568 1.269-1.269V11.27c0-.701-.568-1.269-1.269-1.269c-.578 0-1.074-.396-1.287-.935a8 8 0 0 0-.105-.253c-.23-.531-.16-1.162.249-1.572a1.27 1.27 0 0 0 0-1.794l-1.034-1.034a1.27 1.27 0 0 0-1.794 0c-.41.41-1.04.48-1.572.249a8 8 0 0 0-.253-.106C14.396 4.343 14 3.847 14 3.27Z'/%3E%3Cpath d='M16 12a4 4 0 1 1-8 0a4 4 0 0 1 8 0Z'/%3E%3C/g%3E%3C/svg%3E");
      background-color: currentColor;
      -webkit-mask-image: var(--svg);
      mask-image: var(--svg);
      -webkit-mask-repeat: no-repeat;
      mask-repeat: no-repeat;
      -webkit-mask-size: 100% 100%;
      mask-size: 100% 100%;
    }
  </style>
  <script src="<?= base_url() ?>assets/vendor/libs/jquery/jquery.js"></script>
  <script src="<?= base_url() ?>assets/vendor/libs/jquery/jquery.validate.min.js"></script>
  <script src="<?= base_url() ?>assets/vendor/libs/sweetalert2/sweetalert2.all.min.js"></script>
  <script src="<?= base_url() ?>assets/vendor/libs/select2/select2.min.js"></script>
  <script src="<?= base_url() ?>assets/vendor/fonts/fontawesome/fontawesome-iconpicker.min.js"></script>
  <script src="<?= base_url() ?>assets/vendor/libs/datatable/jquery.dataTables.min.js"></script>
  <script src="<?= base_url() ?>assets/vendor/libs/datatable/dataTables.bootstrap5.min.js"></script>
  <!-- Buttons core (WAJIB sebelum html5/print) -->
  <script src="<?= base_url() ?>assets/vendor/libs/datatable/dataTables.buttons.min.js"></script>
  <script src="<?= base_url() ?>assets/vendor/libs/datatable/buttons.bootstrap5.js"></script>

  <!-- Dependencies for export -->
  <script src="<?= base_url() ?>assets/vendor/libs/datatable/jszip.min.js"></script>
  <script src="<?= base_url() ?>assets/vendor/libs/datatable/pdfmake.min.js"></script>
  <script src="<?= base_url() ?>assets/vendor/libs/datatable/vfs_fonts.js"></script>

  <!-- Buttons for export -->
  <script src="<?= base_url() ?>assets/vendor/libs/datatable/buttons.html5.min.js"></script>
  <script src="<?= base_url() ?>assets/vendor/libs/datatable/buttons.print.min.js"></script>
  <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
      <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
        <div class="app-brand demo">
          <a href="<?= base_url('dashboard') ?>" class="app-brand-link">
            <span class="app-brand-text fw-semibold ms-2">Materio</span>
          </a>
        </div>
        <div class="menu-inner-shadow"></div>
        <ul class="menu-inner py-1">
          <!-- Dashboard -->
          <li class="menu-item <?= $this->uri->segment(1) == 'dashboard' ? 'active' : '' ?>">
            <a href="<?= base_url('dashboard') ?>" class="menu-link">
              <i class="menu-icon fa-solid fa-gauge"></i>
              <div>Dashboard</div>
            </a>
          </li>

          <!-- Menu tanpa Station (selevel Dashboard) -->
          <?php foreach ($menu_tanpa_station as $menu): ?>
            <li class="menu-item <?= $this->uri->segment(1) == $menu['link'] ? 'active' : '' ?>">
              <a href="<?= base_url($menu['link']) ?>" class="menu-link">
                <i class="menu-icon <?= $menu['icon_menu'] ?>"></i>
                <div><?= $menu['nama_menu'] ?></div>
              </a>
            </li>
          <?php endforeach; ?>

          <!-- Loop Station -->
          <?php foreach ($menu_tree as $station): ?>
            <?php if (empty($station['nama'])) continue; ?>

            <?php
            $station_open = false;
            foreach ($station['menu'] ?? [] as $menu) {
              if ($this->uri->segment(1) == $menu['link']) {
                $station_open = true;
                break;
              }
            }
            foreach ($station['modul'] ?? [] as $modul) {
              foreach ($modul['menu'] ?? [] as $menu) {
                if ($this->uri->segment(1) == $menu['link']) {
                  $station_open = true;
                  break 2;
                }
              }
            }
            ?>

            <li class="menu-item <?= $station_open ? 'open' : '' ?>">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon <?= $station['icon'] ?>"></i>
                <div><?= $station['nama'] ?></div>
              </a>

              <ul class="menu-sub">
                <!-- Menu langsung di bawah station -->
                <?php foreach ($station['menu'] ?? [] as $menu): ?>
                  <li class="menu-item <?= $this->uri->segment(1) == $menu['link'] ? 'active' : '' ?>">
                    <a href="<?= base_url($menu['link']) ?>" class="menu-link">
                      <i class="menu-icon <?= $menu['icon_menu'] ?>"></i>
                      <div><?= $menu['nama_menu'] ?></div>
                    </a>
                  </li>
                <?php endforeach; ?>

                <!-- Modul di bawah station -->
                <?php foreach ($station['modul'] ?? [] as $modul): ?>
                  <?php
                  $modul_open = false;
                  foreach ($modul['menu'] ?? [] as $menu) {
                    if ($this->uri->segment(1) == $menu['link']) {
                      $modul_open = true;
                      break;
                    }
                  }
                  ?>
                  <li class="menu-item <?= $modul_open ? 'open' : '' ?>">
                    <a href="javascript:void(0);" class="menu-link menu-toggle">
                      <i class="menu-icon <?= $modul['icon'] ?>"></i>
                      <div><?= $modul['nama'] ?></div>
                    </a>
                    <ul class="menu-sub">
                      <?php foreach ($modul['menu'] ?? [] as $menu): ?>
                        <li class="menu-item <?= $this->uri->segment(1) == $menu['link'] ? 'active' : '' ?>">
                          <a href="<?= base_url($menu['link']) ?>" class="menu-link">
                            <i class="menu-icon <?= $menu['icon_menu'] ?>"></i>
                            <div><?= $menu['nama_menu'] ?></div>
                          </a>
                        </li>
                      <?php endforeach; ?>
                    </ul>
                  </li>
                <?php endforeach; ?>
              </ul>
            </li>
          <?php endforeach; ?>
          <li class="menu-item">
            <a href="<?= base_url('welcome/logout') ?>" class="menu-link">
              <i class="menu-icon fa-solid fa-sign-out"></i>
              <div>Logout</div>
            </a>
          </li>
        </ul>


      </aside>


      <div class="layout-page">
        <nav
          class="layout-navbar container-fluid navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme"
          id="layout-navbar">
          <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
            <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
              <i class="icon-base ri ri-menu-line icon-md"></i>
            </a>
          </div>

          <div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse">
            <!-- Search -->
            <div class="navbar-nav align-items-center">
              <div class="nav-item d-flex align-items-center">

              </div>
            </div>
            <!-- /Search -->

            <ul class="navbar-nav flex-row align-items-center ms-md-auto">
              <?php $user = $this->M_user->getWhere(decrypt($this->iduser)); ?>
              <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a
                  class="nav-link dropdown-toggle hide-arrow p-0"
                  href="javascript:void(0);"
                  data-bs-toggle="dropdown">
                  <div class="avatar avatar-online">
                    <img src="<?= base_url($user['img']) ?>" alt="alt" class="rounded-circle" />
                  </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                  <li>
                    <a class="dropdown-item" href="#">
                      <div class="d-flex">
                        <div class="flex-shrink-0 me-3">
                          <div class="avatar avatar-online">
                            <img src="<?= base_url($user['img']) ?>" alt="alt" class="w-px-40 h-auto rounded-circle" />
                          </div>
                        </div>
                        <div class="flex-grow-1">
                          <h6 class="mb-0"><?= decrypt($user['nama_lengkap']) ?></h6>
                          <small class="text-body-secondary"><?= $user['level'] ?></small>
                        </div>
                      </div>
                    </a>
                  </li>
                  <li>
                    <div class="dropdown-divider my-1"></div>
                  </li>
                  <li>
                    <a class="dropdown-item" href="<?= base_url('user/profile') ?>">
                      <i class="icon-base ri ri-user-line icon-md me-3"></i>
                      <span>My Profile</span>
                    </a>
                  </li>
                  <li>
                    <div class="dropdown-divider my-1"></div>
                  </li>
                  <li>
                    <div class="d-grid px-4 pt-2 pb-1">
                      <a class="btn btn-danger d-flex" href="#" onclick="logout()">
                        <small class="align-middle">Logout</small>
                        <i class="ri ri-logout-box-r-line ms-2 ri-xs"></i>
                      </a>
                    </div>
                  </li>
                </ul>
              </li>
            </ul>
          </div>
        </nav>

        <div class="content-wrapper">
          <div class="container-fluid flex-grow-1 container-p-y">