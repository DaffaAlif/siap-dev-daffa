<link rel="stylesheet" href="<?php echo base_url();?>assets/bootstrap/css/bootstrap.min.css">
<script src="<?php echo base_url();?>assets/plugins/jQuery/jquery-2.2.3.min.js"></script>
  <style>
    .sorting_1{
      text-align: center;
      width: 1% !important;
    }
    .sorting_asc{
      width: -1px !important;
      text-align: center;
    }
    .odd,.even{
      text-align: left;
    }
    div.dataTables_info {
      padding-top: 8px;
      white-space: nowrap;
      text-align: left;
    }
  </style>
<section class="content">
  <div class="row">

	<div class="col-md-12">
	  <div class="box box-danger">
		<div class="box-body">

<button class="btn btn-success" onClick="add_book()"><i class="glyphicon glyphicon-plus"></i> Add User</button>
  <br />
    <br />
		<div class="form-group">
		  <label class="control-label col-md-3">Pilih Status :</label>
		  <div class="col-md-8">
			<select class="form-control" id="getlist" onChange="return getlist()">
			  <option>--Harap Pilih--</option>
			  <option value="1">Aktif</option>
			  <option value="0">Tidak Aktif</option>
			</select> <br><br>
		  </div>
		</div>
		  <div id="output2"></div>
		</div>
	  </div>
	</div>

  </div>
</section>

<script src="http://10.0.114.35/assets/libs/jquery/jquery.min.js"></script>
<!-- <script>
    $(function () {
       $('#table1').DataTable({
              "bDestroy": true,
                paging: false
            });

  });

</script> -->
<script>
var save_method; //for save method string
var table;
  function add_book()
    {

      save_method = 'add';
      $('#form2')[0].reset(); // reset form on modals
      $('#modal_form_user').modal('show'); // show bootstrap modal
      var groupid = $('#id_group').val();
      var username = $('#email').val();
      var penempatan = $('#lokasi').val();
      var pic = $('#nama').val();
      cek();
      if(groupid == null || groupid == ''){
        $('#lokasi').attr('disabled','true');
      }

      // return ceklist(groupid,username,penempatan,pic);
    $("input").change(function(){
        $(this).parent().parent().removeClass('has-error');
        $(this).next().empty();
    });
  }


    function penempatan() {
        var dInput = $('#book_dt3').val();
        $('#pic').val(dInput);
      }

    function edit_user(id)
    {
      save_method = 'update';
      $('#form2')[0].reset(); // reset form on modals
      $.ajax({
        url : "<?php echo base_url('');?>member/editusman/"+ id,
        type: "POST",
        dataType: "JSON",
        success: function(data)
        {
            $('[name="book_dt0"]').val(data.EMAIL);
            $('[name="email"]').val(data.EMAIL);
            $('[name="nama"]').val(data.NAME);
            $('[name="lokasi"]').val(data.USER_TYPE);
            $('[name="loc"]').val(data.USER_TYPE);
            $('[name="id_group"]').val(data.DIVISI);
            $('#modal_form_user').modal('show'); // show bootstrap modal when complete loaded
            $('.modal-title').text('Edit User PIC Aplikasi'); // Set title to Bootstrap modal title
            // var groupid = $('#id_group').val();
            // var username = $('#email').val();
            // var penempatan = $('#lokasi').val();
            // var pic = $('#nama').val();
            // var loc = $('#loc').val();
            $('#output').removeAttr('style');
            return ceklist(data.DIVISI,data.EMAIL,data.USER_TYPE,data.NAME,data.BRANCH_CD,data.IS_ACTIVE,data.MULAI,data.EXP,'edit');
        },
        error: function (jqXHR, textStatus, errorThrown)
        {
            alert('Error get data from ajax');
        }
    });
    }

   
          
function hanyaAngka(evt) {
  var charCode = (evt.which) ? evt.which : event.keyCode
   if (charCode > 31 && (charCode < 48 || charCode > 57))
	return false;
  return true;
}

function cek() {
  var groupid = $('#id_group').val();
  var username = $('#email').val();
  var penempatan = $('#lokasi').val();
  var pic = $('#nama').val();
  var loc = $('#loc').val();
  var status = $('#status').val();
  var start = $('#start').val();
  var exp = $('#exp').val();
  $('#output').removeAttr('style');

  return ceklist(groupid,username,penempatan,pic,loc,status,start,exp,'tambah');
}
// onChange="return ceklist()"
  function getlist(variable) {
        var variable = $('#getlist').val();
        var url = './usman_list';
        $.ajax({
          async: true,
          url: url,
          dataType: 'json',
          type: "POST",
          data: {
            "variable": variable
          },
          beforeSend: function(output) {
            $('#output2').html('Mohon Tunggu ..');
          },
          success: function(output) {
            $('#output2').html(output.output);
            $('#example1').DataTable();
          },
          error: function(output) {
            $('#output2').html("");
          }
        });
      }
  function ceklist(groupid,username,penempatan,pic,loc,status,start,exp,aksi) {
        var url = './dapatmenu';

        $.ajax({
          async: true,
          url: url,
          dataType: 'json',
          type: "POST",
          data: {
            "groupid": groupid,
            "username": username,
            "pic": pic,
            "aksi": aksi,
            "aksi": aksi,
            "loc": loc,
            "penempatan": penempatan,
            "start": start,
            "exp": exp
          },
          beforeSend: function(output) {
            $('#output').html('Mohon Tunggu ..');
          },
          success: function(output) {
            //    "groupid": groupid,
            // "username": username,
            // "pic": nama,
            // "aksi": aksi,
            // "loc": loc,
            // "lokasi": lokasi
            if(aksi == 'tambah'){
              var uri = '?groupid=&username=&pic=&loc=&lokasi=&aksi=tambah';
              var param = 'usermenu';
            }else{
              var uri = '?groupid='+groupid+'&username='+username+'&pic='+pic+'&loc='+loc+'&lokasi='+lokasi+'&status='+status+'&start='+start+'&exp='+exp+'&aksi=edit';
              var param = 'usermenuEdit';
            }
            var lokasi = '';
            $('#output').html('<iframe SECURITY="restricted" src="<?php echo base_url()?>index.php/Curl/'+param+''+uri+'" height="450" width="100%" title="Iframe Example"></iframe><script>$(\'#table1\').DataTable({"bDestroy": true,paging: false});<//script> ');
            $('#lokasi').removeAttr('disabled');
            $('#lokasi').html(output.dropdown);
            $('#table1').DataTable({
              "bDestroy": true,
                paging: false
            });
          },
          error: function(output) {
            alert('Gagal Silahkan Coba Lagi!');
            $('#output').html("");
          }
        });
      }
</script>





<!-- - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - Bootstrap modal -->
<div class="modal fade" id="modal_form_user" role="dialog">
<div class="modal-dialog" style="width:1250px;">
<div class="modal-content">
  <div class="modal-header">
  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
  <h3 class="modal-title">User PIC Aplikasi</h3>
  </div>
  <div class="modal-body form">
  <form action="#" id="form2" class="form-horizontal">
    <input type="hidden" value="" name="book_dt0"/>
    <div class="form-body">
     <div id="output"></div>
    </div>
    </form>
    </div>
    <div class="modal-footer">
     <!-- <div id="output"></div> -->
    </div>
  </div><!-- /.modal-content -->
  </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<!-- End Bootstrap modal -->

