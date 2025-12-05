<link rel="stylesheet" href="<?php echo base_url();?>assets/bootstrap/css/bootstrap.min.css">
<script src="<?php echo base_url();?>assets/plugins/jQuery/jquery-2.2.3.min.js"></script>

<section class="content">

  <div class="row">
	<div class="col-md-12">
	  <div class="box box-danger">
		<div class="box-body">
            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
			      <label class="control-label col-md-3">Pilih Group Terdaftar</label>
			      <div class="col-md-8">
					<form action="" method="post" class="form-horizontal">
					<select class="form-control" name="id_group" id="id_group" onchange='this.form.submit()' required/>
					<option value=""></option>
					<?php foreach($datagroup->result() as $row1) { 
					if($this->input->post('id_group')==$row1->GROPID) { $cekd='selected="selected"'; } else { $cekd=''; } 
					?>
					<option value="<?php echo $row1->GROPID;?>" <?php echo $cekd;?>><?php echo $row1->GROPNAMA;?></option>
					<?php } ?>
					</select>
					</form>
				  </div>
				</div>
			</div>
		</div>
	</div>
</div>
</div>
</div>

<?php if($this->input->post('id_group')) { ?>
  <div class="row">
	<div class="col-md-12">
	  <div class="box box-danger">
		<div class="box-body">
		<form action="" method="post" class="form-horizontal">
		<input type="hidden" value="<?php echo $this->input->post('id_group');?>" name="id_group"/>
		<table id="example1" class="table table-bordered table-striped">
		<tr>
		<th width="5%">No.</th>
		<th width="5%">AKSES</th>
		<th>MENU</th>
		<th>URL FUNCTION</th>
		<th>HOVER</th>
		</tr>
		<?php $no=0; foreach($group->result() as $row){ ?>
		<tr class="<?php if($no++%2 == 0) echo 'even'; else echo 'odd';?>">
		<td align='center'><?php echo $no;?>.</td> 
		<td align='center'>
			<?php if($row->MENUID==$row->IDMENU){?>
				<?php if($row->URL == '#'){?>
				<input class="custom-control-input" style="display: none;" type="checkbox" name="cekbox[]" value="<?php echo $row->IDMENU;?>" >
				<?php }elseif($row->URL == 'Utama'){?>
				<input class="custom-control-input" style="display: none;" type="checkbox" name="cekbox[]" value="<?php echo $row->IDMENU;?>" checked>
				<?php }else{?>
				<input class="custom-control-input" type="checkbox" name="cekbox[]" value="<?php echo $row->IDMENU;?>" checked>
		<?php }} else { ?>
					<?php if($row->URL == '#'){?>
				<input class="custom-control-input" style="display: none;" type="checkbox" name="cekbox[]" value="<?php echo $row->IDMENU;?>" >
				<?php }elseif($row->URL == 'Utama'){?>
				<input class="custom-control-input" style="display: none;" type="checkbox" name="cekbox[]" value="<?php echo $row->IDMENU;?>" checked>
				<?php }else{?>
				<input class="custom-control-input" type="checkbox" name="cekbox[]" value="<?php echo $row->IDMENU;?>" >
		<?php }} ?>
		</td> 
		<td><?php if($row->IDPARENT==0) {echo "&emsp;<b class='text-info'>".$row->TITLE."</b>";} else {echo "&emsp;&emsp;&#8227; <i class='text-primary'>".$row->TITLE."</i>";}?></td> 
		<td><?php echo $row->URL;?></td> 
		<td><?php echo $row->HOVER;?></td> 
		</tr>
		<?php } ?>
		</table>
		&emsp;<button type="submit" name="save" class="btn btn-success">Save Akses</button>
		</form> <br>
		</div>
	  </div>
	</div>
  </div>
<?php } ?>

</section>
