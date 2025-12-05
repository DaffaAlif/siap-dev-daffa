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

    .form-select {
        margin-right: 1%;
    }

    .custom-file-button {
        width: 50%;
    }

    .popup {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1000;
    }

    .popup-content {
        background-color: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        width: 300px;
        height: 150px;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    /* Maintain header styling */
    #dataTable thead tr {
        background-color: #1ba49d;
        color: #fff;
    }

    /* Style for Net Cash Outflow row */
    .net-cash-row {
        background-color: #fcac3c !important;
        color: #fff !important;
    }

    /* Optional: Adjust font size for smaller screens */
    @media (max-width: 768px) {
        #dataTable {
            font-size: 14px;
        }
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
                                        <li class="breadcrumb-item">Market & Liquidity Risk</li>
                                        <li class="breadcrumb-item active">Detail LCR Syariah Time Bucket</li>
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
                                    <div class="card-body">
                                        <h4 style="margin-bottom: 5px; text-align:left; line-height: 50px;  padding-left: 10px; margin-left: 0;">
                                            <a href="javascript:history.back()" style="color: #000; text-decoration: none; margin-right: 5px;"><i class="fas fa-arrow-left"></i></a>
                                            <b>LCR SYARIAH - TIME BUCKET</b>
                                            <hr>
                                        </h4>
                                        <div class="row">
                                            <div class="col">
                                                <h5 style="text-align:left; text-indent: 20px; line-height: 50px;"><b>Detail Parameter | <?= $date ?></b></h5>
                                            </div>
                                            <div class="col-md-auto">
                                                <!-- <p style="text-align:right; text-indent: 20px; line-height: 50px;">download</p> -->
                                                <a style="text-align: center; margin-top: 5px" href="<?= site_url('InfoPajakDjp/download/') ?>"
                                                    class="btn btn-success"
                                                    id="btn-temp">
                                                    <i class="fas fa-download"></i> Download
                                                </a>
                                            </div>
                                            <!-- <div class="col col-lg-2">
                                                <p style="text-align:center; text-indent: 20px; line-height: 50px; font-size: 15px;"><?= $date ?></p>
                                            </div> -->
                                        </div>
                                        <div class="table-responsive">
                                            <table class='table nowrap' id='dataTable' width='100%' cellspacing='0'>
                                                <thead>
                                                    <tr class="header" style='background-color:#1ba49d;color:#fff;'>
                                                        <th colspan="11" style="text-align: center;">Nilai Tercatat Berdasarkan Sisa Jangka Waktu (Rp Juta)</th>
                                                    </tr>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Komponen</th>
                                                        <th colspan="2" style="text-align: center;">Tanpa Jangka Waktu</th> 
                                                        <th colspan="2" style="text-align: center;">≤ 6 bulan</th>
                                                        <th colspan="2" style="text-align: center;">2 bulan - < 1 Tahun</th>
                                                        <th colspan="2" style="text-align: center;">≥ 1 Tahun</th>
                                                        <th style="text-align: center;">Total Nilai Tercatat</th> 
                                                    </tr>
                                                    <tr>
                                                        <th></th>
                                                        <th></th>
                                                         <th style="text-align: center;">Nilai Tercatat</th> 
                                                        <th  style="text-align: center;">Faktor ASF</th>

                                                        <th style="text-align: center;">Nilai Tercatat</th> 
                                                        <th  style="text-align: center;">Faktor ASF</th>

                                                        <th style="text-align: center;">Nilai Tercatat</th> 
                                                        <th  style="text-align: center;">Faktor ASF</th>

                                                        <th style="text-align: center;">Nilai Tercatat</th> 
                                                        <th  style="text-align: center;">Faktor ASF</th>
                                                        <th  style="text-align: center;"></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr class="net-cash-row">
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.1</td>
                                                        <td><b>Penarikan Simpanan Nasabah Perorangan</b></td>
                                                        <td>154.622.247</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.1.1</td>
                                                        <td>Simpanan Stabil</td>
                                                        <td>32.932.598</td>
                                                        <td>5%</td>
                                                        <td>1.646.629</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.1.2</td>
                                                        <td>Simpanan Tidak Stabil</td>
                                                        <td>121.000.000</td>
                                                        <td>10%</td>
                                                        <td>12.168.964</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.2</td>
                                                        <td><b>Penarikan Pendanaan dari Nasabah UMKM</b></td>
                                                        <td>3.252.535</td>
                                                        <td></td>
                                                        <td>246.003</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.2.1</td>
                                                        <td>Pendanaan stabil dari nasabah yang memenuhi kriteria Pasal 15 ayat (1)</td>
                                                        <td>1.185.009</td>
                                                        <td>5%</td>
                                                        <td>59.250</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.2.2</td>
                                                        <td>Pendanaan stabil dari nasabah yang memenuhi kriteria Pasal 15 ayat (2)</td>
                                                        <td>200.000</td>
                                                        <td>5%</td>
                                                        <td>10.0000</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.2.3</td>
                                                        <td>Pendanaan kurang stabil dari nasabah yang memenuhi kriteria Pasal 21 ayat (1)</td>
                                                        <td>1.867.526</td>
                                                        <td>10%</td>
                                                        <td>186.752</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.3</td>
                                                        <td><b>Penarikan Pendanaan dari Nasabah Korporasi</b></td>
                                                        <td>143.505.343</td>
                                                        <td></td>
                                                        <td>41.570.396</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.3.1</td>
                                                        <td><b>Simpanan operasional:</b></td>
                                                        <td>87.845.799</td>
                                                        <td></td>
                                                        <td>21.031.429</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.3.1.1</td>
                                                        <td>Dijamin oleh LPS</td>
                                                        <td>4.650.103</td>
                                                        <td>5%</td>
                                                        <td>232.505</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.3.1.2</td>
                                                        <td>Tidak dijamin oleh LPS</td>
                                                        <td>8.624.253</td>
                                                        <td>25%</td>
                                                        <td>1.724.850</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.3.2</td>
                                                        <td><b>Simpanan non-operasional dan/atau kewajiban yang bersifat non-operasional:</b></td>
                                                        <td>55.659.545</td>
                                                        <td></td>
                                                        <td>20.538.967</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.3.2.1</td>
                                                        <td>Dijamin oleh LPS</td>
                                                        <td>8.624.253</td>
                                                        <td>20%</td>
                                                        <td>1.724.850</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.3.2.2</td>
                                                        <td>Tidak dijamin oleh LPS</td>
                                                        <td>47.035.253</td>
                                                        <td>40%</td>
                                                        <td>18.814.116</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                    </tr>
                                                    <tr>
                                                        <td>1.3.3</td>
                                                        <td><b>Simpanan non-operasional dari entitas lainnya yang memenuhi kriteria Pasal 25 ayat (2b)</b></td>
                                                        <td>9.754.889</td>
                                                        <td>100%</td>
                                                        <td>9.754.889</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                        <td></td>
                                                        <td>13.815.595</td>
                                                    </tr>
                                                </tbody>
                                            </table>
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
                    // responsive: true, // Enable responsive extension
                    paging: false, // Disable pagination if not needed
                    searching: false, // Disable search if not needed
                    info: false, // Disable table info if not needed
                    columnDefs: [{
                            targets: '_all',
                            className: 'dt-center'
                        } // Center-align all columns
                    ],
                    // // Handle rowspan in responsive mode
                    // responsive: {
                    //     details: {
                    //         type: 'column', // Use column-based responsive details
                    //         target: 0 // First column as control
                    //     }
                    // }
                });

                function validateDates() {
                    const startDate = $('#awal').datepicker('getDate');
                    const endDate = $('#akhir').datepicker('getDate');

                    if (startDate && endDate && startDate > endDate) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Tanggal tidak valid',
                            text: 'Tanggal awal tidak boleh lebih besar dari tanggal akhir.',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            // Clear the file input
                            location.reload();
                        });
                        $('#awal').val('');
                        $('#akhir').val('');
                    }
                }

                $('#awal').datepicker({
                    format: "yyyy-mm-dd",
                    todayBtn: "linked",
                    forceParse: false,
                    autoclose: true,
                    todayHighlight: true
                }).on('changeDate', validateDates);

                $('#akhir').datepicker({
                    format: "yyyy-mm-dd",
                    todayBtn: "linked",
                    forceParse: false,
                    autoclose: true,
                    todayHighlight: true
                }).on('changeDate', validateDates);
            </script>
            <script>
                var usertype = '<?= $this->session->userdata("user_type") ?>';

                if (usertype != 'KP') {
                    cekarea();
                    cekCabang();
                }
                $("#hasil").css("display", "none");

                $('#btn-submit').click(function() {
                    var theForm = document.getElementById('theForm');
                    var myForm = new FormData(theForm);
                    var token = myForm.get('token');
                    var usertype = '<?= $this->session->userdata("user_type") ?>';
                    var next = "?token=" + token + "&type=list";
                    var filename = '';
                    var fullPath = document.getElementById('filedjp').value;
                    if (fullPath) {
                        var startIndex = (fullPath.indexOf('\\') >= 0 ? fullPath.lastIndexOf('\\') : fullPath.lastIndexOf('/'));
                        var filename = fullPath.substring(startIndex);
                        if (filename.indexOf('\\') === 0 || filename.indexOf('/') === 0) {
                            filename = filename.substring(1);
                        }
                    }
                    console.log(filename);
                    return false;

                    if (filename == '' || filename == null) {
                        alert('Harap masukkan file yang akan di upload!');
                    } else {
                        $('#collapseOne').attr("class", "collapse");
                        $('#AcollapseOne').attr("class", "text-dark collapsed");
                        $('#AcollapseOne').attr("aria-expanded", "true");
                        $("#hasil").css("display", "block");
                        // proses(next, token, myForm, usertype);

                    }

                });

                function proses(next, myForm, usertype) {
                    var token = '<?= $_GET['token'] ?>';
                    var url = './do_upload' + next + "&id=" + <?= $_GET['token'] ?>;
                    console.log(url);
                    $.ajax({
                        async: true,
                        url: url,
                        dataType: 'json',
                        type: "POST",
                        data: {
                            "token": token,
                            "filedjp": myForm.get('filedjp')
                        },
                        processData: false,
                        contentType: false,
                        cache: false,
                        beforeSend: function(output) {
                            $('#output').html('<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin:auto;background:#fff;display:block;" width="120px" height="120px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid"> <g transform="translate(25 50)"> <circle cx="0" cy="0" r="8" fill="#13aba4"> <animateTransform attributeName="transform" type="scale" begin="-0.2544529262086514s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(50 50)"><circle cx="0" cy="0" r="8" fill="#45b586"> <animateTransform attributeName="transform" type="scale" begin="-0.1272264631043257s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(75 50)"><circle cx="0" cy="0" r="8" fill="#f9ad3c"> <animateTransform attributeName="transform" type="scale" begin="0s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g></svg>');
                            $('#btn-submit').attr("disabled", "true");
                            $('#filedjp').attr("disabled", "true");
                        },
                        success: function(output) {
                            let text = next;
                            let posisi = text.search("download");
                            let type = text.substring(posisi);
                            $('#btn-submit').removeAttr('disabled');
                            $('#output').html(output.output);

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
                                "scrollX": true
                            });
                        },
                        error: function(output) {
                            alert('Gagal Silahkan Coba Lagi!');
                            $('#output').html("");
                            $('#btn-submit').removeAttr('disabled');
                        }
                    });
                }
            </script>
</body>

</html>