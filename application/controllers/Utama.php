<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Utama extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('model_login');
		$this->load->helper('url');
		$this->load->model('model_chart');
		$this->load->model('model_users');


		if ($this->session->userdata('status') != "login") {
			$this->session->sess_destroy();
			redirect('Login');
		}
	}
	public function index()
	{

		$data['list_menu'] = $this->model_users->get_list_menu();

		$user_type = $this->session->userdata('user_type');
		$divisi = $this->session->userdata('divisi');
		$cabang = $this->session->userdata('branch_cd');
		$area = $this->session->userdata('area');
		$region = $this->session->userdata('region_cd');
		// $os = $this->model_chart->OS($user_type,$cabang,$area,$region,$tglL->H_1);
		$value = $this->session->userdata('OS');
			if ($value < 100) {
				$out = $value;
			}
			if ($value < 1000) {
				$out = $value;
			}
			if ($value < 1000000) {
				$a = $value / 1000;
				$out = number_format($a, 2).' rb';
			}
			if ($value < 1000000000) {
				$a = $value / 1000000;
				$out = number_format($a, 2).' jt';
			}
			if ($value < 1000000000000) {
				$a = $value / 1000000000;
				// echo number_format(round($value), 0);die();
				$out = number_format($a, 2).' M';
			}
			if ($value > 1000000000000) {
				$a = $value / 1000000000000;
				// echo number_format(round($value), 0);die();
				$out = number_format($a, 2).' T';
			}
		$data['os'] = $out;
		
		$data['kol2'] = 1; //$this->model_chart->kol2($this->session->userdata("HL_1"))->result();
		$data_os = 1;//$this->model_chart->os_dir($this->session->userdata("HL_1"),$this->session->userdata("ABL"))->row_array();
		$data['ytd_os'] = 1;// $this->naikturun('ytd',$data_os['OS_DAILY'],$data_os['OS_MTD'],$data_os['OS_YTD'],$data_os['OS_YTD']);
		$data['mtd_os'] = 1; //$this->naikturun('mtd',$data_os['OS_DAILY'],$data_os['OS_MTD'],$data_os['OS_YTD'],$data_os['OS_YTD']);

		if($divisi == 'DIREKSI') {
			redirect('Qris');
		}else{
			$this->load->view('Pages/v_utama', $data);
		}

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
