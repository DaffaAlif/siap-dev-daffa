<?php
defined('BASEPATH') or exit('No direct script access allowed');

class InqBaghasDepo extends CI_Controller
{
	function __construct()
	{
		parent::__construct();

		$this->load->library('encrypt');
		$this->load->model('Model_baghas');
		$this->load->model('Model_users');
		$this->load->model('Model_login');
		$this->tokenmenu =  $this->input->get('token');
		$this->load->library('../controllers/_Rmap');

		$id = substr($this->input->get('id'), 3,5) ;

		$rmap = new _Rmap();
		return $rmap->validasi_menu($id);

	}

	function list()
	{
		$user_type = $this->session->userdata("user_type");
		$akses_cd = $this->session->userdata("akses_cd");
		$region_cd = $this->session->userdata("region_cd");
		$data['list_menu'] = $this->Model_users->get_list_menu();
		$this->load->model('Model_branch');
		$data['region'] = $this->Model_branch->getRegion($user_type, $akses_cd, $region_cd);
		$this->load->view('Pages/v_baghas_depo', $data);
	}
	function proses_list_depo()
	{
		$token = $this->input->get('token');
		$type = $this->input->get('type');

			$period = $this->input->post('period');
			$bulan = substr($period, 4,2);
			// $thn = substr($period,0,4);
			$thn_lalu = substr($period,0,4) - 1;
			$period1 = $thn_lalu.$bulan;
			// $period2 = $thn.$bulan;

			$user_type = $this->session->userdata("user_type");
			$branch_cd = $this->session->userdata("branch_cd");
			$area_cd = $this->session->userdata("area");
			$region_cd = $this->session->userdata("region_cd");

			$norek = $this->input->post('norek');
			$this->load->model('Model_baghas');
			$cek = $this->Model_baghas->list_depo($period1,$period, $norek, $user_type , $branch_cd , $area_cd , $region_cd, $type);

			$filed_name = $this->Model_baghas->list_depo($period1,$period, $norek, $user_type , $branch_cd , $area_cd , $region_cd, $type)->list_fields();
			$head = "";

			for ($i = 0; $i < count($filed_name); $i++) {
				$head .= "<th style='background-color:#1ba49d;color:#fff'>" . str_replace("_", " ", $filed_name[$i]) . "</th>";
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
				// $download = "<button class='btn btn-warning waves-effect waves-light' onclick='proses(\"?token=$token&type=download\",\"$period\",\"$norek\")'>Download</button> ";
				$download = "<button class='btn btn-warning waves-effect waves-light' onclick='proses(\"?token=$token&type=download\",\"$period\",\"$norek\")'><i class='fas fa-file-download'></i> Download</button> ";

			} else {
				$download = " ";
			}
			$result = $download . "<table class='table nowrap'  id='dataTable' width='100%' cellspacing='0'>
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
					$filename = $norek.'-' . $period . '.xls';
					header('Content-Type: application/vnd.ms-excel'); //mime type
					header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
					header('Cache-Control: max-age=0'); //no cache
					// $fp = fopen("php://output", "w"); 
					// $xlsData = str_replace('</tr>', "\r" , str_replace('</td>', "|", str_replace('</tr></thead>', "", str_replace("</th>", "|", str_replace(array("<table class='table nowrap'  id='dataTable' width='100%' cellspacing='0'>","<td style='text-align: right;'>", "</table>","<td>","<thead>","<tbody>","<tr>","<th>","<th style='background-color:#1ba49d;color:#fff'>","</tbody>" ), '',trim($result) )))));
					$xlsData = $result;
					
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
