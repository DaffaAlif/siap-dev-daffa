<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ora extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('model_lookup');

        if ($this->session->userdata('status') != "login") {
            $this->session->sess_destroy();
            redirect('Login');
        }
    }

    public function Index()
    {
        $data['hasil'] = $this->model_lookup->Oracle();

        $this->load->view('ora/index', $data);
    }

    public function Ibm()
    {
        $data['hasil'] = $this->model_lookup->Ibm();

        $this->load->view('ora/ibm', $data);
    }
}
