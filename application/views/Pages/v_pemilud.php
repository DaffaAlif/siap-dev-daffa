<!doctype html>
<html lang="en"> <?php $this->load->view('componen/v_head') ?>
<link href="<?= base_url() ?>assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="<?= base_url() ?>assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
<link href="<?= base_url() ?>assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<style>
  .dataTables_length {
    display: none;
  }

  .dtHorizontalVerticalExampleWrapper {
    max-width: 600px;
    margin: 0 auto;
  }

  #dtHorizontalVerticalExample th,
  td {
    white-space: nowrap;
  }

  table.dataTable thead .sorting:after,
  table.dataTable thead .sorting:before,
  table.dataTable thead .sorting_asc:after,
  table.dataTable thead .sorting_asc:before,
  table.dataTable thead .sorting_asc_disabled:after,
  table.dataTable thead .sorting_asc_disabled:before,
  table.dataTable thead .sorting_desc:after,
  table.dataTable thead .sorting_desc:before,
  table.dataTable thead .sorting_desc_disabled:after,
  table.dataTable thead .sorting_desc_disabled:before {
    bottom: .5em;
  }
</style>
<style type=text/css>
	.num{mso-number-format:General;}
	.text{mso-number-format:\@;}
</style>
<body>
  <div id="layout-wrapper"> <?php $this->load->view('componen/v_header') ?> <?php $this->load->view('componen/v_menu') ?><div class="main-content">
      <div class="page-content">
        <div class="page-title-box" style="background-color:#1ca49d;border-bottom: 5px solid rgb(251, 181, 78);">
          <div class="container-fluid">
            <div class="row align-items-center">
              <div class="col-sm-6">
                <div class="page-title">
                  <!-- <h4>PROFIL DPK</h4> -->

                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">AMG</li>
                    <li class="breadcrumb-item active">Pemilu D</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- <div class="page-title-box" style="background-color:#f9ad3c;padding: 4px 15px;margin-top: -2%;"></div> -->
        <div class="container-fluid">
          <div class="page-content-wrapper">
            <div class="row">
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-body">

                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button bg-light text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                          <i class="mdi mdi-text-search"></i> &nbsp; Pencarian Data
                        </button>
                      </h2>
                      <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-bs-parent="#accordion" style="margin-top: 0%;margin-bottom: 0%;">

                        <div class="accordion-body">
                          <div class="row mb-3">
                            <label for="example-date-input" class="col-sm-3 col-form-label">Periode akhir bulan</label>
                            <div class="col-sm-8">
                              <input class="form-control" id="awal" readonly placeholder="yyyy-mm-dd" required>
                            </div>
                          </div>
                          <div class="row mb-3">
                            <label class="col-sm-3 col-form-label"></label>
                            <div class="col-sm-8">
                              <button class="btn btn-warning" id="btn-cari" type="button"><i class="fas fa-search"></i> Cari</button>
                            </div>
                          </div>

                        </div>

                      </div>
                    </div>

                    <!-- <div id="accordion" class="accordion-item">
                      <div class="card mb-1 shadow-none">
                        <a href="#collapseOne" id="AcollapseOne" class="text-dark" data-bs-toggle="collapse" aria-expanded="true" aria-controls="collapseOne">
                          <div class="page-title-box-accor card-header" id="headingOne" style="padding: 15px 15px;margin-top: 0%;">
                            <h6 class="m-0" style="color: #fff;"> <i class="fas fa-search"></i> &nbsp; Pencarian Data <i class="mdi mdi-minus float-end accor-plus-icon"></i></h6>
                          </div>
                        </a>

                        <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-bs-parent="#accordion" style="margin-top: 0%;margin-bottom: 0%;">

                          <div>
                            <div class="row mb-3">
                              <label for="example-date-input" class="col-sm-3 col-form-label">Periode</label>
                              <div class="col-sm-8">
                                <input class="form-control" id="awal" readonly placeholder="yyyy-mm-dd">
                              </div>
                            </div>
                            <div class="row mb-3">
                              <label class="col-sm-3 col-form-label">Region</label>
                              <div class="col-sm-8">
                                <select class="form-select select2" id="region" onchange="return cekarea()" aria-label="Default select example">
                                  <option selected="">--Harap Pilih--</option>
                                  <?php foreach ($region->result() as $ro) { ?>
                                    <option value="<?= $ro->region_cd ?>"><?= $ro->region_nm ?></option>
                                  <?php } ?>
                                </select>
                              </div>
                            </div>
                            <div class="row mb-3">
                              <label class="col-sm-3 col-form-label">area</label>
                              <div class="col-sm-8">
                                <select class="form-select select2" id="area" onchange="return cekCabang()" onchange="return cekarea()" aria-label="Default select example">
                                  <option selected="">--Harap Pilih--</option>
                                </select>
                              </div>
                            </div>
                            <div class="row mb-3">
                              <label class="col-sm-3 col-form-label">Cabang</label>
                              <div class="col-sm-8">
                                <select class="form-select select2" id="cabang" aria-label="Default select example">
                                  <option selected="">--Harap Pilih--</option>
                                </select>
                              </div>
                            </div>
                            <div class="row mb-3">
                              <label class="col-sm-3 col-form-label"></label>
                              <div class="col-sm-8">
                                <button class="btn btn-warning" id="btn-cari" type="button"><i class="fas fa-search"></i> Cari</button>
                              </div>
                            </div>

                          </div>

                        </div>
                      </div>
                    </div> -->

                  </div>
                </div>
              </div>
            </div>
            <div class="row" id="hasil">
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-body">
                    <div>
                      <div id="output"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div> <?php $this->load->view('componen/foother') ?>
    </div> <?php $this->load->view('componen/v_script') ?>
    <script src="<?= base_url() ?>assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
    <script src="<?= base_url() ?>assets/libs/select2/js/select2.min.js"></script>
    <script src="<?= base_url() ?>assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="<?= base_url() ?>assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?= base_url() ?>assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?= base_url() ?>assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
    <script>
       $("#hasil").css("display", "none");
	  $("#hasil2").css("display", "none");
      $('#awal').datepicker({
        format: "yyyy-mm-dd",
        todayBtn: "linked",
        showButtonPanel: true,
        forceParse: false,
        autoclose: true,
        todayHighlight: true,
        changeMonth: true,
        changeYear: true
      });
      $('#btn-cari').click(function() {
        var Awal = $('#awal').val();
        //var cif = $('#nocif').val();
        var token = '<?= $_GET['token'] ?>';
        var next = "?token=" + token + "&type=list";


        if (Awal == '' || Awal == null) {
          alert('Harap isi bagian kosong!');
        } 
		//else if (cif == '' || cif == null) {
          //alert('Harap isi bagian kosong!');
        //} 
		else {
          proses(next, Awal);
          $('#collapseOne').attr("class", "collapse");
          $('#AcollapseOne').attr("class", "text-dark collapsed");
          $('#AcollapseOne').attr("aria-expanded", "true");
          $("#hasil").css("display", "block");
		  $("#hasil2").css("display", "block");
        }

      });

      function proses(next, Awal) {
        var url = './proses_list_pemilud' + next+"&id="+"<?=$_GET['id']?>";

        $.ajax({
          async: true,
          url: url,
          dataType: 'json',
          type: "POST",
          data: {
            "period": Awal,
            "token": '<?=$_GET['token']?>',
            //"cif": cif
          },
          beforeSend: function(output) {
            $('#output').html('<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin:auto;background:#fff;display:block;" width="120px" height="120px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid"> <g transform="translate(25 50)"> <circle cx="0" cy="0" r="8" fill="#13aba4"> <animateTransform attributeName="transform" type="scale" begin="-0.2544529262086514s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(50 50)"><circle cx="0" cy="0" r="8" fill="#45b586"> <animateTransform attributeName="transform" type="scale" begin="-0.1272264631043257s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(75 50)"><circle cx="0" cy="0" r="8" fill="#f9ad3c"> <animateTransform attributeName="transform" type="scale" begin="0s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g></svg>');
			$('#output2').html('<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin:auto;background:#fff;display:block;" width="120px" height="120px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid"> <g transform="translate(25 50)"> <circle cx="0" cy="0" r="8" fill="#13aba4"> <animateTransform attributeName="transform" type="scale" begin="-0.2544529262086514s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(50 50)"><circle cx="0" cy="0" r="8" fill="#45b586"> <animateTransform attributeName="transform" type="scale" begin="-0.1272264631043257s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(75 50)"><circle cx="0" cy="0" r="8" fill="#f9ad3c"> <animateTransform attributeName="transform" type="scale" begin="0s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g></svg>');
            $('#btn-cari').attr("disabled", "true");

          },
          success: function(output) {
			let text = next;
            let posisi = text.search("download");
            let type = text.substring(posisi);
            $('#btn-cari').removeAttr('disabled');

            if (type == 'download') {
              var $a = $("<a>");
              $a.attr("href", output.file);
              $("body").append($a);
              $a.attr("download", output.file_name);
              $a[0].click();
              $a.remove();
              $('#output').html('<i class="fas fa-check-circle" style="color: green; font-size: 18px; "></i> File Berhasil Di Download');
			  $('#output2').html("");
            } else {
              $('#output').html(output.output);
			  $('#output2').html(output.output2);
            }
            $('#dataTable').DataTable({
              "scrollX": true 
            });
          },
          error: function(output) {
            alert('Gagal Silahkan Coba Lagi!');
            $('#output').html("");
			$('#output2').html("");
            $('#btn-cari').removeAttr('disabled');
                
          }
        });
      }
    </script>
</body>

</html>