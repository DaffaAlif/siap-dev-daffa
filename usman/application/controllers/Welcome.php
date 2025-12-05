<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

    function __construct(){
        parent::__construct();
        $this->load->model('m_welcome');
		$this->load->library('encrypt');
		$this->load->library('form_validation');
    }
	

	public function index_codeigniter()
	{
		$this->load->view('welcome_message');
	}


	public function index(){
		$this->data['form_action'] = '';
		if($this->input->post('username'))
		{
		$this->form_validation->set_rules('password','Password','required|max_length[35]');
			if($this->form_validation->run() != false)
			{ 
			$userlogin= $this->input->post('username');
			$password = $this->input->post('password');
			$idtgl=explode("@",$userlogin);
			$username=$idtgl[0];
			$cek = $this->m_welcome->cek_where($username)->num_rows();
				if($cek > 0){
				$get_detail = $this->m_welcome->row_where01($username); 
				$pass 			= $get_detail->IDPASS;
				$memberid 		= $get_detail->IDUSER;
				$namauser 		= $get_detail->NAMA;
				$cdkantor 		= $get_detail->OUTLET;
				$cdsubran 		= $get_detail->SUBRAN;
				$cdgrop 		= $get_detail->IDGROP;
				$cdlayer 		= $get_detail->IDLYER;
				$namabran 		= $get_detail->BRANCH_NAME;
				$subbran 		= $get_detail->SUB_BRANCH_NAME;
				$fotouser 		= $get_detail->FOTO;
					// $passldap = $password;
					// $userbsi = "bankbsi\\".$username;
					// $conn_bsi = ldap_connect('10.0.1.201', 389); 
					// $auth_bsi = ldap_bind($conn_bsi, $userbsi, $passldap);
					// $userbsm = "syariahmandiri\\".$username;
					// $conn_bsm = ldap_connect('10.1.70.41', 389); 
					// $auth_bsm = ldap_bind($conn_bsm, $userbsm, $passldap);
//					if (password_verify('12345', $pass)) { 
					// if ($auth_bsi==TRUE or $auth_bsm==TRUE) { 
						$data_session = array(
						'memberid'		=> $memberid,
						'namauser'		=> $namauser,
						'cdkantor'		=> $cdkantor,
						'cdsubran'		=> $cdsubran,
						'cdgrop'		=> $cdgrop,
						'cdlayer'		=> $cdlayer,
						'fotouser'		=> $fotouser,
						'namabran'		=> $namabran,
						'subbran'		=> $subbran );
						$this->session->set_userdata($data_session);
						// $this->m_welcome->trac_in('Sign in');
						redirect('member'); 
					// } else { 
					// 	$this->session->set_flashdata('data','Username dan Password tidak cocok');
					// 	redirect('');
					// } 
				}else{
					$this->session->set_flashdata('data','Username Anda tidak terdaftar.');
					redirect('');
				}
			}
			else
			{ $this->load->view('page_login',$this->data); }
		}
		else
		{ $this->load->view('page_login',$this->data); }
	}


	public function logout(){
		$this->session->sess_destroy();
		redirect('welcome');
	}



}
