<?php
defined('BASEPATH') or exit('No direct script access allowed');

class LCRSyariahTimebucket extends CI_Controller
{

	function __construct()
	{
		
		parent::__construct();
		$this->load->library('encrypt');
		$this->load->model('model_chart');
		$this->load->model('model_users');
		$this->load->model('Model_login');
		$this->load->model('Model_infopajakdjp');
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
		
		$this->load->view('Pages/v_lcrsyariahtimebucket', $data);
	}
	public function search()
	{
		$awal = $_POST['awal'];
		$akhir = $_POST['akhir'];
		$uploader = $this->session->userdata('name');
		$valuta = $_POST['options'];

		print_r($awal.' '.$akhir.' '.$uploader.' '.$valuta);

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
		$this->load->view('Pages/v_detaillcrtimebucket', $data);
	}


	function download($type,$account_numbers)
	{
	    $cek = $this->Model_dlt->get_log_dlt_download($account_numbers);
		if ($cek->num_rows() == 0) {
	        // Jika tidak ada data, kembalikan pesan error atau redirect
	        $this->session->set_flashdata('error', 'Tidak ada data untuk tanggal ' . $tanggal);
	        redirect('your_controller'); // Ganti dengan URL controller Anda
	    }

	    // Ambil nama kolom
		$filed_name = $cek->list_fields();
	    $head 	   = "";
	    $head_xls  = "";

		// Buat header untuk file teks
	    for ($i = 0; $i < count($filed_name); $i++) {
	        $head 	   .=  strtoupper($filed_name[$i]) . "|";
			$head_xls  .= "<th style='background-color:#1ba49d;color:#fff'>" . str_replace("_", " ", strtoupper($filed_name[$i])) . "</th>";

	    }

		$head 	  = rtrim($head, "|") . "\n"; // Hapus tanda | terakhir dan tambahkan newline
	    $head_xls = rtrim($head_xls, " ") . "\n"; // Hapus tanda | terakhir dan tambahkan newline

		 // Buat body untuk file teks
	    $bodytxt = '';
		$body    = '';

		foreach ($cek->result_array() as $rows) {
			$body .= "<tr>";
	    	foreach ($rows as $row) {
	    	    $bodytxt .= trim(str_replace(',', '', $row)) . "|";
				$body    .= "<td>" . $row . "</td>";
	    	}
	    	$bodytxt = rtrim($bodytxt, "|") . "\n"; // Hapus tanda | terakhir dan tambahkan newline
			$body .= "</tr>";
		}

		$resultxls = "<table class='table nowrap'  id='dataTable' width='100%' cellspacing='0'>
        <thead><tr>" . $head_xls . "</tr></thead><tbody>
        " . $body . "" . "</tbody></table>";

	    $resulttxt = $head . $bodytxt;

		  // Set header untuk download file teks
		if($type == "txt"){
			$filename = 'data_txt_' . $account_numbers . '.txt';
	    	header('Content-Type: text/plain');
	    	header('Content-Disposition: attachment;filename="' . $filename . '"');
	    	header('Cache-Control: max-age=0');
		    echo $resulttxt;
	    	exit;
		}else {
			$filename = 'data_xls_' . $account_numbers . '.xls';
			header('Content-Type: application/vnd.ms-excel'); //mime type
			header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
			header('Cache-Control: max-age=0'); //no cache
			$xlsData = $resultxls;
			$response =  array(
				'output' => '201',
				'file' => "data:application/vnd.ms-excel;base64," . base64_encode($xlsData),
				'file_name' => $filename
			);
			echo $resultxls;
	    	exit;
		}
	 
	}

}
