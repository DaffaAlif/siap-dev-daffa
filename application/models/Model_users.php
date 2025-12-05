<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Model_users extends CI_model {
       public function user_panel()
    {
            $data = "SELECT id,userid, case when status = '0' then 'Admin' else 'Approval' end status FROM tb_login ";
           return $this->db->query($data);

    }
    public function branch($cabang)
    {
        $data = "SELECT * FROM lookup_branch where branch_cd = '$cabang' ";
        return $this->db->query($data);
    }
    public function kewenangan($userid)
    {
        $data = "SELECT group_id FROM groups where userid = '$userid' group by group_id";
        return $this->db->query($data);
    }
    public function report($level,$awal)
    {
        $db2 = $this->load->database('db_usman', TRUE);
        $data = "SELECT * FROM db_usman.OP_USER_4CISO WHERE AS_OF_DT = '$awal' AND SRC = upper('$level') LIMIT 1000";
        //$data = "SELECT * FROM groups";
        return $this->db->query($data);
    }
    public function get_list_menu(){
        $this->db_ora = $this->load->database('misdb', TRUE);
        $email = $this->session->userdata("email");
        $divisi = strtoupper($this->session->userdata("divisi"));
        $userid = explode('@', $email); 
        $userid = $userid[0];

        // $user_name  = $this->session->userdata('memberid');
        // $id_group   = $this->session->userdata('cdgrop');       
        $data = "SELECT  a.USERID,a.GROUPID  , b.* FROM USMAN.SIAP_USER_MENU A 
        LEFT JOIN (
            SELECT  A.*, B.* FROM (SELECT * FROM USMAN.SIAP_MENU ) A
            LEFT JOIN (SELECT IDPARENT AS PARENT,COUNT(*) AS COUNT_CHILD FROM USMAN.SIAP_MENU GROUP BY IDPARENT) B ON A.IDMENU=B.PARENT
        ) B ON A.MENUID = B.IDMENU
        WHERE A.USERID = '$userid' AND a.GROUPID ='$divisi' AND B.IDMENU IS NOT NULL ORDER BY CAT_1, CAT_2 ASC   ";
        // if($id_group!='IDG'){
        //     $data .= " INNER JOIN USMAN.APP_GROUP_MENU ON USMAN.APP_GROUP_MENU.MENUID = A.IDMENU
        //     INNER JOIN USMAN.APP_USER ON USMAN.APP_GROUP_MENU.GROUPID = USMAN.APP_USER.IDGROP
        //     WHERE USMAN.APP_USER.IDUSER ='".$user_name."' ";
        // }
        // $data .= " ORDER BY CAT_1, CAT_2";
        return $this->db_ora->query($data);
    }

    
        public function user_management($level)
    {
            $select = "
            SELECT 
            A.*, DATE_FORMAT(A.date_create,'%Y-%m-%d') tgl_buka ,b.time,
            CASE WHEN b.`Status` is null
            THEN 'Offline'
            ELSE 'online'
            END `status`,
            CASE WHEN (A.is_active is null or A.is_active != '1') 
            THEN 'Tidak Aktif'
            ELSE 'Aktif'
            END `status_userid`,
            CASE WHEN (A.is_active = '2')  THEN 'Proses Approval' 
            ELSE c.approval END `approval`
            FROM user A
            LEFT JOIN active_log b on A.userid = b.userid
            LEFT JOIN approval c on A.userid = c.userid";
            if ($level == 2) {
                $qwhere = " WHERE A.userid is not null";
            }else{
                $qwhere = " WHERE  A.is_active =".$level;
            }
            $qorder =" order by c.userid asc";
            $data = $select.$qwhere.$qorder;

           return $this->db->query($data);

    }
	 
}
