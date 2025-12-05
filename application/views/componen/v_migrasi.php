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
  <link href="<?= base_url() ?>assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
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
    .image-overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-image: url("<?= base_url() ?>assets/login/img/gedung.jpg"); /* Replace with your image path */
      background-size: cover;
      opacity: 0.5; /* Adjust opacity as needed */
    }

    .content {
      position: relative;
      z-index: 1;
      padding: 20px; /* Adjust padding as needed */
      color: white;
    }
  </style>
</head>

<body>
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
      <!-- <div >
       <?php for($i=0; $i<100; $i++){ echo 'aaaaa<br>'; } ?>
      </div> -->
      <div class="page-header min-vh-75">
        <div class="container">
          <div class="row">
            <div class="col-sm-6" style="margin-top: 3%;">
              <div class="d-flex flex-column mx-auto">
                <div class="card card-plain mt-8 shadow" style="background-color: white">
                  <div class="card-header pb-0 text-left bg-transparent">
                    <h3 class="font-weight-bolder text-info text-gradient">PENGKINIAN DAN INTEGRASI AKUN</h3>
                  </div>
                  <div class="card-body">
                    <p class="mb-0" style="font-size: 18px;">Assalamualaikum <b><?= $nama ?></b> </p>
                    <p class="mb-0" style="font-size: 15px;">
                      Sebagai salah satu bentuk integrasi antara <a style="color:#0cb1a9" href="https://siap.bankbsi.co.id/">SIAP</a> dan <a style="color:#0cb1a9" href="https://mis.bankbsi.co.id/"> MIS </a>. 
                      Silahkan perbaharui informasi akun anda, apabila terdapat perbedaan informasi. Setelahnya, pergunakan akun untuk mengakses laman SIAP.
                    </p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class=" d-flex flex-column mx-auto">
                <div class="card card-plain mt-8" style="background-color: white;">
                  <div class="card-body">
                    <form role="form" class="user" method="post" action="<?= base_url() ?>migrasi/post_form" id="myForm">
                      <label>Email BSI</label>
                      <div class="mb-3">
                        <input type="text" class="form-control form-control-user" id="email" aria-describedby="email-addon" name="email" placeholder="Masukan Email/Userid LDAP" value="<?php echo $email ?>" readonly>
                      </div>
                      <label>Cabang MIS</label>
                      <div class="mb-3">
                        <input type="text" class="form-control form-control-user" id="cabangcd" name="cabang_lama" value="<?php echo $branchcd ?>" readonly>
                      </div>
                      <?php if($cdbr == 'ID0010001'): ?>
                        <a>Data <a style="color: red;">Tidak Sesuai</a>, mohon perbaharui data!</a>
                        <div id="cabang_baru_container">
                            <label>Cabang Terbaru</label>
                            <div class="mb-3">
                                <select class="form-select select2" style="width: 100%;" id="cabangnew" name="cabang_baru" aria-label="Default select example">
                                    <option selected>--Harap Pilih--</option>
                                    <?php foreach($listcabang as $cb): ?>
                                        <option value="<?php echo $cb['BRANCH_CD']; ?>"><?php echo $cb['BRANCH_CD'] . ' - ' . $cb['BRANCH_NM']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                      <?php else: ?>
                        <div class="mb-3"  >
                        <label>
                          <input type="checkbox" id="data_tidak_sesuai" name="data_tidak_sesuai"> Data Saya <a style="color: red;">Tidak Sesuai</a>
                        </label>
                      </div>
                      <div id="cabang_baru_container" style="display: none;">
                      <label>Cabang Terbaru</label>
                      <div class="mb-3">
                        <select class="form-select select2" style="width: 100%;" id="cabangnew" name="cabang_baru" aria-label="Default select example">
                        <option selected>--Harap Pilih--</option>
                          <?php 
                          foreach($listcabang as $cb){
                            echo '<option value = "'.$cb['BRANCH_CD'].'">'.$cb['BRANCH_CD'].' - '.$cb['BRANCH_NM'].'</option>'; 
                          }
                          ?>
                        </select>
                      </div>
                      </div>
                      <?php endif; ?>
                      <div class="text-center">
                        <input type="submit" value="Update Data" id="submit-data" name="Submit22" class="btn bg-gradient-info w-100 mt-4 mb-0">
                      </div>
                    </form>
                  </div>
                </div>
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
  <footer class="footer py-5 " style="height: 100;position: relative;width: 100%;bottom: 0;">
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
  <script src="<?= base_url() ?>assets/libs/select2/js/select2.min.js"></script>
  <script src="<?= base_url() ?>assets/sweetalertt.js"></script>
  <script src="<?= base_url() ?>assets/login.js"></script>
  
  <script>
    $("#cabangnew").select2();
    // swal.fire('PERHATIAN!','AKUN MU TERDAFTAR PADA HALAMAN MIS.BANKBSI.CO.ID, SILAHKAN LAKUKAN PENGKINIAN DATA UNTUK MEMBANTU KAMI MELAKUKAN MIGRASI LAMAN SIAP.BANKBSI.CO.ID','warning');
    swal.fire({title: "PERHATIAN",text: "Akun Anda terdaftar pada laman MIS.BANKBSI.CO.ID, silahkan melakukan pengkinian data untuk mengakses laman SIAP.BANKBSI.CO.ID", confirmButtonText:"Saya Mengerti"});

    document.getElementById('myForm').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent the form from submitting by default

    Swal.fire({
        title: 'Perubahan Data',
        text: 'Apakah anda yakin ingin mengubah data?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'No'
    }).then((result) => {
        if (result.isConfirmed) {
            // User clicked 'Yes', proceed with form submission
            const formData = new FormData(this);

            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire("Update Success!", "Your data have been updated!", "success").then(() => {
                        window.location.href = data.redirect_url; // Redirect to the URL from the server
                    });
                } else {
                    Swal.fire("Update Failed", "There was an error updating your data.", "error");
                }
            })
            .catch(error => {
                Swal.fire("Update Failed", "There was an error updating your data.", "error");
            });
        } else {
            // User clicked 'No', reload the page after a slight delay
            Swal.fire("Dibatalkan", "Data anda aman.", "info").then(() => {
                setTimeout(() => {
                    location.reload(); // Reload the page
                }, 500); // 500 milliseconds delay
            });
        }
    });
});




$('#myForm').on('submit', function(e) {
    // Nonaktifkan tombol submit dan ubah teksnya menjadi 'Please Wait...'
    $('#submit-data').text('Please Wait...').prop('disabled', true);
});

$(document).ready(function() {
            // Ketika checkbox berubah
            $('#data_tidak_sesuai').change(function() {
                if ($(this).is(':checked')) {
                    // Tampilkan cabang baru jika dicentang
                    $('#cabang_baru_container').show();
                } else {
                    // Sembunyikan cabang baru jika tidak dicentang
                    $('#cabang_baru_container').hide();
                }
            });
        });

  

  </script>
</body>

</html>