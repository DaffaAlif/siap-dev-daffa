<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

   <title>RK BSI</title>

    <link type="image/x-icon" href="https://mis.bankbsi.co.id/rk/rk/img/bsi-ico.png" rel="shortcut icon">

    <!-- Custom fonts for this template-->
    <link href="https://mis.bankbsi.co.id/rk/rk/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

    <!-- Custom styles for this template-->
    <link href="https://mis.bankbsi.co.id/rk/rk/css/sb-admin-2.css" rel="stylesheet">

    <!-- Data Tables -->
    <link href="https://mis.bankbsi.co.id/rk/rk/css/dataTables.bootstrap4.min.css" rel="stylesheet">

    <!-- jQuery library -->
    <script src="https://mis.bankbsi.co.id/rk/rk/js/jquery-3.3.1.min.js"></script>

    <script src="https://mis.bankbsi.co.id/rk/rk/js/gijgo.min.js" type="text/javascript"></script>
    <link href="https://mis.bankbsi.co.id/rk/rk/css/gijgo.css" rel="stylesheet" type="text/css" />


</head>

<body id="page-top">
    <br>

    <!-- Page Wrapper -->
    <div id="wrapper">
<!-- Begin Page Content -->
<div class="container-fluid">
<?= $this->session->flashdata('message'); ?>
    <div class="card shadow mb-4">
        <div class="card-header bg-gradient-info py-3" style="background-image: linear-gradient(180deg, #f1950b 10%, #1ca49d 100%);">
        <h4 style="color:#ffffff;">Rekening Koran BSI / BSM</h4>
		<hr>
            <form action="#" method="post">
                <div class="row">
				
					<div class="col-lg-4" mb-0>
                        <!-- <label for="">Tanggal Data : </label> -->
						<p style="color:#ffffff;"><b>Nomor Rekening : </b></p>
						<input type="text" class="form-control" id="norek"  name="norek" onfocus placeholder="Nomor Rekening" required>
                    </div>
					<div class="col-lg-3" mb-0>
                        <!-- <label for="">Tanggal Data : </label> -->
						<p style="color:#ffffff;"><b>Tanggal Awal : </b></p>
                        <?php 
                            $username = explode('@', $this->session->userdata('email'));
                            $username = $username[0];
                        ?>
                        <input class="tanggal"  id="tanggal" name="tanggal" disabled data-tanggal="<?= $tanggal; ?>" required />

                        <script style="border-radius: 10rem;">
                            $('#tanggal').datepicker({
                                uiLibrary: 'bootstrap4', iconsLibrary: 'fontawesome'
                            });
                        </script>

                    </div>
					
					<div class="col-lg-3" mb-0>
                        <!-- <label for="">Tanggal Data : </label> -->
						<p style="color:#ffffff;"><b>Tanggal Akhir : </b></p>
                        <input class="tanggal2" id="tanggal2" name="tanggal2" disabled  data-tanggal="<?= $tanggal2; ?>" required />

                        <script style="border-radius: 10rem;">
                            $('#tanggal2').datepicker({
                                uiLibrary: 'bootstrap4', iconsLibrary: 'fontawesome'
                            });
                        </script>

                    </div>

                    <div class="col-lg-2" mb-0>
					
					<p style="color:#ffffff;">&nbsp;</p>
					
					 <div class="input-group-append">
                            <!-- <button type="submit" class="btn btn-warning" data-toggle="modal" data-target="#logoutModal"><i class="fas fa-fw fa-search"></i> Proses</button> -->
                            <button type="button" onClick="showData_rekkoran();" class="btn btn-warning" data-toggle="modal" data-target="#logoutModal"><i class="fas fa-fw fa-search"></i> Proses </button>
							
						
                     </div>
					
					</div>

                </div>
            </form>
        </div>
        <div class="card-body" id="datamu">
            <div class="output"></div>
        </div>
        <div class="card-body" id="dataku">
            <div class="table-responsive">

                <?php
                //$name_filter = $tanggal . '.' . $cabang . '*.csv';
                $script = 'ls -rt ' . '/var/www/html'.$directory . $name_filter;
                // echo $script;die();
                // echo "dir:".$directory."nama:".$name_filter. "all=" .$script; exit; //cek

                $output = shell_exec($script);
                $file_list = explode("\n", $output);
                $file_tot = count($file_list);
                // echo $script;die();
                if ($file_tot - 1 > 0) {
                ?>

                    <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>File Name</th>
                                <th>Created At</th>
                                <th>File Size</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    <?php
                }
                for ($i = 0; $i < $file_tot - 1; $i++) {
                    $file = $file_list[$i];

                    $fileCount = $i + 1;
                    ?>
                        <tbody>
                            <tr>
                                <td>
                                    <?= $fileCount ?>
                                </td>
                                <td><input name="file<?= $fileCount ?>" type="hidden" value="<?= $file ?>">
                                    <?php
                                            // if(filesize($file) == 5120){
                                                // echo str_replace('/var/www/html'.$directory, '', $file)."<b style='color:red;font-size:8pt;'> (TIDAK MEMILIKI TRX)</b>";
                                            // }else{
                                                echo str_replace('/var/www/html'.$directory, '', $file);
                                            // } 
                                     ?>
                                </td>
                                <td>
                                    <?= print date("m/d/Y h:I:s", filemtime($file)); ?>
                                </td>
                                <td>
                                    <?php
                                            print filesize($file).' bytes';  

                                        // if(filesize($file) <= 5120){
                                        //     echo "<b style='color:red'> TIDAK MEMILIKI TRX</b>";
                                        // }else{
                                        //     print filesize($file).' bytes';  
                                        // } 
									?> 
                                </td>
                                <td>
                                    <?php
                                    // 4608 
                                        if(filesize($file) == 5120){
                                            $dir5 = str_replace('/var/www/html/siap/', '', $file);

                                           // $link = $this->encrypt->encode(str_replace('/var/www/html/siap/', '', $file));
                                              $link = $this->encrypt->encode(''.$dir5);
                                              // echo $dir5;
                                              echo ' <a style="font-size:90%;" class="badge badge-pill badge-primary" href="https://mis.bankbsi.co.id/rk/bsi-download.php?token='.$link.'" target="_BLANK"><i class="fas fa-download"></i> Download</a>';
                                           
                                        }elseif(filesize($file) <= 4608){
                                            $dir5 = str_replace('/var/www/html/siap/', '', $file);

                                               $link = $this->encrypt->encode(''.$dir5);
                                              echo ' <a style="font-size:90%;" class="badge badge-pill badge-primary" href="https://mis.bankbsi.co.id/rk/bsi-download.php?token='.$link.'" target="_BLANK"><i class="fas fa-download"></i> Download</a>';
                                        }else{
                                            $dir5 = str_replace('/var/www/html/siap/', '', $file);
                                            // echo $dir5;
                                              $link = $this->encrypt->encode(''.$dir5);
                                              echo ' <a style="font-size:90%;" class="badge badge-pill badge-primary" href="https://mis.bankbsi.co.id/rk/bsi-download.php?token='.$link.'" target="_BLANK"><i class="fas fa-download"></i> Download</a>';
                                        } 
                                    ?> 

                                

                                </td>
                            </tr>

                        </tbody>



                    <?php
                }

                //closedir($dir);
                    ?>

                    </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->


      <script>

    function showData_rekkoran(){
        document.getElementById("dataku").style.display = 'none';
        var norek = $('#norek').val();
        var tanggal = $('#tanggal').val();
        var tanggal2 = $('#tanggal2').val();
        var username = $('#username').val();
        $.ajax({
            type:"POST",
            dataType: 'json',
            url: "https://mis.bankbsi.co.id/rk/bsi-result.php",
            data: {
                      "norek": norek,
                      "tanggal": tanggal,
                      "tanggal2": tanggal2
            },beforeSend: function(output){
                $(".output").text("Harap Menunggu ...");
            },success: function(output){
                if(output.result == '200'){
                    $(".output").html(output.message);
                }else{
                    $(".output").html(output.message);
                }
            },
            error:function(output){
                $(".output").html("<b style='color:red;'>Ups! Silahkan Coba Lagi ..</b>");
                // alert(XMLHttpRequest.responseText);
                //alert("Gagal get data");
            }
        })
    }
</script>
</body>
</html>