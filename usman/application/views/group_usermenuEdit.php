<link rel="stylesheet" href="<?php echo base_url();?>assets/bootstrap/css/bootstrap.min.css">
<link href="http://10.0.114.35/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
<script src="<?php echo base_url();?>assets/plugins/jQuery/jquery-2.2.3.min.js"></script>

<section class="content">
	<div class="row">
		<div class="col-md-12">
			<div class="box box-danger">
				<div class="box-body">
					<div class="row">
						<div class="col-md-12 form-horizontal">
							<input type="hidden" value="" name="book_dt0"/>
							<div class="form-body">
								<p>Buat edit</p>
								<div class="form-group">
									<label class="control-label col-md-3" style="text-align: left;">E-mail</label>
									<div class="col-md-9">
										<input name="username" readonly value="<?=$_GET['username']?>" id="username" placeholder="E-mail" class="form-control" type="email" required/>
										<input name="loc" id="loc" value="<?=$_GET['loc']?>" type="hidden" required/>
									</div>
								</div>
								<div class="form-group">
									<label class="control-label col-md-3" style="text-align: left;"> Nama Lengkap</label>
									<div class="col-md-9">
										<input name="nama" id="nama" value="<?=$_GET['pic']?>" placeholder="Nama Lengkap" class="form-control" type="text"  required/>
									</div>
								</div>
								<div class="form-group">
									<label class="control-label col-md-3 select2" style="text-align: left;">PENEMPATAN</label>
									<div class="col-md-9">
										<select class="form-control select2" name="id_group" id="id_group" onChange="return cek()" style="width:100%" required/>
										<option value="">-- Harap Pilih --</option>
										<?php foreach($datagroup->result() as $row1) { 
											if($_GET['groupid']==$row1->GROPID) { $cekd='selected="selected"'; } else { $cekd=''; } 
											?>
											<option value="<?php echo $row1->GROPID;?>" <?php echo $cekd;?>><?php echo $row1->GROPNAMA;?></option>
										<?php } ?>
									</select>
								</div>
							</div>
							<div class="form-group">
							<label class="control-label col-md-3" style="text-align: left;">LOKASI </label>
							<div class="col-md-9">
									<select class="form-control" style="width:100%" name="lokasi" id="lokasi" onChange="return penempatan()" required>
								</select> 
							</div>
						</div>

							<div class="form-group">
								<label class="control-label col-md-3" style="text-align: left;">Status </label>
								<div class="col-md-9">
									<select class="form-control" style="width:100%" name="status" id="status">
										<option value="">-- Harap Pilih --</option>
										<option value="1" <?php if($_GET['status']=='1') { echo 'selected="selected"'; } else { echo ''; } 
											?>>Aktif</option>
											<option value="0" <?php if($_GET['status']=='0') { echo 'selected="selected"'; } else { echo ''; } 
											?>>Tidak Aktif</option>
									</select> 
								</div>
							</div>

							<div class="form-group">
								<label class="control-label col-md-3" style="text-align: left;">Start Date </label>
								<div class="col-md-9">
									<input name="start"  id="start" value="<?=$_GET['start']?>" class="form-control" type="date">
							</div>
						</div>
						<div class="form-group">
								<label class="control-label col-md-3" style="text-align: left;">Exp Date </label>
								<div class="col-md-9">
									<input name="exp"  id="exp" value="<?=$_GET['exp']?>" class="form-control" type="date">
							</div>
						</div>

					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</div>
<div id="output"></div>

</div>
</section>
<script src="http://10.0.114.35/assets/libs/jquery/jquery.min.js"></script>
<script src="http://10.0.114.35/assets/libs/select2/js/select2.min.js"></script>
<script>
	$(function () {
		$('#table1').DataTable({
			"bDestroy": true,
			paging: false
		});

	});

</script>
<script>
	$("#id_group").select2();
	$("#lokasi").select2();
	var email =	$('#username').val();
	var nama =	$('#nama').val();
	var loc =	$('#loc').val();
	var status =	$('#status').val();
	var start =	$('#start').val();
	var exp =	$('#exp').val();
    // alert(nama);
	if(email != ''){
		ceklist('<?=$_GET['groupid']?>',email,loc,nama,loc,status,start,exp,'edit');
    			// return ceklist(groupid,username,lokasi,nama,lokasi,'edit');
	}
	function penempatan() {
		var dInput = $('#lokasi').val();
		var pc = $('#nama').val();
		$('#loc').val(dInput);
		$('#lokasi2').val(dInput);
		$('#pic2').val(pc);

	}
	$(function () {
		$('#pic2').val(nama);
		$('#username').on("input", function() {
			var dInput = this.value;
			console.log(dInput);
			$('#username2').val(dInput);
		});
		$('#nama').on("input", function() {
			var dInput = this.value;
			console.log(dInput);
			$('#pic2').val(dInput);
					// $('#pic2').val('test');

		});
		$('#loc').on("change", function() {
			var dInput = this.value;
			console.log(dInput);
			$('#lokasi2').val(dInput);
		});
		$('#status').on("change", function() {
			var dInput = this.value;
			console.log(dInput);
			$('#status2').val(dInput);
		});
		$('#start').on("change", function() {
			var dInput = this.value;
			console.log(dInput);
			$('#start2').val(dInput);
		});
		$('#exp').on("change", function() {
			var dInput = this.value;
			console.log(dInput);
			$('#exp2').val(dInput);
		});
	});

	function cek() {
		var groupid = $('#id_group').val();
		var username = $('#username').val();
		var nama = $('#nama').val();
		var lokasi = $('#loc').val();
		var status = $('#status').val();
		var start = $('#start').val();
		var exp = $('#exp').val();

    		// if(groupid == null || groupid == ''){
    		// 	console.log('tes');    
    		// 	$('#output').attr('style','display:none');
    		// }else{
		if('<?=$_GET['groupid']?>' == groupid ){
			return ceklist(groupid,username,lokasi,nama,lokasi,status,start,exp,'edit');
		}else{
			return ceklist(groupid,username,lokasi,nama,lokasi,status,start,exp,'tambah');
		}
    		// }
	}
	function ceklist(groupid,username,lokasi,nama,loc,status,start,exp,aksi) {
		var url = '../member/usermenu_list';
		$.ajax({
			async: true,
			url: url,
			dataType: 'json',
			type: "POST",
			data: {
				"groupid": groupid,
				"username": username,
				"pic": nama,
				"aksi": aksi,
				"loc": loc,
				"lokasi": lokasi,
				"status": status,
				"start": start,
				"exp": exp
			},
			beforeSend: function(output) {
				$('#output').html('Mohon Tunggu ..');
			},
			success: function(output) {
				$('#output').html(output.output);
				$('#lokasi').html(output.dropdown);
				// $('#table1').DataTable({
				// 	"bDestroy": true,
				// 	paging: false
				// });
				if(aksi == 'edit'){
					var lokasi = $('#loc').val();
					$('#lokasi').val([lokasi]).trigger('change');
				}
			},
			error: function(output) {
				alert('Gagal Silahkan Coba Lagi!');
				$('#output').html("");
			}
		});
	}
</script>