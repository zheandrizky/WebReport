<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pemimpin extends MY_Controller
{

  public function __construct()
  {
    parent::__construct();
        // $this->cekLogin();
    $this->load->model('Model_pemimpin');
  }

  public function index()
  {

    $data['pageTitle'] = 'list Pemimpin';
    $data['pemimpin'] = $this->Model_pemimpin->get()->result();
    if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
    $data['pageContent'] = $this->load->view('pemimpin/listpemimpin', $data, TRUE);
    $this->load->view('template/layout', $data);
  }
  public function add()
  {
    if ($this->input->post('submit')) 
    {
      $data['file'] = '';
      if (!empty($_FILES['file']['name'])) 
      {
        $config['upload_path'] = './uploads/sekolah/';

        if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
        $config['overwrite'] = TRUE;
        $config['allowed_types'] = 'jpg|png|jpeg|gif';
        $config['max_size'] = 2000;
                // $config['file_name'] = 'galeritemp.csv';
        $this->load->library('upload', $config);
        if (!$this->upload->do_upload('file')) {
          exit($this->upload->display_errors());
        }

        $data['file'] = $this->upload->data()['file_name'];
      }

      $this->form_validation->set_rules('nama_pimpinan', 'Nama Pimpinan', 'required');
      $this->form_validation->set_rules('nama_cv', 'Nama Perusahaan', 'required');

      $this->form_validation->set_message('required', '%s tidak boleh kosong!');

      $created = date('Y-m-d');

      if ($this->form_validation->run() === TRUE) 
      {
        $data = array
        (
          'nama_pimpinan' => $this->input->post('nama_pimpinan'),
          'nama_cv' => $this->input->post('nama_cv'),
          'logo' => $data['file']
        );

        $query = $this->Model_pemimpin->insert($data);

        if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan Periode');
        else $message = array('status' => false, 'message' => 'Gagal menambahkan Periode');

        $this->session->set_flashdata('message', $message);

        redirect('pemimpin/add', 'refresh');
      }
    }

    $data['pageTitle'] = 'Tambah Pemimpin';
    $data['pemimpin'] = $this->Model_pemimpin->get()->num_rows()+1;
    if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
    $data['pageContent'] = $this->load->view('pemimpin/pemimpinadd', $data, TRUE);
    $this->load->view('template/layout', $data);
  }
  public function edit($id = null)
  {
    if ($this->input->post('update')) {
      $data['file'] = '';
      if (!empty($_FILES['file']['name'])) {
        $config['upload_path'] = './uploads/sekolah/';

        if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
        $config['overwrite'] = TRUE;
        $config['allowed_types'] = 'jpg|png|jpeg|gif';
        $config['max_size'] = 5000;
        $config['remove_space'] = TRUE;
        // $config['file_name'] = 'galeritemp.csv';

        // Load library upload
        $this->load->library('upload', $config);

        // Jika terdapat error pada proses upload maka exit
        if (!$this->upload->do_upload('file')) {
          exit($this->upload->display_errors());
        }

        $data['file'] = $this->upload->data()['file_name'];
        // unlink('./uploads/sekolah/' . $gambar->gambar_sekolah); //menghapus gambar yang lama
        // $this->form_validation->set_rules('kode','Kode', 'required');
        $this->form_validation->set_rules('nama_pimpinan', 'Nama Pimpinan', 'required');
        $this->form_validation->set_rules('nama_cv', 'Nama Perusahaan', 'required');

        $this->form_validation->set_message('required', '%s tidak boleh kosong!');



        if ($this->form_validation->run() === TRUE) {

          $data = array(
            'nama_pimpinan' => $this->input->post('nama_pimpinan'),
            'nama_cv' => $this->input->post('nama_cv'),
            'logo' => $data['file']
          );

          $id = $this->input->post('id');

          $query = $this->Model_pemimpin->update($id, $data);

          if ($query) {
            $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
          } else {
            $message = array('status' => false, 'message' => 'Gagal memperbarui data');
          }

          $this->session->set_flashdata('message', $message);
          redirect('pemimpin/edit/' . $id, 'refresh');
        }
      } else {
        $this->form_validation->set_rules('nama_pimpinan', 'Nama Pimpinan', 'required');
        $this->form_validation->set_rules('nama_cv', 'Nama Perusahaan', 'required');

        $this->form_validation->set_message('required', '%s tidak boleh kosong!');

        if ($this->form_validation->run() === TRUE) {

          $data = array(
            'nama_pimpinan' => $this->input->post('nama_pimpinan'),
            'nama_cv' => $this->input->post('nama_cv')
          );

          $id = $this->input->post('id');

          $query = $this->Model_pemimpin->update($id, $data);

          if ($query) {
            $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
          } else {
            $message = array('status' => false, 'message' => 'Gagal memperbarui data');
          }

          $this->session->set_flashdata('message', $message);
          redirect('pemimpin/edit/' . $id, 'refresh');
        }
      }
    }

    $pemimpin = $this->Model_pemimpin->get_where(array('id' => $id))->row();

    if (!$pemimpin) show_404();

    $data['pageTitle'] = 'Edit Pimpinan';
    $data['pemimpin'] = $pemimpin;
    $data['pageContent'] = $this->load->view('pemimpin/pemimpinedit.php', $data, TRUE);

    $this->load->view('template/layout', $data);
  }

  //delete
  public function delete($id)
  {
    $pemimpin = $this->Model_pemimpin->get_where(array('id' => $id))->row();

    if (!$pemimpin) show_404();

    $query = $this->Model_pemimpin->delete($id);

    if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus Pimpinan');
    else $message = array('status' => true, 'message' => 'Gagal menghapus Pimpinan');

    $this->session->set_flashdata('message', $message);

    redirect('pimpinan', 'refresh');
  }
}
