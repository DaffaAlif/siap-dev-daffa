<?php 
    // echo "maintenance<br>";
    // echo $_SERVER['SERVER_NAME'];
    $url = '';
    if($_SERVER['HTTP_HOST'] == '10.0.1.137'){
        $url = 'http://10.0.16.242/iam/assets/rk/';
    }else{
        $url = 'https://mis.bankbsi.co.id/smartcif/assets/';
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

   <title>RK BRIS</title>

    <link type="image/x-icon" href="<?=$url?>img/bsi-ico.png" rel="shortcut icon">

    <!-- Custom fonts for this template-->
    <link href="<?=$url?>vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">

    <!-- Custom styles for this template-->
    <link href="<?=$url?>css/sb-admin-2.css" rel="stylesheet">

    <!-- Data Tables -->
    <link href="<?=$url?>css/dataTables.bootstrap4.min.css" rel="stylesheet">

    <!-- jQuery library -->
    <script src="<?=$url?>js/jquery-3.3.1.min.js"></script>

    <script src="<?=$url?>js/gijgo.min.js" type="text/javascript"></script>
    <link href="<?=$url?>css/gijgo.css" rel="stylesheet" type="text/css" />


</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">
<!-- Begin Page Content -->
<div class="container-fluid">

<?= $this->session->flashdata('message'); ?>

    <div class="card shadow mb-4">
        <div class="card-header bg-gradient-info py-3" style="background-image: linear-gradient(180deg, #001cb5 10%, #1ba49d 100%);">
		<h4 style="color:#ffffff;">Rekening Koran Legacy BRISyariah</h4>
		<hr>
            <form action="<?= base_url('rekor/data/'.$username); ?>" method="post">
                <div class="row">
				
					<div class="col-lg-4" mb-0>
                        <!-- <label for="">Tanggal Data : </label> -->
						<p style="color:#ffffff;"><b>Nomor Rekening : </b></p>
						<input type="text" class="form-control" id="norek" name="norek" placeholder="Nomor Rekening" required>

                  

                    </div>
			

					<div class="col-lg-3" mb-0>
                        <!-- <label for="">Tanggal Data : </label> -->
						<p style="color:#ffffff;"><b>Tanggal Awal : </b></p>
                        <input class="tanggal" id="tanggal" name="tanggal" value="<?= $tanggal; ?>" data-tanggal="<?= $tanggal; ?>" required />

                        <script style="border-radius: 10rem;">
                            $('#tanggal').datepicker({
                                uiLibrary: 'bootstrap4', iconsLibrary: 'fontawesome'
                            });
                        </script>

                    </div>
					
					<div class="col-lg-3" mb-0>
                        <!-- <label for="">Tanggal Data : </label> -->
						<p style="color:#ffffff;"><b>Tanggal Akhir : </b></p>
                        <input class="tanggal2" id="tanggal2" name="tanggal2" value="<?= $tanggal2; ?>" data-tanggal="<?= $tanggal2; ?>" required />

                        <script style="border-radius: 10rem;">
                            $('#tanggal2').datepicker({
                                uiLibrary: 'bootstrap4', iconsLibrary: 'fontawesome'
                            });
                        </script>

                    </div>

                    <div class="col-lg-2" mb-0>
					
					<p style="color:#ffffff;">&nbsp;</p>
					
					 <div class="input-group-append">
                            <button type="submit" class="btn btn-warning" data-toggle="modal" data-target="#logoutModal"><i class="fas fa-fw fa-search"></i> Proses</button>
							
						
                     </div>
					
					</div>

                </div>
            </form>
        </div>
        <div class="card-body">
            <div class="table-responsive">

                <?php
                //$name_filter = $tanggal . '.' . $cabang . '*.csv';
                $script = 'ls -rt ' . $directory . $name_filter;
                //echo "dir:".$directory."nama:".$name_filter. "all=" .$script; exit; //cek

                $output = shell_exec($script);
                $file_list = explode("\n", $output);
                $file_tot = count($file_list);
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
                                    <?= str_replace($directory, '', $file); ?>
                                </td>
                                <td>
                                    <?= print date("m/d/Y h:I:s", filemtime($file)); ?>
                                </td>
                                <td>
                                    <?= 
									print filesize($file);  
									?> bytes
                                </td>
                                <td>


                                    <a style="font-size:90%;" class="badge badge-pill badge-primary" href="<?= base_url('./') . $file; ?>" download>

                                        <i class="fas fa-download"></i> Download

                                    </a>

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

</body>
</html>