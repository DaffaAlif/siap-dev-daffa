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
</style>
<body class="sidebar-enable vertical-collpsed">
<!--     <div id="overlay">
        <div id="progstat"></div>
        <div id="progress"></div>
    </div> -->
    <div id="layout-wrapper">
        <?php $this->load->view('componen/v_header') ?>
        <?php $this->load->view('componen/v_menu') ?>
        <div class="main-content">
            <div class="page-content">
                <div class="page-title-box" style="background-color:#1ca49d;border-bottom: 5px solid rgb(251, 181, 78);">
          <div class="container-fluid">
            <div class="row align-items-center">
              <div class="col-sm-6">
                <div class="page-title">
                  <!-- <h4>PROFIL PEMBIAYAAN</h4> -->

                  <ol class="breadcrumb">
                     <li style="text-align: center; font-size: 15px; margin:0px;" ><b>DASHBOARD PEMBIAYAAN - POSISI TANGGAL : <?=  $this->session->userdata('HL_1');?></b></li>
                    <!-- <p class="card text-white bg-gradient-primary" style="text-align: center; background-color:#1ba49d;color:#fff; padding: 2%; font-size: 18px;"><b>DASHBOARD PEMBIAYAAN POSISI TANGGAL : <?=  $this->session->userdata('H_1');?></b></p> -->
                  </ol>
                </div>
              </div>
            </div>
          </div>
        </div>


<div class="container-fluid">

    <div class="page-content-wrapper">

        <!-- Loan tipe 1 -->
        <div class="col-xl-12">
            <div class="card" height="20">
          <!--       <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background-color: #fff;">
                    <h6 class="m-0 font-weight-bold" style="color:#000 !important; font-size:18px ;">Portofolio Pembiayaan</h6>

                </div> -->

                <div class="card-body" style="margin-top: -1%;">
                    <!-- <p class="card text-white bg-gradient-primary" style="text-align: center; background-color:#1ba49d;color:#fff; padding: 2%; font-size: 18px;"><b>DASHBOARD PEMBIAYAAN POSISI TANGGAL : <?=  $this->session->userdata('H_1');?></b></p> -->

                    <div class="row align-items-center">
                    <div class="col-xl-12">
                        <div class="dash-info-widget">
                            <div class="col-xl-12 align-items-center">
                                <div class="row">

                                    <div class="col-xl-4 col-md-4">
                                        <div class="card text-white bg-dark">
                                            <div class="card-body">
                                                 <p style="text-align: center;color:#000; font-size: 16px;"><b>DAILY NPF</b></p>

                                                <div id="canvas-holder" style="width:100%; ">

                                                    <canvas id="chart"></canvas>
                                                </div>
                                                <blockquote class="card-bodyquote mb-0" >
                                                    <h1 class="font-size-18 text-dark" style="text-align: center;">
                                                        &nbsp;&nbsp;&nbsp;&nbsp;0%&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b><?= $this->session->userdata('NPF') ?></b> % &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;10%
                                                    </h1>
                                                </blockquote>
                                            </div>
                                        </div>
                                        <p style="text-align: center; background-color:#1ba49d;color:#fff; padding: 3%;"><b>TOP 5 NPF</b></p>
                                        <div id="output" style="margin-top: -2%;"></div>
                                    </div>
                                    
                                    <div class="col-xl-4 col-md-4">
                                        <div class="card text-white bg-dark">
                                            <div class="card-body">
                                                <p style="text-align: center;color:#000;font-size: 16px;"><b>DAILY OS</b></p>
                                                <div id="canvas-holder" style="width:100%">
                                                    <canvas id="chart1"></canvas>
                                                </div>
                                                <blockquote class="card-bodyquote mb-0">
                                                    <h1 class="font-size-18 text-dark" style="text-align: center;">
                                                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;0&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b><?php echo $os; ?></b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 400T
                                                    </h1>
                                                </blockquote>
                                            </div>
                                        </div>
                                        <p style="text-align: center; background-color:#1ba49d;color:#fff; padding: 3%;"><b>TOP 5 OS</b></p>
                                        <div id="output1" style="margin-top: -2%;"></div>
                                    </div>

                                    <div class="col-xl-4 col-md-4">
                                        <div class="card text-white bg-dark">
                                            <div class="card-body">
                                                <p style="text-align: center;color:#000;font-size: 16px;"><b>DAILY DISBURSEMENT</b></p>
                                                <div id="canvas-holder" style="width:100%">
                                                    <canvas id="chart2"></canvas>
                                                </div>
                                                <blockquote class="card-bodyquote mb-0" style="text-transform: uppercase;">
                                                    <h1 class="font-size-18 text-dark" style="text-align: center;">
                                                       &nbsp;&nbsp;0&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<upper><b><?= $pembukaan; ?></b> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 1T

                                                    </h1>
                                                </blockquote>
                                            </div>
                                        </div>
                                        <p style="text-align: center; background-color:#1ba49d;color:#fff; padding: 3%;"><b>TOP 5 DISBURSEMENT</b></p>
                                        <div id="output2" style="margin-top: -2%;"></div>
                                    </div>
                                </div>
                            </div>

                     <!--        <div class="media mt-4 dash-main-border pb-2">
                                <div class="media-body ps-3">
                                    <span style="float: right;
                                    position: initial;margin-right: 3%;">
                                    <i class=""></i>
                                </span>
                                <div id="output_npf" style="margin-top:-5%"></div>
                            </div>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</div> <!-- container-fluid -->
</div>
<?php $this->load->view('componen/foother') ?>
</div>

</div>


<?php $this->load->view('componen/v_script') ?>

<script>
    // loading(10);
    grafik_os();

function grafik_os() {
    var ctx = document.getElementById('chart1').getContext('2d');
    var warna1 = ctx.createLinearGradient(0, 0, 400, 0);
    warna1.addColorStop(0, '#f9ad3c');
    warna1.addColorStop(1, '#1ba49d');
    grafik_npf();

    var config = new Chart(ctx, {
        type: 'gauge',
        data: {
            // labels: ["Lancar", "DPK", "Kurang Lancar", "Diragukan", "Macet"],
            datasets: [{
                label: "Outstanding",
                data: [400000000000000],
                value: <?= trim($os_rill)?> ,
                // minValue: 0,
                backgroundColor: warna1,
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
                    color: 'black',
                    font: {
                        size: 10,
                        weight: 'bold'
                    }
                }
            }
        }
    });}
function grafik_npf() {
    var ctx = document.getElementById('chart').getContext('2d');
    var warna1 = ctx.createLinearGradient(0, 0, 350, 0);
    warna1.addColorStop(0, '#1ba49d');
    warna1.addColorStop(0.5, 'orange');
    warna1.addColorStop(1, 'red');
    grafik_disbur();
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
function grafik_disbur() {
    var ctx = document.getElementById('chart2').getContext('2d');
    var warna1 = ctx.createLinearGradient(0, 0, 400, 0);
    warna1.addColorStop(0, '#f9ad3c');
    warna1.addColorStop(1, '#1ba49d');

    var config = new Chart(ctx, {
        type: 'gauge',
        data: {
            // labels: ["Lancar", "DPK", "Kurang Lancar", "Diragukan", "Macet"],
            datasets: [{
                label: "Current Appeal Risk",
                data: [1000000000000],
                value: <?= $pembukaan_rill?> ,
                // minValue: 0,
                backgroundColor: warna1,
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
                    color: 'black',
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
        return number_format(a, 2) + ' rb'
    }
    if (value < 1000000000) {
        var a = value / 1000000;
        return number_format(a, 2) + ' jt'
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
                }else if(uri == 'top_os'){
                    run_top('top_pencairan','output2');
                    $('#output1').html(output.output);
                }else{
                    $('#output2').html(output.output);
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