<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Log_iam extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('model_login');
		$this->load->helper('url');
		$this->load->helper('download');
		$this->load->model('model_users');
		$this->load->model('Model_login');
		
		if ($this->session->userdata('status') != "login") {
			$this->session->sess_destroy();
			redirect('Login');
		}
		
		$id = substr($this->input->get('id'), 3,5) ;

	}

	public function list()
	{
		$this->load->library('encrypt');

		$user_type 				= $this->session->userdata("user_type");
		$akses_cd 				= $this->session->userdata("akses_cd");
		$region_cd 				= $this->session->userdata("region_cd");
		$data['list_menu'] 		= $this->model_users->get_list_menu();
		$this->load->model('Model_logiam');
        $this->load->view('Pages/v_log_iam', $data);
	}
	
	public function priksa()
    {
		$this->load->library('encrypt');
			$token = $this->input->get('token');
			$type = $this->input->get('type');
			$period = $this->input->post('period');

    		$this->load->model('Model_logiam');
			$check = $this->Model_logiam->list_rekening_blokir($period, $type);
			if ($check->num_rows() < 1) {
				$a['output'] = '<i class="dripicons-warning" style="color: red;"></i> Tidak Ada Data';
				echo json_encode($a, true);
				exit();
			} else {
				return $this->proses_list_monitoring($token,$type,$period);
			}

			
    }

	public function proses_list_monitoring($token, $type, $periodawal)
	{
		$this->load->library('encrypt');
		$token = $this->input->get('token');
		$type  = $this->input->get('type');

			$period = $periodawal;
			$this->load->model('Model_logiam');
			$cek = $this->Model_logiam->list_rekening_blokir($period, $type);
			$filed_name = $this->Model_logiam->list_rekening_blokir($period, $type)->list_fields();
			$head = "";

			$head = "";
	
			for ($i = 0; $i < count($filed_name); $i++) {
				$head .= "<th style='background-color:#1ba49d;color:#fff'>" . str_replace("_", " ", strtoupper($filed_name[$i])) . "</th>";
			}
			
			$body = '';
			for ($i = 0; $i < $cek->num_rows(); $i++) {
				$rows  = $cek->row($i, "array");
				$body .= "<tr>";
				$b 	   = 0;
				foreach ($rows as $row) {
					if (ctype_digit($row) == true) {
						$body .= "<td style='text-align: right;'>" . number_format($row) . "</td>";
					} else {
						if($b == 7) {
							if($rows['JOB_STATUS'] == 'ERROR'){
								$confidential_to_array = explode(' : ',$row);
								$confidential		   = $confidential_to_array[1];
								$row = '<div class="runn"><button onclick="myFunction('. "'".$confidential."'".')" class="btn btn-primary runjobpdi"  id="run" >Run</button></div>';
							}else{
								$row = '-';
							}
						}

						$body .= "<td>" . str_replace('x', '', $row) . "</td>";
					}
					$b++;
				}
				$body .= "</tr>";
			}

			if ($type == 'list') {
				$download = " ";
			} else {
				$download = " ";
			}
			$fin = "<div class='accordion-body' style='margin-left: 2%;align-content: center;'><h4 style='margin-bottom: 20px;'><b>"."LIST LOG PENTAHO</b></h4><hr>"."<table class='table nowrap my-3' id='dataTable' width='100%' cellspacing='0'>
			<thead><tr>" . $head . "</tr></thead><tbody>" . $body . "" . "</tbody></table></div>";
			
			$result = $download.$fin;
			
			if ($cek->num_rows() < 1) {
				$a['output'] = '<i class="dripicons-warning" style="color: red;"></i> Tidak Ada Data';
				echo json_encode($a, true);
				exit();
			} else {
				if ($type == 'list') {
					$a['output'] = $result;
					echo json_encode($a, true);
				} else {
					$filename = 'LIST_MONITORING_BLOKIR_' . $period . '_'. $perintah .'.xls';
					header('Content-Type: application/vnd.ms-excel'); //mime type
					header('Content-Disposition: attachment;filename="' . $filename . '"'); 
					header('Cache-Control: max-age=0'); //no cache
					$xlsData  = $result;
					$response =  array(
						'output' => '201',
						'file' => "data:application/vnd.ms-excel;base64," . base64_encode($xlsData),
						'file_name' => $filename

					);

					die(json_encode($response));
				}
			}
	}

	public function execute_sh_pdi()
	{
		$this->load->library('encrypt');
		$data_sh 		 = $this->input->post('data_sh');

		$data_decode 	 = $this->encrypt->decode($data_sh);	

		$data_decode 	 = $data_sh;	

		$replace_data_sh = 'sh /var/www/html/siap/assets/pdi/pdijob/'.$data_decode;
	
		$output=null;
		$retval=null;

		// exec('sh /var/www/html/assets/pdi/deploy/job_transfer_online/run_job_main_transfer_online.sh 20240723',$output, $retval);
	
		exec($replace_data_sh,$output, $retval);
		echo "Returned with status $retval and output:\n";
		print_r($output);
		
		return ['status'  => 'Success',
				'message' => 'Berhasil Di proses'];
	}

}