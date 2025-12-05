<?php
defined('BASEPATH') or exit('No direct script access allowed');

class DashboardLoan extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('model_login');
		$this->load->helper('url');
		$this->load->model('model_chart');
		$this->load->model('model_users');
		$this->load->model('Model_login');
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
					if(strtoupper($this->session->userdata('divisi')) != 'DIRIT')
					{
						redirect('Error');
					}
				}            	
            }
        }else{
			if($this->session->userdata('status') != 'login')
			{
				redirect('Utama/logout');
			}elseif(strtoupper($this->session->userdata('divisi')) != 'DIRIT'){
				redirect('Error');
			}
        }

	}
	function cek_menu($active){
		if(substr(sha1(1), 0,3) != $active){
			redirect('Maintenance');die(); // jika menu tidak aktif, maka akan di alihkan ke halaman maintenance

		}else{
			if(strtoupper($this->session->userdata('divisi')) != 'DIRIT')
			{
				redirect('Error');
			}
		}
	}
	public function index()
	{

		$data['list_menu'] = $this->model_users->get_list_menu();

		$user_type = $this->session->userdata('user_type');
		$cabang = $this->session->userdata('branch_cd');
		$area = $this->session->userdata('area');
		$region = $this->session->userdata('region_cd');
		$akses_cd = $this->session->userdata("akses_cd");
		// $akses_cd = $this->session->userdata("H_1");
		$this->load->model('model_chart');
		// $data['region'] = $this->Model_branch->getRegion($user_type, $akses_cd, $region);
		// $pembukaan = $this->model_chart->pembukaan($this->session->userdata("HL_1"),$this->session->userdata("ABL"))->row_array();
		// $paid_off = $this->model_chart->paid_off($this->session->userdata("HL_1"),$this->session->userdata("ABL"))->row_array();
		$value = $this->session->userdata('OS');
		$wise_booking = $this->model_chart->booking_wise($this->session->userdata("HL_1"));
		$status = '';
		foreach ($wise_booking->result() as $key) {
			if($key->STATUS == 'REJECT'){
				$color = '#f1734f';
			}elseif($key->STATUS == 'LIVE'){
				$color = '#1ba49d';
			}else{
				$color = 'orange';
			}
			$status .= "<h1 class='font-size-20' style='color:".$color.";text-align: center;'>".$key->STATUS." : ".$this->get_num($key->PLAFON)."</h1>";
		}
		$data['kol2'] = $this->model_chart->kol2($this->session->userdata("HL_1"))->result();
		$data['wise_booking'] = $status;
		// $data['pembukaan'] = $this->get_num($pembukaan["OS_DAILY"]);
		// $data['pembukaan_ytd'] = $this->get_num($pembukaan["OS_YTD"]);
		// $data['paid_off'] = $this->get_num($paid_off["OS_DAILY"]);
		// $data['paid_off_ytd'] = $this->get_num($paid_off["OS_YTD"]);
		
		$data_os = $this->model_chart->os_dir($this->session->userdata("HL_1"),$this->session->userdata("ABL"))->row_array();
		$data['ytd_os'] = $this->naikturun('ytd',$data_os['OS_DAILY'],$data_os['OS_MTD'],$data_os['OS_YTD'],$data_os['OS_YTD']);
		$data['mtd_os'] = $this->naikturun('mtd',$data_os['OS_DAILY'],$data_os['OS_MTD'],$data_os['OS_YTD'],$data_os['OS_YTD']);

		// $data_dis = $this->model_chart->pembukaan($this->session->userdata("HL_1"),$this->session->userdata("ABL"))->row_array();
		// $data['ytd_dis'] = $this->naikturun('ytd',$data_dis['OS_DAILY'],$data_dis['OS_MTD'],$data_dis['OS_YTD']);
		// $data['mtd_dis'] = $this->naikturun('mtd',$data_dis['OS_DAILY'],$data_dis['OS_MTD'],$data_dis['OS_YTD']);

		// $dat_paidoff = $this->model_chart->paid_off($this->session->userdata("HL_1"),$this->session->userdata("ABL"))->row_array();
		// $data['ytd_paid'] = $this->naikturun('ytd',$dat_paidoff['OS_DAILY'],$dat_paidoff['OS_MTD'],$dat_paidoff['OS_YTD']);
		// $data['mtd_paid'] = $this->naikturun('mtd',$dat_paidoff['OS_DAILY'],$dat_paidoff['OS_MTD'],$dat_paidoff['OS_YTD']);



		$data['os'] = $this->get_num($value);
		$data['os_rill'] = str_replace(',','',number_format($value));

		$this->load->view('chart/dash_loan', $data);
	}

		function naikturun($value,$h1,$abl,$atl,$yoy)
		{

			if($value == 'ytd'){
				if ($h1 > $atl) {
					$kenaikan = round((($h1 - $atl) / $h1) * 100, 2);
					$result = ' <span class="badge badge-pill badge-soft-success"><i class="fas fa-arrow-up"></i> ' . $kenaikan . ' %</span>';
					return $result;
				}
				if ($h1 < $atl) {
					$kenaikan = round((($h1 - $atl) / $h1) * 100, 2);
					$result = ' <span class="badge badge-pill badge-soft-danger"><i class="fas fa-arrow-down"></i> ' . $kenaikan . ' %</span>';
					return $result;
				}
				if ($h1 = $atl) {
					$kenaikan = 0.00;
					$result = ' <span class="badge badge-pill badge-soft-warning"><i class="fas fa-equals"></i> ' . $kenaikan . ' %</span>';
					return $result;
				}
			}
			if($value == 'mtd'){
				if ($h1 > $abl) {
					$kenaikan = round((($h1 - $abl) / $h1) * 100, 2);
					$result = ' <span class="badge badge-pill badge-soft-success"><i class="fas fa-arrow-up"></i> ' . $kenaikan . ' %</span>';
					return $result;
				}
				if ($h1 < $abl) {
					$kenaikan = round((($h1 - $abl) / $h1) * 100, 2);
					$result = ' <span class="badge badge-pill badge-soft-danger"><i class="fas fa-arrow-down"></i> ' . $kenaikan . ' %</span>';
					return $result;
				}
				if ($h1 = $abl) {
					$kenaikan = 0.00;
					$result = ' <span class="badge badge-pill badge-soft-warning"><i class="fas fa-equals"></i> ' . $kenaikan . ' %</span>';
					return $result;
				}
			}
			if($value == 'yoy'){
				if ($h1 > $yoy) {
					$kenaikan = round((($h1 - $yoy) / $h1) * 100, 2);
					$result = ' <span class="badge badge-pill badge-soft-success"><i class="fas fa-arrow-up"></i> ' . $kenaikan . ' %</span>';
					return $result;
				}
				if ($h1 < $yoy) {
					$kenaikan = round((($h1 - $yoy) / $h1) * 100, 2);
					$result = ' <span class="badge badge-pill badge-soft-danger"><i class="fas fa-arrow-down"></i> ' . $kenaikan . ' %</span>';
					return $result;
				}
				if ($h1 = $yoy) {
					$kenaikan = 0.00;
					$result = ' <span class="badge badge-pill badge-soft-warning"><i class="fas fa-equals"></i> ' . $kenaikan . ' %</span>';
					return $result;
				}
			}
			if($value == 'ytd_npf'){
				if ($h1 > $atl) {
					$kenaikan = round(($h1 - $atl), 2);
					$result = ' <span class="badge badge-pill badge-soft-danger"><i class="fas fa-arrow-up"></i> ' . $kenaikan . ' %</span>';
					return $result;
				}
				if ($h1 < $atl) {
					$kenaikan = round(($h1 - $atl), 2);
					$result = ' <span class="badge badge-pill badge-soft-success"><i class="fas fa-arrow-down"></i> ' . $kenaikan . ' %</span>';
					return $result;
				}
				if ($h1 = $atl) {
					$kenaikan = 0.00;
					$result = ' <span class="badge badge-pill badge-soft-warning"><i class="fas fa-equals"></i> ' . $kenaikan . ' %</span>';
					return $result;
				}
			}
			if($value == 'mtd_npf'){
				if ($h1 > $abl) {
					$kenaikan = round(($h1 - $abl), 2);
					$result = ' <span class="badge badge-pill badge-soft-danger"><i class="fas fa-arrow-up"></i> ' . $kenaikan . ' %</span>';
					return $result;
				}
				if ($h1 < $abl) {
					$kenaikan = round(($h1 - $abl), 2);
					$result = ' <span class="badge badge-pill badge-soft-success"><i class="fas fa-arrow-down"></i> ' . $kenaikan . ' %</span>';
					return $result;
				}
				if ($h1 = $abl) {
					$kenaikan = 0.00;
					$result = ' <span class="badge badge-pill badge-soft-warning"><i class="fas fa-equals"></i> ' . $kenaikan . ' %</span>';
					return $result;
				}
			}
			if($value == 'yoy_npf'){
				if ($h1 > $yoy) {
					$kenaikan = round(($h1 - $yoy), 2);
					$result = ' <span class="badge badge-pill badge-soft-danger"><i class="fas fa-arrow-up"></i> ' . $kenaikan . ' %</span>';
					return $result;
				}
				if ($h1 < $yoy) {
					$kenaikan = round(($h1 - $yoy), 2);
					$result = ' <span class="badge badge-pill badge-soft-success"><i class="fas fa-arrow-down"></i> ' . $kenaikan . ' %</span>';
					return $result;
				}
				if ($h1 = $yoy) {
					$kenaikan = 0.00;
					$result = ' <span class="badge badge-pill badge-soft-warning"><i class="fas fa-equals"></i> ' . $kenaikan . ' %</span>';
					return $result;
				}
			}
			// else{
			// 	if ($h1 > $atl) {
			// 		$kenaikan = round((($h1 - $atl) / $h1) * 100, 2);
			// 		$result = ' <span class="badge badge-pill badge-soft-success"><i class="fas fa-arrow-up"></i> ' . $kenaikan . ' %</span>';
			// 		return $result;
			// 	}
			// 	if ($h1 < $atl) {
			// 		$kenaikan = round((($h1 - $atl) / $h1) * 100, 2);
			// 		$result = ' <span class="badge badge-pill badge-soft-danger"><i class="fas fa-arrow-down"></i> ' . $kenaikan . ' %</span>';
			// 		return $result;
			// 	}
			// 	if ($h1 = $atl) {
			// 		$kenaikan = 0.00;
			// 		$result = ' <span class="badge badge-pill badge-soft-warning"><i class="fas fa-equals"></i> ' . $kenaikan . ' %</span>';
			// 		return $result;
			// 	}
			// }
			
		}
		function get_num($value){
			if ($value < 100) {
				return $value;
			}
			if ($value < 1000) {
				return $value;
			}
			if ($value < 1000000) {
				$a = $value / 1000;
				return number_format($a, 2).' rb';
			}
			if ($value < 1000000000) {
				$a = $value / 1000000;
				return number_format($a, 2).' jt';
			}
			if ($value < 1000000000000) {
				$a = $value / 1000000000;
				// echo number_format(round($value), 0);die();
				return number_format($a, 2).' M';
			}
			if ($value > 1000000000000) {
				$a = $value / 1000000000000;
				// echo number_format(round($value), 0);die();
				return number_format($a, 2).' T';
			}
		}
	
	public function chart_deposito()
	{

		// $tb = "OP_DPK_01";
		// $tgl= $this->session->userdata('H_1');  $this->model_chart->Porto_label($tb)->row();
	
		// $hasil = $this->model_chart->Porto_dpk($user_type,$cabang,$area,$region,$tgl->H_1,$tgl->H_2,$tgl->ABL)->result();;

		$user_type = $this->session->userdata('user_type');
		$cabang = $this->session->userdata('branch_cd');
		$area = $this->session->userdata('area');
		$region = $this->session->userdata('region_cd');
		$deposito = $this->model_chart->Porto_dpk_line('Deposito',$user_type,$cabang,$area,$region,$this->session->userdata('H_1'));
		// $deposito = $this->model_chart->Porto_dpk_deposito($user_type,$cabang,$area,$region);
		$data_deposito = $this->model_chart->Dpk($this->session->userdata('H_1'),$this->session->userdata('H_2'),'Deposito',$user_type,$cabang,$area,$region);
		$h1 = $data_deposito['H1'];
		$h2 = $data_deposito['H2'];
	 	$result['h1'] = $h1;
	 	$result['h2'] = $h2;
		 if ($h1 > $h2) {
		 	$kenaikan = round((($h1 - $h2) / $h1) * 100, 2);
		 	$result['html'] = ' <span class="badge badge-pill badge-soft-success font-size-13"><i class="fas fa-arrow-up"></i> ' . $kenaikan . ' %</span>';
		 }
		 if ($h1 < $h2) {
		 	$kenaikan = round((($h1 - $h2) / $h1) * 100, 2);
		 	$result['html'] = ' <span class="badge badge-pill badge-soft-danger font-size-13"><i class="fas fa-arrow-down"></i> ' . $kenaikan . ' %</span>';
		 }
		foreach ($deposito as $depo) {
			$result[] = array(
				'periode' => $depo->AS_OF_DT,
				'saldo' => $depo->SALDO
			);
		}
		echo json_encode($result,true);
	}


	function top_wise()
	{
			$h1 = $this->session->userdata('HL_1');

			$this->load->model('Model_chart');
			$cek = $this->Model_chart->top_booking_wise($h1);

			$filed_name = $this->Model_chart->top_booking_wise($h1)->list_fields();
			$head = "";

			for ($i = 0; $i < count($filed_name); $i++) {
				$head .= "<th style='background-color:#1ba49d;color:#fff'>" . str_replace("_", " ", strtoupper($filed_name[$i])) . "</th>";
			}
			$body = '';
			// for ($i = 0; $i < $cek->num_rows(); $i++) {
			// 	$rows = $cek->row($i, "array");
			// 	$body .= "<tr>";
			// 	foreach ($rows as $row) {
			// 		if (ctype_digit($row) == true) {
			// 			$body .= "<td style='text-align: center;'>" . $this->get_num($row) . "</td>";
			// 		} else {
			// 			$body .= "<td>" . str_replace('x', '', $row) . "</td>";
			// 		}
			// 	}
			// 	$body .= "</tr>";
			// }

			for ($i = 0; $i < $cek->num_rows(); $i++) {
				$rows = $cek->row($i, "array");
				$body .= "<tr>";
				if($filed_name[0] == 'REGION_NM'){
					$body .= "<td>".$rows['REGION_NM']."</td>";
				}if($filed_name[1] == 'PLAFON'){
					$body .= "<td>".$this->get_num($rows['PLAFON'])."</td>";
				}
				if ($filed_name[2] == 'MTD') {
					$body .= "<td>".$this->get_num($rows['MTD']).$this->naikturun('mtd',$rows['PLAFON'],$rows['MTD'],$rows['YTD'],$rows['YOY'])."</td>";
				}if ($filed_name[3] == 'YTD') {
					$body .= "<td>".$this->get_num($rows['YTD']).$this->naikturun('ytd',$rows['PLAFON'],$rows['MTD'],$rows['YTD'],$rows['YOY'])."</td>";
				}
				if($filed_name[4] == 'YOY'){
					$body .= "<td>".$this->get_num($rows['YOY']).$this->naikturun('yoy',$rows['PLAFON'],$rows['MTD'],$rows['YTD'],$rows['YOY'])."</td>";
				}
				$body .= "</tr>";
			}
    
			$result =  "<p class='card font-size-15' style='text-align: center; background-color:#1ba49d;color:#fff; padding: 3%;'><b>TOP 10 BOOKING STAGE</b></p><table class='table nowrap'  id='dataTable4' width=\'100%\' cellspacing='0' style='margin-top:-10px; font-size:12px;'>
        <thead><tr>" . $head . "</tr></thead><tbody>
        " . $body . "" . "</tbody></table>";

			if ($cek->num_rows() < 1) {
				$a['output'] = '<i class="dripicons-warning" style="color: red;"></i> Tidak Ada Data';
				echo json_encode($a, true);
				exit();
			} else {
				$a['output'] = $result;
				echo json_encode($a, true);
			}
	}

	function top_kol2()
	{
			$h1 = $this->session->userdata('HL_1');

			$this->load->model('Model_chart');
			$cek = $this->Model_chart->top_kol2($h1);

			$filed_name = $this->Model_chart->top_kol2($h1)->list_fields();
			$head = "";

			for ($i = 0; $i < count($filed_name); $i++) {
				$head .= "<th style='background-color:#1ba49d;color:#fff'>" . str_replace("_", " ", strtoupper($filed_name[$i])) . "</th>";
			}
			$body = '';
			// for ($i = 0; $i < $cek->num_rows(); $i++) {
			// 	$rows = $cek->row($i, "array");
			// 	$body .= "<tr>";
			// 	foreach ($rows as $row) {
			// 		if (ctype_digit($row) == true) {
			// 			$body .= "<td style='text-align: center;'>" . $this->get_num($row) . "</td>";
			// 		} else {
			// 			$body .= "<td>" . str_replace('x', '', $row) . "</td>";
			// 		}
			// 	}
			for ($i = 0; $i < $cek->num_rows(); $i++) {
				$rows = $cek->row($i, "array");
				$body .= "<tr>";
				if($filed_name[0] == 'REGION_NM'){
					$body .= "<td>".$rows['REGION_NM']."</td>";
				}if($filed_name[1] == 'OS'){
					$body .= "<td>".$this->get_num($rows['OS'])."</td>";
				}
				if ($filed_name[2] == 'MTD') {
					$body .= "<td>".$this->get_num($rows['MTD']).$this->naikturun('mtd',$rows['OS'],$rows['MTD'],$rows['YTD'],$rows['YOY'])."</td>";
				}if ($filed_name[3] == 'YTD') {
					$body .= "<td>".$this->get_num($rows['YTD']).$this->naikturun('ytd',$rows['OS'],$rows['MTD'],$rows['YTD'],$rows['YOY'])."</td>";
				}
				if($filed_name[4] == 'YOY'){
					$body .= "<td>".$this->get_num($rows['YOY']).$this->naikturun('yoy',$rows['OS'],$rows['MTD'],$rows['YTD'],$rows['YOY'])."</td>";
				}
				$body .= "</tr>";
			}
    
			$result =  "<p class='card' style='text-align: center; background-color:#1ba49d;color:#fff; padding: 3%;'><b>TOP 10 KOL 2</b></p><table class='table nowrap'  id='dataTable3' width=\'50%\' cellspacing='0' style='margin-top:-10px; font-size:12px;'>
        <thead><tr>" . $head . "</tr></thead><tbody>
        " . $body . "" . "</tbody></table>";

			if ($cek->num_rows() < 1) {
				$a['output'] = '<i class="dripicons-warning" style="color: red;"></i> Tidak Ada Data';
				echo json_encode($a, true);
				exit();
			} else {
				$a['output'] = $result;
				echo json_encode($a, true);
			}
	}

		function top_npf()
	{
			$h1 = $this->session->userdata('HL_1');

			$this->load->model('Model_chart');
			$cek = $this->Model_chart->top_npf($h1);

			$filed_name = $this->Model_chart->top_npf($h1)->list_fields();
			$head = "";	
			$name = array();

			for ($i = 0; $i < count($filed_name); $i++) {
				$name[] .=  strtoupper($filed_name[$i]); 
				$head .= "<th style='background-color:#1ba49d;color:#fff'>" . str_replace("_", " ", strtoupper($filed_name[$i])) . "</th>";
			}
			$body = '';
			for ($i = 0; $i < $cek->num_rows(); $i++) {
				$rows = $cek->row($i, "array");
				$body .= "<tr>";
				//echo $rows["REGION_NM"];die();
				if($filed_name[0] == 'REGION_NM'){
					$body .= "<td>".$rows['REGION_NM']."</td>";
				}if($filed_name[1] == 'NPF'){
					$body .= "<td>".$rows['NPF']."% </td>";
				}
				if ($filed_name[2] == 'MTD') {
					$body .= "<td>".$rows['MTD'].'%'.$this->naikturun('mtd_npf',$rows['NPF'],$rows['MTD'],$rows['YTD'],$rows['YOY'])."</td>";
				}if ($filed_name[3] == 'YTD') {
					$body .= "<td>".$rows['YTD'].'%'.$this->naikturun('ytd_npf',$rows['NPF'],$rows['MTD'],$rows['YTD'],$rows['YOY'])."</td>";
				}
				if($filed_name[4] == 'YOY'){
					$body .= "<td>".$rows['YOY'].'%'.$this->naikturun('yoy_npf',$rows['NPF'],$rows['MTD'],$rows['YTD'],$rows['YOY'])."</td>";
				}
				// else{
				// 	foreach ($rows as $row) {
				// 		if (ctype_digit($row) == true) {
				// 			$body .= "<td style='text-align: center;'>" . number_format($row) . "</td>";
				// 		} else {
				// 				$body .= "<td> " . str_replace('x', '', $row) . "  </td>";
				// 		}
				// 	}	
				// }
				
				$body .= "</tr>";
			}
    
			$result =  "<p class='card' style='text-align: center; background-color:#1ba49d;color:#fff; padding: 3%;'><b>TOP 10 NPF</b></p><table class='table nowrap'  id='dataTable1' width=\'50%\' cellspacing='0' style='margin-top:-10px; font-size:12px;'>
        <thead><tr>" . $head . "</tr></thead><tbody>
        " . $body . "" . "</tbody></table>";

			if ($cek->num_rows() < 1) {
				$a['output'] = '<i class="dripicons-warning" style="color: red;"></i> Tidak Ada Data';
				echo json_encode($a, true);
				exit();
			} else {
				$a['output'] = $result;
				echo json_encode($a, true);
			}
	}
		function top_os()
	{
			$h1 = $this->session->userdata('HL_1');

			$this->load->model('Model_chart');
			$cek = $this->Model_chart->top_os($h1);

			$filed_name = $this->Model_chart->top_os($h1)->list_fields();
			$head = "";

			for ($i = 0; $i < count($filed_name); $i++) {
				if($filed_name[$i] == 'OS'){
					$head .= "<th style='background-color:#1ba49d;color:#fff;text-align:center'>" . str_replace("_", " ", strtoupper($filed_name[$i])) . "</th>";
				}else{
					$head .= "<th style='background-color:#1ba49d;color:#fff;'>" . str_replace("_", " ", strtoupper($filed_name[$i])) . "</th>";
				}
			}
			$body = '';
			// for ($i = 0; $i < $cek->num_rows(); $i++) {
			// 	$rows = $cek->row($i, "array");
			// 	$body .= "<tr>";
			// 	foreach ($rows as $row) {
			// 		if (ctype_digit($row) == true) {
			// 			$body .= "<td style='text-align: right;'>" . $this->get_num($row) . "</td>";
			// 		} else {
			// 			$body .= "<td>" . str_replace('x', '', $row) . "</td>";
			// 		}
			// 	}
			// 	$body .= "</tr>";
			// }

			for ($i = 0; $i < $cek->num_rows(); $i++) {
				$rows = $cek->row($i, "array");
				$body .= "<tr>";
				if($filed_name[0] == 'REGION_NM'){
					$body .= "<td>".$rows['REGION_NM']."</td>";
				}if($filed_name[1] == 'OS'){
					$body .= "<td>".$this->get_num($rows['OS'])."</td>";
				}
				if ($filed_name[2] == 'MTD') {
					$body .= "<td>".$this->get_num($rows['MTD']).$this->naikturun('mtd',$rows['OS'],$rows['MTD'],$rows['YTD'],$rows['YOY'])."</td>";
				}if ($filed_name[3] == 'YTD') {
					$body .= "<td>".$this->get_num($rows['YTD']).$this->naikturun('ytd',$rows['OS'],$rows['MTD'],$rows['YTD'],$rows['YOY'])."</td>";
				}
				if($filed_name[4] == 'YOY'){
					$body .= "<td>".$this->get_num($rows['YOY']).$this->naikturun('yoy',$rows['OS'],$rows['MTD'],$rows['YTD'],$rows['YOY'])."</td>";
				}
				$body .= "</tr>";
			}

			$result =  "<p class='card' style='text-align: center; background-color:#1ba49d;color:#fff; padding: 3%;'><b>TOP 10 OS</b></p><table class='table nowrap'  id='dataTable2' width=\'50%\' cellspacing='0' style='margin-top:-10px; font-size:12px;'>
        <thead><tr>" . $head . "</tr></thead><tbody>
        " . $body . "" . "</tbody></table>";

			if ($cek->num_rows() < 1) {
				$a['output'] = '<i class="dripicons-warning" style="color: red;"></i> Tidak Ada Data';
				echo json_encode($a, true);
				exit();
			} else {
				$a['output'] = $result;
				echo json_encode($a, true);
			}
	}
		function top_pencairan()
	{
			$h1 = $this->session->userdata('HL_1');

			$this->load->model('Model_chart');
			$cek = $this->Model_chart->top_pencairan($h1);

			$filed_name = $this->Model_chart->top_pencairan($h1)->list_fields();
			$head = "";

			for ($i = 0; $i < count($filed_name); $i++) {
				if($filed_name[$i] == 'OS'){
					$head .= "<th style='background-color:#1ba49d;color:#fff;text-align:center'>" . str_replace("_", " ", strtoupper($filed_name[$i])) . "</th>";
				}else{
					$head .= "<th style='background-color:#1ba49d;color:#fff;'>" . str_replace("_", " ", strtoupper($filed_name[$i])) . "</th>";
				}
			}
			$body = '';
			for ($i = 0; $i < $cek->num_rows(); $i++) {
				$rows = $cek->row($i, "array");
				$body .= "<tr>";
				foreach ($rows as $row) {
					if (ctype_digit($row) == true) {
						$body .= "<td style='text-align: right;'>" . number_format($row,0) . "</td>";
					} else {
						$body .= "<td>" . str_replace('x', '', $row) . "</td>";
					}
				}
				$body .= "</tr>";
			}

			$result =  "<p class='card' style='text-align: center; background-color:#1ba49d;color:#fff; padding: 3%;'><b>TOP 10 DISBURSEMENT (MTD)</b></p><table class='table nowrap'  id='dataTable' width=\'100%\' cellspacing='0' style='margin-top:-10px'>
			<thead><tr>" . $head . "</tr></thead><tbody>
			" . $body . "" . "</tbody></table>";

			if ($cek->num_rows() < 1) {
				$a['output'] = '<i class="dripicons-warning" style="color: red;"></i> Tidak Ada Data';
				echo json_encode($a, true);
				exit();
			} else {
				$a['output'] = $result;
				echo json_encode($a, true);
			}
	}
			function top_paid_off()
	{
			$h1 = $this->session->userdata('ABL');

			$this->load->model('Model_chart');
			$cek = $this->Model_chart->top_paid_off($h1);

			$filed_name = $this->Model_chart->top_paid_off($h1)->list_fields();
			$head = "";

			for ($i = 0; $i < count($filed_name); $i++) {
				if($filed_name[$i] == 'OS'){
					$head .= "<th style='background-color:#1ba49d;color:#fff;text-align:center'>" . str_replace("_", " ", strtoupper($filed_name[$i])) . "</th>";
				}else{
					$head .= "<th style='background-color:#1ba49d;color:#fff;'>" . str_replace("_", " ", strtoupper($filed_name[$i])) . "</th>";
				}
			}
			$body = '';
			for ($i = 0; $i < $cek->num_rows(); $i++) {
				$rows = $cek->row($i, "array");
				$body .= "<tr>";
				foreach ($rows as $row) {
					if (ctype_digit($row) == true) {
						$body .= "<td style='text-align: right;'>" . number_format($row,0) . "</td>";
					} else {
						$body .= "<td>" . str_replace('x', '', $row) . "</td>";
					}
				}
				$body .= "</tr>";
			}

			$result =  "<p class='card' style='text-align: center; background-color:#1ba49d;color:#fff; padding: 3%;'><b>TOP 5 PAID OFF (MTD)</b></p><table class='table nowrap'  id='tb_paid' width=\'100%\' cellspacing='0' style='margin-top:-10px'>
			<thead><tr>" . $head . "</tr></thead><tbody>
			" . $body . "" . "</tbody></table>";

			if ($cek->num_rows() < 1) {
				$a['output'] = '<i class="dripicons-warning" style="color: red;"></i> Tidak Ada Data';
				echo json_encode($a, true);
				exit();
			} else {
				$a['output'] = $result;
				echo json_encode($a, true);
			}
	}
	public function chart_giro()
	{
		// $tb = "OP_DPK_01";
		//$tgl= $this->model_chart->Porto_label($tb)->row();
	

		$user_type = $this->session->userdata('user_type');
		$cabang = $this->session->userdata('branch_cd');
		$area = $this->session->userdata('area');
		$region = $this->session->userdata('region_cd');
		$giro = $this->model_chart->Porto_dpk_line('Giro',$user_type,$cabang,$area,$region,$this->session->userdata('H_1'));
		// $giro = $this->model_chart->Porto_dpk_giro($user_type,$cabang,$area,$region);
		$data_giro = $this->model_chart->Dpk($this->session->userdata('H_1'),$this->session->userdata('H_2'),'Giro',$user_type,$cabang,$area,$region);
		$h1 = $data_giro['H1'];
		$h2 = $data_giro['H2'];
	 	$result['h1'] = $h1;
	 	$result['h2'] = $h2;
		 if ($h1 > $h2) {
		 	$kenaikan = round((($h1 - $h2) / $h1) * 100, 2);
		 	$result['html'] = ' <span class="badge badge-pill badge-soft-success font-size-13"><i class="fas fa-arrow-up"></i> ' . $kenaikan . ' %</span>';
		 }
		 if ($h1 < $h2) {
		 	$kenaikan = round((($h1 - $h2) / $h1) * 100, 2);
		 	$result['html'] = ' <span class="badge badge-pill badge-soft-danger font-size-13"><i class="fas fa-arrow-down"></i> ' . $kenaikan . ' %</span>';
		 }

		foreach ($giro as $gir) {
			$result[] = array(
				'periode' => $gir->AS_OF_DT,
				'saldo' => $gir->SALDO
			);
		}
		echo json_encode($result,true);
	}
		public function chart_tabungan()
	{
		// $tb = "OP_DPK_01";
		// $tgl= $this->model_chart->Porto_label($tb)->row();
	

		$user_type = $this->session->userdata('user_type');
		$cabang = $this->session->userdata('branch_cd');
		$area = $this->session->userdata('area');
		$region = $this->session->userdata('region_cd');
		$tabungan = $this->model_chart->Porto_dpk_line('Tabungan',$user_type,$cabang,$area,$region,$this->session->userdata('H_1'));
		$data_tab = $this->model_chart->Dpk($this->session->userdata('H_1'),$this->session->userdata('H_2'),'Tabungan',$user_type,$cabang,$area,$region);
		$h1 = $data_tab['H1'];
		$h2 = $data_tab['H2'];
	 	$result['h1'] = $h1;
	 	$result['h2'] = $h2;
		 if ($h1 > $h2) {
		 	$kenaikan = round((($h1 - $h2) / $h1) * 100, 2);
		 	$result['html'] = ' <span class="badge badge-pill badge-soft-success font-size-13"><i class="fas fa-arrow-up"></i> ' . $kenaikan . ' %</span>';
		 }
		 if ($h1 < $h2) {
		 	$kenaikan = round((($h1 - $h2) / $h1) * 100, 2);
		 	$result['html'] = ' <span class="badge badge-pill badge-soft-danger font-size-13"><i class="fas fa-arrow-down"></i> ' . $kenaikan . ' %</span>';
		 }
		foreach ($tabungan as $tab) {
			$result[] = array(
				'periode' => $tab->AS_OF_DT,
				'saldo' => $tab->SALDO
			);
		}
		// echo json_encode($data,true);
		echo json_encode($result,true);
	}
		public function chart_dpk()
	{
		$user_type = $this->session->userdata('user_type');
		$cabang = $this->session->userdata('branch_cd');
		$area = $this->session->userdata('area');
		$region = $this->session->userdata('region_cd');
		//$tb = "OP_DPK_01";
		//$tgl= $this->model_chart->Porto_label($tb)->row();
	

		$hasil = $this->model_chart->Porto_dpk($user_type,$cabang,$area,$region,$this->session->userdata('H_1'),$this->session->userdata('H_2'),$this->session->userdata('ABL'))->result();
		foreach ($hasil as $item) {
			$result[] = array(
				'jenis' => $item->JENIS,
				'h1' => $item->H1,
				'h2' => $item->H2, //$hasil[2], //$item->H2,
				'last_month' => $item->LAST_MONTH
			);
		}
		// [{"jenis":"Giro","h1":"90238540966941.98","h2":"43298276830881.17","last_month":"42771316675503.94"},{"jenis":"Tabungan","h1":"230582264911857.12","h2":"110780237512521.5","last_month":"110432474492429.84"},{"jenis":"Deposito","h1":"201057150596963.3","h2":"100468061437472.11","last_month":"99922062268414.64"}]

		// for ($i=0; $i < 2 ; $i++) { 
			// echo $hasil[1];
		// }
		//var_dump($result); die();
		echo json_encode($result,true);
	}

		public function chart_loan()
	{
		$tb = "OP_LOAN_01";
		$tgl= $this->model_chart->Porto_label($tb)->row();
		$user_type = $this->session->userdata('user_type');
		$cabang = $this->session->userdata('branch_cd');
		$area = $this->session->userdata('area');
		$region = $this->session->userdata('region_cd');
		$hasil = $this->model_chart->porto_loan($user_type,$cabang,$area,$region,$tgl->H_1,$tgl->H_2)->result();
		foreach ($hasil as $item) {
			$result[] = array(
				'akad' => $item->AKAD,
				'h1' => $item->H1,
				'h2' => $item->H2
			);
		}

		echo json_encode($result,true);
	}
			public function npf_chart()
	{
		$tb = "OP_LOAN_01";
		$tgl= $this->model_chart->Porto_label($tb)->row();
		$user_type = $this->session->userdata('user_type');
		$cabang = $this->session->userdata('branch_cd');
		$area = $this->session->userdata('area');
		$region = $this->session->userdata('region_cd');
		$hasil = $this->model_chart->Npf_akad($user_type,$cabang,$area,$region,$tgl->H_1);
		foreach ($hasil as $item) {
			$result[] = array(
				'akad' => $item->AKAD,
				'npf' => $item->NPF
			);
		}

		echo json_encode($result,true);
	}

	public function logout()
	{
		//hapus session
		$this->session->sess_destroy();
		redirect('Login');
	}
		public function logout2()
	{
		//hapus session
		$logout = $this->session->sess_destroy();
		if($logout){
			$a['output'] = false;
		}else{
			$a['output'] = true;
		}
		echo json_encode($a);
	}

	// public function audit_trail()
	// {
	// 	if ($this->session->userdata('email') == NULL) {
	// 		redirect('utama/logout');
	// 	} else {
	// 		if ($this->input->post('urel') != '#') {
	// 			$data_urel = $this->input->post('urel');
	// 			$this->model_login->trac_in($data_urel);
	// 		}
	// 	}
	// }
}
