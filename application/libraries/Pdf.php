<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**


* CodeIgniter PDF Library
 *
 * Generate PDF's in your CodeIgniter applications.
 *
 * @package         CodeIgniter
 * @subpackage      Libraries
 * @category        Libraries
 * @author          Chris Harvey
 * @license         MIT License
 * @link            https://github.com/chrisnharvey/CodeIgniter-  PDF-Generator-Library



*/

require_once 'dompdf-master/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;
use Dompdf\FontMetrics; 

class Pdf extends DOMPDF
{
/**
 * Get an instance of CodeIgniter
 *
 * @access  protected
 * @return  void
 */
protected function ci()
{
    return get_instance();
}

/**
 * Load a CodeIgniter view into domPDF
 *
 * @access  public
 * @param   string  $view The view to load
 * @param   array   $data The view data
 * @return  void
 */

public function load_view($view, $filename)
{
    $dompdf = new Dompdf();
    // $options = new Options();

    // $html = $this->ci()->load->view($view);
    // $options->set('isRemoteEnabled', TRUE);
    // $dompdf = new Dompdf($options);


    // $dompdf->loadHtml($html);

    // $dompdf->setPaper('A4', 'portrait');

    // $dompdf->render();

    // $output = $dompdf->output();
    // return $output;

    $html = $view;
        $options = new Options();
        $options->set('isRemoteEnabled', TRUE);
		//$options->set('isPhpEnabled', 'true'); 
		$options->set('DOMPDF_ENABLE_REMOTE', false);
		$options->set('isHtml5ParserEnabled', TRUE);
        $options->set('isRemoteEnabled',true);      
		//$options->set( 'chroot', WP_CONTENT_DIR );
        $dompdf = new Dompdf($options);
		//$contx = stream_context_create(['ssl' => ['verify_peer' => FALSE, 'verify_peer_name' => FALSE, 'allow_self_signed' => TRUE]]);
		//$dompdf->setHttpContext($contx);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
		$dompdf->get_canvas()->page_text(550, 815, "{PAGE_NUM}", '', 11, array(0,0,0));
    
    $output = $dompdf->output();
    $date = date('Y-m-d');
    $dompdf->stream($filename, array("Attachment" => 1));
    return $output;




    // (Optional) Setup the paper size and orientation

    // Render the HTML as PDF
    // $dompdf->render();
    // $time = time();

    // Output the generated PDF to Browser

}
}