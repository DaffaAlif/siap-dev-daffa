<?php
defined('BASEPATH') or exit('No direct script access allowed');
class LawAgencyMonitoring extends CI_Controller
{
    function __construct()
	{
		parent::__construct();
		$this->load->library('encrypt');
		$this->load->model('model_chart');
		$this->load->model('model_users');
		$this->load->model('Model_login');
		$this->load->helper('download');
		$this->load->model('Model_lawagency');
        
	}

    function proses_list($token, $cif,$type,$cust_type,$nama,$period){
		$this->load->model('Model_lawagency');
		if($cust_type == 'R'){
			$cekRekeningNasabah = $this->Model_lawagency->lampiran_6($period,$cif);
			$filledRekeningNasabah = $this->Model_lawagency->lampiran_6($period,$cif)->list_fields();
			$cekRekeningNasabahFull = $this->Model_lawagency->lampiran_6_full($period, $cif);
			$filledRekeningNasabahFull = $this->Model_lawagency->lampiran_6_full($period, $cif)->list_fields();
			$cekRekeningNasabahFull_kpk = $this->Model_lawagency->lampiran_6_full_kpk($period, $cif);
			$filledRekeningNasabahFull_kpk = $this->Model_lawagency->lampiran_6_full_kpk($period, $cif)->list_fields();
			$detail_rekening = $this->detail_rekening($cekRekeningNasabah, $filledRekeningNasabah, 'Rekening');
			$detail_rekening_full = $this->detail_rekening($cekRekeningNasabahFull, $filledRekeningNasabahFull, 'Rekening');
			$detail_rekening_full_kpk = $this->detail_rekening($cekRekeningNasabahFull_kpk, $filledRekeningNasabahFull_kpk, 'Rekening');
			$cekLoan = $this->Model_lawagency->lampiran_6_loan($period, $cif);
			$filledLoan = $this->Model_lawagency->lampiran_6_loan($period, $cif)->list_fields();
			$detail_loan = $this->detail_pembiayaan($cekLoan, $filledLoan, 'Pembiayaan');
			$cekLoanFull = $this->Model_lawagency->lampiran_6_loan_full($period, $cif);
			$filledLoanFull = $this->Model_lawagency->lampiran_6_loan_full($period, $cif)->list_fields();
			$detail_loan_full = $this->detail_pembiayaan($cekLoanFull, $filledLoanFull, 'Pembiayaan');
			
		}else{
			$cekRekeningNasabahFull = $this->Model_lawagency->lampiran_6_full($period, $cif);
			$filledRekeningNasabahFull = $this->Model_lawagency->lampiran_6_full($period, $cif)->list_fields();
			$cekRekeningNasabah = $this->Model_lawagency->lampiran_6($period, $cif);
			$detail_rekening_full = $this->detail_rekening($cekRekeningNasabahFull, $filledRekeningNasabahFull, 'Rekening');
			$filledRekeningNasabah = $this->Model_lawagency->lampiran_6($period, $cif)->list_fields();
			$detail_rekening = $this->detail_rekening($cekRekeningNasabah, $filledRekeningNasabah, 'Rekening');
			$cekLoan = $this->Model_lawagency->lampiran_6_loan($period, $cif);
			$filledLoan = $this->Model_lawagency->lampiran_6_loan($period, $cif)->list_fields();
			$detail_loan = $this->detail_pembiayaan($cekLoan, $filledLoan, 'Pembiayaan');
			$cekLoanFull = $this->Model_lawagency->lampiran_6_loan_full($period, $cif);
			$filledLoanFull = $this->Model_lawagency->lampiran_6_loan_full($period, $cif)->list_fields();
			$detail_loan_full = $this->detail_pembiayaan($cekLoanFull, $filledLoanFull, 'Pembiayaan');
			
			if ($type == 'list') {
				$download = "<button style='float:right;' class='btn btn-warning waves-effect waves-light' onclick='downloadPDF(\"?token=$token&type=download&file=pdf\",\"$period\",\"$cif\")'><i class='fas fa-file-download'></i> Download</button>";
				$download2 = "<button style='float:right; margin-left: 10px;' class='btn btn-warning waves-effect waves-light' onclick='proses(\"?token=$token&type=download&file=xlsx\",\"$period\",\"$cif\")'><i class='fas fa-file-download'></i> Download format PPATK</button>";
				$download3 = "<button style='float:right; margin-rigth: 10px;' class='btn btn-warning waves-effect waves-light' onclick='proses(\"?token=$token&type=download&file=xlsx_kpk\",\"$period\",\"$cif\")'><i class='fas fa-file-download'></i> Download format KPK</button>";
			} else {
				$download = " ";
				$download2 = " ";
				$download3 = " ";
			}

            if($cust_type == 'R'){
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
				if($cekLoan->num_rows() < 1 && $cekRekeningNasabah->num_rows() >= 1){
					$result2 = $download2.$detail_rekening.'<br>'.'<i class="dripicons-warning" style="color: red; margin-left: 45%"></i> Tidak Ada Data Pembiayaan';
					$download_l6 = $detail_rekening_full;
				}
				elseif($cekRekeningNasabah->num_rows() < 1 && $cekLoan->num_rows() >= 1){
					$result2 = $download2.'<i class="dripicons-warning" style="color: red; margin-left: 45%""></i> Tidak Ada Data Rekening'.'<br><br>'.$detail_loan;
					$download_l6 = $detail_loan_full;
				}
				else{
					$result2 = '<i class="dripicons-warning" style="color: black; margin-left: 45%""></i> Tidak Ada Data Rekening'.'<br>';
				}
			}

            $data['output2'] = $a['output2'] = $result2;
            $this->load->view('Pages/v_lawagency', $data);

		}
    }
}