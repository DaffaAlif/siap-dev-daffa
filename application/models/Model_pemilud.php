<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Model_pemilud extends CI_model
{

    function __construct()
    {
        parent::__construct();
        //load our second db and put in $db2
        $this->db_ora = $this->load->database('misdb', TRUE);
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

    public function list_pemilud($period, $type)
    {
        $this->db2 = $this->load->database('db2', TRUE);
		/*if ($cabang != 'all') {
            $where = " AND A.SUB_BRANCH_CD = '" . $cabang . "' ";
        } elseif ($area != 'all') {
            $where = " AND A.AREA = '" . $area . "' ";
        } else {
            $where = " ";
        }
        if ($region != 'all') {
            $ro = " AND A.REGION_CD = '" . $region . "' ";
        } else {
            $ro = " ";
        }*/


        if ($type == 'list') {
            $limit = "AND ROWNUM <= 100";
        } else {
            $limit = " ";
        }
        /*$data = "SELECT A.AS_OF_DT AS TANGGAL,
        A.DIVISI_CD,
        A.PRODUCT_CD||':'||B.PRODUCT_DESC PRODUCT ,
        B.JENIS,
        A.SUB_BRANCH_CD ||':'||C.CABANGBSI_DESK CABANG,
        A.AREA ||':'||C.AREABSI_DESK AREA,
        A.REGION_CD ||':'|| C.REGIONBSI_DESK REGION,
        ROUND(A.SALDO) AS SALDO,
        A.JUMLAH_REKENING FROM EDW.OP_DPK_01 A
        LEFT JOIN EDW.D_PRODUCT B ON A.PRODUCT_CD = B.PRODUCT_KEY
        LEFT JOIN EDW.REF_CABANG_DDM C ON A.SUB_BRANCH_CD = C.CABANGBSI 
        WHERE A.AS_OF_DT = TO_DATE('$period','YYYY-MM-DD') AND A.DIVISI_CD <> '-1' " . $ro . "  " . $where . "  " . $limit . "  ";*/
		
		$data = "SELECT to_char(AA.AS_OF_DT, 'DD-MM-YYYY') AS AS_OF_DT,
		AA.NAMA_LENGKAP, AA.PEKERJAAN, AA.TEMPAT_BEKERJA, CAST(AA.NIK AS varchar) AS NIK, AA.TEMPAT_LAHIR, 
		to_char(TO_DATE(AA.TANGGAL_LAHIR, 'DD-MM-YYYY'), 'DD-MM-YYYY') AS TANGGAL_LAHIR, AA.NOMOR_REKENING, AA.NAMA_PJK, AA.MATA_UANG_REKENING,
		DECODE(BB.FREK_KREDIT,NULL,0,BB.FREK_KREDIT) AS FREK_KREDIT,
		DECODE(BB.VOL_KREDIT,NULL,0,BB.VOL_KREDIT) AS VOL_KREDIT,
		DECODE(BB.FREK_DEBIT,NULL,0,BB.FREK_DEBIT) AS FREK_DEBIT,
		DECODE(BB.VOL_DEBIT,NULL,0,BB.VOL_DEBIT) AS VOL_DEBIT,
		AA.SALDO_AKHIR_ORIG
		FROM GOAML.PEMILU_D_REK AA
		LEFT JOIN GOAML.PEMILU_D_REK_MUT BB 
		ON AA.NOMOR_REKENING=BB.NOMOR_REKENING AND to_char(AA.AS_OF_DT,'MM-YYYY')=BB.PERIODE
		WHERE to_char(AA.AS_OF_DT, 'MM-YYYY') = to_char(TO_DATE('$period','YYYY-MM-DD'),'MM-YYYY')" . $limit . " ORDER BY AA.NAMA_LENGKAP;";
        return $this->db2->query($data);
    }
}
