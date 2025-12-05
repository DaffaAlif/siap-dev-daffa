<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {


function __construct()
	{
		parent::__construct();
		$this->load->library('encrypt');
		$this->load->helper('download');
		$this->load->model('model_api');

	}
    	public function index()
    {	
    	$result = $this->model_api->cron_bsi_rk();

    	if($result){
    		$a['output'] = '200';
    	}else{
    		$a['output'] = '201';
    	}
		echo json_encode($a,true);	
    }

	
}
