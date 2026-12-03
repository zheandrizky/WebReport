<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Galeri extends MY_Controller {

	public function __construct()
	{
	    parent::__construct();
	    $this->cekLogin();
	    $this->load->model('model_galeri');
  }

  public function index()
  {
      if ($this->input->post('upload')) {
      if (!empty($_FILES['file']['name'])) {
        $config['upload_path'] = './uploads/galeri/';

            if(!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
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

            $create = date('Y-m-d');

            $data = array(
            // 'kode' => $this->input->post('kode'),
            'id_galeri' => $this->input->post('galeri'),
            'nama_file' => $data['file'],
            'date_upload' => $create

          	);

          $query = $this->model_galeri->insertItem($data);

          // $this->load->library('CSVReader');
          // $result =   $this->csvreader->parse_file('./uploads/temp/galeritemp.csv');

          //       for($i=1; $i < count($result)+1; $i++){

          //           $data = array(
          //             'id' => $result[$i]["ID"],
          //             'kode' => $result[$i]["KODE"],
          //             'nama_pelajaran' => $result[$i]["NAMA"]
          //           );
          //         print_r($data);
          //         $query = $this->model_galeri->insert($data);
          //       }
            if ($query) $message = array('status' => true, 'message' => 'Berhasil upload data');
                else $message = array('status' => true, 'message' => 'Gagal upload data');

                  $this->session->set_flashdata('message', $message);

                  redirect('galeri');
      }
    }

      $data['pageTitle'] = 'Galeri';
      $data['galeri'] = $this->model_galeri->get()->result();
      $data['pageContent'] = $this->load->view('galeri/galerilist', $data, TRUE);
      $this->load->view('template/layout', $data);
  }

  public function add()
  {
    if ($this->input->post('submit')) {
        $data['file'] = '';
        if (!empty($_FILES['file']['name'])) {
            $config['upload_path'] = './uploads/galeri/';

            if(!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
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

        //$this->form_validation->set_rules('kode','Kode Tahun', 'required');
        $this->form_validation->set_rules('galeri','Nama galeri', 'required');

        $this->form_validation->set_message('required', '%s tidak boleh kosong!');

       $created = date('Y-m-d');

       if ($this->form_validation->run() === TRUE) {
          $data = array(
            'sampul_galeri' => $data['file'],
            'nama_galeri' => $this->input->post('galeri'),
            'create_date' => $created
          );

          $query = $this->model_galeri->insert($data);

          if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan geleri');
          else $message = array('status' => false, 'message' => 'Gagal menambahkan galeri');

          $this->session->set_flashdata('message', $message);

          redirect('galeri/add', 'refresh');
        }

      }

      $data['pageTitle'] = 'Tambah Galeri';
      $data['pageContent'] = $this->load->view('galeri/galeriadd', $data, TRUE);
      $this->load->view('template/layout', $data);
  }

  public function edit($id = null)
  {
    if ($this->input->post('update')) {
        $data['file'] = '';
        if (!empty($_FILES['file']['name'])) {
            $config['upload_path'] = './uploads/galeri/';

            if(!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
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
        // $this->form_validation->set_rules('kode','Kode', 'required');
        $this->form_validation->set_rules('galeri','Nama Galeri', 'required');

        $this->form_validation->set_message('required', '%s tidak boleh kosong!');



            if ($this->form_validation->run() === TRUE) {

              $data = array(
                // 'username' => $this->input->post('username'),
                // 'kode' => $this->input->post('kode'),
                // 'tahun_ajaran' => $this->input->post('tahun'),
                'sampul_galeri' => $data['file'],
                'nama_galeri' => $this->input->post('galeri')

              );

              $id = $this->input->post('id');

              $query = $this->model_galeri->update($id, $data);

              if ($query) {
                $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
              } else {
                $message = array('status' => false, 'message' => 'Gagal memperbarui data');
          }

          $this->session->set_flashdata('message', $message);
          redirect('galeri/edit/' . $id, 'refresh');
            }
      }

      $galeri = $this->model_galeri->get_where(array('id' => $id))->row();

      if (!$galeri) show_404();

      $data['pageTitle'] = 'Edit Galeri';
      $data['galeri'] = $galeri;
      $data['pageContent'] = $this->load->view('galeri/galeriedit.php', $data, TRUE);

      $this->load->view('template/layout', $data);
  }

   public function detail_galeri($id = null)
  {

      $galeri = $this->model_galeri->get_where(array('id' => $id))->row();

      if (!$galeri) show_404();

      $data['pageTitle'] = 'Galeri Detail';
      $data['galeri'] = $galeri;
      $data['pageContent'] = $this->load->view('galeri/galeriitem.php', $data, TRUE);

      $this->load->view('template/layout', $data);
  }

  public function delete($id)
  {
    $galeri = $this->model_galeri->get_where(array('id' => $id))->row();

    if (!$galeri) show_404();

    $query = $this->model_galeri->delete($id);

    if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus Galeri');
      else $message = array('status' => true, 'message' => 'Gagal menghapus Galeri');

      $this->session->set_flashdata('message', $message);

      redirect('galeri', 'refresh');
  }

}
