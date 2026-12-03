<?php defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();

		$this->cekLogin();
		$this->load->model('model_users');
		$this->load->library('session');
	}

	public function index()
	{
		if ($this->session->userdata['logged_in']) {
			$data['pageTitle'] = 'Dashboard';
			// $data['total'] = $this->model_users->get_where(array('id_sekolah', $this->input->post('id_sekolah')))->num_rows();
			// $id = $this->session->userdata('id_sekolah');

			$data['totalusers'] = $this->model_users->getUsers()->num_rows(); //khusus admin

			$data['total'] = $this->model_users->hitung_siswa(); //khusus guru
			$data['val'] = $this->model_users->find_siswa(); //khusus guru | menampilkan data siswa
			$data['pageContent'] = $this->load->view('dashboard/main.php', $data, TRUE);
			$this->load->view('template/layout', $data);
		}
	}

	public function list_siswa($id)
	{
		$data['pageTitle'] = 'Detail Kegiatan | Siswa';
		$data['siswa'] = $this->model_users->siswajoin($id);
		$data['pageContent'] = $this->load->view('guru/siswa_kegiatan.php', $data, TRUE);
		$this->load->view('template/layout', $data);
	}
}
