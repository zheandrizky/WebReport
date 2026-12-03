<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Matapelajaran extends MY_Controller {

	public function __construct()
	{
	    parent::__construct();
	    $this->cekLogin();
	    $this->load->model('model_matapelajaran');
  }

  public function index()
  {
      if ($this->input->post('upload')) {
      if (!empty($_FILES['file']['name'])) {
        $config['upload_path'] = './uploads/temp/';

            if(!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
            $config['overwrite'] = TRUE;
            $config['allowed_types'] = 'csv';
            $config['max_size'] = 2000;
            $config['file_name'] = 'matapelajarantemp.csv';
     
            // Load library upload
            $this->load->library('upload', $config);
            
            // Jika terdapat error pada proses upload maka exit
            if (!$this->upload->do_upload('file')) {
                exit($this->upload->display_errors());
            }
     
            $data['file'] = $this->upload->data()['file_name'];

          $this->load->library('CSVReader');
          $result =   $this->csvreader->parse_file('./uploads/temp/matapelajarantemp.csv');
           
                for($i=1; $i < count($result)+1; $i++){
                 
                    $data = array(
                      'id' => $result[$i]["ID"],
                      'kode' => $result[$i]["KODE"],
                      'nama_pelajaran' => $result[$i]["NAMA"]
                    );
                  print_r($data);
                  $query = $this->model_matapelajaran->insert($data);
                }
            if ($query) $message = array('status' => true, 'message' => 'Berhasil import data');
                else $message = array('status' => true, 'message' => 'Gagal import data');
       
                  $this->session->set_flashdata('message', $message);
       
                  redirect('matapelajaran');
      }
    }

      $data['pageTitle'] = 'Mata Pelajaran';
      $data['matapelajaran'] = $this->model_matapelajaran->get()->result();
      $data['pageContent'] = $this->load->view('matapelajaran/matapelajaranlist', $data, TRUE);
      $this->load->view('template/layout', $data);
  }

  public function add()
  {
    if ($this->input->post('submit')) {
        
        $this->form_validation->set_rules('kode','Kode Tahun', 'required');
        $this->form_validation->set_rules('namamatapelajaran','Nama matapelajaran', 'required');

        $this->form_validation->set_message('required', '%s tidak boleh kosong!');

       // $created = date('Y-m-d');

       if ($this->form_validation->run() === TRUE) {
          $data = array(
            'kode' => $this->input->post('kode'),
            'nama_pelajaran' => $this->input->post('namamatapelajaran'),
            // 'date_create' => $created
          );

          $query = $this->model_matapelajaran->insert($data);

          if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan mata pelajaran');
          else $message = array('status' => false, 'message' => 'Gagal menambahkan mata pelajaran');

          $this->session->set_flashdata('message', $message);

          redirect('matapelajaran/add', 'refresh');
        }

      }

      $data['pageTitle'] = 'Tambah Mata Pelajaran';
      $data['jumlahmatapelajaran'] = $this->model_matapelajaran->get()->num_rows()+1;
      $data['pageContent'] = $this->load->view('matapelajaran/matapelajaranadd', $data, TRUE);
      $this->load->view('template/layout', $data);
  }

  public function edit($id = null)
  {
    if ($this->input->post('update')) {

        $this->form_validation->set_rules('kode','Kode', 'required');
        $this->form_validation->set_rules('namamatapelajaran','Nama Mata Pelajaran', 'required');

        $this->form_validation->set_message('required', '%s tidak boleh kosong!');

            if ($this->form_validation->run() === TRUE) {

              $data = array(
                // 'username' => $this->input->post('username'),
                'kode' => $this->input->post('kode'),
                // 'tahun_ajaran' => $this->input->post('tahun'),
                'nama_pelajaran' => $this->input->post('namamatapelajaran')
            
              );

              $id = $this->input->post('id');

              $query = $this->model_matapelajaran->update($id, $data);

              if ($query) {
                $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
              } else {
                $message = array('status' => false, 'message' => 'Gagal memperbarui data');
          }

          $this->session->set_flashdata('message', $message);
          redirect('matapelajaran/edit/' . $id, 'refresh');
            }
      }

      $matapelajaran = $this->model_matapelajaran->get_where(array('id' => $id))->row();

      if (!$matapelajaran) show_404();

      $data['pageTitle'] = 'Edit Mata Pelajaran';
      $data['matapelajaran'] = $matapelajaran;

      $data['pageContent'] = $this->load->view('matapelajaran/matapelajaranedit.php', $data, TRUE);
            
      $this->load->view('template/layout', $data);
  }

  public function delete($id)
  {
    $matapelajaran = $this->model_matapelajaran->get_where(array('id' => $id))->row();

    if (!$matapelajaran) show_404();

    $query = $this->model_matapelajaran->delete($id);

    if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus mata pelajaran');
      else $message = array('status' => true, 'message' => 'Gagal menghapus mata pelajaran');

      $this->session->set_flashdata('message', $message);

      redirect('matapelajaran', 'refresh');
  }

}
