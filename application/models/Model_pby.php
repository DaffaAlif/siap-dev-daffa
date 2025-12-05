<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Model_pby extends CI_model {

    function __construct()
    {
        parent::__construct();
        //load our second db and put in $db2
        $this->db = $this->load->database('misdb', TRUE);
    }

       public function list_loan($period,$cabang,$area,$region,$type)
    {


            if ($cabang != 'all') {
                $where = " AND a.SUB_BRANCH_CD = '" . $cabang . "' ";
            } elseif ($area != 'all') {
                $where = " AND a.AREA = '" . $area . "' ";
            }else {
                $where = " ";
            }
            if ($region != 'all'){
                $ro = " AND a.REGION_CD = '" . $region . "' ";
            }else{
                $ro = " ";
            }

            if ($type == 'list') {
                $limit = "AND ROWNUM <= 100";
            }else{
                $limit = " ";
            }
            $data = "SELECT AS_OF_DT AS TANGGAL ,LOB AS UNIT ,AKAD ,PF_NPF ,
SUBSTR(KOLEKTIBILITAS,'1','1')||':'||EDW.F_GET_KOLEKT_NM(SUBSTR(KOLEKTIBILITAS,'1','1')) KOLEKTIBILITAS ,
SUBSTR(KOLEKT_CIF,'1','1')||':'||EDW.F_GET_KOLEKT_NM(SUBSTR(KOLEKTIBILITAS,'1','1')) KOLEKT_CIF ,
CASE WHEN LOAN_TYPE IS NOT NULL THEN LOAN_TYPE ||':'||EDW.F_GET_PRODUCT_NM(LOAN_TYPE) ELSE LOAN_TYPE END LOAN_TYPE,
SUB_BRANCH_CD ||':'||b.CABANGBSI_DESK CAPEM ,
AREA ||':'||b.AREABSI_DESK AREA , 
REGION_CD ||':'||b.REGIONBSI_DESK REGIONAL, SISA_POKOK ,SISA_MARGIN ,
JUMLAH_REKENING AS REKENING_AKTIF ,JUMLAH_NASABAH AS NASABAH_AKTIF 
from edw.OP_LOAN_01 a 
LEFT JOIN EDW.REF_CABANG_DDM b 
on a.SUB_BRANCH_CD = b.CABANGBSI WHERE a.AS_OF_DT = TO_DATE('$period','YYYY-MM-DD') AND PF_NPF <> '-1' ".$ro." ".$where."  ".$limit."  ";
           

           return $this->db->query($data);

		   //var_dump($data);
    }

      public function updown_kol($period,$cabang,$area,$region,$type)
    {
        if ($cabang != 'all') {
                $where = " AND a.BRANCH_CD = '" . $cabang . "' ";
            } elseif ($area != 'all') {
                $where = " AND b.AREABSI = '" . $area . "' ";
            }else {
                $where = " ";
            }
            if ($region != 'all'){
                $ro = " AND b.REGIONBSI_NUMBER = '" . $region . "' ";
            }else{
                $ro = " ";
            }

            if ($type == 'list') {
                $limit = "AND ROWNUM <= 100";
            }else{
                $limit = " ";
            }

            $data = "SELECT TO_CHAR(AS_OF_DT,'YYYY-MM-DD') AS TANGGAL,
BRANCH_CD ||':'||b.CABANGBSI_DESK CAPEM ,
b.AREABSI ||':'||b.AREABSI_DESK AREA , 
b.REGIONBSI_NUMBER ||':'||b.REGIONBSI_DESK REGIONAL ,
DIVISI,KOL_FROM , KOL_TO ,SUM(SISA_POKOK_FROM) SISA_POKOK_FROM,SUM(SISA_POKOK_TO) SISA_POKOK_TO,SUM(JUMLAH_REK) JUMLAH_REK 
FROM EDW.OP_UPDOWN_KOL A LEFT JOIN EDW.REF_CABANG_DDM B  
ON A.BRANCH_CD = B.CABANGBSI 
WHERE AS_OF_DT = TO_DATE('$period','YYYY-MM-DD') AND DIVISI !='-1' ".$ro." ".$where."  ".$limit."  
GROUP BY AS_OF_DT,DIVISI,BRANCH_CD,AREABSI,AREABSI_DESK,REGIONBSI_NUMBER,REGIONBSI_DESK,B.CABANGBSI_DESK,KOL_FROM , KOL_TO
";
            // var_dump($data); die();
            return $this->db->query($data);


    }

    public function dtl_perub_kol_cif($period,$cabang,$area,$region,$type)
    {
        if ($cabang != 'all') {
                $where = " AND a.BRANCH_CD = '" . $cabang . "' ";
            } elseif ($area != 'all') {
                $where = " AND b.AREABSI = '" . $area . "' ";
            }else {
                $where = " ";
            }
            if ($region != 'all'){
                $ro = " AND b.REGIONBSI_NUMBER = '" . $region . "' ";
            }else{
                $ro = " ";
            }

            if ($type == 'list') {
                $limit = "AND ROWNUM <= 100";
            }else{
                $limit = " ";
            }

            $data = "SELECT
TO_CHAR(AS_OF_DT,'YYYY-MM-DD') AS TANGGAL,
BRANCH_CD ||':'||b.CABANGBSI_DESK CAPEM ,
b.AREABSI ||':'||b.AREABSI_DESK AREA , 
b.REGIONBSI_NUMBER ||':'||b.REGIONBSI_DESK REGIONAL ,
DIVISI_CD , ECOSECTOR_DESC ,CIF_NO , FULLNAME , KOL_EOM , KOL_LATEST ,
POKOK_AWAL , SISA_POKOK , TUNGGAKAN_POKOK , TUNGGAKAN_MARGIN 
FROM EDW.OP_CIF_KOL_DETAIL A LEFT JOIN EDW.REF_CABANG_DDM B  
ON A.BRANCH_CD = B.CABANGBSI 
WHERE AS_OF_DT = TO_DATE('$period','YYYY-MM-DD') AND DIVISI_CD !='-1' ".$ro." ".$where."  ".$limit."  ";
            // var_dump($data); die();
            return $this->db->query($data);


    }

    public function dtl_perub_kol_acct($period,$cabang,$area,$region,$type)
    {
        if ($cabang != 'all') {
                $where = " AND a.BRANCH_CD = '" . $cabang . "' ";
            } elseif ($area != 'all') {
                $where = " AND b.AREABSI = '" . $area . "' ";
            }else {
                $where = " ";
            }
            if ($region != 'all'){
                $ro = " AND b.REGIONBSI_NUMBER = '" . $region . "' ";
            }else{
                $ro = " ";
            }

            if ($type == 'list') {
                $limit = "AND ROWNUM <= 100";
            }else{
                $limit = " ";
            }

            $data = "SELECT
TO_CHAR(AS_OF_DT,'YYYY-MM-DD') AS TANGGAL,
BRANCH_CD ||':'||b.CABANGBSI_DESK CAPEM ,
b.AREABSI ||':'||b.AREABSI_DESK AREA , 
b.REGIONBSI_NUMBER ||':'||b.REGIONBSI_DESK REGIONAL , LOAN_NO , LOAN_TYPE , CIF_NO ,FULLNAME,
DIVISI_CD ,ECO_SECTOR , ECOSEC_DESC , KOL_EOM , KOL_LATEST ,
POKOK_AWAL , MARGIN_AWAL , SISA_POKOK , SISA_MARGIN ,TUNGGAKAN_POKOK , TUNGGAKAN_MARGIN 
FROM EDW.OP_KOL_DETAIL A LEFT JOIN EDW.REF_CABANG_DDM B  
ON A.BRANCH_CD = B.CABANGBSI 
WHERE AS_OF_DT = TO_DATE('$period','YYYY-MM-DD') AND DIVISI_CD !='-1' ".$ro." ".$where."  ".$limit."  ";
            // var_dump($data); die();
            return $this->db->query($data);


    }

}
