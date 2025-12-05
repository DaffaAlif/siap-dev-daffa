<!doctype html>
<html lang="en">
<?php $this->load->view('componen/v_head') ?>
<link href="<?= base_url() ?>assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
<link href="<?= base_url() ?>assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css">
<script src="<?=base_url()?>assets/js/chartjs-gauge.js"></script>
<script src="<?=base_url()?>assets/js/chartjs-plugin-datalabels.js"></script>

<style>
    #overlay{
      position:fixed;
      z-index:99999;
      top:0;
      left:0;
      bottom:0;
      right:0;
      background:rgba(0,0,0,0.9);
      transition: 1s 0.4s;
      height: auto; min-height: 100%;overflow: hidden;
  }
  #progress{
      height:1px;
      background:#fff;
      position:absolute;
      width:0;
      top:50%;
  }
  #progstat{
      font-size:0.7em;
      letter-spacing: 3px;
      position:absolute;
      top:50%;
      margin-top:-40px;
      width:100%;
      text-align:center;
      color:#fff;
  }

  #vertical-menu-btn{
    display: none;
  }

  #dataTable1_length{
    display: none;
  }

  #dataTable1_wrapper{
    margin-top: -3%;
}

  #dataTable2_length{
    display: none;
  }

  #dataTable2_wrapper{
    margin-top: -3%;
}

  #dataTable3_length{
    display: none;
  }

  #dataTable3_wrapper{
    margin-top: -3%;
}

  #dataTable4_length{
    display: none;
  }

  #dataTable4_wrapper{
    margin-top: -3%;
}

    th{
        z-index: 10;
    }   
    div.DTFC_LeftBodyLiner{
      left: 0px;
      overflow-y: hidden;
      overflow-x: hidden;
      background-color: #fff;
  }
  div.DTFC_LeftBodyWrapper{
      left: 0px;
      overflow: hidden;
      margin-top: -6%;
  }

  .table > :not(caption) > * > * {
    border-bottom-width: 0; 
    border-top-width: 0; 
}


</style>
<body>

    <div id="layout-wrapper">
        <?php $this->load->view('componen/v_header') ?>
        <?php //$this->load->view('componen/v_menu'); ?> 
        <div class="content">
            <div class="page-content">
            <div class="page-title-box" style="background-color:#1ca49d;border-bottom: 5px solid rgb(251, 181, 78);">
          <div class="container-fluid">
            <div class="row align-items-center">
              <div class="col-sm-6">
                <div class="page-title" style="width: 145%;">
                  <ol class="breadcrumb">
                     <li style="text-align: center; font-size: 15px; margin:0px;" ><b>DASHBOARD PEMBIAYAAN - POSISI TANGGAL : <?=  $this->session->userdata('HL_1');?></b></li>
                  </ol>
                </div>
              </div>
            </div>
          </div>
        </div>

<!-- Page Content -->
<div class="container-fluid">
<div class="card page-content-wrapper">
<div class="card-body" style="margin-top: -1%;">
  <div class="row">
    <div class="col-lg-3 col-sm-6 mb-3">
      <div class="card bg-dark h-100">
         <h4 class="card-title" style="margin-top:5%"><b><center>DAILY NPF</center></b></h4>
         <div id="canvas-holder" style="padding:5%;width: 100%;">
             <center><canvas id="chart"></canvas></center>
         </div>
         <div class="card-body" style="margin-bottom: -15%;">
              <h4 class="card-title">
                 <div class="row font-size-16" style="margin-top:-10%;margin-bottom: 10%;">
                    <div class="col-4"><center>0%</center></div>
                    <div class="col-4"><center><?= $this->session->userdata('NPF') ?>%</center></div>
                    <div class="col-4"><center>10%</center></div>
                </div> 
            </h4>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
      <div class="card bg-dark h-100">
         <h4 class="card-title" style="margin-top:5%"><b><center>TOTAL OUTSTANDING</center></b></h4>
        <div class="card-body" style="margin-top: 10%;">
          <h2 class="card-title">
            <center><?php echo $os; ?></center>
          </h2>
          <p class="card-text">
           <div class="row">
                <div class="col-6 font-size-14">YTD <?=$ytd_os?></div>
                <div class="col-6 font-size-14"><center>MTD <?=$mtd_os?></center></div>
            </div> 
          </p>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
      <div class="card  bg-dark h-100">
         <h4 class="card-title" style="margin-top:5%"><b><center>YTD BOOKING WISE & NOS</center></b></h4>
        <div class="card-body">
          <h4 class="card-title">
             <?=$wise_booking?>
          </h4>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
      <div class="card bg-dark h-100">
         <h4 class="card-title" style="margin-top:5%"><b><center>KOL 2</center></b></h4>
         <div id="canvas-holder" style="padding:5%;width: 100%;">
           <center><canvas id="kol2"></canvas></center>
         </div>
         <?=
         $akad = "";
         $npf = null;
         foreach ($kol2 as $kol) {
            $jurgiro = $kol->KOLEKTIBILITAS;
            $akad .= "'$jurgiro'" . ", ";
            $jumsaldogiro = $kol->OS;
            $npf .= "$jumsaldogiro" . ", ";
        } ?>
      </div>
    </div>
    <!-- Table -->
    <div class="col-lg-6 col-sm-6 mb-3">
        <div class="card bg-dark h-100">
            <div class="card-body">
                <div id="output"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-6 col-sm-6 mb-3">
        <div class="card bg-dark h-100">
            <div class="card-body" >
                <div id="output1"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-6 col-sm-6 mb-3">
        <div class="card bg-dark h-100">
            <div class="card-body" >
                <div id="output2"></div>
            </div>
        </div>
    </div>
    <div class="col-lg-6 col-sm-6 mb-3">
        <div class="card bg-dark h-100">
            <div class="card-body" style="margin-bottom: -12%;">
                <div id="output3"></div>
            </div>
        </div>
    </div>

  </div>


  <!-- start -->

  <!-- /.row -->
</div>
</div>
</div>
<!-- /.container -->
<?php $this->load->view('componen/foother') ?>
</div>
</div>
</div>

<?php $this->load->view('componen/v_script') ?>
<script src="<?= base_url() ?>assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?= base_url() ?>assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= base_url() ?>assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?= base_url() ?>assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
<script src="<?=base_url()?>assets/js/fixed.js"></script>

<script>
    // loading(10);
    grafik_npf();

    var getdata = '<?=$npf;?>';

    var ctx = document.getElementById('kol2').getContext('2d');
    var chart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: [<?= $akad; ?>],
            datasets: [{
                label: 'OS',
                data: [<?= $npf; ?>],
                backgroundColor: ['#525ce5', '#34c38f', '#50a5f1', '#f1b44c', '#f46a6a', '#343a40', '#74788d']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
               valueLabel: {
                display: false
            },
            datalabels: {
              display: true,
              formatter: (val, ctx) => {
                return '';
            },
        }
    }
}});

function grafik_npf() {
    var ctx = document.getElementById('chart').getContext('2d');
    var warna1 = ctx.createLinearGradient(0, 0, 270, 0);
    warna1.addColorStop(0, '#1ba49d');
    warna1.addColorStop(0.5, 'orange');
    warna1.addColorStop(1, 'red');
    var config = new Chart(ctx, {
        type: 'gauge',
        data: {
            labels: ["Lancar", "DPK", "Kurang Lancar", "Diragukan", "Macet"],
            datasets: [{
                label: "Current Appeal Risk",
                data: [10],
                value: <?= $this->session-> userdata('NPF') ?> ,
                minValue: 0,
                backgroundColor: [warna1],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            layout: {
                padding: {
                    bottom: 1
                }
            },
            needle: {
                radiusPercentage: 2,
                widthPercentage: 2,
                lengthPercentage: 45,
                color: 'rgba(0, 0, 0, 1)'
            },
            valueLabel: {
                display: false
            },
            plugins: {
                datalabels: {
                    display: false,
                    formatter: function(value, context) {
                        return context.chart.data.labels[context.dataIndex];
                    },
                    color: 'white',
                    font: {
                        size: 10,
                        weight: 'bold'
                    }
                }
            }
        }
    });}


  function doneLoading(){
      var ovrl = document.getElementById("overlay");
      ovrl.style.display = "none";
  }

  function get_number(value) {
    if (value < 100) {
        return value;
    }
    if (value < 1000) {
        return value;
    }
    if (value < 1000000) {
        var a = value / 1000;
        return number_format(a, 2) + ' RB'
    }
    if (value < 1000000000) {
        var a = value / 1000000;
        return number_format(a, 2) + ' JT'
    }
    if (value < 1000000000000) {
        var a = value / 1000000000;
        return number_format(a, 2) + ' M';
    }
    if (value < 1000000000000000) {
        var a = value / 1000000000000;
        return number_format(a, 2) + ' T';

    }
}

function number_format(number, decimals, dec_point, thousands_sep) {
                // *     example: number_format(1234.56, 2, ',', ' ');
                // *     return: '1 234,56'
    number = (number + '').replace(',', '').replace(' ', '');
    var n = !isFinite(+number) ? 0 : +number,
    prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
    sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
    dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
    s = '',
    toFixedFix = function(n, prec) {
        var k = Math.pow(10, prec);
        return '' + Math.round(n * k) / k;
    };
                // Fix for IE parseFloat(0.55).toFixed(0) = 0;
    s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
    if (s[0].length > 3) {
        s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
        s[1] = s[1] || '';
        s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
}
        run_top('top_npf','output');
        function run_top(url) {

            table_top(url);
        }

        function table_top(url,div) {
            uri = url;
            var url = '<?=base_url()?>DashboardLoan/'+url;
            $.ajax({
              async: true,
              url: url,
              dataType: 'json',
              type: "POST",
              data: {
                "period": ''
              },
              beforeSend: function(output) {
                $('#'+div).html('<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin:auto;background:#fff;display:block;" width="120px" height="120px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid"> <g transform="translate(25 50)"> <circle cx="0" cy="0" r="8" fill="#13aba4"> <animateTransform attributeName="transform" type="scale" begin="-0.2544529262086514s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(50 50)"><circle cx="0" cy="0" r="8" fill="#45b586"> <animateTransform attributeName="transform" type="scale" begin="-0.1272264631043257s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(75 50)"><circle cx="0" cy="0" r="8" fill="#f9ad3c"> <animateTransform attributeName="transform" type="scale" begin="0s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g></svg>');
              },
              success: function(output) {
                if(uri == 'top_npf'){
                    run_top('top_os','output1');
                    $('#output').html(output.output);
                    $('#dataTable1').DataTable({
                      "scrollX": true , dom : 'lrt' , "order":[],fixedColumns:   {
                            leftColumns: 2,
                        }
                    });

                }else if(uri == 'top_os'){
                    run_top('top_wise','output2');
                    $('#output1').html(output.output);
                    $('#dataTable2').DataTable({
                      "scrollX": true , dom : 'lrt' , "order":[], fixedColumns:   {
                            leftColumns: 2,
                        }
                    });
                }else if(uri == 'top_wise'){
                    run_top('top_kol2','output3');
                    $('#output2').html(output.output); 
                    $('#dataTable4').DataTable({
                      "scrollX": true , dom : 'lrt' , "order":[], fixedColumns:   {
                            leftColumns: 2,
                        }
                    }); 
                }else{
                    $('#output3').html(output.output);
                    $('#dataTable3').DataTable({
                      "scrollX": true , dom : 'lrt' , "order":[], fixedColumns:   {
                            leftColumns: 2,
                        }
                    });
                }
              },
              error: function(output) {
                alert('Gagal Silahkan Coba Lagi!');
                // $('#output').html("");
              }
            });
        }
       

</script>
</body>

</html>