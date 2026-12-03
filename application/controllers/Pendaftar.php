<?php

class Pendaftar extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        // $this->cekLogin();
        $this->load->model('Model_users');
        // $this->load->model('Model_periode');
        $this->load->model('Model_sekolah');
        $this->load->model('Model_pendaftar');
    }
    public function index()
    {
        $data['pageTitle'] = 'Pendaftar OJT';
        $data['pendaftaran'] = $this->Model_pendaftar->get()->result();
        if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('pendaftar/pendaftarlist.php', $data, TRUE);
        $this->load->view('template/layout', $data);
    }
    public function daftarpeserta()
    {
        if ($this->input->post('submit')) {
            $data['file'] = '';
            if (!empty($_FILES['file']['name'])) {
                $config['upload_path'] = './uploads/fotosurat/';

                if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
                $config['overwrite'] = TRUE;
                $config['allowed_types'] = 'jpg|png|jpeg|gif|pdf';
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
            $this->form_validation->set_rules('nama_sekolah', 'Nama Sekolah', 'required');
            // $this->form_validation->set_rules('nis', 'Nis', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required');
            $this->form_validation->set_rules('tgl_masuk', 'Tgl Masuk', 'required');
            $this->form_validation->set_rules('tgl_keluar', 'Tgl Keluar', 'required');
            // $this->form_validation->set_rules('jenjang', 'Jenjang', 'required');
            // $this->form_validation->set_rules('active', 'Active', 'required|in_list[0,1]');

            $this->form_validation->set_message('required', '%s tidak boleh kosong!');
            // $this->form_validation->set_message('min_length', '%s minimal %d karakter!');

            if ($this->form_validation->run() === TRUE) {

                $data = array(
                    // 'nis' => $this->input->post('nis'),
                    'nama_sekolah' => $this->input->post('nama_sekolah'),
                    /*'id_periode' => $this->input->post('id_periode'),
					'id_sekolah' => $this->input->post('id_sekolah'),
					'id_kelas' => $this->input->post('id_kelas'),
					'id_jurusan' => $this->input->post('id_jurusan'),*/
                    'alamat_sekolah' => $this->input->post('alamat_sekolah'),
                    'email' => $this->input->post('email'),
                    // 'notelp' => $this->input->post('notelp'),
                    // 'tempat_lahir' => $this->input->post('tempat_lahir'),
                    'tgl_masuk' => $this->input->post('tgl_masuk'),
                    'tgl_keluar' => $this->input->post('tgl_keluar'),
                    'foto_surat' => $data['file'],
                    'keperluan' => $this->input->post('keperluan')
                    // 'level' => 'siswa',
                    // 'active' => $this->input->post('active'),
                    // 'date_create' => date('Y-m-d')
                );



                // $config['file_name'] = 'galeritemp.csv';

                // Load library upload


                // Jika terdapat error pada proses upload maka exit


                $query = $this->Model_pendaftar->insert($data);

                if ($query) $message = array('status' => true, 'message' => 'Data pendaftaran berhasii ditambahkan, Jawaban akan kami kirim via email, Terimakasih');
                else $message = array('status' => false, 'message' => 'Gagal menambahkan pendaftaran');

                $this->session->set_flashdata('message', $message);

                redirect('pendaftar/daftarpeserta', 'refresh');
            }
        }

        $data['pageTitle'] = 'Pendaftaran';
        /*$data['sekolah'] = $this->Model_sekolah->get()->result();*/
        $data['jurusan'] = $this->Model_pendaftar->get()->result();
        // $data['periode'] = $this->Model_periode->get()->result();
        // $data['kelas'] = $this->Model_kelas->get()->result();
        // $data['jurusan'] = $this->Model_jurusan->get()->result();
        $data['pageContent'] = $this->load->view('pendaftar/pendaftarlist.php', $data, TRUE);

        $this->load->view('template/daftarpeserta', $data);
    }

    public function acc($id)
    {
        $data['pageTitle'] = 'Pendaftar OJT';
        $data['pendaftar'] = $this->Model_pendaftar->ambil_id_pendaftar($id);
        $data['pageContent'] = $this->load->view('pendaftar/pendaftaracc.php', $data, TRUE);
        $this->load->view('template/layout', $data);
    }

    public function actacc()
    {
        if (isset($_POST['submit_email'])) {
            // $nama_sekolah = $this->input->post('nama_sekolah');
            $email = $this->input->post('email');
            $message = $this->input->post('message');
            $subject = $this->input->post('subject');

            if (!empty($email)) {
                // Konfigurasi email
                $config = [
                    'mailtype'  => 'html',
                    'charset'   => 'utf-8',
                    'protocol'  => 'smtp',
                    'mailpath' => '/usr/sbin/sendmail',
                    'smtp_host' => 'smtp.gmail.com',
                    // 'smtp_host' => 'ssl://smtp.googlemail.com',
                    // 'smtp_host' => 'ssl://smtp.googlemail.com',
                    'smtp_user' => 'sapiunyu01@gmail.com',  // Email gmail
                    'smtp_pass'   => 'Akukamu2',  // Password gmail
                    'smtp_crypto' => 'ssl',
                    'smtp_port'   => 465,
                    'crlf'    => "\r\n",
                    // 'newline' => "\r\n"
                ];
                // Load library email dan konfigurasinya
                $this->load->library('email', $config);

                //bismillah fix
                $this->email->set_newline("\r\n");

                // Email dan nama pengirim
                $this->email->from('sapiunyu01@gmail.com', 'CV. Purnama Kreatifa');

                // Email penerima
                $this->email->to($email); // Ganti dengan email tujuan

                // Lampiran email, isi dengan url/path file
                // $this->email->attach('');

                // Subject email
                $this->email->subject($subject);

                // Isi email
                $this->email->message($message);

                // Tampilkan pesan sukses atau error
                // $query = $this->email->send(FALSE);
                // print_r($this->email->print_debugger());
                // die;
                $query = $this->email->send();

                if ($query) $message = array('status' => true, 'message' => 'Sukses Mengirim Email - Acc');
                else $message = array('status' => true, 'message' => 'Gagal Mengirim Email - Acc');

                $this->session->set_flashdata('message', $message);

                // Tampilkan pesan sukses atau error
                // if ($this->email->send()) {
                //     echo 'Sukses! email berhasil dikirim.';
                // } else {
                //     echo 'Error! email tidak dapat dikirim.';
                // }
                redirect('pendaftar', 'refresh');
            }
        }
    }

    public function reject($id)
    {
        $data['pageTitle'] = 'Reject Pendaftaran';
        $data['pendaftar'] = $this->Model_pendaftar->ambil_id_pendaftar($id);
        $data['pageContent'] = $this->load->view('pendaftar/pendaftareject.php', $data, TRUE);
        $this->load->view('template/layout', $data);
    }
    public function actreject()
    {
        if (isset($_POST['submit_email'])) {
            // $nama_sekolah = $this->input->post('nama_sekolah');
            $email = $this->input->post('email');
            $message = $this->input->post('message');
            $subject = $this->input->post('subject');

            if (!empty($email)) {
                // Konfigurasi email
                $config = [
                    'mailtype'  => 'html',
                    'charset'   => 'utf-8',
                    'protocol'  => 'smtp',
                    'mailpath' => '/usr/sbin/sendmail',
                    'smtp_host' => 'smtp.gmail.com',
                    // 'smtp_host' => 'ssl://smtp.googlemail.com',
                    // 'smtp_host' => 'ssl://smtp.googlemail.com',
                    'smtp_user' => 'sapiunyu01@gmail.com',  // Email gmail
                    'smtp_pass'   => 'Akukamu2',  // Password gmail
                    'smtp_crypto' => 'ssl',
                    'smtp_port'   => 465,
                    'crlf'    => "\r\n",
                    // 'newline' => "\r\n"
                ];
                // Load library email dan konfigurasinya
                $this->load->library('email', $config);

                //bismillah fix
                $this->email->set_newline("\r\n");

                // Email dan nama pengirim
                $this->email->from('no-reply@gmail.com', 'CV. Purnama Kreatifa');

                // Email penerima
                $this->email->to($email); // Ganti dengan email tujuan

                // Lampiran email, isi dengan url/path file
                // $this->email->attach('');

                // Subject email
                $this->email->subject($subject);

                // Isi email
                $this->email->message($message);

                // Tampilkan pesan sukses atau error
                // $query = $this->email->send(FALSE);
                // print_r($this->email->print_debugger());
                // die;
                $query = $this->email->send();

                if ($query) $message = array('status' => true, 'message' => 'Sukses Mengirim Email - Reject');
                else $message = array('status' => true, 'message' => 'Gagal Mengirim Email - Reject');

                $this->session->set_flashdata('message', $message);

                // Tampilkan pesan sukses atau error
                // if ($this->email->send()) {
                //     echo 'Sukses! email berhasil dikirim.';
                // } else {
                //     echo 'Error! email tidak dapat dikirim.';
                // }
                redirect('pendaftar', 'refresh');
            }
        }
    }

    public function daftarsekolah()
    {
        if ($this->input->post('submit')) {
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


            $this->form_validation->set_rules('username', 'Username', 'required|min_length[5]|is_unique[users.username]');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[5]');
            $this->form_validation->set_rules('nama_lengkap', 'Nama Akun', 'required');
            // $this->form_validation->set_rules('alamat_sekolah', 'Alamat Sekolah', 'required');
            // $this->form_validation->set_rules('website_sekolah', 'Website Sekolah', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required');
            $this->form_validation->set_rules('id_sekolah', 'Sekolah', 'required');
            // $this->form_validation->set_rules('gambar_sekolah', 'Gambar Sekolah', 'required');

            $this->form_validation->set_message('is_unique', '{field} Sudah Dipake');
            $this->form_validation->set_message('required', '%s tidak boleh kosong!');

            if ($this->form_validation->run() ===  TRUE){
                // $username = $this->input->post('username');
                // $password = $this->input->post('password');
                // $nama_lengkap = $this->input->post('nama_lengkap');
                // // $alamat_sekolah = $this->input->post('alamat_sekolah');
                // // $website_sekolah = $this->input->post('website_sekolah');
                // $email = $this->input->post('email');
                // $id_sekolah = $this->input->post('id_sekolah');

                $data = array(
                    'username' => $this->input->post('username'),
                    'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                    'nama_lengkap' => $this->input->post('nama_lengkap'),
                    'email' => $this->input->post('email'),
                    'id_sekolah' => $this->input->post('id_sekolah'),
                    'level' =>'sekolah'
                );
                // $data = array(
                //     'username' => $this->input->post('username'),
                //     'password' => $this->input->post('password'),
                //     'nama_sekolah' => $this->input->post('nama_sekolah'),
                //     'alamat_sekolah' => $this->input->post('alamat_sekolah'),
                //     'website_sekolah' => $this->input->post('website_sekolah'),
                //     'email' => $this->input->post('email'),
                //     'gambar_sekolah' => $data['file']
                //     // 'date_create' => $created
                // );

                $query = $this->Model_users->insert($data);

                if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan Akun Sekolah, Silahkan Login');
                else $message = array('status' => false, 'message' => 'Gagal menambahkan sekolah');

                $this->session->set_flashdata('message', $message);

                redirect('auth/login', 'refresh');
            }
        }
        $data['sekolah'] = $this->Model_sekolah->get()->result();
        $data['pageTitle'] = 'Buat Akun Sekolah';
        //$data['pageContent'] = $this->load->view('sekolah/sekolahadd', $data, TRUE);
        $this->load->view('template/daftarsekolah', $data);
    }

    public function download($id)
    {
        $fileinfo = $this->Model_pendaftar->download($id);
        $file = 'uploads/fotosurat/' . $fileinfo['foto_surat'];
        force_download($file, NULL);
    }

    //delete
    public function delete($id)
    {
        $pendaftar = $this->Model_pendaftar->get_where(array('id' => $id))->row();

        if (!$pendaftar) show_404();

        $query = $this->Model_pendaftar->delete($id);

        if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus pendaftar');
        else $message = array('status' => true, 'message' => 'Gagal menghapus Pendaftar');

        $this->session->set_flashdata('message', $message);

        redirect('pendaftar', 'refresh');
    }
    public function detailpendaftar($id)
    {
        $data['pendaftaran'] = $this->model_kegiatan->ambil_id_pendaftar($id);
        $this->load->view('template/layout', $data);
    }
}
