<?php
class Model_chart extends CI_Model
{

     function __construct()
    {
        parent::__construct();
        $this->db_ora = $this->load->database('misdb', TRUE);
    }

    // function getVar()
    // {
    //        $getVar = "SELECT TO_CHAR(MAX(START_TIME),'YYYY-MM-DD') H_1 , TO_CHAR(MAX(START_TIME) - 1,'YYYY-MM-DD') H_2, to_char(ADD_MONTHS(TRUNC(MAX(START_TIME), 'MM'),0)-1,'YYYY-MM-DD') ABL,
    //     TO_CHAR(add_months(trunc(MAX(START_TIME),'mm'),-1),'YYYY-MM-DD') LM
    //     FROM EDW.LOG_IAM li WHERE JOB_NM
    //     = 'OP_LOAN_01'  AND JOB_STATUS = 'DONE' ";
    //     return $this->db_ora->query($getVar);
    // }

    function Porto_dpk($user_type,$cabang,$area,$region,$h1,$h2,$abl)
    {

        if($user_type == 'CABANG'){
            $where = " AND FLAG = 4 AND CO_CD = '$cabang' ";
        }elseif ($user_type == 'AREA') {
            $where = " AND FLAG = 3 AND CO_CD = '$area' ";
        }elseif ($user_type == 'REGION') {
            $where = " AND FLAG = 2 AND CO_CD = '$region' ";
        }else{
            $where = " AND FLAG = 1";
        }

        $data = "SELECT 
           A.JENIS ,
           A.SALDO AS H1,
           B.SALDO AS H2, 
           NVL(C.SALDO,0) AS LAST_MONTH
           FROM EDW.OP_DPK_01_SUM A 
           LEFT JOIN (SELECT 
           JENIS ,
           SALDO
           FROM EDW.OP_DPK_01_SUM A WHERE TO_CHAR(A.AS_OF_DT,'YYYY-MM-DD') = '$h2'
            ".$where."
           ) B ON A.JENIS  = B.JENIS
           LEFT JOIN (SELECT 
           JENIS , SALDO
           FROM EDW.OP_DPK_01_SUM  A WHERE TO_CHAR(A.AS_OF_DT,'YYYY-MM-DD') = '$abl'
           ".$where." 
           ) C ON A.JENIS = C.JENIS
           WHERE TO_CHAR(A.AS_OF_DT,'YYYY-MM-DD') = '$h1'
           ".$where."
           ORDER BY A.JENIS ASC";

           //var_dump($data);

        return $this->db_ora->query($data);
    }
    function Porto_label($jenis)
    {
        $data = "SELECT TO_CHAR(TO_DATE(MAX(PROCESSING_DT),'YYYYMMDD'),'YYYY-MM-DD') H_1 , TO_CHAR(TO_DATE(MAX(PROCESSING_DT),'YYYYMMDD')-1,'YYYY-MM-DD') H_2 , TO_CHAR(ADD_MONTHS(TRUNC(TO_DATE(MAX(PROCESSING_DT),'YYYYMMDD'), 'MM'),0)-1,'YYYY-MM-DD') ABL , TO_CHAR(add_months(trunc(TO_DATE(MAX(PROCESSING_DT),'YYYYMMDD'),'mm'),-1),'YYYYMMDD') LM FROM EDW.LOG_IAM li WHERE JOB_NM = '$jenis' AND JOB_STATUS = 'DONE' ";
		return $this->db_ora->query($data);
    }

    // function Porto_dpk_h1()
    // {
    //     //$h1 = date('Y-m-d') - 1;
    //     $ignore = array('-1');
    //     $this->db->group_by("jenis");
    //     $this->db->order_by("jenis");
    //     $this->db->select("jenis");
    //     $this->db->where("as_of_dt", "2022-12-07");
    //     $this->db->where_not_in('jenis', $ignore);
    //     $this->db->select("round(sum(saldo)/1000000000) as h1");
    //     return $this->db->from("op_dpk_01")
    //         ->get()
    //         ->result();
    // }

    // function Porto_dpk_h2()
    // {
    //     //$h1 = date('Y-m-d') - 1;
    //     $ignore = array('-1');
    //     $this->db->group_by("jenis");
    //     $this->db->order_by("jenis");
    //     $this->db->select("jenis");
    //     $this->db->where("as_of_dt", "2022-11-30");
    //     $this->db->where_not_in('jenis', $ignore);
    //     $this->db->select("round(sum(saldo)/1000000000) as h2");
    //     return $this->db->from("op_dpk_01")
    //         ->get()
    //         ->result();
    // }

    function booking_wise($h1)
    {
        // $h2 = date("Y-m-d", strtotime ( 'last month' , strtotime ( $h1 ) )) ;

        $data =  "SELECT A.TGL,A.STATUS,COALESCE(A.PLAFON,0) + COALESCE(B.PLAFON,0) PLAFON FROM 
(SELECT 'YTD' TGL, STATUS , SUM(JUMLAHPENGAJUAN) PLAFON FROM EDW.WISE_TBL_PEMBIAYAAN WHERE 
TGLAPLIKASI >= '2023-01-01' AND TGLAPLIKASI <= '$h1' 
GROUP BY STATUS ORDER BY STATUS DESC) A LEFT JOIN 
(SELECT 'YTD' TGL, STATUS , SUM(PLAFON) PLAFON FROM EDW.NOS_CILEM WHERE 
TGL_PENGAJUAN >= TO_DATE('2023-01-01','YYYY-MM-DD') AND TGL_PENGAJUAN <= TO_DATE('$h1','YYYY-MM-DD')
GROUP BY STATUS ORDER BY STATUS DESC) B 
ON A.STATUS = B.STATUS
";
        return $this->db->query($data);
    }

    function top_booking_wise($h1)
    {
        // $h2 = date("Y-m-d", strtotime ( 'last month' , strtotime ( $h1 ) )) ;

//         $data =  "SELECT * FROM 
// (SELECT * FROM
// (SELECT B.REGIONBSI_DESK AS REGION_NM, ROUND(SUM(JUMLAHPENGAJUAN)) PLAFON FROM EDW.WISE_TBL_PEMBIAYAAN A LEFT JOIN EDW.REF_CABANG_DDM B 
// ON A.KODECABANG = B.CABANGBSI 
// WHERE 
// TGLAPLIKASI >= '2023-01-01' AND TGLAPLIKASI <= '$h1' AND STATUS = 'STAGE'
// GROUP BY B.REGIONBSI_DESK ) ORDER BY PLAFON DESC) WHERE ROWNUM <= 10";
        $data="SELECT A.REGION_NM, PLAFON, MTD, COALESCE(YTD,0) YTD , COALESCE(YOY,0) YOY FROM 
(
SELECT * FROM 
(SELECT * FROM
(SELECT B.REGIONBSI_NUMBER AS CO_CD , B.REGIONBSI_DESK AS REGION_NM, ROUND(SUM(JUMLAHPENGAJUAN)) PLAFON FROM EDW.WISE_TBL_PEMBIAYAAN A LEFT JOIN EDW.REF_CABANG_DDM B 
ON A.KODECABANG = B.CABANGBSI 
WHERE 
TGLAPLIKASI >= '2023-01-01' AND TGLAPLIKASI <= '2023-03-19' AND STATUS = 'STAGE'
GROUP BY B.REGIONBSI_NUMBER,B.REGIONBSI_DESK ) ORDER BY PLAFON DESC) WHERE ROWNUM <= 10
) A 
LEFT JOIN 
(SELECT B.REGIONBSI_NUMBER AS CO_CD, ROUND(SUM(JUMLAHPENGAJUAN)) MTD FROM EDW.WISE_TBL_PEMBIAYAAN A LEFT JOIN EDW.REF_CABANG_DDM B 
ON A.KODECABANG = B.CABANGBSI 
WHERE 
TGLAPLIKASI >= '2023-01-01' AND TGLAPLIKASI <= '2023-02-28' AND STATUS = 'STAGE'
GROUP BY B.REGIONBSI_NUMBER ) B 
ON A.CO_CD = B.CO_CD
LEFT JOIN 
(SELECT B.REGIONBSI_NUMBER AS CO_CD, ROUND(SUM(JUMLAHPENGAJUAN)) YTD FROM EDW.WISE_TBL_PEMBIAYAAN A LEFT JOIN EDW.REF_CABANG_DDM B 
ON A.KODECABANG = B.CABANGBSI 
WHERE 
TGLAPLIKASI = '2023-01-01' AND STATUS = 'STAGE'
GROUP BY B.REGIONBSI_NUMBER ) C 
ON A.CO_CD = C.CO_CD
LEFT JOIN 
(SELECT B.REGIONBSI_NUMBER AS CO_CD, ROUND(SUM(JUMLAHPENGAJUAN)) YOY FROM EDW.WISE_TBL_PEMBIAYAAN A LEFT JOIN EDW.REF_CABANG_DDM B 
ON A.KODECABANG = B.CABANGBSI 
WHERE 
TGLAPLIKASI = '2022-03-19' AND STATUS = 'STAGE'
GROUP BY B.REGIONBSI_NUMBER ) D
ON A.CO_CD = D.CO_CD
ORDER BY A.PLAFON DESC";
        return $this->db->query($data);
    }

    function kol2($h1)
    {
        // $h2 = date("Y-m-d", strtotime ( 'last month' , strtotime ( $h1 ) )) ;

        $data =  "SELECT AS_OF_DT , KOLEKTIBILITAS , round(SUM(OS) / 1000000000) OS from edw.OP_KOL2 WHERE AS_OF_DT = TO_DATE('$h1','YYYY-MM-DD')
group by AS_OF_DT , KOLEKTIBILITAS";
        return $this->db->query($data);
    }

    function top_kol2($h1)
    {
        // $h2 = date("Y-m-d", strtotime ( 'last month' , strtotime ( $h1 ) )) ;

//         $data =  "SELECT * FROM 
// (select EDW.F_GET_REGION_NM(REGION_CD) REGION_NM , round(SUM(OS)) OS from edw.OP_KOL2 WHERE AS_OF_DT = TO_DATE('$h1','YYYY-MM-DD')
// group by AS_OF_DT , REGION_CD  ORDER BY OS DESC) A WHERE ROWNUM <= 5";
        $data = "SELECT A.REGION_NM, OS, MTD, YTD , YOY FROM 
(
SELECT * FROM 
(select REGION_CD AS CO_CD ,EDW.F_GET_REGION_NM(REGION_CD) REGION_NM , round(SUM(OS)) OS from edw.OP_KOL2 WHERE AS_OF_DT = TO_DATE('2023-03-16','YYYY-MM-DD')
GROUP BY REGION_CD  ORDER BY OS DESC) A WHERE ROWNUM <= 10
) A 
LEFT JOIN 
(SELECT REGION_CD CO_CD,SUM(OS) MTD FROM EDW.OP_KOL2 WHERE AS_OF_DT = TO_DATE('2023-02-28','YYYY-MM-DD') GROUP BY REGION_CD) B 
ON A.CO_CD = B.CO_CD
LEFT JOIN 
(SELECT REGION_CD CO_CD,SUM(OS) YTD FROM EDW.OP_KOL2 WHERE AS_OF_DT = TO_DATE('2023-01-01','YYYY-MM-DD') GROUP BY REGION_CD) C 
ON A.CO_CD = C.CO_CD
LEFT JOIN 
(SELECT REGION_CD CO_CD,SUM(OS) YOY FROM EDW.OP_KOL2 WHERE AS_OF_DT = TO_DATE('2022-03-16','YYYY-MM-DD') GROUP BY REGION_CD) D
ON A.CO_CD = D.CO_CD
ORDER BY A.OS DESC";
        return $this->db->query($data);
    }

    function top_npf($h1)
    {
        // $h2 = date("Y-m-d", strtotime ( 'last month' , strtotime ( $h1 ) )) ;

        // $data =  "SELECT EDW.F_GET_REGION_NM(A.CO_CD) REGION_NM, ''||NPF||' %' as NPF, NULL MTD , NULL YTD , NULL YOY FROM 
        // (SELECT * FROM EDW.OP_NPF WHERE AS_OF_DT = TO_DATE('$h1','YYYY-MM-DD') AND FLAG = '2'
        //     ORDER BY NPF DESC) A 
        // WHERE ROWNUM <= 10";
        $data = "SELECT A.REGION_NM, NPF, MTD, YTD , YOY FROM 
(SELECT A.CO_CD,EDW.F_GET_REGION_NM(A.CO_CD) REGION_NM, NPF FROM 
(SELECT * FROM EDW.OP_NPF WHERE AS_OF_DT = TO_DATE('2023-03-15','YYYY-MM-DD') AND FLAG = '2'
ORDER BY NPF DESC) A 
WHERE ROWNUM <= 10) A LEFT JOIN 
(SELECT CO_CD,NPF MTD FROM EDW.OP_NPF WHERE AS_OF_DT = TO_DATE('2023-02-28','YYYY-MM-DD') AND FLAG = '2') B 
ON A.CO_CD = B.CO_CD
LEFT JOIN 
(SELECT CO_CD,NPF YTD FROM EDW.OP_NPF WHERE AS_OF_DT = TO_DATE('2023-01-01','YYYY-MM-DD') AND FLAG = '2') C 
ON A.CO_CD = C.CO_CD
LEFT JOIN 
(SELECT CO_CD,NPF YOY FROM EDW.OP_NPF WHERE AS_OF_DT = TO_DATE('2022-03-15','YYYY-MM-DD') AND FLAG = '2') D
ON A.CO_CD = D.CO_CD
ORDER BY A.NPF DESC";
        return $this->db->query($data);
    }

    function os_dir($h1,$abl)
    {
        // $h2 = date("Y-m-d", strtotime ( 'last month' , strtotime ( $h1 ) )) ;;

        $data =  "SELECT * FROM 
  (SELECT SUM(OS) OS_DAILY FROM EDW.OP_LOAN_01_SUM WHERE AS_OF_DT = TO_DATE('$h1','YYYY-MM-DD') AND FLAG = '4') A , 
  (SELECT SUM(OS) OS_MTD FROM EDW.OP_LOAN_01_SUM WHERE AS_OF_DT = TO_DATE('$abl','YYYY-MM-DD') AND FLAG = '4') B , 
  (SELECT SUM(OS) OS_YTD FROM EDW.OP_LOAN_01_SUM WHERE AS_OF_DT = TO_DATE('2023-01-01','YYYY-MM-DD') AND FLAG = '4') C ";
        return $this->db->query($data);
    }


    function paid_off($h1,$abl)
    {
        // $h2 = date("Y-m-d", strtotime ( 'last month' , strtotime ( $h1 ) )) ;

        $data =  "SELECT * FROM 
  (SELECT SUM(OS) OS_DAILY FROM EDW.OP_LOAN_CLOSED WHERE AS_OF_DT = TO_DATE('$abl','YYYY-MM-DD') ) A , 
  (SELECT SUM(OS) OS_MTD FROM EDW.OP_LOAN_CLOSED WHERE AS_OF_DT = TO_DATE('$abl','YYYY-MM-DD') ) B , 
  (SELECT SUM(OS) OS_YTD FROM EDW.OP_LOAN_CLOSED WHERE AS_OF_DT BETWEEN TO_DATE('2023-01-31','YYYY-MM-DD') AND TO_DATE('$abl','YYYY-MM-DD')) C  ";
        return $this->db->query($data);
    }

    function top_paid_off($h1)
    {
        // $h2 = date("Y-m-d", strtotime ( 'last month' , strtotime ( $h1 ) )) ;

        $data =  " SELECT EDW.F_GET_REGION_NM(A.REGION_CD) REGION_NM, ROUND(OS) as OS FROM 
        (SELECT * FROM EDW.OP_LOAN_CLOSED WHERE AS_OF_DT = TO_DATE('$h1','YYYY-MM-DD') AND OS IS NOT NULL 
            ORDER BY OS DESC) A 
        WHERE ROWNUM <= 5";
        return $this->db->query($data);
    }

     function top_os($h1)
    {
        // $h2 = date("Y-m-d", strtotime ( 'last month' , strtotime ( $h1 ) )) ;

        // $data =  "SELECT * FROM
        // (SELECT EDW.F_GET_REGION_NM(A.CO_CD) REGION_NM, TO_NUMBER(ROUND(OS)) OS FROM 
        //     (SELECT AS_OF_DT , CO_CD , SUM(OS) OS 
        //         FROM EDW.OP_LOAN_01_SUM ols WHERE AS_OF_DT = TO_DATE('$h1','YYYY-MM-DD') AND FLAG = '2'
        //         GROUP BY AS_OF_DT , CO_CD) A ORDER BY OS DESC) B 
        // WHERE ROWNUM <= 5";

        $data = "SELECT A.REGION_NM, OS, MTD, YTD , YOY FROM 
(
SELECT * FROM
        (SELECT CO_CD, EDW.F_GET_REGION_NM(A.CO_CD) REGION_NM, TO_NUMBER(ROUND(OS)) OS FROM 
            (SELECT CO_CD , SUM(OS) OS 
                FROM EDW.OP_LOAN_01_SUM ols WHERE AS_OF_DT = TO_DATE('2023-03-15','YYYY-MM-DD') AND FLAG = '2'
                GROUP BY CO_CD) A ORDER BY OS DESC) B 
        WHERE ROWNUM <= 10
) A 
LEFT JOIN 
(SELECT CO_CD,SUM(OS) MTD FROM EDW.OP_LOAN_01_SUM WHERE AS_OF_DT = TO_DATE('2023-02-28','YYYY-MM-DD') AND FLAG = '2' GROUP BY CO_CD) B 
ON A.CO_CD = B.CO_CD
LEFT JOIN 
(SELECT CO_CD,SUM(OS) YTD FROM EDW.OP_LOAN_01_SUM WHERE AS_OF_DT = TO_DATE('2023-01-01','YYYY-MM-DD') AND FLAG = '2' GROUP BY CO_CD) C 
ON A.CO_CD = C.CO_CD
LEFT JOIN 
(SELECT CO_CD,SUM(OS) YOY FROM EDW.OP_LOAN_01_SUM WHERE AS_OF_DT = TO_DATE('2022-03-15','YYYY-MM-DD') AND FLAG = '2' GROUP BY CO_CD) D
ON A.CO_CD = D.CO_CD
ORDER BY A.OS DESC";
        return $this->db->query($data);
    }
         function pembukaan($h1,$abl)
    {
        $data =  "SELECT * FROM 
  (SELECT SUM(TOTAL) OS_DAILY FROM EDW.OP_LOAN_OPEN WHERE AS_OF_DT = TO_DATE('$h1','YYYY-MM-DD') ) A , 
  (SELECT SUM(TOTAL) OS_MTD FROM EDW.OP_LOAN_OPEN WHERE AS_OF_DT = TO_DATE('$abl','YYYY-MM-DD') ) B , 
  (SELECT SUM(TOTAL) OS_YTD FROM EDW.OP_LOAN_OPEN WHERE AS_OF_DT = TO_DATE('2022-12-31','YYYY-MM-DD') ) C  ";
        return $this->db->query($data);
    }
         function top_pencairan($h1)
    {
        // $h2 = date("Y-m-d", strtotime ( 'last month' , strtotime ( $h1 ) )) ;

        $data =  "SELECT EDW.F_GET_REGION_NM(REGION_CD) REGION_NM, ROUND(OS) OS FROM 
        (SELECT * FROM 
            (SELECT REGION_CD , SUM(TOTAL) OS FROM EDW.OP_LOAN_OPEN lc WHERE AS_OF_DT = TO_DATE('$h1','YYYY-MM-DD')
                GROUP BY REGION_CD) A ORDER BY OS DESC) A 
        WHERE ROWNUM <= 5 ";
        return $this->db->query($data);
    }


    function Porto_dpk_line($jenis,$user_type,$cabang,$area,$region,$h1)
    {
        $h2 = date("Y-m-d", strtotime ( 'last month' , strtotime ( $h1 ) )) ;

        if($user_type == 'CABANG'){
            $where = " AND FLAG = '4' and CO_CD = '$cabang' ";
        }elseif ($user_type == 'AREA') {
            $where = " AND FLAG = '3' and CO_CD = '$area' ";
        }elseif ($user_type == 'REGION') {
            $where = " AND FLAG = '2' and CO_CD = '$region' ";
        }else{
            $where = " AND FLAG = '1' ";
        }

        if($jenis == 'Tabungan'){
            $table = "EDW.OP_DPK_01_TAB" ;
        }
        if($jenis == 'Deposito'){
            $table = "EDW.OP_DPK_01_DEP" ;
        }
        if($jenis == 'Giro'){
            $table = "EDW.OP_DPK_01_GIR" ;
        }

        $data =  "SELECT 
        TO_CHAR(A.AS_OF_DT,'YYYY-MM-DD') AS AS_OF_DT ,
        A.SALDO
        FROM $table A
        WHERE A.AS_OF_DT BETWEEN TO_DATE('$h2','YYYY-MM-DD')
        AND TO_DATE('$h1','YYYY-MM-DD') ".$where."
        ORDER BY A.AS_OF_DT ASC";
       
        return $this->db->query($data)->result();


    }

    // function Porto_saldo_tabungan()
    // {
    //     //$h1 = date('Y-m-d') - 1;
    //     $this->db->where('jenis', 'Tabungan');
    //     $this->db->where("as_of_dt =", "2022-12-07");
    //     $this->db->select("round(sum(saldo)/1000000000) as saldo");
    //     return $this->db->from("op_dpk_01")
    //         ->get()
    //         ->result();
    // }


    function dpk($h1,$h2,$jenis,$user_type,$cabang,$area,$region)
    {

        if($user_type == 'CABANG'){
            $where = " AND FLAG = '4' and CO_CD = '$cabang' ";
        }elseif ($user_type == 'AREA') {
            $where = " AND FLAG = '3' and CO_CD = '$area' ";
        }elseif ($user_type == 'REGION') {
            $where = " AND FLAG = '2' and CO_CD = '$region' ";
        }else{
            $where = " AND FLAG = '1'";
        }

        $data = "SELECT H1,H2 FROM        
        (SELECT JENIS, SALDO AS H1 FROM EDW.OP_DPK_01_SUM A WHERE AS_OF_DT = TO_DATE('$h1','YYYY-MM-DD') AND JENIS = '$jenis' ".$where." ) A 
        LEFT JOIN
        (SELECT JENIS , SALDO AS H2 FROM EDW.OP_DPK_01_SUM A WHERE AS_OF_DT = TO_DATE('$h2','YYYY-MM-DD') AND JENIS = '$jenis' ".$where." ) B 
        ON A.JENIS = B.JENIS" ;

        // $data = "SELECT SUM(OD.SALDO) AS H1,B.SALDO AS H2
        // FROM EDW.OP_DPK_01 OD 
        // LEFT JOIN (
        //     SELECT JENIS,SUM(SALDO) AS SALDO
        //     FROM EDW.OP_DPK_01 OD
        //     WHERE TO_CHAR(AS_OF_DT,'YYYY-MM-DD') = '$h2' --h2
        //     ".$where." AND JENIS = '$jenis'
        //     GROUP BY JENIS
        // ) B ON B.JENIS = OD.JENIS
        // WHERE TO_CHAR(OD.AS_OF_DT,'YYYY-MM-DD') = '$h1' --h1
        // ".$where." AND OD.JENIS = '$jenis'
        // GROUP BY OD.JENIS,B.SALDO ";

        return $this->db_ora->query($data)->row_array();
    }


    function porto_loan($user_type,$cabang,$area,$region,$h1,$h2)
    {
        if($user_type == 'CABANG'){
            $where = " AND FLAG = '4' and CO_CD = '$cabang' ";
        }elseif ($user_type == 'AREA') {
            $where = " AND FLAG = '3' and CO_CD = '$area' ";
        }elseif ($user_type == 'REGION') {
            $where = " AND FLAG = '2' and CO_CD = '$region' ";
        }else{
            $where = " AND FLAG = '1'";
        }

        $data = "SELECT A.AKAD,A.H1,B.H2 FROM
        (SELECT LOB AS AKAD, OS AS H1 FROM EDW.OP_LOAN_01_SUM WHERE AS_OF_DT = TO_DATE('$h1','YYYY-MM-DD') ".$where."
        ORDER BY OS DESC, LOB) A
        LEFT JOIN 
        (SELECT LOB AS AKAD, OS AS H2 FROM EDW.OP_LOAN_01_SUM WHERE AS_OF_DT = TO_DATE('$h2','YYYY-MM-DD') ".$where."
        ORDER BY OS DESC, LOB) B 
        ON A.AKAD = B.AKAD";

        // $data = "SELECT LOB AS AKAD, ROUND(SUM(SISA_POKOK)) AS H1, ROUND(B.H2) AS H2 
        // FROM EDW.OP_LOAN_01 OL 
        // LEFT JOIN ( SELECT LOB AS AKAD , ROUND(SUM(SISA_POKOK)) AS H2 FROM EDW.OP_LOAN_01 OL WHERE TO_CHAR(AS_OF_DT,'YYYY-MM-DD') = '$h2' AND OL.PF_NPF <> '-1' ".$where."  GROUP BY LOB ORDER BY SUM(SISA_POKOK) DESC, LOB ) B ON TRIM(OL.LOB) = TRIM(B.AKAD) WHERE TO_CHAR(AS_OF_DT,'YYYY-MM-DD') = '$h1' AND PF_NPF <> '-1' ".$where." GROUP BY LOB,H2 ORDER BY SUM(SISA_POKOK) DESC,  LOB ";
        return $this->db->query($data);

    }
    // function porto_loan_label()  
    // {
    //     $data = "SELECT to_char(ADD_MONTHS(TRUNC(max(AS_OF_DT), 'MM'),0)-1,'YYYY-MM-DD') ABL,
	// 					to_char(max(AS_OF_DT)-1,'YYYY-MM-DD') H_2,
	// 					to_char(max(AS_OF_DT),'YYYY-MM-DD') H_1
	// 					FROM EDW.OP_LOAN_01";
    //     return $this->db->query($data);

    // }
    // function Porto_loan_h1()
    // {
    //     $data = "select lob as akad, round(sum(sisa_pokok)) as h1 from op_loan_01 ol 
    //     where as_of_dt = '2022-12-07' group by lob order by sum(sisa_pokok) desc,  lob";
    //     return $this->db->query($data)
    //         ->result();
    // }

    // function Porto_loan_h2()
    // {
    //     $data = "select lob as akad , round(sum(sisa_pokok)) as h2 from op_loan_01 ol 
    //     where as_of_dt = '2022-11-30' group by lob order by sum(sisa_pokok) desc, lob ";
    //     return $this->db->query($data)
    //         ->result();
    // }

    function Npf($user_type,$cabang,$area,$region,$h1)
    {
        if($user_type == 'CABANG'){
            $where = " AND FLAG = '4' and CO_CD = '$cabang' ";
        }elseif ($user_type == 'AREA') {
            $where = " AND FLAG = '3' and CO_CD = '$area' ";
        }elseif ($user_type == 'REGION') {
            $where = " AND FLAG = '2' and CO_CD = '$region' ";
        }else{
            $where = " AND FLAG = '1'";
        }

        $data = "SELECT NPF FROM EDW.OP_NPF WHERE AS_OF_DT = TO_DATE('$h1','YYYY-MM-DD') ".$where."";

        // $data = "SELECT round ((a.os_npf / b.os) * 100,2) npf from
        // (SELECT sum(sisa_pokok) os_npf from EDW.OP_LOAN_01 ol 
        // where TO_CHAR(as_of_dt,'YYYY-MM-DD') = '$h1' and pf_npf = 'NPF' ".$where." ) a
        // ,
        // (SELECT sum(sisa_pokok) os from EDW.OP_LOAN_01 ol 
        // where TO_CHAR(as_of_dt,'YYYY-MM-DD') = '$h1' AND PF_NPF <> '-1' ".$where.") b";
        return $this->db->query($data)->result();
    }

    function Npf_akad($user_type,$cabang,$area,$region,$h1){
        
        if($user_type == 'CABANG'){
            $where = " AND FLAG = '4' and CO_CD = '$cabang' ";
        }elseif ($user_type == 'AREA') {
            $where = " AND FLAG = '3' and CO_CD = '$area' ";
        }elseif ($user_type == 'REGION') {
            $where = " AND FLAG = '2' and CO_CD = '$region' ";
        }else{
            $where = " AND FLAG = '1'";
        }

        $data = "SELECT LOB AS AKAD, NPF FROM EDW.OP_NPF_LOB WHERE AS_OF_DT = TO_DATE('$h1','YYYY-MM-DD') ".$where." ";
        // echo "<pre>".$data."</pre>";
        // exit();
        return $this->db->query($data)->result();
    }

    function Casa($user_type,$cabang,$area,$region,$h1)
    {
        if($user_type == 'CABANG'){
            $where = " AND FLAG = 4 and CO_CD = '$cabang' ";
        }elseif ($user_type == 'AREA') {
            $where = " AND FLAG = 3 and CO_CD = '$area' ";
        }elseif ($user_type == 'REGION') {
            $where = " AND FLAG = 2 and CO_CD = '$region' ";
        }else{
            $where = " AND FLAG = 1";
        }
        $data = "SELECT CASA
        FROM EDW.OP_CASA WHERE TO_CHAR(AS_OF_DT,'YYYY-MM-DD') = '$h1' ".$where." ";
        //var_dump($data); die();
        return $this->db_ora->query($data)->result();
    }

    function OS($user_type,$cabang,$area,$region,$h1)
    {
        if($user_type == 'CABANG'){
            $where = " AND FLAG = '4' and CO_CD = '$cabang' ";
        }elseif ($user_type == 'AREA') {
            $where = " AND FLAG = '3' and CO_CD = '$area' ";
        }elseif ($user_type == 'REGION') {
            $where = " aAND FLAG = '2' and CO_CD = '$region' ";
        }else{
            $where = " AND FLAG = '1' ";
        }
        $data = "SELECT SUM(OS) AS OS FROM EDW.OP_LOAN_01_SUM WHERE AS_OF_DT = TO_DATE('$h1','YYYY-MM-DD') ".$where." ";
        //var_dump($data); die();
        return $this->db_ora->query($data)->result();
    }

    function Fdr($user_type,$cabang,$area,$region,$h1,$h_1)
    {
        if($user_type == 'CABANG'){
            $where = " AND FLAG = '4' and CO_CD = '$cabang' ";
        }elseif ($user_type == 'AREA') {
            $where = " AND FLAG = '3' and CO_CD = '$area' ";
        }elseif ($user_type == 'REGION') {
            $where = " AND FLAG = '2' and CO_CD = '$region' ";
        }else{
            $where = " AND FLAG = '1'";
        }

        $data = "SELECT FDR FROM EDW.OP_FDR WHERE AS_OF_DT = TO_DATE('$h_1','YYYY-MM-DD') ".$where." " ;
        //var_dump($data); die();
        return $this->db_ora->query($data)->result();


        // $data = "SELECT ROUND((A.OS / B.DPK) * 100,2) FDR FROM
        // (SELECT SUM(SISA_POKOK) OS FROM EDW.OP_LOAN_01 OL WHERE TO_CHAR(AS_OF_DT,'YYYY-MM-DD') = '$h1' AND PF_NPF <> '-1' ".$where." ) A
        // ,
        // (SELECT SUM(SALDO) DPK FROM EDW.OP_DPK_01 O WHERE TO_CHAR(AS_OF_DT,'YYYY-MM-DD') = '$h_1' AND JENIS <> '-1' ".$where." ) B ";
        // return $this->db_ora->query($data)->row_array();
    }
}
