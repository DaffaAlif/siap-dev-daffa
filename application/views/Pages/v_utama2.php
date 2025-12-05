<!doctype html>
<html lang="en">
<?php $this->load->view('componen/v_head') ?>

<body>

    <div id="layout-wrapper">
        <?php $this->load->view('componen/v_header') ?>

        <?php $this->load->view('componen/v_menu') ?>

        <div class="main-content">

            <div class="page-content">

                <!-- start page title -->
                <?php $this->load->view('componen/page_tittle_box') ?>

                <!-- <div class="page-title-box"  style="background-color:#f9ad3c;padding: 4px 15px;margin-top: -2%;"> -->
                <!-- </div> -->
                <!-- end page title -->


                <div class="container-fluid">

                    <div class="page-content-wrapper">

                        <!-- DPK tipe 1 -->
                        <div class="col-xl-12">
                            <div class="card" height="20">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background-color: #fff;">
                                    <h6 class="m-0 font-weight-bold" style="color:#000 !important; font-size:18px ;">Portofolio DPK</h6>

                                </div>

                                <div class="card-body" style="margin-top: -3%;">

                                    <div class="row align-items-center">

                                        <div class="col-xl-8">

                                            <div>
                                                <canvas id="dpk-chart" width="50"></canvas>
                                                <?=
                                                //Inisialisasi nilai variabel awal
                                                $nama_akad = "";
                                                $jumlah = null;
                                                $jumlah2 = null;
                                                $jumlah3 = null;
                                                foreach ($hasil as $item) {
                                                    $jur = $item->jenis;
                                                    $nama_akad .= "'$jur'" . ", ";
                                                    $jum = $item->h1;
                                                    $jumlah .= "$jum" . ", ";
                                                }
                                                foreach ($hasil2 as $item2) {
                                                    $jum2 = $item2->h2;
                                                    $jumlah2 .= "$jum2" . ", ";
                                                    // var_dump($jumlah);
                                                    // die();
                                                }
                                                foreach ($lm as $item3) {
                                                    $jum3 = $item3->lm;
                                                    $jumlah3 .= "$jum3" . ", ";
                                                    // var_dump($jumlah);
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
                                                                    label: 'Last Month',
                                                                    data: [<?= $jumlah3; ?>],
                                                                    //backgroundColor: warna1
                                                                    backgroundColor: '#bbb'
                                                                    // borderColor: 'rgb(255, 159, 64)',
                                                                    // borderWidth: 1
                                                                }, {
                                                                    label: 'Day-2',
                                                                    data: [<?= $jumlah2; ?>],
                                                                    //backgroundColor: warna2
                                                                    backgroundColor: '#f9ad3c'
                                                                    // borderColor: 'rgb(255, 159, 64)',
                                                                    // borderWidth: 1
                                                                },
                                                                {
                                                                    label: 'Day-1',
                                                                    data: [<?= $jumlah; ?>],
                                                                    //backgroundColor: warna3
                                                                    backgroundColor: '#13aba4'
                                                                    // borderColor: 'rgb(75, 192, 192)',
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

                                        <div class=" col-xl-4">
                                            <div class="dash-info-widget">

                                                <div class="col-xl-12">
                                                    <div class="row">
                                                        <div class="col-xl-6 col-md-6">
                                                            <div class="card text-white bg-gradient-primary">
                                                                <div class="card-body">
                                                                    <blockquote class="card-bodyquote mb-0">
                                                                        <h1 class="font-size-16 text-white"><b>CASA : <?php echo $casa['casa']; ?></b> % </h1>

                                                                    </blockquote>
                                                                </div>
                                                            </div>


                                                        </div>

                                                        <div class="col-xl-6 col-md-6">
                                                            <div class="card text-white bg-gradient-primary">
                                                                <div class="card-body">
                                                                    <blockquote class="card-bodyquote mb-0">
                                                                        <h1 class="font-size-16 text-white"><b>FDR : <?php echo $fdr['fdr']; ?></b> % </h1>

                                                                    </blockquote>
                                                                </div>
                                                            </div>


                                                        </div>
                                                    </div>


                                                </div>

                                                <div class="media mt-4 dash-main-border pb-2">

                                                    <div class="media-body ps-3">
                                                        <h6 class="font-size-16">Deposito : <b><?php echo number_format($dep['deposito']); ?> M</b>
                                                            <?php

                                                            if ($dep['deposito'] > $deph2['deposito']) {
                                                                $kenaikan = round((($dep['deposito'] - $deph2['deposito']) / $dep['deposito']) * 100, 2);
                                                                echo ' <span class="badge badge-pill badge-soft-success font-size-13"><i class="fas fa-arrow-up"></i> ' . $kenaikan . ' %</span>';
                                                            }

                                                            if ($dep['deposito'] < $deph2['deposito']) {
                                                                $kenaikan = round((($dep['deposito'] - $deph2['deposito']) / $dep['deposito']) * 100, 2);
                                                                echo ' <span class="badge badge-pill badge-soft-danger font-size-13"><i class="fas fa-arrow-down"></i> ' . $kenaikan . ' %</span>';
                                                            }

                                                            ?>
                                                        </h6>

                                                        <canvas id="depo-chart" height="50"> </canvas>
                                                        <?=
                                                        //Inisialisasi nilai variabel awal
                                                        $harideposito = "";
                                                        $jumlahsaldodeposito = null;


                                                        foreach ($deposito as $depo) {
                                                            $jurdeposito = $depo->as_of_dt;
                                                            $harideposito .= "'$jurdeposito'" . ", ";
                                                            $jumsaldodeposito = $depo->saldo;
                                                            $jumlahsaldodeposito .= "$jumsaldodeposito" . ", ";
                                                        }

                                                        ?>
                                                        <script>
                                                            var ctx = document.getElementById('depo-chart').getContext('2d');
                                                            var warna1 = ctx.createLinearGradient(0, 0, 0, 700);

                                                            var chart = new Chart(ctx, {
                                                                // The type of chart we want to create
                                                                type: 'line',
                                                                data: {
                                                                    labels: [<?= $harideposito; ?>],
                                                                    datasets: [{
                                                                        label: 'Saldo',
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
                                                                        enabled: true
                                                                    },
                                                                    scales: {
                                                                        xAxes: [{
                                                                            display: false //this will remove all the x-axis grid lines
                                                                        }],
                                                                        yAxes: [{
                                                                            display: false //this will remove all the x-axis grid lines
                                                                        }]
                                                                    }
                                                                }
                                                            });
                                                        </script>
                                                    </div>
                                                </div>

                                                <div class="media mt-4 dash-main-border pb-2">

                                                    <div class="media-body ps-3">
                                                        <h6 class="font-size-16">Giro : <b><?php echo number_format($gir['giro']); ?> M</b>
                                                            <?php

                                                            if ($gir['giro'] > $girh2['giro']) {
                                                                $kenaikan = round((($gir['giro'] - $girh2['giro']) / $gir['giro']) * 100, 2);
                                                                echo ' <span class="badge badge-pill badge-soft-success font-size-13"><i class="fas fa-arrow-up"></i> ' . $kenaikan . ' %</span>';
                                                            }

                                                            if ($gir['giro'] < $girh2['giro']) {
                                                                $kenaikan = round((($gir['giro'] - $girh2['giro']) / $gir['giro']) * 100, 2);
                                                                echo ' <span class="badge badge-pill badge-soft-danger font-size-13"><i class="fas fa-arrow-down"></i> ' . $kenaikan . ' %</span>';
                                                            }


                                                            ?>

                                                        </h6>

                                                        <canvas id="giro-chart" height="50"> </canvas>
                                                        <?=
                                                        //Inisialisasi nilai variabel awal
                                                        $harigiro = "";
                                                        $jumlahsaldogiro = null;


                                                        foreach ($giro as $gir) {
                                                            $jurgiro = $gir->as_of_dt;
                                                            $harigiro .= "'$jurgiro'" . ", ";
                                                            $jumsaldogiro = $gir->saldo;
                                                            $jumlahsaldogiro .= "$jumsaldogiro" . ", ";
                                                        }

                                                        ?>
                                                        <script>
                                                            var ctx = document.getElementById('giro-chart').getContext('2d');
                                                            var warna1 = ctx.createLinearGradient(0, 0, 0, 700);

                                                            var chart = new Chart(ctx, {
                                                                // The type of chart we want to create
                                                                type: 'line',
                                                                data: {
                                                                    labels: [<?= $harigiro; ?>],
                                                                    datasets: [{
                                                                        label: 'Saldo',
                                                                        data: [<?= $jumlahsaldogiro; ?>],
                                                                        fill: false,
                                                                        // borderColor: 'rgb(75, 192, 192)',
                                                                        borderColor: '#f9ad3c',
                                                                        tension: 0.3
                                                                    }]
                                                                },
                                                                // Configuration options go here
                                                                options: {
                                                                    responsive: true,
                                                                    maintainAspectRatio: true,
                                                                    legend: {
                                                                        display: false
                                                                    },
                                                                    tooltips: {
                                                                        enabled: true
                                                                    },
                                                                    scales: {
                                                                        xAxes: [{
                                                                            display: false //this will remove all the x-axis grid lines
                                                                        }],
                                                                        yAxes: [{
                                                                            display: false //this will remove all the x-axis grid lines
                                                                        }]
                                                                    }

                                                                }
                                                            });
                                                        </script>
                                                    </div>
                                                </div>

                                                <div class="media mt-4 dash-main-border pb-2">

                                                    <div class="media-body ps-3 ">
                                                        <h6 class="font-size-16">Tabungan : <b><?php echo number_format($tab['tabungan']); ?> M</b>
                                                            <?php

                                                            if ($tab['tabungan'] > $tabh2['tabungan']) {
                                                                $kenaikan = round((($tab['tabungan'] - $tabh2['tabungan']) / $tab['tabungan']) * 100, 2);
                                                                echo ' <span class="badge badge-pill badge-soft-success font-size-13"><i class="fas fa-arrow-up"></i> ' . $kenaikan . ' %</span>';
                                                            }

                                                            if ($tab['tabungan'] < $tabh2['tabungan']) {
                                                                $kenaikan = round((($tab['tabungan'] - $tabh2['tabungan']) / $tab['tabungan']) * 100, 2);
                                                                echo ' <span class="badge badge-pill badge-soft-danger font-size-13"><i class="fas fa-arrow-down"></i> ' . $kenaikan . ' %</span>';
                                                            }


                                                            ?>

                                                        </h6>

                                                        <canvas id="tabungan-chart" height="50"> </canvas>
                                                        <?=
                                                        //Inisialisasi nilai variabel awal
                                                        $hari = "";
                                                        $jumlahsaldo = null;
                                                        // foreach ($hasil as $item) {
                                                        //     $jur = $item->jenis;
                                                        //     $nama_akad .= "'$jur'" . ", ";
                                                        //     $jum = $item->h1;
                                                        //     $jumlah .= "$jum" . ", ";
                                                        // }

                                                        foreach ($tabungan as $tab) {
                                                            $jur = $tab->as_of_dt;
                                                            $hari .= "'$jur'" . ", ";
                                                            $jumsaldo = $tab->saldo;
                                                            $jumlahsaldo .= "$jumsaldo" . ", ";
                                                        }

                                                        ?>
                                                        <script>
                                                            var ctx = document.getElementById('tabungan-chart').getContext('2d');

                                                            var chart = new Chart(ctx, {
                                                                // The type of chart we want to create
                                                                type: 'line',
                                                                data: {
                                                                    labels: [<?= $hari; ?>],
                                                                    datasets: [{
                                                                        label: 'Saldo',
                                                                        data: [<?= $jumlahsaldo; ?>],
                                                                        fill: false,
                                                                        borderColor: '#bbb',
                                                                        tension: 0.3
                                                                    }]
                                                                },
                                                                // Configuration options go here
                                                                options: {
                                                                    legend: {
                                                                        display: false
                                                                    },
                                                                    tooltips: {
                                                                        enabled: true
                                                                    },
                                                                    scales: {
                                                                        xAxes: [{
                                                                            display: false //this will remove all the x-axis grid lines
                                                                        }],
                                                                        yAxes: [{
                                                                            display: false //this will remove all the x-axis grid lines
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

                        <!-- DPK tipe 2 -->
                        <!-- <div class="col-xl-12">
                            <div class="card" height="20">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background-color: #fff;">
                                    <h6 class="m-0 font-weight-bold text-primary" style="color:#000 !important;">Portofolio DPK</h6>

                                </div>

                                <div class="card-body" style="margin-top: -3%;">

                                    <div class="row align-items-center">

                                        <div class=" col-xl-4">
                                            <div class="dash-info-widget">

                                                <div class="media mt-4 dash-main-border pb-2">

                                                    <div class="media-body ps-3">
                                                        <h6 class="font-size-16">Deposito : <b>109,673 M</b></h6>

                                                        <canvas id="depo-chart2" height="50"> </canvas>
                                                        <?=
                                                        //Inisialisasi nilai variabel awal
                                                        $harideposito2 = "";
                                                        $jumlahsaldodeposito2 = null;


                                                        foreach ($deposito as $depo2) {
                                                            $jurdeposito2 = $depo2->as_of_dt;
                                                            $harideposito2 .= "'$jurdeposito2'" . ", ";
                                                            $jumsaldodeposito2 = $depo2->saldo;
                                                            $jumlahsaldodeposito2 .= "$jumsaldodeposito2" . ", ";
                                                        }

                                                        ?>
                                                        <script>
                                                            var ctx = document.getElementById('depo-chart2').getContext('2d');
                                                            var warna1 = ctx.createLinearGradient(0, 0, 0, 700);
                                                            warna1.addColorStop(0, '#258391');
                                                            warna1.addColorStop(1, '#13aba4');
                                                            var warna2 = ctx.createLinearGradient(0, 0, 0, 600);
                                                            warna2.addColorStop(0, 'orange');
                                                            warna2.addColorStop(1, 'purple');
                                                            var warna3 = ctx.createLinearGradient(0, 0, 0, 600);
                                                            warna3.addColorStop(0, 'red');
                                                            warna3.addColorStop(1, 'blue');
                                                            var chart = new Chart(ctx, {
                                                                // The type of chart we want to create
                                                                type: 'line',
                                                                data: {
                                                                    labels: [<?= $harideposito2; ?>],
                                                                    datasets: [{
                                                                        label: 'Saldo',
                                                                        data: [<?= $jumlahsaldodeposito2; ?>],
                                                                        fill: false,
                                                                        borderColor: warna1,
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
                                                                        enabled: true
                                                                    },
                                                                    scales: {
                                                                        xAxes: [{
                                                                            display: false //this will remove all the x-axis grid lines
                                                                        }],
                                                                        yAxes: [{
                                                                            display: false //this will remove all the x-axis grid lines
                                                                        }]
                                                                    }
                                                                }
                                                            });
                                                        </script>
                                                    </div>
                                                </div>

                                                <div class="media mt-4 dash-main-border pb-2">

                                                    <div class="media-body ps-3">
                                                        <h6 class="font-size-16">Giro : <b>45,588 M</b></h6>

                                                        <canvas id="giro-chart2" height="50"> </canvas>
                                                        <?=
                                                        //Inisialisasi nilai variabel awal
                                                        $harigiro2 = "";
                                                        $jumlahsaldogiro2 = null;


                                                        foreach ($giro as $gir2) {
                                                            $jurgiro2 = $gir2->as_of_dt;
                                                            $harigiro2 .= "'$jurgiro2'" . ", ";
                                                            $jumsaldogiro2 = $gir2->saldo;
                                                            $jumlahsaldogiro2 .= "$jumsaldogiro2" . ", ";
                                                        }

                                                        ?>
                                                        <script>
                                                            var ctx = document.getElementById('giro-chart2').getContext('2d');
                                                            var warna1 = ctx.createLinearGradient(0, 0, 0, 700);
                                                            warna1.addColorStop(0, '#258391');
                                                            warna1.addColorStop(1, '#13aba4');
                                                            var warna2 = ctx.createLinearGradient(0, 0, 0, 600);
                                                            warna2.addColorStop(0, 'orange');
                                                            warna2.addColorStop(1, 'purple');
                                                            var warna3 = ctx.createLinearGradient(0, 0, 0, 600);
                                                            warna3.addColorStop(0, 'red');
                                                            warna3.addColorStop(1, 'blue');
                                                            var chart = new Chart(ctx, {
                                                                // The type of chart we want to create
                                                                type: 'line',
                                                                data: {
                                                                    labels: [<?= $harigiro2; ?>],
                                                                    datasets: [{
                                                                        label: 'Saldo',
                                                                        data: [<?= $jumlahsaldogiro2; ?>],
                                                                        fill: false,
                                                                        // borderColor: 'rgb(75, 192, 192)',
                                                                        borderColor: warna2,
                                                                        tension: 0.3
                                                                    }]
                                                                },
                                                                // Configuration options go here
                                                                options: {
                                                                    responsive: true,
                                                                    maintainAspectRatio: true,
                                                                    legend: {
                                                                        display: false
                                                                    },
                                                                    tooltips: {
                                                                        enabled: true
                                                                    },
                                                                    scales: {
                                                                        xAxes: [{
                                                                            display: false //this will remove all the x-axis grid lines
                                                                        }],
                                                                        yAxes: [{
                                                                            display: false //this will remove all the x-axis grid lines
                                                                        }]
                                                                    }

                                                                }
                                                            });
                                                        </script>
                                                    </div>
                                                </div>

                                                <div class="media mt-4 dash-main-border pb-2">

                                                    <div class="media-body ps-3">
                                                        <h6 class="font-size-16">Tabungan : <b>100,00 M</b></h6>

                                                        <canvas id="tabungan-chart2" height="50"> </canvas>
                                                        <?=
                                                        //Inisialisasi nilai variabel awal
                                                        $hari2 = "";
                                                        $jumlahsaldo2 = null;
                                                        // foreach ($hasil as $item) {
                                                        //     $jur = $item->jenis;
                                                        //     $nama_akad .= "'$jur'" . ", ";
                                                        //     $jum = $item->h1;
                                                        //     $jumlah .= "$jum" . ", ";
                                                        // }

                                                        foreach ($tabungan as $tab2) {
                                                            $jur2 = $tab2->as_of_dt;
                                                            $hari2 .= "'$jur2'" . ", ";
                                                            $jumsaldo2 = $tab2->saldo;
                                                            $jumlahsaldo2 .= "$jumsaldo2" . ", ";
                                                        }

                                                        ?>
                                                        <script>
                                                            var ctx = document.getElementById('tabungan-chart2').getContext('2d');
                                                            var warna1 = ctx.createLinearGradient(0, 0, 0, 700);
                                                            warna1.addColorStop(0, '#258391');
                                                            warna1.addColorStop(1, '#13aba4');
                                                            var warna2 = ctx.createLinearGradient(0, 0, 0, 600);
                                                            warna2.addColorStop(0, 'orange');
                                                            warna2.addColorStop(1, 'purple');
                                                            var warna3 = ctx.createLinearGradient(0, 0, 0, 600);
                                                            warna3.addColorStop(0, 'red');
                                                            warna3.addColorStop(1, 'blue');
                                                            var chart = new Chart(ctx, {
                                                                // The type of chart we want to create
                                                                type: 'line',
                                                                data: {
                                                                    labels: [<?= $hari2; ?>],
                                                                    datasets: [{
                                                                        label: 'Saldo',
                                                                        data: [<?= $jumlahsaldo2; ?>],
                                                                        fill: false,
                                                                        borderColor: warna3,
                                                                        tension: 0.3
                                                                    }]
                                                                },
                                                                // Configuration options go here
                                                                options: {
                                                                    legend: {
                                                                        display: false
                                                                    },
                                                                    tooltips: {
                                                                        enabled: true
                                                                    },
                                                                    scales: {
                                                                        xAxes: [{
                                                                            display: false //this will remove all the x-axis grid lines
                                                                        }],
                                                                        yAxes: [{
                                                                            display: false //this will remove all the x-axis grid lines
                                                                        }]
                                                                    }
                                                                }
                                                            });
                                                        </script>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="col-xl-8">

                                            <div class="col-md-12">
                                                <div>
                                                    <canvas id="dpk-chart2" width="40" height="30"></canvas>
                                                    <?=
                                                    //Inisialisasi nilai variabel awal
                                                    $nama_akad2 = "";
                                                    $jumlah2 = null;
                                                    $jumlah22 = null;
                                                    foreach ($hasil as $item2) {
                                                        $jur2 = $item2->jenis;
                                                        $nama_akad2 .= "'$jur2'" . ", ";
                                                        $jum2 = $item2->h1;
                                                        $jumlah2 .= "$jum2" . ", ";
                                                    }
                                                    foreach ($hasil2 as $item22) {
                                                        $jum22 = $item22->h2;
                                                        $jumlah22 .= "$jum22" . ", ";
                                                        // var_dump($jumlah);
                                                        // die();
                                                    }
                                                    ?>

                                                    <script>
                                                        var ctx = document.getElementById('dpk-chart2').getContext('2d');
                                                        var warna1 = ctx.createLinearGradient(0, 0, 0, 600);
                                                        warna1.addColorStop(0, '#258391');
                                                        warna1.addColorStop(1, '#13aba4');
                                                        var warna2 = ctx.createLinearGradient(0, 0, 0, 600);
                                                        warna2.addColorStop(0, 'orange');
                                                        warna2.addColorStop(1, 'purple');
                                                        var warna3 = ctx.createLinearGradient(0, 0, 0, 600);
                                                        warna3.addColorStop(0, 'red');
                                                        warna3.addColorStop(1, 'blue');
                                                        var chart = new Chart(ctx, {
                                                            // The type of chart we want to create
                                                            type: 'bar',
                                                            data: {
                                                                labels: [<?= $nama_akad2; ?>],
                                                                datasets: [{
                                                                        label: 'H-2',
                                                                        data: [<?= $jumlah22; ?>],
                                                                        backgroundColor: '#f9ad3c'
                                                                    },
                                                                    {
                                                                        label: 'H-1',
                                                                        data: [<?= $jumlah2; ?>],
                                                                        backgroundColor: '#13aba4'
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

                                            <div class="col-md-4">
                                                <div class="card border-left-success shadow h-100 py-2">
                                                    <div class="card-body">
                                                        <div class="row no-gutters align-items-center">
                                                            <div class="col mr-2">
                                                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                                    Deposito
                                                                </div>

                                                                <div class="mb-0 font-weight-bold text-gray-800">Noa : 247,786 </div>

                                                                <div class="mb-0 font-weight-bold text-gray-800">Saldo : 94,441 Milyar</div>
                                                            </div>
                                                            <div class="col-auto">
                                                                <i class="fas fa-file fa-3x text-gray-300"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>





                                        </div>

                                    </div>


                                </div>
                            </div>
                        </div> -->

                        <!-- Loan tipe 1 -->
                        <div class="col-xl-12">
                            <div class="card" height="20">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background-color: #fff;">
                                    <h6 class="m-0 font-weight-bold" style="color:#000 !important; font-size:18px ;">Portofolio Pembiayaan</h6>

                                </div>

                                <div class="card-body" style="margin-top: -3%;">

                                    <div class="row align-items-center">

                                        <div class="col-xl-7">

                                            <div>
                                                <canvas id="loan-chart" width="50"></canvas>
                                                <?=
                                                //Inisialisasi nilai variabel awal
                                                $nama_akad = "";
                                                $jumlah = null;
                                                $jumlah2 = null;
                                                foreach ($loanh1 as $item) {
                                                    $jur = $item->akad;
                                                    $nama_akad .= "'$jur'" . ", ";
                                                    $jum = $item->h1;
                                                    $jumlah .= "$jum" . ", ";
                                                }
                                                foreach ($loanh2 as $item2) {
                                                    $jum2 = $item2->h2;
                                                    $jumlah2 .= "$jum2" . ", ";
                                                    // var_dump($jumlah);
                                                    // die();
                                                }
                                                ?>

                                                <script>
                                                    var ctx = document.getElementById('loan-chart').getContext('2d');
                                                    var warna1 = ctx.createLinearGradient(0, 0, 0, 600);
                                                    warna1.addColorStop(0, '#258391');
                                                    warna1.addColorStop(1, '#13aba4');
                                                    var warna2 = ctx.createLinearGradient(0, 0, 0, 600);
                                                    warna2.addColorStop(0, 'orange');
                                                    warna2.addColorStop(1, 'purple');
                                                    var warna3 = ctx.createLinearGradient(0, 0, 0, 600);
                                                    warna3.addColorStop(0, 'red');
                                                    warna3.addColorStop(1, 'blue');
                                                    var chart = new Chart(ctx, {
                                                        // The type of chart we want to create
                                                        type: 'horizontalBar',
                                                        data: {
                                                            labels: [<?= $nama_akad; ?>],
                                                            datasets: [{
                                                                    label: 'H-2',
                                                                    data: [<?= $jumlah2; ?>],
                                                                    backgroundColor: '#f4b619'
                                                                },
                                                                {
                                                                    label: 'H-1',
                                                                    data: [<?= $jumlah; ?>],
                                                                    backgroundColor: '#13aba4'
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

                                        <div class=" col-xl-5">
                                            <div class="dash-info-widget">

                                                <div class="col-xl-12">
                                                    <div class="row">
                                                        <div class="col-xl-6 col-md-6">
                                                            <div class="card text-white bg-gradient-primary">
                                                                <div class="card-body">
                                                                    <blockquote class="card-bodyquote mb-0">
                                                                        <h1 class="font-size-20 text-white"><b>OS : 199,788</b> M </h1>

                                                                    </blockquote>
                                                                </div>
                                                            </div>


                                                        </div>

                                                        <div class="col-xl-6 col-md-6">
                                                            <div class="card text-white bg-gradient-primary">
                                                                <div class="card-body">
                                                                    <blockquote class="card-bodyquote mb-0">
                                                                        <h1 class="font-size-20 text-white"><b>NPF : <?php echo $npf['npf']; ?></b> % </h1>

                                                                    </blockquote>
                                                                </div>
                                                            </div>


                                                        </div>
                                                    </div>


                                                </div>


                                                <div class="media mt-4 dash-main-border pb-2">

                                                    <div class="media-body ps-3">
                                                        <h6 class="font-size-16">NPF LOB</h6>

                                                        <canvas id="npf-akad"> </canvas>
                                                        <?=
                                                        //Inisialisasi nilai variabel awal
                                                        $akad = "";
                                                        $npf = null;

                                                        foreach ($npf_akad as $npfakad) {
                                                            $jurgiro = $npfakad->akad;
                                                            $akad .= "'$jurgiro'" . ", ";
                                                            $jumsaldogiro = $npfakad->npf;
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