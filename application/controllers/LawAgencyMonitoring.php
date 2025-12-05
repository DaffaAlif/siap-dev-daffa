<?php
defined('BASEPATH') or exit('No direct script access allowed');
class LawAgencyMonitoring extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('model_login');
		$this->load->helper('url');
		$this->load->helper('download');
		$this->load->model('model_users');
		$this->load->model('Model_login');
		$this->tokenmenu =  $this->input->get('token');
		$this->load->library('../controllers/_Rmap');
		
		if ($this->session->userdata('status') != "login") {
			$this->session->sess_destroy();
			redirect('Login');
		}
		
		$id = substr($this->input->get('id'), 3,5) ;

		$rmap = new _Rmap();
		return $rmap->validasi_menu($id);
	}
	function list()
	{
		$user_type = $this->session->userdata("user_type");
		$akses_cd = $this->session->userdata("akses_cd");
		$region_cd = $this->session->userdata("region_cd");
		$data['list_menu'] = $this->model_users->get_list_menu();
		$this->load->model('Model_lawagencymonitoring');
		$data['perintah'] = $this->Model_lawagencymonitoring->get_list_perintah_blokir();
        $this->load->view('Pages/v_lawagency_monitoring', $data);
	}
	
	function priksa()
    {
			$token = $this->input->get('token');
			$type = $this->input->get('type');
			$period = $this->input->post('period');
			$perintah = $this->input->post('perintah');

    		$this->load->model('Model_lawagencymonitoring');
			$check = $this->Model_lawagencymonitoring->list_rekening_blokir($period, $type, $perintah);
			if ($check->num_rows() < 1) {
				$a['output'] = '<i class="dripicons-warning" style="color: red;"></i> Tidak Ada Data';
				echo json_encode($a, true);
				exit();
			} else {
				return $this->proses_list_monitoring($token,$type,$period, $perintah);
			}

			
    }
	
	function proses_list_monitoring($token, $type, $periodawal, $perintah)
	{
		$token = $this->input->get('token');
		$type = $this->input->get('type');

			$period = $periodawal;
			$perintah = $perintah;
			$this->load->model('Model_lawagencymonitoring');
			$cek = $this->Model_lawagencymonitoring->list_rekening_blokir($period, $type, $perintah);
			$filed_name = $this->Model_lawagencymonitoring->list_rekening_blokir($period, $type, $perintah)->list_fields();
			$head = "";

			$head = "";
	
			for ($i = 0; $i < count($filed_name); $i++) {
				$head .= "<th style='background-color:#1ba49d;color:#fff'>" . str_replace("_", " ", strtoupper($filed_name[$i])) . "</th>";
			}
			
			$body = '';
			for ($i = 0; $i < $cek->num_rows(); $i++) {
				$rows = $cek->row($i, "array");
				$body .= "<tr>";
				foreach ($rows as $row) {
					if (ctype_digit($row) == true) {
						$body .= "<td style='text-align: right;'>" . number_format($row) . "</td>";
					} else {
						$body .= "<td>" . str_replace('x', '', $row) . "</td>";
					}
				}
				$body .= "</tr>";
			}

			if ($type == 'list') {
				$download = "<button style='float:right; margin-left: 10px;' class='btn btn-warning waves-effect waves-light' onclick='proses(\"?token=$token&type=download\",\"$period\",\"$perintah\")'><i class='fas fa-file-download'></i> Download</button>";
			} else {
				$download = " ";
			}
			$fin = "<div class='accordion-body' style='margin-left: 2%;align-content: center;'><h4 style='margin-bottom: 20px;'><b>"."LIST NASABAH BLOKIR</b></h4><hr>"."<table class='table nowrap my-3' id='dataTable' width='100%' cellspacing='0'>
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
					header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
					header('Cache-Control: max-age=0'); //no cache
					$xlsData = $result;
					// $fp = fopen("php://output", "w"); 
					// $xlsData = str_replace('</tr>', "\r" , str_replace('</td>', "|", str_replace('</tr></thead>', "", str_replace("</th>", "|", str_replace(array("<table class='table nowrap'  id='dataTable' width='100%' cellspacing='0'>","<td style='text-align: right;'>", "</table>","<td>","<thead>","<tbody>","<tr>","<th>","<th style='background-color:#1ba49d;color:#fff'>","</tbody>" ), '',trim($result) )))));


					$response =  array(
						'output' => '201',
						'file' => "data:application/vnd.ms-excel;base64," . base64_encode($xlsData),
						'file_name' => $filename

					);
					// fclose($fp);
					die(json_encode($response));
				}
			}
	}

}