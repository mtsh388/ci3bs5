<!doctype html>

<html
  lang="en"
  class="layout-wide customizer-hide"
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

  <!-- Core CSS -->
  <!-- build:css assets/vendor/css/theme.css -->

  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/libs/node-waves/node-waves.css" />

  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/css/core.css" />
  <link rel="stylesheet" href="<?= base_url() ?>assets/css/demo.css" />
  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/fonts/fontawesome/all.min.css" />

  <!-- Vendors CSS -->

  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/libs/sweetalert2/sweetalert2.min.css" />
  <script src="<?= base_url() ?>assets/vendor/libs/sweetalert2/sweetalert2.all.min.js"></script>

  <!-- endbuild -->

  <!-- Page CSS -->
  <!-- Page -->
  <link rel="stylesheet" href="<?= base_url() ?>assets/vendor/css/pages/page-auth.css" />

  <!-- Helpers -->
  <script src="<?= base_url() ?>assets/vendor/js/helpers.js"></script>
  <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

  <!--? Config: Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file. -->

  <script src="<?= base_url() ?>assets/js/config.js"></script>
</head>

<body>

  <div class="position-relative">
    <div class="authentication-wrapper authentication-basic container-p-y">
      <div class="authentication-inner py-6 mx-4">
        <!-- Login -->
        <div class="card p-sm-7 p-2">
          <!-- Logo -->
          <div class="app-brand justify-content-center mt-5">
            <a href="<?= base_url() ?>" class="app-brand-link gap-3">
              <span class="app-brand-logo demo">
                <i class="fa-solid fa-fire fa-xl
                "></i>
              </span>
              <span class="app-brand-text demo text-heading fw-semibold">Codeigniter 3</span>
            </a>
          </div>
          <!-- /Logo -->

          <div class="card-body mt-1">
            <h4 class="mb-1">Welcome to Codeigniter 3! 👋🏻</h4>
            <p class="mb-5">Please create your account </p>

            <form id="formAuthentication" class="mb-5">
              <div class="form-floating form-floating-outline mb-5 form-control-validation">
                <input
                  type="text"
                  class="form-control"
                  id="nama_lengkap"
                  name="nama_lengkap"
                  placeholder="Enter your Nama Lengkap"
                  autofocus />
                <label for="username">Nama Lengkap</label>
              </div>
              <div class="form-floating form-floating-outline mb-5 form-control-validation">
                <input
                  type="text"
                  class="form-control"
                  id="username"
                  name="username"
                  placeholder="Enter your username"
                  autofocus />
                <label for="username">Username</label>
              </div>
              <div class="form-floating form-floating-outline mb-5 form-control-validation">
                <input type="text" class="form-control" id="email" name="email" placeholder="Enter your email" />
                <label for="email">Email</label>
              </div>
              <div class="mb-5 form-password-toggle form-control-validation">
                <div class="input-group input-group-merge">
                  <div class="form-floating form-floating-outline">
                    <input
                      type="password"
                      id="password"
                      class="form-control"
                      name="password"
                      placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                      aria-describedby="password" />
                    <label for="password">Password</label>
                  </div>
                  <span class="input-group-text cursor-pointer"><i class="icon-base ri ri-eye-off-line icon-20px"></i></span>
                </div>
              </div>

              <div class="mb-5 py-2 form-control-validation">
                <div class="form-check mb-0">
                  <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms" />
                  <label class="form-check-label" for="terms-conditions">
                    I agree to
                    <a href="javascript:void(0);">privacy policy & terms</a>
                  </label>
                </div>
              </div>
              <button class="btn btn-primary d-grid w-100 mb-5">Sign up</button>
            </form>

            <p class="text-center mb-5">
              <span>Already have an account?</span>
              <a href="<?= base_url() ?>">
                <span>Sign in instead</span>
              </a>
            </p>
          </div>
        </div>
        <!-- /Login -->
        <img
          src="<?= base_url() ?>assets/img/illustrations/tree-3.png"
          alt="auth-tree"
          class="authentication-image-object-left d-none d-lg-block" />
        <img
          src="<?= base_url() ?>assets/img/illustrations/auth-basic-mask-light.png"
          class="authentication-image d-none d-lg-block scaleX-n1-rtl"
          height="172"
          alt="triangle-bg" />
        <img
          src="<?= base_url() ?>assets/img/illustrations/tree.png"
          alt="auth-tree"
          class="authentication-image-object-right d-none d-lg-block" />
      </div>
    </div>
  </div>

  <script src="<?= base_url() ?>assets/vendor/libs/jquery/jquery.js"></script>
  <script src="<?= base_url() ?>assets/vendor/libs/jquery/jquery.validate.min.js"></script>

  <script src="<?= base_url() ?>assets/vendor/libs/popper/popper.js"></script>
  <script src="<?= base_url() ?>assets/vendor/js/bootstrap.js"></script>
  <script src="<?= base_url() ?>assets/vendor/libs/node-waves/node-waves.js"></script>

  <script src="<?= base_url() ?>assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

  <script src="<?= base_url() ?>assets/vendor/js/menu.js"></script>

  <script src="<?= base_url() ?>assets/js/main.js"></script>

  <script async="async" defer="defer" src="https://buttons.github.io/buttons.js"></script>


  <script>
    $("#formAuthentication").validate({
      rules: {
        nama_lengkap: {
          required: true
        },
        username: {
          required: true
        },
        password: {
          required: true,
          minlength: 6
        }
      },
      messages: {
        nama_lengkap: {
          required: "Nama Lengkap harus diisi"
        },
        username: {
          required: "Username wajib diisi"
        },
        password: {
          required: "Password wajib diisi",
          minlength: "Password minimal 6 karakter"
        }
      },
      errorClass: "is-invalid",
      validClass: "is-valid",
      highlight: function(element) {
        $(element).addClass("is-invalid").removeClass("is-valid");
      },
      unhighlight: function(element) {
        $(element).removeClass("is-invalid").addClass("is-valid");
      },

      submitHandler: function(form) {
        // Tampilkan loading SweetAlert2
        Swal.fire({
          title: "Memproses...",
          text: "Harap tunggu",
          allowOutsideClick: false,
          didOpen: () => {
            Swal.showLoading();
          }
        });

        // Kirim data via AJAX
        $.ajax({
          url: "<?= base_url('welcome/save_data') ?>", // ganti dengan URL backend login
          type: "POST",
          data: $(form).serialize(),
          dataType: "json",
          success: function(response) {
            Swal.close();
            if (response.msg === "OK") {
              Swal.fire({
                icon: "success",
                title: "Create account success",
                text: "",
                timer: 2000,
              }).then(() => {
                location.href = '<?= base_url() ?>'; // redirect jika login sukses
              });
            } else {
              Swal.fire({
                icon: "error",
                title: "Create account failed",
                text: response.msg
              });
            }
          },
          error: function() {
            Swal.close();
            Swal.fire({
              icon: "error",
              title: "Terjadi Kesalahan",
              text: "Tidak dapat terhubung ke server!"
            });
          }
        });
        return false; // cegah submit normal
      }
    });
  </script>

</body>

</html>