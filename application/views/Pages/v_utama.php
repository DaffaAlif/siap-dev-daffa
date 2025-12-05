<!doctype html>
<html lang="en">
<?php $this->load->view('componen/v_head') ?>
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
<body>
    <div id="overlay">
        <div id="progstat"></div>
        <div id="progress"></div>
    </div>
    <div id="layout-wrapper">
        <?php $this->load->view('componen/v_header') ?>

        <?php $this->load->view('componen/v_menu') ?>

        <div class="main-content">

            <div class="page-content">

                <!-- start page title -->
                <?php $this->load->view('componen/page_tittle_box') ?>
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

                                        <div class="col-xl-7">
                                            <span style="float: right;
                              position: initial;margin-right: 3%;">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </span>
                                            <div>
                                                <div id="output_dpk"></div>
                                            </div>
                                        </div>
                                        <div class=" col-xl-5">
                                            <div class="dash-info-widget">

                                                <div class="col-xl-12">
                                                    <div class="row">
                                                        <div class="col-xl-6 col-md-6">
                                                            <div class="card text-white bg-gradient-primary">
                                                                <div class="card-body">
                                                                    <blockquote class="card-bodyquote mb-0" style="border-radius: 50px;">
                                                                        <h1 class="font-size-16 text-white " style="text-align: center;">CASA : <b><?= $this->session->userdata('CASA') ?></b> % </h1>

                                                                    </blockquote>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-xl-6 col-md-6">
                                                            <div class="card text-white bg-gradient-primary">
                                                                <div class="card-body">
                                                                    <blockquote class="card-bodyquote mb-0">
                                                                        <h1 class="font-size-16 text-white" style="text-align: center;">FDR : <b><?= $this->session->userdata('FDR') ?></b> % </h1>

                                                                    </blockquote>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>


                                                </div>

                                                <div class="media mt-4 dash-main-border pb-2">

                                                    <div class="media-body ps-3">
                                                        <span style="float: right;
                                            position: initial;margin-right: 3%;">
                                                            <i class="fas fa-ellipsis-h"></i>
                                                        </span>
                                                        <div id="output_deposito"></div>
                                                    </div>
                                                </div>

                                                <div class="media mt-4 dash-main-border pb-2">

                                                    <div class="media-body ps-3">
                                                        <span style="float: right;
                                            position: initial;margin-right: 3%;">
                                                            <i class="fas fa-ellipsis-h"></i>
                                                        </span>
                                                        <div id="output_giro"></div>
                                                    </div>
                                                </div>

                                                <div class="media mt-4 dash-main-border pb-2">
                                                    <div class="media-body ps-3 ">
                                                        <span style="float: right;
                                            position: initial;margin-right: 3%;">
                                                            <i class="fas fa-ellipsis-h"></i>
                                                        </span>
                                                        <div id="output_tabungan"></div>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>


                                    </div>


                                </div>
                            </div>
                        </div>



                        <!-- Loan tipe 1 -->
                        <div class="col-xl-12">
                            <div class="card" height="20">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between" style="background-color: #fff;">
                                    <h6 class="m-0 font-weight-bold" style="color:#000 !important; font-size:18px ;">Portofolio Pembiayaan</h6>

                                </div>

                                <div class="card-body" style="margin-top: -3%;">

                                    <div class="row align-items-center">

                                        <div class="col-xl-7">
                                            <span style="float: right;
                              position: initial;margin-right: 3%;">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </span>
                                            <div>
                                                <div id="output_loan"></div>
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
                                                                        <h1 class="font-size-18 text-white" style="text-align: center;">OS : <b><?php echo $os; ?></b> </h1>

                                                                    </blockquote>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-xl-6 col-md-6">
                                                            <div class="card text-white bg-gradient-primary">
                                                                <div class="card-body">
                                                                    <blockquote class="card-bodyquote mb-0">
                                                                        <h1 class="font-size-18 text-white" style="text-align: center;">NPF : <b><?= $this->session->userdata('NPF') ?></b> % </h1>

                                                                    </blockquote>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="media mt-4 dash-main-border pb-2">
                                                    <div class="media-body ps-3">
                                                        <span style="float: right;
                                            position: initial;margin-right: 3%;">
                                                            <i class="fas fa-ellipsis-h"></i>
                                                        </span>
                                                        <div id="output_npf" style="margin-top:-5%"></div>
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
                <?php $this->load->view('componen/foother') ?>
            </div>

        </div>


        <?php $this->load->view('componen/v_script') ?>
        <?php $this->load->view('componen/dpk_bar') ?>
        <?php $this->load->view('componen/depo_line') ?>
        <?php $this->load->view('componen/giro_line') ?>
        <?php $this->load->view('componen/tab_line') ?>
        <?php $this->load->view('componen/loan_chart') ?>
        <?php $this->load->view('componen/npf_chart') ?>

        <script>
    // loading(10);
     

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
        </script>

</body>

</html>