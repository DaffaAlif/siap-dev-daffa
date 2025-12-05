<!doctype html>
<html lang="en">
<?php $this->load->view('componen/v_head') ?>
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
/*td.active {
    color: #1ca49d;
    background-color: #1ca49d;
    border-color: #1ca49d;
    text-shadow: unset;
}*/

/*.datepicker table tr td.today, td.today:hover {
  background-color: #1ca49d !important;
  background-image: #1ca49d !important;
  background-repeat: repeat-x;
  border-color: #1ca49d !important;
  color: #1ca49d !important;
}*/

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
  .bootstrap-datetimepicker-widget table td.active, .bootstrap-datetimepicker-widget table td.active:hover{
    background-color: #337ab7; 
    color:#fff;
}
</style>
<body>
<div id="layout-wrapper"> <?php $this->load->view('componen/v_header') ?> <?php $this->load->view('componen/v_menu') ?>
	<div class="main-content">
      <div class="page-content">
        <div class="page-title-box" style="background-color:#1ca49d;border-bottom: 5px solid rgb(251, 181, 78);">
          <div class="container-fluid">
            <div class="row align-items-center">
              <div class="col-sm-6">
                <div class="page-title">
				  <ol class="breadcrumb m-0">
					<li class="breadcrumb-item">AMG</li>
                    <li class="breadcrumb-item active">Law Data Agency</li>
                  </ol> 
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="container-fluid margin-atas">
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
                              <input class="form-control" id="awal" name="period" placeholder="yyyy-mm-dd" required>
                            </div>
                          </div>
                          
                           <div class="row mb-3">
                            <label class="col-sm-3 col-form-label">Nomor CIF</label>
                            <div class="col-sm-8">
                              <input class="form-control" type="text" name="nocif" id="nocif">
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
			      <div class="row" id="hasil2">
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-body">
                    <div>
                      <div id="output2"></div>
                    </div>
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
	<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.6/jquery.min.js" type="text/javascript"></script>
	<script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8/jquery-ui.min.js" type="text/javascript"></script>
	<link href="https://ajax.googleapis.com/ajax/libs/jqueryui/1.8/themes/base/jquery-ui.css" rel="Stylesheet" type="text/css" /> 
	<script type="text/javascript"> -->
	<script src="<?= base_url() ?>assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="<?= base_url() ?>assets/libs/select2/js/select2.min.js"></script>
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
        changeYear: true,
      });
      $('#btn-cari').click(function() {
        var Awal = $('#awal').val();
        var cif = $('#nocif').val();
        var token = '<?= $_GET['token'] ?>';
        var next = "?token=" + token + "&type=list";

        if (Awal == '' || Awal == null) {
          alert('Harap isi bagian kosong!');
        } else if (cif == '' || cif == null) {
          alert('Harap isi bagian kosong!');
        } else {
          proses(next, Awal, cif);
          $('#collapseOne').attr("class", "collapse");
          $('#AcollapseOne').attr("class", "text-dark collapsed");
          $('#AcollapseOne').attr("aria-expanded", "true");
          $("#hasil").css("display", "block");
		      $("#hasil2").css("display", "block");
        }

      });
      function downloadPDF(next,Awal,cif) {
          var url = './cek_pdf' + next+"&id="+"<?=$_GET['id']?>"+'&cif='+cif+'&period='+Awal;
        $.ajax({
          async: true,
          url: url+'&attacment=1',
          dataType: 'json',
          type: "POST",
          data: {
            "period": Awal,
            "token": '<?=$_GET['token']?>',
            "cif": cif
          },
          beforeSend: function(output) {
            $('#output').html('<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin:auto;background:#fff;display:block;" width="120px" height="120px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid"> <g transform="translate(25 50)"> <circle cx="0" cy="0" r="8" fill="#13aba4"> <animateTransform attributeName="transform" type="scale" begin="-0.2544529262086514s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(50 50)"><circle cx="0" cy="0" r="8" fill="#45b586"> <animateTransform attributeName="transform" type="scale" begin="-0.1272264631043257s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(75 50)"><circle cx="0" cy="0" r="8" fill="#f9ad3c"> <animateTransform attributeName="transform" type="scale" begin="0s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g></svg>');
          },
          success: function(output) {
            window.open(url+'&attacment=0');
             $('#output').html('<i class="fas fa-check-circle" style="color: green; font-size: 18px; "></i> File Berhasil Di Download');
          },
          error: function(output) {
            alert('Gagal Silahkan Coba Lagi!');
                
          }
        });
      }
      function base64Encode(str) {
        var CHARS = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/";
        var out = "", i = 0, len = str.length, c1, c2, c3;
        while (i < len) {
          c1 = str.charCodeAt(i++) & 0xff;
          if (i == len) {
            out += CHARS.charAt(c1 >> 2);
            out += CHARS.charAt((c1 & 0x3) << 4);
            out += "==";
            break;
          }
          c2 = str.charCodeAt(i++);
          if (i == len) {
            out += CHARS.charAt(c1 >> 2);
            out += CHARS.charAt(((c1 & 0x3)<< 4) | ((c2 & 0xF0) >> 4));
            out += CHARS.charAt((c2 & 0xF) << 2);
            out += "=";
            break;
          }
          c3 = str.charCodeAt(i++);
          out += CHARS.charAt(c1 >> 2);
          out += CHARS.charAt(((c1 & 0x3) << 4) | ((c2 & 0xF0) >> 4));
          out += CHARS.charAt(((c2 & 0xF) << 2) | ((c3 & 0xC0) >> 6));
          out += CHARS.charAt(c3 & 0x3F);
        }
        return out;
      }

      function getBinary(file){
        var xhr = new XMLHttpRequest();
        xhr.open("GET", file, false);
        xhr.overrideMimeType("text/plain; charset=x-user-defined");
        xhr.send(null);
        return xhr.responseText;
      }

      function proses(next, Awal, cif) {
        var url = './priksa' + next+"&id="+"<?=$_GET['id']?>";
        $.ajax({
          async: true,
          url: url,
          dataType: 'json',
          type: "POST",
          data: {
            "period": Awal,
            "token": '<?=$_GET['token']?>',
            "cif": cif
          },
          beforeSend: function(output) {
            $('#output').html('<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin:auto;background:#fff;display:block;" width="120px" height="120px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid"> <g transform="translate(25 50)"> <circle cx="0" cy="0" r="8" fill="#13aba4"> <animateTransform attributeName="transform" type="scale" begin="-0.2544529262086514s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(50 50)"><circle cx="0" cy="0" r="8" fill="#45b586"> <animateTransform attributeName="transform" type="scale" begin="-0.1272264631043257s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(75 50)"><circle cx="0" cy="0" r="8" fill="#f9ad3c"> <animateTransform attributeName="transform" type="scale" begin="0s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g></svg>');
			      $('#output2').html('<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin:auto;background:#fff;display:block;" width="120px" height="120px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid"> <g transform="translate(25 50)"> <circle cx="0" cy="0" r="8" fill="#13aba4"> <animateTransform attributeName="transform" type="scale" begin="-0.2544529262086514s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(50 50)"><circle cx="0" cy="0" r="8" fill="#45b586"> <animateTransform attributeName="transform" type="scale" begin="-0.1272264631043257s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(75 50)"><circle cx="0" cy="0" r="8" fill="#f9ad3c"> <animateTransform attributeName="transform" type="scale" begin="0s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g></svg>');
            $('#btn-cari').attr("disabled", "true");

          },
          success: function(output) {
            let text = next;
            let posisi = text.search("download");
            let type = text.search("download"); // mencari string download lebih dari -1
            let files = text.search("file"); // mencari string file yang lebih dari -1
            let file = text.substring(files);
            $('#btn-cari').removeAttr('disabled');
            // alert(type);
            if (type > 1) { 
                var $a = $("<a>");
                $a.attr("href", output.file);
                $("body").append($a);
                $a.attr("download", output.file_name);
                $a[0].click();
                $a.remove();
                $('#output').html('<i class="fas fa-check-circle" style="color: green; font-size: 18px; "></i> File Berhasil Di Download');
                $("#hasil2").css("display", "none");
            } else {
                $('#output').html(output.output);
                // $('#output2').html(output.output2);
                $.ajax({
                  url: url,
                  success: function(data) {
                      $('#output2').html(output.output2);
                }
                });
            }
                $('#dataTable').DataTable({
                        "scrollX": true 
                });
                $('#dataTable2').DataTable({
                        "scrollX": true 
                });
                
              },
            error: function(output) {
              alert('Gagal Silahkan Coba Lagi.');
              $('#output').html("");
              $('#output2').html("");
              $('#btn-cari').removeAttr('disabled');
                
          }
        });
      }
    </script>
</body>
</html>