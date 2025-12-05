<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migrasi extends CI_Controller
{
		function __construct()
	{
		parent::__construct();
		$this->load->model('model_login');
		$this->load->helper('url');
		$this->load->model('model_users');


		if ($this->session->userdata('status') != "migrasi") {
			$this->session->sess_destroy();
			redirect('Login');
		}
	}

	public function list(){
		// $this->load->view('componen/v_migrasi');
	}

	public function index()
	{

		$email = $this->session->userdata('email');
		$branchcd = $this->session->userdata('branch_cd');
		$nama =  $this->session->userdata('name');
		$userid = strtok($email,'@');
		$user_type = $this->session->userdata("user_type");
		$this->load->model('Model_branch');
		$this->load->model('Model_migrasi');
		$namacabang = $this->Model_branch->findCabang($branchcd);
		$listcabang = $this->Model_branch->listCabang();
		$data['nama'] = ' '.$nama;
		$data['cdbr'] = $branchcd;
		$data['branchcd'] = $branchcd.' - '.$namacabang;
		$data['email'] = $email;
		$data['listcabang'] = $listcabang;


		$this->load->view('componen/v_migrasi', $data);

	}

	public function post_form(){
		$this->load->model('Model_migrasi');
		$email = $this->input->post('email');
		$oldbranchcd = $this->session->userdata('branch_cd');
		$oldcabang = $this->input->post('cabang_lama');
		$newcabang = $this->input->post('cabang_baru');
		$datatidaksesuai = $this->input->post('data_tidak_sesuai');
		$nama =  $this->session->userdata('name');
		$info = $this->Model_migrasi->findCabang($newcabang);
		$userid = strtok($email,'@');

		$listmenu = $this->Model_migrasi->getListMenu();

		$chekmenu = $this->Model_migrasi->checkMenuUser($userid);

		if (!empty($chekmenu)) {
			$this->Model_migrasi->deleteMenu($userid);
		}
		
		if(!empty($newcabang)){
			$execute = $this->Model_migrasi->insertSiap($nama, $email, $newcabang);
			foreach($listmenu as $a){
				$this->Model_migrasi->insertUserMenu($userid, $a['MENUID']);
			}

			if ($execute) {
				$response = array('success' => true, 'redirect_url' => base_url('Utama'));
			} else {
				$response = array('success' => false);
			}
	
			$this->session->sess_destroy();
			echo json_encode($response);
		}
		else{
			$execute = $this->Model_migrasi->insertSiap($nama, $email, $oldbranchcd);
			foreach($listmenu as $a){
				$this->Model_migrasi->insertUserMenu($userid, $a['MENUID']);
			}
			if ($execute) {
				$response = array('success' => true, 'redirect_url' => base_url('Utama'));
			} else {
				$response = array('success' => false);
			}
			$this->session->sess_destroy();
			echo json_encode($response);
		}
	}

}