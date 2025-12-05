<!-- mis -->
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <link rel="shortcut icon" href="<?php echo base_url();?>assets/dist/img/icn.png">
  <title>&nbsp; PageApp</title>
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="description" content="PageApp">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link href="<?php echo base_url();?>../assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />

  <link rel="stylesheet" href="<?php echo base_url();?>assets/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo base_url();?>assets/bootstrap/css/font-awesome.min.css">
  <link rel="stylesheet" href="<?php echo base_url();?>assets/bootstrap/css/ionicons.min.css">
  <link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/datepicker/datepicker3.css">
  <link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/datatables-plugins/dataTables.bootstrap.css">
  <link rel="stylesheet" href="<?php echo base_url();?>assets/plugins/datatables-responsive/dataTables.responsive.css">
  <link rel="stylesheet" href="<?php echo base_url();?>assets/dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="<?php echo base_url();?>assets/dist/css/skins/_all-skins.min.css">
  <style>
   .logo-mini a:hover {
      text-decoration: none;
    }
  </style>
</head>
<body style="background: rgb(248, 248, 248) none repeat scroll 0% 0%; height: auto; min-height: 100%;">
<div class="wrapper">
  <div>
    <section class="content-header">
      <h1><?php echo $notepage;?></h1>
    </section>
      <?php $this->load->view($contents); ?>
  </div>
</div>

<!-- jQuery 2.2.3 -->
<script src="<?php echo base_url();?>assets/plugins/jQuery/jquery-2.2.3.min.js"></script>
<script src="<?php echo base_url();?>assets/bootstrap/js/bootstrap.min.js"></script>
<script src="<?php echo base_url();?>assets/plugins/jQueryUI/jquery-ui.min.js"></script>
<script src="http://10.0.114.35/assets/libs/select2/js/select2.min.js"></script>

<script src="<?php echo base_url();?>assets/plugins/datepicker/bootstrap-datepicker.js"></script>
<script src="<?php echo base_url();?>assets/plugins/datatables-ab/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url();?>assets/plugins/datatables-plugins/dataTables.bootstrap.min.js"></script>
<script src="<?php echo base_url();?>assets/plugins/datatables-responsive/dataTables.responsive.js"></script>
<script src="<?php echo base_url();?>assets/dist/js/app.min.js"></script>

</body>
</html>
