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
  th, td {
    font-size: 13px;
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
                    <li class="breadcrumb-item active">Approval Limit Pagu</li>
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
                        <div class="card-body" id="output">
                        <h4 style="margin-bottom: 5px; text-align:left; text-indent: 20px; line-height: 50px;">
                            <b>DATA UPLOAD LIMIT PAGU KAS CABANG</b>
                            <hr>
                        </h4>
                        <form method="POST" action="<?= site_url()."ApprovalPagu/approve?".$_SERVER['QUERY_STRING']?>">
                        <div class="accordion-body" style="margin-left: 2%;align-content: center;">
                        <table class='table nowrap'  id='dataTable' width='100%' cellspacing='0'>
                            <thead>
                                <tr style='background-color:#1ba49d;color:#fff;'>
                                    <th>No</th>
                                    <th>Tanggal Surat</th>
                                    <th>ID Cabang</th>
                                    <th>ID Region</th>
                                    <th>Limit</th>
                                    <th>CCY</th>
                                    <th>Uploaded By</th>
                                    <th>Uploaded At</th>
                                    <th style="text-align:center">Approve</th>
                                    <th>Approve By</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                $i = 1;
                                foreach($datapagu as $row){
                                    ?>
                                    <!-- <php
                                      print_r($i);
                                      print_r($row->ID_PAGU);
                                    ?> -->
                                        <tr>
                                            <td><?= $i ?></td>
                                            <input type="hidden" name="id_pagu[<?= $i ?>]" value="<?= $row->ID_PAGU?>">
                                            <td>
                                                <?= $row->TANGGAL_SURAT?>
                                                <input type="hidden" name="tgl_surat[<?= $i ?>]" value="<?= $row->TANGGAL_SURAT?>">
                                            </td>
                                            <td>
                                                <?= $row->ID_CABANG?>
                                                <input type="hidden" name="id_cabang[<?= $i ?>]" value="<?= $row->ID_CABANG ?>">
                                            </td>
                                            <td>
                                                <?= $row->ID_REGION?>
                                                <input type="hidden" name="id_region[<?= $i ?>]" value="<?= $row->ID_REGION ?>">
                                            </td>
                                            <td>
                                              <?= $row->LIMIT_PAGU?>
                                              <input type="hidden" name="limit[<?= $i ?>]" value="<?= $row->LIMIT_PAGU ?>">
                                            </td>
                                            <td>
                                                <?= $row->CCY?>
                                                <input type="hidden" name="ccy[<?= $i ?>]" value="<?= $row->CCY ?>">
                                            </td>
                                            <td>
                                                <?= $row->UPLOADED_BY?>
                                                <input type="hidden" name="upload_by[<?= $i ?>]" value="<?= $row->UPLOADED_BY ?>">
                                            </td>
                                            <td>
                                                <?= $row->TANGGAL_UPLOAD?>
                                                <input type="hidden" name="tgl_upload[<?= $i ?>]" value="<?= $row->TANGGAL_UPLOAD ?>">
                                            </td>
                                            <td>
                                                <?php
                                                    if($row->APPROVE == 0 && $user != $row->UPLOADED_BY && $user_type == 'KP'){
                                                        ?>
                                                        <label>
                                                        <input type="radio" name="approve[<?= $i ?>]" value="1"> Approve
                                                        <input type="hidden" name="user[<?= $i ?>]" value="<?= $user ?>">
                                                        </label>
                                                        <label>
                                                        <input type="radio" name="approve[<?= $i ?>]" value="2"> Reject
                                                        <input type="hidden" name="user[<?= $i ?>]" value="<?= $user ?>">
                                                        </label>
                                                        <?php
                                                    }
                                                    elseif($row->APPROVE == 1){
                                                        ?>
                                                        <p style="color: #43d609;">Approved</p>
                                                        <input type="hidden" name="approve[<?= $i ?>]" value="1">
                                                        <?php
                                                    }
                                                    elseif($row->APPROVE == 2){
                                                        ?>
                                                        <p style="color: #cc0411;">Rejected</p>
                                                        <input type="hidden" name="approve[<?= $i ?>]" value="2">
                                                        <?php
                                                    }
                                                    elseif($row->APPROVE == 0 && $user == $row->UPLOADED_BY){
                                                        ?>
                                                        <p style="color: #ffbf00;">Pending</p>
                                                        <?php
                                                    }
                                                    
                                                
                                                ?>
                                                
                                            </td>
                                            <td><?= $row->APPROVE_BY?></td>
                                        </tr>
                                   
                                    <?php
                                    $i++;
                                }
                            ?>
                             </tbody>
                            </table>
                        </div>
                        <div class="card-footer" style="text-align: center;">
                        <button type="submit" class="btn btn-primary">Approve</button>
                        <a href="<?= site_url()."ApprovalPagu/list?".$_SERVER['QUERY_STRING'] ?>" class="btn btn-secondary">Back</a>
                        </div>
                        </form>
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
      $('#awal').datepicker({
        format: "yyyy-mm-dd",
        todayBtn: "linked",
        forceParse: false,
        autoclose: true,
        todayHighlight: true
      });
      $('#btn-cari').click(function() {
        var Awal = $('#awal').val();
        var token = '<?= $_GET['token'] ?>';
        var usertype = '<?= $this->session->userdata("user_type") ?>';
        var next = "?token=" + token + "&type=list";


        if (Awal == '' || Awal == null) {
          alert('Harap isi bagian kosong!');
        } 
        else {
          proses(next, Awal, usertype);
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
        
        if (area == 'summary'){
          $('#area').attr("disabled", "true");
          $('#cabang').attr("disabled", "true");
          $('#cabang').append($('<option selected="true"></option>').attr('value', 'all').text('ALL'));
          $('#cabang').append($('<option selected=""></option>').attr('value', 'summary').text('Summary'));
          $('#area').append($('<option selected="true"></option>').attr('value', 'all').text('Summary'));
        }
        if (area == 'all') {
          $('#area').attr("disabled", "true");
          $('#cabang').attr("disabled", "true");
          $('#cabang').append($('<option selected="true"></option>').attr('value', 'all').text('ALL'));
          $('#cabang').append($('<option selected=""></option>').attr('value', 'summary').text('Summary'));
          $('#area').append($('<option selected="true"></option>').attr('value', 'all').text('ALL'));
        } else {
          // $('#cabang').attr("disabled", "true");
          $('#cabang').text("value", "");
          dropdown.empty();
          
          if (usertype == 'KP') {
            dropdown.append('<option value="" selected="true">--Harap Pilih--</option>');
            dropdown.append('<option value="summary" selected="">Summary</option>');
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
          dropdown.append('<option value="summary" selected="">Summary</option>');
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

      function proses(next, Awal, usertype) {
        alert('test')
        var url = './proses_list_approvalpagu' + next+"&id="+"<?=$_GET['id']?>";

        $.ajax({
          async: true,
          url: url,
          dataType: 'json',
          type: "POST",
          data: {
            "period": Awal,
            "token": '<?=$_GET['token']?>'
          },
          beforeSend: function(output) {
            $('#output').html('<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin:auto;background:#fff;display:block;" width="120px" height="120px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid"> <g transform="translate(25 50)"> <circle cx="0" cy="0" r="8" fill="#13aba4"> <animateTransform attributeName="transform" type="scale" begin="-0.2544529262086514s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(50 50)"><circle cx="0" cy="0" r="8" fill="#45b586"> <animateTransform attributeName="transform" type="scale" begin="-0.1272264631043257s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(75 50)"><circle cx="0" cy="0" r="8" fill="#f9ad3c"> <animateTransform attributeName="transform" type="scale" begin="0s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g></svg>');
            $('#btn-cari').attr("disabled", "true");
          },
          success: function(output) {
            let text = next;
            let posisi = text.search("download");
            let type = text.substring(posisi);
            $('#btn-cari').removeAttr('disabled');

            // if (region == 'all') {
            //   $('#region').removeAttr('disabled');
            //   $('#currency').removeAttr('disabled');
            // } else {
            //   if(usertype == 'REGION'){
            //     $('#area').removeAttr('disabled');
            //     $('#cabang').removeAttr('disabled');
            //     $('#currency').removeAttr('disabled');
            //   }else if (usertype == 'AREA') {
            //     $('#cabang').removeAttr('disabled');
            //     $('#currency').removeAttr('disabled');
            //   }else if(usertype == 'KP'){
            //     $('#area').removeAttr('disabled');
            //     $('#cabang').removeAttr('disabled');
            //     $('#region').removeAttr('disabled');
            //     $('#currency').removeAttr('disabled');
            //   }
            //   // else{
            //   //   $('#area').removeAttr('disabled');
            //   //   $('#cabang').removeAttr('disabled');
            //   //   $('#region').removeAttr('disabled');
            //   // }
              
            // }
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
                "ordering": true,
              "scrollX": true
            });
          },
          error: function(output) {
            alert('Gagal Silahkan Coba Lagi!');
            $('#output').html("");
            $('#btn-cari').removeAttr('disabled');
            // if (region == 'all') {
            //   $('#region').removeAttr('disabled');
            // } else {
            //   if(usertype == 'REGION'){
            //     $('#area').removeAttr('disabled');
            //     $('#cabang').removeAttr('disabled');
            //   }else if (usertype == 'AREA') {
            //     $('#cabang').removeAttr('disabled');
            //   }else if(usertype == 'KP'){
            //     $('#area').removeAttr('disabled');
            //     $('#cabang').removeAttr('disabled');
            //     $('#region').removeAttr('disabled');
            //   }
            //   // else{
            //   //   $('#area').removeAttr('disabled');
            //   //   $('#cabang').removeAttr('disabled');
            //   //   $('#region').removeAttr('disabled');
            //   // }
              
            // }
          }
        });
      }
    </script>
</body>

</html>