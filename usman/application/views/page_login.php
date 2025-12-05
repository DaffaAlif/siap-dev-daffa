<!-- mis -->
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <link rel="shortcut icon" href="<?php echo base_url();?>assets/dist/img/icn.png">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <meta name="description" content="Obox">
  <title>&nbsp; PageLogin</title>
  <link rel="stylesheet" href="<?php echo base_url();?>assets/bootstrap/css/bootstrap.min.css"> 
  <link rel="stylesheet" href="<?php echo base_url();?>assets/dist/css/AdminLTE.login.min.css"> 
</head>
<div align="center"><noscript>
   <div style="position:fixed; top:0px; left:0px; z-index:3000; height:100%; width:100%; background-color:#FFFFFF">
   <div style="font-family: Arial; font-size: 17px; background-color:#00bbf9; padding: 11pt;">Mohon aktifkan javascript pada browser untuk mengakses halaman ini!</div></div>
</noscript></div>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a>Sign in ldap to<br>Page Application</a>
  </div>
  <!-- /.login-logo -->
  <div class="login-box-body">
				<?php if($this->session->flashdata('data'))
				{ $hasil='<div class="alert alert-danger alert-dismissible fade in">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <div align="center">'.$this->session->flashdata('data').'</div></div>'; }
				else { $hasil='<p class="login-box-msg">&nbsp;</p>'; } echo $hasil; ?>

<?php
echo form_open($form_action);
?>
      <?php if(form_error('username')) {$err1="has-error";} else {$err1="";}?>
      <div class="form-group has-feedback <?php echo $err1;?>">
        <input type="text" class="form-control" placeholder="Username" name="username" required>
        <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
<span class="help-block"><?php echo form_error('username');?></span>
      </div>
      <?php if(form_error('password')) {$err2="has-error";} else {$err2="";}?>
	  <div class="form-group has-feedback <?php echo $err2;?>">
        <input type="password" class="form-control" placeholder="Password" name="password">
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
<span class="help-block"><?php echo form_error('password');?></span>
      </div>
      <div class="row">
        <div class="col-xs-8">&nbsp;
        </div>
 
        <div class="col-xs-4">
          <button type="submit" class="btn btn-primary btn-block btn-flat">Sign In</button><br>
        </div>
 
      </div>
      <div class="row">
        <div class="col-xs-12"><p align="center">Best viewed using <img src="<?php echo base_url('assets/dist/img/chrome.png');?>"> <a href="https://www.google.com/intl/en/chrome/browser/" target="_blank">Chrome</a> or <img src="<?php echo base_url('assets/dist/img/firefox.png');?>"> <a href="http://www.mozilla.org/en-US/firefox/new/" target="_blank">Firefox</a></p></div>
      </div>
<?php
echo form_close();
?>

  </div>
  <!-- /.login-box-body -->
</div>
<!-- /.login-box -->

<script src="<?php echo base_url();?>assets/plugins/jQuery/jquery-2.2.3.min.js"></script>
<script src="<?php echo base_url();?>assets/bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
