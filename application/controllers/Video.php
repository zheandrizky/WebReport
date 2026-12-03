<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Video extends MY_Controller {

	public function __construct()
	{
	    parent::__construct();
	    $this->cekLogin();
	    $this->load->model('model_video');
  }

  public function index()
  {
      if ($this->input->post('upload')) {
      if (!empty($_FILES['file']['name'])) {
        $config['upload_path'] = './uploads/video/';

            if(!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
            $config['overwrite'] = TRUE;
            $config['allowed_types'] = 'mp4|mpeg|avi|flv';
            $config['max_size'] = 400000;
            // $config['file_name'] = 'videotemp.csv';
     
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
            'id_video' => $this->input->post('video'),
            'nama_file' => $data['file'],
            'date_upload' => $create

          	);

          $query = $this->model_video->insertItem($data);

          // $this->load->library('CSVReader');
          // $result =   $this->csvreader->parse_file('./uploads/temp/videotemp.csv');
           
          //       for($i=1; $i < count($result)+1; $i++){
                 
          //           $data = array(
          //             'id' => $result[$i]["ID"],
          //             'kode' => $result[$i]["KODE"],
          //             'nama_pelajaran' => $result[$i]["NAMA"]
          //           );
          //         print_r($data);
          //         $query = $this->model_video->insert($data);
          //       }
            if ($query) $message = array('status' => true, 'message' => 'Berhasil upload data');
                else $message = array('status' => true, 'message' => 'Gagal upload data');
       
                  $this->session->set_flashdata('message', $message);
       
                  redirect('video');
      }
    }

      $data['pageTitle'] = 'Video';
      $data['video'] = $this->model_video->get()->result();
      $data['pageContent'] = $this->load->view('video/videolist', $data, TRUE);
      $this->load->view('template/layout', $data);
  }

  public function add()
  {
    if ($this->input->post('submit')) {
        
        //$this->form_validation->set_rules('kode','Kode Tahun', 'required');
        $this->form_validation->set_rules('video','Nama video', 'required');

        $this->form_validation->set_message('required', '%s tidak boleh kosong!');

       $created = date('Y-m-d');

       if ($this->form_validation->run() === TRUE) {
          $data = array(
            // 'kode' => $this->input->post('kode'),
            'nama_video' => $this->input->post('video'),
            'create_date' => $created
          );

          $query = $this->model_video->insert($data);

          if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan geleri');
          else $message = array('status' => false, 'message' => 'Gagal menambahkan video');

          $this->session->set_flashdata('message', $message);

          redirect('video/add', 'refresh');
        }

      }

      $data['pageTitle'] = 'Tambah video';
      $data['pageContent'] = $this->load->view('video/videoadd', $data, TRUE);
      $this->load->view('template/layout', $data);
  }

  public function edit($id = null)
  {
    if ($this->input->post('update')) {

        // $this->form_validation->set_rules('kode','Kode', 'required');
        $this->form_validation->set_rules('video','Nama video', 'required');

        $this->form_validation->set_message('required', '%s tidak boleh kosong!');

            if ($this->form_validation->run() === TRUE) {

              $data = array(
                // 'username' => $this->input->post('username'),
                // 'kode' => $this->input->post('kode'),
                // 'tahun_ajaran' => $this->input->post('tahun'),
                'nama_video' => $this->input->post('video')
            
              );

              $id = $this->input->post('id');

              $query = $this->model_video->update($id, $data);

              if ($query) {
                $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
              } else {
                $message = array('status' => false, 'message' => 'Gagal memperbarui data');
          }

          $this->session->set_flashdata('message', $message);
          redirect('video/edit/' . $id, 'refresh');
            }
      }

      $video = $this->model_video->get_where(array('id' => $id))->row();

      if (!$video) show_404();

      $data['pageTitle'] = 'Edit video';
      $data['video'] = $video;
      $data['pageContent'] = $this->load->view('video/videoedit.php', $data, TRUE);
            
      $this->load->view('template/layout', $data);
  }

   public function detail_video($id = null)
  {
  
      $video = $this->model_video->get_where(array('id' => $id))->row();

      if (!$video) show_404();

      $data['pageTitle'] = 'video Detail';
      $data['video'] = $video;
      $data['pageContent'] = $this->load->view('video/videoitem.php', $data, TRUE);
            
      $this->load->view('template/layout', $data);
  }

  public function delete($id)
  {
    $video = $this->model_video->get_where(array('id' => $id))->row();

    if (!$video) show_404();

    $query = $this->model_video->delete($id);

    if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus video');
      else $message = array('status' => true, 'message' => 'Gagal menghapus video');

      $this->session->set_flashdata('message', $message);

      redirect('video', 'refresh');
  }

}
