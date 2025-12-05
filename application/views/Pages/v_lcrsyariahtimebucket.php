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
                                        <li class="breadcrumb-item active">LCR Syariah Time Bucket</li>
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
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingOne">
                                                <button class="accordion-button bg-light text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                                    <i class="mdi mdi-checkbox-marked-outline"></i> &nbsp; Pencarian Data
                                                </button>
                                            </h2>
                                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-bs-parent="#accordion" style="margin-top: 0%;margin-bottom: 0%;">
                                                <br>
                                                <form id="theForm" method="POST" action="<?= site_url() . "LCRSyariahDaily/search?" . $_SERVER['QUERY_STRING'] ?>" enctype="multipart/form-data">
                                                    <div class="accordion-body">
                                                        <div class="row mb-3">
                                                            <label class="col-sm-3 col-form-label">Start Date:</label>
                                                            <div class="col-sm-6">
                                                                <input class="form-control" id="awal" name="awal" placeholder="yyyy-mm-dd" required>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <label class="col-sm-3 col-form-label">End Date:</label>
                                                            <div class="col-sm-6">
                                                                <input class="form-control" id="akhir" name="akhir" placeholder="yyyy-mm-dd" required>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <label class="col-sm-3 col-form-label">Jenis Valuta:</label>
                                                            <div class="col-sm-6">
                                                            <select id="options" class="form-select select2" name="options">
                                                                <option value="#">Pilih Valuta</option>    
                                                                <option value="IDR">IDR</option>
                                                                <option value="USD">USD</option>
                                                                <option value="SAR">SAR</option>
                                                                <option value="AED">AED</option>
                                                                <option value=" ">Lainnya</option>
                                                            </select>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <label class="col-sm-3 col-form-label"></label>
                                                            <div class="col-sm-6">
                                                                <button class="btn btn-warning" name="button-submit" id="submit" type="submit"><i class="fas fa-search"></i> Cari</button>
                                                            </div>
                                                        </div>
                                                        <br>
                                                    </div>
                                            </div>
                                            </form>
                                            <div id="loadingPopup" class="popup" style="display:none;">
                                                <div class="popup-content">
                                                    <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin:auto;background:#fff;display:block;" width="120px" height="120px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid">
                                                        <g transform="translate(25 50)">
                                                            <circle cx="0" cy="0" r="8" fill="#13aba4">
                                                                <animateTransform attributeName="transform" type="scale" begin="-0.2544529262086514s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform>
                                                            </circle>
                                                        </g>
                                                        <g transform="translate(50 50)">
                                                            <circle cx="0" cy="0" r="8" fill="#45b586">
                                                                <animateTransform attributeName="transform" type="scale" begin="-0.1272264631043257s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform>
                                                            </circle>
                                                        </g>
                                                        <g transform="translate(75 50)">
                                                            <circle cx="0" cy="0" r="8" fill="#f9ad3c">
                                                                <animateTransform attributeName="transform" type="scale" begin="0s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform>
                                                            </circle>
                                                        </g>
                                                    </svg>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="card">
                                        <div class="card-body">
                                            <h4 style="margin-bottom: 5px; text-align:left; text-indent: 20px; line-height: 50px;">
                                                <b>DATA LCR SYARIAH - TIME BUCKET</b>
                                                <hr>
                                            </h4>
                                            <table class='table nowrap' id='dataTable' width='100%' cellspacing='0'>
                                                <thead>
                                                    <tr style='background-color:#1ba49d;color:#fff;'>
                                                        <th>No</th>
                                                        <th>Tanggal Laporan</th>
                                                        <th>Summaries (Rp Juta)</th>
                                                        <th>Details (Rp Juta)</th>
                                                        <th>Jenis Valuta</th>
                                                        <th> Action </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $i = 1;
                                                    foreach ($logdjp as $row) {
                                                        $isDone = $row->STATUS_JOB === 'DONE';
                                                    ?>
                                                        <tr>
                                                            <td><?= $i ?></td>
                                                            <td><?= $row->AS_OF_DT ?></td>
                                                            <td><span class="fs-6"><?= $row->NAMA_FILE ?></span></td>
                                                            <td>
                                                                <p><span class="badge bg-warning fs-6">Nasabah Perorangan sebesar Rp <?= $i ?></span></p>
                                                                <p><span class="badge bg-warning fs-6">Nasabah UMKM sebesar Rp</span></p>
                                                                <p><span class="badge bg-warning fs-6">Nasabah Korporasi sebesar Rp</span></p>
                                                                <p><span class="badge bg-warning fs-6">Kewajiban Kontijensi Lainnya sebesar Rp</span></p>
                                                            </td>
                                                            <td><?= $row->NO_SURAT_BSI ?></td>
                                                            <td>
                                                                <a href="<?= base_url('LCRSyariahTimebucket/views/' . urlencode($row->AS_OF_DT) . "/" . urlencode($row->NAMA_FILE)) ?>"
                                                                    class="btn <?= $isDone ? 'btn-warning' : 'btn-secondary disabled' ?>"
                                                                    id="btn-temp" <?= $isDone ? '' : 'aria-disabled="true"' ?>>
                                                                    <i class="fas fa-eye"></i> View
                                                                </a>
                                                                <a href="<?= $isDone ? site_url('InfoPajakDjp/download/' . urlencode($row->NAMA_FILE)) : '#' ?>"
                                                                    class="btn <?= $isDone ? 'btn-success' : 'btn-secondary disabled' ?>"
                                                                    id="btn-temp" <?= $isDone ? '' : 'aria-disabled="true"' ?>>
                                                                    <i class="fas fa-download"></i> Download
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    <?php
                                                        $i++;
                                                    }
                                                    ?>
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
                    "scrollX": true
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