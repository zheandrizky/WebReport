<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Homepage extends CI_Controller
{
	public function __construct()
	{
	    parent::__construct();

	    // $this->cekLogin();
	    $this->load->model('model_slider');
	    $this->load->model('model_galeri');
	    $this->load->model('model_program');
		$this->load->model('model_video');
    }

	public function index()
	{
		
		$data['pageTitle'] = 'LBB SSC SDA';
		$data['slider'] = $this->model_slider->get()->result();
	    $data['pageContent'] = $this->load->view('static/homepage', $data, TRUE);

	}


	public function program()
	{
		$data['pageTitle'] = 'Program LBB';
		$data['program'] = $this->model_program->get()->result();
	    $data['pageContent'] = $this->load->view('static/program', $data, TRUE);
	    		
	    $this->load->view('template/nonlayout', $data);
	}

	public function artikel()
	{
		$data['pageTitle'] = 'Artikel LBB';
		//$data['slider'] = $this->model_slider->get()->result();
	    $data['pageContent'] = $this->load->view('static/artikel', $data, TRUE);
	    		
	    $this->load->view('template/nonlayout', $data);
	}

	public function galeri()
	{
		

		$data['pageTitle'] = 'Galeri LBB';
		$data['galeri'] = $this->model_galeri->get()->result();
	    $data['pageContent'] = $this->load->view('static/galeri', $data, TRUE);
	    		
	    $this->load->view('template/nonlayout', $data);
	}

	public function itemgaleri($id = null)
  	{
  	
      $data['pageTitle'] = 'Galeri Item';
      $data['itemgaleri'] = $id;
      $data['pageContent'] = $this->load->view('static/itemgaleri.php', $data, TRUE);
            
      $this->load->view('template/nonlayout', $data);
  	}


  	public function video()
	{
		

		$data['pageTitle'] = 'Video LBB';
		$data['video'] = $this->model_video->get()->result();
	    $data['pageContent'] = $this->load->view('static/video', $data, TRUE);
	    		
	    $this->load->view('template/nonlayout', $data);
	}

	public function itemvideo($id = null)
  	{
  	
      $data['pageTitle'] = 'Video Item';
      $data['itemvideo'] = $id;
      $data['pageContent'] = $this->load->view('static/itemvideo.php', $data, TRUE);
            
      $this->load->view('template/nonlayout', $data);
  	}

	public function karir()
	{
		$data['pageTitle'] = 'Karir LBB';
		//$data['slider'] = $this->model_slider->get()->result();
	    $data['pageContent'] = $this->load->view('static/karir', $data, TRUE);
	    		
	    $this->load->view('template/nonlayout', $data);
	}
}