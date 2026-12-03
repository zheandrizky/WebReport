<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Spirit extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->cekLogin();
        $this->load->model('Model_users');
        $this->load->model('Model_periode');
    }

    public function index()
    {
        $data['periode']     = $this->Model_periode->get();
        $data['pageContent'] = $this->load->view('function/function.php', $data, TRUE);
        $data['pageTitle'] = 'Data Peserta';
        $this->load->view('template/layout', $data);
    }

    public function view_data()
    {
        if (isset($_POST['cari'])) {
            $data['v_data']     = $this->Model_periode->view_data($this->input->post('id_periode'));
            $data['v_data2']     = $this->Model_periode->view_data2($this->input->post('id_periode'));

            $this->load->view('function/tabel_data', $data);
        } else {
            echo "Silahkan Cek koneksi internet Anda!";
        }
    }
}
