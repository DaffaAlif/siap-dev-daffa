<?php
defined('BASEPATH') or exit('No direct script access allowed');

class LCRSyariahDaily extends CI_Controller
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
		$data['logdjp'] = $this->Model_infopajakdjp->get_log_djp_dlt();
		$data['ccy'] = $this->Model_lcr->get_ccy();
		$data['datalcr'] = $this->Model_lcr->get_lcr_daily('', '', '');
		
		$this->load->view('Pages/v_lcrsyariahdaily', $data);
	}
	public function search()
	{
		$awal = $_POST['awal'];
		$akhir = $_POST['akhir'];
		$uploader = $this->session->userdata('name');
		$valuta = $_POST['options'];
		$data['list_menu'] = $this->model_users->get_list_menu();
		$data['datalcr'] = $this->Model_lcr->get_lcr_daily($awal, $akhir, $valuta);
		$data['awal'] = $awal;
		$data['akhir'] = $akhir;
		$data['valuta'] = $valuta;
		$data['ccy'] = $this->Model_lcr->get_ccy();

		$this->load->view('Pages/v_lcrsyariahdaily', $data);
	}
	
	public function views($as_of_dt, $awal, $akhir, $valuta)
	{
		// die('test');
		// Load model and fetch data based on $nama_file
		$data['list_menu'] = $this->model_users->get_list_menu();
		$awal = urldecode($awal);
		$akhir = urldecode($akhir);
		$valuta = urldecode($valuta);
		$as_of_dt = urldecode($as_of_dt);
		$data['ccy'] = $this->Model_lcr->get_ccy();
		$data['valuta'] = $valuta;
		$data['date'] = date('d F Y', strtotime($as_of_dt));
		$data['datalcr'] = $this->Model_lcr->get_lcr_daily($awal, $akhir, $valuta);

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
