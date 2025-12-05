<?php
defined('BASEPATH') or exit('No direct script access allowed');

class InfoPajakDjp extends CI_Controller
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
		
		// $this->tokenmenu =  $this->input->get('token');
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
		
		$this->load->view('Pages/v_infopajakdjp', $data);
	}
	public function do_upload()
	{
		if(isset($_POST['redirect_url']) && isset($_FILES['filedjp']) && isset($_GET['token']) && isset($_GET['id']) && isset($_POST['options']))
		{
			$config['upload_path']   = realpath(APPPATH . '../assets/pdi/pdijob/job_djp/jsondjp/');
			$config['allowed_types'] = '*';
			$config['max_size']      = '0';
			$filenameori = $_FILES['filedjp']['name'];

			$statusrespon = $_POST['options'];
			$nama_pic = $_POST['namapic'];
			$jabatan_pic = $_POST['jabatanpic'];
			$uploader = $this->session->userdata('name');
			$filetype = substr($filenameori,-5);
			$config['file_name'] = date('YmdHi').'_'.substr($filenameori,0, -5);

			$path = './assets/pdi/pdijob/jobdjp/jsondjp/';
			$this->load->library('upload', $config);
			$tgl = date('Ymd');
			if($filetype == '.json'){
				if($this->upload->do_upload("filedjp")){ //upload file
					$newFileName = date('YmdHi').'_'.$filenameori;
					$path_file = APPPATH;
					$file_path = realpath(APPPATH . '../assets/pdi/pdijob/job_djp/jsondjp').'/'.$newFileName;
					$inputFileName = $file_path; 

					$token = $_GET['token'];
    				$id = $_GET['id'];
					$json_data = file_get_contents($file_path);
					$data = json_decode($json_data, true);
					$statusjob = 'Menunggu Job Dijalankan';
					$time = '';
					die('masuk sini');
					
					if (!empty($data[0]['pmtHdr'])){
						$fin_bulk = [];
						foreach ($data as $entry) {
							if (!empty($entry['pmtHdr'])) {
								$pmtHdr = $entry['pmtHdr'];
								$fin_bulk[] = [$pmtHdr['idSrtHdr'] => $pmtHdr['noSurat']];
							}
						}
						
						foreach ($fin_bulk as $item) {
							foreach ($item as $key => $value) {
								$listName = substr($newFileName, 0, -5) . '-' . $key;
								$suratdjp = $value;
								$digitsurat = '0'.substr(date('Y'), -1);
								$getnosurat = $this->Model_infopajakdjp->cek_no_surat_bsi_dlt();
								if ($getnosurat !== FALSE) {
									$formatsurat = str_pad($getnosurat, 4, '0', STR_PAD_LEFT) . "-3/AMG";
									$nosuratbsi = $digitsurat . '/' . $formatsurat;
								} else {
									echo "Failed to get the next sequence value.";
								}
								$this->Model_infopajakdjp->insert_log_dlt($listName, $tgl, $nosuratbsi, $uploader, $statusrespon, $statusjob, $time, $time, $suratdjp, $nama_pic, $jabatan_pic);
							}
						}

						shell_exec('/var/www/html/siap/assets/pdi/pdijob/job_djp/run_job_djp.sh 2>&1');
				
						// header("Location: list?token=$token&id=$id&uploadSuccess=true");
						if (file_exists($file_path)) {
							unlink($file_path);
						} else {
							echo "Error: File does not exist.";
						}
						echo json_encode(['uploadSuccess' => true, 'message' => 'done']);
						exit();
					}else {
						// Redirect to the view with a failure flag
						$token = $_GET['token'];
						$id = $_GET['id'];
					
						// Redirect to the view with failure flag and existing query parameters
						if (file_exists($file_path)) {
							unlink($file_path);
						} else {
							echo "Error: File does not exist.";
						}
						echo json_encode(['uploadSuccess' => false, 'message' => 'File .json Tidak Sesuai Standard!']);
						// header("Location: list?token=$token&id=$id&uploadSuccess=false");
						exit();
					}
					
				}
				else {
					// Redirect to the view with a failure flag
					$token = $_GET['token'];
					$id = $_GET['id'];
				
					// Redirect to the view with failure flag and existing query parameters
					echo json_encode(['uploadSuccess' => false, 'message' => 'File .json Tidak Sesuai Standard!']);
					exit();
				}
					
			}
			
		}else{
			echo "tidak ada";
		}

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
