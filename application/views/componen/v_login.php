<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Aplikasi">

  <title>SIAP</title>

  <link type="image/x-icon" href="<?= base_url() ?>assets/images/bsi-ico.png" rel="shortcut icon">
  <!-- Fonts and icons -->
  <link href="<?= base_url() ?>assets/login/css/font-google.css" rel="stylesheet" />

  <!-- Nucleo Icons -->
  <link href="<?= base_url() ?>assets/login/css/nucleo-icons.css" rel="stylesheet" />
  <link href="<?= base_url() ?>assets/login/css/nucleo-svg.css" rel="stylesheet" />
  <link href="<?= base_url() ?>assets/sweetalert.css" rel="stylesheet" />
  <!-- Main Styling -->
  <link href="<?= base_url() ?>assets/login/css/soft-ui-dashboard.css?v=1.0.4" rel="stylesheet" />

  <style>
    .navbar-expand-lg .navbar-toggler {
      display: none;
    }
  </style>
</head>

<body class="">
  <div class="container position-sticky z-index-sticky top-0">
    <div class="row">
      <div class="col-12">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg blur blur-rounded top-0 z-index-3 shadow position-absolute my-3 py-2 start-0 end-0 mx-4">
          <div class="container-fluid pe-0">
            <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3 " target="#">
              <img src="<?= base_url() ?>assets/images/asiap.png" height="43" alt="main_logo">
            </a>
            <button class="navbar-toggler shadow-none ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon mt-2">
                <span class="navbar-toggler-bar bar1"></span>
                <span class="navbar-toggler-bar bar2"></span>
                <span class="navbar-toggler-bar bar3"></span>
              </span>
            </button>
            <div class="collapse navbar-collapse" id="navigation">
              <ul class="navbar-nav mx-auto ms-xl-auto me-xl-7">

              </ul>

              <ul class="navbar-nav d-lg-block d-none">
                <li class="nav-item">
                  <a class="navbar-brand font-weight-bolder ms-lg-0 ms-3 " target="#">
                    <img src="<?= base_url() ?>assets/login/img/bsi-logo-panjang.png" height="50" alt="main_logo">
                  </a>
                </li>
              </ul>
            </div>
          </div>
        </nav>
        <!-- End Navbar -->
      </div>
    </div>
  </div>
  <main class="main-content  mt-0">
    <section>
      <div class="page-header min-vh-75">
        <div class="container">
          <div class="row">
            <div class="col-xl-4 col-lg-5 col-md-6 d-flex flex-column mx-auto">
              <div class="card card-plain mt-8">
                <div class="card-header pb-0 text-left bg-transparent">
                  <h3 class="font-weight-bolder text-info text-gradient">Assalamualaikum</h3>
                  <p class="mb-0" style="font-size: 14px;">Enter your Email and password to sign in</p>
                </div>
                <div class="card-body">

                  <form role="form" class="user" method="post" action="<?= base_url() ?>auth/index">
                    <label>Email BSI</label>
                    <div class="mb-3">
                      <input type="text" class="form-control form-control-user" id="email" aria-describedby="email-addon" name="email" placeholder="Masukan Email/Userid LDAP" value="">
                    </div>
                    <label>Password</label>
                    <div class="mb-3">

                      <input type="password" class="form-control form-control-user" id="txtPassword" name="txtPassword" placeholder="Masukan Password" aria-describedby="password-addon">
                    </div>

                    <div class="text-center">
                      <button type="button" name="Submit22" id="btn-login" class="btn bg-gradient-info w-100 mt-4 mb-0">Sign in</button>
                    </div>
                  </form>
                </div>

              </div>
            </div>
            <div class="col-md-6">
              <div class="oblique position-absolute top-0 h-100 d-md-block d-none me-n8">
                <div class="oblique-image bg-cover position-absolute fixed-top ms-auto h-100 z-index-0 ms-n6" style="background-image:url('<?= base_url() ?>assets/login/img/gedung.jpg')"></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
  <!-- -------- START FOOTER 3 w/ COMPANY DESCRIPTION WITH LINKS & SOCIAL ICONS & COPYRIGHT ------- -->
  </br>
  <!-- <footer class="footer py-5" style="background: repeating-linear-gradient(125deg, #1ba49d, #0cbfb9 2px, #1ba49d 2px, #1ba49d 10px); height: 100;position: absolute;width: 100%;bottom: 0; border-bottom: 5px solid #f9ad3c;"> -->
  <footer class="footer py-5 " style="height: 100;position: absolute;width: 100%;bottom: 0; border-bottom: 5px solid #f9ad3c;">

    <div class="container">
      <div class="row">
        <div class="col-8 mx-auto text-center mt-1">
          <p class="mb-0 text-secondary" style="font-size: 14px;">
            Information & Analytics Management |
            Copyright ©
            <script>
              document.write(new Date().getFullYear());
            </script>
            PT Bank Syariah Indonesia Tbk.
          </p>
        </div>
      </div>
    </div>
  </footer>
  <!-- -------- END FOOTER 3 w/ COMPANY DESCRIPTION WITH LINKS & SOCIAL ICONS & COPYRIGHT ------- -->
  <!--   Core JS Files   -->
  <script src="<?= base_url() ?>assets/login/vendor/jquery/jquery.min.js"></script>
  <script src="<?= base_url() ?>assets/login/js/core/popper.min.js"></script>
  <script src="<?= base_url() ?>assets/login/js/core/bootstrap.min.js"></script>
  <script src="<?= base_url() ?>assets/sweetalertt.js"></script>
  <script src="<?= base_url() ?>assets/login.js"></script>

</body>

</html>