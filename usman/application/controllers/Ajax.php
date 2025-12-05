<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ajax extends CI_Controller {
    // function __construct(){
    //     parent::__construct();
	// 	if($this->session->userdata('memberid')==NULL){
	// 		redirect('welcome/logout');
	// 	}
    // }

	// public function index()
	// {
	// redirect('member/home'); 			
	// }

	public function usermenu_list()
	{
		$a['output'] = "hai";
		echo json_encode($a,true);
	}
	
}
