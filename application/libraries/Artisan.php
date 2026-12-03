<?php defined('BASEPATH') || exit('No direct script access allowed');

// Reference the Vendor namespace
use Dompdf\Dompdf;

class Artisan
{
	private $CI;

	public function __construct()
	{
		$this->CI =& get_instance();
	}

	public function build($data, $view, $orientation = 'portrait', $paper = 'A4')
	{
		$dompdf = new Dompdf();
		$dompdf->getOptions()->set('isRemoteEnabled', true);
		$dompdf->getOptions()->setChroot(FCPATH . 'assets/report');
		$dompdf->setPaper($paper, $orientation);

		$html = $this->CI->load->view('report/' . $view, $data, true);
		$dompdf->loadHtml($html);
		$dompdf->render();
		return file_put_contents(FCPATH . 'assets/docs/' . $data['doc_url'] . '.pdf', $dompdf->output());
	}

	public function preview($data, $view, $orientation = 'portrait', $paper = 'A4')
	{
		$dompdf = new Dompdf();
		$dompdf->getOptions()->set('isRemoteEnabled', true);
		$dompdf->getOptions()->setChroot(FCPATH . 'assets/report');
		$dompdf->setPaper($paper, $orientation);

		$html = $this->CI->load->view('report/' . $view, $data, true);
		$dompdf->loadHtml($html);
		$dompdf->render();
		$dompdf->stream($data['doc_url'] . '.pdf', ['Attachment' => false]); exit;
	}

}

/* End of file Artisan.php */
/* Location: ./application/libraries/Artisan.php */
