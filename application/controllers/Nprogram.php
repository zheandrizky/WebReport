<?php
defined('BASEPATH') or exit('No direct script access allowed');

class nprogram extends MY_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->cekLogin();
    $this->load->model('model_nprogram');
    $this->load->model('model_program');
  }

  public function index()
  {

    // if ($this->input->post('upload')) {
    //   if (!empty($_FILES['file']['name'])) {
    //     $config['upload_path'] = './uploads/temp/';

    //     if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
    //     $config['overwrite'] = TRUE;
    //     $config['allowed_types'] = 'csv';
    //     $config['max_size'] = 2000;
    //     $config['file_name'] = 'programtemp.csv';

    //     // Load library upload
    //     $this->load->library('upload', $config);

    //     // Jika terdapat error pada proses upload maka exit
    //     if (!$this->upload->do_upload('file')) {
    //       exit($this->upload->display_errors());
    //     }

    //     $data['file'] = $this->upload->data()['file_name'];

    //     $this->load->library('CSVReader');
    //     $result =   $this->csvreader->parse_file('./uploads/temp/programtemp.csv');

    //     for ($i = 1; $i < count($result) + 1; $i++) {

    //       $data = array(
    //         'id' => $result[$i]["ID"],
    //         'judul' => $result[$i]["JUDUL"],
    //         'isi' => $result[$i]["ISI"],
    //         'date_create' => date('Y-m-d')

    //       );
    //       // print_r($data);
    //       $query = $this->model_program->insert($data);
    //     }
    //     if ($query) $message = array('status' => true, 'message' => 'Berhasil import data');
    //     else $message = array('status' => true, 'message' => 'Gagal import data');

    //     $this->session->set_flashdata('message', $message);

    //     redirect('program');
    //   }
    // }
    // $data['pageTitle'] = 'Program';
    // $data['program'] = $this->model_program->get()->result();
    // $data['pageContent'] = $this->load->view('program/programlist', $data, TRUE);
    // $this->load->view('template/layout', $data);
    $data['pageTitle'] = 'Pilih Program';
    $data['program'] = $this->model_nprogram->pilih1()->result();
    $data['pageContent'] = $this->load->view('nprogram/nprogramlist', $data, TRUE);
    $this->load->view('template/layout', $data);
  }

  // public function add()
  // {
  //   if ($this->input->post('submit')) {

  //     $this->form_validation->set_rules('judul', 'judul program', 'required');
  //     $this->form_validation->set_rules('isi', 'Isi Program', 'required');
  //     // $this->form_validation->set_rules('keterangan','Keterangan', 'required');
  //     // $this->form_validation->set_rules('program','program Pendidikan', 'required');

  //     $this->form_validation->set_message('required', '%s tidak boleh kosong!');

  //     $created = date('Y-m-d');

  //     if ($this->form_validation->run() === TRUE) {
  //       $data = array(
  //         // 'username' => $this->input->post('username'),
  //         'judul' => $this->input->post('judul'),
  //         'isi' => $this->input->post('isi'),
  //         // 'keterangan' => $this->input->post('keterangan')
  //         // 'program' => $this->input->post('program'),
  //         'date_create' => $created
  //       );

  //       $query = $this->model_program->insert($data);

  //       if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan program');
  //       else $message = array('status' => false, 'message' => 'Gagal menambahkan program');

  //       $this->session->set_flashdata('message', $message);

  //       redirect('program/add', 'refresh');
  //     }
  //   }

  //   $data['pageTitle'] = 'Tambah program';
  //   // $data['tahunajaran'] = $this->model_tahunajaran->get()->result();
  //   $data['pageContent'] = $this->load->view('program/programadd', $data, TRUE);
  //   $this->load->view('template/layout', $data);
  // }

  // public function add()
  // {
  //   if ($this->input->post('submit')) {
  //     $data['file'] = '';
  //     if (!empty($_FILES['file']['name'])) {
  //       $config['upload_path'] = './uploads/program/';

  //       if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
  //       $config['overwrite'] = TRUE;
  //       $config['allowed_types'] = 'jpg|png|jpeg|gif';
  //       $config['max_size'] = 2000;
  //       // $config['file_name'] = 'galeritemp.csv';

  //       // Load library upload
  //       $this->load->library('upload', $config);

  //       // Jika terdapat error pada proses upload maka exit
  //       if (!$this->upload->do_upload('file')) {
  //         exit($this->upload->display_errors());
  //       }

  //       $data['file'] = $this->upload->data()['file_name'];
  //     }

  //     //$this->form_validation->set_rules('kode','Kode Tahun', 'required');
  //     $this->form_validation->set_rules('judul', 'Judul', 'required');
  //     $this->form_validation->set_rules('isi', 'Isi', 'required');


  //     $this->form_validation->set_message('required', '%s tidak boleh kosong!');

  //     $created = date('Y-m-d');

  //     if ($this->form_validation->run() === TRUE) {
  //       $data = array(
  //         'gambar_program' => $data['file'],
  //         'judul' => $this->input->post('judul'),
  //         'isi' => $this->input->post('isi'),
  //         'date_create' => $created
  //       );

  //       $query = $this->model_program->insert($data);

  //       if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan geleri');
  //       else $message = array('status' => false, 'message' => 'Gagal menambahkan galeri');

  //       $this->session->set_flashdata('message', $message);

  //       redirect('program/add', 'refresh');
  //     }
  //   }

  //   $data['pageTitle'] = 'Tambah Program';
  //   $data['pageContent'] = $this->load->view('program/programadd', $data, TRUE);
  //   $this->load->view('template/layout', $data);
  // }

  //edit
  // public function edit($id = null)
  // {
  //   if ($this->input->post('update')) {

  //     // $this->form_validation->set_rules('nama_sekolah', 'Nama Sekolah', 'required');
  //     // $this->form_validation->set_rules('alamat_sekolah', 'Alamat Sekolah', 'required');
  //     // $this->form_validation->set_rules('gambar_sekolah', 'Gambar Sekolah', 'required');

  //     // $this->form_validation->set_message('required', '%s tidak boleh kosong!');

  //     if ($this->form_validation->run() === TRUE) {

  //       $data = array(
  //         // 'username' => $this->input->post('username'),
  //         // 'nama_sekolah' => $this->input->post('nama_sekolah'),
  //         // 'alamat_sekolah' => $this->input->post('alamat_sekolah'),
  //         'id_program' => $this->input->post('id_program')
  //       );

  //       $id = $this->input->post('id');

  //       $query = $this->model_nprogram->update($id, $data);

  //       if ($query) {
  //         $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
  //       } else {
  //         $message = array('status' => false, 'message' => 'Gagal memperbarui data');
  //       }

  //       $this->session->set_flashdata('message', $message);
  //       redirect('nprogram/edit/' . $id, 'refresh');
  //     }
  //   }

  //   $nprogram = $this->model_nprogram->get_where(array('id' => $id))->row();

  //   if (!$nprogram) show_404();

  //   $data['pageTitle'] = 'Pilih Program';
  //   $data['nprogram'] = $nprogram;
  //   $data['program'] = $this->model_program->get()->result();
  //   if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
  //   $data['pageContent'] = $this->load->view('nprogram/nprogramedit.php', $data, TRUE);

  //   $this->load->view('template/layout', $data);
  // }

  // //edit
  // public function edit($id = null)
  // {
  //   if ($this->input->post('update')) {
  //     $data['file'] = '';
  //     if (!empty($_FILES['file']['name'])) {
  //       $config['upload_path'] = './uploads/program/';

  //       if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
  //       $config['overwrite'] = TRUE;
  //       $config['allowed_types'] = 'jpg|png|jpeg|gif';
  //       $config['max_size'] = 5000;
  //       // $config['file_name'] = 'galeritemp.csv';

  //       // Load library upload
  //       $this->load->library('upload', $config);

  //       // Jika terdapat error pada proses upload maka exit
  //       if (!$this->upload->do_upload('file')) {
  //         exit($this->upload->display_errors());
  //       }

  //       $data['file'] = $this->upload->data()['file_name'];

  //       // $this->form_validation->set_rules('kode','Kode', 'required');
  //       $this->form_validation->set_rules('judul', 'Judul', 'required');
  //       $this->form_validation->set_rules('isi', 'Isi', 'required');
  //       // $this->form_validation->set_rules('galeri', 'Nama Galeri', 'required');

  //       $this->form_validation->set_message('required', '%s tidak boleh kosong!');



  //       if ($this->form_validation->run() === TRUE) {

  //         $data = array(
  //           // 'username' => $this->input->post('username'),
  //           // 'kode' => $this->input->post('kode'),
  //           // 'tahun_ajaran' => $this->input->post('tahun'),
  //           'gambar_program' => $data['file'],
  //           'Judul' => $this->input->post('judul'),
  //           'isi' => $this->input->post('isi')

  //         );

  //         $id = $this->input->post('id');

  //         $query = $this->model_program->update($id, $data);

  //         if ($query) {
  //           $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
  //         } else {
  //           $message = array('status' => false, 'message' => 'Gagal memperbarui data');
  //         }

  //         $this->session->set_flashdata('message', $message);
  //         redirect('program/edit/' . $id, 'refresh');
  //       }
  //     } else {
  //       $this->form_validation->set_rules('judul', 'judul program', 'required');
  //       $this->form_validation->set_rules('isi', 'Isi Program', 'required');

  //       $this->form_validation->set_message('required', '%s tidak boleh kosong!');

  //       if ($this->form_validation->run() === TRUE) {

  //         $data = array(
  //           'judul' => $this->input->post('judul'),
  //           'isi' => $this->input->post('isi')
  //         );

  //         $id = $this->input->post('id');

  //         $query = $this->model_program->update($id, $data);

  //         if ($query) {
  //           $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
  //         } else {
  //           $message = array('status' => false, 'message' => 'Gagal memperbarui data');
  //         }

  //         $this->session->set_flashdata('message', $message);
  //         redirect('program/edit/' . $id, 'refresh');
  //       }
  //     }
  //   }

  //   $program = $this->model_program->get_where(array('id' => $id))->row();

  //   if (!$program) show_404();

  //   $data['pageTitle'] = 'Edit Program';
  //   $data['program'] = $program;
  //   $data['pageContent'] = $this->load->view('program/programedit.php', $data, TRUE);

  //   $this->load->view('template/layout', $data);
  // }


  public function delete($id)
  {
    $program = $this->model_program->get_where(array('id' => $id))->row();

    if (!$program) show_404();

    $query = $this->model_program->delete($id);

    if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus program');
    else $message = array('status' => true, 'message' => 'Gagal menghapus program');

    $this->session->set_flashdata('message', $message);

    redirect('program', 'refresh');
  }
}
