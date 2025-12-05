<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pdfin extends CI_Controller {
    // public function index()
    // {
    //     // panggil library yang kita buat sebelumnya yang bernama pdfgenerator
    //     $this->load->library('pdfgenerator');
        
    //     // title dari pdf
    //     $this->data['title_pdf'] = 'Laporan Penjualan Toko Kita';
        
    //     // filename dari pdf ketika didownload
    //     $file_pdf = 'laporan_penjualan_toko_kita';
    //     // setting paper
    //     $paper = 'A4';
    //     //orientasi paper potrait / landscape
    //     $orientation = "portrait";
        
	// 	$html = '<h1>hai gaes</h1>';  
        
    //     // run dompdf
    //     return  $this->pdfgenerator->generate($html, $file_pdf,$paper,$orientation);
    // }
    public function index(){
        $html = '<h1>hai gaes</h1>';  
        $this->load->library('pdf');
        // $this->pdf->load_view($html);
        // $this->pdf->render();
        // return $dompdf->output();
        $pdf = $this->pdf->load_view($html);
        return $pdf;
        // file_put_contents('exportacion.pdf', $pdf);

    }
}