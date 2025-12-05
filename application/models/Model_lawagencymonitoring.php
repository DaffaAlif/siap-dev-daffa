<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Model_lawagencymonitoring extends CI_model
{
	 
	 function __construct()
    {
        parent::__construct();
      	 $this->db2 = $this->load->database('db2', TRUE);
    }
	function list_rekening_blokir($period, $type, $perintah){

		if ($perintah != 'all'){
			$where = " AND dala.INST_LOCK = '". $perintah . "' ";
		}
		else {
			$where = " ";
		}

		$query = "SELECT DISTINCT
				cl.FULL_NAME AS customer_name,
				'x' || cl.CIF_NO AS cif_no,
				'x' || d.account_no AS Account_No,
				CASE
					WHEN das.POSTING_RESTRICT IS NOT NULL THEN 'Blokir Rekening'
					ELSE 'Blokir Saldo'
				END AS block_type,
				to_char(to_date(dala.from_date, 'YYYY-MM-DD'), 'DD-MM-YYYY') AS block_date,
				to_char(to_date(dala.from_date, 'YYYY-MM-DD'), 'DD-MM-YYYY') AS start_block_date,
				to_char(to_date(dala.to_date, 'YYYY-MM-DD'),'DD-MM-YYYY') AS final_block_date,
				lb.branch_nm AS branch_name,
				lb.PROVINSI AS area_name,
				lr.region_nm AS region_name,
				lpb.INST_NM AS perintah_pemblokiran,
				dala.remark AS remark,
				dala.description	
			FROM edw.DS_AC_LOCKED_AMT dala
			FULL OUTER JOIN edw.DS_ACCOUNT_SHORT das ON das.RECID = dala.ACCOUNT 
			LEFT JOIN edw.DEPOSITS d ON d.ACCOUNT_NO = dala.ACCOUNT 
			LEFT JOIN edw.CUSTOMER_LATEST cl ON d.CIF_NO  = cl.CIF_NO
			LEFT JOIN edw.LOOKUP_BRANCH lb ON lb.BRANCH_CD = dala.CO_CODE
			LEFT JOIN edw.LOOKUP_REGION lr ON lr.REGION_CD = lb.REGION_CD 
			LEFT JOIN edw.LOOKUP_PERINTAH_BLOKIR lpb ON dala.INST_LOCK = lpb.INST_LOCK
		WHERE dala.INST_LOCK IS NOT NULL AND to_date(dala.from_date, 'YYYY-MM-DD') >= '2023-05-01' AND to_date(dala.from_date, 'YYYY-MM-DD') < '$period'". $where ." ";
		return $this->db2->query($query);
	}
	function get_list_perintah_blokir(){
		$query = "SELECT * FROM edw.lookup_perintah_blokir;";
		return $this->db2->query($query);
	}
}