<?php
class M_sintak extends CI_Model {

	function __construct(){
        parent::__construct();
		$this->data31=$this->load->database('ociusman',TRUE);
    }

	function data_user($query1){		
		$data = "SELECT * FROM USMAN.SIAP_USER
				LEFT JOIN USMAN.SIAP_BRANCH ON BRANCH_CODE=OUTLET $query1 ORDER BY OUTLET,NAMA ASC";
		return $this->data31->query($data);
	}	
	function data_usman($query1){
		if($query1 == 0){$query1 == "('0','')";}else{$query1 == "1";}		
		$data = "SELECT 
a.ID ,
a.NAME ,
a.EMAIL ,
CASE WHEN a.IS_ACTIVE = 1 THEN 'AKTIF' ELSE 'TIDAK AKTIF' END STATUS,
A.USER_TYPE AS PENEMPATAN,
CASE 
	WHEN A.USER_TYPE = 'KP' THEN  A.DIVISI 
	WHEN A.USER_TYPE = 'CABANG' THEN A.BRANCH_CD ||' : '|| COALESCE(B.CABANGBSI_DESK,C.BRANCH_NM ) 
	WHEN A.USER_TYPE = 'AREA' THEN COALESCE(B.AREABSI,C.AREA ) ||' : '|| COALESCE(B.AREABSI_DESK,C.BRANCH_NM  ) 
	WHEN A.USER_TYPE = 'REGION' THEN COALESCE(B.REGIONBSI,D.REGION_CD)  ||' : '|| COALESCE(B.REGIONBSI_DESK,D.REGION_NM)  
END LOKASI,
START_DT AS MULAI
FROM USMAN.SIAP_USERS a 
LEFT JOIN EDW.REF_CABANG_DDM B ON A.BRANCH_CD = B.CABANGBSI
LEFT JOIN EDW.LOOKUP_BRANCH C ON C.BRANCH_CD = A.BRANCH_CD 
LEFT JOIN EDW.LOOKUP_REGION D ON D.T24_REGION_CD = A.BRANCH_CD
WHERE IS_ACTIVE = '$query1'
ORDER BY A.ID ASC ";
		return $this->data31->query($data);
	}	
	function sel_distin($query){		
		$data = "SELECT BRANCH_CODE,SUB_CODE AS SUB,SUB_BRANCH_NAME as BRANCH_NAME FROM USMAN.SIAP_BRANCH $query WHERE BRANCH_CODE NOT IN ('ID0010001') ORDER BY BRANCH_CODE ASC";
		return $this->data31->query($data);
	}
	function getRO($query){		
		$data = "SELECT * FROM EDW.LOOKUP_REGION WHERE REGION_CD NOT IN ('99','98')  ORDER BY REGION_CD ASC";
		return $this->data31->query($data);
	}	
	function getAREA($query){		
		$data = "SELECT DISTINCT  A.AREABSI AREA ,A.AREABSI_DESK BRANCH_NM  FROM EDW.REF_CABANG_DDM A 
		WHERE AREABSI <> 'ID0010001' ORDER BY AREABSI ";
		return $this->data31->query($data);
	}	
	function getKP($query){		
		$data = "SELECT *  FROM EDW.LOOKUP_BRANCH A WHERE A.BRANCH_CD = 'ID0010001' ";
		return $this->data31->query($data);
	}	
	
	function sel_all_order($tabel,$order){		
		$data = "SELECT * FROM $tabel ORDER BY $order ASC";
		return $this->data31->query($data);
	}	
	function sel_1_kolom($tabel,$kolom,$data){		
		$data = "SELECT * FROM $tabel WHERE $kolom='$data'";
		return $this->data31->query($data);
	}
	function sel_2_kolom($kolom,$data){		
		$data = "SELECT a.* , a.START_DT as MULAI,a.END_DT as EXP FROM USMAN.SIAP_USERS a WHERE $kolom='$data'";
		return $this->data31->query($data);
	}	
	function sel_data_menu(){		
		$data = "SELECT A.*, B.* FROM (SELECT * FROM USMAN.SIAP_MENU ) A
				LEFT JOIN (SELECT IDPARENT AS PARENT,COUNT(*) AS COUNT_CHILD FROM USMAN.SIAP_MENU GROUP BY IDPARENT) B ON A.IDMENU=B.PARENT
				ORDER BY CAT_1, CAT_2 ASC";
		return $this->data31->query($data);
	}
	function cek_email($email){
		$email = $email.'@bankbsi.co.id';		
		$data = "SELECT * FROM USMAN.SIAP_USERS A WHERE A.EMAIL = '$email' ";
		return $this->data31->query($data);
	}	
	function sel_group_menu($group){		
		$data = "SELECT A.*,B.MENUID,B.GROUPID
				FROM USMAN.SIAP_MENU A
				LEFT JOIN USMAN.SIAP_GROUP_MENU B ON A.IDMENU=B.MENUID and B.GROUPID='$group'
				ORDER BY A.CAT_1, A.CAT_2 ASC";
		return $this->data31->query($data);
	}	

function sel_group_usman($user,$group){		
		$data = "SELECT A.*,B.MENUID AS MENUID, CASE WHEN B.GROUPID IS NULL THEN '0' ELSE '1' END ket FROM USMAN.SIAP_MENU A 
LEFT JOIN USMAN.SIAP_USER_MENU  B ON A.IDMENU  = B.MENUID  AND B.USERID  = '$user' AND B.GROUPID = '$group'
LEFT JOIN USMAN.SIAP_GROUP_MENU c ON A.IDMENU  = c.MENUID  AND B.GROUPID = C.GROUPID 
ORDER BY A.CAT_1, A.CAT_2 ASC ";
		return $this->data31->query($data);
	}	

//Insert-Ajax------- Gak bisa insert date
   public function add_data_ora($tabel,$data){
       $this->data31->insert($tabel, $data);
       return TRUE;
    }
    function delete_user_menu($user,$group){		
		$data = "DELETE FROM USMAN.SIAP_USER_MENU WHERE MENUID IN (
        SELECT  C.IDMENU  FROM USMAN.SIAP_USER_MENU  A 
        LEFT JOIN USMAN.SIAP_MENU  b ON a.MENUID = b.IDMENU 
        INNER JOIN USMAN.SIAP_MENU C ON C.IDMENU = B.IDPARENT 
        WHERE USERID = '$user' AND GROUPID = '$group'
        ) AND GROUPID = '$group' AND USERID = '$user' ";
		// var_dump($data);die();
		return $this->data31->query($data);
	}
	function delete_user_menu_grup($table,$group){		
		$data = "DELETE FROM ".$table." WHERE MENUID IN (
        SELECT  C.IDMENU  FROM ".$table."  A 
        LEFT JOIN USMAN.SIAP_MENU  b ON a.MENUID = b.IDMENU 
        INNER JOIN USMAN.SIAP_MENU C ON C.IDMENU = B.IDPARENT 
        WHERE GROUPID = '$group'
        ) AND GROUPID = '$group'  ";
		// var_dump($data);die();
		return $this->data31->query($data);
	}	
	function add_user_menu($user,$group){		
		$data = "INSERT INTO USMAN.SIAP_USER_MENU (GROUPID,MENUID,USERID)
         SELECT DISTINCT  GROUPID,C.IDMENU ,USERID  FROM USMAN.SIAP_USER_MENU  A 
        LEFT JOIN USMAN.SIAP_MENU  b ON a.MENUID = b.IDMENU 
        INNER JOIN USMAN.SIAP_MENU C ON C.IDMENU = B.IDPARENT 
        WHERE USERID = '$user' AND GROUPID = '$group' ";
		return $this->data31->query($data);
	}	
	function add_user_menu_grup($table,$group,$field){		
		$data = "INSERT INTO ".$table." (GROUPID,MENUID ".$field.")
         SELECT DISTINCT  GROUPID,C.IDMENU ".$field."  FROM ".$table."  A 
        LEFT JOIN USMAN.SIAP_MENU  b ON a.MENUID = b.IDMENU 
        INNER JOIN USMAN.SIAP_MENU C ON C.IDMENU = B.IDPARENT 
        WHERE GROUPID = '$group' ";
		// var_dump($data);die();
		return $this->data31->query($data);
	}	
//Update-----------
	public function upd_row_arr($content,$where,$data){
		// echo $data['NAME'];die();
		// $this->data31->where($where);
		$this->data31->update($content,$data,$where);
		return $this->data31->affected_rows();
	}
	// public function upd_row_arr2($content,$where,$data){
	// 	$this->data31->update($content,$data,$where);
	// 	return $this->data31->affected_rows();
	// }

//Delete-----------
	public function delete_data($tabel,$kolom,$data){
		$this->data31->where($kolom, $data);
		$this->data31->delete($tabel);
	}
	public function cek_group($id){
			$data = "SELECT COUNT(*) total FROM USMAN.SIAP_USER_MENU WHERE GROUPID = '$id' ";
			return $this->data31->query($data);
	}
	public function update_data2($data){
		$data = "DELETE FROM USMAN.SIAP_USER_MENU WHERE MENUID IN (
			SELECT A.MENUID  FROM USMAN.SIAP_USER_MENU A
			LEFT JOIN USMAN.SIAP_GROUP_MENU B ON A.GROUPID = B.GROUPID AND A.MENUID = B.MENUID 
			WHERE B.MENUID IS NULL AND A.GROUPID = '$data' ) AND GROUPID = '$data' ";
		return $this->data31->query($data);
		// $this->data31->where_in($kolom, $data);
		// $this->data31->update($tabel);
	}

		public function add_data_menu_user($data1,$kolom){
			$data = "INSERT INTO USMAN.SIAP_USER_MENU (GROUPID,MENUID,USERID)
			SELECT DISTINCT '$kolom' AS KET,$data1,A.USERID  FROM USMAN.SIAP_USER_MENU A
			LEFT JOIN (
				SELECT DISTINCT B.USERID  FROM USMAN.SIAP_GROUP_MENU A
				LEFT JOIN USMAN.SIAP_USER_MENU B ON B.GROUPID = '$kolom' AND A.MENUID = B.MENUID 
				WHERE  B.MENUID  IN ($data1) ) B ON B.USERID = A.USERID 
			WHERE B.USERID IS NULL ";
		return $this->data31->query($data);
	}

	public function clean_user_grup($kolom){
			$data = "DELETE  FROM USMAN.SIAP_USER_MENU A WHERE GROUPID = '$kolom' AND USERID NOT IN (
        SELECT b.username FROM USMAN.SIAP_USERS A 
        LEFT JOIN ( SELECT DISTINCT  USERID||'@bankbsi.co.id' userid,userid AS username FROM USMAN.SIAP_USER_MENU A 
        ) B ON A.EMAIL = b.userid
        WHERE a.DIVISI = '$kolom' ) ";
		return $this->data31->query($data);
	}


	public function testget(){
		$data = "SELECT MAX(ID)+1 as max FROM USMAN.SIAP_USERS ";
		return $this->data31->query($data);

	}








}
