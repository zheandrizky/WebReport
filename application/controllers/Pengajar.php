<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengajar extends MY_Controller {

	public function __construct()
	{
	    parent::__construct();
	    $this->cekLogin();
	    $this->load->model('model_pengajar');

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
            $config['file_name'] = 'tentor.csv';
     
            // Load library upload
            $this->load->library('upload', $config);
            
            // Jika terdapat error pada proses upload maka exit
            if (!$this->upload->do_upload('file')) {
                exit($this->upload->display_errors());
            }
     
            $data['file'] = $this->upload->data()['file_name'];

          $this->load->library('CSVReader');
          $result =   $this->csvreader->parse_file('./uploads/temp/tentor.csv');
           
                for($i=1; $i < count($result)+1; $i++){
                 
                    $data = array(
                      'id' => $result[$i]["ID"],
                      'kode' => $result[$i]["KODE"],
                      'nama_pengajar' => $result[$i]["NAMA"],
                      'tingkat_pengajaran' => $result[$i]["TINGKAT"]
                     
                    );
                  print_r($data);
                  $query = $this->model_pengajar->insert($data);
                }
            if ($query) $message = array('status' => true, 'message' => 'Berhasil import data');
                else $message = array('status' => true, 'message' => 'Gagal import data');
       
                  $this->session->set_flashdata('message', $message);
       
                  redirect('pengajar');
      }
    }

      $data['pageTitle'] = 'Pengajar LBB';
      $data['pengajar'] = $this->model_pengajar->get()->result();
      $data['pageContent'] = $this->load->view('pengajar/pengajarlist', $data, TRUE);
      $this->load->view('template/layout', $data);
  }

  public function add()
  {
    if ($this->input->post('submit')) {
        
        $this->form_validation->set_rules('kode','Kode Tahun', 'required');
        $this->form_validation->set_rules('namapengajar','Nama pengajar', 'required');
        $this->form_validation->set_rules('tingkat','Tingkat', 'required');

        $this->form_validation->set_message('required', '%s tidak boleh kosong!');

       // $created = date('Y-m-d');

       if ($this->form_validation->run() === TRUE) {
          $data = array(
            // 'username' => $this->input->post('username'),
            'kode' => $this->input->post('kode'),
            // 'tahun_ajaran' => $this->input->post('tahun'),
            'nama_pengajar' => $this->input->post('namapengajar'),
            'tingkat_pengajaran' => $this->input->post('tingkat'),
            // 'date_create' => $created
          );

          $query = $this->model_pengajar->insert($data);

          if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan pengajar');
          else $message = array('status' => false, 'message' => 'Gagal menambahkan pengajar');

          $this->session->set_flashdata('message', $message);

          redirect('pengajar/add', 'refresh');
        }

      }

      $data['pageTitle'] = 'Tambah Pengajar';
      $data['jumlahpengajar'] = $this->model_pengajar->get()->num_rows()+1;
      $data['pageContent'] = $this->load->view('pengajar/pengajaradd', $data, TRUE);
      $this->load->view('template/layout', $data);
  }

  public function edit($id = null)
  {
    if ($this->input->post('update')) {

        $this->form_validation->set_rules('kode','Kode Tahun', 'required');
        $this->form_validation->set_rules('namapengajar','Nama pengajar', 'required');
        $this->form_validation->set_rules('tingkat','Tingkat', 'required');

        $this->form_validation->set_message('required', '%s tidak boleh kosong!');

            if ($this->form_validation->run() === TRUE) {

              $data = array(
                // 'username' => $this->input->post('username'),
                'kode' => $this->input->post('kode'),
                'nama_pengajar' => $this->input->post('namapengajar'),
                'tingkat_pengajaran' => $this->input->post('tingkat')
              );

              $id = $this->input->post('id');

              $query = $this->model_pengajar->update($id, $data);

              if ($query) {
                $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
              } else {
                $message = array('status' => false, 'message' => 'Gagal memperbarui data');
          }

          $this->session->set_flashdata('message', $message);
          redirect('pengajar/edit/' . $id, 'refresh');
            }
      }

      $pengajar = $this->model_pengajar->get_where(array('id' => $id))->row();

      if (!$pengajar) show_404();

      $data['pageTitle'] = 'Edit Pengajar';
      $data['pengajar'] = $pengajar;
      $data['pageContent'] = $this->load->view('pengajar/pengajaredit.php', $data, TRUE);
            
      $this->load->view('template/layout', $data);
  }

  public function delete($id)
  {
    $pengajar = $this->model_pengajar->get_where(array('id' => $id))->row();

    if (!$pengajar) show_404();

    $query = $this->model_pengajar->delete($id);

    if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus pengajar');
      else $message = array('status' => true, 'message' => 'Gagal menghapus pengajar');

      $this->session->set_flashdata('message', $message);

      redirect('pengajar', 'refresh');
  }

}
