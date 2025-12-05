<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Model_branch extends CI_model
{
    function __construct()
    {
        parent::__construct();
      	 $this->db2 = $this->load->database('db2', TRUE);
    }

    public function getRegion($user_type, $akses_cd, $region)
    {
        if ($user_type == 'KP') {
            $where = " ";
        } else {
            $where = "WHERE REGION_CD = '" . $region . "' ";
        }
        $data = "SELECT * FROM EDW.get_region  " . $where . " ORDER BY CAST(REGION_CD AS INTEGER) asc ";

        return $this->db->query($data);
    }
    public function getarea($getRegion, $akses_cd, $user_type, $area, $cabang)
    {
        if ($getRegion == 'all') {
            if ($user_type == 'KP' || $user_type == 'REGION') {
                $cabang =  " ";
                $area =  " ";
            } else {
                $cabang = "  ";
                $area =  " AND AREABSI = '$area' ";
            }
        } else {
            if ($user_type == 'KP' || $user_type == 'REGION') {
                $cabang =  " ";
                $area =  " AND CABANGBSI = AREABSI";
            } elseif ($user_type == 'AREA') {
                $cabang = "  ";
                $area =  " AND AREABSI = '$area' AND AREABSI = CABANGBSI ";
            } else {
                $cabang = " ";
                $area =  " AND CABANGBSI = '$akses_cd' ";
            }
        }
        $data = "SELECT DISTINCT A.AREABSI AS AREA, AREABSI_DESK AS BRANCH_NM FROM EDW.REF_CABANG_DDM A WHERE A.REGIONBSI_NUMBER = '$getRegion' " . $area . $cabang . " ";
         //echo $data;die();
        return $this->db->query($data);
    }
    public function getCabang($getarea, $akses_cd, $user_type, $area, $cabang)
    {
        $region = $_GET['region_cd'];
        if ($getarea == 'all') {
            if ($user_type == 'KP' || $user_type == 'REGION') {
                $cabang =  " REGIONBSI_NUMBER = '$region' ";
                $area =  " ";
            } else {
                $cabang = "  ";
                $area =  " AREABSI = '$area' ";
            }
        } else {
            if ($user_type == 'KP' || $user_type == 'REGION') {
                $cabang =  " ";
                $area =  " AREABSI = '$getarea' ";
            } elseif ($user_type == 'AREA') {
                $cabang = "";
                $area =  "AREABSI = '$area' ";
            } else {
                $cabang = " CABANGBSI = '$cabang' ";
                $area =  " AND AREABSI = '$area' ";
            }
        }
        $data = "SELECT CABANGBSI AS BRANCH_CD,CABANGBSI_DESK AS BRANCH_NM FROM EDW.REF_CABANG_DDM WHERE   " . $cabang . $area . " ";
        //var_dump($data); die();
        return $this->db->query($data);
    }

    public function listCabang(){
        $data = "SELECT BRANCH_CD, BRANCH_NM, BRANCH_INDUK, REGION_CD, AREA FROM edw.LOOKUP_BRANCH lb
WHERE lb.branch_cd != 'ID0010001'
ORDER BY BRANCH_CD ASC";
        
        // var_dump($data); die();
        return $this->db->query($data)->result_array();
    }

    public function findCabang($branchcd){

        $data = "SELECT BRANCH_NM FROM edw.LOOKUP_BRANCH a where a.branch_cd = '" . $branchcd . "' ";
        // var_dump($data); die();
        $hasil = $this->db->query($data)->row();
        // print_r($hasil);
        if($hasil){
            return $hasil->BRANCH_NM;
        }
        else{
            return null;
        }
    }
}