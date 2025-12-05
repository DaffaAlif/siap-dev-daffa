<?php
class M_welcome extends CI_Model {

	function __construct(){
        parent::__construct();
		$this->data31=$this->load->database('ociusman',TRUE);
    }
	
	function cek_where($data){		
		$data = "SELECT * FROM USMAN.SIAP_USER WHERE IDUSER='$data'";
		return $this->data31->query($data);
	}	

	function row_where01($data){
		$data = "SELECT IDUSER,IDPASS,NAMA,OUTLET,IDGROP,FOTO,SUBRAN,IDLYER,BRANCH_CODE,SUB_CODE,BRANCH_NAME,SUB_BRANCH_NAME FROM USMAN.SIAP_USER LEFT JOIN USMAN.SIAP_BRANCH on OUTLET=BRANCH_CODE WHERE IDUSER='$data'";
		return $this->data31->query($data)->row();
	}	
	
	public function get_list_menu(){
		$user_name 	= $this->session->userdata('memberid');
		$id_group 	= $this->session->userdata('cdgrop');		
		$data = "SELECT A.*, B.* FROM (SELECT * FROM USMAN.SIAP_MENU ) A
			LEFT JOIN (SELECT IDPARENT AS PARENT,COUNT(*) AS COUNT_CHILD FROM USMAN.SIAP_MENU GROUP BY IDPARENT) B ON A.IDMENU=B.PARENT";
		if($id_group!='IDG'){
			$data .= " INNER JOIN USMAN.SIAP_GROUP_MENU ON USMAN.SIAP_GROUP_MENU.MENUID = A.IDMENU
			INNER JOIN USMAN.SIAP_USER ON USMAN.SIAP_GROUP_MENU.GROUPID = USMAN.SIAP_USER.IDGROP
			WHERE USMAN.SIAP_USER.IDUSER ='".$user_name."' ";
		}
		$data .= " ORDER BY CAT_1, CAT_2";
		return $this->data31->query($data);
	}

	public function trac_in($url)	{
		$urel='usmansiap:'.$url;
		$tgl=date('Y-m-d');
		$jam=date('H:i:s');
		$ser=$this->session->userdata('memberid');
		$data = "INSERT INTO USMAN.SIAP_TRACUSER (TANGGAL,JAM,IDUSER,URL) VALUES ('$tgl','$jam','$ser','$urel')";
		return $this->data31->query($data);
	}
	
	
	
	
	


}
