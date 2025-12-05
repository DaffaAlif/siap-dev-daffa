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
  <link href="<?php echo base_url();?>../../assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />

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
<body class="hold-transition skin-red fixed sidebar-collapse sidebar-mini">
<div class="wrapper">

<?php $this->load->view('page_header'); ?> 

<?php $this->load->view('page_menu'); ?> 

  <div class="content-wrapper">
    <section class="content-header">
      <h1><?php echo $notepage;?></h1>
    </section>
<?php $this->load->view($contents); ?>
  </div>

<aside class="control-sidebar control-sidebar-dark">
  <ul class="nav nav-tabs nav-justified control-sidebar-tabs"></ul>
  <div class="tab-content">
  <div class="tab-pane" id="control-sidebar-home-tab"></div>
  </div>
</aside>

  <footer class="main-footer">
    <div class="pull-right hidden-xs">Halaman ditampilkan dalam <strong>{elapsed_time}</strong> detik. <b>Copyright &copy; 2022 </b>&nbsp;</div>
    BSI<b> </b>IDG</footer>
  <div class="control-sidebar-bg"></div>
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

<script>
  $("a").click(function(){
      var urel  = $(this).attr("href");
      var urel  = urel.replace("<?php echo base_url('index.php/');?>",""); 
      //alert(urel);
      $.ajax({
       type: "POST",
       url: "<?php echo site_url('member/audit_trail')?>",
       data: "urel="+urel,
       success: function(data){  
        //alert("Data trac ,"+urel);
       }
      }); 
  });
</script>
<script>
// $("#id_group").select2();
// $("#lokasi").select2();

  $(function () {
    //Date picker
    $('#datepicker1').datepicker({
      autoclose: true
    });
    $('#datepicker2').datepicker({
      autoclose: true
    });

  });
</script>
<script>
  $(function () {

    $("#example1").DataTable();
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false
    });
  });
</script>
</body>
</html>
