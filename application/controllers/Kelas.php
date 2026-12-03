<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kelas extends MY_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->cekLogin();
    $this->load->model('model_kelas');
    // $this->load->model('model_tahunajaran');
    // $this->load->model('model_jenjang');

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
            'kode' => $result[$i]["KODE"],
            'nama_kelas' => $result[$i]["NAMA_KELAS"]
          );
          print_r($data);
          $query = $this->model_kelas->insert($data);
        }
        if ($query) $message = array('status' => true, 'message' => 'Berhasil import data');
        else $message = array('status' => true, 'message' => 'Gagal import data');

        $this->session->set_flashdata('message', $message);

        redirect('kelas');
      }
    }

    $data['pageTitle'] = 'Kelas';
    $data['kelas'] = $this->model_kelas->get()->result();
	if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
    $data['pageContent'] = $this->load->view('kelas/kelaslist', $data, TRUE);
    $this->load->view('template/layout', $data);
  }

  public function add()
  {
    if ($this->input->post('submit')) {

      $this->form_validation->set_rules('kode', 'Kode Tahun', 'required');
      $this->form_validation->set_rules('nama_kelas', 'Nama Kelas', 'required');

      $this->form_validation->set_message('required', '%s tidak boleh kosong!');

      $created = date('Y-m-d');

      if ($this->form_validation->run() === TRUE) {
        $data = array(
          // 'username' => $this->input->post('username'),
          'kode' => $this->input->post('kode'),
          'nama_kelas' => $this->input->post('nama_kelas')
          // 'date_create' => $created
        );

        $query = $this->model_kelas->insert($data);

        if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan kelas');
        else $message = array('status' => false, 'message' => 'Gagal menambahkan kelas');

        $this->session->set_flashdata('message', $message);

        redirect('kelas/add', 'refresh');
      }
    }

    $data['pageTitle'] = 'Tambah Kelas';
    // $data['tahunajaran'] = $this->model_tahunajaran->get()->result();
    $data['jumlahkelas'] = $this->model_kelas->get()->num_rows() + 1;
    // $data['jenjang'] = $this->model_jenjang->get()->result();
	if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
    $data['pageContent'] = $this->load->view('kelas/kelasadd', $data, TRUE);
    $this->load->view('template/layout', $data);
  }

  public function edit($id = null)
  {
    if ($this->input->post('update')) {

      $this->form_validation->set_rules('kode', 'Kode Tahun', 'required');
      $this->form_validation->set_rules('nama_kelas', 'Nama Kelas', 'required');

      $this->form_validation->set_message('required', '%s tidak boleh kosong!');

      if ($this->form_validation->run() === TRUE) {

        $data = array(
          // 'username' => $this->input->post('username'),
          'kode' => $this->input->post('kode'),
          'nama_kelas' => $this->input->post('nama_kelas')
        );

        $id = $this->input->post('id');

        $query = $this->model_kelas->update($id, $data);

        if ($query) {
          $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
        } else {
          $message = array('status' => false, 'message' => 'Gagal memperbarui data');
        }

        $this->session->set_flashdata('message', $message);
        redirect('kelas/edit/' . $id, 'refresh');
      }
    }

    $kelas = $this->model_kelas->get_where(array('id' => $id))->row();

    if (!$kelas) show_404();

    $data['pageTitle'] = 'Edit Tahun Ajaran';
    $data['kelas'] = $kelas;
    // $data['tahunajaran'] = $this->model_tahunajaran->get()->result();
    // $data['jenjang'] = $this->model_jenjang->get()->result();
	if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
    $data['pageContent'] = $this->load->view('kelas/kelasedit.php', $data, TRUE);

    $this->load->view('template/layout', $data);
  }

  public function delete($id)
  {
    $kelas = $this->model_kelas->get_where(array('id' => $id))->row();

    if (!$kelas) show_404();

    $query = $this->model_kelas->delete($id);

    if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus kelas');
    else $message = array('status' => true, 'message' => 'Gagal menghapus kelas');

    $this->session->set_flashdata('message', $message);

    redirect('kelas', 'refresh');
  }
}
