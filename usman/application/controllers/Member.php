<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Member extends CI_Controller {
//	alamsyah.kebeng@gmail.com	
    function __construct(){
        parent::__construct();
        $this->load->model('m_welcome');
		$this->load->model('m_sintak');
		$this->load->library('upload');
		$this->load->library('encrypt');
		$this->load->library('form_validation');
		$this->load->helper('download');

		if($this->session->userdata('memberid')==NULL){
			redirect('welcome/logout');
		}
    }

	public function index()
	{
	redirect('member/home'); 			
	}

	public function home()
	{
		$this->data['notepage'] = 'Subjek';
		$this->data['contents'] = 'page_home';
		$this->data['list_menu'] = $this->m_welcome->get_list_menu();
		$this->load->view('page_starter',$this->data);
	}


	public function audit_trail()
	{	if($this->session->userdata('memberid')==NULL){
			redirect('welcome/logout');
		} else {
			if($this->input->post('urel')!='#')
			{
			$data_urel=$this->input->post('urel');
			$this->m_welcome->trac_in($data_urel);
			}
		}
	}
	
	public function usman()
	{
		$this->data['notepage'] = 'List Data User Manajemen';
		$this->data['contents'] = 'page_usman';
		if($this->session->userdata('cdgrop')=='MIS')
		{ 
		$query1='';
		$query='';} 
		else 
		{ 
		$query1='';
		$query='';
		}
		$this->data['dauser']	= $this->m_sintak->data_usman($query1);
		$this->data['kantor']	= $this->m_sintak->sel_distin($query);
		$this->data['group']	= $this->m_sintak->sel_all_order('USMAN.SIAP_GROUP','GROPID');

		$this->data['list_menu'] = $this->m_welcome->get_list_menu();
		$this->load->view('page_starter',$this->data);
	}



	public function userapp()
	{
		$this->data['notepage'] = 'List Data User Aplikasi';
		$this->data['contents'] = 'page_user';
		if($this->session->userdata('cdgrop')=='IDG')
		{ 
		$query1='';
		$query='';} 
		else 
		{ 
		$query1='';
		$query='';
		}
		$this->data['dauser']	= $this->m_sintak->data_user($query1);
		$this->data['kantor']	= $this->m_sintak->sel_distin($query);
		$this->data['group']	= $this->m_sintak->sel_all_order('USMAN.SIAP_GROUP','GROPID');

		$this->data['list_menu'] = $this->m_welcome->get_list_menu();
		$this->load->view('page_starter',$this->data);
	}
	public function adduser(){
//		$kodktr=explode("-",$this->input->post('book_dt3'));
		$kouser=explode("@",$this->input->post('book_dt1'));
		$data = array(
			'IDUSER' 	=> $kouser[0],
			'IDPASS' 	=> '$2y$10$vjwEmZXe/wMBugfYG0Ygeeyxx.sXtCuSt3zdQeMeYQnch2bsTEsjO', //12345
			'NAMA' 		=> $this->input->post('namapic'),
			'OUTLET' 	=> $this->input->post('book_dt3'),
			'IDGROP' 	=> $this->input->post('book_dt4'),
			'FOTO' 		=> 'nofoto.jpg',
			'SUBRAN' 	=> '',
			'IDLYER' 	=> 'User',
		);
		if($this->input->post('book_dt1')==''||$this->input->post('namapic')==''||$this->input->post('book_dt3')==''||$this->input->post('book_dt4')=='')
		{ echo "<script>alert('Data Gagal Simpan, Data harus Terisi Semua'); history.go(-1);</script>"; }
		else { $this->m_sintak->add_data_ora('USMAN.SIAP_USER',$data); }
		echo json_encode(array("status" => TRUE));
	}
	public function edituser($ida){
		$id=$this->encrypt->decode($ida);
		$data = $this->m_sintak->sel_1_kolom('USMAN.SIAP_USER','IDUSER',$id)->row();
		echo json_encode($data);
	}
	public function editusman($ida){
		$id= $ida;
		$data = $this->m_sintak->sel_2_kolom('ID',$id)->row();
		echo json_encode($data);
	}
	public function updateuser(){
		//$kodktr=explode("-",$this->input->post('book_dt3'));
		$kouser=explode("@",$this->input->post('book_dt1'));
		$data = array(
			'IDUSER' 	=> $kouser[0],
			'NAMA' 		=> $this->input->post('namapic'),
			'OUTLET' 	=> $this->input->post('book_dt3'),
			'IDGROP' 	=> $this->input->post('book_dt4'),
			'SUBRAN' 	=> '',
		);
		if($this->input->post('book_dt1')==''||$this->input->post('namapic')==''||$this->input->post('book_dt3')==''||$this->input->post('book_dt4')=='')
		{ echo "<script>alert('Data Gagal Simpan, Data harus Terisi Semua'); history.go(-1);</script>"; }
		else {$this->m_sintak->upd_row_arr('USMAN.SIAP_USER',array('IDUSER'=>$this->input->post('book_dt0')),$data);}
		echo json_encode(array("status" => TRUE));
	}		
	public function deleteuser($ida){
		$id=$this->encrypt->decode($ida);
		$this->m_sintak->delete_data('USMAN.SIAP_USER','IDUSER',$id);
		echo json_encode(array("status" => TRUE));
	}		



	public function groupapp()
	{
		$this->data['notepage'] = 'List Data Group Aplikasi';
		$this->data['contents'] = 'page_group';
		$this->data['group']	= $this->m_sintak->sel_all_order('USMAN.SIAP_GROUP','GROPID');
		$this->data['list_menu'] = $this->m_welcome->get_list_menu();
		$this->load->view('page_starter',$this->data);
	}
	public function addgroup(){
		$data = array(
			'GROPID'	=> $this->input->post('book_dt1'),
			'GROPNAMA' 	=> $this->input->post('namapic'),
		);
		if($this->input->post('book_dt1')==''||$this->input->post('namapic')=='')
		{ echo "<script>alert('error.. Data tidak terisi atau Code sudah ada'); history.go(-1);</script>"; }
		else { $this->m_sintak->add_data_ora('USMAN.SIAP_GROUP',$data); }
		echo json_encode(array("status" => TRUE));
	}
	public function editgroup($ida){
		$id=$this->encrypt->decode($ida);
		$data = $this->m_sintak->sel_1_kolom('USMAN.SIAP_GROUP','GROPID',$id)->row();
		echo json_encode($data);
	}
	public function updategroup(){
		$data = array(
			'GROPID' 	=> $this->input->post('book_dt1'),
			'GROPNAMA' 	=> $this->input->post('namapic'),
		);
		$data2 = array(
			'GROUPID' 	=> $this->input->post('book_dt1'),
		);
		if($this->input->post('book_dt1')==''||$this->input->post('namapic')=='')
		{ 
			echo "<script>alert('error.. Data tidak terisi atau Code sudah ada'); history.go(-1);</script>"; 
		}
		else {

			$this->m_sintak->upd_row_arr('USMAN.SIAP_GROUP',array('GROPID'=>$this->input->post('book_dt0')),$data);

			$this->m_sintak->upd_row_arr('USMAN.SIAP_USER_MENU',array('GROUPID'=>$this->input->post('book_dt0')),$data2);
			$this->m_sintak->upd_row_arr('USMAN.SIAP_GROUP_MENU',array('GROUPID'=>$this->input->post('book_dt0')),$data2);
		}
		echo json_encode(array("status" => TRUE));
	}		
	public function deletegroup($ida){
		$id=$this->encrypt->decode($ida);
		$cek = $this->m_sintak->cek_group($id)->result();
		foreach ($cek as $key) {
		$total =  $key->TOTAL;
		}
		// echo $total;die();
		if($total == 0){
			$this->m_sintak->delete_data('USMAN.SIAP_GROUP','GROPID',$id);
			$this->m_sintak->delete_data('USMAN.SIAP_GROUP_MENU','GROUPID',$id);
			$a['output'] = '200';
			// echo json_encode(array("status" => TRUE));
		}else{
			$a['output'] = '201';
		}
		echo json_encode($a,true);
		// $this->m_sintak->delete_data('USMAN.SIAP_GROUP','GROPID',$id);
	}		



	public function menuapp()
	{
		$this->data['notepage'] = 'List Menu Aplikasi';
		$this->data['contents'] = 'page_datamenu';
		$this->data['group']	= $this->m_sintak->sel_data_menu();
		$this->data['list_menu'] = $this->m_welcome->get_list_menu();
		$this->load->view('page_starter',$this->data);
	}
	//s
	public function addmenu(){
		$data = array(
			'IDMENU'	=> $this->input->post('book_dt1'),
			'IDPARENT' 	=> $this->input->post('book_dt2'),
			'TITLE' 	=> $this->input->post('book_dt3'),
			'URL' 		=> $this->input->post('book_dt4'),
			'HOVER' 	=> $this->input->post('book_dt5'),
			'CAT_1' 	=> $this->input->post('book_dt6'),
			'CAT_2' 	=> $this->input->post('book_dt7'),
			'IS_ACTIVE' 	=> $this->input->post('getstatus'),
		);
		if($this->input->post('book_dt1')==''||$this->input->post('book_dt2')==''||$this->input->post('book_dt3')==''||$this->input->post('book_dt4')=='')
		{ echo "<script>alert('error.. Data tidak terisi atau IdMenu sudah ada'); history.go(-1);</script>"; }
		else { $this->m_sintak->add_data_ora('USMAN.SIAP_MENU',$data); }
		echo json_encode(array("status" => TRUE));
	}
	public function editmenu($ida){
		$id=$this->encrypt->decode($ida);
		$data = $this->m_sintak->sel_1_kolom('USMAN.SIAP_MENU','IDMENU',$id)->row();
		echo json_encode($data);
	}
	public function updatemenu(){
		$data = array(
			'IDMENU' 	=> $this->input->post('book_dt1'),
			'IDPARENT' 	=> $this->input->post('book_dt2'),
			'TITLE' 	=> $this->input->post('book_dt3'),
			'URL' 		=> $this->input->post('book_dt4'),
			'HOVER' 	=> $this->input->post('book_dt5'),
			'CAT_1' 	=> $this->input->post('book_dt6'),
			'CAT_2' 	=> $this->input->post('book_dt7'),
			'IS_ACTIVE' 	=> $this->input->post('getstatus'),
		);
		if($this->input->post('book_dt1')==''||$this->input->post('book_dt2')==''||$this->input->post('book_dt3')==''||$this->input->post('book_dt4')=='')
		{ echo "<script>alert('error.. Data tidak terisi atau IdMenu sudah ada'); history.go(-1);</script>"; }
		else {$this->m_sintak->upd_row_arr('USMAN.SIAP_MENU',array('IDMENU'=>$this->input->post('book_dt0')),$data);}
		echo json_encode(array("status" => TRUE));
	}		
	public function deletemenu($ida){
		$id=$this->encrypt->decode($ida);
		$this->m_sintak->delete_data('USMAN.SIAP_MENU','IDMENU',$id);
		echo json_encode(array("status" => TRUE));
	}		



	public function groupmenu()
	{
		$this->data['notepage'] = 'List Group Menu Aplikasi';
		$this->data['contents'] = 'page_groupmenu';
		$this->data['datagroup']= $this->m_sintak->sel_all_order('USMAN.SIAP_GROUP','GROPID');
		if($this->input->post('id_group')) {
		$this->data['group']	= $this->m_sintak->sel_group_menu($this->input->post('id_group'));
		}
		if(isset($_POST['save'])) {
			$this->m_sintak->delete_data('USMAN.SIAP_GROUP_MENU','GROUPID',$this->input->post('id_group'));
			

			$cek_id = $_POST['cekbox'];
			for ($i=0; $i < count($cek_id); $i++) 
			{ 
			   $data = array(
			   		'MENUID' => $cek_id[$i],
					'GROUPID'=> $this->input->post('id_group'),
				);
			   $data2 = $cek_id[$i];
			   $this->m_sintak->add_data_ora('USMAN.SIAP_GROUP_MENU',$data);
			   $this->m_sintak->add_data_menu_user($data2,$this->input->post('id_group'));

			}
			   $this->m_sintak->clean_user_grup($this->input->post('id_group'));
			   $this->m_sintak->delete_user_menu_grup("USMAN.SIAP_GROUP_MENU",$this->input->post('id_group'));
			   $this->m_sintak->add_user_menu_grup("USMAN.SIAP_GROUP_MENU",$this->input->post('id_group'),'');

			   $this->m_sintak->delete_user_menu_grup("USMAN.SIAP_USER_MENU",$this->input->post('id_group'));

			   $this->m_sintak->add_user_menu_grup("USMAN.SIAP_USER_MENU",$this->input->post('id_group'),',USERID');



			// var_dump($data2);die();

			// $this->m_sintak->update_data2($this->input->post('id_group'));

		echo "<script>alert('Berhasil Simpan'); location.href=('groupmenu');</script>";		
		}
		$this->data['list_menu'] = $this->m_welcome->get_list_menu();
		$this->load->view('page_starter',$this->data);
	}

	public 	function dapatmenu()
	{
			$url = base_url()."index.php/Curl/usermenu";
			$param = $url;
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $param);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML,like Gecko) Chrome/27.0.1453.94 Safari/537.36");
			curl_setopt($ch, CURLOPT_HEADER, 0);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_TIMEOUT, 100);

			$output = curl_exec($ch);
			$a['output'] = $output;
			echo json_encode($a);
	}



	public function usermenu()
	{
		$this->data['notepage'] = 'User Menu Aplikasi';
		$this->data['contents'] = 'group_usermenu';
		$this->data['kantor']	= $this->m_sintak->sel_distin('');
		$this->data['datagroup']= $this->m_sintak->sel_all_order('USMAN.SIAP_GROUP','GROPID');
		$username = $this->input->post('username2');
		$username = explode('@', $username);
		$username = $username[0];

		if(isset($_POST['save'])) {
			$this->m_sintak->delete_data('USMAN.SIAP_USER_MENU','USERID',$username);
			$cek_id = $_POST['cekbox'];
			for ($i=0; $i < count($cek_id); $i++) 
			{ 
			   $data = array(
			   		'MENUID' => $cek_id[$i],
					'GROUPID'=> $this->input->post('id_groups2'),
					'USERID'=> $username,
				);
			   $this->m_sintak->add_data_ora('USMAN.SIAP_USER_MENU',$data);

			}

		return $this->adduser_ucup($this->input->post('username2'),$this->input->post('penempatan'),$this->input->post('id_groups2'),$this->input->post('pic2'));
		//($email,$fullName,$divisi,$branch)
		}
		$this->data['list_menu'] = $this->m_welcome->get_list_menu();
		$this->load->view('page_starter',$this->data);
	}

		public function usman_list()
	{
		$id = $this->input->post('variable');
		$dauser	= $this->m_sintak->data_usman($id);
		// $this->data['kantor']	= $this->m_sintak->sel_distin($query);
		// $this->data['group']	= $this->m_sintak->sel_all_order('USMAN.SIAP_GROUP','GROPID');
		// $this->data['list_menu'] = $this->m_welcome->get_list_menu();
		$body = '';
		$body .= '<table id="example1" class="table table-bordered table-striped"><thead><tr><th>No.</th><th>EMAIL</th><th>Nama</th><th>Penempatan</th><th>LOKASI</th><th>STATUS</th><th>&nbsp;</th></tr></thead>';
		$no=0; 
		foreach($dauser->result() as $row){
		$body .= '<tr class="'; 
		if($no++%2 == 0)  
			$body .= 'even'; 
		else 
			$body .= 'odd';
		 $body .= '"> <td align="center">';  $body .= $no;
		 $body .= '.</td> 
		<td> '.$row->EMAIL.'</td> 
		<td> '.$row->NAME.'</td> 
		<td> '.$row->PENEMPATAN.'</td> 
    	<td>'.$row->LOKASI.'</td> 
		<td>'.$row->STATUS.'</td> 
		<td align="center">
		<div class="row">
		<button class="btn btn-info btn-xs" onClick="edit_user(\''.$row->ID.'\')"><i class="fa fa-pencil"></i></button>
		</div>
		</td> 
		</tr>';
		}
		$body .= '</tbody></table>';

		$a['output'] = $body;
		echo json_encode($a,true);
	}
	public function cek_email(){
		$email = explode('@', $this->input->post('email'));
		$email = strtolower(trim($email[0]));
		$cek = $this->m_sintak->cek_email($email)->result();
		if(empty($cek)){
			$a['output'] = "200";
		}else{
			$a['output'] = "201";
		}
		echo json_encode($a);
	}

	public function usermenu_list()
	{
		$aksi = $this->input->post('aksi');
		$group = $this->input->post('groupid');
		$loc = $this->input->post('loc');
		$username = $this->input->post('username');
		$username = explode('@', $username);
		$username = $username[0];
		if($aksi == 'tambah'){
			$group	= $this->m_sintak->sel_group_menu($this->input->post('groupid'));
		}else{
			// echo $username;die();
			$group	= $this->m_sintak->sel_group_usman($username,$group);
		}
		// $group	= $this->m_sintak->sel_group_menu($this->input->post('groupid'));
		$cabang	= $this->m_sintak->sel_distin('');
		$ro	= $this->m_sintak->getRO('');
		$area	= $this->m_sintak->getAREA('');
		$kp	= $this->m_sintak->getKP('');
		$body = '';
		$body .= '<div class="row"><div class="col-md-12"><div class="box box-danger"><div class="box-body"><form action="" method="post" class="form-horizontal"><table id="table1" class="table table-bordered table-striped"><thead><tr><th width="5%">AKSES</th><th>MENU</th><th>HOVER</th></tr></thead>
		<tbody>';
		$no=0; 
		foreach($group->result() as $row){
			$body .= '<tr class="'; 
			if($no++%2 == 0) 
				$body .= 'even'; 
			else 
				$body .= 'odd';
			$body .= '">';
			$body .= '<td>'; 
			$checked = '';
			if($row->MENUID==$row->IDMENU){
				$checked = 'red';
				if($row->URL == '#'){
					$body .= '<center><input class="custom-control-input" style="display:none" type="checkbox" name="cekbox[]" value="'.$row->IDMENU.'" ></center>'; 
				}elseif($row->TITLE == 'Home'){
					$body .= '<center><input class="custom-control-input" style="display:none" type="checkbox" name="cekbox[]" value="'.$row->IDMENU.'" checked></center>'; 
				}else{
					$body .= '<center><input class="custom-control-input" type="checkbox" name="cekbox[]" value="'.$row->IDMENU.'" checked></center>'; 
				}
			}else{
				$checked = 'black';
				if($row->TITLE == 'Home'){
					$body .= '<center><input class="custom-control-input" style="display:none" type="checkbox" name="cekbox[]" value="'.$row->IDMENU.'" checked></center>'; 
				}elseif($row->URL == '#'){
					$body .= '<center><input class="custom-control-input" style="display:none" type="checkbox" name="cekbox[]" value="'.$row->IDMENU.'" ></center>'; 
				} else{
					$body .= '<center><input class="custom-control-input"  type="checkbox" name="cekbox[]" value="'.$row->IDMENU.'" ></center>'; 
				}
				
			}
			$body .= '</td><td>';
			if($row->IDPARENT==0) {
				if($row->TITLE == 'Home'){
					$body .= "&emsp;<b class='text-info' style='color:red'>".$row->TITLE."</b>";
				}else{
					$body .= "&emsp;<b class='text-info' style='color:".$checked."'>".$row->TITLE."</b>";
				}
			} else {
				$body .= "&emsp;&emsp;&#8227; <i class='text-primary' style='color:".$checked."'>".$row->TITLE."</i>";
			}
				$body .= '</td>'; 
				// $body .= '<td>'.$row->URL.'</td> ';
				$body .= '<td>'.$row->HOVER.'</td></tr> ';
		}
		$body .= '</tbody></table>
		
		<input type="hidden" value="'.$this->input->post('groupid').'" name="id_groups2"/>
		<input type="hidden" value="'.$this->input->post('username').'"  id="username2" name="username2"/>
		<input type="hidden" value="'.$this->input->post('pic').'" id="pic2" name="pic2"/>
		<input type="hidden" value="'.$this->input->post('loc').'" id="lokasi2" name="lokasi2"/>
		<input type="hidden" value="'.$this->input->post('status').'" id="status2" name="status2"/>
		<input type="hidden" value="'.$this->input->post('start').'" id="start2" name="start2"/>
		<input type="hidden" value="'.$this->input->post('exp').'" id="exp2" name="exp2"/>
		&emsp;<button type="submit" style="float: right;" name="save" class="btn btn-success">Save Akses</button>
		</form> <br></div></div></div></div>';
		// $body .= "<script>alert('cui');</script>";

		// Dropdown
		if($loc == ''){
			$dropdown = '<option value="" selected>-- Harap Pilih --</option>';
		}else{
			$dropdown = '';
		}
		$dropdwn1 = '';
		foreach ($cabang->result() as $row1) {
				$dropdwn1 .= '<option value="'.trim($row1->BRANCH_CODE).'"';
				if($loc == $row1->BRANCH_CODE){
					$dropdwn1 .= 'selected';
				}else{
					$dropdwn1 .= '';
				}
				$dropdwn1 .= '>'.$row1->BRANCH_CODE.' : '.$row1->BRANCH_NAME.'</option>';
				// $dropdwn1 .= '<option value="'.$row1->BRANCH_CODE.'">'.$row1->BRANCH_CODE.' : '.$row1->BRANCH_NAME.'</option>';
		}
		$dropdwn2 = '';
		foreach ($ro->result() as $row1) {
				$dropdwn2 .= '<option value="'.trim($row1->T24_REGION_CD).'"';
				if($loc == $row1->T24_REGION_CD){
					$dropdwn2 .= 'selected';
				}else{
					$dropdwn2 .= '';
				}
				$dropdwn2 .= '>'.$row1->T24_REGION_CD.' : '.$row1->REGION_NM.'</option>';
				// $dropdwn2 .= '<option value="'.$row1->T24_REGION_CD.'">'.$row1->REGION_CD.' : '.$row1->REGION_NM.'</option>';
		}
		$dropdwn3 = '';
		foreach ($area->result() as $row1) {
				$dropdwn3 .= '<option value="'.trim($row1->AREA).'"';
				if($loc == $row1->AREA){
					$dropdwn3 .= 'selected';
				}else{
					$dropdwn3 .= '';
				}
				$dropdwn3 .= '>'.$row1->AREA.' : '.$row1->BRANCH_NM.'</option>';
				// $dropdwn3 .= '<option value="'.$row1->AREA.'">'.$row1->AREA.' : '.$row1->BRANCH_NM.'</option>';
		}
		$dropdwn4 = '';
		foreach ($kp->result() as $row1) {
				$dropdwn4 .= '<option value="'.trim($row1->BRANCH_CD).'"';
					if($loc == $row1->BRANCH_CD){
						$dropdwn4 .= 'selected';
					}else{
						$dropdwn4 .= '';
					}
				$dropdwn4 .= '>'.$row1->BRANCH_CD.' : '.$row1->BRANCH_NM.'</option>';
			
		}
		
		$group = $this->input->post('groupid');
		if($group == 'CABANG'){
			$a['dropdown'] = $dropdown.$dropdwn1;
		}elseif ($group == 'REGION') {
			$a['dropdown'] = $dropdown.$dropdwn2;
		}elseif ($group == 'AREA'){
			$a['dropdown'] = $dropdown.$dropdwn3;
		}else{
			$a['dropdown'] = $dropdown.$dropdwn4;
		} 
		if($group == null | $group == ''){
			$a['output'] = 'tidak ada data';
		}else{
			$a['output'] = $body;
		}
		echo json_encode($a,true);
	}
	public function penempatan()
	{
		$body = '';
		$kantor	= $this->m_sintak->sel_distin('');
		foreach ($kantor->result() as $row1) {
			$body .= '<option value="'.$row1->BRANCH_CODE.'">'.$row1->BRANCH_CODE.' : '.$row1->BRANCH_NAME.'</option>';
		}
		$a['output'] = $body;
		echo json_encode($a,true);

	}
	public function adduser_ucup($email,$fullName,$divisi,$branch){
		$max	= $this->m_sintak->testget('')->row();
		$usrType = $this->input->post('id_groups');
		if($usrType == 'CABANG' || $usrType == 'AREA' || $usrType == 'REGION'){
			$usrType = $this->input->post('id_groups');
		}else{
			$usrType = 'KP';
		}
		$max = $max->MAX;
		$username = explode("@",$this->input->post('username'));
		$data = array(
			'ID' 	=> $max,
			'NAME' 		=> $fullName,
			'EMAIL' 	=> $email,
			'IMAGE' 	=> 'default.jpg',
			'ROLE_ID' 	=> '2',
			'IS_ACTIVE' 	=> '1',
			'DATE_CREATED' 	=> date('Y-m-d H:i:s'),
			'LAST_LOGIN' 	=> null,
			'DIVISI' 		=> $divisi,
			'BRANCH_CD' 	=> $branch,
			'USER_TYPE' 	=> $usrType,
			'INPUTTER' 	=> NULL,
		);
		$insert = $this->m_sintak->add_data_ora('USMAN.SIAP_USERS',$data); 
		if($insert){
			echo "<script>alert('Berhasil Simpan'); location.href=('usermenu');</script>";	
		}else{
			echo json_encode(array("status" => FALSE));
		}
	}
		public function testget()
	{
		$max	= $this->m_sintak->testget('')->row();
		$max = $max->MAX;
		echo $max;


	}
	
}
