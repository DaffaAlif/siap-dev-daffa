<link rel="stylesheet" href="<?php echo base_url();?>assets/bootstrap/css/bootstrap.min.css">
<script src="<?php echo base_url();?>assets/plugins/jQuery/jquery-2.2.3.min.js"></script>
  
<section class="content">
  <div class="row">
	<div class="col-md-12">
	  <div class="box box-danger">
		<div class="box-body">

<button class="btn btn-success" onClick="add_book()"><i class="glyphicon glyphicon-plus"></i> Add Menu</button>
    <br />
    <br />
	
<!--		<table id="example1" class="table table-bordered table-striped"> -->
		<table class="table table-bordered table-striped">
		<thead>
		<tr>
		<th width="5%">No.</th>
		<th>ID MENU</th>
		<th>ID PARENT</th>
		<th>SUBJEK</th>
		<th>URL FUNCTION</th>
		<th>HOVER</th>
		<th>ASC ID1</th>
    <th>ASC ID2</th>
		<th>STATUS</th>
		<th>&nbsp;</th>
		</tr>
		</thead>
		<tbody>
		<?php $no=0; foreach($group->result() as $row){ ?>
		<tr class="<?php if($no++%2 == 0) echo 'even'; else echo 'odd';?>">
		<td align='center'><?php echo $no;?>.</td> 
		<td align='center'><?php echo $row->IDMENU;?></td> 
		<td align='center'><?php echo $row->IDPARENT;?></td> 
		<td><?php if($row->IDPARENT==0) {echo "<b>".$row->TITLE."</b>";} else {echo "&emsp;&#8227; <i>".$row->TITLE."</i>";}?></td> 
		<td><?php echo $row->URL;?></td> 
		<td><?php echo $row->HOVER;?></td> 
		<td align='center'><?php echo $row->CAT_1;?></td> 
    <td align='center'><?php echo $row->CAT_2;?></td> 
		<td align='center'><?php if($row->IDPARENT==0){echo '#';}elseif($row->IS_ACTIVE == 1){echo 'aktif';}else{echo 'tidak aktif';}?></td> 
		<td align='center'>
		<div class='row'>
		<button class="btn btn-info btn-xs" onClick="edit_user('<?php echo $this->encrypt->encode($row->IDMENU);?>')"><i class="fa fa-pencil"></i></button>
		<button class="btn btn-danger btn-xs" onClick="delete_book('<?php echo $this->encrypt->encode($row->IDMENU);?>')"><i class="fa fa-close"></i></button>
		</div>
		</td> 
		</tr>
		<?php } ?>
		</tbody>
		</table>

		  </div>
		</div>
	  </div>
	</div>
</div>
</section>



<script>
  $(function () {
    $('#example1').DataTable({
      "paging": true,
      "lengthChange": true,
      "searching": true,
      "ordering": true,
      "info": true,
      "autoWidth": true
    });
  });

var save_method; //for save method string
var table;

    function add_book()
    {
      save_method = 'add';
      $('#form2')[0].reset(); // reset form on modals
      $('#modal_form_user').modal('show'); // show bootstrap modal
      $('#menu').html('<div class="form-group"><label class="control-label col-md-3">Status</label><div class="col-md-9"><select class="form-control" id="getstatus" name="getstatus"><option value="" selected>--Harap Pilih--</option><option value="1">Aktif</option><option value="0">Tidak Aktif</option></select></div></div>');
      $("input").change(function(){
        $(this).parent().parent().removeClass('has-error');
        $(this).next().empty();
          
    });
    }

    function edit_user(id)
    {
      save_method = 'update';
      $('#form2')[0].reset(); // reset form on modals
      $.ajax({
        url : "<?php echo base_url('');?>index.php/member/editmenu/"+id,
        type: "GET",
        dataType: "JSON",
        success: function(data)
        {
            $('[name="book_dt0"]').val(data.IDMENU);
            $('[name="book_dt1"]').val(data.IDMENU);
            $('[name="book_dt2"]').val(data.IDPARENT);
            $('[name="book_dt3"]').val(data.TITLE);
            $('[name="book_dt4"]').val(data.URL);
            $('[name="book_dt5"]').val(data.HOVER);
            $('[name="book_dt6"]').val(data.CAT_1);
            $('[name="book_dt7"]').val(data.CAT_2);
            $('[name="getstatus"]').val(data.IS_ACTIVE);
            var aktif = "";
            if(data.IS_ACTIVE == ''){
              var aktif = '<option selected>--Harap Pilih--</option><option value="1">Aktif</option><option value="0">Tidak Aktif</option>';
            }else if(data.IS_ACTIVE == 0){
              var aktif = '<option>--Harap Pilih--</option><option value="1">Aktif</option><option value="0" selected>Tidak Aktif</option>';
            }else{
              var aktif = '<option>--Harap Pilih--</option><option value="1" selected>Aktif</option><option value="0">Tidak Aktif</option>';
            }
            if(data.IDPARENT == 0){
              $('#menu').html('');
            }else{
              $('#menu').html('<div class="form-group"><label class="control-label col-md-3">Status</label><div class="col-md-9"><select class="form-control" id="getstatus" name="getstatus">'+aktif+'</select></div></div>')
            }
            $('#modal_form_user').modal('show'); // show bootstrap modal when complete loaded
            $('.modal-title').text('Edit Menu Aplikasi'); // Set title to Bootstrap modal title
        },
        error: function (jqXHR, textStatus, errorThrown)
        {
            alert('Error get data from ajax');
        }
    });
    }

    function save2()
    {
      var url;
      if(save_method == 'add') {
          url = "<?php echo base_url('index.php/member/addmenu')?>";
      } else {
        url = "<?php echo base_url('index.php/member/updatemenu')?>";
      }
          $.ajax({
            url : url,
            type: "POST",
            data: $('#form2').serialize(),
            dataType: "JSON",
            success: function(data)
            { $('#modal_form_user').modal('hide');
              location.reload(); // for reload a page
            },
            error: function (jqXHR, textStatus, errorThrown)
            { alert('Error.. field tidak terisi atau IdMenu sudah ada');
            }
        });
    }

    function delete_book(id)
    {
      if(confirm('Anda yakin akan menghapus data ini ?'))  
      {
          $.ajax({
            url : "<?php echo base_url('');?>index.php/member/deletemenu/"+id,
            type: "POST",
            dataType: "JSON",
            success: function(data)
            {
               location.reload();
            },
            error: function (jqXHR, textStatus, errorThrown)
            {
                alert('Error deleting data');
            }
        });
      } 
    }



function hanyaAngka(e){
	var keyCode = e.keyCode ? e.keyCode : e.which;
	if((keyCode<48||keyCode>58) && keyCode!=8 && keyCode!=9) 
	{
	return false;
	}
	return true;
}
function myFunction() {
    var y = document.getElementById("book_dtz");
    y.value = y.value.toUpperCase();
}
</script>






<!-- - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - Bootstrap modal -->
<div class="modal fade" id="modal_form_user" role="dialog">
<div class="modal-dialog">
<div class="modal-content">
  <div class="modal-header">
  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
  <h3 class="modal-title">Menu Aplikasi</h3>
  </div>
  <div class="modal-body form">
  <form action="#" id="form2" class="form-horizontal">
    <input type="hidden" value="" name="book_dt0"/>
    <div class="form-body">
    <div class="form-group">
      <label class="control-label col-md-3">ID Menu</label>
      <div class="col-md-9">
      <input name="book_dt1" id="book_dt1" placeholder="ID Menu" class="form-control" type="text" onkeypress="return hanyaAngka(event);" maxlength="5" required/>
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-md-3">ID Parent</label>
      <div class="col-md-9">
      <input name="book_dt2" id="book_dt2" placeholder="ID Parent" class="form-control" type="text" onkeypress="return hanyaAngka(event);" maxlength="5" required/>
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-md-3">Subjek</label>
      <div class="col-md-9">
      <input name="book_dt3" id="book_dt3" placeholder="Subjek" class="form-control" type="text" maxlength="255" required/>
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-md-3">Url Function</label>
      <div class="col-md-9">
      <input name="book_dt4" id="book_dt4" placeholder="Url Function" class="form-control" type="text" maxlength="255" required/>
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-md-3">Hover</label>
      <div class="col-md-9">
      <input name="book_dt5" id="book_dt5" placeholder="Hover" class="form-control" type="text" maxlength="255" required/>
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-md-3">Asc Id Menu</label>
      <div class="col-md-9">
      <input name="book_dt6" id="book_dt6" placeholder="Asc Id Menu" class="form-control" type="text" onkeypress="return hanyaAngka(event);" maxlength="5" required/>
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-md-3">Asc Id Parent</label>
      <div class="col-md-9">
      <input name="book_dt7" id="book_dt7" placeholder="Asc Id Parent" class="form-control" type="text" onkeypress="return hanyaAngka(event);" maxlength="5" required/>
      </div>
    </div>
    <div id="menu">
    </div>
  </form>
    </div>
    <div class="modal-footer">
    <button type="button" id="btnSave" onClick="save2()" class="btn btn-primary">Save</button>
    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
    </div>
  </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<!-- End Bootstrap modal -->

