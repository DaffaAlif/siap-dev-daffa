<!DOCTYPE html>
<html>

<head>
    <title>Porto DPK</title>
    <!-- Load file plugin Chart.js -->
    <script src="<?=base_url()?>assets/libs/chart.js/Chart.min.js"></script>
</head>

<body>
    <br>
    <canvas id="tabungan-chart" width="300" height="150"> </canvas>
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
        var warna1 = ctx.createLinearGradient(0, 0, 0, 700);
        warna1.addColorStop(0, '#13aba4');
        warna1.addColorStop(1, '#fff');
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
                labels: [<?= $hari; ?>],
                datasets: [{
                    label: 'oranges',
                        data: [<?= $jumlahsaldo; ?>],
                        backgroundColor: warna1
                    }
                ]
            },
            // Configuration options go here
            options: {
         legend: {
            display: false
         },
         tooltips: {
            enabled: false
         }
    }
        });
    </script>
</body>

</html>