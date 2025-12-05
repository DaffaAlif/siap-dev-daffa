<?php
class Model_qris extends CI_Model
{

     function __construct()
    {
        parent::__construct();
        $this->db_ora = $this->load->database('misdb', TRUE);
    }

    // function getVar()
    // {
    //        $getVar = "SELECT TO_CHAR(MAX(START_TIME),'YYYY-MM-DD') H_1 , TO_CHAR(MAX(START_TIME) - 1,'YYYY-MM-DD') H_2, to_char(ADD_MONTHS(TRUNC(MAX(START_TIME), 'MM'),0)-1,'YYYY-MM-DD') ABL,
    //     TO_CHAR(add_months(trunc(MAX(START_TIME),'mm'),-1),'YYYY-MM-DD') LM
    //     FROM EDW.LOG_IAM li WHERE JOB_NM
    //     = 'OP_LOAN_01'  AND JOB_STATUS = 'DONE' ";
    //     return $this->db_ora->query($getVar);
    // }
	
	function Qris_acqiss()
    {
        $data = "SELECT * FROM TRX_QRIS_ALL tqa WHERE TRX_DATE >= '2023-07-16' AND JENIS_TRX = 'ACQ & ISSUER' ORDER BY TRX_DATE";
        return $this->db->query($data)->result();
		
    }
	
	function Qris_sum_acqiss()
    {
        $data = "SELECT PERIODE , SUM(JML_TRX) JML_TRX FROM EDW.RESUME_TRX_QRIS_ALL WHERE JENIS_TRX LIKE 'ACQ & ISSUER%'
GROUP BY PERIODE ORDER BY PERIODE";
        return $this->db->query($data)->result();
		
    }
	
	function Qris_sum_issuer()
    {
        $data = "SELECT PERIODE , SUM(JML_TRX) JML_TRX FROM EDW.RESUME_TRX_QRIS_ALL WHERE JENIS_TRX LIKE 'ISSUER ONLY%'
GROUP BY PERIODE ORDER BY PERIODE";
        return $this->db->query($data)->result();
		
    }
	
	function Qris_issuer()
    {
        $data = "SELECT * FROM TRX_QRIS_ALL tqa WHERE TRX_DATE >= '2023-07-16' AND JENIS_TRX = 'ISSUER ONLY' ORDER BY TRX_DATE";
        return $this->db->query($data)->result();
		
    }
	
	function Qris_sum_acq()
    {
        $data = "SELECT PERIODE , SUM(JML_TRX) JML_TRX FROM EDW.RESUME_TRX_QRIS_ALL WHERE JENIS_TRX LIKE 'ACQ ONLY%'
GROUP BY PERIODE ORDER BY PERIODE";
        return $this->db->query($data)->result();
		
    }
	
	function Qris_acq()
    {
        $data = "SELECT * FROM TRX_QRIS_ALL tqa WHERE TRX_DATE >= '2023-07-16' AND JENIS_TRX = 'ACQ ONLY' ORDER BY TRX_DATE";
        return $this->db->query($data)->result();
		
    }
	
	function Qris_sum_jenis()
    {
        $data = "SELECT PERIODE,TRIM(SUBSTR(JENIS_TRX,'1','12')) JENIS_TRX , SUM(JML_TRX) JML_TRX
FROM EDW.RESUME_TRX_QRIS_ALL WHERE PERIODE = '202308'
GROUP BY PERIODE,TRIM(SUBSTR(JENIS_TRX,'1','12')) ORDER BY PERIODE , TRIM(SUBSTR(JENIS_TRX,'1','12'))";
        return $this->db->query($data)->result();
		
    }
}
