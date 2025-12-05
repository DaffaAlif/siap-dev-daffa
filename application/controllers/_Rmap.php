<?php
defined('BASEPATH') or exit('No direct script access allowed');

class _Rmap 
{
	protected $CI;
	public function __construct()
	{
		$this->CI =& get_instance();
	}

	public function validasi_menu($id)
	{
		$cek = $this->CI->Model_login->cek_menu($id)->result();
		$url =  substr($this->CI->input->get('token'),5,3); // ambil url yang berada di token
		$phpself = explode('/', $_SERVER['PHP_SELF']);
		$uri_seg = explode('/', str_replace(['/index.php/','/'.$phpself[1]], '', $_SERVER['PHP_SELF'])); 
		$uri_seg = substr(sha1($uri_seg[0]),0,3); //ambil url yang berada di url segment

        if(!empty($cek)){
            foreach($cek as $user) {
            	$uri = explode('/', $user->URL); 
            	$uri = substr(sha1($uri[0]),0,3); // chek URL yang di encript
            	$active = substr(sha1($user->IS_ACTIVE),0,3); // chek menu apakah aktif atau tidak
				if($uri == $url && $uri_seg == $url  && $id == $user->MENUID){
                    return $this->cek_menu($active); // jika memenuhi kriteria , maka akan di chek menunya aktif atau tidak pada cek_menu
				} else{
					// echo('test');
					redirect('Error');
				}            	
            }
        }else{
			redirect('Error');
        }
	}
	public function cek_menu($active){
		if(substr(sha1(1), 0,3) != $active){
			redirect('Maintenance'); // jika menu tidak aktif, maka akan di alihkan ke halaman maintenance
		}else{
			echo "";
		}
	}
}
