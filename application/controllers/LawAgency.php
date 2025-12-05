<?php
defined('BASEPATH') or exit('No direct script access allowed');

class LawAgency extends CI_Controller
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
		$this->load->model('Model_lawagency');
		// $cek = $this->Model_lawagency->priksa('52459046')->result();
		// if($cek){
		// 	var_dump($cek);
		// }
		
		if ($this->session->userdata('status') != "login") {
			$this->session->sess_destroy();
			redirect('Login');
		}
		
		$id = substr($this->input->get('id'), 3,5) ;

		$rmap = new _Rmap();
		return $rmap->validasi_menu($id);
		
	}


    public function list()
    {
        $user_type = $this->session->userdata("user_type");
		$akses_cd = $this->session->userdata("akses_cd");
		$region_cd = $this->session->userdata("region_cd");
		$data['list_menu'] = $this->model_users->get_list_menu();

        $this->load->view('Pages/v_lawagency', $data);
		
    }
      function cek_pdf()
    {
			$token = $this->input->get('token');
			$type = $this->input->get('type');
			$cif = $this->input->get('cif');
			$period = $this->input->get('period');

    		$this->load->model('Model_lawagency');
			$cek = $this->Model_lawagency->priksa($cif)->result();
			$check = $this->Model_lawagency->priksa($cif);
			if ($check->num_rows() < 1) {
				$a['output'] = '<i class="dripicons-warning" style="color: red;"></i> Tidak Ada Data';
				$a['output2'] = '<i class="dripicons-warning" style="color: red;"></i> Tidak Ada Data';
				echo json_encode($a, true);
				exit();
			} else {
					return $this->proses_list($token,$cif,$type,$cek[0]->CUST_TYPE,$cek[0]->FULL_NAME,$period);
			}

			
    }
    function priksa()
    {
			$token = $this->input->get('token');
			$type = $this->input->get('type');
			$cif = $this->input->post('cif');
			$period = $this->input->post('period');

    		$this->load->model('Model_lawagency');
			$cek = $this->Model_lawagency->priksa($cif)->result();
			$check = $this->Model_lawagency->priksa($cif);
			// var_dump($check);die();
			if ($check->num_rows() < 1) {
				$a['output'] = '<i class="dripicons-warning" style="color: red;"></i> Tidak Ada Data';
				$a['output2'] = '<i class="dripicons-warning" style="color: red;"></i> Tidak Ada Data';
				echo json_encode($a, true);
				exit();
			} else {
					return $this->proses_list($token,$cif,$type,$cek[0]->CUST_TYPE, $cek[0]->FULL_NAME,$period);
			}

			
    }
	
		function proses_list($token,$cif,$type,$cust_type,$nama,$period)
	{
			
			$this->load->model('Model_lawagency');
			// echo $cust_type;die();
			if($cust_type == 'R'){
				$cekDtlNasabah = $this->Model_lawagency->lampiran_retail('',$cif);
				$filed_nameDtlNasabah = $this->Model_lawagency->lampiran_retail('',$cif)->list_fields();
				$cekRekeningNasabah = $this->Model_lawagency->lampiran_6($period,$cif);
				$filledRekeningNasabah = $this->Model_lawagency->lampiran_6($period,$cif)->list_fields();
				$cekRekeningNasabahFull = $this->Model_lawagency->lampiran_6_full($period, $cif);
				$filledRekeningNasabahFull = $this->Model_lawagency->lampiran_6_full($period, $cif)->list_fields();
				$cekRekeningNasabahFull_kpk = $this->Model_lawagency->lampiran_6_full_kpk($period, $cif);
				$filledRekeningNasabahFull_kpk = $this->Model_lawagency->lampiran_6_full_kpk($period, $cif)->list_fields();
				$rekeningNasabah = $this->multiple_fileds($cekRekeningNasabah, 'Rekening','list');
				$rekeningNasabah = $this->multiple_fileds($cekRekeningNasabah, 'Rekening','download');
				$detail_rekening = $this->detail_rekening($cekRekeningNasabah, $filledRekeningNasabah, 'Rekening');
				$detail_rekening_full = $this->detail_rekening($cekRekeningNasabahFull, $filledRekeningNasabahFull, 'Rekening');
				$detail_rekening_full_kpk = $this->detail_rekening($cekRekeningNasabahFull_kpk, $filledRekeningNasabahFull_kpk, 'Rekening');
				$cekLoan = $this->Model_lawagency->lampiran_6_loan($period, $cif);
				$filledLoan = $this->Model_lawagency->lampiran_6_loan($period, $cif)->list_fields();
				$detail_loan = $this->detail_pembiayaan($cekLoan, $filledLoan, 'Pembiayaan');
				$cekLoanFull = $this->Model_lawagency->lampiran_6_loan_full($period, $cif);
				$filledLoanFull = $this->Model_lawagency->lampiran_6_loan_full($period, $cif)->list_fields();
				$detail_loan_full = $this->detail_pembiayaan($cekLoanFull, $filledLoanFull, 'Pembiayaan');
				$ceknoReklampiran5 = $this->Model_lawagency->lampiran_5_rekening($cif);
				$norekDownload = $this->download_multiple_fields2($ceknoReklampiran5, 'No Rekening');
				
			}else{
				$cekDtlNasabah = $this->Model_lawagency->lampiran_corporate('',$cif);
				$cekLegNasabah = $this->Model_lawagency->lampiran_legalitas($cif);
				$cekPengurusNasabah = $this->Model_lawagency->lampiran_pengurus($cif);
				$cekPemilikNasabah = $this->Model_lawagency->lampiran_pemilik($cif);
				$cekRekeningNasabahFull = $this->Model_lawagency->lampiran_6_full($period, $cif);
				$filledRekeningNasabahFull = $this->Model_lawagency->lampiran_6_full($period, $cif)->list_fields();
				$filed_nameDtlNasabah = $this->Model_lawagency->lampiran_corporate('',$cif)->list_fields();
				$Legalitas = $this->multiple_fileds($cekLegNasabah,'Legalitas','list');
				$LegalitasDownload = $this->download_multiple_fields($cekLegNasabah,'Legalitas');
				$Pengurus = $this->multiple_fileds($cekPengurusNasabah,'Pengurus','list');
				$PengurusDownload = $this->download_multiple_fields($cekPengurusNasabah,'Pengurus');
				$Pemilik = $this->multiple_fileds($cekPemilikNasabah, 'Pemilik','list');
				$PemilikDownload = $this->download_multiple_fields3($cekPemilikNasabah, 'Pemilik');
				$cekRekeningNasabah = $this->Model_lawagency->lampiran_6($period, $cif);
				$detail_rekening_full = $this->detail_rekening($cekRekeningNasabahFull, $filledRekeningNasabahFull, 'Rekening');
				$filledRekeningNasabah = $this->Model_lawagency->lampiran_6($period, $cif)->list_fields();
				$rekeningNasabah = $this->multiple_fileds($cekRekeningNasabah, 'Rekening','list');
				$rekeningNasabahDownload = $this->download_multiple_fields($cekRekeningNasabah, 'Rekening');
				$detail_rekening = $this->detail_rekening($cekRekeningNasabah, $filledRekeningNasabah, 'Rekening');
				$cekLoan = $this->Model_lawagency->lampiran_6_loan($period, $cif);
				$filledLoan = $this->Model_lawagency->lampiran_6_loan($period, $cif)->list_fields();
				$detail_loan = $this->detail_pembiayaan($cekLoan, $filledLoan, 'Pembiayaan');
				$cekLoanFull = $this->Model_lawagency->lampiran_6_loan_full($period, $cif);
				$filledLoanFull = $this->Model_lawagency->lampiran_6_loan_full($period, $cif)->list_fields();
				$detail_loan_full = $this->detail_pembiayaan($cekLoanFull, $filledLoanFull, 'Pembiayaan');
				
			}
			
			// single Data
			$detailNasabah = "";
			$detailNasabahDownload = "";
			
			for ($i = 0; $i < count($filed_nameDtlNasabah); $i++) {
				$detailNasabah .= '<div class="row mb-2">
                            <label for="example-date-input" class="col-sm-4" col-form-label">'. str_replace("_", " ", strtoupper($filed_nameDtlNasabah[$i])) .'</label>
                            <div class="col-sm-8" >';
				// $detailNasabahDownload .= '<div class="row mb-2">
                //             <label for="example-date-input" class="col-sm-4" style="font-size:12pt;" col-form-label">'. str_replace("_", " ", strtoupper($filed_nameDtlNasabah[$i])) .' : '.'</label>
                //             <div class="col-sm-8"> ';
	
                $detailNasabahDownload .= '<tr>';
				$detailNasabahDownload .= '<th style="text-align: left; font-weight: normal; font-size: 12px;">'. str_replace("_", " ", strtoupper($filed_nameDtlNasabah[$i])) . '</th>';
                $detailNasabahDownload .= '<td style="padding-left:50px; font-size: 12px;">'.':'.'</td>';
                              
				$rows = $cekDtlNasabah->row($i, "array");
				
				if (ctype_digit($rows[strtoupper($filed_nameDtlNasabah[$i])]) == true) {
					$detailNasabah .= ' <input class="form-control" readonly value="'. number_format($rows[strtoupper($filed_nameDtlNasabah[$i])]) .'">';
					// $detailNasabahDownload .= '<label style="font-size:12pt;float:right;margin-bottom: 1%; !important">'.number_format($rows[strtoupper($filed_nameDtlNasabah[$i])]).'</label>';
					$detailNasabahDownload .= '<td style="text-align: right; padding-left:230px; font-size: 12px;">'.number_format($rows[strtoupper($filed_nameDtlNasabah[$i])]).'</td>';
				} else {
					if(strlen(str_replace('x', '', $rows[strtoupper($filed_nameDtlNasabah[$i])])) < 65){
						$detailNasabah .= ' <input class="form-control" readonly value="'. str_replace('x-', '', $rows[strtoupper($filed_nameDtlNasabah[$i])]) .'">';
					}else{
						$detailNasabah .= ' <textarea class="form-control" readonly>'. str_replace('x-', '', $rows[strtoupper($filed_nameDtlNasabah[$i])]) .'</textarea>';
					}
						// $detailNasabahDownload .= '<label style="font-size:12pt;float:right;margin-top: -2% !important;">'.str_replace('x-', '', $rows[strtoupper($filed_nameDtlNasabah[$i])]).'</label><br>';
					if($cust_type == 'R'){
						$detailNasabahDownload .= '<td style="text-align: right;  padding-left:250px; font-size: 12px;">'.str_replace('x-', '', $rows[strtoupper($filed_nameDtlNasabah[$i])]).'</td>';
					}
					else{
						$detailNasabahDownload .= '<td style="text-align: right;  padding-left:100px; font-size: 12px;">'.str_replace('x-', '', $rows[strtoupper($filed_nameDtlNasabah[$i])]).'</td>';
					}


				}
				
				
                $detailNasabah .= '</div> </div><hr>';
                // $detailNasabahDownload .= '</div> </div><br>';
                $detailNasabahDownload .= '</tr>';
			}
			
			
			$filled_rekeningNasabah = $this->Model_lawagency->lampiran_6($period,$cif)->list_fields();
			

			if ($type == 'list') {
				$download = "<button style='float:right;' class='btn btn-warning waves-effect waves-light' onclick='downloadPDF(\"?token=$token&type=download&file=pdf\",\"$period\",\"$cif\")'><i class='fas fa-file-download'></i> Download</button>";
				$download2 = "<button style='float:right; margin-left: 10px;' class='btn btn-warning waves-effect waves-light' onclick='proses(\"?token=$token&type=download&file=xlsx\",\"$period\",\"$cif\")'><i class='fas fa-file-download'></i> Download format PPATK</button>";
				$download3 = "<button style='float:right; margin-rigth: 10px;' class='btn btn-warning waves-effect waves-light' onclick='proses(\"?token=$token&type=download&file=xlsx_kpk\",\"$period\",\"$cif\")'><i class='fas fa-file-download'></i> Download format KPK</button>";
			} else {
				$download = " ";
				$download2 = " ";
				$download3 = " ";
			}

			$detail_nasabah = $download.'<div class="accordion-body" style="margin-left: 2%;align-content: center;"><h4 style="margin-bottom: 20px;"><b>DATA NASABAH</b></h4><hr><br>
						'.$detailNasabah.'</div>';
			
			$image = 'https://siap.bankbsi.co.id/assets/images/bsi-ico.png';
			
			$detail_nasabahDownload = '<div style="margin-bottom:10px;">
										<h3 style="float:left;display:flex;"><b>DATA NASABAH</b></h3>
										<img src="'.$image.'" style="float:right; position: absolute; top: -20px" width="80">
										</div>
										<div class="row">
										<hr style="margin-top:45px;">
						<table class="table table-hover" id="dataTable" >'.$detailNasabahDownload.'</table></div></div>';
            
			if($cust_type == 'R'){
				$result = $detail_nasabah;
				$resultPDF = '<html><style>#watermark {position: fixed;top: 35%;left: 5%;transform: rotate(-30deg);transform-origin: 50% 50%;opacity: .2;font-size: 45px;color: black;width: 100%;text-align: center;}</style><body><div id="watermark">PT Bank Syariah Indonesia Restricted Document</div>'.$detail_nasabahDownload.$norekDownload.'</body></html>';
				if($cekLoan->num_rows() < 1 && $cekRekeningNasabah->num_rows() >= 1){
					$result2 = $download2.$download3.$detail_rekening.'<br>'.'<i class="dripicons-warning" style="color: red; margin-left: 45%"></i> Tidak Ada Data Pembiayaan';
					$download_l6 = $detail_rekening_full;
					$download_kpk = $detail_rekening_full_kpk;
				}
				elseif($cekRekeningNasabah->num_rows() < 1 and $cekLoan->num_rows() >= 1){
					$result2 = $download2.$download3.'<i class="dripicons-warning" style="color: red; margin-left: 45%""></i> Tidak Ada Data Rekening'.'<br>'.$detail_loan;
					$download_l6 = $detail_loan_full;
					$download_kpk = $detail_rekening_full_kpk;
				}
				elseif($cekRekeningNasabah->num_rows() >= 1 and $cekLoan->num_rows() >= 1){
					$result2 = $download2.$download3.$detail_rekening.$detail_loan;
					$download_l6 = $detail_rekening_full.$detail_loan_full;
					$download_kpk = $detail_rekening_full_kpk.$detail_loan_full;
				}
				else{
					$result2 = '<i class="dripicons-warning" style="color: red; margin-left: 45%""></i> Tidak Ada Data'.'<br>';
					
				}
				
			}
			else{
				$result = $detail_nasabah.$Legalitas.$Pengurus.$Pemilik;
				$resultPDF = '<html><style>#watermark {position: fixed;top: 35%;left: 5%;transform: rotate(-30deg);transform-origin: 50% 50%;opacity: .2;font-size: 45px;color: black;width: 100%;text-align: center;}</style><body><div id="watermark">PT Bank Syariah Indonesia Restricted Document</div>'.$detail_nasabahDownload.$LegalitasDownload.$PengurusDownload.$PemilikDownload.'</body></html>';
				if($cekLoan->num_rows() < 1 && $cekRekeningNasabah->num_rows() >= 1){
					$result2 = $download2.$detail_rekening.'<br>'.'<i class="dripicons-warning" style="color: red; margin-left: 45%"></i> Tidak Ada Data Pembiayaan';
					$download_l6 = $detail_rekening_full;
				}
				elseif($cekRekeningNasabah->num_rows() < 1 && $cekLoan->num_rows() >= 1){
					$result2 = $download2.'<i class="dripicons-warning" style="color: red; margin-left: 45%""></i> Tidak Ada Data Rekening'.'<br><br>'.$detail_loan;
					$download_l6 = $detail_loan_full;
				}
				elseif($cekRekeningNasabah->num_rows() >= 1 and $cekLoan->num_rows() >= 1){
					$result2 = $download2.$detail_rekening.$detail_loan;
					$download_l6 = $detail_rekening_full.$detail_loan_full;
				}
				else{
					$result2 = '<i class="dripicons-warning" style="color: black; margin-left: 45%""></i> Tidak Ada Data Rekening'.'<br>';
				}

			}
			
				
				if ($type == 'list') {
					$a['output'] = $result;
					$a['output2'] = $result2;
					echo json_encode($a, true);
				} else {
					$file =  $this->input->get('file');
					if($file == 'xlsx'){
						$filename = $cif . '_'. $nama.'.xls';
						header('Content-Type: application/vnd.ms-excel'); //mime type
						header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
						header('Cache-Control: max-age=0'); //no cache
						$xlsData = $download_l6;
						$response =  array(
							'output' => '201',
							'file' => "data:application/vnd.ms-excel;base64," . base64_encode($xlsData),
							'file_name' => $filename

						);
						die(json_encode($response));
					}
					elseif($file == 'xlsx_kpk'){
						$filename = $cif . '_'. $nama.'.xls';
						header('Content-Type: application/vnd.ms-excel'); //mime type
						header('Content-Disposition: attachment;filename="' . $filename . '"'); //tell browser what's the file name
						header('Cache-Control: max-age=0'); //no cache
						$xlsData = $download_kpk;
						$response =  array(
							'output' => '201',
							'file' => "data:application/vnd.ms-excel;base64," . base64_encode($xlsData),
							'file_name' => $filename

						);
						die(json_encode($response));
					}
					else{
						$filename = $cif . '_'. $nama.'.pdf';
	
						if($this->input->get('attacment') == 1){
								$response =  array(
								'output' => '201',
								'file' => "data:application/vnd.ms-excel;base64," . base64_encode($resultPDF),
								'file_name' => $filename

							);
								die(json_encode($response));
						}else{
							// echo		$this->input->get('attacment');
							 	 $this->load->library('pdf');
      	 				 $html = $resultPDF;  
         				 return $this->pdf->load_view($html, $filename);
						}
						
						  

					}
					
				}
			
	}

	public function detail_rekening($cekNasabah, $filledRekening, $jenis){
		
		$head = "";
	
		for ($i = 0; $i < count($filledRekening); $i++) {
			$head .= "<th style='background-color:#1ba49d;color:#fff'>" . str_replace("_", " ", strtoupper($filledRekening[$i])) . "</th>";
		}
		
		$body = '';
		for ($i = 0; $i < $cekNasabah->num_rows(); $i++) {
			$rows = $cekNasabah->row($i, "array");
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
		
		$fin = '<div class="accordion-body" style="margin-left: 2%;align-content: center;"><h4 style="margin-bottom: 20px;"><b>'.'DATA '.strtoupper($jenis).' NASABAH</b></h4><hr>'."<table class='table nowrap my-3' id='dataTable' width='100%' cellspacing='0'>
        <thead><tr>" . $head . "</tr></thead><tbody>" . $body . "" . "</tbody></table>".'</div>';
		
		return $fin;
	}
	
	public function detail_pembiayaan($cekNasabah, $filledRekening, $jenis){
		
		$head = "";
	
		for ($i = 0; $i < count($filledRekening); $i++) {
			$head .= "<th style='background-color:#1ba49d;color:#fff'>" . str_replace("_", " ", strtoupper($filledRekening[$i])) . "</th>";
		}
		
		$body = '';
		for ($i = 0; $i < $cekNasabah->num_rows(); $i++) {
			$rows = $cekNasabah->row($i, "array");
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
		
		$fin = '<div class="accordion-body" style="margin-left: 2%;align-content: center;"><h4 style="margin-bottom: 20px;"><b>'.'DATA '.strtoupper($jenis).' NASABAH</b></h4><hr>'."<table class='table nowrap my-3' id='dataTable2' width='100%' cellspacing='0'>
        <thead><tr>" . $head . "</tr></thead><tbody>" . $body . "" . "</tbody></table>".'</div>';
		
		return $fin;
	}
	
	// Function Untuk Multiple Data dalam 1 CIF 
	public function multiple_fileds($cekNasabah,$jenis,$type)
	{
				
		$Nasabah = "";
			$rowsNasabah = '';
			for ($i=0; $i < count($cekNasabah->result()) ; $i++) { 
				$rowsNasabah = $cekNasabah->row($i, "array");
				$numrow = $i + 1;
				foreach ($rowsNasabah as $row => $rows) {
					if($jenis == 'Legalitas'){
						$Nasabah .= '<div class="row mb-2"><label for="example-date-input" style="font-size:10pt;" class="col-sm-4 col-form-label">'. str_replace("_", " ", strtoupper($row)).' <b style="color:black;">'.$rowsNasabah['JENIS'].'</b></label><div class="col-sm-8">';
					}else{
						$Nasabah .= '<div class="row mb-2"><label for="example-date-input" style="font-size:10pt;" class="col-sm-4 col-form-label">'. str_replace("_", " ", strtoupper($row)).' <b>'.$numrow.'</b></label><div class="col-sm-8">';

					}

					if (ctype_digit($row) == true) {
						if($type == 'download'){
							$Nasabah .= ' <label style="font-size:10pt;float:right;margin-bottom:1% !important">'. number_format(strtoupper($rows)) .'</label><br><br>';
						}else{
							$Nasabah .= ' <input class="form-control" readonly value="'. number_format(strtoupper($rows)) .'">';
						}
					} else {
						if($type == 'download'){
							$Nasabah .= ' <label style="font-size:10pt;float:right;margin-bottom:1% !important">'. str_replace('x-', '', strtoupper($rows)).'</label><br><br>';
						}else{
							$Nasabah .= ' <input class="form-control" readonly value="'. str_replace('x-', '', strtoupper($rows)) .'">';
						}
					}
					$Nasabah .= '</div>
					</div><hr>';

				}
			}
			$Nasabah = '<div class="accordion-body" style="margin-left: 2%;align-content: center;"><h4 style="margin-bottom: 20px;"><b>'.strtoupper($jenis).' NASABAH</b></h4><br><hr>'.$Nasabah.'</div>';
			return $Nasabah;
	}
	
	// function multiple field untuk download
	public function download_multiple_fields($cekNasabah,$jenis){
		$NasabahDownload = "";
		$rowsNasabah = '';
		for ($i=0; $i < count($cekNasabah->result()) ; $i++) { 
			$rowsNasabah = $cekNasabah->row($i, "array");
			$numrow = $i + 1;
			foreach ($rowsNasabah as $row => $rows) {
				if($jenis == 'Legalitas'){
					if($row != 'JENIS'){
						$NasabahDownload .= '<tr>';
						$NasabahDownload .= '<th style="text-align: left; font-weight: normal; font-size: 12px;">'.str_replace("_", " ", strtoupper($row)).' '.$rowsNasabah['JENIS'].'</th>';
						$NasabahDownload .= '<td style="padding-right: 125px; padding-left: 10px; font-size: 12px;">'.':'.'</td>';
					}
				}
				else{
					if($row != 'JENIS'){
						$NasabahDownload .= '<tr>';
						$NasabahDownload .= '<th style="text-align: left; font-weight: normal; font-size: 12px;">'.str_replace("_", " ", strtoupper($row)).' '.$numrow.'</th>';
						$NasabahDownload .= '<td style="padding-left: 10px; font-size: 12px;">'.':'.'</td>';
					}
				}

				if (ctype_digit($row) == true) {
					if($row != 'JENIS'){
						$NasabahDownload .= '<td style="text-align: right; padding-left:230px; font-size: 12px;">'. number_format(strtoupper($rows)) . '</td>';
					}
				}
				else {
					if($row != 'JENIS'){
						$NasabahDownload .= '<td style="text-align: right; padding-left:230px; font-size: 12px;">'. str_replace('x-', '', strtoupper($rows)). '</td>';
					}
				}
				
				$NasabahDownload .= '</tr>';
			}
		}
		$detail_NasabahDownload = '<div class="accordion-body" style="align-content: center;"><h5 style="font-weight:normal;">'.strtoupper($jenis).' NASABAH</h5><hr><table class="table table-hover" id="dataTable">'.$NasabahDownload.'</table></div>';
		
		return $detail_NasabahDownload;
	}
	
	public function download_multiple_fields2($cekNasabah, $jenis){
		$NasabahDownload = "";
		$rowsNasabah = '';
		for ($i=0; $i < count($cekNasabah->result()) ; $i++) { 
			$rowsNasabah = $cekNasabah->row($i, "array");
			$numrow = $i + 1;
			foreach ($rowsNasabah as $row => $rows) {
					$NasabahDownload .= '<tr>';
					$NasabahDownload .= '<th style="text-align: left; font-weight: normal; font-size: 12px;">'.str_replace("_", " ", strtoupper($row)).' '.$numrow.'</th>';
					$NasabahDownload .= '<td style="padding-left: 135px; font-size: 12px;">'.':'.'</td>';
			
				if (ctype_digit($row) == true) {
					$NasabahDownload .= '<td style="text-align: right; padding-left:230px; font-size: 12px;">'. number_format(strtoupper($rows)) . '</td>';
				}
				else {
				$NasabahDownload .= '<td style="text-align: right; padding-left:385px; font-size: 12px;">'. str_replace('x-', '', strtoupper($rows)). '</td>';
				}
				
				$NasabahDownload .= '</tr>';
			}
		}
		$detail_NasabahDownload = '<div class="accordion-body" style="align-content: center;"><h5 style="font-weight:normal;">'.strtoupper($jenis).' NASABAH</h5><hr><table class="table table-hover" id="dataTable">'.$NasabahDownload.'</table></div>';
		
		return $detail_NasabahDownload;
	}
	public function download_multiple_fields3($cekNasabah,$jenis){
		$NasabahDownload = "";
		$rowsNasabah = '';
		for ($i=0; $i < count($cekNasabah->result()) ; $i++) { 
			$rowsNasabah = $cekNasabah->row($i, "array");
			$numrow = $i + 1;
			foreach ($rowsNasabah as $row => $rows) {
				if($row != 'JENIS'){
					$NasabahDownload .= '<tr>';
					$NasabahDownload .= '<th style="text-align: left; font-weight: normal; font-size: 12px;">'.str_replace("_", " ", strtoupper($row)).' '.$numrow.'</th>';
					$NasabahDownload .= '<td style="padding-left: 10px; font-size: 12px;">'.':'.'</td>';
				}

				if (ctype_digit($row) == true) {
					if($row != 'JENIS'){
						$NasabahDownload .= '<td style="text-align: right; padding-left:230px; font-size: 12px;">'. number_format(strtoupper($rows)) . '</td>';
					}
				}
				else {
					if($row != 'JENIS'){
						$NasabahDownload .= '<td style="text-align: right; padding-left:250px; font-size: 12px;">'. str_replace('x-', '', strtoupper($rows)). '</td>';
					}
				}
				
				$NasabahDownload .= '</tr>';
			}
		}
		$detail_NasabahDownload = '<div class="accordion-body" style="align-content: center;"><h5 style="font-weight:normal;">'.strtoupper($jenis).' NASABAH</h5><hr><table class="table table-hover" id="dataTable">'.$NasabahDownload.'</table></div>';
		
		return $detail_NasabahDownload;
	}
	
	
	 function pdf_convert($html){
          $this->load->library('pdf');
          $pdf = $this->pdf->load_view($html);
          return $pdf;

	}
	
}
