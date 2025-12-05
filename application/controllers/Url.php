<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Url extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('Model_login');
		$this->load->helper('url');
		$this->load->model('model_chart');
		$this->load->model('model_users');
		$this->load->library('encrypt');


		if ($this->session->userdata('status') != "login") {
            	$a['result'] ='200';
            	$a['url'] = './Login';
            	$a['flag'] = sha1(date('Y-m-d'));
            	$a['id'] = sha1(0);
            	echo json_encode($a,true);die();
		}
	}
	public function index()
	{
		$menuid = $this->input->post('id');
		$cek = $this->Model_login->cek_menu($menuid)->result();
        if(!empty($cek)){
            foreach($cek as $user) {
            	$uri = explode('/', $user->URL);
            	$uri = $uri[0];
            	$a['result'] ='200';
            	$a['url'] = $user->URL;
            	$a['id'] = substr(sha1($user->MENUID), 0,3).$user->MENUID;
            	$a['token'] = substr($this->encrypt->encode($user->USERID),0,5).substr(sha1($uri), 0,3).substr($this->encrypt->encode($user->USERID),0,5);
            	echo json_encode($a,true);
            }
        }
	}
	
	public function audit_trail()
	{
		if ($this->session->userdata('email') == NULL) {
			redirect('utama/logout');
		} else {
			if ($this->input->post('urel') != '#' || $this->input->post('urel') != '' ) {
				$this->load->model('Model_login');
				$data_urel = $this->input->post('urel');
				$this->Model_login->trac_in($data_urel);
			}
		}
	}
}
