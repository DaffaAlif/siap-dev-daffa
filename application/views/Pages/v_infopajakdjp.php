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

  .form-select {
    margin-right: 1%;
  }

  .custom-file-button {
    width: 50%;
  }

  .popup {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
  }

  .popup-content {
    background-color: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    width: 300px;
    height: 150px;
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
                    <li class="breadcrumb-item">AMG</li>
                    <li class="breadcrumb-item active">Informasi Pajak DJP</li>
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
                          <i class="mdi mdi-checkbox-marked-outline"></i> &nbsp; Upload Data Permintaan Informasi Pajak
                        </button>
                      </h2>
                      <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-bs-parent="#accordion" style="margin-top: 0%;margin-bottom: 0%;">
                        <br>
                        <form id="theForm" method="POST" action="<?= site_url() . "InfoPajakDjp/do_upload?" . $_SERVER['QUERY_STRING'] ?>" enctype="multipart/form-data">
                          <div class="accordion-body">
                            <div class="row mb-3">
                              <label class="col-sm-3 col-form-label">Jenis Status Respon:</label>
                              <div class="col-sm-6 input-group custom-file-button">
                                <select id="options" class="form-select select2" name="options">
                                  <option value="#">Pilih Status</option>
                                  <option value="00">00 (Normal)</option>
                                  <option value="01">01 (Pembaruan)</option>
                                </select>
                              </div>
                            </div>
                            <div class="row mb-3">
                              <label class="col-sm-3 col-form-label">Nama PIC:</label>
                              <div class="col-sm-6">
                                <input class="form-control" id="namapic" name="namapic" required>
                              </div>
                            </div>
                            <div class="row mb-3">
                              <label class="col-sm-3 col-form-label">Jabatan PIC:</label>
                              <div class="col-sm-6">
                                <input class="form-control" id="jabatanpic" name="jabatanpic" required>
                              </div>
                            </div>
                            <div class="row mb-3">
                              <label class="col-sm-3 col-form-label">Upload File (.json):</label>
                              <div class="col-xs-4 input-group custom-file-button">
                                <input type="file" class="form-control" name="filedjp" id="filedjp" size="20" />
                                <input type="hidden" name="token" id="token" value="<?= $_GET['token'] ?>">
                                <input type="hidden" name="redirect_url" value="<?= site_url() . "InfoPajakDjp/list?" . $_SERVER['QUERY_STRING'] ?>">
                                <button class="btn btn-primary" name="button-submit" id="submit" type="submit"><i class="fas fa-upload"></i> Submit</button>
                              </div>
                            </div>
                            <br>
                          </div>
                      </div>
                      </form>
                      <div id="loadingPopup" class="popup" style="display:none;">
                        <div class="popup-content" style="display: flex; flex-direction: column; justify-content: center; align-items: center; height: 100%;">
                          <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin: 0; background: #fff; display: block;" width="120px" height="80px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid">
                            <g transform="translate(25 50)">
                              <circle cx="0" cy="0" r="8" fill="#13aba4">
                                <animateTransform attributeName="transform" type="scale" begin="-0.2544529262086514s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform>
                              </circle>
                            </g>
                            <g transform="translate(50 50)">
                              <circle cx="0" cy="0" r="8" fill="#45b586">
                                <animateTransform attributeName="transform" type="scale" begin="-0.1272264631043257s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform>
                              </circle>
                            </g>
                            <g transform="translate(75 50)">
                              <circle cx="0" cy="0" r="8" fill="#f9ad3c">
                                <animateTransform attributeName="transform" type="scale" begin="0s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform>
                              </circle>
                            </g>
                          </svg>
                          <p style="font-size: 16px; color: #333; margin-top: 15px; text-align: center;">Uploading File JSON</p>
                        </div>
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
                        <b>DATA LOG DJP</b>
                        <hr>
                      </h4>
                      <table class='table nowrap' id='dataTable' width='100%' cellspacing='0'>
                        <thead>
                          <tr style='background-color:#1ba49d;color:#fff;'>
                            <th>No</th>
                            <th>Date</th>
                            <th>Nama File</th>
                            <th>No Surat BSI</th>
                            <th>No Surat DJP</th>
                            <th>Nama PIC</th>
                            <th>Jabatan PIC</th>
                            <th>Status</th>
                            <th>Status Job</th>
                            <th>Start Time</th>
                            <th>Stop Time</th>
                            <th> Action </th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $i = 1;
                          foreach ($logdjp as $row) {
                            $isDone = $row->STATUS_JOB === 'DONE';
                          ?>
                            <tr>
                              <td><?= $i ?></td>
                              <td><?= $row->AS_OF_DT ?></td>
                              <td><?= $row->NAMA_FILE ?></td>
                              <td><?= $row->NO_SURAT_BSI ?></td>
                              <td><?= $row->NO_SURAT_DJP ?></td>
                              <td><?= $row->NAMA_UPLOADER ?></td>
                              <td><?= $row->JABATAN_UPLOADER ?></td>
                              <td><?= $row->STATUS ?></td>
                              <td><?= $row->STATUS_JOB ?></td>
                              <td><?= $row->START_TIME ?></td>
                              <td><?= $row->STOP_TIME ?></td>
                              <td>
                                <a href="<?= $isDone ? site_url('InfoPajakDjp/download/' . urlencode($row->NAMA_FILE)) : '#' ?>"
                                  class="btn <?= $isDone ? 'btn-success' : 'btn-secondary disabled' ?>"
                                  id="btn-temp" <?= $isDone ? '' : 'aria-disabled="true"' ?>>
                                  <i class="fas fa-download"></i> Download
                                </a>
                              </td>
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
        $('#submit').attr('disabled', true);
        $('#dataTable').DataTable({
          "scrollX": true,
        });
      </script>
      <script>
        document.getElementById('filedjp').addEventListener('change', function(event) {
          const file = event.target.files[0];
          const file_size = file.size;
          if (file && !file.name.endsWith('.json')) {
            Swal.fire({
              icon: 'error',
              title: 'Invalid File Types',
              text: 'Please insert a JSON file.',
              confirmButtonText: 'OK'
            }).then(() => {
              // Clear the file input
              event.target.value = '';
            });
          } else if (file_size >= (10 * 1024 * 1024)) {
            Swal.fire({
              icon: 'error',
              title: 'File Size is Too Big',
              text: 'Please insert a JSON file with size < 10 Mb',
              confirmButtonText: 'OK'
            }).then(() => {
              // Clear the file input
              event.target.value = '';
            });
          } else {
            $('#submit').attr('disabled', false);
          }

        });
      </script>
      <script>
        document.getElementById('theForm').addEventListener('submit', function(event) {

          event.preventDefault(); // Mencegah form dari submit default
          document.getElementById('loadingPopup').style.display = 'flex'; // Menampilkan pop-up loading

          // Contoh menggunakan AJAX untuk submit form
          var xhr = new XMLHttpRequest();
          xhr.open('POST', '<?= site_url() . "InfoPajakDjp/do_upload?" . $_SERVER['QUERY_STRING'] ?>', true);
          xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
              document.getElementById('loadingPopup').style.display = 'none'; // Sembunyikan pop-up loading
              if (xhr.status === 200) {
                // console.log(xhr);
                // return false;
                var response = JSON.parse(xhr.responseText);
                if (response.uploadSuccess) {
                  // Upload successful, show success alert
                  Swal.fire({
                    title: "Upload Sukses",
                    icon: "success",
                    showConfirmButton: false,
                    timer: 5000
                  }).then(() => {
                    // Reload the page after showing the alert
                    location.reload();
                  });
                } else {
                  // Upload failed, show error alert
                  Swal.fire({
                    title: "Upload Gagal",
                    text: response.message,
                    icon: "error",
                    showConfirmButton: true
                  });
                }
              } else {
                // Proses submit gagal, tampilkan SweetAlert gagal
                Swal.fire({
                  title: "Upload Gagalx",
                  icon: "error",
                  showConfirmButton: true
                });
              }
            }
          };
          xhr.send(new FormData(document.getElementById('theForm')));

        });
      </script>
      <!-- <script>
      function getUrlParameter(name) {
            name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
            const regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
            const results = regex.exec(location.search);
            return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
      }
      document.addEventListener('DOMContentLoaded', function() {
          const uploadSuccess = getUrlParameter('uploadSuccess');
          if (uploadSuccess === 'true') {
              Swal.fire({
                  title: "Upload Sukses",
                  icon: "success",
                  showConfirmButton: false,
                  timer: 1500
              }).then(() => {
                  history.back();
              });
          } else if (uploadSuccess === 'false') {
              Swal.fire({
                  title: "Upload Gagal",
                  icon: "error",
                  showConfirmButton: true
              });
          }
      });
    </script> -->
      <script>
        var usertype = '<?= $this->session->userdata("user_type") ?>';

        if (usertype != 'KP') {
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
          var fullPath = document.getElementById('filedjp').value;
          if (fullPath) {
            var startIndex = (fullPath.indexOf('\\') >= 0 ? fullPath.lastIndexOf('\\') : fullPath.lastIndexOf('/'));
            var filename = fullPath.substring(startIndex);
            if (filename.indexOf('\\') === 0 || filename.indexOf('/') === 0) {
              filename = filename.substring(1);
            }
          }
          console.log(filename);
          return false;

          if (filename == '' || filename == null) {
            alert('Harap masukkan file yang akan di upload!');
          } else {
            $('#collapseOne').attr("class", "collapse");
            $('#AcollapseOne').attr("class", "text-dark collapsed");
            $('#AcollapseOne').attr("aria-expanded", "true");
            $("#hasil").css("display", "block");
            // proses(next, token, myForm, usertype);

          }

        });

        function proses(next, myForm, usertype) {
          var token = '<?= $_GET['token'] ?>';
          var url = './do_upload' + next + "&id=" + <?= $_GET['token'] ?>;
          console.log(url);
          $.ajax({
            async: true,
            url: url,
            dataType: 'json',
            type: "POST",
            data: {
              "token": token,
              "filedjp": myForm.get('filedjp')
            },
            processData: false,
            contentType: false,
            cache: false,
            beforeSend: function(output) {
              $('#output').html('<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin:auto;background:#fff;display:block;" width="120px" height="120px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid"> <g transform="translate(25 50)"> <circle cx="0" cy="0" r="8" fill="#13aba4"> <animateTransform attributeName="transform" type="scale" begin="-0.2544529262086514s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(50 50)"><circle cx="0" cy="0" r="8" fill="#45b586"> <animateTransform attributeName="transform" type="scale" begin="-0.1272264631043257s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(75 50)"><circle cx="0" cy="0" r="8" fill="#f9ad3c"> <animateTransform attributeName="transform" type="scale" begin="0s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g></svg>');
              $('#btn-submit').attr("disabled", "true");
              $('#filedjp').attr("disabled", "true");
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