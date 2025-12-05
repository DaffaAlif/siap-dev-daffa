<?php
defined('BASEPATH') or exit('No direct script access allowed');

class UploadPaguReg extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->library('encrypt');
		$this->load->model('model_chart');
		$this->load->model('model_users');
		$this->load->model('Model_login');
		$this->load->helper('download');
		$this->load->model('Model_uploadpagu');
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
        $this->load->model('Model_uploadpagu');
		$data['list_menu'] = $this->model_users->get_list_menu();
        $data['datapagu'] = $this->Model_uploadpagu->get_data_pagu_region();
		$this->load->model('Model_branch');
		$this->load->view('Pages/v_uploadpagureg', $data);
	}
	public function do_upload()
		{
			if(isset($_POST['redirect_url']) && isset($_FILES['filepagu']) && isset($_GET['token']) && isset($_GET['id']))
			{
				// $config['upload_path']   ='./assets/uploads/pagukasregion/';
                $config['upload_path']   = realpath(APPPATH . '../assets/uploads/pagukasregion/');
				$config['allowed_types'] = '*';
				$config['max_size']      = '0';
				$config['file_name'] = date('YmdHi').'-filepaguregion';
				$path = './assets/uploads/pagukas/';

				include APPPATH.'libraries/PHPExcel/PHPExcel.php';
				require_once APPPATH.'libraries/PHPExcel/PHPExcel/IOFactory.php';
				$this->load->library('upload', $config);
				if($this->upload->do_upload("filepagu")){ //upload file
					$newFileName = date('YmdHi').'-filepaguregion.xlsx';
					$path_file = APPPATH;
					$file_path = realpath(APPPATH . '../assets/uploads/pagukasregion/').'/'.$newFileName;;
					$inputFileName = $file_path; 
					$objPHPExcel = PHPExcel_IOFactory::load($inputFileName);
					$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null,true,true,true);
					$arrayCount = count($allDataInSheet);  // Here get total count of row in that Excel sheetfor($i=2;$i<=$arrayCount;$i++)
					
					echo '<script language="javascript">';
					echo 'alert("Upload Sukses")';  //not showing an alert box.
					echo '</script>';

					for ($i=2; $i < $arrayCount+1; $i++) { 
						if($i > 1 && $allDataInSheet[$i]['A'] != ''  && $allDataInSheet[$i]['B'] != ''  && $allDataInSheet[$i]['C'] != ''  && $allDataInSheet[$i]['D'] != ''){
							$data_insert[$i]['TGL_SURAT_YYYY-MM-DD'] =  $allDataInSheet[$i]['A'];
							$data_insert[$i]['ID_REGION'] =  $allDataInSheet[$i]['B'];
							$data_insert[$i]['LIMIT_NUMBER'] =  $allDataInSheet[$i]['C'];
							$data_insert[$i]['CCY'] =  $allDataInSheet[$i]['D'];
							$data_insert[$i]['USER_UPLOAD'] = $this->session->userdata('name');
							$data_insert[$i]['TGL_UPLOAD'] = date('Y-m-d');

							$cekdata = $this->Model_uploadpagu->cek_data_upload_region($data_insert[$i]['ID_REGION'], $data_insert[$i]['CCY']);
							// $isidata = $cekdata[0]->COUNTER;
                            $isidata =  $cekdata;

							$this->Model_uploadpagu->insert_pagu_region(
								$data_insert[$i]['TGL_SURAT_YYYY-MM-DD'],
								$data_insert[$i]['ID_REGION'],
								$data_insert[$i]['LIMIT_NUMBER'],
								$data_insert[$i]['CCY'],
								$data_insert[$i]['USER_UPLOAD'],
								$data_insert[$i]['TGL_UPLOAD'],
								$isidata
							);
						}
						else{
							echo '<script language="javascript">';
							echo 'alert("Data tidak lengkap");history.back();';  //not showing an alert box.
							echo '</script>';
							die();
						}

					}
				
				}else{
					echo '<script language="javascript">';
					echo 'alert("Mohon Maaf Format Tidak Sesuai");history.back();';  //not showing an alert box.
					echo '</script>';
				}

			}else{
				echo "tidak ada";
			}
		}
	public function download_template(){
		$fileLocation = './assets/uploads/pagukasregion/PAGU_KAS_REGION_MANUAL_TEMPLATE.xlsx';
		force_download($fileLocation, NULL);
		// header('Content-Description: File Transfer');
		// header("Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
		// header("Content-Disposition: attachment; filename=\"".basename($fileLocation)."\"");
		// header("Content-Transfer-Encoding: binary");
		// header("Expires: 0");
		// header("Pragma: public");
		// header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
		// header('Content-Length: ' . filesize($fileLocation)); //Remove
	
		// ob_clean();
		// flush();
	
		// readfile($fileLocation);
	}

}
