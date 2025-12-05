<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Model_ifois extends CI_model{

	function __construct(){
        parent::__construct();
//        $this->db_ora=$this->load->database('misdb',TRUE);
//		$this->db_db2=$this->load->database('db2',TRUE);
    }
	
    public function cek_data_kap()
    {
        $data = "SELECT to_char(START_TIME-1,'YYYY-MM-DD') AS TGLD,to_char(START_TIME,'YYYY-MM-DD') AS TGLP,JOB_STATUS
				FROM EDW.LOG_IAM WHERE JOB_NM='LOAN_IFOIS'
				AND START_TIME=(SELECT max(START_TIME) FROM EDW.LOG_IAM WHERE JOB_NM='LOAN_IFOIS')";
        return $this->db->query($data);
//        return $this->db_ora->query($data);
    }

    public function cek_data_agunan()
    {
        $data = "SELECT to_char(START_TIME-1,'YYYY-MM-DD') AS TGLD,to_char(START_TIME,'YYYY-MM-DD') AS TGLP,JOB_STATUS
				FROM EDW.LOG_IAM WHERE JOB_NM='COLLATERAL_IFOIS'
				AND START_TIME=(SELECT max(START_TIME) FROM EDW.LOG_IAM WHERE JOB_NM='COLLATERAL_IFOIS')";
        return $this->db->query($data);
//        return $this->db_ora->query($data);
    }

    public function tiga_kap()
    {
        $data = "SELECT ROWNUM,START_TIME,TGLDATA,NAMAFILE FROM ( 
				SELECT START_TIME,to_char(START_TIME-1,'YYYY-MM-DD') AS TGLDATA,
				concat(to_char(START_TIME-1,'YYYY-MM-DD'),'_LOAN_DAILY.zip') AS NAMAFILE
				FROM EDW.LOG_IAM WHERE JOB_NM='LOAN_IFOIS' AND JOB_STATUS='DONE'
				ORDER BY START_TIME DESC ) WHERE ROWNUM<=3";
        return $this->db->query($data);
    }
    public function tiga_agu()
    {
        $data = "SELECT ROWNUM,START_TIME,TGLDATA,NAMAFILE FROM (
				SELECT START_TIME,to_char(START_TIME-1,'YYYY-MM-DD') AS TGLDATA,
				concat(to_char(START_TIME-1,'YYYY-MM-DD'),'_COLL_DAILY.zip') AS NAMAFILE
				FROM EDW.LOG_IAM WHERE JOB_NM='COLLATERAL_IFOIS' AND JOB_STATUS='DONE'
				ORDER BY START_TIME DESC ) WHERE ROWNUM<=3";
        return $this->db->query($data);
    }

//    public function loan_manual()
//    {
//       $data='SELECT * FROM EDW.FOG_LOAN_MANUAL_TES ORDER BY CIF_NO ASC';
//        return $this->db_db2->query($data);
//    }

    public function loan_manual_log()
    {
       $data="SELECT to_char(MAX(START_TIME),'YYYY-MM-DD HH24:MI:SS') AS STARTIME FROM EDW.LOG_IAM WHERE JOB_NM='LOAN_MUANUAL_FOG' AND JOB_STATUS='DONE'";
        return $this->db->query($data);
//        return $this->db_ora->query($data);
    }

}
