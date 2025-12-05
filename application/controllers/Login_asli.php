<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {
	function __construct(){
		parent::__construct();
	
		if($this->session->userdata('status') == "login"){
                    // return $this->Chek();

			redirect(base_url("Utama"));
            // header(string)
            // exit();
			// $this->session->sess_destroy();
                // return $this->session_chek($session_data,$userid);
            // $a['output'] = '200';  
            // $a['icon'] = 'success';  
            // $a['title'] = 'Login Sukses!';  
            // echo json_encode($a);
            // exit();
		}
	}
    public function index()
    {
        $this->load->view('componen/v_login');
    }


    public function Chek(){
        $this->load->model('Model_login');
        $this->load->model('model_chart');
        $email = $this->input->post('email').'@bankbsi.co.id';
        $password = $this->input->post('password');
        $cek = $this->Model_login->cek_login($email);
        $cek_mis = $this->Model_login->cek_mis($email);
        $userid = explode('@', $email);
        if(!empty($cek)){
            foreach($cek as $user) {
    			if($user->AKSES_CD == '201'){
    				$a['output'] = $user->AKSES_CD;  
    				$a['icon'] = 'warning';  
            		$a['title'] = strtoupper('Usermu Tidak Memiliki Akses!');
		            $a['text'] = 'Silahkan Hubungi Ciso Untuk Melakukan Update Data';  
    				$a['email'] = $email;  
					$this->session->sess_destroy();
    			}elseif ($user->IS_ACTIVE == '0' || $user->END_DT < $user->TODAY || $user->START_DT > $user->TODAY) {
                    $a['output'] = '201';  
                    $a['icon'] = 'warning';  
                    $a['title'] = strtoupper('Usermu Sedang Tidak Aktif !');
                    $a['text'] = 'Silahkan Hubungi Ciso Untuk Melakukan Reactivasi';  
                    $a['email'] = $email;  
                }else{
    				 $session_data = array(
                    	'email'  => trim($email),
                    	'role_id'  => trim($user->ROLE_ID),
                    	'name'  => trim($user->NAME),
                    	'divisi'  => trim($user->DIVISI),
                    	'user_type'  => strtoupper(trim($user->USER_TYPE)),
                    	'akses_cd'  => trim($user->AKSES_CD),
                    	'branch_cd'  => trim($user->BRANCH_CD),
                    	'area'  => trim($user->AREA),
                    	'region_cd'  => trim($user->REGION_CD),
                        'nama_kantor'  =>trim($user->NAMA_KANTOR),
                        'ABL'  => '',//trim($labelinD->ABL),
                        'H_1'  => '',//trim($labelinD->H_1),
                        'H_2'  => '',//trim($labelinD->H_2),
                        'HL_1'  => '',//trim($labelinL->H_1),
                        'HL_2'  => '',//trim($labelinL->H_2),
                        'OS' => '1',//$os,
                        'FDR' => '1',//$fdr,
                        'CASA' => '1',//$casa,
                        'NPF' => '1',//$npf,
                    	'status'  => 'login'
                	);
                     // var_dump($session_data);
	        		return $this->get_ldap($email,$password,'1',$session_data);
    			}
    			
	            echo json_encode($a);
            }
        } else {
             if(!empty($cek_mis)){
                foreach($cek_mis as $user) {
                    if($user->user_desc == 'CABANG'){
                           $session_data = array(
                            'email'  => trim($email),
                            'role_id'  => '2',
                            'name'  => trim($user->name),
                            'divisi'  => 'MIGRASI',
                            'user_type'  => strtoupper(trim($user->user_desc)),
                            'akses_cd'  => '200',
                            'branch_cd'  => trim($user->branch_cd),
                            'area'  =>  'MIGRASI',
                            'region_cd'  =>  'MIGRASI',
                            'nama_kantor'  => 'MIGRASI',
                            'status'  => 'migrasi'
                        );
                        return $this->get_ldap($email,$password,'2',$session_data);
                    }else{
                        $a['output'] = '201';  
                        $a['icon'] = 'warning';  
                        $a['title'] = strtoupper('Email Atau Password Salah!');  
                        $a['text'] = 'Silahkan Perhatikan Kembali!';  
                        $this->session->sess_destroy();
                        echo json_encode($a);
                    }

                }
             }else{
                $a['output'] = '201';  
                $a['icon'] = 'warning';  
                $a['title'] = strtoupper('Email Atau Password Salah!');  
                $a['text'] = 'Silahkan Perhatikan Kembali!';  
                $this->session->sess_destroy();
                echo json_encode($a);

             }
           
        }
    }
   
   public function cek_userid_old($email)
   {
        $cek = $this->Model_login->cek_login($email);
        $userid = explode('@', $email);
        if(!empty($cek)){

            foreach($cek as $user) {
                
                if($user->AKSES_CD == '201'){
                    $a['output'] = $user->AKSES_CD;  
                    $a['icon'] = 'warning';  
                    $a['title'] = 'Usermu Tidak Memiliki Akses!';
                    $a['text'] = 'Silahkan Hubungi Ciso Untuk Melakukan Update Data';  
                    $a['email'] = $email;  
                    $this->session->sess_destroy();
                }
            }
        }
   }
   public function get_ldap($email,$password,$session,$session_data)
   {
            error_reporting(0);
            $userid = explode('@', $email); 
            $passldap = $password;
            $username = $userid[0];
            $userbsi = "bankbsi\\".$username;
            $conn_bsi = ldap_connect('10.0.1.201', 389); 
            $auth_bsi = ldap_bind($conn_bsi, $userbsi, $passldap);
            // var_dump($auth_bsi);die();
            // $userbsm = "syariahmandiri\\".$username;
            // $conn_bsm = ldap_connect('10.1.70.41', 389); 
            // $auth_bsm = ldap_bind($conn_bsm, $userbsm, $passldap);
      
                if ($auth_bsi==TRUE) { 
                    if($session == '1'){
                     return $this->session_chek($session_data,$userid);
                    }else{
                        $this->load->model('Model_login');
                        $this->session->set_userdata($session_data);
                        $a['output'] = '203';  
                        $a['icon'] = 'success';  
                        $a['title'] = 'Login Sukses!';  
                        $a['email'] = $email; 
                        // $this->Model_login->trac_in('Login');                    
                        // $this->Model_login->last_login();                   
                        echo json_encode($a);
                    }
                } else { 
                    $a['output'] = $output;  
                    $a['icon'] = 'warning';  
                    $a['title'] = 'Email Atau Password Salah!';  
                    $a['text'] = 'Silahkan Coba Lagi!';  
                    $this->session->sess_destroy();
                    echo json_encode($a);
                }
   }
   public function Auth($email,$password,$session,$session_data){
   			$email = $email;
            $userid = explode('@', $email); 
        	$password = $password;
        	$session = $session;
		   	
            // $userid = $this->input->post('userid');
            // $password = openssl_encrypt(trim($password), 'AES-128-CBC', 'Bsi12345678910',0,'1234567891011121');
            $password = sha1(trim($password));
            // $session = $this->input->post('session');
            $param = 'http://10.0.16.242/ldap.php?userid='.$userid[0].'&password='.$password.'&session='.$session;


        	// $param = 'http://10.0.16.242/api/ldap.php?userid='.$userid[0].'&password='.$password.'&session='.$session;
            echo  $param;die();
        	$ch = curl_init();
        	curl_setopt($ch, CURLOPT_URL, $param);


        	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        	curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML,like Gecko) Chrome/27.0.1453.94 Safari/537.36");
        	curl_setopt($ch, CURLOPT_HEADER, 0);
        	curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        	curl_setopt($ch, CURLOPT_TIMEOUT, 100);

        	$output = curl_exec($ch);

        	if (curl_exec($ch) === false) {
        		$message = 'CURL error : ' . curl_error($ch);

        		$this->actionLog($message);
        	}

        	curl_close($ch);
        	// echo $output;
        	if ($output == '200') {
        		return $this->session_chek($session_data,$userid);
        	}else{
        		$a['output'] = $output;  
            	$a['icon'] = 'warning';  
            	$a['title'] = 'Email Atau Password Salah!';  
            	$a['text'] = 'Silahkan Coba Lagi!';  
				$this->session->sess_destroy();
	        	echo json_encode($a);
        	}

    }
    function session_chek($session_data,$email){
    
                $this->load->model('Model_login');
				$this->session->set_userdata($session_data);
    			$a['output'] = '200';  
    			$a['icon'] = 'success';  
            	$a['title'] = 'Login Sukses!';  
    			$a['email'] = $email;  
                $this->Model_login->trac_in('Login');                    
				$this->Model_login->last_login();					
	            echo json_encode($a);
    }

}