<?php
defined('BASEPATH') OR exit('No direct script access allowed');

 class Lookup_branch extends CI_Controller {
	function __construct(){
		parent::__construct();

		if($this->session->userdata('status') != "login"){
			$this->session->sess_destroy();
	   		redirect('Login');
		}
	}
	

	function index()
	{
      $getRegion = $this->input->get('getRegion');
      $getCabang = $this->input->get('getCabang');


      $user_type = $this->session->userdata("user_type");
      $akses_cd = $this->session->userdata("akses_cd");
      $region_cd = $this->session->userdata("region_cd");
      $area = $this->session->userdata("area");
      $branch_cd = $this->session->userdata("branch_cd");

		if($getRegion){
			$this->load->model('Model_branch');
		   $areas = $this->Model_branch->getArea($getRegion,$akses_cd,$user_type,$area,$branch_cd)->result();	
		   echo json_encode($areas);
		}elseif ($getCabang) {
			$this->load->model('Model_branch');
		   $cabang = $this->Model_branch->getCabang($getCabang,$akses_cd,$user_type,$area,$branch_cd)->result();	
		   echo json_encode($cabang);
		}       

	}
}
