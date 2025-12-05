<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Model_infopajakdjp extends CI_model
{

    function __construct()
    {
        parent::__construct();
        
        //load our second db and put in $db2
        $this->db_ora = $this->load->database('misdb', TRUE);
        
        $this->dbdlt = $this->load->database('dbdlt', TRUE);
    }

    function insert_log_dlt($namafile, $tgl, $nosuratbsi, $ldap_upload, $status, $statusjob, $start_time, $stop_time, $no_djp, $nama_uploader, $jabatan_uploader){
        $query = "
            INSERT INTO DATAMART.DJP_LOG_SURAT
            (AS_OF_DT, NAMA_FILE, NO_SURAT_BSI, LDAP_UPLOADER, STATUS, STATUS_JOB, START_TIME, STOP_TIME, NO_SURAT_DJP, NAMA_UPLOADER, JABATAN_UPLOADER)
            VALUES
            (TO_DATE('$tgl', 'YYYYMMDD'),'".htmlspecialchars($namafile)."','".htmlspecialchars($nosuratbsi)."','".htmlspecialchars($ldap_upload)."','".htmlspecialchars($status)."','".htmlspecialchars($statusjob)."','".htmlspecialchars($start_time)."','".htmlspecialchars($stop_time)."','".htmlspecialchars($no_djp)."','".htmlspecialchars($nama_uploader)."','".htmlspecialchars($jabatan_uploader)."')";

        $res = $this->dbdlt->query($query);
        if($res){
            return TRUE;
        }else{
            return FALSE;
        }
    }

    function cek_no_surat_bsi_dlt(){
        $currentYear = date('Y');
        $lastDigitYear = substr($currentYear, -1);

        // Query to get the last year used from AS_OF_DT column
        $queryLastYear = "SELECT EXTRACT(YEAR FROM MAX(AS_OF_DT)) AS last_year FROM DATAMART.DJP_LOG_SURAT";
        $resLastYear = $this->dbdlt->query($queryLastYear);
        $rowLastYear = $resLastYear->row_array();
        $lastYearUsed = $rowLastYear['LAST_YEAR'];

        // Check if the table is empty
        if ($lastYearUsed === NULL) {
            $lastYearUsed = $currentYear;
        }
        
        // Check if the year has changed
        if ($currentYear != $lastYearUsed) {
            // Reset the sequence
            $queryResetSequence = "ALTER SEQUENCE DATAMART.DJP_NO_SURAT_BSI_SEQ RESTART WITH 1";
            $this->dbdlt->query($queryResetSequence);
        }

        // Get the next sequence value
        $query = "SELECT DATAMART.djp_no_surat_bsi_seq.NEXTVAL AS nextval FROM dual";
        $res = $this->dbdlt->query($query);
        if($res){
            $row = $res->row_array();
            return $row['NEXTVAL'];
        }else{
            return FALSE;
        }

    }

    function get_log_djp_dlt(){
        $query = "SELECT 
                a.AS_OF_DT,
                a.nama_file,
                a.NO_SURAT_BSI,
                a.LDAP_UPLOADER,
                a.STATUS,
                a.STATUS_JOB,
                TO_CHAR(a.start_time, 'DD-MON-YY HH.MI AM') AS start_time,
                TO_CHAR(a.stop_time, 'DD-MON-YY HH.MI AM') AS stop_time,
                a.no_surat_djp,
                a.nama_uploader,
                a.jabatan_uploader
                FROM DATAMART.djp_log_surat a";
        $res = $this->dbdlt->query($query)->result();
        return $res;
    }

}
