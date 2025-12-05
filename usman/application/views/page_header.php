<header class="main-header">
<a class="logo">
<span class="logo-mini"><b>Page</b></span>
<span class="logo-lg">Page App</span>
</a>
<nav class="navbar navbar-static-top">
<a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
<span class="sr-only">Obox</span>
</a>

<div class="navbar-custom-menu">
<ul class="nav navbar-nav">

<li class="dropdown user user-menu">
<a href="#" class="dropdown-toggle" data-toggle="dropdown">
  <img src="<?php echo base_url().'assets/foto/'.$this->session->userdata("fotouser"); ?>" class="user-image" alt="User Image">
  <span class="hidden-xs"><?php echo $this->session->userdata("namauser"); ?></span>
</a>
<ul class="dropdown-menu">
  <li class="user-header">
	<img src="<?php echo base_url().'assets/foto/'.$this->session->userdata("fotouser"); ?>" class="img-circle" alt="User Image">
	<p><?php echo $this->session->userdata("namauser")."<br>".$this->session->userdata("subbran"); ?></p>
  </li>
  <li class="user-footer">
	<div class="pull-right">
	  <?php echo anchor('welcome/logout','Sign out',array('class'=>'btn btn-default btn-flat')); ?>
	</div>
  </li>
</ul>
</li>
<li> &nbsp;&nbsp;
</li>
</ul>
</div>
</nav>
</header>
