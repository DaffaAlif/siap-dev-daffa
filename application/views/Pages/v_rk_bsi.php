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

<body>
  <div id="layout-wrapper"> <?php $this->load->view('componen/v_header') ?> <?php $this->load->view('componen/v_menu') ?><div class="main-content">
      <div class="page-content">
      <div class="page-title-box" style="background-color:#1ca49d;color:#fff;border-bottom: 5px solid rgb(251, 181, 78);">
          <div class="container-fluid">
            <div class="row align-items-center">
              <div class="col-sm-6">
                <div class="page-title">
                  <!-- <h4>PROFIL DPK</h4> -->

                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">Rekening Koran</li>
                    <li class="breadcrumb-item"><b>BSI</b></li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- <div class="page-title-box" style="background-color:#f9ad3c;padding: 4px 15px;margin-top: -2%;"></div> -->
        <div class="container-fluid">
          <div class="page-content-wrapper">
            <div class="row" id="hasil">
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-body">
                      <div id="output">
                        <?php 
                          $url = explode('?', $_SERVER['REQUEST_URI']);
                          $url = $url[1];
                        ?>
                         <iframe SECURITY="restricted" src="<?php echo base_url()?>Rk/uri_bsi?<?=$url?>" height="450" width="100%" title="Iframe Example"></iframe>
                      </div>
                    <p><b>Note!</b> Menu ini Hanya Mensupport Data Rekening <b>BSM / BSI</b> Dengan Periode <b>2015-2021</b> Saja</p>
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
   
</body>

</html>