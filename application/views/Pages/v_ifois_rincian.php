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
                    <li class="breadcrumb-item">IFOIS</li>
                    <li class="breadcrumb-item">Download Data Rincian</li>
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

			<div class="col-xl-6 col-md-6">
			 <?php if($kap->JOB_STATUS=='START') { ?>
				<div class="card">
					<div class="card-body text-center">
						<div class="color-box bg-success p-4 rounded">
							<h5 class="my-2 text-white">Data KAP <?php echo $kap->TGLD;?> On Progress</h5>
						</div>
					</div>
				</div>
			 <?php } else { ?>
				<div class="card">
					<div class="card-body text-center">
						<div class="color-box bg-primary p-4 rounded">
							<h5 class="my-2 text-white">Data KAP terbaru tanggal <?php echo $kap->TGLD;?></h5>
						</div>
					</div>
				</div>
<!--				<div class="card">
					<div class="card-body text-center">
					<?php
					 //$uri = explode('?', $_SERVER['REQUEST_URI']);
					 //$uri = "?".$uri[1];
					 //echo anchor('ifois/loadkap/'.$this->encrypt->encode($kap->TGLD.'_LOAN_DAILY.zip').$uri, '<div class="button-items d-grid gap-2"><button type="button" class="btn btn-outline-primary waves-effect waves-light">Download KAP</button></div>', 'title="Download KAP"'); ?>					
					</div>
				</div> -->
<?php foreach($tigakap->result() as $tkap){ ?>
					<div class="card">
					<?php 
					 if($tkap->ROWNUM=='1') { $wrn='btn-outline-primary';}
					 elseif($tkap->ROWNUM=='2') { $wrn='btn-outline-warning';}
					 else{ $wrn='btn-outline-danger';}
					 $uri = explode('?', $_SERVER['REQUEST_URI']);
					 $uri = "?".$uri[1];
					 echo anchor('ifois/loadkap/'.$this->encrypt->encode($tkap->NAMAFILE).$uri, '<div class="button-items d-grid gap-2"><button type="button" class="btn '.$wrn.' waves-effect waves-light">Download KAP '.$tkap->TGLDATA.'</button></div>', 'title="Download KAP '.$tkap->NAMAFILE.'"'); ?>					
					</div>
<?php } ?>
			 <?php } ?>
			</div>

			<div class="col-xl-6 col-md-6">
			 <?php if($agunan->JOB_STATUS=='START') { ?>
				<div class="card">
					<div class="card-body text-center">
						<div class="color-box bg-success p-4 rounded">
							<h5 class="my-2 text-white">Data Agunan <?php echo $agunan->TGLD;?> On Progress</h5>
						</div>
					</div>
				</div>
			 <?php } else { ?>
				<div class="card">
					<div class="card-body text-center">
						<div class="color-box bg-primary p-4 rounded">
							<h5 class="my-2 text-white">Data Agunan terbaru tanggal <?php echo $agunan->TGLD;?></h5>
						</div>
					</div>
				</div>
<!--				<div class="card">
					<div class="card-body text-center">
					<?php
					 //$uri = explode('?', $_SERVER['REQUEST_URI']);
					 //$uri = "?".$uri[1];
					 //echo anchor('ifois/loadagunan/'.$this->encrypt->encode($agunan->TGLD.'_COLL_DAILY.zip').$uri, '<div class="button-items d-grid gap-2"><button type="button" class="btn btn-outline-primary waves-effect waves-light">Download Agunan</button></div>', 'title="Download Agunan"'); ?>					
					</div>
				</div> -->
<?php foreach($tigaagu->result() as $tagu){ ?>
					<div class="card">
					<?php
 					 if($tagu->ROWNUM=='1') { $wrn='btn-outline-primary';}
					 elseif($tagu->ROWNUM=='2') { $wrn='btn-outline-warning';}
					 else{ $wrn='btn-outline-danger';}
					 $uri = explode('?', $_SERVER['REQUEST_URI']);
					 $uri = "?".$uri[1];
					 echo anchor('ifois/loadagunan/'.$this->encrypt->encode($tagu->NAMAFILE).$uri, '<div class="button-items d-grid gap-2"><button type="button" class="btn '.$wrn.' waves-effect waves-light">Download Agunan '.$tagu->TGLDATA.'</button></div>', 'title="Download Agunan '.$tagu->NAMAFILE.'"'); ?>					
					</div>
<?php } ?>
			 <?php } ?>
			</div>

		</div>
		<!-- end row -->
    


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