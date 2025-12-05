<!doctype html>
<html lang="en">
<?php $this->load->view('componen/v_head') ?>

<style>
    #customers {
        font-family: Arial, Helvetica, sans-serif;
        border-collapse: collapse;
        width: 100%;
    }

    #customers td,
    #customers th {
        border: 1px solid #ddd;
        padding: 8px;
    }

    #customers tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    #customers tr:hover {
        background-color: #ddd;
    }

    #customers th {
        padding-top: 12px;
        padding-bottom: 12px;
        text-align: left;
        background-color: #04AA6D;
        color: white;
    }
	

</style>

<body class="sidebar-enable vertical-collpsed">

    <div id="layout-wrapper">
        <?php $this->load->view('componen/v_header') ?>

        <?php $this->load->view('componen/v_menu') ?>

        <div class="main-content">

            <div class="page-content">

                <!-- start page title -->
                <?php $this->load->view('componen/page_tittle_box_qris') ?>

                <!-- <div class="page-title-box"  style="background-color:#f9ad3c;padding: 4px 15px;margin-top: -2%;"> -->
                <!-- </div> -->
                <!-- end page title -->


                <div class="container-fluid">

                    <div class="page-content-wrapper">

                        <!-- DPK tipe 1 -->
                        <div class="col-xl-12">
                            <div class="card" height="20">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background-color: #fff;">
                                    <h6 class="m-0 font-weight-bold" style="color:#000 !important; font-size:18px ;">Transaksi QRIS</h6>

                                </div>

                                <div class="card-body" style="margin-top: -3%;">

                                    <div class="row align-items-center">

                                        <div class="col-xl-4">

                                            <div>
                                                <canvas id="dpk-chart" width="50"></canvas>
                                                <?=
                                                //Inisialisasi nilai variabel awal
                                                $nama_akad = "";
                                                $jumlah = null;
                                                $jumlah2 = null;
                                                $jumlah3 = null;
                                                foreach ($qris_sum_issuer as $item) {
                                                    $jur = $item->PERIODE;
                                                    $nama_akad .= "'$jur'" . ", ";
                                                    $jum = $item->JML_TRX;
                                                    $jumlah .= "$jum" . ", ";
													//var_dump($jumlah);
                                                    // die();
                                                }
                                                ?>

                                                <script>
                                                    var ctx = document.getElementById('dpk-chart').getContext('2d');
                                                    // var warna1 = ctx.createLinearGradient(0, 0, 0, 600);
                                                    // warna1.addColorStop(0, 'purple');
                                                    // warna1.addColorStop(1, '#13aba4');
                                                    // var warna2 = ctx.createLinearGradient(0, 0, 0, 600);
                                                    // warna2.addColorStop(0, 'purple');
                                                    // warna2.addColorStop(1, '#f9ad3c');
                                                    // var warna3 = ctx.createLinearGradient(0, 0, 0, 600);
                                                    // warna3.addColorStop(0, 'red');
                                                    // warna3.addColorStop(1, 'blue');
                                                    var chart = new Chart(ctx, {
                                                        // The type of chart we want to create
                                                        type: 'bar',
                                                        data: {
                                                            labels: [<?= $nama_akad; ?>],
                                                            datasets: [{
                                                                label: 'Jumlah Transaksi ISSUER ONLY',
                                                                data: [<?= $jumlah; ?>],
                                                                //backgroundColor: warna1
																 backgroundColor: '#f9ad3c'
                                                                //backgroundColor: ['#bbb', '#f9ad3c', '#13aba4', '#50a5f1']
                                                                // borderColor: 'rgb(255, 159, 64)',
                                                                // borderWidth: 1
                                                            }
																]
                                                        },
                                                        // Configuration options go here
                                                        options: {
                                                            cornerRadius: 50,
                                                            responsive: true,
                                                            maintainAspectRatio: true,
                                                            plugins: {
                                                                legend: {
                                                                    position: 'top',
                                                                    labels: {
                                                                        boxWidth: 10,
                                                                        fontSize: 8,
                                                                        fontStyle: 'bold',
                                                                        fontColor: '#222'
                                                                    }
                                                                },
                                                                title: {
                                                                    display: true,
                                                                }
                                                            }
                                                        }
                                                    });
                                                </script>

                                            </div>

                                        </div>
										
										
										<div class="col-xl-4">

                                            <div>
                                                <canvas id="dpk-chart2" width="50"></canvas>
                                                <?=
                                                //Inisialisasi nilai variabel awal
                                                $nama_akad = "";
                                                $jumlah = null;
                                                $jumlah2 = null;
                                                $jumlah3 = null;
                                                foreach ($qris_sum_acqiss as $item) {
                                                    $jur = $item->PERIODE;
                                                    $nama_akad .= "'$jur'" . ", ";
                                                    $jum = $item->JML_TRX;
                                                    $jumlah .= "$jum" . ", ";
													//var_dump($jumlah);
                                                    // die();
                                                }
                                                ?>

                                                <script>
                                                    var ctx = document.getElementById('dpk-chart2').getContext('2d');
                                                    // var warna1 = ctx.createLinearGradient(0, 0, 0, 600);
                                                    // warna1.addColorStop(0, 'purple');
                                                    // warna1.addColorStop(1, '#13aba4');
                                                    // var warna2 = ctx.createLinearGradient(0, 0, 0, 600);
                                                    // warna2.addColorStop(0, 'purple');
                                                    // warna2.addColorStop(1, '#f9ad3c');
                                                    // var warna3 = ctx.createLinearGradient(0, 0, 0, 600);
                                                    // warna3.addColorStop(0, 'red');
                                                    // warna3.addColorStop(1, 'blue');
                                                    var chart = new Chart(ctx, {
                                                        // The type of chart we want to create
                                                        type: 'bar',
                                                        data: {
                                                            labels: [<?= $nama_akad; ?>],
                                                            datasets: [{
                                                                label: 'Jumlah Transaksi ACQ & ISSUER',
                                                                data: [<?= $jumlah; ?>],
                                                                //backgroundColor: warna1
																 backgroundColor: '#13aba4'
                                                                //backgroundColor: ['#bbb', '#f9ad3c', '#13aba4', '#50a5f1']
                                                                // borderColor: 'rgb(255, 159, 64)',
                                                                // borderWidth: 1
                                                            }
																]
                                                        },
                                                        // Configuration options go here
                                                        options: {
                                                            cornerRadius: 50,
                                                            responsive: true,
                                                            maintainAspectRatio: true,
                                                            plugins: {
                                                                legend: {
                                                                    position: 'top',
                                                                    labels: {
                                                                        boxWidth: 10,
                                                                        fontSize: 8,
                                                                        fontStyle: 'bold',
                                                                        fontColor: '#222'
                                                                    }
                                                                },
                                                                title: {
                                                                    display: true,
                                                                }
                                                            }
                                                        }
                                                    });
                                                </script>

                                            </div>

                                        </div>
										
										
										<div class="col-xl-4">

                                            <div>
                                                <canvas id="dpk-chart3" width="50"></canvas>
                                                <?=
                                                //Inisialisasi nilai variabel awal
                                                $nama_akad = "";
                                                $jumlah = null;
                                                $jumlah2 = null;
                                                $jumlah3 = null;
                                                foreach ($qris_sum_acq as $item) {
                                                    $jur = $item->PERIODE;
                                                    $nama_akad .= "'$jur'" . ", ";
                                                    $jum = $item->JML_TRX;
                                                    $jumlah .= "$jum" . ", ";
													//var_dump($jumlah);
                                                    // die();
                                                }
                                                ?>

                                                <script>
                                                    var ctx = document.getElementById('dpk-chart3').getContext('2d');
                                                    // var warna1 = ctx.createLinearGradient(0, 0, 0, 600);
                                                    // warna1.addColorStop(0, 'purple');
                                                    // warna1.addColorStop(1, '#13aba4');
                                                    // var warna2 = ctx.createLinearGradient(0, 0, 0, 600);
                                                    // warna2.addColorStop(0, 'purple');
                                                    // warna2.addColorStop(1, '#f9ad3c');
                                                    // var warna3 = ctx.createLinearGradient(0, 0, 0, 600);
                                                    // warna3.addColorStop(0, 'red');
                                                    // warna3.addColorStop(1, 'blue');
                                                    var chart = new Chart(ctx, {
                                                        // The type of chart we want to create
                                                        type: 'bar',
                                                        data: {
                                                            labels: [<?= $nama_akad; ?>],
                                                            datasets: [{
                                                                label: 'Jumlah Transaksi ACQ ONLY',
                                                                data: [<?= $jumlah; ?>],
                                                                //backgroundColor: warna1
																 backgroundColor: '#50a5f1'
                                                                //backgroundColor: ['#bbb', '#f9ad3c', '#13aba4', '#50a5f1']
                                                                // borderColor: 'rgb(255, 159, 64)',
                                                                // borderWidth: 1
                                                            }
																]
                                                        },
                                                        // Configuration options go here
                                                        options: {
                                                            cornerRadius: 50,
                                                            responsive: true,
                                                            maintainAspectRatio: true,
                                                            plugins: {
                                                                legend: {
                                                                    position: 'top',
                                                                    labels: {
                                                                        boxWidth: 10,
                                                                        fontSize: 8,
                                                                        fontStyle: 'bold',
                                                                        fontColor: '#222'
                                                                    }
                                                                },
                                                                title: {
                                                                    display: true,
                                                                }
                                                            }
                                                        }
                                                    });
                                                </script>

                                            </div>

                                        </div>

                                    </div>


                                </div>
                            </div>
                        </div>
						
						<div class="col-xl-12">
                            <div class="card" height="20">
	<div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background-color: #fff;">
                                    <h6 class="m-0 font-weight-bold" style="color:#000 !important; font-size:18px ;">Jenis Transaksi QRIS</h6>

                                </div>

                                <div class="card-body" style="margin-top: -3%;">

                                    <div class="row align-items-center">

                                        <div class="col-xl-6">

                                            <div>
                                                <canvas id="npf-akad"> </canvas>
                                                        <?=
                                                        //Inisialisasi nilai variabel awal
                                                        $akad = "";
                                                        $npf = null;

                                                        foreach ($qris_sum_jenis as $npfakad) {
                                                            $jurgiro = $npfakad->JENIS_TRX;
                                                            $akad .= "'$jurgiro'" . ", ";
                                                            $jumsaldogiro = $npfakad->JML_TRX;
                                                            $npf .= "$jumsaldogiro" . ", ";
                                                        }

                                                        ?>
                                                        <script>
                                                            var ctx = document.getElementById('npf-akad').getContext('2d');
                                                            var chart = new Chart(ctx, {
                                                                // The type of chart we want to create
                                                                type: 'pie',
                                                                data: {
                                                                    labels: [<?= $akad; ?>],
                                                                    datasets: [{
                                                                        label: 'OS',
                                                                        data: [<?= $npf; ?>],
                                                                        backgroundColor: ['#525ce5', '#34c38f', '#50a5f1', '#f1b44c', '#f46a6a', '#343a40', '#74788d']
                                                                    }]
                                                                },
                                                                // Configuration options go here
                                                                options: {
                                                                    // cornerRadius: 50,
                                                                    responsive: true,
                                                                    maintainAspectRatio: true,
                                                                    plugins: {

                                                                        legend: {
                                                                            display: false,
                                                                            position: 'top',
                                                                            labels: {
                                                                                boxWidth: 10,
                                                                                fontSize: 8,
                                                                                fontStyle: 'bold',
                                                                                fontColor: '#222'
                                                                            }
                                                                        },
                                                                        title: {
                                                                            display: false,
                                                                        }
                                                                    }
                                                                }
                                                            });
                                                        </script>

                                            </div>

                                        </div>

                                        <div class=" col-xl-6">
                                            <div class="dash-info-widget">

                                                <div class="media mt-4 dash-main-border pb-2">

                                                    <div class="media-body ps-3">
													
													<p>ISSUER ONLY</p>

                                                        <canvas id="qris_issuer" height="70"> </canvas>
                                                        <?=
                                                        //Inisialisasi nilai variabel awal
                                                        $harideposito = "";
                                                        $jumlahsaldodeposito = null;


                                                        foreach ($qris_issuer as $depo) {
                                                            $jurdeposito = $depo->TRX_DATE;
                                                            $harideposito .= "'$jurdeposito'" . ", ";
                                                            $jumsaldodeposito = $depo->JML_TRX;
                                                            $jumlahsaldodeposito .= "$jumsaldodeposito" . ", ";
                                                        }

                                                        ?>
                                                        <script>
                                                            var ctx = document.getElementById('qris_issuer').getContext('2d');
                                                            var warna1 = ctx.createLinearGradient(0, 0, 0, 700);

                                                            var chart = new Chart(ctx, {
                                                                // The type of chart we want to create
                                                                type: 'line',
                                                                data: {
                                                                    labels: [<?= $harideposito; ?>],
                                                                    datasets: [{
                                                                        label: 'Jml Transaksi',
                                                                        data: [<?= $jumlahsaldodeposito; ?>],
                                                                        fill: false,
                                                                        borderColor: '#50a5f1',
                                                                        tension: 0.3
                                                                    }]
                                                                },
                                                                // Configuration options go here
                                                                options: {
                                                                    responsive: true,
                                                                    legend: {
                                                                        display: false
                                                                    },
                                                                    tooltips: {
                                                                         enabled: true,
                                                                         titleAlign: 'top',
                bodyAlign: 'top'
                                                                    },
                                                                    scales: {
                                                                        xAxes: [{
                                                                            display: true //this will remove all the x-axis grid lines
                                                                        }],
                                                                        yAxes: [{
                                                                            display: true //this will remove all the x-axis grid lines
                                                                        }]
                                                                    }
                                                                }
                                                            });
                                                        </script>
                                                    </div>
                                                </div>

                                                <div class="media mt-4 dash-main-border pb-2">

                                                    <div class="media-body ps-3">
													
													<p>ACQ & ISSUER</p>

                                                        <canvas id="qris_acqiss" height="70"> </canvas>
                                                        <?=
                                                        //Inisialisasi nilai variabel awal
                                                        $harideposito = "";
                                                        $jumlahsaldodeposito = null;


                                                        foreach ($qris_acqiss as $depo) {
                                                            $jurdeposito = $depo->TRX_DATE;
                                                            $harideposito .= "'$jurdeposito'" . ", ";
                                                            $jumsaldodeposito = $depo->JML_TRX;
                                                            $jumlahsaldodeposito .= "$jumsaldodeposito" . ", ";
                                                        }

                                                        ?>
                                                        <script>
                                                            var ctx = document.getElementById('qris_acqiss').getContext('2d');
                                                            var warna1 = ctx.createLinearGradient(0, 0, 0, 700);

                                                            var chart = new Chart(ctx, {
                                                                // The type of chart we want to create
                                                                type: 'line',
                                                                data: {
                                                                    labels: [<?= $harideposito; ?>],
                                                                    datasets: [{
                                                                        label: 'Jml Transaksi',
                                                                        data: [<?= $jumlahsaldodeposito; ?>],
                                                                        fill: false,
                                                                        borderColor: '#13aba4',
                                                                        tension: 0.3
                                                                    }]
                                                                },
                                                                // Configuration options go here
                                                                options: {
                                                                    responsive: true,
                                                                    legend: {
                                                                        display: false
                                                                    },
                                                                    tooltips: {
                                                                         enabled: true,
                                                                         titleAlign: 'top',
                bodyAlign: 'top'
                                                                    },
                                                                    scales: {
                                                                        xAxes: [{
                                                                            display: true //this will remove all the x-axis grid lines
                                                                        }],
                                                                        yAxes: [{
                                                                            display: true //this will remove all the x-axis grid lines
                                                                        }]
                                                                    }
                                                                }
                                                            });
                                                        </script>
                                                    </div>
                                                </div>

                                                <div class="media mt-4 dash-main-border pb-2">

                                                    <div class="media-body ps-3 ">
													
													<p>ACQ ONLY</p>
													
                                                        <canvas id="qris_acq" height="70"> </canvas>
                                                        <?=
                                                        //Inisialisasi nilai variabel awal
                                                        $harideposito = "";
                                                        $jumlahsaldodeposito = null;


                                                        foreach ($qris_acq as $depo) {
                                                            $jurdeposito = $depo->TRX_DATE;
                                                            $harideposito .= "'$jurdeposito'" . ", ";
                                                            $jumsaldodeposito = $depo->JML_TRX;
                                                            $jumlahsaldodeposito .= "$jumsaldodeposito" . ", ";
                                                        }

                                                        ?>
                                                        <script>
                                                            var ctx = document.getElementById('qris_acq').getContext('2d');
                                                            var warna1 = ctx.createLinearGradient(0, 0, 0, 700);

                                                            var chart = new Chart(ctx, {
                                                                // The type of chart we want to create
                                                                type: 'line',
                                                                data: {
                                                                    labels: [<?= $harideposito; ?>],
                                                                    datasets: [{
                                                                        label: 'Jml Transaksi',
                                                                        data: [<?= $jumlahsaldodeposito; ?>],
                                                                        fill: false,
                                                                        borderColor: '#f9ad3c',
                                                                        tension: 0.3
                                                                    }]
                                                                },
                                                                // Configuration options go here
                                                                options: {
                                                                    responsive: true,
                                                                    legend: {
                                                                        display: false
                                                                    },
                                                                    tooltips: {
                                                                         enabled: true,
                                                                         titleAlign: 'top',
                bodyAlign: 'top'
                                                                    },
                                                                    scales: {
                                                                        xAxes: [{
                                                                            display: true //this will remove all the x-axis grid lines
                                                                        }],
                                                                        yAxes: [{
                                                                            display: true //this will remove all the x-axis grid lines
                                                                        }]
                                                                    }
                                                                }
                                                            });
                                                        </script>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>


                                    </div>


                                </div>
                            </div>
                        </div>


                    </div> <!-- container-fluid -->

                </div>




                <!-- End Page-content -->


                <?php $this->load->view('componen/foother') ?>
            </div>

        </div>



        <?php $this->load->view('componen/v_script') ?>

</body>

</html>