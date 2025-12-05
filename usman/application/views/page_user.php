<link rel="stylesheet" href="<?php echo base_url();?>assets/bootstrap/css/bootstrap.min.css">
<script src="<?php echo base_url();?>assets/plugins/jQuery/jquery-2.2.3.min.js"></script>
  
<section class="content">
  <div class="row">

	<div class="col-md-12">
	  <div class="box box-danger">
		<div class="box-body">

<button class="btn btn-success" onClick="add_book()"><i class="glyphicon glyphicon-plus"></i> Add User</button>
    <br />
    <br />
	
		<table id="example1" class="table table-bordered table-striped">
		<thead>
		<tr>
		<th>No.</th>
		<th>Username</th>
		<th>Nama PIC</th>
		<th>Kantor</th>
		<th>Group</th>
		<th>&nbsp;</th>
		</tr>
		</thead>
		<tbody>
		<?php $no=0; foreach($dauser->result() as $row){ ?>
		<tr class="<?php if($no++%2 == 0) echo 'even'; else echo 'odd';?>">
		<td align='center'><?php echo $no;?>.</td> 
		<td><?php echo $row->IDUSER;?></td> 
		<td><?php echo $row->NAMA;?></td> 
		<td><?php echo $row->SUB_BRANCH_NAME;?></td> 
		<td><?php echo $row->IDGROP;?></td> 
		<td align='center'>
		<div class='row'>
		<button class="btn btn-info btn-xs" onClick="edit_user('<?php echo $this->encrypt->encode($row->IDUSER);?>')"><i class="fa fa-pencil"></i></button>
		<!-- edit_pass -->
		<button class="btn btn-danger btn-xs" onClick="delete_book('<?php echo $this->encrypt->encode($row->IDUSER);?>')"><i class="fa fa-close"></i></button>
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
        url : "<?php echo base_url('');?>index.php/member/edituser/"+ id,
        type: "GET",
        dataType: "JSON",
        success: function(data)
        {
            $('[name="book_dt0"]').val(data.IDUSER);
            $('[name="book_dt1"]').val(data.IDUSER);
            $('[name="namapic"]').val(data.NAMA);
            $('[name="book_dt3"]').val(data.OUTLET);
            $('[name="book_dt4"]').val(data.IDGROP);

            $('#modal_form_user').modal('show'); // show bootstrap modal when complete loaded
            $('.modal-title').text('Edit User PIC Aplikasi'); // Set title to Bootstrap modal title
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
          url = "<?php echo base_url('index.php/member/adduser')?>";
      } else {
        url = "<?php echo base_url('index.php/member/updateuser')?>";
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
            { alert('Error.. field tidak boleh kosong');
            }
        });
    }

    function delete_book(id)
    {
      if(confirm('Anda yakin akan menghapus data ini ?'))
      {
          $.ajax({
            url : "<?php echo base_url('');?>index.php/member/deleteuser/"+ id,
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



            function edit_pass(id)
            {
              save_method = 'updatepass';
              $('#form1')[0].reset(); 
              $.ajax({
                url : "<?php echo base_url('index.php/member/getuser')?>/"+ id,
                type: "GET",
                dataType: "JSON",
                success: function(data)
                {   $('[name="book_id"]').val(data.IDUSER);
                    $('#modal_form_pass').modal('show'); 
                    $('.modal-title').text('Edit password '+data.NAMA); 
                },
                error: function (jqXHR, textStatus, errorThrown)
                { alert('Error get data from ajax');  }
            });
            }

            function save1()
            {
              var url;
              if(save_method == 'updatepass') {
                  url = "<?php echo base_url('index.php/member/updtpass')?>";
              } else {
                url = "<?php //echo site_url('c_hcs/updtlevel')?>";
              }
                  $.ajax({
                    url : url,
                    type: "POST",
                    data: $('#form1').serialize(),
                    dataType: "JSON",
                    success: function(data)
                    { $('#modal_form_pass').modal('hide');
                      location.reload(); // for reload a page
                    },
                    error: function (jqXHR, textStatus, errorThrown)
                    { alert('Error adding / update data');
                    }
                });
            }

function hanyaAngka(evt) {
  var charCode = (evt.which) ? evt.which : event.keyCode
   if (charCode > 31 && (charCode < 48 || charCode > 57))
	return false;
  return true;
}
function myFunction() {
    var y = document.getElementById("namapic");
    y.value = y.value.toUpperCase();
}
</script>







<!-- - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - Bootstrap modal -->
<div class="modal fade" id="modal_form_pass" role="dialog">
<div class="modal-dialog">
<div class="modal-content">
  <div class="modal-header">
  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
  <h3 class="modal-title">Form</h3>
  </div>
  <div class="modal-body form">
  <form action="#" id="form1" class="form-horizontal">
    <input type="hidden" value="" name="book_id"/>
    <div class="form-body">
    <div class="form-group">
      <label class="control-label col-md-3">Password Baru</label>
      <div class="col-md-9">
      <input name="book_isbn" placeholder="Password Baru" class="form-control" type="text" required/>
      </div>
    </div>
    </div>
  </form>
    </div>
    <div class="modal-footer">
    <button type="button" id="btnSave" onClick="save1()" class="btn btn-primary">Save</button>
    <button type="button" class="btn btn-danger" data-dismiss="modal">Cancel</button>
    </div>
  </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<!-- End Bootstrap modal -->




<!-- - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - Bootstrap modal -->
<div class="modal fade" id="modal_form_user" role="dialog">
<div class="modal-dialog">
<div class="modal-content">
  <div class="modal-header">
  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
  <h3 class="modal-title">User PIC Aplikasi</h3>
  </div>
  <div class="modal-body form">
  <form action="#" id="form2" class="form-horizontal">
    <input type="hidden" value="" name="book_dt0"/>
    <div class="form-body">
    <div class="form-group">
      <label class="control-label col-md-3">Username</label>
      <div class="col-md-9">
      <input name="book_dt1" placeholder="Username" class="form-control" type="text" required/>
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-md-3">Nama PIC</label>
      <div class="col-md-9">
      <input name="namapic" id="namapic" placeholder="Nama PIC" class="form-control" type="text" onkeyup="myFunction()" required/>
      </div>
    </div>

    <div class="form-group">
      <label class="control-label col-md-3">Kantor</label>
      <div class="col-md-9">
    <select class="form-control" name="book_dt3" required/>
    <option value=""></option>
    <?php foreach($kantor->result() as $row1) { ?>
    <option value="<?php echo $row1->BRANCH_CODE;?>"><?php echo $row1->BRANCH_CODE.' : '.$row1->BRANCH_NAME;?></option>
    <?php } ?>
    </select> 
      </div>
    </div>
<?php if($this->session->userdata('cdgrop')=='IDG'||$this->session->userdata('cdgrop')=='CISO') { ?>
    <div class="form-group">
      <label class="control-label col-md-3">Group Level</label>
      <div class="col-md-9">
    <select class="form-control" name="book_dt4" required/>
    <option value=""></option>
    <?php foreach($group->result() as $row1) { ?>
    <option value="<?php echo $row1->GROPID;?>"><?php echo $row1->GROPNAMA;?></option>
    <?php } ?>
    </select> 
      </div>
    </div>
<?php } else { ?>
	<input type="hidden" value="BRANCH" name="book_dt4">
<?php }  ?>	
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

