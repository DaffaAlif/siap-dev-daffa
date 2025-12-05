<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Model_dpk extends CI_model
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

    public function list_dpk($period, $cabang, $area, $region, $type)
    {
        if ($cabang != 'all') {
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
        }


        if ($type == 'list') {
            $limit = "AND ROWNUM <= 100";
        } else {
            $limit = " AND ROWNUM <= 100";
        }
        $data = "SELECT A.AS_OF_DT AS TANGGAL,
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
        WHERE A.AS_OF_DT = TO_DATE('$period','YYYY-MM-DD') AND A.DIVISI_CD <> '-1' " . $ro . "  " . $where . "  " . $limit . "  ";

        return $this->db_ora->query($data);
    }
}
