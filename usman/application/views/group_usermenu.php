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
									<div class="form-group">
										<label class="control-label col-md-3" style="text-align: left;">E-mail</label>
										<div class="col-md-9">
											<input name="username"  id="username" placeholder="E-mail" class="form-control" type="email" required/>
											<input name="loc" id="loc" type="hidden" required/>
											<p style="margin-top:1%;margin-bottom: -1%;display:none;color:red" id="ready"></p>
											<button style="margin-top:1%" onclick="periksa()" class="btn btn-primary">Periksa</button>
										</div>
									</div>
									<div id="form_input" style="margin-left:1%;margin-right: 1%;display:none">
										<div class="form-group">
											<label class="control-label col-md-3" style="text-align: left;"> Nama Lengkap</label>
											<div class="col-md-9">
												<input name="nama" id="nama" placeholder="Nama Lengkap" class="form-control" type="text"  required/>
											</div>
										</div>
										<div class="form-group">
											<label class="control-label col-md-3 select2" style="text-align: left;">PENEMPATAN</label>
											<div class="col-md-9">
												<select class="form-control select2" name="id_group" id="id_group" onChange="return cek()" style="width:100%" required>
													<option value="">-- Harap Pilih --</option>
													<?php foreach($datagroup->result() as $row1) { ?>
														<option value="<?php echo $row1->GROPID;?>" ><?php echo $row1->GROPNAMA;?></option>
													<?php } ?>
												</select>
											</div>
										</div>
										<div class="form-group">
											<label class="control-label col-md-3" style="text-align:left;">LOKASI </label>
											<div class="col-md-9">
												<select class="form-control" style="width:100%" name="lokasi" id="lokasi" onChange="return penempatan()" required>
												</select> 
											</div>
										</div>
										<div class="form-group">
											<label class="control-label col-md-3" style="text-align:left;">Status </label>
											<div class="col-md-9">
												<select class="form-control" style="width:100%" name="status" id="status">
													<option value="">-- Harap Pilih --</option>
													<option value="1">Aktif</option>
													<option value="0">Tidak Aktif</option>
												</select> 
											</div>
										</div>
										<div class="form-group">
											<label class="control-label col-md-3" style="text-align: left;">Start Date </label>
											<div class="col-md-9">
												<input name="start"  id="start" class="form-control" type="date">
											</div>
										</div>
										<div class="form-group">
											<label class="control-label col-md-3" style="text-align: left;">Exp Date </label>
											<div class="col-md-9">
												<input name="exp"  id="exp"  class="form-control" type="date">
											</div>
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
	// periksa();
		function periksa() {
    		 var mail =	$('#username').val();
    		 let xmail = mail.split("@");
    		 var email = xmail[0]+'@bankbsi.co.id'; 
				 var url = '../member/cek_email';
        $.ajax({
          async: true,
          url: url,
          dataType: 'json',
          type: "POST",
          data: {
            "email": email
          },success: function(output) {
          	if(email == ''){
          		alert('email tidak boleh kosong');
          	}else if(output.output == '200'){
          		$('#ready').html('');
          		var upsize = email.charAt(0).toUpperCase()+email.slice(1);
          		var up = upsize.replace('.',' ');
          		var upper = up.replace('@bankbsi.co.id','');
					    var nama =	$('#nama').val(upper);
          		$('#username').attr('disabled','disabled');
          		$('#username').val(email);
						  document.getElementById("form_input").style.display = 'block'; 
            	document.getElementById("ready").style.display = 'block'; 

          	}else{
						  document.getElementById("form_input").style.display = 'none'; 
          		$('#ready').html('Email Sudah Tersedia!');
            	document.getElementById("ready").style.display = 'block'; 
          	}
          },
          error: function(output) {
            $('#ready').html("");
          }
        }); 
		}
  	$("#id_group").select2();
  	$("#lokasi").select2();
    var email =	$('#username').val();
    var nama =	$('#nama').val();
    var loc =	$('#loc').val();
    // alert(nama);
    if(email != ''){
	     ceklist('<?=$_GET['groupid']?>',email,loc,nama,loc,'edit');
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

    		// if(groupid == null || groupid == ''){
    		// 	console.log('tes');    
    		// 	$('#output').attr('style','display:none');
    		// }else{
    		if('<?=$_GET['groupid']?>' == groupid ){
    			return ceklist(groupid,username,lokasi,nama,lokasi,'edit');
    		}else{
    			return ceklist(groupid,username,lokasi,nama,lokasi,'tambah');
    		}
    		// }
    	}
			function ceklist(groupid,username,lokasi,nama,loc,aksi) {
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
            "lokasi": lokasi
          },
          beforeSend: function(output) {
            $('#output').html('Mohon Tunggu ..');
          },
          success: function(output) {
            $('#output').html(output.output);
            $('#lokasi').html(output.dropdown);
            $('#table1').DataTable({
            	"bDestroy": true,
            		paging: false
            });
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