<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Model_monitoringtrr extends CI_model
{

    function __construct()
    {
        parent::__construct();
        //load our second db and put in $db2
        $this->db_ora = $this->load->database('misdb', TRUE);
		$this->db2 = $this->load->database('db2', TRUE);
    }

      function cek_rk($norek,$cabang,$user_type)
    {
        $this->db2 = $this->load->database('db2', TRUE);
        if($user_type == '99' || $user_type == '98' ){
            $cabang = '';
        }else{
            $cabang = " AND E.BRANCH_CD = '".$cabang."' ";
        }
        $data = "SELECT * FROM (
            SELECT 
            A.CIF_NO,
            A.ACCOUNT_NO,
            A.BRANCH_CD , 
			A.TGL_BUKA
            FROM EDW.DEPOSITS_ALL A 
            WHERE A.ACCOUNT_NO = '$norek' ) A
        LEFT JOIN EDW.CIF_CONFIDENTIAL B ON A.CIF_NO = B.CIF_NO
        LEFT JOIN EDW.DS_ACCOUNT_SHORT D ON  A.ACCOUNT_NO = D.RECID
        LEFT JOIN EDW.LOOKUP_BRANCH E ON A.BRANCH_CD = E.BRANCH_CD
        WHERE B.CIF_NO IS NULL AND  (D.CONFIDENTIAL IS NULL or D.CONFIDENTIAL = 'N')  ".$cabang." ";
        // echo $data;
        return $this->db2->query($data);
    }
	
	public function get_jenis_trr(){
		$this->db2 = $this->load->database('db2', TRUE);
		$data = "SELECT DISTINCT il.NAMA FROM edw.IA_LATEST il";
		return $this->db2->query($data);
	}

    public function list_trr( $cabang, $area, $region, $jenistrr, $type)
    {
        if ($cabang != 'all') {
            $where = " AND il.BRANCH_CD = '" . $cabang . "' ";
        } elseif ($area != 'all') {
            $where = " AND lb.AREA = '" . $area . "' ";
        } else {
            $where = " ";
        }
		
        if ($region != 'all') {
            $ro = " AND lb.REGION_CD = '" . $region . "' ";
        } else {
            $ro = " ";
        }
		
		if ($jenistrr != 'all'){
			$jenis = " AND il.NAMA = '" . $jenistrr . "' ";
		}
		else{
			$jenis = " ";
		}


        if ($type == 'list') {
            $limit = "AND ROWNUM <= 100";
        } else {
            $limit = " AND ROWNUM <= 100";
        }
        $data = "SELECT 
		TO_CHAR(t.TANGGAL_DATA, 'DD-MM-YYYY') as TANGGAL_DATA,
		t.CABANG ||'; '|| lb.BRANCH_NM ||'; '|| lb.PROVINSI AS Cabang,
		t.REK_IA,
		concat('Rp ', VARCHAR_FORMAT(TO_CHAR(t.SALDO), '9,999,999,999')) AS saldo,
		TO_CHAR(t.TANGGAL_UPDATE_SALDO, 'DD-MM-YYYY') as TANGGAL_UPDATE_SALDO,
		t.USIA_STATUS_SALDO
		FROM edw.SIAP_MONITORING_TRR t
		LEFT JOIN edw.IA_LATEST il ON il.ACCOUNT_NO = t.REK_IA 
		LEFT JOIN edw.LOOKUP_BRANCH lb ON t.CABANG = lb.BRANCH_CD 
		WHERE t.CABANG = lb.BRANCH_CD ". $ro . "  " . $where . "  ". $jenis . "  ";

        return $this->db2->query($data);
    }
}
