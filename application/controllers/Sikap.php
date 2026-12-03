<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sikap extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->cekLogin();
        $this->load->model('Model_users');
        $this->load->model('Model_nilai');
        $this->load->model('Model_sikap');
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
        if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('sikap/pilih_siswa.php', $data, TRUE);

        $this->load->view('template/layout', $data);
    }

    public function list_sikap_sertifikat($id)
    {
        $data['pageTitle'] = 'List Sikap Sertifikat';
        $data['sikap'] = $this->Model_nilai->ambil_id_siswa($id)->result();
        if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('sikap/list_sikap.php', $data, TRUE);
        $this->load->view('template/layout', $data);
    }

    public function add()
    {
        if ($this->input->post('submit')) {

            $this->form_validation->set_rules('id_sikap', 'Sikap', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong!');

            $created = date('Y-m-d');

            if ($this->form_validation->run() === TRUE) {
                $data = array(
                    'id_sikap' => $this->input->post('id_sikap')
                    // 'alamat_sekolah' => $this->input->post('alamat_sekolah')
                    // 'date_create' => $created
                );

                $query = $this->Model_nilai->insert($data);

                if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan Sikap');
                else $message = array('status' => false, 'message' => 'Gagal menambahkan Sikap');

                $this->session->set_flashdata('message', $message);

                redirect('sikap/add', 'refresh');
            }
        }

        $data['pageTitle'] = 'Tambah Sikap';
        // $data['jumlahsekolah'] = $this->model_sekolah->get()->num_rows() + 1;
        $data['sikap'] = $this->Model_sikap->get()->result();
        if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('sikap/sikapadd', $data, TRUE);
        $this->load->view('template/layout', $data);
    }
}