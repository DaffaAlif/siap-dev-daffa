<!doctype html>
<html lang="en">
<?php $this->load->view('componen/v_head') ?>
<link href="<?=base_url()?>assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" 
type="text/css" />
<link href="<?=base_url()?>assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
<link href="<?=base_url()?>assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<style>
    .dataTables_length{
        display: none;
    }
    .dtHorizontalVerticalExampleWrapper {
  max-width: 600px;
  margin: 0 auto;
}
#dtHorizontalVerticalExample th, td {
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

    <div id="layout-wrapper">
        <?php $this->load->view('componen/v_header') ?>

        <?php $this->load->view('componen/v_menu') ?>

            <div class="main-content">

                <div class="page-content">
                    <div class="page-title-box" style="background-color:#1ca49d;height: 200px;">
                        <div class="container-fluid">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h5 class="mb-1" style="font-size: 17pt !important;margin-top: 2%;color: #fff;">PROFIL DPK</h5>
                                   <ol class="breadcrumb m-0">
                                         <li class="breadcrumb-item"><a href="<?=base_url()?>">Dashboard</a></li>
                                         <li class="breadcrumb-item active">Profil DPK</li>
                                     </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                     <div class="page-title-box" style="background-color:#f9ad3c;padding: 4px 15px;margin-top: -2%;">
                     </div>


                    <div class="container-fluid">

                        <div class="page-content-wrapper">

                            <div class="row">
                                    <div class="col-xl-4 col-lg-7">
                                        <div class="card">
                                            <div class="card-body">
                                                <div >
                                                    <form action="#">
                                                        <div class="col-lg-12 mb-4">
                                                            <label class="form-label">Posisi</label>
                                                            <div class="input-group" id="datepicker2">
                                                                <input type="text" class="form-control" id="awal" placeholder="YYYY-mm-dd" data-date-container='#datepicker2'>
                                                                <span class="input-group-text"><i class="mdi mdi-calendar"></i></span>
                                                            </div>
                                                        </div>
                                                         <div class="col-lg-12 mb-4">
                                                            <label class="form-label">Region</label>
                                                            <div class="input-group">
                                                                <select class="form-control select2" id="region">
                                                                    <option>Select</option>
                                                                    <option value="AK">Alaska</option>
                                                                    <option value="HI">Hawaii</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                         <div class="col-lg-12 mb-4">
                                                            <label class="form-label">Area</label>
                                                            <div class="input-group">
                                                                <select class="form-control select2" id="area">
                                                                    <option>Select</option>
                                                                    <option value="AK">Alaska</option>
                                                                    <option value="HI">Hawaii</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-12 mb-4">
                                                            <label class="form-label">Cabang</label>
                                                            <div class="input-group">
                                                                <select class="form-control select2" id="cabang">
                                                                    <option>Select</option>
                                                                    <option value="AK">Alaska</option>
                                                                    <option value="HI">Hawaii</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-12 mb-4">
                                                            <button class="btn btn-primary" style="float: right;">Cari</button>
                                                        </div>

                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                       <div class="col-xl-8 col-lg-7">
                                        <div class="card">
                                            <div class="card-body">
                                                <div >
                                                    <form action="#">
                                                        <div class="col-lg-12 mb-4">
                                                           <div id="output"></div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            </div>


                            <!-- end row -->

                        </div>
        
                        
                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

              
                
                <?php $this->load->view('componen/foother') ?>
               
            </div>
            <!-- end main content-->
 

    <?php $this->load->view('componen/v_script') ?>

        <script src="<?=base_url()?>assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
        <script src="<?=base_url()?>assets/libs/select2/js/select2.min.js"></script>
        <script src="<?=base_url()?>assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
        <script src="<?=base_url()?>assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
        
        <script src="<?=base_url()?>assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
        <script src="<?=base_url()?>assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
        <script src="<?=base_url()?>assets/js/pages/form-advanced.init.js"></script>
        <script>
            $('#awal').datepicker({
              format: "yyyy-mm-dd",
              todayBtn: "linked",
              forceParse: false,
              autoclose: true,
              todayHighlight: true
          });
           var next = "./proses_list_dpk";
           $.ajax({
            url: next,
            type: 'POST',
            async: true,       
            dataType: 'json',
            beforeSend: function(output) {
             $('#output').html('Harap Tunggu ...');
           },
           success: function (output) {
            $('#output').html(output.output);
            $('#dataTable').DataTable({
                 "scrollX": true
            }
            );
          },
          error: function (output) {
            // alert('Gagal Silahkan Coba Lagi!');
            $('#output').html("");

          }
        });
        </script>

</body>

</html>

