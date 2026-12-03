<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Periode extends MY_Controller {

	public function __construct()
	{
	    parent::__construct();
	    $this->cekLogin();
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
            $config['file_name'] = 'tahunajarantemp.csv';
     
            // Load library upload
            $this->load->library('upload', $config);
            
            // Jika terdapat error pada proses upload maka exit
            if (!$this->upload->do_upload('file')) {
                exit($this->upload->display_errors());
            }
     
            $data['file'] = $this->upload->data()['file_name'];

        	$this->load->library('CSVReader');
        	$result =   $this->csvreader->parse_file('./uploads/temp/tahunajarantemp.csv');
      	   
                for($i=1; $i < count($result)+1; $i++){
                 
                  	$data = array(
                    	'id' => $result[$i]["ID"],
      					'kode' => $result[$i]["KODE"],
                'tahun' => $result[$i]["TAHUN"],
      					'active' => $result[$i]["ACTIVE"]
                    );
                	print_r($data);
                	$query = $this->model_periode->insert($data);
                }
      			if ($query) $message = array('status' => true, 'message' => 'Berhasil import data');
            		else $message = array('status' => true, 'message' => 'Gagal import data');
       
              		$this->session->set_flashdata('message', $message);
       
              		redirect('periode');
      }
    }

      $data['pageTitle'] = 'Periode OJT';
      $data['periode'] = $this->model_periode->get()->result();
	  if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
      $data['pageContent'] = $this->load->view('periode/periodelist', $data, TRUE);
      $this->load->view('template/layout', $data);
  }

  public function add()
  {
    if ($this->input->post('submit')) {
        
        $this->form_validation->set_rules('kode','Kode Periode', 'required');
        $this->form_validation->set_rules('tahun','Tahun', 'required');
        $this->form_validation->set_rules('active','Active', 'required');

        $this->form_validation->set_message('required', '%s tidak boleh kosong!');

       $created = date('Y-m-d');

       if ($this->form_validation->run() === TRUE) {
          $data = array(
            // 'username' => $this->input->post('username'),
            'kode' => $this->input->post('kode'),
            'tahun' => $this->input->post('tahun'),
            'active' => $this->input->post('active')
            // 'date_create' => $created
          );

          $query = $this->model_periode->insert($data);

          if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan Periode');
          else $message = array('status' => false, 'message' => 'Gagal menambahkan Periode');

          $this->session->set_flashdata('message', $message);

          redirect('periode/add', 'refresh');
        }

      }

      $data['pageTitle'] = 'Tambah Periode';
      $data['jumlahperiode'] = $this->model_periode->get()->num_rows()+1;
	  if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
      $data['pageContent'] = $this->load->view('periode/periodeadd', $data, TRUE);
      $this->load->view('template/layout', $data);
  }

  public function edit($id = null)
  {
    if ($this->input->post('update')) {

        $this->form_validation->set_rules('kode','Kode Periode', 'required');
        $this->form_validation->set_rules('tahun','Tahun', 'required');
        $this->form_validation->set_rules('active','Active', 'required');

        $this->form_validation->set_message('required', '%s tidak boleh kosong!');

            if ($this->form_validation->run() === TRUE) {

              $data = array(
                // 'username' => $this->input->post('username'),
                'kode' => $this->input->post('kode'),
                'tahun' => $this->input->post('tahun'),
                'active' => $this->input->post('active')
              );

              $id = $this->input->post('id');

              $query = $this->model_periode->update($id, $data);

              if ($query) {
                $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
              } else {
                $message = array('status' => false, 'message' => 'Gagal memperbarui data');
          }

          $this->session->set_flashdata('message', $message);
          redirect('periode/edit/' . $id, 'refresh');
            }
      }

      $periode = $this->model_periode->get_where(array('id' => $id))->row();

      if (!$periode) show_404();

      $data['pageTitle'] = 'Edit Periode';
      $data['periode'] = $periode;
	  if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
      $data['pageContent'] = $this->load->view('periode/periodeedit.php', $data, TRUE);
            
      $this->load->view('template/layout', $data);
  }

  public function delete($id)
  {
    $periode = $this->model_periode->get_where(array('id' => $id))->row();

    if (!$periode) show_404();

    $query = $this->model_periode->delete($id);

    if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus Periode');
      else $message = array('status' => true, 'message' => 'Gagal menghapus Periode');

      $this->session->set_flashdata('message', $message);

      redirect('periode', 'refresh');
  }

}
