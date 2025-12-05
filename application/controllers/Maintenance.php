<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Maintenance extends CI_Controller
{

    // function __construct()
    // {
    //     parent::__construct();
    //     $this->load->model('model_lookup');

    //     if ($this->session->userdata('status') != "login") {
    //         $this->session->sess_destroy();
    //         redirect('Login');
    //     }
    // }

    public function Index()
    {
        $this->load->view('errors/html/maintenance');
    }
 
}
