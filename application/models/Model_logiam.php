<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Model_logiam extends CI_model
{
	 
	 function __construct()
    {
        parent::__construct();
      	 $this->db2 = $this->load->database('db2', TRUE);
    }
	function list_rekening_blokir($period, $type){

		$button = '<button class="btn btn-primary" id="run" onclick= myFunction(';
		$button2 ='>Running</button>';
		$petik = "'";

		$query = "SELECT
					T.*,
					T.JOB_STATUS_DTL AS RUN
				FROM
					EDW.LOG_IAM T
				WHERE
					START_TIME BETWEEN TO_DATE('$period', 'YYYY-MM-DD') AND TO_DATE('$period', 'YYYY-MM-DD') + 1 ";
				// print_r($this->db->query($query));die();
		return $this->db->query($query);
	}
	function get_list_perintah_blokir(){
		$query = "SELECT * FROM edw.lookup_perintah_blokir;";
		return $this->db->query($query);
	}
}