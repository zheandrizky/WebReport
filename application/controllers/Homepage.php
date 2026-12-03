<?php defined('BASEPATH') or exit('No direct script access allowed');

class Homepage extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();

		// $this->cekLogin();
		$this->load->model('model_slider');
		$this->load->model('model_galeri');
		$this->load->model('model_program');
		$this->load->model('model_nprogram');
		$this->load->model('model_video');
		$this->load->model('model_sekolah');
		$this->load->model('model_kegiatan');
		$this->load->model('Model_kelas');
		$this->load->model('Model_jurusan');
		$this->load->model('Model_periode');
	}

	public function index()
	{

		// $data['pageTitle'] = 'LBB SSC SDA';
		// $data['slider'] = $this->model_slider->get()->result();
		// $data['pageContent'] = $this->load->view('static/homepage', $data, TRUE);
		$data['sekolah3'] = $this->model_sekolah->tampil_data()->result();
		// $data['moresekolah'] = $this->model_sekolah->tampil_data2()->result();
		$data['program'] = $this->model_program->tampil_data()->result();
		$data['tb_kegiatan'] = $this->model_kegiatan->get()->result();
		// $data['pilih1'] = $this->model_nprogram->pilih1()->result();
		$data['pilih1'] = $this->model_nprogram->tampil_data()->result();
		$data['headprogram'] = $this->model_program->head_program()->result();
		$this->load->view('template/nonlayout', $data);
	}

	public function informasi()
	{
		$data['pageTitle'] = 'Informasi LBB';
		//$data['slider'] = $this->model_slider->get()->result();
		$data['pageContent'] = $this->load->view('static/informasi', $data, TRUE);

		$this->load->view('template/nonlayout', $data);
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
	public function detailprogram($id)
	{
		$data['program'] = $this->model_program->ambil_id_program($id);
		$this->load->view('template/detail_program', $data);
	}

	public function detailkegiatan($id)
	{
		$data['kegiatan'] = $this->model_kegiatan->ambil_id_kegiatan($id);
		$this->load->view('template/detail_kegiatan', $data);
	}

	public function moreschool()
	{
		$data['sekolah3'] = $this->model_sekolah->tampil_data()->result();
		// $data['moreschool'] = $this->model_sekolah->get()->result();
		$this->load->view('template/moreschool', $data);
	}
	public function sidebar()
	{
		$data['pageTitle'] = 'Tutorial';
		$data['halaman'] = $this->load->view('tutorial/dashboard', $data, TRUE);
		$this->load->view('template/sidebarnonlayout', $data);
	}
	public function tutorial_pendaftaran()
	{
		$data['pageTitle'] = 'Pendaftaran';
		$data['halaman'] = $this->load->view('tutorial/pendaftaran', $data, TRUE);
		$this->load->view('template/sidebarnonlayout', $data);
	}
	public function form_sekolah()
	{
		$data['pageTitle'] = 'Form Sekolah';
		$data['halaman'] = $this->load->view('tutorial/form_sekolah', $data, TRUE);
		$this->load->view('template/sidebarnonlayout', $data);
	}
	public function form_guru()
	{
		$data['pageTitle'] = 'Form Guru';
		$data['halaman'] = $this->load->view('tutorial/form_guru', $data, TRUE);
		$this->load->view('template/sidebarnonlayout', $data);
	}
	public function form_siswa()
	{
		$data['pageTitle'] = 'Form siswa';
		$data['halaman'] = $this->load->view('tutorial/form_siswa', $data, TRUE);
		$this->load->view('template/sidebarnonlayout', $data);
	}
}
