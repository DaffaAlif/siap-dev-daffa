<?php
defined('BASEPATH') or exit('No direct script access allowed');
class MonitoringPagu extends CI_Controller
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
		$this->load->model('Model_monitoringpagu');
		$data['region'] = $this->Model_branch->getRegion($user_type, $akses_cd, $region_cd);
		$this->load->view('Pages/v_monitoringpagu', $data);
	}
	function proses_list_monitoring()
	{
		$token = $this->input->get('token');
		$type = $this->input->get('type');

			$period = $this->input->post('period');
			$cabang = $this->input->post('cabang');
			$area = $this->input->post('area');
			$region = $this->input->post('region');
			$currency = $this->input->post('currency');
			$this->load->model('Model_monitoringpagu');

			$cek = $this->Model_monitoringpagu->list_pagu($period, $cabang, $area, $region, $type, $currency);
			$filed_name = $this->Model_monitoringpagu->list_pagu($period, $cabang, $area, $region, $type, $currency)->list_fields();

			
			$head = "";

			for ($i = 0; $i < count($filed_name); $i++) {
				$head .= "<th style='background-color:#1ba49d;color:#fff'>" . str_replace("_", " ", strtoupper($filed_name[$i])) . "</th>";
			}
			
			$body = '';
			// print_r(count($filed_name));
			// print_r($filed_name);
			// die();
			for ($i = 0; $i < $cek->num_rows(); $i++) {
				$rows = $cek->row($i, "array");
				$body .= "<tr>";
				// echo "<pre>";
				// 	print_r($rows);
				// 	echo "<pre>";
				if(count($filed_name) == 9){
					$c = 0;
					foreach ($rows as $row) {
						if($c == 2) {
							$clear = str_replace(',','',$row);
							// print_r($clear);
							// die();
							$body .= "<td style='text-align: right;'>" . number_format($clear) . "</td>";
						}
						elseif($c == 3 || $c == 5 || $c == 6){
							$body .= "<td style='text-align: right;'>" . number_format($row) . "</td>";
						}
						elseif($c == 4 || $c == 7 ){
							$body .= "<td style='text-align: right;'>" . $row . "</td>";
						}
						else{
							if($row == 'Di bawah Pagu'){
								$body .= "<td style='background-color:#43d609;'>" . str_replace('x', '', $row) . "</td>";
							}
							elseif($row == 'Di atas Pagu') {
								$body .= "<td style='background-color:#cc0411; color: white;'>" . str_replace('x', '', $row) . "</td>";
							}
							else{
								$body .= "<td>" . str_replace('x', '', $row) . "</td>";
							}
						}
						
						$c++;
					}
				}
				elseif(count($filed_name) == 11){
					$c = 0;
					foreach ($rows as $row) {
						if($c == 4) {
							$body .= "<td style='text-align: right;'>" . number_format(str_replace(',','',$row)) . "</td>";
						}
						elseif($c == 5 || $c == 7 || $c == 8){
							$body .= "<td style='text-align: right;'>" . number_format($row) . "</td>";
						}
						elseif($c == 6 || $c == 9){
							$body .= "<td style='text-align: right;'>" . $row . "</td>";
						}
						else{
							if($row == 'Di bawah Pagu'){
								$body .= "<td style='background-color:#43d609;'>" . str_replace('x', '', $row) . "</td>";
							}
							elseif($row == 'Di atas Pagu') {
								$body .= "<td style='background-color:#cc0411; color: white;'>" . str_replace('x', '', $row) . "</td>";
							}
							else{
								$body .= "<td>" . str_replace('x', '', $row) . "</td>";
							}
						}
						
						$c++;
					}
				}
				elseif(count($filed_name) == 7){
					$c = 0;
					foreach ($rows as $row) {
						if($c == 2 || $c == 3 || $c == 4){
							$body .= "<td style='text-align: right;'>" . number_format($row) . "</td>";
						}
						elseif($c == 5){
							$body .= "<td style='text-align: right;'>" . $row . "</td>";
						}
						else{
							if($row == 'Di bawah Pagu'){
								$body .= "<td style='background-color:#43d609;'>" . str_replace('x', '', $row) . "</td>";
							}
							elseif($row == 'Di atas Pagu') {
								$body .= "<td style='background-color:#cc0411; color: white;'>" . str_replace('x', '', $row) . "</td>";
							}
							else{
								$body .= "<td>" . str_replace('x', '', $row) . "</td>";
							}
						}
						
						$c++;
					}
				}
				else{
					foreach ($rows as $row) {
						if (ctype_digit($row) == true) {
							$body .= "<td style='text-align: right;'>" . number_format($row) . "</td>";
						}
						else {
							if($row == 'Di bawah Pagu'){
								$body .= "<td style='background-color:#43d609;'>" . str_replace('x', '', $row) . "</td>";
							}
							elseif($row == 'Di atas Pagu') {
								$body .= "<td style='background-color:#cc0411; color: white;'>" . str_replace('x', '', $row) . "</td>";
							}
							else{
								$body .= "<td>" . str_replace('x', '', $row) . "</td>";
							}
							
						}
					}
				}
				
				$body .= "</tr>";
				
			}

			if ($type == 'list') {
				$download = "<button style='float:right;' class='btn btn-warning waves-effect waves-light' onclick='proses(\"?token=$token&type=download\",\"$period\",\"$cabang\",\"$region\",\"$area\",\"$currency\")'><i class='fas fa-file-download'></i> Download</button> ";
			} else {
				$download = " ";
			}

			$result = $download.'<div class="accordion-body" style="margin-left: 2%;align-content: center;"><h4 style="margin-bottom: 20px;"><b>'.'MONITORING PAGU KAS'.'</b></h4><hr>'. "<table class='table nowrap'  id='dataTable' width='100%' cellspacing='0'>
				<thead><tr>" . $head . "</tr></thead><tbody>" . $body . "" . "</tbody></table>".'</div>';

			if ($cek->num_rows() < 1) {
				$a['output'] = '<i class="dripicons-warning" style="color: red;"></i> Tidak Ada Data';
				echo json_encode($a, true);
				exit();
			} else {
				if ($type == 'list') {
					$a['output'] = $result;
					echo json_encode($a, true);
				} else {
					$filename = 'Monitoring_Pagu_Kas_' . $period . '.xls';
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


	public function chart()
	{
		$data['hasil'] = $this->model_chart->Porto_dpk_h1();
		$data['hasil2'] = $this->model_chart->Porto_dpk_h2();
		$data['tabungan'] = $this->model_chart->Porto_dpk_tabungan();
		$data['giro'] = $this->model_chart->Porto_dpk_giro();
		$this->load->view('chart/dpk', $data);
	}
}
