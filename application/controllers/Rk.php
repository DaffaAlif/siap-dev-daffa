<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rk extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		$this->load->model('model_chart');
		$this->load->model('model_users');
		$this->load->model('Model_login');
		$this->load->library('encrypt');
		// $flagmenu = explode('-', $this->input->get('flag'));
		// $this->flagmenu =  $flagmenu[0];
		$this->tokenmenu =  $this->input->get('token');

		$id = substr($this->input->get('id'), 3,10) ;
		$cek = $this->Model_login->cek_menu($id)->result();
		$url =  substr($this->input->get('token'),5,3); // ambil url yang berada di token
		$uri_seg = explode('/', str_replace('/index.php/', '', $_SERVER['PHP_SELF'])); 
		// var_dump($uri_seg);die();
		$uri_seg = substr(sha1($uri_seg[0]),0,3); //ambil url yang berada di url segment

		// var_dump($id);die();
        if(!empty($cek)){
            foreach($cek as $user) {
            	$uri = explode('/', $user->URL); 
            	$uri = substr(sha1($uri[0]),0,3); // chek URL yang di encript
            	$active = substr(sha1($user->IS_ACTIVE),0,3); // chek menu apakah aktif atau tidak
				if($uri == $url && $uri_seg == $url  && $id == $user->MENUID){
                    return $this->cek_menu($active); // jika memenuhi kriteria , maka akan di chek menunya aktif atau tidak pada cek_menu
				} else{
					// echo 'uri :'.$user->URL.'<br>';
					// echo 'uri seg :'.$uri_seg.'<br>';
					// echo 'id :'.$id.'<br>';
					// echo 'MENUID :'.$user->MENUID.'<br>';
					// echo 'url : '.$url;die();
					redirect('Error');
				}            	
            }
        }else{
			redirect('Error');
        }

	}
	function cek_menu($active){
		if(substr(sha1(1), 0,3) != $active){
			// echo $this->flagmenu;die();
			redirect('Maintenance'); // jika menu tidak aktif, maka akan di alihkan ke halaman maintenance
		}else{
			echo "";
		}
	}

	function bris()
	{
		$data['list_menu'] = $this->model_users->get_list_menu();
		$this->load->view('Pages/v_rk_bris',$data);
	}
		function bsi()
	{
		$data['list_menu'] = $this->model_users->get_list_menu();
		$this->load->view('Pages/v_rk_bsi',$data);
	}
		function bnis()
	{
		$data['list_menu'] = $this->model_users->get_list_menu();
		$this->load->view('Pages/v_rk_bnis',$data);
	}
		function get_data_bnis()
	{
			$url = "https://10.0.17.182/ranu/index.php/c_rek_koran/result";
			$param = $url;
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $param);
			$post = [
			    'simpan' => $_POST['simpan'],
			    'tgl_aw' => $_POST['tgl_aw'],
			    'tgl_aw' => $_POST['tgl_aw'],
			    'tgl_ak' => $_POST['tgl_ak'],
			    'id_number' => $_POST['id_number'],
			    'tipe' => $_POST['tipe'],
			];
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML,like Gecko) Chrome/27.0.1453.94 Safari/537.36");
			curl_setopt($ch, CURLOPT_HEADER, 0);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_TIMEOUT, 100);
			curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));

			$output = curl_exec($ch);
			echo $output;
	}

		function cek_bsi(){
	        	$this->load->model('Model_dpk');
	        	$norek = $_POST['norek'];
			    $tanggal =  $_POST['tanggal'];
			    $tanggal2 = $_POST['tanggal2'];
    		    $data = $this->Model_dpk->cek_rk($norek)->result();
    		    if($norek == '' || $norek == null){
    		    	$a['result'] = '201';
					$a['message'] = '<b>Nomor Rekening Tidak Boleh Kosong!</b>';
					echo json_encode($a);
    		    }else{
    		    	if(count($data) > 0){
    		    		return $this->get_data_bsi($tanggal,$tanggal2,$norek);
						exit();
    		    	}else{
    		    		$a['result'] = '201';
    		    		$a['message'] = '<b>Nomor Rekening <i style="color:red">'.$norek.'</i> Tidak Di Temukan, Kemungkinan Termasuk Rekening <i style="color:red">CONFIDENTIAL</i> Atau Rekening <i style="color:red">PRIORITY</i>';
    		    		echo json_encode($a);
    		    	}
    		    }
		}

		function get_data_bsi($tanggal,$tanggal2,$norek)
	{
			$email = $this->session->userdata('email');
			$email = explode('@', $email);
			$userid =  $email[0];
			$url = base_url()."bsi/cek?".$_SERVER['QUERY_STRING'];
			$param = $url;
			// echo $param;die();
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $param);
			$post = [
			    'norek' => $norek,
			    'tanggal' => $tanggal,
			    'tanggal2' => $tanggal2,
			    'username' => $userid,
			];
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML,like Gecko) Chrome/27.0.1453.94 Safari/537.36");
			curl_setopt($ch, CURLOPT_HEADER, 0);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_TIMEOUT, 100);
			curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));

			$output = curl_exec($ch);
			echo $output;
	}


	// 
		function uri_bris()
	{
	     $this->load->library('encrypt');
		$email = $this->session->userdata('email');
    	 $uri = "?".$_SERVER['QUERY_STRING'];
			$email = explode('@', $email);
			$userid =  $email[0];
			$url = base_url()."bris".$uri.'&key='.$this->encrypt->encode($userid);

			// $url = "https://10.0.1.137/cuci/rekor/index/".$userid;
			$param = $url;
			// echo $url;die();
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $param);
			$post = [
			    'token' => $_GET['token'],
			];

			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML,like Gecko) Chrome/27.0.1453.94 Safari/537.36");
			curl_setopt($ch, CURLOPT_HEADER, 0);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_TIMEOUT, 100);
			curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));


			$output = curl_exec($ch);
			echo $output;

	}

			function uri_bsi()
	{
	     $this->load->library('encrypt');
    	 $uri = "?".$_SERVER['QUERY_STRING'];

		$email = $this->session->userdata('email');
			$email = explode('@', $email);
			$userid =  $email[0];

			$url = base_url()."bsi".$uri.'&key='.$this->encrypt->encode($userid);
			$param = $url;
			// echo $param;die();
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, $param);
	
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML,like Gecko) Chrome/27.0.1453.94 Safari/537.36");
			curl_setopt($ch, CURLOPT_HEADER, 0);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_TIMEOUT, 100);

			$output = curl_exec($ch);
			echo $output;

	}
			function uri_bnis()
	{
    	 	$uri = "?".$_SERVER['QUERY_STRING'];
			$email = $this->session->userdata('email');
			$email = explode('@', $email);
			$userid =  $email[0];
			// $url = "http://10.0.17.182/ranu/index.php".$uri;
			$url = "https://10.0.17.182/rekorbnis-bsi/index.php/mis/index2";


				$ch = curl_init(); 
			curl_setopt($ch, CURLOPT_URL, $url);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);  
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
			curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML,like Gecko) Chrome/27.0.1453.94 Safari/537.36");
			curl_setopt($ch, CURLOPT_HEADER, 0);
			curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			curl_setopt($ch, CURLOPT_TIMEOUT, 100);
	
			$output = curl_exec($ch); 
			curl_close($ch);      
			echo $output;

	}

}
