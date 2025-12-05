<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Model_uploadpagu extends CI_model
{

    function __construct()
    {
        parent::__construct();
        
        //load our second db and put in $db2
        $this->db_ora = $this->load->database('misdb', TRUE);
        
		$this->db2 = $this->load->database('db2', TRUE);
        die('test');
    }

    function cek_region($cabang){
        $cekregion = "SELECT a.REGION_CD FROM edw.LOOKUP_BRANCH a 
        WHERE a.BRANCH_CD = '$cabang' FETCH FIRST 1 ROW ONLY";

        $region = $this->db2->query($cekregion)->result();
        return $region;

    }

    function cek_data_upload($cabang, $ccy){
        $cekdata = "SELECT count(a.ID_CABANG) as counter FROM edw.UPLOAD_PAGUKAS a
        WHERE a.ID_CABANG = '$cabang' and a.ccy = '$ccy'";

        $resdata = $this->db2->query($cekdata)->result();
        if(count($resdata) == 0 ){
            $booldatafin = 0;
        }
        else{
            $booldatafin = $resdata[0]->COUNTER;
            $booldatafin = $booldatafin;
        }

        return $booldatafin;
    }

    function insert_data($tgl, $cabang, $region, $limit, $ccy, $uploader, $date, $isidata){

        $cektgl = "SELECT TO_CHAR(a.tgl_surat, 'YYYY-MM-DD') as tgl_surat FROM EDW.UPLOAD_PAGUKAS a
        WHERE a.tgl_surat = '$tgl'";
        $fincektgl = $this->db2->query($cektgl)->result();
        if(count($fincektgl) == 0 ){
            $tgl_db = '';
        }
        else{
            $tgl_db = $fincektgl[0]->TGL_SURAT;
        }
        if($isidata != 0 && $tgl == $tgl_db){
            $query = "UPDATE EDW.UPLOAD_PAGUKAS
            SET tgl_surat = '$tgl', limit_pagu = '$limit', uploaded_by = '$uploader', approve = 0, approve_by = '', uploaded_at = '$date'
            WHERE id_cabang = '$cabang' and ccy = '$ccy' and tgl_surat = '$tgl'";

            $res = $this->db2->query($query);

            if($res){
                return TRUE;
            }else{
                return FALSE;
            }
        }
        elseif($ccy == 'IDR' || $ccy == 'VLS'){
            $query = "
            INSERT INTO EDW.UPLOAD_PAGUKAS
            (ID, TGL_SURAT, ID_CABANG, ID_REGION, LIMIT_PAGU, CCY, UPLOADED_BY, APPROVE, APPROVE_BY, UPLOADED_AT)
            VALUES
            (edw.seq_id.nextval,'".htmlspecialchars($tgl)."','".htmlspecialchars($cabang)."','".htmlspecialchars($region)."',".htmlspecialchars($limit).",'".htmlspecialchars($ccy)."','".htmlspecialchars($uploader)."',0,'','".htmlspecialchars($date)."');"; 
            $res = $this->db2->query($query);

            if($res){
                return TRUE;
            }else{
                return FALSE;
            }
        }
        elseif($ccy != 'IDR' || $ccy != 'VLS'){
            echo '<script language="javascript">';
			echo 'alert("Format CCY salah!");history.back();';  //not showing an alert box.
			echo '</script>';
        }
        
    }

    function get_data_pagu(){
        $this->db2 = $this->load->database('db2', TRUE);
        $query = "SELECT 
        a.id as id_pagu,
        to_char(a.TGL_SURAT, 'YYYY-MM-DD') AS tanggal_surat,
        a.id_cabang,
        a.id_region,
        concat(' ', VARCHAR_FORMAT(TO_CHAR(a.limit_pagu), '999,999,999,999,999')) AS limit_pagu,
        a.ccy,
        a.uploaded_by,
        a.approve,
        a.approve_by,
        to_char(a.UPLOADED_AT, 'YYYY-MM-DD') AS tanggal_upload
        FROM edw.UPLOAD_PAGUKAS a";
        return $this->db2->query($query)->result();
    }

    function update_data_pagu($table, $data, $where, $user, $cabang, $ccy, $tgl_surat, $limit, $upload_by, $tgl_upload, $region){
        
        $values = $data['approve'];
        $id = $where['id'];
        $verif = $user['user'];
        $cabang = $cabang['branch_cd'];
        $region = $region['region_cd'];
        $ccy = $ccy['ccy'];
        $tgl_surat = $tgl_surat['tgl_surat'];
        $limit = $limit['limit'];
        $upload_by = $upload_by['upload_by'];
        $tgl_upload = $tgl_upload['tgl_upload'];
        $cleanedLimit = str_replace(',', '', $limit);
        $doublelimit = doubleval($cleanedLimit);
        // $todate = date('Y-M-d', strtotime(str_replace('/', '-', $tgl_surat)));
        $todate = date_create(date('Y-M-d', strtotime(str_replace('/', '-', $tgl_surat))));

        $cektgl = "SELECT a.tgl_surat FROM EDW.PAGU_KAS_TARGET a
        WHERE a.branch_cd = '$cabang'";
        
        $fincektgl = $this->db2->query($cektgl)->result();
        if(count($fincektgl) == 0 ){
            $tgl_db = '';
        }
        else{
            $tgl_db = $fincektgl[0]->TGL_SURAT;
            // $tgl_db = date('Y-M-d', strtotime(str_replace('/', '-', $tgl_db)));
            $tgl_db = date_create(date('Y-M-d', strtotime(str_replace('/', '-', $tgl_db))));
        }

        $check = "SELECT * FROM EDW.PAGU_KAS_TARGET a
        WHERE a.branch_cd = '$cabang' and a.ccy = '$ccy'";

        $rescheck = $this->db2->query($check)->result();
     
        $query = "UPDATE $table
        SET approve = $values, approve_by = '$verif'
        WHERE id = $id ";

        $res = $this->db2->query($query);

        if($todate > $tgl_db){
            if($values == 1){
                if($rescheck == null){
                    $insert = "
                    INSERT INTO EDW.PAGU_KAS_TARGET
                    (TGL_SURAT, BRANCH_CD, CCY, PAGU_KAS, UPLOADED_BY, UPLOADED_AT, APPROVE_BY)
                    VALUES
                    ('".htmlspecialchars($tgl_surat)."','".htmlspecialchars($cabang)."','".htmlspecialchars($ccy)."',".htmlspecialchars($doublelimit).",'".htmlspecialchars($upload_by)."','".htmlspecialchars($tgl_upload)."','".htmlspecialchars($verif)."');"; 
                    $res2 = $this->db2->query($insert);
                }
                elseif($rescheck != null){
                    $query2 = "UPDATE EDW.PAGU_KAS_TARGET
                    SET 
                    pagu_kas = $doublelimit, 
                    approve_by = '$verif', 
                    uploaded_by = '$upload_by', 
                    uploaded_at = '$tgl_upload', 
                    tgl_surat = '$tgl_surat'
                    WHERE branch_cd = '$cabang' and ccy = '$ccy'";
        
                    $res2 = $this->db2->query($query2);
                }
            }
        }

        if($res){
            return TRUE;
        }else{
            return FALSE;
        };
    }

    function cek_data_upload_region($region, $ccy){
        $cekdata = "SELECT count(a.id_region) as counter
        FROM edw.UPLOAD_PAGUKAS_REGION a 
        WHERE a.id_region = '$region' AND a.ccy = '$ccy'";

        $resdata = $this->db2->query($cekdata)->result();
        if(count($resdata) == 0 ){
            $booldatafin = 0;
        }
        else{
            $booldatafin = $resdata[0]->COUNTER;
            $booldatafin = $booldatafin;
        }
        return $booldatafin;
    }

    function insert_pagu_region($tgl, $region, $limit, $ccy, $uploader, $date, $isidata){

        $cektgl = "SELECT TO_CHAR(a.tgl_surat, 'YYYY-MM-DD') as tgl_surat 
        FROM EDW.UPLOAD_PAGUKAS_REGION a
        WHERE a.id_region = '$region' and a.ccy = '$ccy'";

        $fincektgl = $this->db2->query($cektgl)->result();
        if(count($fincektgl) == 0 ){
            $tgl_db = '';
        }
        else{
            $tgl_db = $fincektgl[0]->TGL_SURAT;
            // $tgl_db = date('Y-M-d', strtotime(str_replace('/', '-', $tgl_db)));
            $tgl_db = date_create(date('Y-M-d', strtotime(str_replace('/', '-', $tgl_db))));
        }

        // $todate = date('Y-M-d', strtotime(str_replace('/', '-', $tgl)));
        $todate = date_create(date('Y-M-d', strtotime(str_replace('/', '-', $tgl))));

        if($isidata != 0 && ($todate == $tgl_db || $todate > $tgl_db)){
            $query = "UPDATE EDW.UPLOAD_PAGUKAS_REGION
            SET tgl_surat = '$tgl', limit_pagu = '$limit', uploaded_by = '$uploader', uploaded_at = '$date'
            WHERE id_region = '$region' and ccy = '$ccy'";

            $res = $this->db2->query($query);

            if($res){
                return TRUE;
            }else{
                return FALSE;
            }
        }
        elseif($isidata = 0 && $tgl_db == null){
            $query = "
            INSERT INTO EDW.UPLOAD_PAGUKAS_REGION
            (ID, TGL_SURAT, ID_REGION, LIMIT_PAGU, CCY, UPLOADED_BY, UPLOADED_AT)
            VALUES
            (edw.seq_id.nextval,'".htmlspecialchars($tgl)."','".htmlspecialchars($region)."',".htmlspecialchars($limit).",'".htmlspecialchars($ccy)."','".htmlspecialchars($uploader)."','".htmlspecialchars($date)."');"; 
            $res = $this->db2->query($query);

            if($res){
                return TRUE;
            }else{
                return FALSE;
            }
        }
        elseif($ccy != 'IDR' || $ccy != 'VLS'){
            echo '<script language="javascript">';
			echo 'alert("Format CCY salah!");history.back();';  //not showing an alert box.
			echo '</script>';
        }
        else{
            echo '<script language="javascript">';
			echo 'alert("No Data Updated!");history.back();';  //not showing an alert box.
			echo '</script>';
        }
    }
    function get_data_pagu_region(){
        $query = "SELECT 
        TO_CHAR(a.TGL_SURAT, 'YYYY-MM-DD') AS TGL_SURAT,
        b.REGION_NM as ID_REGION,
        concat(' ', VARCHAR_FORMAT(TO_CHAR(a.limit_pagu), '999,999,999,999,999')) AS LIMIT_PAGU,
        a.CCY,
        a.UPLOADED_BY,
        TO_CHAR(a.UPLOADED_AT, 'YYYY-MM-DD') AS UPLOADED_AT
        FROM edw.UPLOAD_PAGUKAS_REGION a
        LEFT JOIN edw.LOOKUP_REGION b ON a.ID_REGION = b.REGION_CD";

        return $this->db2->query($query)->result();
    }
}
