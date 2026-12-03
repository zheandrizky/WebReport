<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Siswa extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->cekLogin();
		$this->load->model('Model_users');
		$this->load->model('Model_periode');
		$this->load->model('Model_sekolah');
		$this->load->model('Model_kelas');
		$this->load->model('Model_jurusan');
		$this->load->model('Model_pemimpin');
	}

	// public function index()
	// {
	// 	$data['pageTitle'] = 'Users';
	// 	$data['users'] = $this->Model_users->get()->result();
	//      	$data['pageContent'] = $this->load->view('users/userlist.php', $data, TRUE);

	//      	$this->load->view('template/layout', $data);
	// }

	public function add()
	{

		if ($this->input->post('submit')) {

			$this->form_validation->set_rules('username', 'Username', 'required|min_length[5]|is_unique[users.username]');
			$this->form_validation->set_rules('password', 'Password', 'required|min_length[5]');
			// $this->form_validation->set_rules('level', 'Level', 'required|in_list[administrator,operator,users]');
			$this->form_validation->set_rules('active', 'Active', 'required|in_list[0,1]');
			$this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
			$this->form_validation->set_rules('nis', 'Nis', 'required');
			$this->form_validation->set_rules('email', 'Email', 'required');
			$this->form_validation->set_rules('notelp', 'No Telp', 'required');
			$this->form_validation->set_rules('id_sekolah', 'Id Sekolah', 'required');
			$this->form_validation->set_rules('id_jurusan', 'Id Periode', 'required');
			$this->form_validation->set_rules('id_kelas', 'Id kelas', 'required');
			$this->form_validation->set_rules('id_periode', 'Id Periode', 'required');
			$this->form_validation->set_rules('tgl_lahir', 'Tanggal Lahir', 'required');
			$this->form_validation->set_rules('tempat_lahir', 'Tempat Lahir', 'required');
			$this->form_validation->set_rules('tgl_masuk', 'Tgl Masuk', 'required');
			// $this->form_validation->set_rules('tgl_keluar', 'Tgl Keluar', 'required');
			// $this->form_validation->set_rules('jenjang', 'Jenjang', 'required');
			$this->form_validation->set_rules('active', 'Active', 'required|in_list[0,1]');

			$this->form_validation->set_message('required', '%s tidak boleh kosong!');
			$this->form_validation->set_message('min_length', '%s minimal %d karakter!');

			if ($this->form_validation->run() === TRUE) {

				$data = array(
					'nis' => $this->input->post('nis'),
					'username' => $this->input->post('username'),
					'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
					'nama_lengkap' => $this->input->post('nama_lengkap'),
					'id_periode' => $this->input->post('id_periode'),
					'id_sekolah' => $this->input->post('id_sekolah'),
					'id_kelas' => $this->input->post('id_kelas'),
					'id_jurusan' => $this->input->post('id_jurusan'),
					'email' => $this->input->post('email'),
					'alamat' => $this->input->post('alamat'),
					'notelp' => $this->input->post('notelp'),
					'tempat_lahir' => $this->input->post('tempat_lahir'),
					'tgl_lahir' => $this->input->post('tgl_lahir'),
					'tgl_masuk' => $this->input->post('tgl_masuk'),
					'nomor_pkl' => $this->input->post('nomor_pkl'),
					'id_pimpinan' => $this->input->post('id_pimpinan'),
					// 'tgl_keluar' => $this->input->post('tgl_keluar'),
					// 'tahun_ajaran' => $this->input->post('tahun'),
					// 'jenjang' => $this->input->post('jenjang'),
					'level' => 'siswa',
					'active' => $this->input->post('active'),
					'date_create' => date('Y-m-d')
				);



				// $config['file_name'] = 'galeritemp.csv';

				// Load library upload


				// Jika terdapat error pada proses upload maka exit


				$query = $this->Model_users->insert($data);

				if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan user');
				else $message = array('status' => false, 'message' => 'Gagal menambahkan user');

				$this->session->set_flashdata('message', $message);

				redirect('siswa/add', 'refresh');
			}
		}

		$data['pageTitle'] = 'Tambah Users';
		$data['sekolah'] = $this->Model_sekolah->get()->result();
		$data['pimpinan'] = $this->Model_pemimpin->get()->result();
		$data['periode'] = $this->Model_periode->get()->result();
		$data['kelas'] = $this->Model_kelas->get()->result();
		$data['jurusan'] = $this->Model_jurusan->get()->result();
		//if ($this->session->userdata('level') = 'administrator') redirect('auth/blocked');
		$data['pageContent'] = $this->load->view('users/siswaadd.php', $data, TRUE);

		$this->load->view('template/layout', $data);
	}

	public function addsiswa()
	{

		if ($this->input->post('submit')) {

			$this->form_validation->set_rules('username', 'Username', 'required|min_length[5]|is_unique[users.username]');
			$this->form_validation->set_rules('password', 'Password', 'required|min_length[5]');
			// $this->form_validation->set_rules('level', 'Level', 'required|in_list[administrator,operator,users]');
			$this->form_validation->set_rules('active', 'Active', 'required|in_list[0,1]');
			$this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
			$this->form_validation->set_rules('nis', 'Nis', 'required');
			$this->form_validation->set_rules('email', 'Email', 'required');
			$this->form_validation->set_rules('notelp', 'No Telp', 'required');
			$this->form_validation->set_rules('id_guru', 'Guru', 'required');
			// $this->form_validation->set_rules('id_sekolah', 'Id Sekolah', 'required');
			$this->form_validation->set_rules('id_jurusan', 'Id Periode', 'required');
			$this->form_validation->set_rules('id_kelas', 'Id kelas', 'required');
			$this->form_validation->set_rules('id_periode', 'Id Periode', 'required');
			$this->form_validation->set_rules('tgl_lahir', 'Tanggal Lahir', 'required');
			$this->form_validation->set_rules('tempat_lahir', 'Tempat Lahir', 'required');
			$this->form_validation->set_rules('tgl_masuk', 'Tgl Masuk', 'required');
			$this->form_validation->set_rules('tgl_keluar', 'Tgl Keluar', 'required');
			// $this->form_validation->set_rules('jenjang', 'Jenjang', 'required');
			$this->form_validation->set_rules('active', 'Active', 'required|in_list[0,1]');

			$this->form_validation->set_message('required', '%s tidak boleh kosong!');
			$this->form_validation->set_message('min_length', '%s minimal %d karakter!');

			if ($this->form_validation->run() === TRUE) {

				$data = array(
					'nis' => $this->input->post('nis'),
					'username' => $this->input->post('username'),
					'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
					'nama_lengkap' => $this->input->post('nama_lengkap'),
					'id_periode' => $this->input->post('id_periode'),
					'id_sekolah' => $this->session->userdata('id_sekolah'),
					'id_kelas' => $this->input->post('id_kelas'),
					'id_jurusan' => $this->input->post('id_jurusan'),
					'email' => $this->input->post('email'),
					'alamat' => $this->input->post('alamat'),
					'notelp' => $this->input->post('notelp'),
					'id_guru' => $this->input->post('id_guru'),
					'tempat_lahir' => $this->input->post('tempat_lahir'),
					'tgl_lahir' => $this->input->post('tgl_lahir'),
					'tgl_masuk' => $this->input->post('tgl_masuk'),
					'tgl_keluar' => $this->input->post('tgl_keluar'),
					// 'tahun_ajaran' => $this->input->post('tahun'),
					// 'jenjang' => $this->input->post('jenjang'),
					'level' => 'siswa',
					'active' => $this->input->post('active'),
					'date_create' => date('Y-m-d')
				);



				// $config['file_name'] = 'galeritemp.csv';

				// Load library upload


				// Jika terdapat error pada proses upload maka exit


				$query = $this->Model_users->insert($data);

				if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan user');
				else $message = array('status' => false, 'message' => 'Gagal menambahkan user');

				$this->session->set_flashdata('message', $message);

				redirect('siswa/addsiswa', 'refresh');
			}
		}

		$data['pageTitle'] = 'Tambah Users';
		$data['sekolah'] = $this->Model_sekolah->get()->result();
		$data['periode'] = $this->Model_periode->get()->result();
		$data['kelas'] = $this->Model_kelas->get()->result();
		$data['jurusan'] = $this->Model_jurusan->get()->result();
		$data['guruPersekolah'] = $this->Model_users->guruPersekolah()->result();
		//if ($this->session->userdata('level') = 'administrator') redirect('auth/blocked');
		$data['pageContent'] = $this->load->view('users/siswaadd.php', $data, TRUE);

		$this->load->view('template/layout', $data);
	}

	public function edit($id = null)
	{
		if ($this->input->post('update-password')) {
			// $this->form_validation->set_rules('oldpassword', 'Password Lama', 'required|callback_cekpasswordlama');
			$this->form_validation->set_rules('newpassword', 'Password Baru', 'required|min_length[5]');
			// $this->form_validation->set_rules('renewpassword', 'Konfirmasi Password', 'required|matches[newpassword]');

			$this->form_validation->set_message('required', '%s tidak boleh kosong!');
			$this->form_validation->set_message('min_length', '{field} minimal {param} karakter.');
			$this->form_validation->set_message('matches', '{field} tidak sama dengan {param}.');

			if ($this->form_validation->run() === TRUE) {

				$data = array(
					'password' => password_hash($this->input->post('newpassword'), PASSWORD_DEFAULT)
				);

				$userId = $this->input->post('idusers');

				$query = $this->Model_users->update($userId, $data);

				if ($query) {
					$message = array('status' => true, 'message' => 'Berhasil memperbarui password');
				} else {
					$message = array('status' => false, 'message' => 'Gagal memperbarui password');
				}

				$this->session->set_flashdata('message', $message);
				redirect('users/edit/' . $id, 'refresh');
			}
		}

		if ($this->input->post('update-profile')) {

			$this->form_validation->set_rules('username', 'Username', 'required|min_length[5]|is_unique[users.username]');
			$this->form_validation->set_rules('password', 'Password', 'required|min_length[5]');
			// $this->form_validation->set_rules('level', 'Level', 'required|in_list[administrator,operator,users]');
			$this->form_validation->set_rules('active', 'Active', 'required|in_list[0,1]');
			$this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
			$this->form_validation->set_rules('nis', 'Nis', 'required');
			$this->form_validation->set_rules('email', 'Email', 'required');
			$this->form_validation->set_rules('notelp', 'No Telp', 'required');
			$this->form_validation->set_rules('id_sekolah', 'Id Sekolah', 'required');
			$this->form_validation->set_rules('id_jurusan', 'Id Periode', 'required');
			$this->form_validation->set_rules('id_kelas', 'Id kelas', 'required');
			$this->form_validation->set_rules('id_periode', 'Id Periode', 'required');
			$this->form_validation->set_rules('tgl_lahir', 'Tanggal Lahir', 'required');
			$this->form_validation->set_rules('tempat_lahir', 'Tempat Lahir', 'required');
			$this->form_validation->set_rules('tgl_masuk', 'Tgl Masuk', 'required');
			$this->form_validation->set_rules('tgl_keluar', 'Tgl Keluar', 'required');
			// $this->form_validation->set_rules('jenjang', 'Jenjang', 'required');
			$this->form_validation->set_rules('active', 'Active', 'required|in_list[0,1]');

			$this->form_validation->set_message('required', '%s tidak boleh kosong!');
			$this->form_validation->set_message('min_length', '%s minimal %d karakter!');

			if ($this->form_validation->run() === TRUE) {

				$data = array(
					'nis' => $this->input->post('nis'),
					'username' => $this->input->post('username'),
					'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
					'nama_lengkap' => $this->input->post('nama_lengkap'),
					'id_periode' => $this->input->post('id_periode'),
					'id_sekolah' => $this->input->post('id_sekolah'),
					'id_kelas' => $this->input->post('id_kelas'),
					'id_jurusan' => $this->input->post('id_jurusan'),
					'email' => $this->input->post('email'),
					'alamat' => $this->input->post('alamat'),
					'notelp' => $this->input->post('notelp'),
					'tempat_lahir' => $this->input->post('tempat_lahir'),
					'tgl_lahir' => $this->input->post('tgl_lahir'),
					'tgl_masuk' => $this->input->post('tgl_masuk'),
					'tgl_keluar' => $this->input->post('tgl_keluar'),
					// 'tahun_ajaran' => $this->input->post('tahun'),
					// 'jenjang' => $this->input->post('jenjang'),
					'level' => 'siswa',
					'active' => $this->input->post('active'),
					'date_create' => date('Y-m-d')
				);

				$query = $this->Model_users->update($id, $data);

				if ($query) $message = array('status' => true, 'message' => 'Berhasil mengupdate user');
				else $message = array('status' => false, 'message' => 'Gagal mengupdate user');

				$this->session->set_flashdata('message', $message);

				redirect('users/edit/' . $id, 'refresh');
			}
		}

		$user = $this->Model_users->get_where(array('id' => $id))->row();
		// print_r($user);die;

		if (!$user) show_404();

		$data['pageTitle'] = 'Edit Users';
		$data['user'] = $user;
		$data['sekolah'] = $this->Model_sekolah->get()->result();
		$data['tbJoin'] = $this->Model_users->tb_join();
		$data['periode'] = $this->Model_periode->get()->result();
		$data['kelas'] = $this->Model_kelas->get()->result();
		$data['jurusan'] = $this->Model_jurusan->get()->result();
		$data['pimpinan'] = $this->Model_pemimpin->get()->result();
		$data['pageContent'] = $this->load->view('users/siswaedit.php', $data, TRUE);

		$this->load->view('template/layout', $data);
	}

	public function delete($id)
	{
		$user = $this->Model_users->get_where(array('id' => $id))->row();

		if (!$user) show_404();

		$query = $this->Model_users->delete($id);

		if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus users');
		else $message = array('status' => true, 'message' => 'Gagal menghapus users');

		$this->session->set_flashdata('message', $message);

		redirect('users', 'refresh');
	}
	public function logoutselamanya($id = null)
	{
		if ($this->input->post('update')) {

			$this->form_validation->set_rules('active', 'Active', 'required');

			if ($this->form_validation->run() === TRUE) {

				$data = array(
					'active' => $this->input->post('active')
				);

				$id = $this->input->post('id');

				$query = $this->Model_users->update($id, $data);

				if ($query) {
					$message = array('status' => true, 'message' => 'Berhasil memperbarui data');
				} else {
					$message = array('status' => false, 'message' => 'Gagal memperbarui data');
				}

				$this->session->set_flashdata('message', $message);
				redirect('auth/logout/' . $id, 'refresh');
			}
		}

		$periode = $this->Model_users->get_where(array('id' => $id))->row();

		//if (!$periode) show_404();

		$data['pageTitle'] = 'Log Out Forever';
		$data['periode'] = $periode;
		$data['users'] = $this->Model_users->get();
		//if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
		$data['pageContent'] = $this->load->view('auth/logout.php', $data, TRUE);

		$this->load->view('template/layout', $data);
	}
}
