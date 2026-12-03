<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Users extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->cekLogin();
		$this->load->model('Model_users');
		$this->load->model('Model_periode');
		$this->load->model('Model_pemimpin');
		$this->load->model('Model_sekolah');
	}

	public function index()
	{
		if ($this->input->post('upload')) {
			if (!empty($_FILES['file']['name'])) {
				$config['upload_path'] = './uploads/temp/';

				if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
				$config['overwrite'] = TRUE;
				$config['allowed_types'] = 'csv';
				$config['max_size'] = 2000;
				$config['file_name'] = 'siswatemp.csv';

				// Load library upload
				$this->load->library('upload', $config);

				// Jika terdapat error pada proses upload maka exit
				if (!$this->upload->do_upload('file')) {
					exit($this->upload->display_errors());
				}

				$data['file'] = $this->upload->data()['file_name'];

				$this->load->library('CSVReader');
				$result =   $this->csvreader->parse_file('./uploads/temp/siswatemp.csv');

				for ($i = 1; $i < count($result) + 1; $i++) {

					$data = array(
						'id' => null,
						'username' => $result[$i]["NIS"],
						'password' => password_hash($result[$i]["PASSWORD"], PASSWORD_DEFAULT),
						'level' => 'users',
						'nama_lengkap' => $result[$i]["NAMALENGKAP"],
						'tempat_lahir' => $result[$i]["TEMPATLAHIR"],
						'tgl_lahir' => $result[$i]["TANGGALLAHIR"],
						'jenis_kelamin' => $result[$i]["KELAMIN"],
						'sekolah' => $result[$i]["SEKOLAH"],
						'periode' => $result[$i]["PERIODE"],
						'email' => $result[$i]["EMAIL"],
						'alamat' => $result[$i]["ALAMAT"],
						'notelp' => $result[$i]["NOTELP"],
						'active' => $result[$i]["ACTIVE"],
						'date_create' => date('Y-m-d')

					);
					// print_r($data);
					$query = $this->Model_users->insert($data);
				}
				if ($query) $message = array('status' => true, 'message' => 'Berhasil import data');
				else $message = array('status' => true, 'message' => 'Gagal import data');

				$this->session->set_flashdata('message', $message);

				redirect('users');
			}
		}

		$data['pageTitle'] = 'Users';
		//join
		$data['tbJoin'] = $this->Model_users->tb_join();
		if ($this->session->userdata('level') == "administrator") {
			$data['users'] = $this->Model_users->get()->result();
		} else {
			$data['users'] = $this->Model_users->get_users()->result();
		}
		if ($this->session->userdata('level') == 'siswa') redirect('auth/blocked');
		$data['pageContent'] = $this->load->view('users/userlist.php', $data, TRUE);

		$this->load->view('template/layout', $data);
	}

	public function guru()
	{
		if ($this->input->post('upload')) {
			if (!empty($_FILES['file']['name'])) {
				$config['upload_path'] = './uploads/temp/';

				if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
				$config['overwrite'] = TRUE;
				$config['allowed_types'] = 'csv';
				$config['max_size'] = 2000;
				$config['file_name'] = 'siswatemp.csv';

				// Load library upload
				$this->load->library('upload', $config);

				// Jika terdapat error pada proses upload maka exit
				if (!$this->upload->do_upload('file')) {
					exit($this->upload->display_errors());
				}

				$data['file'] = $this->upload->data()['file_name'];

				$this->load->library('CSVReader');
				$result =   $this->csvreader->parse_file('./uploads/temp/siswatemp.csv');

				for ($i = 1; $i < count($result) + 1; $i++) {

					$data = array(
						'id' => null,
						'username' => $result[$i]["NIS"],
						'password' => password_hash($result[$i]["PASSWORD"], PASSWORD_DEFAULT),
						'level' => 'users',
						'nama_lengkap' => $result[$i]["NAMALENGKAP"],
						'tempat_lahir' => $result[$i]["TEMPATLAHIR"],
						'tgl_lahir' => $result[$i]["TANGGALLAHIR"],
						'jenis_kelamin' => $result[$i]["KELAMIN"],
						'sekolah' => $result[$i]["SEKOLAH"],
						'periode' => $result[$i]["PERIODE"],
						'email' => $result[$i]["EMAIL"],
						'alamat' => $result[$i]["ALAMAT"],
						'notelp' => $result[$i]["NOTELP"],
						'active' => $result[$i]["ACTIVE"],
						'date_create' => date('Y-m-d')

					);
					// print_r($data);
					$query = $this->Model_users->insert($data);
				}
				if ($query) $message = array('status' => true, 'message' => 'Berhasil import data');
				else $message = array('status' => true, 'message' => 'Gagal import data');

				$this->session->set_flashdata('message', $message);

				redirect('users');
			}
		}

		$data['pageTitle'] = 'Users';
		//join
		$data['tbJoin'] = $this->Model_users->tb_join();
		if ($this->session->userdata('level') == "administrator") {
			$data['users'] = $this->Model_users->get()->result();
		} else {
			$data['users'] = $this->Model_users->get_users()->result();
		}
		if ($this->session->userdata('level') == 'siswa') redirect('auth/blocked');
		$data['pageContent'] = $this->load->view('users/gurulist.php', $data, TRUE);

		$this->load->view('template/layout', $data);
	}
	public function gurulist()
	{
		if ($this->input->post('upload')) {
			if (!empty($_FILES['file']['name'])) {
				$config['upload_path'] = './uploads/temp/';

				if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
				$config['overwrite'] = TRUE;
				$config['allowed_types'] = 'csv';
				$config['max_size'] = 2000;
				$config['file_name'] = 'siswatemp.csv';

				// Load library upload
				$this->load->library('upload', $config);

				// Jika terdapat error pada proses upload maka exit
				if (!$this->upload->do_upload('file')) {
					exit($this->upload->display_errors());
				}

				$data['file'] = $this->upload->data()['file_name'];

				$this->load->library('CSVReader');
				$result =   $this->csvreader->parse_file('./uploads/temp/siswatemp.csv');

				for ($i = 1; $i < count($result) + 1; $i++) {

					$data = array(
						'id' => null,
						'username' => $result[$i]["NIS"],
						'password' => password_hash($result[$i]["PASSWORD"], PASSWORD_DEFAULT),
						'level' => 'users',
						'nama_lengkap' => $result[$i]["NAMALENGKAP"],
						'tempat_lahir' => $result[$i]["TEMPATLAHIR"],
						'tgl_lahir' => $result[$i]["TANGGALLAHIR"],
						'jenis_kelamin' => $result[$i]["KELAMIN"],
						'sekolah' => $result[$i]["SEKOLAH"],
						'periode' => $result[$i]["PERIODE"],
						'email' => $result[$i]["EMAIL"],
						'alamat' => $result[$i]["ALAMAT"],
						'notelp' => $result[$i]["NOTELP"],
						'active' => $result[$i]["ACTIVE"],
						'date_create' => date('Y-m-d')

					);
					// print_r($data);
					$query = $this->Model_users->insert($data);
				}
				if ($query) $message = array('status' => true, 'message' => 'Berhasil import data');
				else $message = array('status' => true, 'message' => 'Gagal import data');

				$this->session->set_flashdata('message', $message);

				redirect('users');
			}
		}

		$data['pageTitle'] = 'Users';
		//join
		// $data['tbJoin'] = $this->Model_users->tb_join();
		// if ($this->session->userdata('level') == "sekolah") {
		// 	$data['users'] = $this->Model_users->get()->result();
		// } else {
		// 	$data['users'] = $this->Model_users->get_users()->result();
		// }

		// $data['tbJoin'] = $this->Model_users->tb_join();
		if ($this->session->userdata('level') == "sekolah") {
			$data['tbJoin'] = $this->Model_users->tb_join2();
			$data['users'] = $this->Model_users->get()->result();
		} else {
			$data['tbJoin'] = $this->Model_users->tb_join();
			$data['users'] = $this->Model_users->get_users()->result();
		}
		if ($this->session->userdata('level') == 'siswa') redirect('auth/blocked');
		$data['pageContent'] = $this->load->view('users/gurulist.php', $data, TRUE);

		$this->load->view('template/layout', $data);
	}

	public function siswa()
	{
		if ($this->input->post('upload')) {
			if (!empty($_FILES['file']['name'])) {
				$config['upload_path'] = './uploads/temp/';

				if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
				$config['overwrite'] = TRUE;
				$config['allowed_types'] = 'csv';
				$config['max_size'] = 2000;
				$config['file_name'] = 'siswatemp.csv';

				// Load library upload
				$this->load->library('upload', $config);

				// Jika terdapat error pada proses upload maka exit
				if (!$this->upload->do_upload('file')) {
					exit($this->upload->display_errors());
				}

				$data['file'] = $this->upload->data()['file_name'];

				$this->load->library('CSVReader');
				$result =   $this->csvreader->parse_file('./uploads/temp/siswatemp.csv');

				for ($i = 1; $i < count($result) + 1; $i++) {

					$data = array(
						'id' => null,
						'username' => $result[$i]["NIS"],
						'password' => password_hash($result[$i]["PASSWORD"], PASSWORD_DEFAULT),
						'level' => 'users',
						'nama_lengkap' => $result[$i]["NAMALENGKAP"],
						'tempat_lahir' => $result[$i]["TEMPATLAHIR"],
						'tgl_lahir' => $result[$i]["TANGGALLAHIR"],
						'jenis_kelamin' => $result[$i]["KELAMIN"],
						'sekolah' => $result[$i]["SEKOLAH"],
						'periode' => $result[$i]["PERIODE"],
						'email' => $result[$i]["EMAIL"],
						'alamat' => $result[$i]["ALAMAT"],
						'notelp' => $result[$i]["NOTELP"],
						'active' => $result[$i]["ACTIVE"],
						'date_create' => date('Y-m-d')

					);
					// print_r($data);
					$query = $this->Model_users->insert($data);
				}
				if ($query) $message = array('status' => true, 'message' => 'Berhasil import data');
				else $message = array('status' => true, 'message' => 'Gagal import data');

				$this->session->set_flashdata('message', $message);

				redirect('users');
			}
		}

		$data['pageTitle'] = 'Users';
		//join
		$data['tbJoin'] = $this->Model_users->tb_join();
		if ($this->session->userdata('level') == "administrator") {
			$data['users'] = $this->Model_users->get()->result();
		} else {
			$data['users'] = $this->Model_users->get_users()->result();
		}
		if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
		$data['pageContent'] = $this->load->view('users/siswalist.php', $data, TRUE);

		$this->load->view('template/layout', $data);
	}

	public function sekolah()
	{
		if ($this->input->post('upload')) {
			if (!empty($_FILES['file']['name'])) {
				$config['upload_path'] = './uploads/temp/';

				if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
				$config['overwrite'] = TRUE;
				$config['allowed_types'] = 'csv';
				$config['max_size'] = 2000;
				$config['file_name'] = 'kelastemp.csv';

				// Load library upload
				$this->load->library('upload', $config);

				// Jika terdapat error pada proses upload maka exit
				if (!$this->upload->do_upload('file')) {
					exit($this->upload->display_errors());
				}

				$data['file'] = $this->upload->data()['file_name'];

				$this->load->library('CSVReader');
				$result =   $this->csvreader->parse_file('./uploads/temp/kelastemp.csv');

				for ($i = 1; $i < count($result) + 1; $i++) {

					$data = array(
						'id' => $result[$i]["ID"],
						'nama_sekolah' => $result[$i]["NAMA SEKOLAH"],
						'alamat_sekolah' => $result[$i]["ALAMAT SEKOLAH"]
					);
					print_r($data);
					$query = $this->model_sekolah->insert($data);
				}
				if ($query) $message = array('status' => true, 'message' => 'Berhasil import data');
				else $message = array('status' => true, 'message' => 'Gagal import data');

				$this->session->set_flashdata('message', $message);

				redirect('sekolah');
			}
		}

		$data['pageTitle'] = 'List Sekolah';
		$data['sekolah'] = $this->Model_sekolah->get()->result();
		if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
		$data['pageContent'] = $this->load->view('sekolah/sekolahlist', $data, TRUE);
		$this->load->view('template/layout', $data);
	}

	public function add()
	{

		if ($this->input->post('submit')) {

			$this->form_validation->set_rules('username', 'Username', 'required|min_length[5]|is_unique[users.username]');
			$this->form_validation->set_rules('password', 'Password', 'required|min_length[5]');
			$this->form_validation->set_rules('level', 'Level', 'required|in_list[administrator,guru]');
			$this->form_validation->set_rules('active', 'Active', 'required|in_list[0,1]');
			$this->form_validation->set_rules('namalengkap', 'Nama Lengkap', 'required');
			$this->form_validation->set_rules('email', 'Email', 'required');
			$this->form_validation->set_rules('alamat', 'Alamat', 'required');
			$this->form_validation->set_rules('notelp', 'No Telp', 'required');


			$this->form_validation->set_message('required', '%s tidak boleh kosong!');
			$this->form_validation->set_message('min_length', '%s minimal %d karakter!');

			if ($this->form_validation->run() === TRUE) {

				$data = array(
					'username' => $this->input->post('username'),
					'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
					'nik' => $this->input->post('nik'),
					'id_periode' => $this->input->post('id_periode'),
					'id_sekolah' => $this->input->post('id_sekolah'),
					'level' => $this->input->post('level'),
					'nama_lengkap' => $this->input->post('namalengkap'),
					'email' => $this->input->post('email'),
					'notelp' => $this->input->post('notelp'),
					'alamat' => $this->input->post('alamat'),
					'active' => $this->input->post('active')
				);

				$query = $this->Model_users->insert($data);

				if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan user');
				else $message = array('status' => false, 'message' => 'Gagal menambahkan user');

				$this->session->set_flashdata('message', $message);

				redirect('users/add', 'refresh');
			}
		}

		$data['pageTitle'] = 'Tambah Users';
		$data['sekolah'] = $this->Model_sekolah->get()->result();
		$data['periode'] = $this->Model_periode->get()->result();
		if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
		$data['pageContent'] = $this->load->view('users/useradd.php', $data, TRUE);

		$this->load->view('template/layout', $data);
	}

	public function addguru()
	{

		if ($this->input->post('submit')) {

			$this->form_validation->set_rules('nik', 'Nik', 'required');
			$this->form_validation->set_rules('username', 'Username', 'required|min_length[5]|is_unique[users.username]');
			$this->form_validation->set_rules('password', 'Password', 'required|min_length[5]');
			// $this->form_validation->set_rules('level', 'Level', 'required|in_list[administrator,guru]');
			$this->form_validation->set_rules('active', 'Active', 'required|in_list[0,1]');
			$this->form_validation->set_rules('namalengkap', 'Nama Lengkap', 'required');
			$this->form_validation->set_rules('email', 'Email', 'required');
			$this->form_validation->set_rules('alamat', 'Alamat', 'required');
			$this->form_validation->set_rules('notelp', 'No Telp', 'required');


			$this->form_validation->set_message('required', '%s tidak boleh kosong!');
			$this->form_validation->set_message('min_length', '%s minimal %d karakter!');

			if ($this->form_validation->run() === TRUE) {

				$data = array(
					'username' => $this->input->post('username'),
					'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
					'nik' => $this->input->post('nik'),
					'id_periode' => $this->input->post('id_periode'),
					'id_sekolah' => $this->session->userdata('id_sekolah'),
					'level' => 'guru',
					'nama_lengkap' => $this->input->post('namalengkap'),
					'email' => $this->input->post('email'),
					'notelp' => $this->input->post('notelp'),
					'alamat' => $this->input->post('alamat'),
					'active' => $this->input->post('active')
				);

				$query = $this->Model_users->insert($data);

				if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan user');
				else $message = array('status' => false, 'message' => 'Gagal menambahkan user');

				$this->session->set_flashdata('message', $message);

				redirect('users/addguru', 'refresh');
			}
		}

		$data['pageTitle'] = 'Tambah Users';
		// $data['sekolah'] = $this->Model_sekolah->get()->result();
		$data['periode'] = $this->Model_periode->get()->result();
		if ($this->session->userdata('level') != 'sekolah') redirect('auth/blocked');
		$data['pageContent'] = $this->load->view('users/useradd.php', $data, TRUE);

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

			// $this->form_validation->set_rules('password', 'Password', 'required|min_length[5]');
			// $this->form_validation->set_rules('level', 'Level', 'required|in_list[administrator,users,operator,psikolog]');
			$this->form_validation->set_rules('namalengkap', 'Nama Lengkap', 'required');
			$this->form_validation->set_rules('email', 'Email', 'required');
			$this->form_validation->set_rules('notelp', 'No Telp', 'required');
			$this->form_validation->set_rules('active', 'Active', 'required|in_list[0,1]');

			$this->form_validation->set_message('required', '%s tidak boleh kosong!');
			$this->form_validation->set_message('min_length', '%s minimal %d karakter!');

			if ($this->form_validation->run() === TRUE) {

				$data = array(
					// 'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
					'nama_lengkap' => $this->input->post('namalengkap'),
					'nik' => $this->input->post('nik'),
					'id_periode' => $this->input->post('id_periode'),
					'id_sekolah' => $this->input->post('id_sekolah'),
					'email' => $this->input->post('email'),
					'notelp' => $this->input->post('notelp'),
					'alamat' => $this->input->post('alamat'),
					'tgl_keluar' => $this->input->post('tgl_keluar'),
					'nomor_pkl' => $this->input->post('nomor_pkl'),
					'id_pimpinan' => $this->input->post('id_pimpinan'),
					'active' => $this->input->post('active')
				);

				$query = $this->Model_users->update($id, $data);

				if ($query) $message = array('status' => true, 'message' => 'Berhasil mengupdate user');
				else $message = array('status' => false, 'message' => 'Gagal mengupdate user');

				$this->session->set_flashdata('message', $message);

				redirect('users/edit/' . $id, 'refresh');
			}
		}

		$user = $this->Model_users->get_where(array('id' => $id))->row();

		if (!$user) show_404();

		$data['pageTitle'] = 'Edit Users';
		$data['sekolah'] = $this->Model_sekolah->get()->result();
		$data['pimpinan'] = $this->Model_pemimpin->get()->result();
		$data['periode'] = $this->Model_periode->get()->result();
		$data['user'] = $user;
		// if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
		$data['pageContent'] = $this->load->view('users/useredit.php', $data, TRUE);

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

	//Khusus Guru | menampilkan list siswa berdasarkan session id sekolah si guru & level -> siswa
	public function data_siswa()
	{
		$data['pageTitle'] = 'Users';
		if ($this->session->userdata('level') == "guru") {
			$data['tbJoin'] = $this->Model_users->__join2();
		} elseif ($this->session->userdata('level') == "sekolah") {
			$data['tbJoin'] = $this->Model_users->__join();
		}
		//Hak akses untuk level siswa
		// if ($this->session->userdata('level') != 'sekolah') redirect('auth/blocked');
		$data['pageContent'] = $this->load->view('guru/view_siswa.php', $data, TRUE);
		$this->load->view('template/layout', $data);
	}
	public function edit1($id = null)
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

			// $this->form_validation->set_rules('password', 'Password', 'required|min_length[5]');
			// $this->form_validation->set_rules('level', 'Level', 'required|in_list[administrator,users,operator,psikolog]');
			$this->form_validation->set_rules('namalengkap', 'Nama Lengkap', 'required');
			$this->form_validation->set_rules('email', 'Email', 'required');
			$this->form_validation->set_rules('notelp', 'No Telp', 'required');
			$this->form_validation->set_rules('active', 'Active', 'required|in_list[0,1]');

			$this->form_validation->set_message('required', '%s tidak boleh kosong!');
			$this->form_validation->set_message('min_length', '%s minimal %d karakter!');

			if ($this->form_validation->run() === TRUE) {

				$data = array(
					// 'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
					'nama_lengkap' => $this->input->post('namalengkap'),
					'nik' => $this->input->post('nik'),
					'id_periode' => $this->input->post('id_periode'),
					'id_sekolah' => $this->input->post('id_sekolah'),
					'email' => $this->input->post('email'),
					'notelp' => $this->input->post('notelp'),
					'alamat' => $this->input->post('alamat'),
					'active' => $this->input->post('active')
				);

				$query = $this->Model_users->update($id, $data);

				if ($query) $message = array('status' => true, 'message' => 'Berhasil mengupdate user');
				else $message = array('status' => false, 'message' => 'Gagal mengupdate user');

				$this->session->set_flashdata('message', $message);

				redirect('users/gurulist/' . $id, 'refresh');
			}
		}

		$user = $this->Model_users->get_where(array('id' => $id))->row();

		if (!$user) show_404();

		$data['pageTitle'] = 'Edit Users';
		$data['sekolah'] = $this->Model_sekolah->get()->result();
		$data['periode'] = $this->Model_periode->get()->result();
		$data['user'] = $user;
		// if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
		$data['pageContent'] = $this->load->view('users/useredit.php', $data, TRUE);

		$this->load->view('template/layout', $data);
	}
	public function delete1($id)
	{
		$user = $this->Model_users->get_where(array('id' => $id))->row();

		if (!$user) show_404();

		$query = $this->Model_users->delete($id);

		if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus users');
		else $message = array('status' => true, 'message' => 'Gagal menghapus users');

		$this->session->set_flashdata('message', $message);

		redirect('users/gurulist', 'refresh');
	}
}
