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
                    <li class="breadcrumb-item">Ifois</li>
                    <li class="breadcrumb-item">Loan Manual</li>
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
				<div class="col-12">
					<div class="card">
						<div class="card-body">
							<div class="row">
							<label for="example-tel-input" class="col-sm-6 col-form-label"><h5>Proses Sinkronisasi Terakhir : <?php echo $loog->STARTIME;?></h5></label>
							<div class="col-sm-6"><?php echo '<a href="'.site_url().'ifois/prosesloanmanual"><button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-sm">Jalankan Proses Sinkronisasi</button></a>';?></div>
							</div>												
						</div>
					</div>
				</div> <!-- end col -->
			</div> <!-- end row -->

			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-body">
							<table class="table table-sm table-bordered border-primary m-0">
								<tr align="center" bgcolor="#34c38f" valign="middle" style="font-size:12px">
									<th>No</th>
									<th>Nomor Loan</th>
									<th>CIF</th>
									<th>Branch</th>
									<th>Skim</th>
									<th>Kol</th>
									<th>Sisa Pokok</th>
									<th>Sisa Margin</th>
									<th>Tung Pokok</th>
									<th>Tung Margin</th>
									<th>Group</th>
									<th>Tgl Cair</th>
									<th>Tgl JTempo</th>
								</tr>
								<?php $no=1; foreach($loan->result() as $row){ ?>
								<tr style="font-size:11px">
									<td align="center"><?php echo $no;?></td>
									<td>&nbsp;<?php echo $row->LOAN_NO;?></td>
									<td align="center"><?php echo $row->CIF_NO;?></td>
									<td align="center"><?php echo $row->BRANCH;?></td>
									<td align="center"><?php echo $row->AKAD;?></td>
									<td align="center"><?php echo $row->KOLEKTIBILITAS;?></td>
									<td align="right"><?php echo number_format($row->SISA_POKOK,0);?></td>
									<td align="right"><?php echo number_format($row->SISA_MARGIN,0);?></td>
									<td align="right"><?php echo number_format($row->TUNGGAKAN_POKOK,0);?></td>
									<td align="right"><?php echo number_format($row->TUNGGAKAN_MARGIN,0);?></td>
									<td align="center"><?php echo $row->DIVISI;?></td>
									<td align="center"><?php echo SUBSTR($row->TGL_PENCAIRAN,0,10);?></td>
									<td align="center"><?php echo SUBSTR($row->TGL_JTEMPO,0,10);?></td>
								</tr>
								<?php $no++; } ?>
							</table>
						</div>
					</div>
				</div> <!-- end col -->
			</div> <!-- end row -->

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