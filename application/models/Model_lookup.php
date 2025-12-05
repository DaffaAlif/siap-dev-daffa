<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Model_lookup extends CI_model
{
    function __construct()
    {
        parent::__construct();
        //load our second db and put in $db2
        $this->db2 = $this->load->database('db2', TRUE);
        $this->db3 = $this->load->database('misdb', TRUE);
    }

    function Oracle()
    {
        // $this->db3 = $this->load->database('misdb', TRUE);
        $data = "SELECT * FROM EDW.OP_DPK_01 WHERE ROWNUM <= 100";
        return $this->db3->query($data)->row_array();
    }

    function Ibm()
    {
        // $this->db2 = $this->load->database('db2', TRUE);
        $data = "SELECT * FROM EDW.LOOKUP_BRANCH";
        return $this->db2->query($data)->row_array();
    }
}
