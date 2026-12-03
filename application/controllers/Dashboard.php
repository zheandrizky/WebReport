<?php defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();

		$this->cekLogin();
		$this->load->model('model_users');
		$this->load->model('model_sekolah');
	}



	public function index()
	{
		$data['pageTitle'] = 'Dashboard';
		// $data['absensi'] = "SELECT *
		// FROM `tb_absensi`
		// WHERE `id_siswa` =  $this->session->userdata('id')
		// "
		$data['users'] = $this->db->get_where('users', ['username' => $this->session->userdata('username')])->row_array();
		$data['totalusers'] = $this->model_users->getUsers()->num_rows();
		$data['totalguru'] = $this->model_users->getGuru()->num_rows();
		$data['totalsekolah'] = $this->model_sekolah->get()->num_rows();
		$data['siswaPersekolah'] = $this->model_users->siswaPersekolah()->num_rows();
		$data['guruPersekolah'] = $this->model_users->guruPersekolah()->num_rows();
		$data['siswaPerguru'] = $this->model_users->siswaPerguru()->num_rows();

		$data['pageContent'] = $this->load->view('dashboard/main.php', $data, TRUE);
		$this->load->view('template/layout', $data);
	}

	public function list_siswa($id)
	{
		$data['pageTitle'] = 'Detail Kegiatan | Siswa';
		if ($this->session->userdata('level') == 'sekolah') {
			$data['siswa'] = $this->model_users->siswajoin2($id);
		} else {
			$data['siswa'] = $this->model_users->siswajoin($id);
		}
		//Hak akses untuk level siswa
		//if ($this->session->userdata('level') != 'administrator');
		//if ($this->session->userdata('level') != 'guru') redirect('auth/blocked/', $id);
		$data['pageContent'] = $this->load->view('guru/siswa_kegiatan.php', $data, TRUE);
		$this->load->view('template/layout', $data);
	}

	public function list_siswa_absensi($id)
	{
		$data['pageTitle'] = 'Detail Absensi | Siswa';
		if ($this->session->userdata('level') == 'sekolah') {
			$data['siswa'] = $this->model_users->siswajoin2($id);
		} else {
			$data['siswa'] = $this->model_users->siswajoin($id);
		}
		//Hak akses untuk level siswa
		// if ($this->session->userdata('level') != 'guru');
		// if ($this->session->userdata('level') != 'sekolah') redirect('auth/blocked/', $id);
		$data['pageContent'] = $this->load->view('guru/siswa_absensi.php', $data, TRUE);
		$this->load->view('template/layout', $data);
	}
}
