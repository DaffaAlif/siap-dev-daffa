<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Qris extends CI_Controller
{
    function __construct()
	{
		parent::__construct();
		$this->load->model('model_login');
		$this->load->helper('url');
		$this->load->model('model_chart');
		$this->load->model('model_users');
		$this->load->model('model_qris');


		if ($this->session->userdata('status') != "login") {
			$this->session->sess_destroy();
			redirect('Login');
		}
	}


    public function index()
    {
        $data['list_menu'] = $this->model_users->get_list_menu();
        $data['qris_sum_issuer'] = $this->model_qris->Qris_sum_issuer();
		$data['qris_sum_acqiss'] = $this->model_qris->Qris_sum_acqiss();
		$data['qris_sum_acq'] = $this->model_qris->Qris_sum_acq();
		
		$data['qris_issuer'] = $this->model_qris->Qris_issuer();
		$data['qris_acqiss'] = $this->model_qris->Qris_acqiss();
		$data['qris_acq'] = $this->model_qris->Qris_acq();
		
		$data['qris_sum_jenis'] = $this->model_qris->Qris_sum_jenis();
		//var_dump($data['qris_sum']); die();
       // $data['qris_merchant_lm'] = $this->model_qris->Qris_merchant_lm();
       // $data['qris_merchant_tm'] = $this->model_qris->Qris_merchant_tm();
        $this->load->view('chart/v_qris', $data);
    }
}
