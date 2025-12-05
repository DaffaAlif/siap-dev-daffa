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

                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">TIG</li>
                    <li class="breadcrumb-item active">Upload Pagu Region</li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="container-fluid">
          <div class="page-content-wrapper">
            <div class="row">
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-body">

                    <div class="accordion-item">
                      <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button bg-light text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                          <i class="mdi mdi-checkbox-marked-outline"></i> &nbsp; Upload Data Pagu Kas Region
                        </button>
                      </h2>
                      <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-bs-parent="#accordion" style="margin-top: 0%;margin-bottom: 0%;">
                      <br>
                      <form id="theForm" method="POST" action="<?= site_url()."UploadPaguReg/do_upload?".$_SERVER['QUERY_STRING'] ?>" enctype="multipart/form-data">
                        <div class="accordion-body">
                          <div class="row mb-3">
                            <p>Kolom CCY diisi 'IDR' jika pagu kas dalam Rupiah: diisi 'VLS' jika pagu kas dalam Valas</p>
                          </div>
                          <div class="row mb-3">
                          <label class="col-sm-3 col-form-label">Upload File (.xslx):</label>
                            <div class="col-sm-8">
                              <input type="file" name="filepagu" id="filepagu" size="20" />
                              <input type="hidden" name="token" id="token" value="<?=$_GET['token']?>">
                              <input type="hidden" name="redirect_url" value="<?= site_url()."UploadPaguReg/list?".$_SERVER['QUERY_STRING'] ?>">
                              <button class="btn btn-primary" name="button-submit" type="submit"><i class="fas fa-upload"></i> Submit</button>
                            </div>
                          </div>
                          <br>
                          <div class="row mb-3">
                            <div class="col-sm-8">
                                <p>Download template excel disini: <a href="<?= site_url()."UploadPaguReg/download_template?".$_SERVER['QUERY_STRING'] ?>" class="btn btn-primary" id="btn-temp"><i class="fas fa-download"></i> Download</a> </p>
                            </div>
                          </div>
                        </div>
                      </div>
                      </form>
                    </div>

                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-body">
                    <h4 style="margin-bottom: 5px; text-align:left; text-indent: 20px; line-height: 50px;">
                        <b>DATA LIMIT PAGU KAS REGION</b>
                        <hr>
                    </h4>
                    <table class='table nowrap'  id='dataTable' width='100%' cellspacing='0'>
                            <thead>
                                <tr style='background-color:#1ba49d;color:#fff;'>
                                    <th>No</th>
                                    <th>Tanggal Surat</th>
                                    <th>ID Region</th>
                                    <th>Limit Pagu</th>
                                    <th>CCY</th>
                                    <th>Uploaded By</th>
                                    <th>Uploaded At</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                $i = 1;
                                foreach($datapagu as $row){
                                    ?>
                                        <tr>
                                            <td><?= $i ?></td>
                                            <td><?= $row->TGL_SURAT?></td>
                                            <td><?= $row->ID_REGION?></td>
                                            <td><?= $row->LIMIT_PAGU?></td>
                                            <td><?= $row->CCY?></td>
                                            <td><?= $row->UPLOADED_BY?></td>
                                            <td><?= $row->UPLOADED_AT?></td>
                                        </tr>
                                    <?php
                                    $i++;
                                }
                            ?>
                        </tbody>
                    </table>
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
        $('#dataTable').DataTable({
        "scrollX": true  ,  
        });
    </script>
    <script>
      var usertype = '<?=$this->session->userdata("user_type")?>';

      if(usertype != 'KP'){
         cekarea();
         cekCabang();
      }
      $("#hasil").css("display", "none");
     
      $('#btn-submit').click(function() {
        var theForm = document.getElementById('theForm');
        var myForm = new FormData(theForm);
        var token = myForm.get('token');
        var usertype = '<?= $this->session->userdata("user_type") ?>';
        var next = "?token=" + token + "&type=list";
        var filename = '';
        var fullPath = document.getElementById('filepagu').value;
        if (fullPath) {
            var startIndex = (fullPath.indexOf('\\') >= 0 ? fullPath.lastIndexOf('\\') : fullPath.lastIndexOf('/'));
            var filename = fullPath.substring(startIndex);
            if (filename.indexOf('\\') === 0 || filename.indexOf('/') === 0) {
                filename = filename.substring(1);
            }
        }

        if (filename == '' || filename == null) {
          alert('Harap masukkan file yang akan di upload!');
        } 
        else {
          $('#collapseOne').attr("class", "collapse");
          $('#AcollapseOne').attr("class", "text-dark collapsed");
          $('#AcollapseOne').attr("aria-expanded", "true");
          $("#hasil").css("display", "block");
          proses(next, token, myForm, usertype);

        }

      });

      function proses(next, myForm, usertype) {
      var token = '<?=$_GET['token']?>';
        var url = './do_upload' + next+"&id="+<?=$_GET['token']?>;
        console.log(url);
        $.ajax({
          async: true,
          url: url,
          dataType: 'json',
          type: "POST",
          data: {
            "token": token,
            "filepagu": myForm.get('filepagu')
          },
          processData:false,
          contentType:false,
          cache:false,
          beforeSend: function(output) {
            $('#output').html('<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin:auto;background:#fff;display:block;" width="120px" height="120px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid"> <g transform="translate(25 50)"> <circle cx="0" cy="0" r="8" fill="#13aba4"> <animateTransform attributeName="transform" type="scale" begin="-0.2544529262086514s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(50 50)"><circle cx="0" cy="0" r="8" fill="#45b586"> <animateTransform attributeName="transform" type="scale" begin="-0.1272264631043257s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(75 50)"><circle cx="0" cy="0" r="8" fill="#f9ad3c"> <animateTransform attributeName="transform" type="scale" begin="0s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g></svg>');
            $('#btn-submit').attr("disabled", "true");
			      $('#filepagu').attr("disabled", "true");
          },
          success: function(output) {
            let text = next;
            let posisi = text.search("download");
            let type = text.substring(posisi);
            $('#btn-submit').removeAttr('disabled');
            $('#output').html(output.output);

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
            $('#btn-submit').removeAttr('disabled');
          }
        });
      }
    </script>
</body>

</html>