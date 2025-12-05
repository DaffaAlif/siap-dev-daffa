<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {
 function __construct(){
  parent::__construct();
  if($this->session->userdata('status') == "login"){
   redirect(base_url("Utama"));
  }
 }
    public function index()
    {
        $this->load->view('componen/v_login');
    }

   public function chek()
   {

    $email = 'ven.muhammadhasbi@bankbsi.co.id'; //str_ireplace('@bankbsi.co.id', '', $this->input->post('email')).'@bankbsi.co.id'; 
    $password = $this->input->post('password');

    // $email = 'yusmitha.oktaviana@bankbsi.co.id';
    // $password = 'Jakartabersih12#';

    // $email =  str_ireplace('@bankbsi.co.id', '', 'dika.fahrozy').'@bankbsi.co.id';
    // $password = 'Jakartacerah123!';

    // $email = 'dika.fahrozy@bankbsi.co.id'; //$this->input->post('email').'@bankbsi.co.id';
    // $password = 'Jakartacerah123!'; //$this->input->post('password');


    // $email = 'ranu.pirmansyah@bankbsi.co.id'; //$this->input->post('email').'@bankbsi.co.id';
    // $password = 'Jakartabersih2025!!'; //$this->input->post('password');

    // $email = 'ven.alwani@bankbsi.co.id';
    // $password = 'Jakartamacet123#';

    // $email = 'alamsyah.akbar@bankbsi.co.id';
    // $password = 'Gober!@#$%^7890';

    // $email = 'ven.muhammadhasbi@bankbsi.co.id';
    // $password = 'Semangatkita123#';

    error_reporting(0);

    
    $userid = explode('@', $email); 
    $passldap = $password;
    $username = $userid[0];


            $session_data = array(
            'email'  => 'ven.muhammadhasbi',
            'role_id'  => '2',
            'name'  => 'Muhammad Hasbi',
            'divisi'  => 'MIS',
            'user_type'  => 'KP',
            'akses_cd'  => '200',
            'branch_cd'  => 'ID0010001',
            'area'       => 'ID0010001',
            'region_cd'  => '98',
            'nama_kantor'=> '',
            'jabatan_nm' => 'VENDOR',
            'jabatan_cd' => 'VEN231062',
            'employeeid' => 'VEN231062',
            'ip_address' => trim($_SERVER['REMOTE_ADDR']),
            'status'  => 'login'
        );
        return $this->chek_session($session_data,$userid);    

    }


    function getstatus($tanggal_batas){
      // $tanggal_batas = $tanggal_batas;
      $tanggal_hari_ini = date('Y-m-d');

      if (strtotime($tanggal_batas) < strtotime($tanggal_hari_ini)) {
        $status = 'Tidak Aktif';
      } else {
        $status = 'Aktif';
      }
      return $status;
    }
   
    function chek_session($session_data,$email){
        $this->load->model('Model_login');
        $divisi = $session_data['divisi']; 
        $jabatan_cd =  $session_data['jabatan_cd'];
        $jabatan_nm =  strtoupper($session_data['jabatan_nm']);
        $nama_kantor =  strtoupper($session_data['nama_kantor']);
        
        // var_dump($session_data);die();

        if($jabatan_nm == null && $nama_kantor == null){
            $output = 'BANK BSI';
        }elseif($jabatan_nm == null && $nama_kantor <> null){
            $output = $divisi.' - '.$nama_kantor."\r\n";
        }else if($jabatan_nm <> null && $nama_kantor <> null){
            if($jabatan_cd == $jabatan_nm){
                $output = $jabatan_cd;
            }else{
                $output = $jabatan_cd.' '.$jabatan_nm;
            }
        }else{
            $output = $divisi;
        }
// Gober!@34567890
        $cek = $this->Model_login->cek_group($divisi);
        return $this->session_susccess($session_data,$email);
        die();
        if(empty($cek)){
            $jabatan_cd =  $session_data['jabatan_cd'];          
            $jabatan_nm = $session_data['jabatan_nm'];    
             $insert =   $this->Model_login->add_group($jabatan_cd,$jabatan_nm); 
             if($insert){
                return $this->session_susccess($session_data,$email);
            }else{
               return $this->session_acess_denied($output, ' HUBUNGI ADMIN SEGRA!');
            }
        }else{
            if($cek[0]->GROP_STATUS == 1){
                $exp = $this->getstatus($cek[0]->EXP_DATE); 
                if( $exp <> 'Aktif'){
                    return $this->session_acess_denied($output, ' SUDAH KADALUARSA');
                }else if($cek[0]->GROPNAMA <> $jabatan_nm){
                    $this->Model_login->update_group($jabatan_cd,$jabatan_nm); 
                     return $this->session_susccess($session_data,$email);
                }else{
                   return $this->session_susccess($session_data,$email);
                }
            }else{
                    return $this->session_acess_denied($output, ' HUBUNGI ADMIN SEGRA');
            }
        }
    }

    function session_susccess($session_data,$email){
                $this->load->model('Model_login');
                $this->session->set_userdata($session_data);
                $a['output'] = '200';  
                $a['icon'] = 'success';  
                $a['title'] = 'Login Sukses!';  
                $a['email'] = $email;  
                $this->Model_login->trac_in('Login');                    
                $this->Model_login->last_login();    
                // var_dump($a);die();               
                echo json_encode($a);
    }

    function session_wrong_acess($output){
                $a['output'] = $output;  
                $a['icon'] = 'warning';  
                $a['title'] = 'Email Atau Password Salah!';  
                $a['text'] = 'Silahkan Coba Lagi!';  
                $this->session->sess_destroy();
                echo json_encode($a);
    }
    function session_acess_denied($output, $message){
                $a['output'] = $output;  
                $a['icon'] = 'warning';  
                $a['title'] = 'AKSES DITOLAK!';  
                $a['text'] = ''.$output.' 
<b> '.$message.' </b>';  
                $this->session->sess_destroy();
                echo json_encode($a);
    }

    function getSessionBranch($user_type,$akses_cd){
        $this->load->model('Model_branch');
        $cek = $this->Model_branch->getBranchSession($user_type,$akses_cd);
        foreach($cek->result() as $user) {
                if($user_type == 'EXCEPT'){
                    $a['BRANCH_NM']       = $user->BRANCH_NM;
                }
                $a['AREA']       = $user->AREA;
                $a['REGION_CD']  = $user->REGION_CD;
        }
         return $a;
    }

}