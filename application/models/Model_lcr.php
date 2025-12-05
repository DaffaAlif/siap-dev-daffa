<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Model_lcr extends CI_model
{
	 
	function __construct()
    {
        parent::__construct();
        
        //load our second db and put in $db2
        $this->db_ora = $this->load->database('misdb', TRUE);
        $this->dbdlt = $this->load->database('dbdlt', TRUE);
        $this->dbdwh = $this->load->database('dbdwh', TRUE);
    }
	
	public function insertSetting($data) {
       
        $insert_data = [
                'ID_SETTING' => $data['id_setting'],
                'SALDO_LPS' => $data['saldo_lps'],
                'NASABAH_UMKM' => $data['nasabah_umkm'],
                'NASABAH_KORPORASI1' => $data['nasabah_korporasi1'],
                'NASABAH_KORPORASI2' => $data['nasabah_korporasi2'],
                'DM_ORG_SIM_STABIL' => $data['orgsimpananstabil'],
                'DM_ORG_SIM_TDK_STABIL' => $data['orgsimpanantidakstabil'],
                'DM_UMKM_SIM_STABIL' => $data['umkmsimpananstabil'],
                'DM_UMKM_SIM_TDK_STABIL' => $data['umkmsimpanantidakstabil'],
                'DM_CP_OP_LPS' => $data['corpopslps'],
                'DM_CP_OP_NONLPS' => $data['corpopstidaklps'],
                'DM_CP_NOP_LPS' => $data['corplps'],
                'DM_CP_NOP_NONLPS' => $data['corpnonlps'],
                'DM_CP_NOP_ENTITAS' => $data['corpnonentitas'],
                'DM_TRADE_FINANCE' => $data['kontrade'],
                'TB_ORG_SIM_STABIL' => $data['orgsimpananstabil2'],
                'TB_ORG_SIM_TDK_STABIL' => $data['orgsimpanantidakstabil2'],
                'TB_UMKM_SIM_STABIL' => $data['umkmsimpananstabil2'],
                'TB_UMKM_SIM_TDK_STABIL' => $data['umkmsimpanantidakstabil2'],
                'TB_CP_OP_LPS' => $data['corpopslps2'],
                'TB_CP_OP_NONLPS' => $data['corpopstidaklps2'],
                'TB_CP_NOP_LPS' => $data['corplps2'],
                'TB_CP_NOP_NONLPS' => $data['corpnonlps2'],
                'TB_CP_NOP_ENTITAS' => $data['corpnonentitas2'],
                'TB_TRADE_FINANCE' => $data['kontrade2']
            ];

            // Insert data into the table
        // $result = $this->dbexacc->insert('EDW.LCR_SETTING', $insert_data);
        $start_date = date('d-m-Y'); 
        
        // Set data biasa
        $this->dbdwh->set($insert_data);

        // Set tanggal dengan ekspresi SQL TO_DATE
        $this->dbdwh->set('START_DATE', "TO_DATE('$start_date', 'DD-MM-YYYY')", false);
        
        $this->dbdwh->insert('EDW.LCR_SETTING');
    }

    function set_end_date(){
        $query = "
        SELECT a.ID_SETTING FROM edw.LCR_SETTING a
        WHERE a.END_DATE IS NULL
        ";

        $res = $this->dbdwh->query($query)->result();
        $id_setting = $res[0]->ID_SETTING;
       
        $sql = "
        UPDATE edw.LCR_SETTING
        SET end_date = to_date(to_char(SYSDATE, 'YYYY-MM-DD'), 'YYYY-MM-DD')
        WHERE id_setting = '$id_setting'
        ";

        return $this->dbdwh->query($sql);
    }

    function get_ccy(){
        $query = "SELECT 
                    distinct
                    a.jenis_valuta
                    FROM edw.lcr_syariah a
                ";
        $res = $this->dbdwh->query($query)->result();
        return $res;
    }

    function get_lcr_daily($awal, $akhir, $valuta){
        $query ="SELECT 
                    *
                    FROM edw.lcr_syariah a
                    WHERE a.AS_OF_DATE BETWEEN TO_DATE('$awal', 'YYYY-MM-DD') AND TO_DATE('$akhir', 'YYYY-MM-DD') AND a.jenis_valuta = '$valuta'
                ";
        $res = $this->dbdwh->query($query)->result();
        return $res;
    }

    function get_lcr_setting(){
        $query = "SELECT 
            a.SALDO_LPS,
            a.NASABAH_UMKM,
            a.NASABAH_KORPORASI1,
            a.NASABAH_KORPORASI2,
            a.DM_ORG_SIM_STABIL,
            a.DM_ORG_SIM_TDK_STABIL,
            a.DM_UMKM_SIM_STABIL,
            a.DM_UMKM_SIM_TDK_STABIL,
            a.DM_CP_OP_LPS,
            a.DM_CP_OP_NONLPS,
            a.DM_CP_NOP_LPS,
            a.DM_CP_NOP_NONLPS,
            a.DM_CP_NOP_ENTITAS,
            a.DM_TRADE_FINANCE,
            a.TB_ORG_SIM_STABIL,
            a.TB_ORG_SIM_TDK_STABIL,
            a.TB_UMKM_SIM_STABIL,
            a.TB_UMKM_SIM_TDK_STABIL,
            a.TB_CP_OP_LPS,
            a.TB_CP_OP_NONLPS,
            a.TB_CP_NOP_LPS,
            a.TB_CP_NOP_NONLPS,
            a.TB_CP_NOP_ENTITAS,
            a.TB_TRADE_FINANCE,
            TO_CHAR(a.START_DATE, 'DD-MM-YY') AS start_date,
            CASE 
                WHEN a.END_DATE IS NULL THEN 'Present'
                ELSE TO_CHAR(a.END_DATE, 'DD-MM-YY')
            END end_date
            FROM edw.lcr_setting a
            WHERE a.END_DATE is NULL";
        $res = $this->dbdwh->query($query)->result();
        return $res;
    }
}