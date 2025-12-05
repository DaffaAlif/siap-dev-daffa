<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bris_mis extends CI_Controller {

    	public function index()
    {	
		$this->load->library('encrypt');
		$key = $this->input->get('userid'); //'ranu.pirmansyah'; //$this->encrypt->decode($this->input->get('key'));
		// echo $key;die();
		if($key == null){
			redirect('Error');
		}
    	// $username = explode('@', $key);
    	$username = $key;
    	if($username != null){
	    	$this->load->library('session');
			$data['tanggal'] = date('m/d/Y',strtotime("-1 days"));
			$data['tanggal2'] = date('m/d/Y',strtotime("-1 days"));

	        $data['directory'] = '/siap/rek_koran_bris/' . $username . '/';
            // $data['dir5'] = $username."/file-".date('Ymd',strtotime($tanggal)).'.'.date('Ymd',strtotime($tanggal2)).'.'.$norek.".xls";

			
			// var_dump($data['directory']); die();
			
			$data['username'] = $username;
			
	        $data['name_filter'] = 'file-*';
			
			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
			<b>Data Yang Sudah Terbentuk Hanya Disimpan Selama Tiga Hari. Untuk itu Silahkan Anda Mendownloadnya Sebelum di Hapus Oleh Sistem.</b>
			</div>');
			

	        $this->load->view('rekor/bris_mis', $data);
    	}else{
    		echo "201";
    	}
    }
    	function unduh()
	{
		$this->load->helper('download');
		$this->load->library('encrypt');
		$q =  $this->uri->segment(3);
		$field1= $this->encrypt->decode(trim($q));
		$field1 = preg_replace('[^A-Za-z0-9\-]', '', $field1);
		// echo $field1;die();
		// var_dump(file_exists('../iam/'.$field1));die();
		if(file_exists('../siap/'.$field1))
			force_download($field1, NULL);
		else
			echo $field1;die();
			// echo "<script>alert('Gagal Download, File Belum Tersedia'); history.go(-1);</script>";
	}
	
	public function cek(){
		$this->load->library('encrypt');
        $norek = trim($this->input->post('norek'));
        $userid = trim($this->input->post('userid'));
      //  $username = explode('@', $this->session->userdata('email'));
    	$username =  $userid; //'ranu.pirmansyah'; //$username[0];
        $tanggal = $this->input->post('tanggal');
        $tanggal2 = $this->input->post('tanggal2');
        $mnugrp = $this->input->post('mnugrp');
        $val_date1 = strtotime($tanggal);
		$val_date2 = strtotime($tanggal2);
		$datediff = $val_date2 - $val_date1;
		// 20200101.20200101..MUTASIREKENINGLEGACY..1047881923

		$dir1 = "/var/www/html/siap/rek_koran_bris/".$username."/file-".date('Ymd',strtotime($tanggal)).'.'.date('Ymd',strtotime($tanggal2)).'.'.$norek.".xls"; 
		$dir2 = "/var/www/html/siap/rek_koran_bris/".$username."/".date('Ymd',strtotime($tanggal)).".".date('Ymd',strtotime($tanggal2)).".MUTASIREKENINGLEGACY.".$norek.".PROSES.xls"; 
		// $dir2 = "/var/www/html/siap/rek_koran_bris/".$username."/".date('Ymd',strtotime($tanggal)).".".date('Ymd',strtotime($tanggal2)).".PROSES.GENERATE.REKENING.KORAN.".$norek.".xls"; 
		$dir3 = "rek_koran/".$username."/".date('Ymd',strtotime($tanggal)).'.'.date('Ymd',strtotime($tanggal2)).'.MUTASIREKENINGLEGACY.'.$norek.".xls";
		// $dir5 = $username."/".date('Ymd',strtotime($tanggal)).'.'.date('Ymd',strtotime($tanggal2)).'.MUTASIREKENINGLEGACY.'.$norek.".xls";
		$dir5 = $username."/file-".date('Ymd',strtotime($tanggal)).'.'.date('Ymd',strtotime($tanggal2)).'.'.$norek.".xls";
		$dir4 = "./rek_koran_bris/".$username."/";



		clearstatcache();

		if($username == ''){
			echo "201";
			exit();
		}
// http://10.0.16.242/siap/bris/unduh/ViFQYlNpWggGPgM3VCwIbVc6WAAHOQd3WjMAcVd.ACUEYQVrUXcPKVciVmgJKgtrAzFabwF4BHkCYAdoUSICZlM6B2lWNQJ4UmQFNQdmXWRWY1A2UzJaYwZ7A2pUbgg.V2VYbwdqBzVaYgAsV2AAZwQ0BTNRNg82V2tWNglhCzEDflp5AWcEcw--
   		// echo $dir1;die();
   		// var_dump($dir2);
   		// exit();
        if(is_readable($dir2)) {
        	$a['result'] = '200';
        	$a['message'] = "<b style='color:red'>".$norek."</b><b> Masih Dalam Proses!</b>";
        	echo json_encode($a,true);
        	exit();
        }elseif (is_writable($dir1)) {
	        $output3 = shell_exec('ls -lr '.$dir1);
        	$file_list = explode(" ", $output3);
 			$file_list2 = explode("/", $output3);
        	$fileName = trim("./rek_koran_bris/".$username."/".$file_list2[7]);
        	// echo $fileName;
        	// exit();
        	$fileSize = filesize($fileName);
        	$fileDate = date("m/d/Y h:I:s", filemtime($fileName));
        	$a['result'] = '200';
        	$link = $this->encrypt->encode('rek_koran_bris/'.$dir5);
			$a['message'] = ' <div class="table-responsive"> <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0"> <thead> <tr> <th>#</th> <th>File Name</th> <th>Created At</th> <th>File Size</th> <th>Action</th> </tr> </thead> <tbody> <tr> <td> 1 </td> <td> '.str_replace($dir4,'',$fileName).' </td> <td> '.$fileDate.' </td> <td> '.$fileSize.' bytes </td> <td> <a style="font-size:90%;" class="badge badge-pill badge-primary" target="_BLANK" href="https://mis.bankbsi.co.id/rk/bris-download.php?token='.$link.'" > <i class="fas fa-download"></i> Download </a> </td> </tr> </tbody></table></div>';
        	// if($fileSize <= 5120){
        	// 	$a['message'] = "<p><b style='color:red'>".$norek."</b> <b> Pada Tanggal <b><b style='color:red'>".$tanggal."</b> <b>s/d</b> <b style='color:red'>".$tanggal2."</b> <b>Tidak Memiliki Transaksi</b></p>";
        	// 	unlink($dir1);
        	// 	// $a['message'] = $dir1;
        	// }else{
            //      $link = $this->encrypt->encode('rek_koran/'.$dir5);
			// 	$a['message'] = ' <div class="table-responsive"> <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0"> <thead> <tr> <th>#</th> <th>File Name</th> <th>Created At</th> <th>File Size</th> <th>Action</th> </tr> </thead> <tbody> <tr> <td> 1 </td> <td> '.str_replace($dir4,'',$fileName).' </td> <td> '.$fileDate.' </td> <td> '.$fileSize.' bytes </td> <td> <a style="font-size:90%;" class="badge badge-pill badge-primary" href="'.base_url().'bris/unduh/'.$link.'" > <i class="fas fa-download"></i> Download </a> </td> </tr> </tbody></table></div>';
        	// }
        
        	echo json_encode($a,true);
        	exit();
        }else{

        	// exit();
	        $val_date = round($datediff / (60 * 60 * 24));
			if($norek != null){
				if ($tanggal == null ||$tanggal2 == null){
					$a['result'] = '201';
					$a['message'] = '<b>Tanggal Awal Atau Tanggal Akhir Tidak Boleh Kosong!</b>';
					echo json_encode($a);

				}else{
					if (($val_date >= 0 && $val_date <= 31)) {
						return $this->data($username,$tanggal,$tanggal2,$norek);
						exit();
						// echo json_encode($a,true);
					}elseif ($val_date > 31) {
						if($mnugrp == 'amg' || $mnugrp == 'aml'){
							return $this->data($username,$tanggal,$tanggal2,$norek);
							exit();
						}else{
							$a['result'] = '201';
							$a['message'] = '<b>Pengambilan Data Rekening Koran Hanya Bisa <b style="color:red;">Perbulan !!! </b></b>';
							echo json_encode($a);
						}
					}elseif ($val_date < 0) {
						$a['result'] = '201';
						$a['message'] = '<b>Tanggal Awal Harus Lebih Besar Dari Tanggal Akhir</b>';
						echo json_encode($a);
					}else{
						$a['result'] = '201';
						$a['message'] = '<b>ERROR</b>';
						echo json_encode($a);
					}
				}
			}else{
				$a['result'] = '201';
				$a['message'] = '<b>Nomor Rekening Tidak Boleh Kosong!</b>';
				echo json_encode($a);
			}
        }
	}
	
	public function data($username,$tanggal,$tanggal2,$norek)
    {
		$this->load->library('session');
		$dir = "/var/www/html/siap/rek_koran_bris/".$username."/";
		// echo $dir;die();
		
		$tglawal = date("Ymd", strtotime($tanggal));
		$tglakhir = date("Ymd", strtotime($tanggal2));

		$val_date1 = strtotime($tanggal);
		$val_date2 = strtotime($tanggal2);
		$datediff = $val_date2 - $val_date1;

		$val_date = round($datediff / (60 * 60 * 24));
	
		// $dir1 = "/var/www/html/siap/rek_koran_bris/".$username."/file-".$norek."-".date('Ymd',strtotime($tanggal))."-".date('Ymd',strtotime($tanggal2)).".xls"; 
		$dir5 = date('Ymd',strtotime($tanggal)).'.'.date('Ymd',strtotime($tanggal2)).'.MUTASIREKENINGLEGACY.'.$norek.".xls";


		// if (($val_date >= 0 && $val_date <= 31)) {
			if ($norek != NULL) {

				shell_exec('mkdir /var/www/html/siap/rek_koran_bris/'.$username);
				shell_exec('cp /var/www/html/siap/rek_koran_bris/index.php /var/www/html/siap/rek_koran_bris/'.$username.'/index.php');

				// shell_exec('chmod -R 777 /var/www/html/siap/rek_koran_bris/'.$username);

				$pdi = "/var/www/html/siap/assets/pdi/pdi-4/kitchen.sh -file=/var/www/html/siap/assets/pdi/rekor_bris/job.kjb -param P_ACCT_NO=".$norek." -param P_PERIODEAWAL=".$tglawal." -param P_PERIODEAKHIR=".$tglakhir." -param P_TARGETDIR=".$dir." -param P_USERNAME=".$username." > ".$dir.$tglawal.".".$tglakhir.".".$norek.".log" ; 


				// $pdi = "/home/pdi-4/kitchen.sh -file=/var/www/html/rekor_bris/job.kjb -param NOREK=".$norek." -param P_AWAL=".$tglawal." -param P_AKHIR=".$tglakhir." -param LOC=".$dir." > ".$dir."".$tglawal.".".$tglakhir.".".$norek.".log" ; 

				// echo $pdi;
				// exit();

				$proses = $tglawal.".".$tglakhir.".PROSES.GENERATE.REKENING.KORAN.".$norek.".xls";
				$proses1 = $tglawal.".".$tglakhir.".MUTASIREKENINGLEGACY.".$norek.".PROSES.xls";

				$message = "SEDANG PROSES GENERATE REKENING KORAN ".$norek ;
				// $ab = "mv " .$dir."".$proses1. " ".$dir."".$tglawal.".".$tglakhir.".".$norek.".xls" ; 


				shell_exec("echo '" .$message. "' >" .$dir."".$proses );

				shell_exec("echo '" .$pdi. "' >" .$dir."".$tglawal.".".$tglakhir.".".$norek.".sh" );


				shell_exec("echo rm '" .$dir."".$proses. "' >>" .$dir."".$tglawal.".".$tglakhir.".".$norek.".sh" );
				shell_exec("echo mv " .$dir."".$proses1. " ".$dir."file-".$tglawal.".".$tglakhir.".".$norek.".xls >>" .$dir."".$tglawal.".".$tglakhir.".".$norek.".sh");
				

				shell_exec("chmod +x " .$dir. "" .$tglawal.".".$tglakhir.".".$norek.".sh" );

				$directory = 'rek_koran_bris/'.$username.'/'; 

				shell_exec("sh " .$directory. "/" .$tglawal.".".$tglakhir.".".$norek.".sh 2>/dev/null >/dev/null &" );





				$a['result'] = '200';
				$a['message'] = '<div class="alert alert-success" role="alert">
					<b>Proses Generate Mutasi Nomor Rekening '.$norek.' Tanggal Awal '.$tglawal.' & Tanggal Akhir '.$tglakhir.' Sedang Berlangsung. Jika Proses Sudah Selesai, Harap Isi Kembali Nomor Rekening, Periode Awal Dan Periode Akhirnya Kembali </b>
					</div>';
				echo json_encode($a,true);
				exit();

			}else{
				$a['result'] = "201";
				echo json_encode($a,true);
			}
		// }else{
		// 	$a['result'] = '201';
		// 	$a['message'] = '<b>Pengambilan Data Rekening Koran Hanya Bisa Perbulan !!!</b>';
		// 	echo json_encode($a,true);
		// }
	
    }
	
	
	
}
