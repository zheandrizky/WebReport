<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Slider extends MY_Controller {

	public function __construct()
	{
	    parent::__construct();
	    $this->cekLogin();
	    $this->load->model('model_slider');
  }

  public function index()
  {
      $data['pageTitle'] = 'slider';
      $data['slider'] = $this->model_slider->get()->result();
      $data['pageContent'] = $this->load->view('slider/sliderlist', $data, TRUE);
      $this->load->view('template/layout', $data);
  }

  public function add()
  {
    if ($this->input->post('submit')) {

      $config['upload_path'] = './uploads/slider/';

      if(!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);

      $config['allowed_types'] = 'jpg|png|jpeg|gif';
      $config['overwrite'] = TRUE;
      $config['max_size'] = 20000;

      // Load library upload
      $this->load->library('upload', $config);

      if (!empty($_FILES['file']['name'])) {

        // Konfigurasi library upload codeigniter

         // $config['file_name'] = 'file_'. date('YmdHis');

        // Load library upload
        $this->upload->initialize($config);

        // Jika terdapat error pada proses upload maka exit
        if (!$this->upload->do_upload('file')) {
            //exit($this->upload->display_errors());
            // $message = array('status' => false, 'message' => );
            $message = array('status' => false, 'message' => $this->upload->display_errors());
            $this->session->set_flashdata('message_profile',$message);
            redirect('slider','refresh');
        }

        $data['file'] = $this->upload->data('file_name');

      } else {
        $message = array('status' => false, 'message' => 'file belum ada');
        $this->session->set_flashdata('message_profile',$message);
        redirect('slider','refresh');

      }

     

        $this->form_validation->set_rules('namafile','namafile', 'required');

        $this->form_validation->set_message('required', '%s tidak boleh kosong!');
        
        $created = date('Y-m-d');

       if ($this->form_validation->run() === TRUE) {
          $data = array(
            'username' => $this->input->post('username'),
     
            'namafile' => $this->input->post('namafile'),
           
            'file' => $data['file'],
            'date_create' => $created
          );

          $query = $this->model_slider->insert($data);

          if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan slider');
          else $message = array('status' => false, 'message' => 'Gagal menambahkan slider');

          $this->session->set_flashdata('message', $message);

          redirect('slider/add', 'refresh');
        }

      }

      $data['pageTitle'] = 'Tambah Slider';

      $data['pageContent'] = $this->load->view('slider/slideradd', $data, TRUE);
      $this->load->view('template/layout', $data);
  }

  public function edit($id = null)
  {
    
    if ($this->input->post('update')) {

      $config['upload_path'] = './uploads/slider/';

      if(!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);

      $config['allowed_types'] = 'jpg|png|jpeg|gif';
      $config['overwrite'] = TRUE;
      $config['max_size'] = 2000;

      // Load library upload
      $this->load->library('upload', $config);

      if (!empty($_FILES['file']['name'])) {

        // Konfigurasi library upload codeigniter

         // $config['file_name'] = '$slider->file';

        // Load library upload
        $this->upload->initialize($config);

        // Jika terdapat error pada proses upload maka exit
        if (!$this->upload->do_upload('file')) {
            //exit($this->upload->display_errors());
            // $message = array('status' => false, 'message' => );
            $message = array('status' => false, 'message' => $this->upload->display_errors());
            $this->session->set_flashdata('message',$message);
            redirect('slider/edit/' . $id,'refresh');
        }

        $data['file'] = $this->upload->data('file_name');

      } 
        else {
        $message = array('status' => true, 'message' => 'file belum ada');
        $this->session->set_flashdata('message',$message);
       redirect('slider/edit/' . $id,'refresh');
      }

      // $this->form_validation->set_rules('kelas','Kelas', 'required');
         $this->form_validation->set_rules('namafile','namafile', 'required');

        $this->form_validation->set_message('required', '%s tidak boleh kosong!');

            if ($this->form_validation->run() === TRUE) {

              $data = array(
                 'username' => $this->input->post('username'),
     
            'namafile' => $this->input->post('namafile'),
           
            'file' => $data['file']
                  // 'date_create' => $created
              );

              $id = $this->input->post('id');

              $query = $this->model_slider->update($id, $data);

              if ($query) {
                $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
              } else {
                $message = array('status' => false, 'message' => 'Gagal memperbarui data');
          }

          $this->session->set_flashdata('message', $message);
          redirect('slider/edit/' . $id, 'refresh');
            }
      }

      $slider = $this->model_slider->get_where(array('id' => $id))->row();

      if (!$slider) show_404();

      $data['pageTitle'] = 'Edit slider';
      $data['slider'] = $slider;
     
      $data['pageContent'] = $this->load->view('slider/slideredit.php', $data, TRUE);
            
      $this->load->view('template/layout', $data);
  }

  public function delete($id)
  {
    $slider = $this->model_slider->get_where(array('id' => $id))->row();

    if (!$slider) show_404();

    $query = $this->model_slider->delete($id);

    if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus slider');
      else $message = array('status' => true, 'message' => 'Gagal menghapus slider');

      $this->session->set_flashdata('message', $message);

      redirect('slider', 'refresh');
  }

}
