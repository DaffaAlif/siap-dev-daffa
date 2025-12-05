<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Model_monitoringpagu extends CI_model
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

    public function list_pagu($period, $cabang, $area, $region, $type, $currency)
    {
        $this->db2 = $this->load->database('db2', TRUE);

        if ($cabang != 'all') {
            $where = " AND opk.BRANCH_CD = '$cabang' ";
        } 
        elseif ($area != 'all') {
            $where = " AND opk.AREA = '$area' ";
        } 
        else {
            $where = " ";
        }
		
        if ($region != 'all') {
            $ro = " AND opk.REGION_CD = '$region' ";
        } else {
            $ro = " ";
        }

        if ($type == 'list') {
            $limit = "AND ROWNUM <= 100";
        } else {
            $limit = " AND ROWNUM <= 100";
        }

        $fin = " GROUP BY AS_OF_DT, 
        branch_cd||':'||edw.f_Get_branch_nm(branch_cd),
        area||':'||edw.f_Get_branch_nm(area), 
        region_cd||':'||edw.f_Get_region_nm(region_cd) ";

        if($region == 'summary' && $area == 'summary' && $cabang == 'summary'){
            $data = "SELECT 
            to_char(as_of_dt, 'YYYY-MM-DD') AS tanggal_data,
            round(sum(pagu_kas)) as PAGU_KAS,  
            round(sum(saldo_kas_besar)) as SALDO_KAS_BESAR,  
            round(sum(saldo_kas_besar)) - round(sum(pagu_kas)) as KURANG_LEBIH,
            round(sum(saldo_kas_besar) / sum(pagu_kas),4)*100 rasio_posisi_kas,
            CASE WHEN round(sum(saldo_kas_besar) / sum(pagu_kas),4)*100 >= 100 then 'Di atas Pagu' else 'Di bawah Pagu' end STATUS
            FROM EDW.OP_PAGU_KAS opk 
            WHERE as_of_dt = '$period' and CCY = '$currency'
            GROUP BY AS_OF_DT";
        }
        elseif($region == 'summary' && $area == 'all' && $cabang == 'all'){
            $data = "SELECT 
            to_char(a.as_of_dt, 'YYYY-MM-DD') AS tanggal_data,
            a.region_cd||':'||edw.f_Get_region_nm(a.region_cd) AS REGIONAL,
            concat(' ', VARCHAR_FORMAT(TO_CHAR(max(b.LIMIT_PAGU)), '999,999,999,999,999')) AS pagu_kas_maksimum,
            sum(a.PAGU_KAS) AS penetapan_pagu_kas,
            round(sum(a.PAGU_KAS) / max(b.LIMIT_PAGU), 4)*100 AS persentase_penggunaan_pagu_kas,
            round(sum(a.saldo_kas_besar)) as SALDO_KAS_BESAR,  
            round(sum(a.saldo_kas_besar)) - round(sum(a.pagu_kas)) AS KURANG_LEBIH,
            round(sum(a.saldo_kas_besar) / sum(a.pagu_kas),4)*100 AS rasio_posisi_kas,
            CASE 
                WHEN round(sum(a.saldo_kas_besar) / sum(a.pagu_kas),4)*100 >= 100 then 'Di atas Pagu' else 'Di bawah Pagu' 
            END STATUS
            FROM edw.OP_PAGU_KAS a
            LEFT JOIN edw.UPLOAD_PAGUKAS_REGION b ON a.REGION_CD = b.ID_REGION 
            WHERE a.as_of_dt = '$period' and a.CCY = '$currency' and b.CCY = '$currency'
            GROUP BY a.AS_OF_DT, a.region_cd||':'||edw.f_Get_region_nm(a.region_cd)";
            
        }
        elseif($region == 'all' && $area == 'all' && $cabang == 'all'){
            $data = "SELECT 
            to_char(a.as_of_dt, 'YYYY-MM-DD') AS tanggal_data, 
            a.branch_cd||':'||edw.f_Get_branch_nm(branch_cd) AS CABANG,
            a.area||':'||edw.f_Get_branch_nm(area) AS AREA, 
            a.region_cd||':'||edw.f_Get_region_nm(region_cd) AS REGIONAL,
            concat(' ', VARCHAR_FORMAT(TO_CHAR(max(b.LIMIT_PAGU)), '999,999,999,999,999')) AS pagu_kas_maksimum,
            round(sum(a.pagu_kas)) as PENETAPAN_PAGU_KAS,
            round(sum(a.PAGU_KAS) / max(b.LIMIT_PAGU), 4)*100 AS persen_penggunaan_pagu_kas,
            round(sum(a.saldo_kas_besar)) as SALDO_KAS_BESAR,  
            round(sum(a.saldo_kas_besar)) - round(sum(pagu_kas)) as KURANG_LEBIH,
            round(sum(a.saldo_kas_besar) / sum(a.pagu_kas),4)*100 rasio_posisi_kas,
            CASE WHEN round(sum(a.saldo_kas_besar) / sum(a.pagu_kas),4)*100 >= 100 then 'Di atas Pagu' else 'Di bawah Pagu' end STATUS
            FROM EDW.OP_PAGU_KAS a 
            LEFT JOIN edw.UPLOAD_PAGUKAS_REGION b ON a.REGION_CD = b.ID_REGION 
            WHERE a.AS_OF_DT = '$period'
            AND a.CCY = '$currency' and b.CCY = '$currency'
            GROUP BY a.AS_OF_DT, 
            a.branch_cd||':'||edw.f_Get_branch_nm(branch_cd),
            a.area||':'||edw.f_Get_branch_nm(area), 
            a.region_cd||':'||edw.f_Get_region_nm(region_cd)";
        }
        elseif(($region != 'summary' || $region != 'all') && $area == 'all' && ($cabang == 'all' || $cabang == 'summary')){
            $data = "SELECT 
            to_char(a.as_of_dt, 'YYYY-MM-DD') AS tanggal_data,
            a.branch_cd||':'||edw.f_Get_branch_nm(branch_cd) AS CABANG,
            a.area||':'||edw.f_Get_branch_nm(area) AS AREA, 
            a.region_cd||':'||edw.f_Get_region_nm(region_cd) AS REGIONAL,
            concat(' ', VARCHAR_FORMAT(TO_CHAR(max(b.LIMIT_PAGU)), '999,999,999,999,999')) AS pagu_kas_maksimum,
            round(sum(a.pagu_kas)) as PENETAPAN_PAGU_KAS,
            round(sum(a.PAGU_KAS) / max(b.LIMIT_PAGU), 4)*100 AS persen_penggunaan_pagu_kas,
            round(sum(a.saldo_kas_besar)) as SALDO_KAS_BESAR,  
            round(sum(a.saldo_kas_besar)) - round(sum(pagu_kas)) as KURANG_LEBIH,
            round(sum(a.saldo_kas_besar) / sum(a.pagu_kas),4)*100 rasio_posisi_kas,
            CASE WHEN round(sum(a.saldo_kas_besar) / sum(a.pagu_kas),4)*100 >= 100 then 'Di atas Pagu' else 'Di bawah Pagu' end STATUS
            FROM EDW.OP_PAGU_KAS a 
            LEFT JOIN edw.UPLOAD_PAGUKAS_REGION b ON a.REGION_CD = b.ID_REGION 
            WHERE a.AS_OF_DT = '$period'
            AND a.CCY = '$currency' and b.CCY = '$currency' AND a.region_cd = '$region'
            GROUP BY a.AS_OF_DT, 
            a.branch_cd||':'||edw.f_Get_branch_nm(branch_cd),
            a.area||':'||edw.f_Get_branch_nm(area), 
            a.region_cd||':'||edw.f_Get_region_nm(region_cd)";
        }
        elseif(($region != 'summary' || $region != 'all') && $area == 'summary' && ($cabang == 'all' || $cabang == 'summary')){
            $data = "SELECT 
            to_char(a.as_of_dt, 'YYYY-MM-DD') AS tanggal_data, 
            a.area||':'||edw.f_Get_branch_nm(area) AS AREA, 
            a.region_cd||':'||edw.f_Get_region_nm(region_cd) AS REGIONAL,
            concat(' ', VARCHAR_FORMAT(TO_CHAR(max(b.LIMIT_PAGU)), '999,999,999,999,999')) AS pagu_kas_maksimum,
            round(sum(a.pagu_kas)) as PENETAPAN_PAGU_KAS,
            round(sum(a.PAGU_KAS) / max(b.LIMIT_PAGU), 4)*100 AS persen_penggunaan_pagu_kas,
            round(sum(a.saldo_kas_besar)) as SALDO_KAS_BESAR,  
            round(sum(a.saldo_kas_besar)) - round(sum(pagu_kas)) as KURANG_LEBIH,
            round(sum(a.saldo_kas_besar) / sum(a.pagu_kas),4)*100 rasio_posisi_kas,
            CASE WHEN round(sum(a.saldo_kas_besar) / sum(a.pagu_kas),4)*100 >= 100 then 'Di atas Pagu' else 'Di bawah Pagu' end STATUS
            FROM EDW.OP_PAGU_KAS a 
            LEFT JOIN edw.UPLOAD_PAGUKAS_REGION b ON a.REGION_CD = b.ID_REGION 
            WHERE a.AS_OF_DT = '$period'
            AND a.CCY = '$currency' and b.CCY = '$currency' AND a.region_cd = '$region'
            GROUP BY a.AS_OF_DT, 
            a.area||':'||edw.f_Get_branch_nm(area), 
            a.region_cd||':'||edw.f_Get_region_nm(region_cd)";
        }
        elseif(($region != 'summary' || $region != 'all') && ($area != 'all' || $area != 'summary') && $cabang == 'all'){
            $data = "SELECT 
            to_char(as_of_dt, 'YYYY-MM-DD') AS tanggal_data,
            branch_cd||':'||edw.f_Get_branch_nm(branch_cd) AS Cabang,
            round(sum(pagu_kas)) AS penetapan_pagu_kas,
            round(sum(saldo_kas_besar)) as SALDO_KAS_BESAR,  
            round(sum(saldo_kas_besar)) - round(sum(pagu_kas)) as KURANG_LEBIH,
            round(sum(saldo_kas_besar) / sum(pagu_kas),4)*100 rasio_posisi_kas,
            CASE WHEN round(sum(saldo_kas_besar) / sum(pagu_kas),4)*100 >= 100 then 'Di atas Pagu' else 'Di bawah Pagu' end STATUS
            FROM EDW.OP_PAGU_KAS opk 
            WHERE as_of_dt = '$period' and CCY = '$currency' and region_cd = '$region' and area = '$area'
            GROUP BY AS_OF_DT, branch_cd||':'||edw.f_Get_branch_nm(branch_cd)";
        }
        elseif(($region != 'summary' || $region != 'all') && ($area != 'all' || $area != 'summary') && $cabang == 'summary'){
            $data = "SELECT 
            to_char(as_of_dt, 'YYYY-MM-DD') AS tanggal_data,
            branch_cd||':'||edw.f_Get_branch_nm(branch_cd) AS Cabang,
            round(sum(pagu_kas)) AS penetapan_pagu_kas,
            round(sum(saldo_kas_besar)) as SALDO_KAS_BESAR,  
            round(sum(saldo_kas_besar)) - round(sum(pagu_kas)) as KURANG_LEBIH,
            round(sum(saldo_kas_besar) / sum(pagu_kas),4)*100 rasio_posisi_kas,
            CASE WHEN round(sum(saldo_kas_besar) / sum(pagu_kas),4)*100 >= 100 then 'Di atas Pagu' else 'Di bawah Pagu' end STATUS
            FROM EDW.OP_PAGU_KAS opk 
            WHERE as_of_dt = '$period' and CCY = '$currency' and region_cd = '$region' and area = '$area'
            GROUP BY AS_OF_DT, branch_cd||':'||edw.f_Get_branch_nm(branch_cd)";
        }
        else{
            $data = "SELECT AS_OF_DT AS TANGGAL_DATA, 
            branch_cd||':'||edw.f_Get_branch_nm(branch_cd) AS CABANG,
            round(sum(pagu_kas)) as PAGU_KAS,  
            round(sum(saldo_kas_besar)) as SALDO_KAS_BESAR,  
            round(sum(saldo_kas_besar)) - round(sum(pagu_kas)) AS KURANG_LEBIH,
            round(sum(saldo_kas_besar) / sum(pagu_kas),4)*100 AS rasio_posisi_kas,
            CASE WHEN round(sum(saldo_kas_besar) / sum(pagu_kas),4)*100 >= 100 then 'Di atas Pagu' else 'Di bawah Pagu' end STATUS
            FROM EDW.OP_PAGU_KAS opk 
            WHERE AS_OF_DT ='$period' AND CCY = '$currency' and region_cd = '$region' and area = '$area' and branch_cd = '$cabang'
            GROUP BY AS_OF_DT, branch_cd||':'||edw.f_Get_branch_nm(branch_cd)";
            //AND CCY = '$currency'". $ro . $where . $fin
        }
        
        return $this->db2->query($data);
    }

    // public function list_pagu($period, $cabang, $area, $region, $type, $currency)
    // {
    //     $this->db2 = $this->load->database('db2', TRUE);

    //     if ($cabang != 'all') {
    //         $where = " AND opk.BRANCH_CD = '$cabang' ";
    //     } elseif ($area != 'all') {
    //         $where = " AND opk.AREA = '$area' ";
    //     } else {
    //         $where = " ";
    //     }
		
    //     if ($region != 'all') {
    //         $ro = " AND opk.REGION_CD = '$region' ";
    //     } else {
    //         $ro = " ";
    //     }

    //     $tgl = " AS_OF_DT = '" . $period . "' ";
    //     $fin = " GROUP BY AS_OF_DT, 
    //     branch_cd||':'||edw.f_Get_branch_nm(branch_cd),
    //     area||':'||edw.f_Get_branch_nm(area), 
    //     region_cd||':'||edw.f_Get_region_nm(region_cd) ";

    //     if ($type == 'list') {
    //         $limit = "AND ROWNUM <= 100";
    //     } else {
    //         $limit = " AND ROWNUM <= 100";
    //     }

    //     $data = "SELECT AS_OF_DT AS TANGGAL_DATA, 
    //     branch_cd||':'||edw.f_Get_branch_nm(branch_cd) AS CABANG,
    //     area||':'||edw.f_Get_branch_nm(area) AS AREA, 
    //     region_cd||':'||edw.f_Get_region_nm(region_cd) AS REGIONAL,
    //     round(sum(pagu_kas)) as PAGU_KAS,  
    //     round(sum(saldo_kas_besar)) as SALDO_KAS_BESAR,  
    //     round(sum(saldo_kas_besar)) - round(sum(pagu_kas)) AS KURANG_LEBIH,
    //     round(sum(saldo_kas_besar) / sum(pagu_kas),4)*100 AS rasio_posisi_kas,
    //     CASE WHEN round(sum(saldo_kas_besar) / sum(pagu_kas),4)*100 >= 100 then 'Di atas Pagu' else 'Di bawah Pagu' end STATUS
    //     FROM EDW.OP_PAGU_KAS opk 
    //     WHERE AS_OF_DT ='$period'
    //     AND CCY = '$currency'". $ro . $where . $fin;

    //     return $this->db2->query($data);
    // }
}
