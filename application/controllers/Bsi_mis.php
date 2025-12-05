<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Bsi_mis extends CI_Controller {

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

	        $data['directory'] = '/siap/rek_kor_bsi/' . $username . '/';
            // $data['dir5'] = $username."/file-".date('Ymd',strtotime($tanggal)).'.'.date('Ymd',strtotime($tanggal2)).'.'.$norek.".xls";

			
			// var_dump($data['directory']); die();
			
			$data['username'] = $username;
			
	        $data['name_filter'] = 'file-*';
			
			$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">
			<b>Data Yang Sudah Terbentuk Hanya Disimpan Selama Tiga Hari. Untuk itu Silahkan Anda Mendownloadnya Sebelum di Hapus Oleh Sistem.</b><br>
			<b>Mutasi Rekening Koran BSI/BSM Hanya Bisa Di Support Dari Periode Bulan Mei 2023 Saja</b>
			</div>');
			

	        $this->load->view('rekor/bsi_mis', $data);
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
	
	function cek_bsi(){
		$this->load->model('Model_dpk');
		$norek = trim($this->input->post('norek'));
		$tanggal =  trim($this->input->post('tanggal'));
		$tanggal2 = trim($this->input->post('tanggal2'));
		$userid =  trim($this->input->post('userid'));
		$cabang =  trim($this->input->post('cabang'));
		$user_type =  trim($this->input->post('user_type'));
		$mnugrp =  trim($this->input->post('mnugrp'));

		$data = $this->Model_dpk->cek_rk($norek,$cabang,$user_type)->result();
		$date = explode('/', $tanggal);
		$date2 = explode('/', $tanggal2);
		$tahun_date = $date[2];
		$tgl_date = $date[1];
		$bulan_date = $date[0];

		$tahun_date2 = $date2[2];
		$tgl_date2 = $date2[1];
		$bulan_date2 = $date2[0];

		if($tahun_date < '2023' || $tahun_date2 < '2023' && $bulan_date < '05' || $bulan_date2 < '05'){
			$a['result'] = '201';
			$a['message'] = '<b style="color:red">Saat ini Hanya Bisa Memproses Rekening Koran Dari Periode Bulan Mei 2023 s/d Bulan ini Saja </b>';
			echo json_encode($a);
		}elseif($norek == '' || $norek == null){
			$a['result'] = '201';
			$a['message'] = '<b>Nomor Rekening Tidak Boleh Kosong!</b>';
			echo json_encode($a);
		}else{
			if(count($data) > 0){
				return $this->cek($tanggal,$tanggal2,$norek,$userid,$mnugrp);
				exit();
			}else{
				// return $this->cek($tanggal,$tanggal2,$norek,$userid,$mnugrp);
				// exit();
				$a['result'] = '201';
				$a['message'] = '<b>Nomor Rekening <i style="color:red">'.$norek.'</i> Tidak Di Temukan , <br> Kemungkinan Termasuk Rekening <i style="color:red">CONFIDENTIAL</i> Atau Rekening <i style="color:red">PRIORITY</i>';
				echo json_encode($a);
			}
		}
	}

	public function cek($tanggal,$tanggal2,$norek,$userid,$mnugrp){
		$this->load->library('encrypt');
    	$username = $userid;
        $val_date1 = strtotime($tanggal);
		$val_date2 = strtotime($tanggal2);
		$datediff = $val_date2 - $val_date1;
		$dir1 = "/var/www/html/siap/rek_kor_bsi/".$username."/file-".$norek."-".date('Ymd',strtotime($tanggal))."-".date('Ymd',strtotime($tanggal2)).".xls"; 
		$dir2 = "/var/www/html/siap/rek_kor_bsi/".$username."/".date('Ymd',strtotime($tanggal)).".".date('Ymd',strtotime($tanggal2)).".PROSES.GENERATE.REKENING.KORAN.".$norek.".xls"; 
		$dir3 = "rek_kor_bsi/".$username."/file-".$norek."-".date('Ymd',strtotime($tanggal))."-".date('Ymd',strtotime($tanggal2)).".xls";
		$dir5 = $username."/file-".$norek."-".date('Ymd',strtotime($tanggal))."-".date('Ymd',strtotime($tanggal2)).".xls";
		$dir4 = "./rek_kor_bsi/".$username."/";
			// exit();


		clearstatcache();

		if($username == ''){
			echo "201";
			exit();
		}

   		// echo $dir2;
   		// var_dump(is_readable($dir2));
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
        	$fileName = trim("./rek_kor_bsi/".$username."/".$file_list2[7]);
        	// echo $fileName;
        	// exit();
        	$fileSize = filesize($fileName);
        	$fileDate = date("m/d/Y h:I:s", filemtime($fileName));
        	$a['result'] = '200';
        	if($fileSize <= 4096){
        		$a['message'] = "<p><b style='color:red'>".$norek."</b> <b> Pada Tanggal <b><b style='color:red'>".$tanggal."</b> <b>s/d</b> <b style='color:red'>".$tanggal2."</b> <b>Tidak Memiliki Transaksi</b></p>";
        		unlink($dir1);
        		// $a['message'] = $dir1;
        	}else{
             $link = $this->encrypt->encode('rek_kor_bsi/'.$dir5);
			$a['message'] = ' <div class="table-responsive"> <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0"> <thead> <tr> <th>#</th> <th>File Name</th> <th>Created At</th> <th>File Size</th> <th>Action</th> </tr> </thead> <tbody> <tr> <td> 1 </td> <td> '.str_replace($dir4,'',$fileName).' </td> <td> '.$fileDate.' </td> <td> '.$fileSize.' bytes </td> <td> <a style="font-size:90%;" class="badge badge-pill badge-primary" target="_BLANK" href="https://mis.bankbsi.co.id/rk/bsi-download.php?token='.$link.'" > <i class="fas fa-download"></i> Download </a> </td> </tr> </tbody></table></div>';
        	}
        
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
		$dir = "/var/www/html/siap/rek_kor_bsi/".$username."/";
		
		$tglawal = date("Ymd", strtotime($tanggal));
		$tglakhir = date("Ymd", strtotime($tanggal2));

		$val_date1 = strtotime($tanggal);
		$val_date2 = strtotime($tanggal2);
		$datediff = $val_date2 - $val_date1;

		$val_date = round($datediff / (60 * 60 * 24));
	
		// $dir1 = "/var/www/html/siap/rek_kor_bsi/".$username."/file-".$norek."-".date('Ymd',strtotime($tanggal))."-".date('Ymd',strtotime($tanggal2)).".xls"; 
		$dir5 = "file-".$norek."-".date('Ymd',strtotime($tanggal))."-".date('Ymd',strtotime($tanggal2)).".xls";


		// if (($val_date >= 0 && $val_date <= 31)) {
			if ($norek != NULL) {
				
				shell_exec('mkdir /var/www/html/siap/rek_kor_bsi/'.$username);
				shell_exec('cp /var/www/html/siap/rek_kor_bsi/index.php /var/www/html/siap/rek_kor_bsi/'.$username.'/index.php');
				

				shell_exec('chmod -R 777 /var/www/html/siap/rek_kor_bsi/'.$username);

				$pdi = "/var/www/html/siap/assets/pdi/pdi-4/kitchen.sh -file=/var/www/html/siap/assets/pdi/rekor_bsi/job.kjb -param NOREK=".$norek." -param P_AWAL=".$tglawal." -param P_AKHIR=".$tglakhir." -param LOC=".$dir." > ".$dir."".$tglawal.".".$tglakhir.".".$norek.".log" ; 

				// echo $pdi;
				// exit();

				$proses = $tglawal.".".$tglakhir.".PROSES.GENERATE.REKENING.KORAN.".$norek.".xls";

				$message = "SEDANG PROSES GENERATE REKENING KORAN ".$norek ;

				shell_exec("echo '" .$message. "' >" .$dir."".$proses );

				shell_exec("echo '" .$pdi. "' >" .$dir."".$tglawal.".".$tglakhir.".".$norek.".sh" );

				shell_exec("echo rm '" .$dir."".$proses. "' >>" .$dir."".$tglawal.".".$tglakhir.".".$norek.".sh" );

				shell_exec("chmod +x " .$dir. "" .$tglawal.".".$tglakhir.".".$norek.".sh" );

				$directory = 'rek_kor_bsi/'.$username.'/'; 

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
		// 		$a['result'] = '201';
		// 		$a['message'] = '<b>Pengambilan Data Rekening Koran Hanya Bisa Perbulan !!!</b>';
		// 		echo json_encode($a,true);
		// }
	
    }
	
	
	
}
