<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Curl extends CI_Controller {
		public function usermenuEdit()
	{
		$this->load->model('m_welcome');
		$this->load->model('m_sintak');
		$this->data['notepage'] = '';
		$this->data['contents'] = 'group_usermenuEdit';
		$this->data['kantor']	= $this->m_sintak->sel_distin('');
		$this->data['datagroup']= $this->m_sintak->sel_all_order('USMAN.SIAP_GROUP','GROPID');
		$username = $this->input->post('username2');
		$username = explode('@', $username);
		$username = trim(strtolower($username[0]));

		if(isset($_POST['save'])) {
			if($this->input->post('username2') == '' || $this->input->post('pic2') == '' || $this->input->post('id_groups2') == '' || $this->input->post('lokasi2') == ''|| $this->input->post('status2') == ''|| $this->input->post('start2') == ''|| $this->input->post('exp2') == ''){
				echo "<script>alert('Masih Ada Inputan Yang Kosong, Silahkan Periksa Kembali !'); location.href=(history.back());</script>";die();
			}
				// echo count($_POST['cekbox']);die();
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
			$this->m_sintak->delete_user_menu($username,$this->input->post('id_groups2'));
			$this->m_sintak->add_user_menu($username,$this->input->post('id_groups2'));
			if($this->input->get('aksi') == 'tambah'){
				return $this->adduser_ucup($this->input->post('username2'),$this->input->post('pic2'),$this->input->post('id_groups2'),$this->input->post('lokasi2'),$this->input->post('status2'),$this->input->post('start2'),$this->input->post('exp2'),'tambah');
			}else{
				// echo $this->input->post('pic2');die();
				return $this->adduser_ucup($this->input->post('username2'),$this->input->post('pic2'),$this->input->post('id_groups2'),$this->input->post('lokasi2'),$this->input->post('status2'),$this->input->post('start2'),$this->input->post('exp2'),'edit');
			}
		
		}
		$this->data['list_menu'] = $this->m_welcome->get_list_menu();
		$this->load->view('page_curl',$this->data);
	}
	public function usermenu()
	{
		$this->load->model('m_welcome');
		$this->load->model('m_sintak');
		$this->data['notepage'] = '';
		$this->data['contents'] = 'group_usermenu';
		$this->data['kantor']	= $this->m_sintak->sel_distin('');
		$this->data['datagroup']= $this->m_sintak->sel_all_order('USMAN.SIAP_GROUP','GROPID');
		$username = $this->input->post('username2');
		$username = explode('@', $username);
		$username = trim(strtolower($username[0]));


		if(isset($_POST['save'])) {
			if($this->input->post('username2') == '' || $this->input->post('pic2') == '' || $this->input->post('id_groups2') == '' || $this->input->post('lokasi2') == ''){
				echo "<script>alert('Masih Ada Inputan Yang Kosong, Silahkan Periksa Kembali !'); location.href=(history.back());</script>";die();
			}
				// echo count($_POST['cekbox']);die();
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

			if($this->input->get('aksi') == 'tambah'){
			$this->m_sintak->add_user_menu($username,$this->input->post('id_groups2'));
				return $this->adduser_ucup($this->input->post('username2'),$this->input->post('pic2'),$this->input->post('id_groups2'),$this->input->post('lokasi2'),$this->input->post('status2'),$this->input->post('start2'),$this->input->post('exp2'),'tambah');
			}else{
				// echo $this->input->post('pic2');die();
				return $this->adduser_ucup($this->input->post('username2'),$this->input->post('pic2'),$this->input->post('id_groups2'),$this->input->post('lokasi2'),$this->input->post('status2'),$this->input->post('start2'),$this->input->post('exp2'),'edit');
			}
		
		}
		$this->data['list_menu'] = $this->m_welcome->get_list_menu();
		$this->load->view('page_curl',$this->data);
	}
		public function adduser_ucup($email,$fullName,$divisi,$branch,$is_active,$start,$exp,$aksi){
		$max	= $this->m_sintak->testget('')->row();
		$usrType = $divisi;
		if($divisi == 'CABANG' || $divisi == 'AREA' || $divisi == 'REGION'){
			$usrType = $divisi;
		}else{
			$usrType = 'KP';
		}
		$max = $max->MAX;
		$username = explode("@",$this->input->post('username2'));
		$username = $username[0].'@bankbsi.co.id';
		$date_created = date('Y-m-d H:i:s');
		if($aksi == 'tambah'){
			$data = array(
				// 'ID' 	=> $max,
				'NAME' 		=> $fullName,
				'EMAIL' 	=> $username,
				'IMAGE' 	=> 'default.jpg',
				'ROLE_ID' 	=> '2',
				'IS_ACTIVE' 	=> $is_active,
				'DATE_CREATED' 	=> $date_created,
				'LAST_LOGIN' 	=> null,
				'DIVISI' 		=> $divisi,
				'BRANCH_CD' 	=> $branch,
				'USER_TYPE' 	=> $usrType,
				'START_DT' 	=> $start,
				'END_DT' 	=> $exp,
				'INPUTTER' 	=> NULL,
			);	
			$insert = $this->m_sintak->add_data_ora('USMAN.SIAP_USERS',$data); 
			if($insert){
				echo "<script>alert('Berhasil Simpan'); location.href=('usermenu?groupid=&username=&pic=&loc=&lokasi=&aksi=tambah');</script>";	
			}else{
				echo json_encode(array("status" => FALSE));
			}
		}else{
			$start = $start;
			$exp = $exp;
			$data = array(
				'NAME' 		=> $fullName,
				'EMAIL' 	=> $username,
				'IMAGE' 	=> 'default.jpg',
				'ROLE_ID' 	=> '2',
				'IS_ACTIVE' 	=> '1',
				'LAST_LOGIN' 	=> null,
				'DIVISI' 		=> $divisi,
				'IS_ACTIVE' 	=> $is_active,
				'START_DT' 	=> $start,
				'END_DT' 	=> $exp,
				'BRANCH_CD' 	=> $branch,
				'USER_TYPE' 	=> $usrType,
			);
			$update = $this->m_sintak->upd_row_arr('USMAN.SIAP_USERS',array('EMAIL'=>$username),$data);
			if($update){
				echo "<script>alert('Berhasil Simpan'); location.href=('usermenuEdit?groupid=".$divisi."&username=".$username."&pic=".$fullName."&status=".$is_active."&start=".$start."&exp=".$exp."&loc=".$branch."&lokasi=".$branch."&aksi=edit');</script>";	
			}else{
				echo json_encode(array("status" => FALSE));
			}
		}
	}
}