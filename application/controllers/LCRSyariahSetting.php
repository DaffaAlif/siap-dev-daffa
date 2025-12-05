<?php
defined('BASEPATH') or exit('No direct script access allowed');

class LCRSyariahSetting extends CI_Controller
{

	function __construct()
	{
		
		parent::__construct();
		$this->load->library('encrypt');
		$this->load->model('model_chart');
		$this->load->model('model_users');
		$this->load->model('Model_login');
		$this->load->model('Model_infopajakdjp');
		$this->load->model('Model_lcr');
		$this->load->helper('download');
		
		$this->tokenmenu =  $this->input->get('token');
		// $id = substr($this->input->get('id'), 3,5) ;
		// $this->load->library('../controllers/_Rmap');
		// $rmap = new _Rmap();
		// return $rmap->validasi_menu($id);
	}
	function list()
	{
		$user_type = $this->session->userdata("user_type");
		$akses_cd = $this->session->userdata("akses_cd");
		$region_cd = $this->session->userdata("region_cd");
		$data['list_menu'] = $this->model_users->get_list_menu();
		$data['lcrsetting'] = $this->Model_lcr->get_lcr_setting();
		
		$this->load->view('Pages/v_lcrsyariahsetting', $data);
	}

	public function submit()
	{
		if(isset($_POST['redirect_url']) && isset($_GET['token']) && isset($_GET['id'])){
			$saldolps = $_POST['saldolps'];
			// Generate id_setting with format yyyymmddhhii
			$id_setting = date('YmdHi');

			$data = [
				'id_setting' => (int)$id_setting,
				'saldo_lps' => (int) str_replace('.', '', $_POST['saldolps']),
				'nasabah_umkm' => $_POST['nasabahumkm'],
				'nasabah_korporasi1' => $_POST['korp1'],
				'nasabah_korporasi2' => $_POST['korp2'],
				'orgsimpananstabil' => $_POST['orgsimpananstabil'] / 100,
				'orgsimpanantidakstabil' => $_POST['orgsimpanantidakstabil'] / 100,
				'umkmsimpananstabil' => $_POST['umkmsimpananstabil'] / 100,
				'umkmsimpanantidakstabil' => $_POST['umkmsimpanantidakstabil'] / 100,
				'corpopslps' => $_POST['corpopslps'] / 100,
				'corpopstidaklps' => $_POST['corpopstidaklps'] / 100,
				'corplps' => $_POST['corplps'] / 100,
				'corpnonlps' => $_POST['corpnonlps'] / 100,
				'corpnonentitas' => $_POST['corpnonentitas'] / 100,
				'kontrade' => $_POST['kontrade'] / 100,
				'orgsimpananstabil2' => $_POST['orgsimpananstabil2'] / 100,
				'orgsimpanantidakstabil2' => $_POST['orgsimpanantidakstabil2'] / 100,
				'umkmsimpananstabil2' => $_POST['umkmsimpananstabil2'] / 100,
				'umkmsimpanantidakstabil2' => $_POST['umkmsimpanantidakstabil2'] / 100,
				'corpopslps2' => $_POST['corpopslps2'] / 100,
				'corpopstidaklps2' => $_POST['corpopstidaklps2'] / 100,
				'corplps2' => $_POST['corplps2'] / 100,
				'corpnonlps2' => $_POST['corpnonlps2'] / 100,
				'corpnonentitas2' => $_POST['corpnonentitas2'] / 100,
				'kontrade2' => $_POST['kontrade2'] / 100,
				'start_date' => date('Y-m-d') // Current date
			];

			$update_end_date = $this->Model_lcr->set_end_date();
			$result = $this->Model_lcr->insertSetting($data);

			if ($update_end_date = true && $result = true) {
				echo json_encode(['uploadSuccess' => true, 'message' => 'done']);
				exit();
			} else {
				echo "Error: Data is not inserted.";
			}
		} else {
			// Redirect to the view with a failure flag
			$token = $_GET['token'];
			$id = $_GET['id'];

			// Redirect to the view with failure flag and existing query parameters
			echo json_encode(['uploadSuccess' => false, 'message' => 'File .json Tidak Sesuai Standard!']);
			exit();
		}
		

		// $uploader = $this->session->userdata('name');
		// $valuta = $_POST['options'];

		// print_r($finsaldolps.' '.$nasabahumkm.' '.$korp.' '.$korp2.' '. $orgsimpananstabil);
	}
	
	public function views($as_of_dt, $nama_file)
	{
		// die('test');
		// Load model and fetch data based on $nama_file
		$data['list_menu'] = $this->model_users->get_list_menu();
		$nama_file = urldecode($nama_file);
		$as_of_dt = urldecode($as_of_dt);
		$data['nama_file'] = $nama_file;
		$data['date'] = $as_of_dt;

		// Load the view and pass the data
		$this->load->view('Pages/v_detaillcrdaily', $data);
	}


	public function download($file)
	{
		$filePath = realpath(APPPATH . '../assets/files/xml-djp/') . '/' . $file . '.xml';

		if (file_exists($filePath)) {
			header('Content-Description: File Transfer');
			header('Content-Type: application/octet-stream');
			header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
			header('Expires: 0');
			header('Cache-Control: must-revalidate');
			header('Pragma: public');
			header('Content-Length: ' . filesize($filePath));
			readfile($filePath);
			exit;
		} else {
			echo "File not found.";
		}
	}

}
