<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Magang extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        // $this->cekLogin();
        $this->load->model('Model_magang');
    }
    public function index()
    {
        $data['pageTitle'] = 'Pengajuan Selesai Magang';
        $data['magang'] = $this->Model_magang->get()->result();
        $data['pageContent'] = $this->load->view('magang/listpengajuan.php', $data, TRUE);
        $this->load->view('template/layout', $data);
    }
    public function surat_pengajuan()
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
            $this->form_validation->set_rules('keterangan', 'Keterangan', 'required');
            $this->form_validation->set_rules('email', 'Email', 'required');
            $this->form_validation->set_rules('tanggal_pengajuan', 'Tanggal Pengajuan', 'required');
            // $this->form_validation->set_rules('foto', 'Foto Surat', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong!');

            if ($this->form_validation->run() === TRUE) {

                $data = array(
                    'keterangan' => $this->input->post('keterangan'),
                    'email' => $this->input->post('email'),
                    'tanggal_pengajuan' => $this->input->post('tanggal_pengajuan'),
                    'foto' => $data['file']
                );



                // $config['file_name'] = 'galeritemp.csv';

                // Load library upload


                // Jika terdapat error pada proses upload maka exit


                $query = $this->Model_magang->insert($data);

                if ($query) $message = array('status' => true, 'message' => 'Data Pengajuan berhasil ditambahkan, Jawaban akan kami kirim via email, Terimakasih');
                else $message = array('status' => false, 'message' => 'Gagal menambahkan Pengajuan');

                $this->session->set_flashdata('message', $message);

                redirect('magang/surat_pengajuan', 'refresh');
            }
        }

        $data['pageTitle'] = 'Pengajuan Selesai Magang';
        $data['magang'] = $this->Model_magang->get()->result();
        $data['pageContent'] = $this->load->view('magang/pengajuanmagang.php', $data, TRUE);
        $this->load->view('template/layout', $data);
    }
    public function delete($id)
    {
        $sekolah = $this->Model_magang->get_where(array('id' => $id))->row();

        if (!$sekolah) show_404();

        $query = $this->Model_magang->delete($id);

        if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus Pengajuan');
        else $message = array('status' => true, 'message' => 'Gagal menghapus Pengajuan');

        $this->session->set_flashdata('message', $message);

        redirect('magang', 'refresh');
    }
    public function download($id)
    {
        $fileinfo = $this->Model_magang->download($id);
        $file = 'uploads/fotosurat/' . $fileinfo['foto'];
        force_download($file, NULL);
    }
    public function acc($id)
    {
        $data['pageTitle'] = 'Acc';
        $data['pendaftar'] = $this->Model_magang->ambil_id_pendaftar($id);
        $data['pageContent'] = $this->load->view('magang/magangacc.php', $data, TRUE);
        $this->load->view('template/layout', $data);
    }
    public function reject($id)
    {
        $data['pageTitle'] = 'Reject';
        $data['pendaftar'] = $this->Model_magang->ambil_id_pendaftar($id);
        $data['pageContent'] = $this->load->view('magang/magangreject.php', $data, TRUE);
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
                redirect('magang', 'refresh');
            }
        }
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
                redirect('magang', 'refresh');
            }
        }
    }
}