<?php defined('BASEPATH') or exit('No direct script access allowed');

// Load library phpspreadsheet
// include('Auth.php');
require('./excell/vendor/autoload.php');
// save
use PhpOffice\PhpSpreadsheet\Helper\Sample;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
// End load library phpspreadsheet

class Absensi extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->cekLogin();
		$this->load->model('Model_users');
		$this->load->model('Model_periode');
		$this->load->model('Model_sekolah');
		$this->load->model('Model_kegiatan');
		$this->load->model('Model_kelas');
		$this->load->model('Model_jurusan');
		$this->load->model('Model_absensi');
		$this->load->model('Model_category');
		$this->load->model('M_grafik');
		// $this->load->library('auth');
	}

	public function index()
	{
		$data['pageTitle'] = 'Absensi';
		$data['total'] = $this->M_grafik->get_absensi();
		$data['totalusers'] = $this->Model_users->getUsers()->num_rows();
		$data['join'] = $this->Model_absensi->join_tb();
		$data['users'] = $this->Model_users->get()->result();

		if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');

		$data['pageContent'] = $this->load->view('absensi/periode_absensi.php', $data, TRUE);
		$this->load->view('template/layout', $data);
	}

	public function sekolah()
	{
		$data['pageTitle'] = 'Absensi';
		$data['total'] = $this->M_grafik->get_absensi();
		$data['totalusers'] = $this->Model_users->getUsers()->num_rows();
		$data['join'] = $this->Model_absensi->join_tb();
		$data['users'] = $this->Model_users->get()->result();
		$data['pageContent'] = $this->load->view('absensi/absensi.php', $data, TRUE);

		$this->load->view('template/layout', $data);
	}

	public function add()
	{
		if ($this->input->post('submits')) {

			$this->form_validation->set_rules('jam_masuk', 'Jam Masuk', 'required');
			$this->form_validation->set_rules('tgl', 'Tanggal', 'required|trim');
			$this->form_validation->set_rules('status', 'Status', 'required|trim');


			$this->form_validation->set_message('required', 'Klik masuk terlebih dahulu');
			$this->form_validation->set_message('min_length', '%s minimal %d karakter!');
			//$user = $this->Model_users->get_where(array('id' => $id))->row();
			if ($this->form_validation->run() === TRUE) {
				if ($this->session->userdata('level') != 'siswa') {

					$message = array('status' => false, 'message' => 'Lo Admin Bos');

					$this->session->set_flashdata('message', $message);

					redirect('absensi/add', 'refresh');
				}
				$id = $this->session->userdata('id');
				$datenow = date("Y-m-d");
				$query = $this->db->query("select jam_masuk from tb_absensi where id_siswa='$id' and tgl='$datenow' and status='1'");
				if ($query->num_rows() > 0) {
					foreach ($query->result() as $data) {
						$jammasuk = $data->jam_masuk;
					}
					$this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Kamu sudah absen masuk pada pukul ' . $jammasuk . '</div>');
					redirect('absensi/add');
				} else {
					$data = array(
						'id_siswa' => $this->input->post('id_siswa'),
						'id_periode' => $this->input->post('id_periode'),
						'id_sekolah' => $this->input->post('id_sekolah'),
						'jam_masuk' => $this->input->post('jam_masuk'),
						'jam_pulang' => $this->input->post('jam_keluar'),
						'keterangan' => $this->input->post('keterangan'),
						'tgl' => $this->input->post('tgl'),
						'status' => $this->input->post('status')
					);

					$query = $this->Model_absensi->insert($data);

					$this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Berhasil melakukan absensi</div>');

					redirect('absensi/add', 'refresh');
				}
			}
		}

		$data['pageTitle'] = 'Tambah Users';
		$data['users'] = $this->db->get_where('users', ['username' => $this->session->userdata('username')])->row_array();
		$data['sekolah'] = $this->Model_sekolah->get()->result();
		$data['periode'] = $this->Model_periode->get()->result();
		$data['kelas'] = $this->Model_kelas->get()->result();
		$data['jurusan'] = $this->Model_jurusan->get()->result();

		//Hak akses untuk level siswa
		if ($this->session->userdata('level') != 'siswa') redirect('auth/blocked');

		$data['pageContent'] = $this->load->view('absensi/absensiadd.php', $data, TRUE);

		$this->load->view('template/layout', $data);
	}

	public function editabsensi($id = null)
	{

		if ($this->input->post('submits')) {

			$this->form_validation->set_rules('jam_keluar', 'Jam Pulang', 'required');

			if ($this->form_validation->run() === TRUE) {

				$data = array(
					'jam_pulang' => $this->input->post('jam_keluar')


				);

				$query = $this->Model_absensi->update($id, $data);

				if ($query) $message = array('status' => true, 'message' => 'Berhasil mengupdate user');
				else $message = array('status' => false, 'message' => 'Gagal mengupdate user');

				$this->session->set_flashdata('message', $message);

				redirect('absensi/editabsensi/' . $id, 'refresh');
			}
		}

		$user = $this->Model_absensi->get_where(array('id' => $id))->row();
		// print_r($user);die;

		if (!$user) show_404();

		if ($this->session->userdata('level') != 'administrator') {
			$data['pageTitle'] = '403';
			$data['pageContent'] = $this->load->view('auth/blocked.php', $data, TRUE);
		}

		$data['pageTitle'] = 'PULANG';
		$data['users'] = $this->db->get_where('users', ['username' => $this->session->userdata('username')])->row_array();
		$data['sekolah'] = $this->Model_sekolah->get()->result();
		$data['absensiJoin'] = $this->Model_users->absensi_join();
		$data['periode'] = $this->Model_periode->get()->result();
		$data['kelas'] = $this->Model_kelas->get()->result();
		$data['jurusan'] = $this->Model_jurusan->get()->result();
		$data['pageContent'] = $this->load->view('absensi/editabsensi.php', $data, TRUE);


		$this->load->view('template/layout', $data);
	}

	public function khususadd()
	{

		if ($this->input->post('submitsk')) {

			$this->form_validation->set_rules('tgl_mulai', 'Tanggal Mulai', 'required');
			$this->form_validation->set_rules('tgl_akhir', 'Tanggal Akhir', 'required');


			$this->form_validation->set_message('required', '%s tidak boleh kosong!');
			$this->form_validation->set_message('min_length', '%s minimal %d karakter!');
			//$user = $this->Model_users->get_where(array('id' => $id))->row();

			//upload data
			$data['image'] = '';
			if (!empty($_FILES['image']['name'])) {
				$config['upload_path'] = './uploads/galeri/';

				if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
				$config['overwrite'] = TRUE;
				$config['allowed_types'] = 'jpg|png|jpeg|gif|pdf|docx|doc';
				$config['encrypt_name'] = TRUE;
				$config['max_size'] = '100000000';
				// $config['file_name'] = 'galeritemp.csv';

				// Load library upload
				$this->load->library('upload', $config);

				// Jika terdapat error pada proses upload maka exit
				if (!$this->upload->do_upload('image')) {
					exit($this->upload->display_errors());
				}

				$data['image'] = $this->upload->data()['file_name'];
			}

			if ($this->form_validation->run() === TRUE) {
				if ($this->session->userdata('level') != 'siswa') {

					$message = array('status' => false, 'message' => 'Lo Admin Bos');

					$this->session->set_flashdata('message', $message);

					redirect('absensi/add', 'refresh');
				}


				if ($this->input->post('status') == "1") {
					$data = array(
						'id_siswa' => $this->input->post('id_siswa'),
						'id_sekolah' => $this->input->post('id_sekolah'),
						'tgl' => $this->input->post('tgl'),
						'tgl_mulai' => $this->input->post('tgl_mulai'),
						'tgl_akhir' => $this->input->post('tgl_akhir'),
						'status' => $this->input->post('status'),
						'upload_data' => $data['image']
					);

					$query = $this->Model_absensi->insert($data);

					if ($query) $message = array('status' => true, 'message' => 'Berhasil Izin');
					else $message = array('status' => false, 'message' => 'Gagal Izin');

					$this->session->set_flashdata('message', $message);

					redirect('absensi/khususadd', 'refresh');
				} else {
					$data = array(
						'id_siswa' => $this->input->post('id_siswa'),
						'id_sekolah' => $this->input->post('id_sekolah'),
						'tgl' => $this->input->post('tgl'),
						'tgl_mulai' => $this->input->post('tgl_mulai'),
						'tgl_akhir' => $this->input->post('tgl_akhir'),
						'status' => $this->input->post('status'),
						'upload_data' => $data['image']
					);




					// $config['file_name'] = 'galeritemp.csv';

					// Load library upload


					// Jika terdapat error pada proses upload maka exit


					$query = $this->Model_absensi->insert($data);

					if ($query) $message = array('status' => true, 'message' => 'Berhasil Izin');
					else $message = array('status' => false, 'message' => 'Gagal Izin');

					$this->session->set_flashdata('message', $message);

					redirect('absensi/khususadd', 'refresh');
				}
			}
		}

		$data['pageTitle'] = 'Tambah Users';
		$data['lol'] = $this->Model_users->get_users()->result();
		$data['users'] = $this->db->get_where('users', ['username' => $this->session->userdata('username')])->row_array();
		$data['sekolah'] = $this->Model_sekolah->get()->result();
		$data['periode'] = $this->Model_periode->get()->result();
		$data['kelas'] = $this->Model_kelas->get()->result();
		$data['jurusan'] = $this->Model_jurusan->get()->result();

		//Hak akses untuk level siswa
		if ($this->session->userdata('level') != 'siswa') redirect('auth/blocked');
		$data['pageContent'] = $this->load->view('absensi/absensikhususadd.php', $data, TRUE);

		$this->load->view('template/layout', $data);
	}

	//kegiatan add
	// public function kegiatanadd()
	// {

	// 	if ($this->input->post('simpan')) {

	// 		$this->form_validation->set_rules('kegiatan', 'Kegiatan', 'required');
	// 		$this->form_validation->set_rules('tgl_kegiatan', 'Tgl Kegiatan', 'required');
	// 		$this->form_validation->set_rules('uraian', 'Uraian', 'required');
	// 		$this->form_validation->set_message('required', '%s tidak boleh kosong!');

	// 		if ($this->form_validation->run() === TRUE) {
	// 			$data = array(
	// 				'id_siswa' => $this->input->post('id_siswa'),
	// 				'id_periode' => $this->input->post('id_periode'),
	// 				'id_sekolah' => $this->input->post('id_sekolah'),
	// 				'kegiatan' => $this->input->post('kegiatan'),
	// 				'tgl_kegiatan' => $this->input->post('tgl_kegiatan'),
	// 				'uraian' => $this->input->post('uraian'),
	// 			);

	// 			$query = $this->Model_kegiatan->insert($data);

	// 			if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan kegiatan');
	// 			else $message = array('status' => false, 'message' => 'Gagal menambahkan kegiatan');

	// 			$this->session->set_flashdata('message', $message);

	// 			redirect('absensi/kegiatanadd', 'refresh');
	// 		}
	// 	}
	// 	//end insert kegiatan

	// 	$data['pageTitle'] = 'Tambah Kegiatan';
	// 	$data['user'] = $this->db->get_where('users', ['username' => $this->session->userdata('username')])->row_array();
	// 	//Hak akses untuk level siswa
	// 	if ($this->session->userdata('level') != 'siswa') redirect('auth/blocked');
	// 	$data['pageContent'] = $this->load->view('absensi/kegiatanadd.php', $data, TRUE);
	// 	$this->load->view('template/layout', $data);
	// }

	public function kegiatanadd($id = null)
	{

		if ($this->input->post('simpan')) {
			$data['file'] = '';
			if (!empty($_FILES['file']['name'])) {
				$config['upload_path'] = './uploads/sekolah/';

				if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
				$config['overwrite'] = TRUE;
				$config['allowed_types'] = 'jpg|png|jpeg|gif';
				$config['max_size'] = 2000;
				// $config['file_name'] = 'galeritemp.csv';

				// Load library upload
				$this->load->library('upload', $config);

				// Jika terdapat error pada proses upload maka exit
				if (!$this->upload->do_upload('file')) {
					exit($this->upload->display_errors());
				}

				$data['file'] = $this->upload->data()['file_name'];
			}
			// $this->form_validation->set_rules('kegiatan', 'Kegiatan', 'required');
			$this->form_validation->set_rules('tgl_kegiatan', 'Tgl Kegiatan', 'required');
			$this->form_validation->set_rules('uraian', 'Uraian', 'required');
			$this->form_validation->set_rules('id_category', 'Kategory', 'required');
			// $this->form_validation->set_rules('gambar_kegiatan', 'Gambar Kegiatan', 'required');
			$this->form_validation->set_message('required', '%s tidak boleh kosong!');


			if ($this->form_validation->run() === TRUE) {
				$data = array(
					'id_siswa' => $this->input->post('id_siswa'),
					'id_periode' => $this->input->post('id_periode'),
					'id_sekolah' => $this->input->post('id_sekolah'),
					'id_category' => $this->input->post('id_category'),
					// 'kegiatan' => $this->input->post('kegiatan'),
					'tgl_kegiatan' => $this->input->post('tgl_kegiatan'),
					'uraian' => $this->input->post('uraian'),
					'gambar_kegiatan' => $data['file']
				);

				$query = $this->Model_kegiatan->insert($data);

				if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan kegiatan');
				else $message = array('status' => false, 'message' => 'Gagal menambahkan kegiatan');

				$this->session->set_flashdata('message', $message);

				redirect('absensi/kegiatanadd', 'refresh');
			}
		}
		//end insert kegiatan

		$data['pageTitle'] = 'Tambah Kegiatan';
		$data['user'] = $this->db->get_where('users', ['username' => $this->session->userdata('username')])->row_array();
		// $data['category'] = $this->Model_category->get()->result();
		$data['category'] = $this->Model_category->ambil_id_category($id);
		//Hak akses untuk level siswa
		if ($this->session->userdata('level') != 'siswa') redirect('auth/blocked');
		$data['pageContent'] = $this->load->view('absensi/kegiatanadd.php', $data, TRUE);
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
				redirect('absensi/khususadd/' . $id, 'refresh');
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

				redirect('absensi/history/edit/' . $id, 'refresh');
			}
		}

		$user = $this->Model_users->get_where(array('id' => $id))->row();
		// print_r($user);die;

		if (!$user) show_404();

		$data['pageTitle'] = 'Edit Users';
		$data['user'] = $user;
		$data['sekolah'] = $this->Model_sekolah->get()->result();
		$data['absensiJoin'] = $this->Model_users->absensi_join();
		$data['periode'] = $this->Model_periode->get()->result();
		$data['kelas'] = $this->Model_kelas->get()->result();
		$data['jurusan'] = $this->Model_jurusan->get()->result();
		$data['pageContent'] = $this->load->view('absensi/khususadd.php', $data, TRUE);

		$this->load->view('template/layout', $data);
	}

	public function delete($id)
	{
		$user = $this->Model_absensi->get_where(array('id' => $id))->row();

		if (!$user) show_404();

		$query = $this->Model_absensi->delete($id);

		if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus users');
		else $message = array('status' => true, 'message' => 'Gagal menghapus users');

		$this->session->set_flashdata('message', $message);

		redirect('users', 'refresh');
	}

	public function history()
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
						'nama_lengkap' => $result[$i]["NAMALENGKAP"],


					);
					// print_r($data);
					$query = $this->Model_users->insert($data);
				}
				if ($query) $message = array('status' => true, 'message' => 'Berhasil import data');
				else $message = array('status' => true, 'message' => 'Gagal import data');

				$this->session->set_flashdata('message', $message);

				redirect('history');
			}
		}

		$data['pageTitle'] = 'History';
		//join
		$data['absensiJoin'] = $this->Model_users->absensi_join();
		$data['users'] = $this->db->get_where('users', ['username' => $this->session->userdata('username')])->row_array();

		//Hak akses untuk level siswa
		if ($this->session->userdata('level') != 'siswa') redirect('auth/blocked');
		$data['pageContent'] = $this->load->view('absensi/historylist.php', $data, TRUE);

		$this->load->view('template/layout', $data);
	}

	public function detail_sekolah($id)
	{
		$data['pageTitle'] = 'Detail Absensi Siswa';
		//menampilkan nama lengkap berdasarkan id yang di klik
		$data['nama'] = $this->Model_absensi->join_sekolah($id);
		//End nama lengkap

		$data['detail'] = $this->Model_absensi->get_where(array('id' => $id))->result();
		$data['pageContent'] = $this->load->view('absensi/absensi', $data, TRUE);
		$this->load->view('template/layout', $data);
	}

	public function detail_absensi($id = null)
	{
		$data['pageTitle'] = 'Detail Absensi Siswa';
		//menampilkan nama lengkap berdasarkan id yang di klik
		$data['nama'] = $this->Model_absensi->join_nama($id);

		$data['join'] = $this->Model_absensi->get_excell($id);
		//End nama lengkap

		$data['detail'] = $this->Model_absensi->get_where(array('id_siswa' => $id))->result();
		$data['pageContent'] = $this->load->view('absensi/detail_absensi', $data, TRUE);
		$this->load->view('template/layout', $data);
		// if ($this->session->userdata('level') != 'sekolah');
		// if ($this->session->userdata('level') != 'guru');
	}

	public function cellColor($color)
	{
		$cellColor = [
			'fill' => [
				'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
				'color' => ['rgb' => $color]
			]
		];

		return $cellColor;
	}

	// Export ke excel
	public function export($id)
	{
		$exc = $this->Model_absensi->get_excel($id);
		$absensi = $this->Model_absensi->listing($id);
		// Create new Spreadsheet object
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$horizontalCenter = [
			'alignment' => [
				'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
			]
		];


		$border = [
			'borders' => [
				'allBorders' => [
					'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
					'color' => ['rgb' => '000000'],
				],
			],
		];


		$styleArray = array(
			'font'  => array(
				'bold'  => true,
				'color' => array('rgb' => 'FFFFFF'),
				// 'size'  => 15,
				// 'name'  => 'Verdana'
			)
		);

		// Set document properties
		$spreadsheet->getProperties()->setCreator('Andoyo - Java Web Media')
			->setLastModifiedBy('Andoyo - Java Web Medi')
			->setTitle('Office 2007 XLSX Test Document')
			->setSubject('Office 2007 XLSX Test Document')
			->setDescription('Test document for Office 2007 XLSX, generated using PHP classes.')
			->setKeywords('office 2007 openxml php')
			->setCategory('Test result file');

		// Add some data
		foreach ($absensi as $row1) {

			$spreadsheet->setActiveSheetIndex(0)
				->setCellValue('B2', 'LAPORAN ABSENSI SISWA ' . $row1->nama_lengkap)
				->setCellValue('B3', 'NO')
				->setCellValue('C3', 'TANGGAL')
				->setCellValue('D3', 'STATUS')
				->setCellValue('E3', 'KETERANGAN');

			// Menggabungkan Kolom 
			$sheet->mergeCells('B2:E2');

			// Mengatur Jarak Kolom
			$sheet->getColumnDimension('B')->setWidth(5);
			$sheet->getColumnDimension('C')->setAutoSize(true);
			$sheet->getColumnDimension('D')->setWidth(17);
			$sheet->getColumnDimension('E')->setAutoSize(true);

			// Mengatur Teks di Tengah
			$sheet->getStyle('B2:E2')->applyFromArray($horizontalCenter);

			// Warna Kolom 
			$sheet->getStyle('B2:E2')->applyFromArray($this->cellColor('1E5474'));
			$sheet->getStyle('B3:E3')->applyFromArray($this->cellColor('E6E6E6'));
		}


		// Miscellaneous glyphs, UTF-8
		$i = 4;
		$start = 2;
		$no = 1;
		$lol = "";
		foreach ($exc as $row2) {
			if ($row2->status == 1) {
				$lol = 'MASUK';
			} else {
				$lol = 'GAK MASUK';
			}

			$spreadsheet->setActiveSheetIndex(0)
				->setCellValue('B' . $i, $no)
				->setCellValue('C' . $i, $row2->tgl)
				->setCellValue('D' . $i, $lol)
				->setCellValue('E' . $i, $row2->keterangan);
			$no++;
			$i++;
		}
		$sheet->getStyle('B' . $start . ':E' . ($i - 1))->applyFromArray($border);
		$sheet->getStyle('B' . $start . ':E' . $i)->applyFromArray($horizontalCenter);

		// $spreadsheet->setActiveSheetIndex(0)
		// 	->setCellValue('B' . $i, 'RATA RATA')
		// 	->setCellValue('E' . $i, 'SAKJUTA');
		// $sheet->mergeCells('B' . $i . ':D' . $i);

		// Mengganti Warna Font 
		$spreadsheet->getActiveSheet()->getStyle('B2:E2')->applyFromArray($styleArray);

		// Rename worksheet
		$spreadsheet->getActiveSheet()->setTitle('Report Excel ' . date('d-m-Y H'));

		// Set active sheet index to the first sheet, so Excel opens this as the first sheet
		$spreadsheet->setActiveSheetIndex(0);

		// Redirect output to a client’s web browser (Xlsx)
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="Report Excel.xlsx"');
		header('Cache-Control: max-age=0');
		// If you're serving to IE 9, then the following may be needed
		header('Cache-Control: max-age=1');

		// If you're serving to IE over SSL, then the following may be needed
		header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
		header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
		header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
		header('Pragma: public'); // HTTP/1.0

		$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
		$writer->save('php://output');
		exit;
	}


	/* End of file Laporan.php */
	/* Location: ./application/controllers/Laporan.php */
}
