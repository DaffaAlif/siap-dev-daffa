<!doctype html>
<html lang="en"> <?php $this->load->view('componen/v_head') ?>
<link href="<?= base_url() ?>assets/css/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css" />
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
                    <li class="breadcrumb-item">DPK</li>
                    <li class="breadcrumb-item active">Profil DPK</li>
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
                            <label for="example-date-input" class="col-sm-3 col-form-label">Periode</label>
                            <div class="col-sm-8">
                              <input class="form-control" id="awal" readonly placeholder="yyyy-mm-dd" required>
                            </div>
                          </div>
                          <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Region</label>
                            <div class="col-sm-8">
                              <select class="form-select select2" id="region" onChange="return cekarea()" aria-label="Default select example">
                                <?php if($this->session->userdata("user_type")=='KP') { ?>
                                  <option selected="">--Harap Pilih--</option>
								                  <option value="all">ALL</option>
								                <?php } ?>
                                <?php foreach ($region->result() as $ro) { ?>
                                  <option value="<?= $ro->REGION_CD ?>"><?= $ro->REGION_NM ?></option>
                                <?php } ?>
                              </select>
                            </div>
                          </div>
                          <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Area</label>
                            <div class="col-sm-8">
                              <select class="form-select select2" id="area" onchange="return cekCabang()" aria-label="Default select example" required>
                                <option selected="">--Harap Pilih--</option>
                              </select>
                            </div>
                          </div>
                          <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Cabang</label>
                            <div class="col-sm-8">
                              <select class="form-select select2" id="cabang" aria-label="Default select example" required>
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
      var usertype = '<?=$this->session->userdata("user_type")?>';

      if(usertype != 'KP'){
         cekarea();
         cekCabang();
      }
      $("#region").select2();
      $("#area").select2();
      $("#cabang").select2();
      $("#hasil").css("display", "none");
      $('#awal').datepicker({
        format: "yyyy-mm-dd",
        todayBtn: "linked",
        forceParse: false,
        autoclose: true,
        todayHighlight: true
      });
      $('#btn-cari').click(function() {
        var Awal = $('#awal').val();
        var cabang = $('#cabang').val();
        var region = $('#region').val();
        var area = $('#area').val();
        var token = '<?= $_GET['token'] ?>';
        var usertype = '<?= $this->session->userdata("user_type") ?>';
        var next = "?token=" + token + "&type=list";


        if (Awal == '' || Awal == null) {
          alert('Harap isi bagian kosong!');
        } else if (cabang == '' || region == null) {
          alert('Harap isi bagian kosong!');
        } else if (area == '' || area == null) {
          alert('Harap isi bagian kosong!');
        } else {
          proses(next, Awal, cabang, region, area, usertype);
          $('#collapseOne').attr("class", "collapse");
          $('#AcollapseOne').attr("class", "text-dark collapsed");
          $('#AcollapseOne').attr("aria-expanded", "true");
          $("#hasil").css("display", "block");


        }

      });

      function cekarea() {
        var area = $('#region').val();
        var usertype = '<?= $this->session->userdata("user_type") ?>';

        // var usertype = $('#usertype').val();
        $('#Iregion').val(area);
        let dropdown = $('#area');
          if (usertype == 'KP') {
            dropdown.attr("disabled", "disabled");
          }
        if (area == 'all') {
          $('#area').attr("disabled", "true");
          $('#cabang').attr("disabled", "true");
          $('#cabang').append($('<option selected="true"></option>').attr('value', 'all').text('ALL'));
          $('#area').append($('<option selected="true"></option>').attr('value', 'all').text('ALL'));
        } else {
          // $('#cabang').attr("disabled", "true");
          $('#cabang').text("value", "");
          dropdown.empty();
          
          if (usertype == 'KP') {
            dropdown.append('<option value="" selected="true">--Harap Pilih--</option>');
            dropdown.append($('<option></option>').attr('value', 'all').text('ALL'));
          }else if(usertype == 'REGION'){
            dropdown.append('<option value="" selected="true">--Harap Pilih--</option>');
            dropdown.append($('<option></option>').attr('value', 'all').text('ALL'));
            $('#region').attr("disabled", "true");
          }else if(usertype == 'AREA'){
            $('#region').attr("disabled", "true");
            $('#area').attr("disabled", "true");
          }else if(usertype == 'CABANG'){
            $('#region').attr("disabled", "true");
            $('#area').attr("disabled", "true");
            $('#cabang').attr("disabled", "true");
          } 
          dropdown.prop('selectedIndex', 0);
          const url = "../lookup_branch?getRegion=" + area;
          $.getJSON(url, function(data) {
            $.each(data, function(key, entry) {
              dropdown.append($('<option></option>').attr('value', entry.AREA).text(entry.AREA + ' - ' + entry.BRANCH_NM));
            })
              if (usertype == 'KP') {
                dropdown.removeAttr('disabled');
              }
          });
        }
      }

      function cekCabang() {
        var area = $('#area').val();
        var region = $('#region').val();
        var usertype = '<?= $this->session->userdata("user_type") ?>';
        $('#Iarea').val(area);
        let dropdown = $('#cabang');
        if (usertype == 'KP' || usertype == 'CABANG') {
          dropdown.attr("disabled", "disabled");
        }
        dropdown.empty();
        if (usertype != 'CABANG') {
            // $('#area').attr("disabled", "true");
          dropdown.append('<option value="" selected="true">--Harap Pilih--</option>');
          dropdown.append($('<option></option>').attr('value', 'all').text('ALL'));
        }
        dropdown.prop('selectedIndex', 0);
        const url = "../lookup_branch?getCabang=" + area + "&region_cd=" + region;
        $.getJSON(url, function(data) {
          $.each(data, function(key, entry) {
            dropdown.append($('<option></option>').attr('value', entry.BRANCH_CD).text(entry.BRANCH_CD + ' - ' + entry.BRANCH_NM));
          })
            if (usertype == 'KP') {
              dropdown.removeAttr('disabled');
            }
        });
      }

      function proses(next, Awal, cabang, region, area, usertype) {
        var url = './proses_list_dpk' + next+"&id="+"<?=$_GET['id']?>";

        $.ajax({
          async: true,
          url: url,
          dataType: 'json',
          type: "POST",
          data: {
            "period": Awal,
            "token": '<?=$_GET['token']?>',
            "cabang": cabang,
            "area": area,
            "region": region
          },
          beforeSend: function(output) {
            $('#output').html('<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin:auto;background:#fff;display:block;" width="120px" height="120px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid"> <g transform="translate(25 50)"> <circle cx="0" cy="0" r="8" fill="#13aba4"> <animateTransform attributeName="transform" type="scale" begin="-0.2544529262086514s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(50 50)"><circle cx="0" cy="0" r="8" fill="#45b586"> <animateTransform attributeName="transform" type="scale" begin="-0.1272264631043257s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(75 50)"><circle cx="0" cy="0" r="8" fill="#f9ad3c"> <animateTransform attributeName="transform" type="scale" begin="0s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g></svg>');
            $('#btn-cari').attr("disabled", "true");
            $('#area').attr("disabled", "true");
            $('#cabang').attr("disabled", "true");
            $('#region').attr("disabled", "true");
          },
          success: function(output) {
            let text = next;
            let posisi = text.search("download");
            let type = text.substring(posisi);
            $('#btn-cari').removeAttr('disabled');

            if (region == 'all') {
              $('#region').removeAttr('disabled');
            } else {
              if(usertype == 'REGION'){
                $('#area').removeAttr('disabled');
                $('#cabang').removeAttr('disabled');
              }else if (usertype == 'AREA') {
                $('#cabang').removeAttr('disabled');
              }else if(usertype == 'KP'){
                $('#area').removeAttr('disabled');
                $('#cabang').removeAttr('disabled');
                $('#region').removeAttr('disabled');
              }
              // else{
              //   $('#area').removeAttr('disabled');
              //   $('#cabang').removeAttr('disabled');
              //   $('#region').removeAttr('disabled');
              // }
              
            }
            if (type == 'download') {
              var $a = $("<a>");
              $a.attr("href", output.file);
              $("body").append($a);
              $a.attr("download", output.file_name);
              $a[0].click();
              $a.remove();
              $('#output').html('<i class="fas fa-check-circle" style="color: green; font-size: 18px; "></i> File Berhasil Di Download');
            } else {
              $('#output').html(output.output);
            }
            $('#dataTable').DataTable({
              "scrollX": true
            });
          },
          error: function(output) {
            alert('Gagal Silahkan Coba Lagi!');
            $('#output').html("");
            $('#btn-cari').removeAttr('disabled');
                if (region == 'all') {
              $('#region').removeAttr('disabled');
            } else {
              if(usertype == 'REGION'){
                $('#area').removeAttr('disabled');
                $('#cabang').removeAttr('disabled');
              }else if (usertype == 'AREA') {
                $('#cabang').removeAttr('disabled');
              }else if(usertype == 'KP'){
                $('#area').removeAttr('disabled');
                $('#cabang').removeAttr('disabled');
                $('#region').removeAttr('disabled');
              }
              // else{
              //   $('#area').removeAttr('disabled');
              //   $('#cabang').removeAttr('disabled');
              //   $('#region').removeAttr('disabled');
              // }
              
            }
          }
        });
      }
    </script>
</body>

</html>