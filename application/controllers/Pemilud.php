<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Pemilud extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->library('encrypt');
		$this->load->model('model_chart');
		$this->load->model('model_users');
		$this->load->model('Model_login');
		$this->tokenmenu =  $this->input->get('token');
		$id = substr($this->input->get('id'), 3,5) ;
		$this->load->library('../controllers/_Rmap');
		$rmap = new _Rmap();
		return $rmap->validasi_menu($id);
	}
	function list()
	{
		$user_type = $this->session->userdata("user_type");
		$akses_cd = $this->session->userdata("akses_cd");
		$region_cd = $this->session->userdata("region_cd");
		$data['list_menu'] = $this->model_users->get_list_menu();
		$this->load->model('Model_branch');
		$data['region'] = $this->Model_branch->getRegion($user_type, $akses_cd, $region_cd);
		$this->load->view('Pages/v_pemilud', $data);
	}
	function proses_list_pemilud()
	{
		$token = $this->input->get('token');
		$type = $this->input->get('type');

			$period = $this->input->post('period');
			$this->load->model('Model_pemilud');
			$cek = $this->Model_pemilud->list_pemilud($period, $type);
			$filed_name = $this->Model_pemilud->list_pemilud($period, $type)->list_fields();
			$head = "";

			for ($i = 0; $i < count($filed_name); $i++) {
				$head .= "<th style='background-color:#1ba49d;color:#fff'>" . str_replace("_", " ", strtoupper($filed_name[$i])) . "</th>";
			}
			$body = '';
			for ($i = 0; $i < $cek->num_rows(); $i++) {
				$rows = $cek->row($i, "array");
				$body .= "<tr>";
				foreach ($rows as $row) {
					$body .= "<td class='text' style='text-align: right;'>" . $row . "</td>";
					// $body .= "<td style='text-align: right;'>" . str_replace(':', '', $row) . "</td>";
					//if (ctype_digit($row) == true and strlen($row) == 16) {
					//	// $body .= "<td style='text-align: right;'>" . number_format($row) . "</td>";
					//	$body .= "<td class='text' style='text-align: right;'>". $row . "</td>";
					//} else {
					//	$body .= "<td>" .  $row . "</td>";
					//}
				}
				$body .= "</tr>";
			}

			if ($type == 'list') {
				$download = "<button class='btn btn-warning waves-effect waves-light' onclick='proses(\"?token=$token&type=download\",\"$period\")'><i class='fas fa-file-download'></i> Download</button> ";
			} else {
				$download = " ";
			}
			$result = $download . "
				<style type=text/css>
					.num { mso-number-format:General; } 
					.text{ mso-number-format:\@; }
				</style>
				<table class='table nowrap'  id='dataTable' width='100%' cellspacing='0'>
        <thead><tr>" . $head . "</tr></thead><tbody>
        " . $body . "" . "</tbody></table>";

			if ($cek->num_rows() < 1) {
				$a['output'] = '<i class="dripicons-warning" style="color: red;"></i> Tidak Ada Data';
				echo json_encode($a, true);
				exit();
			} else {
				if ($type == 'list') {
					$a['output'] = $result;
					echo json_encode($a, true);
				} else {
					$filename = 'LIST_PEMILU_D_' . $period . '.xls';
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


	/*public function chart()
	{
		$data['hasil'] = $this->model_chart->Porto_dpk_h1();
		$data['hasil2'] = $this->model_chart->Porto_dpk_h2();
		$data['tabungan'] = $this->model_chart->Porto_dpk_tabungan();
		$data['giro'] = $this->model_chart->Porto_dpk_giro();
		$this->load->view('chart/dpk', $data);
	}*/
}