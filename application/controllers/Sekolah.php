<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sekolah extends MY_Controller
{

  public function __construct()
  {
    parent::__construct();
    // $this->cekLogin();
    $this->load->model('model_sekolah');
    $this->load->model('Model_periode');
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
    $data['sekolah'] = $this->model_sekolah->get()->result();
    if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
    $data['pageContent'] = $this->load->view('sekolah/sekolahlist', $data, TRUE);
    $this->load->view('template/layout', $data);
  }

  // public function add()
  // {
  //   if ($this->input->post('submit')) {

  //     $this->form_validation->set_rules('nama_sekolah', 'Nama Sekolah', 'required');
  //     $this->form_validation->set_rules('alamat_sekolah', 'Alamat Sekolah', 'required');

  //     $this->form_validation->set_message('required', '%s tidak boleh kosong!');

  //     $created = date('Y-m-d');

  //     if ($this->form_validation->run() === TRUE) {
  //       $data = array(
  //         // 'username' => $this->input->post('username'),
  //         'nama_sekolah' => $this->input->post('nama_sekolah'),
  //         'alamat_sekolah' => $this->input->post('alamat_sekolah')
  //         // 'date_create' => $created
  //       );

  //       $query = $this->model_sekolah->insert($data);

  //       if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan Sekolah');
  //       else $message = array('status' => false, 'message' => 'Gagal menambahkan sekolah');

  //       $this->session->set_flashdata('message', $message);

  //       redirect('sekolah/add', 'refresh');
  //     }
  //   }

  //   $data['pageTitle'] = 'Tambah Sekolah';
  //   $data['jumlahsekolah'] = $this->model_sekolah->get()->num_rows() + 1;
  //   if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
  //   $data['pageContent'] = $this->load->view('sekolah/sekolahadd', $data, TRUE);
  //   $this->load->view('template/layout', $data);
  // }

  public function add()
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


      $this->form_validation->set_rules('nama_sekolah', 'Nama Sekolah', 'required');
      $this->form_validation->set_rules('alamat_sekolah', 'Alamat Sekolah', 'required');
      $this->form_validation->set_rules('website_sekolah', 'Website Sekolah', 'required');

      $this->form_validation->set_message('required', '%s tidak boleh kosong!');

      $created = date('Y-m-d');

      if ($this->form_validation->run() === TRUE) {
        $data = array(
          // 'username' => $this->input->post('username'),
          'nama_sekolah' => $this->input->post('nama_sekolah'),
          'alamat_sekolah' => $this->input->post('alamat_sekolah'),
          'website_sekolah' => $this->input->post('website_sekolah'),
          'status' => '0',
          'gambar_sekolah' => $data['file']
          // 'date_create' => $created
        );

        $query = $this->model_sekolah->insert($data);

        if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan Sekolah');
        else $message = array('status' => false, 'message' => 'Gagal menambahkan sekolah');

        $this->session->set_flashdata('message', $message);

        redirect('sekolah/add', 'refresh');
      }
    }

    $data['pageTitle'] = 'Tambah Sekolah';
    $data['jumlahsekolah'] = $this->model_sekolah->get()->num_rows() + 1;
    if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
    $data['pageContent'] = $this->load->view('sekolah/sekolahadd', $data, TRUE);
    $this->load->view('template/layout', $data);
  }
  //edit
  // public function edit($id = null)
  // {
  //   if ($this->input->post('update')) {

  //     $this->form_validation->set_rules('nama_sekolah', 'Nama Sekolah', 'required');
  //     $this->form_validation->set_rules('alamat_sekolah', 'Alamat Sekolah', 'required');
  //     $this->form_validation->set_rules('gambar_sekolah', 'Gambar Sekolah', 'required');

  //     $this->form_validation->set_message('required', '%s tidak boleh kosong!');

  //     if ($this->form_validation->run() === TRUE) {

  //       $data = array(
  //         // 'username' => $this->input->post('username'),
  //         'nama_sekolah' => $this->input->post('nama_sekolah'),
  //         'alamat_sekolah' => $this->input->post('alamat_sekolah'),
  //         'gambar_sekolah' => $this->input->post('gambar_sekolah')
  //       );

  //       $id = $this->input->post('id');

  //       $query = $this->model_sekolah->update($id, $data);

  //       if ($query) {
  //         $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
  //       } else {
  //         $message = array('status' => false, 'message' => 'Gagal memperbarui data');
  //       }

  //       $this->session->set_flashdata('message', $message);
  //       redirect('sekolah/edit/' . $id, 'refresh');
  //     }
  //   }

  //   $sekolah = $this->model_sekolah->get_where(array('id' => $id))->row();

  //   if (!$sekolah) show_404();

  //   $data['pageTitle'] = 'Edit Sekolah';
  //   $data['sekolah'] = $sekolah;
  //   if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
  //   $data['pageContent'] = $this->load->view('sekolah/sekolahedit.php', $data, TRUE);

  //   $this->load->view('template/layout', $data);
  // }

  //edit
  public function edit($id = null)
  {
    // $gambar = $this->model_sekolah->get($id);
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
        $this->form_validation->set_rules('nama_sekolah', 'Nama Sekolah', 'required');
        $this->form_validation->set_rules('alamat_sekolah', 'Alamat Sekolah', 'required');
        $this->form_validation->set_rules('website_sekolah', 'Website Sekolah', 'required');
        // $this->form_validation->set_rules('galeri', 'Nama Galeri', 'required');

        $this->form_validation->set_message('required', '%s tidak boleh kosong!');



        if ($this->form_validation->run() === TRUE) {

          $data = array(
            // 'username' => $this->input->post('username'),
            // 'kode' => $this->input->post('kode'),
            // 'tahun_ajaran' => $this->input->post('tahun'),
            'gambar_sekolah' => $data['file'],
            'nama_sekolah' => $this->input->post('nama_sekolah'),
            'alamat_sekolah' => $this->input->post('alamat_sekolah'),
            'website_sekolah' => $this->input->post('website_sekolah'),
            'status' => $this->input->post('status')

          );

          $id = $this->input->post('id');

          $query = $this->model_sekolah->update($id, $data);

          if ($query) {
            $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
          } else {
            $message = array('status' => false, 'message' => 'Gagal memperbarui data');
          }

          $this->session->set_flashdata('message', $message);
          redirect('sekolah/edit/' . $id, 'refresh');
        }
      } else {
        $this->form_validation->set_rules('nama_sekolah', 'Nama Sekolah', 'required');
        $this->form_validation->set_rules('alamat_sekolah', 'Alamat Sekolah', 'required');
        $this->form_validation->set_rules('website_sekolah', 'Website Sekolah', 'required');

        $this->form_validation->set_message('required', '%s tidak boleh kosong!');

        if ($this->form_validation->run() === TRUE) {

          $data = array(
            // 'username' => $this->input->post('username'),
            'nama_sekolah' => $this->input->post('nama_sekolah'),
            'alamat_sekolah' => $this->input->post('alamat_sekolah'),
            'website_sekolah' => $this->input->post('website_sekolah'),
            'status' => $this->input->post('status')
          );

          $id = $this->input->post('id');

          $query = $this->model_sekolah->update($id, $data);

          if ($query) {
            $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
          } else {
            $message = array('status' => false, 'message' => 'Gagal memperbarui data');
          }

          $this->session->set_flashdata('message', $message);
          redirect('sekolah/edit/' . $id, 'refresh');
        }
      }
    }

    $sekolah = $this->model_sekolah->get_where(array('id' => $id))->row();

    if (!$sekolah) show_404();

    $data['pageTitle'] = 'Edit Sekolah';
    $data['sekolah'] = $sekolah;
    $data['pageContent'] = $this->load->view('sekolah/sekolahedit.php', $data, TRUE);

    $this->load->view('template/layout', $data);
  }

  //delete
  public function delete($id)
  {
    $sekolah = $this->model_sekolah->get_where(array('id' => $id))->row();

    if (!$sekolah) show_404();

    $query = $this->model_sekolah->delete($id);

    if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus Sekolah');
    else $message = array('status' => true, 'message' => 'Gagal menghapus Sekolah');

    $this->session->set_flashdata('message', $message);

    redirect('sekolah', 'refresh');
  }
  public function profilsekolah($id)
  {
    // if ($this->input->post('upload')) {
    //   if (!empty($_FILES['file']['name'])) {
    //     $config['upload_path'] = './uploads/temp/';

    //     if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
    //     $config['overwrite'] = TRUE;
    //     $config['allowed_types'] = 'csv';
    //     $config['max_size'] = 2000;
    //     $config['file_name'] = 'kelastemp.csv';

    //     // Load library upload
    //     $this->load->library('upload', $config);

    //     // Jika terdapat error pada proses upload maka exit
    //     if (!$this->upload->do_upload('file')) {
    //       exit($this->upload->display_errors());
    //     }

    //     $data['file'] = $this->upload->data()['file_name'];

    //     $this->load->library('CSVReader');
    //     $result =   $this->csvreader->parse_file('./uploads/temp/kelastemp.csv');

    //     for ($i = 1; $i < count($result) + 1; $i++) {

    //       $data = array(
    //         'id' => $result[$i]["ID"],
    //         'nama_sekolah' => $result[$i]["NAMA SEKOLAH"],
    //         'alamat_sekolah' => $result[$i]["ALAMAT SEKOLAH"],
    //         'email' => $result[$i]["email"],
    //         'website_sekolah' => $result[$i]["website_sekolah"]
    //       );
    //       print_r($data);
    //       $query = $this->model_sekolah->insert($data);
    //     }
    //     if ($query) $message = array('status' => true, 'message' => 'Berhasil import data');
    //     else $message = array('status' => true, 'message' => 'Gagal import data');

    //     $this->session->set_flashdata('message', $message);

    //     redirect('sekolah');
    //   }
    // }

    $where = array('id' => $id);
    $data['sekolah'] = $this->model_sekolah->profilsekolah($where, 'tb_sekolah')->result();

    $data['pageTitle'] = 'Profil Sekolah';
    // $data['sekolah'] = $this->Model_sekolah->get()->result();
    // if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
    $data['pageContent'] = $this->load->view('sekolah/profilsekolah', $data, TRUE);
    $this->load->view('template/layout', $data);
  }
  public function addsekolah()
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


      $this->form_validation->set_rules('nama_sekolah', 'Nama Sekolah', 'required');
      $this->form_validation->set_rules('alamat_sekolah', 'Alamat Sekolah', 'required');
      //$this->form_validation->set_rules('website_sekolah', 'Website Sekolah', 'required');
      // $this->form_validation->set_rules('email', 'Email', 'required');
      // $this->form_validation->set_rules('gambar_sekolah', 'Gambar Sekolah', 'required');

      $this->form_validation->set_message('required', '%s tidak boleh kosong!');

      if ($this->form_validation->run() === TRUE) {
        $data = array(
          'nama_sekolah' => $this->input->post('nama_sekolah'),
          'alamat_sekolah' => $this->input->post('alamat_sekolah'),
          'website_sekolah' => $this->input->post('website_sekolah'),
          // 'email' => $this->input->post('email'),
          'gambar_sekolah' => $data['file']
        );

        $query = $this->model_sekolah->insert($data);

        if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan Sekolah, Silahkan Buat Akun Sekolah');
        else $message = array('status' => false, 'message' => 'Gagal menambahkan sekolah');

        $this->session->set_flashdata('message', $message);

        redirect('pendaftar/daftarsekolah', 'refresh');
      }
    }

    $data['pageTitle'] = 'Tambah Sekolah';
    // $data['jumlahsekolah'] = $this->model_sekolah->get()->num_rows() + 1;
    // if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
    //$data['pageContent'] = $this->load->view('template/daftartbsekolah', $data, TRUE);
    $this->load->view('template/daftartbsekolah', $data);
  }

  public function get_sub()
  {
    $id = $this->input->post('id', TRUE);
    $data = $this->Model_periode->get_sub_category($id)->result();
    echo json_encode($data);
  }
  public function get_sub2()
  {
    $id = $this->input->post('id', TRUE);
    $data = $this->Model_periode->get_sub_category2($id)->result();
    echo json_encode($data);
  }

  public function pilih()
  {
    $data['pageTitle'] = 'Data Dynamic';
    $data['periode'] = $this->Model_periode->periode()->result();
    if ($this->session->userdata('level') != 'sekolah') redirect('auth/blocked');
    $data['pageContent'] = $this->load->view('grafik/grafik_pilih.php', $data, TRUE);

    $this->load->view('template/layout', $data);
  }
  public function view_data()
  {
    if (isset($_POST['cari'])) {
      $data['v_data']  = $this->Model_periode->view_data($this->input->post('id_periode'));
      $this->load->view('sekolah/tampil_data.php', $data);
    }
  }
}
