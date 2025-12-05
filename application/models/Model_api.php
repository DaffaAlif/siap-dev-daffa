<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Model_api extends CI_model
{
    public function cron_bsi_rk()
    {
    
		$this->db_ora = $this->load->database('misdb', TRUE);
		$tgl=date('Y-m-d');
		$jam=date('H:i:s');
		$ip = $this->input->ip_address();
		$ser= explode('@',$this->session->userdata('email'));
		$data = "UPDATE USMAN.APP_MENU SET IS_ACTIVE = '0' WHERE IDMENU = '7' ";
		return $this->db_ora->query($data);
    }
}
