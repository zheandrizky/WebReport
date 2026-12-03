<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Category extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        // $this->cekLogin();
        $this->load->model('model_category');
        $this->load->model('model_kegiatan');
    }

    public function index()
    {

        $data['pageTitle'] = 'Kategori Kegiatan';
        $data['category'] = $this->model_category->get()->result();
        if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('category/categorylist', $data, TRUE);
        $this->load->view('template/layout', $data);
    }
    public function pilih_category($id)
    {
        $data['pageTitle'] = 'Pilih Category';
        // $data['snow'] = $this->model_category->get()->result();
        // $data['snow'] = $this->model_category->joinzj(array('id_siswa' => $id))->result();
        //$data['category'] = $this->model_category->siswajoin($id, $periode);
        $data['snow'] = $this->model_category->ambil_id_category($id);
        // $data['detail'] = $this->model_category->detailgan($id, $users);
        // $data['category'] = $this->model_category->pilih($id);
        // $data['category'] = $this->model_category->pilih(array('id_siswa' => $id))->result();
        if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('category/listcategory', $data, TRUE);
        $this->load->view('template/layout', $data);
    }
    public function detail($id = null, $users = null)
    {
        $data['pageTitle'] = 'Pilih Category';
        // $data['join_kegiatan'] = $this->model_kegiatan->join2table(array('id_category' => $id))->result();
        // $data['join_kegiatan'] = $this->model_kegiatan->join2table(array('id_category' => $id))->result();
        $data['join_category_kegiatan'] = $this->model_kegiatan->join2table(array('id_category' => $id))->result();
        // $data['detail'] = $this->model_category->detailgan($id, $users);
        $data['detail'] = $this->model_category->detailgan($id, $users);
        $data['snow'] = $this->model_category->ambil_id($id, $users);
        //$data['join_kegiatan'] = $this->model_category->ambil_id_category($id);
        //$data['category'] = $this->model_category->joinzj(array('id' => $id))->result();
        if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('category/detail', $data, TRUE);
        $this->load->view('template/layout', $data);
    }

    public function add()
    {
        if ($this->input->post('submit')) {

            $this->form_validation->set_rules('nama_category', 'Nama Sekolah', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong!');

            $created = date('Y-m-d');

            if ($this->form_validation->run() === TRUE) {
                $data = array(
                    'nama_category' => $this->input->post('nama_category')
                    // 'alamat_sekolah' => $this->input->post('alamat_sekolah')
                    // 'date_create' => $created
                );

                $query = $this->model_category->insert($data);

                if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan kategori');
                else $message = array('status' => false, 'message' => 'Gagal menambahkan kategori');

                $this->session->set_flashdata('message', $message);

                redirect('category/add', 'refresh');
            }
        }

        $data['pageTitle'] = 'Tambah Kategori';
        // $data['jumlahsekolah'] = $this->model_sekolah->get()->num_rows() + 1;
        if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('category/categoryadd', $data, TRUE);
        $this->load->view('template/layout', $data);
    }

    // public function add()
    // {
    //     if ($this->input->post('submit')) {
    //         $data['file'] = '';
    //         if (!empty($_FILES['file']['name'])) {
    //             $config['upload_path'] = './uploads/sekolah/';

    //             if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
    //             $config['overwrite'] = TRUE;
    //             $config['allowed_types'] = 'jpg|png|jpeg|gif';
    //             $config['max_size'] = 2000;
    //             // $config['file_name'] = 'galeritemp.csv';

    //             // Load library upload
    //             $this->load->library('upload', $config);

    //             // Jika terdapat error pada proses upload maka exit
    //             if (!$this->upload->do_upload('file')) {
    //                 exit($this->upload->display_errors());
    //             }

    //             $data['file'] = $this->upload->data()['file_name'];
    //         }


    //         $this->form_validation->set_rules('nama_sekolah', 'Nama Sekolah', 'required');
    //         $this->form_validation->set_rules('alamat_sekolah', 'Alamat Sekolah', 'required');
    //         $this->form_validation->set_rules('website_sekolah', 'Website Sekolah', 'required');

    //         $this->form_validation->set_message('required', '%s tidak boleh kosong!');

    //         $created = date('Y-m-d');

    //         if ($this->form_validation->run() === TRUE) {
    //             $data = array(
    //                 // 'username' => $this->input->post('username'),
    //                 'nama_sekolah' => $this->input->post('nama_sekolah'),
    //                 'alamat_sekolah' => $this->input->post('alamat_sekolah'),
    //                 'website_sekolah' => $this->input->post('website_sekolah'),
    //                 'status' => '0',
    //                 'gambar_sekolah' => $data['file']
    //                 // 'date_create' => $created
    //             );

    //             $query = $this->model_sekolah->insert($data);

    //             if ($query) $message = array('status' => true, 'message' => 'Berhasil menambahkan Sekolah');
    //             else $message = array('status' => false, 'message' => 'Gagal menambahkan sekolah');

    //             $this->session->set_flashdata('message', $message);

    //             redirect('sekolah/add', 'refresh');
    //         }
    //     }

    //     $data['pageTitle'] = 'Tambah Sekolah';
    //     $data['jumlahsekolah'] = $this->model_sekolah->get()->num_rows() + 1;
    //     if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
    //     $data['pageContent'] = $this->load->view('sekolah/sekolahadd', $data, TRUE);
    //     $this->load->view('template/layout', $data);
    // }
    //edit
    public function edit($id = null)
    {
        if ($this->input->post('update')) {

            $this->form_validation->set_rules('nama_category', 'Nama Kategori', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong!');

            if ($this->form_validation->run() === TRUE) {

                $data = array(
                    'nama_category' => $this->input->post('nama_category')
                );

                $id = $this->input->post('id');

                $query = $this->model_category->update($id, $data);

                if ($query) {
                    $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
                } else {
                    $message = array('status' => false, 'message' => 'Gagal memperbarui data');
                }

                $this->session->set_flashdata('message', $message);
                redirect('category/edit/' . $id, 'refresh');
            }
        }

        $category = $this->model_category->get_where(array('id' => $id))->row();

        if (!$category) show_404();

        $data['pageTitle'] = 'Edit Kategori';
        $data['category'] = $category;
        if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('category/categoryedit.php', $data, TRUE);

        $this->load->view('template/layout', $data);
    }

    public function update($id = null, $users=null)
    {
        if ($this->input->post('update')) {

            $this->form_validation->set_rules('rata_rata', 'Rata Rata', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong!');

            if ($this->form_validation->run() === TRUE) {

                $data = array(
                    'rata_rata' => $this->input->post('rata_rata')
                );

                $id = $this->input->post('id');

                $query = $this->model_category->update($id, $data);

                if ($query) {
                    $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
                } else {
                    $message = array('status' => false, 'message' => 'Gagal memperbarui data');
                }

                $this->session->set_flashdata('message', $message);
                redirect('category/update/' . $id, 'refresh');
            }
        }

        $category = $this->model_category->get_where(array('id' => $id))->row();

        if (!$category) show_404();

        $data['pageTitle'] = 'Edit Kategori';
        $data['category'] = $category;
        $data['detail'] = $this->model_category->detailgan($id, $users);
        if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('category/categoryupdate.php', $data, TRUE);

        $this->load->view('template/layout', $data);
    }

    //edit
    // public function edit($id = null)
    // {
    //     // $gambar = $this->model_sekolah->get($id);
    //     if ($this->input->post('update')) {
    //         $data['file'] = '';
    //         if (!empty($_FILES['file']['name'])) {
    //             $config['upload_path'] = './uploads/sekolah/';

    //             if (!is_dir($config['upload_path'])) mkdir($config['upload_path'], 0777, TRUE);
    //             $config['overwrite'] = TRUE;
    //             $config['allowed_types'] = 'jpg|png|jpeg|gif';
    //             $config['max_size'] = 5000;
    //             $config['remove_space'] = TRUE;
    //             // $config['file_name'] = 'galeritemp.csv';

    //             // Load library upload
    //             $this->load->library('upload', $config);

    //             // Jika terdapat error pada proses upload maka exit
    //             if (!$this->upload->do_upload('file')) {
    //                 exit($this->upload->display_errors());
    //             }

    //             $data['file'] = $this->upload->data()['file_name'];
    //             // unlink('./uploads/sekolah/' . $gambar->gambar_sekolah); //menghapus gambar yang lama
    //             // $this->form_validation->set_rules('kode','Kode', 'required');
    //             $this->form_validation->set_rules('nama_sekolah', 'Nama Sekolah', 'required');
    //             $this->form_validation->set_rules('alamat_sekolah', 'Alamat Sekolah', 'required');
    //             $this->form_validation->set_rules('website_sekolah', 'Website Sekolah', 'required');
    //             // $this->form_validation->set_rules('galeri', 'Nama Galeri', 'required');

    //             $this->form_validation->set_message('required', '%s tidak boleh kosong!');



    //             if ($this->form_validation->run() === TRUE) {

    //                 $data = array(
    //                     // 'username' => $this->input->post('username'),
    //                     // 'kode' => $this->input->post('kode'),
    //                     // 'tahun_ajaran' => $this->input->post('tahun'),
    //                     'gambar_sekolah' => $data['file'],
    //                     'nama_sekolah' => $this->input->post('nama_sekolah'),
    //                     'alamat_sekolah' => $this->input->post('alamat_sekolah'),
    //                     'website_sekolah' => $this->input->post('website_sekolah'),
    //                     'status' => $this->input->post('status')

    //                 );

    //                 $id = $this->input->post('id');

    //                 $query = $this->model_sekolah->update($id, $data);

    //                 if ($query) {
    //                     $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
    //                 } else {
    //                     $message = array('status' => false, 'message' => 'Gagal memperbarui data');
    //                 }

    //                 $this->session->set_flashdata('message', $message);
    //                 redirect('sekolah/edit/' . $id, 'refresh');
    //             }
    //         } else {
    //             $this->form_validation->set_rules('nama_sekolah', 'Nama Sekolah', 'required');
    //             $this->form_validation->set_rules('alamat_sekolah', 'Alamat Sekolah', 'required');
    //             $this->form_validation->set_rules('website_sekolah', 'Website Sekolah', 'required');

    //             $this->form_validation->set_message('required', '%s tidak boleh kosong!');

    //             if ($this->form_validation->run() === TRUE) {

    //                 $data = array(
    //                     // 'username' => $this->input->post('username'),
    //                     'nama_sekolah' => $this->input->post('nama_sekolah'),
    //                     'alamat_sekolah' => $this->input->post('alamat_sekolah'),
    //                     'website_sekolah' => $this->input->post('website_sekolah'),
    //                     'status' => $this->input->post('status')
    //                 );

    //                 $id = $this->input->post('id');

    //                 $query = $this->model_sekolah->update($id, $data);

    //                 if ($query) {
    //                     $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
    //                 } else {
    //                     $message = array('status' => false, 'message' => 'Gagal memperbarui data');
    //                 }

    //                 $this->session->set_flashdata('message', $message);
    //                 redirect('sekolah/edit/' . $id, 'refresh');
    //             }
    //         }
    //     }

    //     $sekolah = $this->model_sekolah->get_where(array('id' => $id))->row();

    //     if (!$sekolah) show_404();

    //     $data['pageTitle'] = 'Edit Sekolah';
    //     $data['sekolah'] = $sekolah;
    //     $data['pageContent'] = $this->load->view('sekolah/sekolahedit.php', $data, TRUE);

    //     $this->load->view('template/layout', $data);
    // }

    //delete
    public function delete($id)
    {
        $category = $this->model_category->get_where(array('id' => $id))->row();

        if (!$category) show_404();

        $query = $this->model_category->delete($id);

        if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus Sekolah');
        else $message = array('status' => true, 'message' => 'Gagal menghapus Sekolah');

        $this->session->set_flashdata('message', $message);

        redirect('category', 'refresh');
    }
}
