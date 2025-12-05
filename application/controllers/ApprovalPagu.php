<?php
defined('BASEPATH') or exit('No direct script access allowed');
class ApprovalPagu extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->library('encrypt');
		$this->load->model('model_chart');
		$this->load->model('model_users');
		$this->load->model('Model_login');
        $this->load->model('Model_uploadpagu');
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
        $this->load->model('Model_uploadpagu');
        $data['user'] = $this->session->userdata('name');
        $data['user_type'] = $this->session->userdata('user_type');
		$data['list_menu'] = $this->model_users->get_list_menu();
        $data['datapagu'] = $this->Model_uploadpagu->get_data_pagu();
        $type = $this->session->userdata('user_type');
        $cabang = $this->session->userdata('branch_cd');
        $area = $this->session->userdata('area');
        $region = $this->session->userdata('region_cd');
        $test = $this->session->userdata();
        $cek =  $this->Model_uploadpagu->get_data_pagu();
		$this->load->model('Model_branch');
		$this->load->view('Pages/v_approvalpagu', $data);
	}

    function approve(){
        $this->load->model('Model_uploadpagu');
        $a = $this->input->post('id_pagu');
        $b = $this->input->post('approve');
        $c = $this->input->post('user');
        $d = $this->input->post('id_cabang');
        $e = $this->input->post('ccy');
        $f = $this->input->post('tgl_surat');
        $g = $this->input->post('limit');
        $h = $this->input->post('upload_by');
        $j = $this->input->post('tgl_upload');
        $l = $this->input->post('id_region');

        for ($i=0; $i < count($a)+1; $i++) { 
            if(!empty($b[$i]) && !empty($c[$i])){
                $where = ['id'=> $a[$i]];
                $data = ['approve' => $b[$i]];
                $user = ['user' => $c[$i]];
                $cabang = ['branch_cd' => $d[$i]];
                $ccy = ['ccy' => $e[$i]];
                $tgl_surat = ['tgl_surat' => $f[$i]];
                $limit = ['limit' => $g[$i]];
                $upload_by = ['upload_by' => $h[$i]];
                $tgl_upload = ['tgl_upload' => $j[$i]];
                $region = ['region_cd' => $l[$i]];
                $this->Model_uploadpagu->update_data_pagu('edw.upload_pagukas',$data, $where, $user, $cabang, $ccy, $tgl_surat, $limit, $upload_by, $tgl_upload, $region);
            }
        }
        
        $this->session->set_flashdata('pesan', 'Data berhasil disetujui');
        $this->load->model('Model_uploadpagu');
		$data['list_menu'] = $this->model_users->get_list_menu();
        $data['datapagu'] = $this->Model_uploadpagu->get_data_pagu();
        $data['user'] = $this->session->userdata('name');
        $data['user_type'] = $this->session->userdata('user_type');

        $this->load->view('Pages/v_approvalpagu', $data);
    }

	function proses_list_approvalpagu()
	{
		$token = $this->input->get('token');
		$type = $this->input->get('type');
        $period = $this->input->post('period');
		$this->load->model('Model_uploadpagu');
        $cek = $this->Model_uploadpagu->get_data_pagu();
        $field_name = $this->Model_uploadpagu->get_data_pagu()->list_fields();
        
        $head = "";
		for ($i = 0; $i < count($field_name); $i++) {
			$head .= "<th style='background-color:#1ba49d;color:#fff'>" . str_replace("_", " ", strtoupper($field_name[$i])) . "</th>";
		}
		$body = '';
		for ($i = 0; $i < $cek->num_rows(); $i++) {
			$rows = $cek->row($i, "array");
			$body .= "<tr>";
			foreach ($rows as $row) {
				if (ctype_digit($row) == true) {
					if($row != 'NAMA'){
						$body .= "<td style='text-align: right;'>" . number_format($row) . "</td>";
					}
				} else {
					if($row != 'NAMA'){
						$body .= "<td>" . str_replace('x', '', $row) . "</td>";
					}
				}
                if ($row = 'APPROVE'){
                    $body .= "<td><button>Approve</button></td>";
                }
			}
           
            // print_r($rows = 'APPROVE');
            // die();
			$body .= "</tr>";
		}
		if ($type == 'list') {
			$download = "<button style='float:right;' class='btn btn-warning waves-effect waves-light' onclick='proses(\"?token=$token&type=download\")'><i class='fas fa-file-download'></i> Download</button> ";
		} else {
			$download = " ";
		}
		
		$result = '<div class="accordion-body" style="margin-left: 2%;align-content: center;"><h4 style="margin-bottom: 20px;"><b>'.'DATA UPLOAD LIMIT PAGU KAS'.'</b></h4><hr>'. "<table class='table nowrap'  id='dataTable' width='100%' cellspacing='0'>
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
				$filename = 'LIST_Monitoring_TRR_Mitraguna_Pensiun.xls';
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
