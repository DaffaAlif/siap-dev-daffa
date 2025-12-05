<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Utama2 extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('model_login');
		$this->load->helper('url');
		$this->load->model('model_chart');

		if ($this->session->userdata('status') != "login") {
			$this->session->sess_destroy();
			redirect('Login');
		}
	}
	public function index()
	{
		$data['hasil'] = $this->model_chart->Porto_dpk_h1();
		$data['hasil2'] = $this->model_chart->Porto_dpk_h2();
		$data['lm'] = $this->model_chart->Porto_dpk_lm();
		$data['tabungan'] = $this->model_chart->Porto_dpk_tabungan();
		$data['saldotab'] = $this->model_chart->Porto_saldo_tabungan();
		$data['giro'] = $this->model_chart->Porto_dpk_giro();
		$data['deposito'] = $this->model_chart->Porto_dpk_deposito();
		$data['casa'] = $this->model_chart->Casa();
		$data['fdr'] = $this->model_chart->Fdr();
		$data['tab'] = $this->model_chart->Tabungan();
		$data['dep'] = $this->model_chart->Deposito();
		$data['gir'] = $this->model_chart->Giro();
		$data['tabh2'] = $this->model_chart->TabunganH2();
		$data['deph2'] = $this->model_chart->DepositoH2();
		$data['girh2'] = $this->model_chart->GiroH2();

		$data['loanh1'] = $this->model_chart->Porto_loan_h1();
		$data['loanh2'] = $this->model_chart->Porto_loan_h2();
		$data['npf'] = $this->model_chart->Npf();
		$data['npf_akad'] = $this->model_chart->Npf_akad();


		$this->load->view('Pages/v_utama', $data);
	}

	public function logout()
	{
		//hapus session
		$this->session->sess_destroy();
		redirect('Login');
	}

	public function audit_trail()
	{
		if ($this->session->userdata('email') == NULL) {
			redirect('utama/logout');
		} else {
			if ($this->input->post('urel') != '#') {
				$data_urel = $this->input->post('urel');
				$this->model_login->trac_in($data_urel);
			}
		}
	}
}
