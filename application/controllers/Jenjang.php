<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jenjang extends MY_Controller {

	public function __construct()
	{
	    parent::__construct();
	    $this->cekLogin();
	    $this->load->model('model_jenjang');
      $this->load->model('model_periode');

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
            $config['file_name'] = 'jenjangtemp.csv';
     
            // Load library upload
            $this->load->library('upload', $config);
            
            // Jika terdapat error pada proses upload maka exit
            if (!$this->upload->do_upload('file')) {
                exit($this->upload->display_errors());
            }
     
            $data['file'] = $this->upload->data()['file_name'];

          $this->load->library('CSVReader');
          $result =   $this->csvreader->parse_file('./uploads/temp/jenjangtemp.csv');
           
                for($i=1; $i < count($result)+1; $i++){
                 
                    $data = array(
                      'id' => $result[$i]["ID"],
                      'kode' => $result[$i]["KODE"],
                      'nama_jenjang' => $result[$i]["JENJANG"],
                      'keterangan' => $result[$i]["KETERANGAN"]

                    );
                  // print_r($data);
                  $query = $this->model_jenjang->insert($data);
                }
            if ($query) $message = array('status' => true, 'message' => 'Berhasil import data');
                else $message = array('status' => true, 'message' => 'Gagal import data');
       
                  $this->session->set_flashdata('message', $message);
       
                  redirect('jenjang');
      }
    }
      $data['pageTitle'] = 'Jenjang';
      $data['jenjang'] = $this->model_jenjang->get()->result();
      $data['pageContent'] = $this->load->view('jenjang/jenjanglist', $data, TRUE);
      $this->load->view('template/layout', $data);
  }

  public function add()
  {
    if ($this->input->post('submit')) {
        
        $this->form_validation->set_rules('kode','Kode Jenjang', 'required');
        $this->form_validation->set_rules('jenjang','Nama Jenjang', 'required');
        $this->form_validation->set_rules('keterangan','Keterangan', 'required');
        // $this->form_validation->set_rules('jenjang','Jenjang Pendidikan', 'required');

        $this->form_validation->set_message('required', '%s tidak boleh kosong!');

       $created = date('Y-m-d');

       if ($this->form_validation->run() === TRUE) {
          $data = array(
            // 'username' => $this->input->post('username'),
            'kode' => $this->input->post('kode'),
            'nama_jenjang' => $this->input->post('jenjang'),
            'keterangan' => $this->input->post('keterangan')
            // 'jenjang' => $this->input->post('jenjang'),
            // 'date_create' => $created
          );

          $query = $this->model_jenjang->insert($data);

          if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan jenjang');
          else $message = array('status' => false, 'message' => 'Gagal menambahkan jenjang');

          $this->session->set_flashdata('message', $message);

          redirect('jenjang/add', 'refresh');
        }

      }

      $data['pageTitle'] = 'Tambah jenjang';
      $data['tahunajaran'] = $this->model_tahunajaran->get()->result();
      $data['jumlahjenjang'] = $this->model_jenjang->get()->num_rows()+1;
      $data['pageContent'] = $this->load->view('jenjang/jenjangadd', $data, TRUE);
      $this->load->view('template/layout', $data);
  }

  public function edit($id = null)
  {
    if ($this->input->post('update')) {

       $this->form_validation->set_rules('kode','Kode Tahun', 'required');
        $this->form_validation->set_rules('jenjang','Nama Jenjang', 'required');
        $this->form_validation->set_rules('keterangan','Keterangan', 'required');

        $this->form_validation->set_message('required', '%s tidak boleh kosong!');

            if ($this->form_validation->run() === TRUE) {

              $data = array(
                'kode' => $this->input->post('kode'),
                'nama_jenjang' => $this->input->post('jenjang'),
                'keterangan' => $this->input->post('keterangan')
              );

              $id = $this->input->post('id');

              $query = $this->model_jenjang->update($id, $data);

              if ($query) {
                $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
              } else {
                $message = array('status' => false, 'message' => 'Gagal memperbarui data');
          }

          $this->session->set_flashdata('message', $message);
          redirect('jenjang/edit/' . $id, 'refresh');
            }
      }

      $jenjang = $this->model_jenjang->get_where(array('id' => $id))->row();

      if (!$jenjang) show_404();

      $data['pageTitle'] = 'Edit Tahun Ajaran';
      $data['jenjang'] = $jenjang;
      $data['tahunajaran'] = $this->model_tahunajaran->get()->result();
      $data['pageContent'] = $this->load->view('jenjang/jenjangedit.php', $data, TRUE);
            
      $this->load->view('template/layout', $data);
  }

  public function delete($id)
  {
    $jenjang = $this->model_jenjang->get_where(array('id' => $id))->row();

    if (!$jenjang) show_404();

    $query = $this->model_jenjang->delete($id);

    if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus jenjang');
      else $message = array('status' => true, 'message' => 'Gagal menghapus jenjang');

      $this->session->set_flashdata('message', $message);

      redirect('jenjang', 'refresh');
  }

}
