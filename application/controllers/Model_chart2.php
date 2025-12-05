<?php
class Model_chart extends CI_Model
{
    // function Os_by_akad()
    // {
    //     $this->db->group_by('akad');
    //     $this->db->select('akad');
    //     $this->db->select("sum(os_lastyear)/1000000000 as os");
    //     return $this->db->from('loan_os')
    //         ->get()
    //         ->result();
    // }

    function Porto_dpk_h1()
    {
        //$h1 = date('Y-m-d') - 1;
        $ignore = array('-1');
        $this->db->group_by("jenis");
        $this->db->order_by("jenis");
        $this->db->select("jenis");
        $this->db->where("as_of_dt", "2022-12-07");
        $this->db->where_not_in('jenis', $ignore);
        $this->db->select("round(sum(saldo)/1000000000) as h1");
        return $this->db->from("op_dpk_01")
            ->get()
            ->result();
    }

    function Porto_dpk_h2()
    {
        //$h1 = date('Y-m-d') - 1;
        $ignore = array('-1');
        $this->db->group_by("jenis");
        $this->db->order_by("jenis");
        $this->db->select("jenis");
        $this->db->where("as_of_dt", "2022-12-06");
        $this->db->where_not_in('jenis', $ignore);
        $this->db->select("round(sum(saldo)/1000000000) as h2");
        return $this->db->from("op_dpk_01")
            ->get()
            ->result();
    }

    function Porto_dpk_lm()
    {
        //$h1 = date('Y-m-d') - 1;
        $ignore = array('-1');
        $this->db->group_by("jenis");
        $this->db->order_by("jenis");
        $this->db->select("jenis");
        $this->db->where("as_of_dt", "2022-11-30");
        $this->db->where_not_in('jenis', $ignore);
        $this->db->select("round(sum(saldo)/1000000000) as lm");
        return $this->db->from("op_dpk_01")
            ->get()
            ->result();
    }

    function Porto_dpk_tabungan()
    {
        //$h1 = date('Y-m-d') - 1;
        $this->db->group_by("as_of_dt");
        $this->db->order_by("as_of_dt");
        $this->db->select("as_of_dt");
        $this->db->where('jenis', 'Tabungan');
        $this->db->where("as_of_dt >=", "2022-11-07");
        $this->db->where("as_of_dt <=", "2022-12-07");
        $this->db->select("round(sum(saldo)/1000000000) as saldo");
        return $this->db->from("op_dpk_01")
            ->get()
            ->result();
    }

    function Porto_saldo_tabungan()
    {
        //$h1 = date('Y-m-d') - 1;
        $this->db->where('jenis', 'Tabungan');
        $this->db->where("as_of_dt =", "2022-12-07");
        $this->db->select("round(sum(saldo)/1000000000) as saldo");
        return $this->db->from("op_dpk_01")
            ->get()
            ->result();
    }

    function Porto_dpk_giro()
    {
        //$h1 = date('Y-m-d') - 1;
        $ignore = array('-1');
        $this->db->group_by("as_of_dt");
        $this->db->order_by("as_of_dt");
        $this->db->select("as_of_dt");
        $this->db->where('jenis', 'Giro');
        $this->db->where("as_of_dt >=", "2022-11-07");
        $this->db->where("as_of_dt <=", "2022-12-07");
        $this->db->select("round(sum(saldo)/1000000000) as saldo");
        return $this->db->from("op_dpk_01")
            ->get()
            ->result();
    }

    function Porto_dpk_deposito()
    {
        //$h1 = date('Y-m-d') - 1;
        $ignore = array('-1');
        $this->db->group_by("as_of_dt");
        $this->db->order_by("as_of_dt");
        $this->db->select("as_of_dt");
        $this->db->where('jenis', 'Deposito');
        $this->db->where("as_of_dt >=", "2022-11-07");
        $this->db->where("as_of_dt <=", "2022-12-07");
        $this->db->select("round(sum(saldo)/1000000000) as saldo");
        return $this->db->from("op_dpk_01")
            ->get()
            ->result();
    }

    function Tabungan()
    {
        $data = "select round(sum(saldo)/1000000000) tabungan
        from op_dpk_01 od where as_of_dt = '2022-12-07' and jenis = 'Tabungan' ";
        return $this->db->query($data)->row_array();
    }

    function TabunganH2()
    {
        $data = "select round(sum(saldo)/1000000000) tabungan
        from op_dpk_01 od where as_of_dt = '2022-12-06' and jenis = 'Tabungan' ";
        return $this->db->query($data)->row_array();
    }

    function Deposito()
    {
        $data = "select round(sum(saldo)/1000000000) deposito
        from op_dpk_01 od where as_of_dt = '2022-12-07' and jenis = 'Deposito'";
        return $this->db->query($data)->row_array();
    }

    function DepositoH2()
    {
        $data = "select round(sum(saldo)/1000000000) deposito
        from op_dpk_01 od where as_of_dt = '2022-12-06' and jenis = 'Deposito'";
        return $this->db->query($data)->row_array();
    }

    function Giro()
    {
        $data = "select round(sum(saldo)/1000000000) giro
        from op_dpk_01 od where as_of_dt = '2022-12-07' and jenis = 'Giro'";
        return $this->db->query($data)->row_array();
    }

    function GiroH2()
    {
        $data = "select round(sum(saldo)/1000000000) giro
        from op_dpk_01 od where as_of_dt = '2022-12-06' and jenis = 'Giro'";
        return $this->db->query($data)->row_array();
    }


    function Porto_loan_h1()
    {
        $data = "select lob as akad, round(sum(sisa_pokok)) as h1 from op_loan_01 ol 
        where as_of_dt = '2022-12-07' group by lob order by sum(sisa_pokok) desc,  lob";
        return $this->db->query($data)
            ->result();
    }

    function Porto_loan_h2()
    {
        $data = "select lob as akad , round(sum(sisa_pokok)) as h2 from op_loan_01 ol 
        where as_of_dt = '2022-11-30' group by lob order by sum(sisa_pokok) desc, lob ";
        return $this->db->query($data)
            ->result();
    }

    function Npf()
    {
        $data = "select round ((a.os_npf / b.os) * 100,2) npf from
        (select sum(sisa_pokok) os_npf from op_loan_01 ol 
        where as_of_dt = '2022-12-07' and pf_npf = 'NPF') a
        ,
        (select sum(sisa_pokok) os from op_loan_01 ol 
        where as_of_dt = '2022-12-07') b";
        return $this->db->query($data)->row_array();
    }

    function Npf_akad()
    {
        $data = "select a.akad , case when b.os > 0 then round ((a.os_npf / b.os) * 100,2) else 0 end npf from
        (select lob as akad , round(sum(sisa_pokok)) as os_npf from op_loan_01 ol 
        where as_of_dt = '2022-12-07' and pf_npf = 'NPF' group by lob ) a 
        left join 
        (select lob as akad , round(sum(sisa_pokok)) as os from op_loan_01 ol 
        where as_of_dt = '2022-12-07' group by lob ) b
        on a.akad = b.akad";
        return $this->db->query($data)->result();
    }

    function Casa()
    {
        $data = "select round(sum(case when jenis in ('Tabungan', 'Giro') then saldo else 0 end) / sum(saldo) * 100,2) casa
        from op_dpk_01 od where as_of_dt = '2022-12-07' ";
        return $this->db->query($data)->row_array();
    }

    function Fdr()
    {
        $data = "select round((a.os / b.dpk) * 100,2) fdr from
        (select sum(sisa_pokok) os from op_loan_01 ol where as_of_dt = '2022-12-07') a
        ,
        (select sum(saldo) dpk from op_dpk_01 o where as_of_dt = '2022-12-07') b ";
        return $this->db->query($data)->row_array();
    }
}
