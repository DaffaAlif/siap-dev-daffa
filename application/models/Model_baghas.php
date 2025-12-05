<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Model_baghas extends CI_model
{

    public function list_depo($period1,$period2, $norek, $user_type , $branch_cd , $area_cd , $region_cd, $type)
    {        

        if ($user_type == 'CABANG') {
            $where = " AND B.CABANGBSI = '" . $branch_cd . "' ";
        } elseif ($user_type == 'AREA') {
            $where = " AND B.AREABSI = '" . $area_cd . "' ";
        } else {
            $where = " ";
        }
        if ($area_cd == 'REGION') {
            $ro = " AND B.REGIONBSI_NUMBER = '" . $region_cd . "' ";
        } else {
            $ro = " ";
        }
        if ($type == 'list') {
            $limit = "ROWNUM <= 100";
        } else {
            $limit = " ";
        }

        $data = "SELECT
                'x'||PERIOD PERIOD ,
                'x'''||NOMOR_REKENING||'' NOMOR_REKENING,
                PRODUK ,
                SALDO ,
                NISBAH_EQR||'.' NISBAH_EQR,GROSS,
                BAGI_HASIL , PAJAK , ZAKAT , CCY
                FROM EDW.RSD_PYAD_TD A LEFT JOIN EDW.REF_CABANG_DDM B 
                ON A.BRANCH_CD = B.CABANGBSI 
                WHERE PERIOD BETWEEN '$period1' AND '$period2' AND NOMOR_REKENING = '$norek' " . $ro . "  " . $where . " ORDER BY PERIOD DESC " ;

        return $this->db->query($data);
    }
}
