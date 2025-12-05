<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ifois extends CI_Controller{
//	alamsyah.akbar
	function __construct()
	{
		parent::__construct();
		$this->load->model('Model_ifois');
		$this->load->library('encrypt');
		$this->load->helper('download');
		$this->load->model('model_users');
		$this->load->model('Model_login');
		$flagmenu = explode('-', $this->input->get('flag'));
		$this->flagmenu =  $flagmenu[0];
		$this->tokenmenu =  $this->input->post('token');

		$id = substr($this->input->get('id'), 3,10) ;

		$cek = $this->Model_login->cek_menu($id)->result();
		$url =  substr($this->input->get('token'),5,3); // ambil url yang berada di token
		$uri_seg = explode('/', str_replace('/index.php/', '', $_SERVER['PHP_SELF'])); 
		$uri_seg = substr(sha1($uri_seg[0]),0,3); //ambil url yang berada di url segment

        if(!empty($cek)){
            foreach($cek as $user) {
            	$uri = explode('/', $user->URL); 
            	$uri = substr(sha1($uri[0]),0,3); // chek URL yang di encript
            	$active = substr(sha1($user->IS_ACTIVE),0,3); // chek menu apakah aktif atau tidak
				if($uri == $url && $uri_seg == $url  && $id == $user->MENUID){
                    return $this->cek_menu($active); // jika memenuhi kriteria , maka akan di chek menunya aktif atau tidak pada cek_menu
				} else{
					redirect('Error');
				}            	
            }
        }else{
			redirect('Error');
        }

	}
	function cek_menu($active){
		if(substr(sha1(1), 0,3) != $active){
			redirect('Maintenance'); // jika menu tidak aktif, maka akan di alihkan ke halaman maintenance
		}else{
			echo "";
		}
	}
	function ucup()
	{
		echo "hai";
	}

	function rincian()
	{
		
		$data['kap'] =$this->Model_ifois->cek_data_kap()->row();
		$data['agunan'] =$this->Model_ifois->cek_data_agunan()->row();
		$data['tigakap'] =$this->Model_ifois->tiga_kap();
		$data['tigaagu'] =$this->Model_ifois->tiga_agu();
		$data['list_menu'] = $this->model_users->get_list_menu();

		$this->load->view('Pages/v_ifois_rincian', $data);
	}

	function loadkap($q)
	{
		$field1=$this->encrypt->decode($q);
		if(file_exists('./assets/pdi/ifois/data_loan/'.$field1)) {
			$this->Model_login->trac_in('Download '.$field1.''); 
			force_download('./assets/pdi/ifois/data_loan/'.$field1, NULL);
		} else {
			echo "<script>alert('Gagal Download, File Belum Tersedia'); history.go(-1);</script>";
		}
	}

	function loadagunan($q)
	{
		$field1=$this->encrypt->decode($q);
		if(file_exists('./assets/pdi/ifois/data_coll/'.$field1)) {
			$this->Model_login->trac_in('Download '.$field1); 
			force_download('./assets/pdi/ifois/data_coll/'.$field1, NULL);
		} else {
			echo "<script>alert('Gagal Download, File Belum Tersedia'); history.go(-1);</script>";
		}
	}

//	function loanmanual()
//	{
//		$data['loog'] =$this->Model_ifois->loan_manual_log()->row();
//		$data['loan'] =$this->Model_ifois->loan_manual();
//		$data['list_menu'] = $this->model_users->get_list_menu();
//		$this->load->view('Pages/v_ifois_loanmanual',$data);
//	}
//	function prosesloanmanual()
//	{
//		$ran=shell_exec("chmod +x /var/www/html/iam/assets/pdi/fog_loan_manual/job_loan_manual_fog.sh");
//		$run=shell_exec('sh /var/www/html/iam/assets/pdi/fog_loan_manual/job_loan_manual_fog.sh');
//		if($ran&&$run)
//		{ echo "<script>alert('Berhasil Proses Sinkronisasi Data'); location.href=('loanmanual');< /script>";
//		} else
//		{ echo "<script>alert('Gagal Proses Sinkronisasi Data'); location.href=('loanmanual');< /script>";
//		}
//	}

	
}
