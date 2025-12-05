<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_login extends CI_model {


    // fungsi cek loginnn
    function cek_login($email)
    {
        $this->db_ora = $this->load->database('misdb', TRUE);

        $this->db_ora->select("*");
        $this->db_ora->from("USMAN.V_LOGIN");
        $this->db_ora->where("EMAIL", $email);
        $query = $this->db_ora->get();
        $user = $query->row();
       
        if (!empty($user)) {
            return $query->result();
        } else {
            return FALSE;
        }
    }

     public   function cek_mis($email)
    {
        $this->db_ora = $this->load->database('misdb', TRUE);

        $this->db_ora->select("*");
        $this->db_ora->from("USMAN.MIS_USERS");
        $this->db_ora->where("email", $email);
        $query = $this->db_ora->get();
        $user = $query->row();
       
        if (!empty($user)) {
            return $query->result();
        } else {
            return FALSE;
        }
    }
	
	public function trac_in($urel)	{
        date_default_timezone_set('Asia/Jakarta');
		$this->db_ora = $this->load->database('misdb', TRUE);
		$tgl=date('Y-m-d');
		$jam=date('H:i:s');
		$ip = $this->input->ip_address();
		$ser= explode('@',$this->session->userdata('email'));
		$data = "INSERT INTO USMAN.SIAP_TRACUSER (TANGGAL,JAM,IDUSER,URL) VALUES ('$tgl','$jam','$ser[0]','$urel')";
		return $this->db_ora->query($data);
	}

    public function last_login() {
        date_default_timezone_set('Asia/Jakarta');
        $this->db_ora = $this->load->database('misdb', TRUE);
        $tgl=date('Y-m-d H:i:s');
        $email= $this->session->userdata('email');

        $data = "UPDATE USMAN.SIAP_USERS SET LAST_LOGIN = '$tgl' where email = '$email' ";
        return $this->db_ora->query($data);
    }

    public function cek_menu($idmenu)
    {
        $this->db_ora = $this->load->database('misdb', TRUE);
		// error_reporting(0);
        $divisi = strtoupper($this->session->userdata("divisi"));
        $user = explode('@',$this->session->userdata('email'));
        $user = $user[0];
        $data = "SELECT A.*, B.URL,B.IS_ACTIVE  FROM USMAN.SIAP_USER_MENU A 
        LEFT JOIN USMAN.SIAP_MENU B ON A.MENUID = B.IDMENU 
        WHERE TO_CHAR(MENUID) = '$idmenu' AND A.USERID = '$user' AND A.GROUPID = '$divisi' ";
        // echo $data;
        return $this->db_ora->query($data);
        // echo $get;
        //if( ! $this->db->query($data)){
          //echo "error";die();		  
        //}else{
          //return $this->db->query($data);
        //}
		// if(!@$this->db->query($data))
		// {
		// 	return FALSE;die();
		// }else{
		// 	return $this->db->query($data);die();
		// }

    }
              function cek_group($group)
    {
        $this->db_ora = $this->load->database('misdb', TRUE);

        $this->db_ora->select("*");
        // $this->db_ora->from("USMAN.SIAP_GROUP_MENU");
        $this->db_ora->from("USMAN.SIAP_GROUP");
        $this->db_ora->where("GROPID", $group);
        $query = $this->db_ora->get();
        $user = $query->row();
       
        if (!empty($user)) {
            return $query->result();
        } else {
            return FALSE;
        }
    }

}