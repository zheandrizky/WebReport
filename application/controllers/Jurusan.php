<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Jurusan extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->cekLogin();
        $this->load->model('model_jurusan');
        //   $this->load->model('model_tahunajaran');
        //   $this->load->model('model_jenjang');

    }

    //Index
    public function index()
    {
        if ($this->input->post('upload')) {
            if (!empty($_FILES['file']['name'])) {
                $config['upload_path'] = './uploads/temp/';

                if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
                $config['overwrite'] = TRUE;
                $config['allowed_types'] = 'csv';
                $config['max_size'] = 2000;
                $config['file_name'] = 'jurusantemp.csv';

                // Load library upload
                $this->load->library('upload', $config);

                // Jika terdapat error pada proses upload maka exit
                if (!$this->upload->do_upload('file')) {
                    exit($this->upload->display_errors());
                }

                $data['file'] = $this->upload->data()['file_name'];

                $this->load->library('CSVReader');
                $result =   $this->csvreader->parse_file('./uploads/temp/jurusantemp.csv');

                for ($i = 1; $i < count($result) + 1; $i++) {

                    $data = array(
                        'id' => $result[$i]["ID"],
                        'kode' => $result[$i]["KODE"],
                        'nama_jurusan' => $result[$i]["NAMA_JURUSAN"],
                        'detail' => $result[$i]["DETAIL"],
                    );
                    print_r($data);
                    $query = $this->model_jurusan->insert($data);
                }
                if ($query) $message = array('status' => true, 'message' => 'Berhasil import data');
                else $message = array('status' => true, 'message' => 'Gagal import data');

                $this->session->set_flashdata('message', $message);

                redirect('jurusan');
            }
        }

        $data['pageTitle'] = 'Jurusan';
        $data['jurusan'] = $this->model_jurusan->get()->result();
		if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('jurusan/jurusanlist', $data, TRUE);
        $this->load->view('template/layout', $data);
    }

    //tambah
    public function tambah()
    {
        if ($this->input->post('submit')) {

            $this->form_validation->set_rules('kode', 'Kode Tahun', 'required');
            $this->form_validation->set_rules('nama_jurusan', 'Nama Jurusan', 'required');
            $this->form_validation->set_rules('detail', 'Detail', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong!');

            $created = date('Y-m-d');

            if ($this->form_validation->run() === TRUE) {
                $data = array(
                    // 'username' => $this->input->post('username'),
                    'kode' => $this->input->post('kode'),
                    'nama_jurusan' => $this->input->post('nama_jurusan'),
                    'detail' => $this->input->post('detail')
                    // 'date_create' => $created
                );

                $query = $this->model_jurusan->insert($data);

                if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan jurusan');
                else $message = array('status' => false, 'message' => 'Gagal menambahkan jurusan');

                $this->session->set_flashdata('message', $message);

                redirect('jurusan/tambah', 'refresh');
            }
        }

        $data['pageTitle'] = 'Tambah Jurusan';
        //   $data['tahunajaran'] = $this->model_tahunajaran->get()->result();
        $data['jumlahjurusan'] = $this->model_jurusan->get()->num_rows() + 1;
        //   $data['jenjang'] = $this->model_jenjang->get()->result();
		if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('jurusan/jurusanadd', $data, TRUE);
        $this->load->view('template/layout', $data);
    }

    //Edit
    public function edit($id = null)
    {
        if ($this->input->post('update')) {

            $this->form_validation->set_rules('kode', 'Kode Jurusan', 'required');
            $this->form_validation->set_rules('nama_jurusan', 'Jurusan', 'required');
            $this->form_validation->set_rules('detail', 'Detail', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong!');

            if ($this->form_validation->run() === TRUE) {

                $data = array(
                    // 'username' => $this->input->post('username'),
                    'kode' => $this->input->post('kode'),
                    'nama_jurusan' => $this->input->post('nama_jurusan'),
                    'detail' => $this->input->post('detail')
                );

                $id = $this->input->post('id');

                $query = $this->model_jurusan->update($id, $data);

                if ($query) {
                    $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
                } else {
                    $message = array('status' => false, 'message' => 'Gagal memperbarui data');
                }

                $this->session->set_flashdata('message', $message);
                redirect('jurusan/edit/' . $id, 'refresh');
            }
        }
        $jurusan = $this->model_jurusan->get_where(array('id' => $id))->row();

        if (!$jurusan) show_404();

        $data['pageTitle'] = 'Edit Tahun Ajaran';
        $data['jurusan'] = $jurusan;
		if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
        // $data['tahunajaran'] = $this->model_tahunajaran->get()->result();
        // $data['jenjang'] = $this->model_jenjang->get()->result();
        $data['pageContent'] = $this->load->view('jurusan/jurusanedit.php', $data, TRUE);

        $this->load->view('template/layout', $data);
    }

    //delete
    public function delete($id)
    {
        $jurusan = $this->model_jurusan->get_where(array('id' => $id))->row();

        if (!$jurusan) show_404();

        $query = $this->model_jurusan->delete($id);

        if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus jurusan');
        else $message = array('status' => true, 'message' => 'Gagal menghapus jurusan');

        $this->session->set_flashdata('message', $message);

        redirect('jurusan', 'refresh');
    }
}
