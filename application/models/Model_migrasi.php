<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Model_migrasi extends CI_model
{
    function __construct()
    {
        parent::__construct();
      	 $this->db2 = $this->load->database('db2', TRUE);
    }

    public function findCabang($branchcd){

        $data = "SELECT BRANCH_NM, BRANCH_NM, BRANCH_INDUK, REGION_CD, AREA FROM edw.LOOKUP_BRANCH a where a.branch_cd = '" . $branchcd . "' ";
        // var_dump($data); die();
        $hasil = $this->db->query($data)->row();
        // print_r($hasil);
        return $hasil;
    }

    public function insertSiap($name, $email, $cabang){
        $data = "INSERT INTO usman.SIAP_USERS (ID, NAME, EMAIL, IMAGE, PASSWORD, ROLE_ID, IS_ACTIVE, DATE_CREATED, DIVISI, BRANCH_CD, ROLE, INPUTTER, START_DT, USER_TYPE, END_DT, LAST_LOGIN)
VALUES ('343', '".$name."','".$email."', 'default.jpg',NULL,2,1,TO_CHAR(SYSDATE, 'YYYY-MM-DD HH24:MI:SS'), 'CABANG','".$cabang."',NULL, NULL, TO_CHAR(SYSDATE, 'YYYY-MM-DD'), 'CABANG', TO_CHAR(SYSDATE+365, 'YYYY-MM-DD'), NULL)";
        return $this->db->query($data);
    }

    public function getListMenu(){
        $data = "SELECT * FROM usman.SIAP_GROUP_MENU sgm WHERE sgm.GROUPID = 'CABANG'";
        return $this->db->query($data)->result_array();
    }

    public function insertUserMenu($email, $menuid){
        $data = "INSERT INTO USMAN.SIAP_USER_MENU (MENUID, GROUPID, USERID)
        VALUES ('". $menuid ."', 'CABANG','". $email."')";

        return $this->db->query($data);
    }

    public function checkMenuUser($userid){
        $data = "SELECT * FROM usman.siap_user_menu A WHERE a.USERID = '$userid'";
        return $this->db->query($data)->result_array();
    }

    public function deleteMenu($userid){
        $data = "DELETE FROM USMAN.SIAP_USER_MENU A WHERE A.USERID = '$userid'";
        return $this->db->query($data);
    }


}