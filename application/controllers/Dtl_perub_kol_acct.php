<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dtl_perub_kol_acct extends CI_Controller
{
	function __construct()
	{
		parent::__construct();

		$this->load->library('encrypt');
		$this->load->model('model_chart');
		$this->load->model('model_users');
		$this->load->model('Model_login');
		
		$divisi = $this->session->userdata("divisi");
		$this->tokenmenu =  $this->input->get('token');
		$id = substr($this->input->get('id'), 3,5) ;

		$cek = $this->Model_login->cek_menu($id)->result();
		$url =  substr($this->input->get('token'),5,3); // ambil url yang berada di token
		$uri_seg = explode('/', str_replace('/iam/index.php/', '', $_SERVER['PHP_SELF'])); 
		$uri_seg = substr(sha1($uri_seg[0]),0,3); //ambil url yang berada di url segment
        if(!empty($cek)){
            foreach($cek as $user) {
            	$uri = explode('/', $user->URL); 
            	$uri = substr(sha1($uri[0]),0,3); // chek URL yang di encript
            	$active = substr(sha1($user->IS_ACTIVE),0,3); // chek menu apakah aktif atau tidak
				if($uri == $url && $uri_seg == $url  && $id == $user->MENUID){
                    return $this->cek_menu($active); // jika memenuhi kriteria , maka akan di chek menunya aktif atau tidak pada cek_menu
				} else{
					redirect('Error');
				}            	
            }
        }else{
			redirect('Error');
        }

	}
	function cek_menu($active){
		if(substr(sha1(1), 0,3) != $active){
			redirect('Maintenance'); // jika menu tidak aktif, maka akan di alihkan ke halaman maintenance
		}else{
			echo "";
		}
	}
	function list()
	{
		$user_type = $this->session->userdata("user_type");
		$akses_cd = $this->session->userdata("akses_cd");
		$region_cd = $this->session->userdata("region_cd");
		$divisi = $this->session->userdata("divisi");
		$data['list_menu'] = $this->model_users->get_list_menu();

		$this->load->model('Model_branch');
		$data['region'] = $this->Model_branch->getRegion($user_type, $akses_cd, $region_cd);
		$this->load->view('Pages/v_dtl_perubahan_kol_acct', $data);
	}
	function proses_list_loan()
	{
		$token = $this->input->get('token');
		$type = $this->input->get('type');

			$period = $this->input->post('period');
			$cabang = $this->input->post('cabang');
			$area = $this->input->post('area');
			$region = $this->input->post('region');
			$this->load->model('Model_pby');
			$cek = $this->Model_pby->dtl_perub_kol_acct($period, $cabang, $area, $region, $type);

			$filed_name = $this->Model_pby->dtl_perub_kol_acct($period, $cabang, $area, $region, $type)->list_fields();
			$head = "";

			for ($i = 0; $i < count($filed_name); $i++) {
				$head .= "<th style='background-color:#1ba49d;color:#fff'>" . str_replace("_", " ", $filed_name[$i]) . "</th>";
			}
			$body = '';
			for ($i = 0; $i < $cek->num_rows(); $i++) {
				$rows = $cek->row($i, "array");
				$body .= "<tr>";
				foreach ($rows as $row) {
					$body .= "<td>" . $row . "</td>";
				}
				$body .= "</tr>";
			}

			if ($type == 'list') {
				$download = "<button class='btn btn-warning waves-effect waves-light' onclick='proses(\"?token=$token&type=download\",\"$period\",\"$cabang\",\"$region\",\"$area\")'>Download</button> ";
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
					$filename = 'PERUBAHAN_KOL_REKENING_' . $period . '.xls';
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
