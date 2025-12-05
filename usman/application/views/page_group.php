<link rel="stylesheet" href="<?php echo base_url();?>assets/bootstrap/css/bootstrap.min.css">
<script src="<?php echo base_url();?>assets/plugins/jQuery/jquery-2.2.3.min.js"></script>
  
<section class="content">
  <div class="row">
	<div class="col-md-12">
	  <div class="box box-danger">
		<div class="box-body">

<button class="btn btn-success" onClick="add_book()"><i class="glyphicon glyphicon-plus"></i> Add Group</button>
    <br />
    <br />
	
		<table id="example1" class="table table-bordered table-striped">
		<thead>
		<tr>
		<th width="5%">No.</th>
		<th>GROUP CODE</th>
		<th>GROUP NAME</th>
		<th>&nbsp;</th>
		</tr>
		</thead>
		<tbody>
		<?php $no=0; foreach($group->result() as $row){ ?>
		<tr class="<?php if($no++%2 == 0) echo 'even'; else echo 'odd';?>">
		<td align='center'><?php echo $no;?>.</td> 
		<td><?php echo $row->GROPID;?></td> 
		<td><?php echo $row->GROPNAMA;?></td> 
		<td align='center'>
		<div class='row'>
		<button class="btn btn-info btn-xs" onClick="edit_user('<?php echo $this->encrypt->encode($row->GROPID);?>')"><i class="fa fa-pencil"></i></button>
		<!-- edit_pass -->
		<button class="btn btn-danger btn-xs" onClick="delete_book('<?php echo $this->encrypt->encode($row->GROPID);?>')"><i class="fa fa-close"></i></button>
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
        url : "<?php echo base_url('');?>index.php/member/editgroup/"+id,
        type: "GET",
        dataType: "JSON",
        success: function(data)
        {
            $('[name="book_dt0"]').val(data.GROPID);
            $('[name="book_dt1"]').val(data.GROPID);
            $('[name="namapic"]').val(data.GROPNAMA);

            $('#modal_form_user').modal('show'); // show bootstrap modal when complete loaded
            $('.modal-title').text('Edit Group Aplikasi'); // Set title to Bootstrap modal title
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
          url = "<?php echo base_url('index.php/member/addgroup')?>";
      } else {
        url = "<?php echo base_url('index.php/member/updategroup')?>";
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
            { alert('Error.. field tidak terisi atau Code sudah ada');
            }
        });
    }

    function delete_book(id)
    {
      if(confirm('Anda yakin akan menghapus data ini ?'))  
      {
          $.ajax({
            url : "<?php echo base_url('');?>index.php/member/deletegroup/"+id,
            type: "POST",
            dataType: "JSON",
            success: function(data)
            {
              if(data.output == '201'){
                alert("MOHON MAAF, GROUP SUDAH DIPAKAI USER , HARAP MEMBUAT GROUP BARU LALU MIGRASIKAN USER YANG MASIH TER-RECORD KE GROUP BARU TERLEBIH DAHULU");
              }else{
                alert('sukses');
               location.reload();
              }
              // alert(data.output);
            },
            error: function (jqXHR, textStatus, errorThrown)
            {
                alert('Error deleting data');
            }
        });
      } 
    }


function myFunction() {
    var y = document.getElementById("book_dt1");
	var x = document.getElementById("namapic");
    y.value = y.value.toUpperCase();
	x.value = x.value.toUpperCase();
}
</script>






<!-- - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - Bootstrap modal -->
<div class="modal fade" id="modal_form_user" role="dialog">
<div class="modal-dialog">
<div class="modal-content">
  <div class="modal-header">
  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
  <h3 class="modal-title">Group Aplikasi</h3>
  </div>
  <div class="modal-body form">
  <form action="#" id="form2" class="form-horizontal">
    <input type="hidden" value="" name="book_dt0"/>
    <div class="form-body">
    <div class="form-group">
      <label class="control-label col-md-3">Group Code</label>
      <div class="col-md-9">
      <input name="book_dt1" id="book_dt1" placeholder="Group Code" class="form-control" type="text" onkeyup="myFunction()" maxlength="12" required/>
      </div>
    </div>
    <div class="form-group">
      <label class="control-label col-md-3">Group Name</label>
      <div class="col-md-9">
      <input name="namapic" id="namapic" placeholder="Group Name" class="form-control" type="text" onkeyup="myFunction()" maxlength="255" required/>
      </div>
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

