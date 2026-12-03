<?php
defined('BASEPATH') or exit('No direct script access allowed');

class  Laporan_nonakademik extends MY_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->cekLogin();
    $this->load->model('model_ laporan_nonakademik');
    $this->load->model('model_tahunajaran');
    $this->load->model('model_users');
    $this->load->model('model_pengajar');
    $this->load->model('model_matapelajaran');
    $this->load->library('Pdf');
  }

  public function nonakademik()
  {
    print_r("hak");
    die;
    $data['pageTitle'] = 'Presensi Non Akademik';
    $data['pageContent'] = $this->load->view('Laporan_nonakademik/nonakademikadd', $data, TRUE);
    $this->load->view('template/layout', $data);
  }

  public function add()
  {
    if ($this->input->post('submit')) {

      $this->form_validation->set_rules('nis', 'NIS', 'required');
      $this->form_validation->set_rules('pengajar', 'Nama Pengajar', 'required');
      $this->form_validation->set_rules('tahun', 'Tahun Ajaran', 'required');
      $this->form_validation->set_rules('tanggal', 'Tanggal', 'required');
      //$this->form_validation->set_rules('awal','Jam Awal', 'required');
      $this->form_validation->set_rules('akhir', 'Jam Akhir', 'required');
      $this->form_validation->set_rules('keterangan', 'Keterangan', 'required');
      $this->form_validation->set_message('required', '%s tidak boleh kosong!');

      // $created = date('Y-m-d');

      if ($this->form_validation->run() === TRUE) {
        $data = array(
          'username' => $this->input->post('nis'),
          'nama_pengajar' => $this->input->post('pengajar'),
          'jam_awal' => $this->input->post('awal'),
          'jam_akhir' => $this->input->post('akhir'),
          'soal' => $this->input->post('soal'),
          'pelayanan' => $this->input->post('pelayanan'),
          'nama_pelajaran' => $this->input->post('nama_pelajaran'),
          'keterangan' => $this->input->post('keterangan'),
          'tahun_ajaran' => $this->input->post('tahun'),
          'tanggal' => $this->input->post('tanggal')
          // 'date_create' => $created
        );

        $query = $this->model_Laporan_nonakademik->insert($data);

        if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan  Laporan_nonakademik');
        else $message = array('status' => false, 'message' => 'Gagal menambahkan  Laporan_nonakademik');

        $this->session->set_flashdata('message', $message);

        redirect(' Laporan_nonakademik/add', 'refresh');
      }
    }

    $data['pageTitle'] = 'Tambah  Laporan_nonakademik';
    $data['tahunajaran'] = $this->model_tahunajaran->get()->result();
    $data['users'] = $this->model_users->get_users()->result();
    $data['pengajar'] = $this->model_pengajar->get()->result();
    $data['nama_pelajaran'] = $this->model_matapelajaran->get()->result();
    $data['pageContent'] = $this->load->view(' Laporan_nonakademik/ Laporan_nonakademikadd', $data, TRUE);
    $this->load->view('template/layout', $data);
  }
}
