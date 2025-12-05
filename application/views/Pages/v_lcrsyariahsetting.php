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
                                        <li class="breadcrumb-item active">LCR Syariah Daily</li>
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
                                                    <i class="mdi mdi-checkbox-marked-outline"></i> &nbsp; Tambah Setting
                                                </button>
                                            </h2>
                                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-bs-parent="#accordion" style="margin-top: 0%;margin-bottom: 0%;">
                                                <br>
                                                <form id="theForm" method="POST" action="<?= site_url() . "LCRSyariahSetting/submit?" . $_SERVER['QUERY_STRING'] ?>" enctype="multipart/form-data">
                                                    <div class="accordion-body">
                                                        <div class="row mb-3">
                                                            <label class="col-sm-3 col-form-label">Saldo LPS</label>
                                                            <div class="col-sm-6">
                                                                <input class="form-control" id="saldolps" name="saldolps" type="text" placeholder="1x.xxx.xxx" required>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <label class="col-sm-3 col-form-label">Kode BU</label>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <label class="col-sm-3 col-form-label">Nasabah UMKM</label>
                                                            <div class="col-sm-6">
                                                                <input class="form-control" id="nasabahumkm" name="nasabahumkm" placeholder="BBG, BB1G, .." required>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <label class="col-sm-3 col-form-label">Nasabah Korporasi</label>
                                                            <div class="col-sm-6">
                                                                <div style="margin-left: 20px;">
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">Kriteria 1</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="korp1" name="korp1" placeholder="BBG, BB1G, .." required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">Kriteria 2</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="korp2" name="korp2" placeholder="BBG, BB1G, .." required>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <label class="col-sm-3 col-form-label">Run Off Rate Daily / Monthly (%)</label>
                                                            <div class="col-sm-6">
                                                                <div style="margin-left: 20px;">
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">Perorangan: Simpanan Stabil</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="orgsimpananstabil" name="orgsimpananstabil" type="number" placeholder="x" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">Perorangan: Simpanan Tidak Stabil</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="orgsimpanantidakstabil" name="orgsimpanantidakstabil" type="number" placeholder="x" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">UMKM: Simpanan Stabil</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="umkmsimpananstabil" name="umkmsimpananstabil" type="number" placeholder="x" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">UMKM: Simpanan Tidak Stabil</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="umkmsimpanantidakstabil" name="umkmsimpanantidakstabil" type="number" placeholder="x" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">Korporasi: Operasional - Dijamin LPS</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="corpopslps" name="corpopslps" type="number" placeholder="x" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">Korporasi: Operasional - Tidak Dijamin LPS</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="corpopstidaklps" name="corpopstidaklps" type="number" placeholder="x" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">Korporasi: Non Operasional - Dijamin LPS</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="corplps" name="corplps" placeholder="x" type="number" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">Korporasi: Non Operasional - Tidak Dijamin LPS</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="corpnonlps" name="corpnonlps" placeholder="x" type="number" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">Korporasi: Non Operasional - Entitas Lainnya</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="corpnonentitas" name="corpnonentitas" type="number" placeholder="x" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">Kontijensi: Trade Finance</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="kontrade" name="kontrade" type="number" placeholder="x" required>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <label class="col-sm-3 col-form-label">Faktor ASF Time Bucket (%)</label>
                                                            <div class="col-sm-6">
                                                                <div style="margin-left: 20px;">
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">Perorangan: Simpanan Stabil</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="orgsimpananstabil2" name="orgsimpananstabil2" type="number" placeholder="x" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">Perorangan: Simpanan Tidak Stabil</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="orgsimpanantidakstabil2" name="orgsimpanantidakstabil2" type="number" placeholder="x" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">UMKM: Simpanan Stabil</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="umkmsimpananstabil2" name="umkmsimpananstabil2" type="number" placeholder="x" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">UMKM: Simpanan Tidak Stabil</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="umkmsimpanantidakstabil2" name="umkmsimpanantidakstabil2" type="number" placeholder="x" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">Korporasi: Operasional - Dijamin LPS</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="corpopslps2" name="corpopslps2" type="number" placeholder="x" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">Korporasi: Operasional - Tidak Dijamin LPS</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="corpopstidaklps2" name="corpopstidaklps2" type="number" placeholder="x" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">Korporasi: Non Operasional - Dijamin LPS</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="corplps2" name="corplps2" type="number" placeholder="x" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">Korporasi: Non Operasional - Tidak Dijamin LPS</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="corpnonlps2" name="corpnonlps2" type="number" placeholder="x" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">Korporasi: Non Operasional - Entitas Lainnya</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="corpnonentitas2" name="corpnonentitas2" type="number" placeholder="x" required>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row mb-3">
                                                                        <label class="col-sm-3 col-form-label">Kontijensi: Trade Finance</label>
                                                                        <div class="col-sm-9">
                                                                            <input class="form-control" id="kontrade2" name="kontrade2" type="number" placeholder="x" required>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row mb-3">
                                                            <label class="col-sm-3 col-form-label"></label>
                                                            <div class="col-sm-6">
                                                                <input type="hidden" name="token" id="token" value="<?= $_GET['token'] ?>">
                                                                <input type="hidden" name="redirect_url" value="<?= site_url() . "LCRSyariah/list?" . $_SERVER['QUERY_STRING'] ?>">
                                                                <button class="btn btn-warning" name="button-submit" id="submit" type="submit"><i class="fas fa-upload"></i> Submit</button>
                                                            </div>
                                                        </div>
                                                        <br>
                                                    </div>
                                                </form>
                                            </div>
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
                                                <b>LCR SYARIAH - SETTING</b>
                                                <hr>
                                            </h4>
                                            <table class='table nowrap' id='dataTable' width='100%' cellspacing='0'>
                                                <thead>
                                                    <tr style='background-color:#1ba49d;color:#fff;'>
                                                        <th>Saldo LPS</th>
                                                        <th colspan="3" style="text-align: center;">Kode BU</th>
                                                        <th colspan="10" style="text-align: center;">Run Off Rate Daily/Monthly (%)</th>
                                                        <th colspan="10" style="text-align: center;">Faktor ASF Time Bucket</th>
                                                    </tr>
                                                    <tr style='background-color:#1ba49d;color:#fff;'>
                                                        <th></th>
                                                        <th>Kode UMKM</th>
                                                        <th>Kode Korporasi Kriteria 1</th>
                                                        <th>Kode Korporasi Kriteria 2</th>
                                                        <th>Perorangan: Simpanan Stabil</th>
                                                        <th>Perorangan: Simpanan Tidak Stabil</th>
                                                        <th>UMKM: Simpanan Stabil</th>
                                                        <th>UMKM: Simpanan Tidak Stabil</th>
                                                        <th>Koporasi: Ops - Dijamin LPS</th>
                                                        <th>Koporasi: Ops - Tidak Dijamin LPS</th>
                                                        <th>Koporasi: Non Ops - Dijamin LPS</th>
                                                        <th>Koporasi: Non Ops - Tidak Dijamin LPS</th>
                                                        <th>Koporasi: Non Ops - Entitas Lainnya</th>
                                                        <th>Kontijensi: Trade Finance</th>
                                                        <th>Perorangan: Simpanan Stabil</th>
                                                        <th>Perorangan: Simpanan Tidak Stabil</th>
                                                        <th>UMKM: Simpanan Stabil</th>
                                                        <th>UMKM: Simpanan Tidak Stabil</th>
                                                        <th>Koporasi: Ops - Dijamin LPS</th>
                                                        <th>Koporasi: Ops - Tidak Dijamin LPS</th>
                                                        <th>Koporasi: Non Ops - Dijamin LPS</th>
                                                        <th>Koporasi: Non Ops - Tidak Dijamin LPS</th>
                                                        <th>Koporasi: Non Ops - Entitas Lainnya</th>
                                                        <th>Kontijensi: Trade Finance</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $i = 1;
                                                    foreach ($lcrsetting as $row) {
                                                    ?>
                                                        <tr>
                                                            <td><?= number_format($row->SALDO_LPS, 0, ',', '.') ?></td>
                                                            <td><?= $row->NASABAH_UMKM ?></td>
                                                            <td><?= $row->NASABAH_KORPORASI1 ?></td>
                                                            <td><?= $row->NASABAH_KORPORASI2 ?></td>
                                                            <td><?= number_format($row->DM_ORG_SIM_STABIL * 100, 2) . '%'  ?></td>
                                                            <td><?= number_format($row->DM_ORG_SIM_TDK_STABIL * 100, 2) . '%'  ?></td>
                                                            <td><?= number_format($row->DM_UMKM_SIM_STABIL * 100, 2) . '%' ?></td>
                                                            <td><?= number_format($row->DM_UMKM_SIM_TDK_STABIL * 100, 2) . '%'  ?></td>
                                                            <td><?= number_format($row->DM_CP_OP_LPS * 100, 2) . '%'  ?></td>
                                                            <td><?= number_format($row->DM_CP_OP_NONLPS * 100, 2) . '%'  ?></td>
                                                            <td><?= number_format($row->DM_CP_OP_NONLPS * 100, 2) . '%'  ?></td>
                                                            <td><?= number_format($row->DM_CP_NOP_NONLPS * 100, 2) . '%'  ?></td>
                                                            <td><?= number_format($row->DM_CP_NOP_ENTITAS * 100, 2) . '%'  ?></td>
                                                            <td><?= number_format($row->DM_TRADE_FINANCE * 100, 2) . '%' ?></td>
                                                            <td><?= number_format($row->TB_ORG_SIM_STABIL * 100, 2) . '%' ?></td>
                                                            <td><?= number_format($row->TB_ORG_SIM_TDK_STABIL * 100, 2) . '%'  ?></td>
                                                            <td><?= number_format($row->TB_UMKM_SIM_STABIL * 100, 2) . '%'  ?></td>
                                                            <td><?= number_format($row->TB_UMKM_SIM_TDK_STABIL * 100, 2) . '%'  ?></td>
                                                            <td><?= number_format($row->TB_CP_OP_LPS * 100, 2) . '%'  ?></td>
                                                            <td><?= number_format($row->TB_CP_OP_NONLPS * 100, 2) . '%' ?></td>
                                                            <td><?= number_format($row->TB_CP_NOP_LPS * 100, 2) . '%'  ?></td>
                                                            <td><?= number_format($row->TB_CP_NOP_NONLPS * 100, 2) . '%' ?></td>
                                                            <td><?= number_format($row->TB_CP_NOP_ENTITAS * 100, 2) . '%'  ?></td>
                                                            <td><?= number_format($row->TB_TRADE_FINANCE * 100, 2) . '%' ?></td>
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
            </script>
            <script>
                document.getElementById('theForm').addEventListener('submit', function(event) {

                    event.preventDefault(); // Mencegah form dari submit default
                    document.getElementById('loadingPopup').style.display = 'flex'; // Menampilkan pop-up loading

                    // Contoh menggunakan AJAX untuk submit form
                    var xhr = new XMLHttpRequest();
                    xhr.open('POST', '<?= site_url() . "LCRSyariahSetting/submit?" . $_SERVER['QUERY_STRING'] ?>', true);
                    xhr.onreadystatechange = function() {
                        if (xhr.readyState === 4) {
                            document.getElementById('loadingPopup').style.display = 'none'; // Sembunyikan pop-up loading
                            if (xhr.status === 200) {
                                // console.log(xhr);
                                // return false;
                                var response = JSON.parse(xhr.responseText);
                                if (response.uploadSuccess) {
                                    // Upload successful, show success alert
                                    Swal.fire({
                                        title: "Sukses Memasukkan Data",
                                        icon: "success",
                                        showConfirmButton: false,
                                        timer: 5000
                                    }).then(() => {
                                        // Reload the page after showing the alert
                                        location.reload();
                                    });
                                } else {
                                    // Upload failed, show error alert
                                    Swal.fire({
                                        title: "Gagal Memasukkan Data",
                                        text: response.message,
                                        icon: "error",
                                        showConfirmButton: true
                                    });
                                }
                            } else {
                                // Proses submit gagal, tampilkan SweetAlert gagal
                                Swal.fire({
                                    title: "Gagal Memasukkan Data",
                                    icon: "error",
                                    showConfirmButton: true
                                });
                            }
                        }
                    };
                    xhr.send(new FormData(document.getElementById('theForm')));

                });
            </script>

            <script>
                const input = document.getElementById('saldolps');

                input.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, ''); // Hapus semua non-digit
                    if (value === '') {
                        e.target.value = '';
                        return;
                    }

                    // Format angka dengan separator ribuan
                    let formatted = new Intl.NumberFormat('id-ID').format(value);
                    e.target.value = formatted;
                });
            </script>
</body>

</html>