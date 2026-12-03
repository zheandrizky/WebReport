<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Grafik extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_grafik');
    }

    function index()
    {
        $data['pageTitle'] = 'Grafik';
        // $data['id_sekolah'] = $this->M_grafik->fetch_sekolah();
        $data['id_periode'] = $this->M_grafik->fetch_periode();
        // $data['tgl_awal'] = $this->M_grafik->fetch_tgl_awal()->result();
        $data['pageContent'] = $this->load->view('kegiatan/grafik', $data, TRUE);
        $this->load->view('template/layout', $data);
    }

    function get_sekolah()
    {
        $x = $this->M_grafik->fetch_data_sekolah($this->input->post('id'));
        echo json_encode($x);
    }
    function lihat_sekolah()
    {
        $x = $this->M_grafik->fetch_data_sekolah($this->input->post('id'));
        echo json_encode($x);
    }
    function get_siswa()
    {
        $x = $this->M_grafik->get_id($this->input->post('id'), $this->input->post('id_periode'));
        echo json_encode($x);
    }
    function ambil_siswa()
    {
        $x = $this->M_grafik->get_grafik_siswa($this->input->post('id'));
        echo json_encode($x);
    }

    function fetch_data()
    {
        // $id_sekolah = $this->input->post('id_sekolah');
        // $awal = $this->input->post('tgl_awal');
        // $akhir = $this->input->post('tgl_akhir');
        $chart_data = $this->M_grafik->fetch_chart_data($this->input->post('id_sekolah'), $this->input->post('id_periode'), $this->input->post('tgl_awal'), $this->input->post('tgl_akhir'));

        foreach ($chart_data->result_array() as $row) {
            $output[] = array(
                'id_sekolah'  => $row["id_sekolah"],
                'tgl_kegiatan'  => $row["tgl_kegiatan"],
                'nilai' => floatval($row['nilai'])
            );
        }
        echo json_encode($output);
    }

    function fetch_data_siswa()
    {
        $chart_data = $this->M_grafik->fetch_chart_data_siswa($this->input->post('id_siswa'), $this->input->post('tgl_awal'), $this->input->post('tgl_akhir'));

        foreach ($chart_data->result_array() as $row) {
            $output[] = array(
                'id_siswa'  => $row["id_siswa"],
                'tgl_kegiatan'  => $row["tgl_kegiatan"],
                'nilai' => floatval($row['nilai'])
            );
        }
        echo json_encode($output);
    }

    //Grafik Nilai Kegiatan Per Id Siswa

    function siswa()
    {
        $data['pageTitle'] = 'Grafik';
        // $data['id_sekolah'] = $this->M_grafik->lihat_sekolah();
        $data['id_periode'] = $this->M_grafik->fetch_periode();
        $data['pageContent'] = $this->load->view('kegiatan/grafik_siswa', $data, TRUE);
        $this->load->view('template/layout', $data);
    }

    //Khusus Guru | grafik kegiatan per siswa berdasarkan session id sekolah si guru
    function data_siswa()
    {
        $data['pageTitle'] = 'Grafik Kegiatan Siswa';
        $data['id_sekolah'] = $this->M_grafik->filter_sekolah();
        $data['pageContent'] = $this->load->view('guru/siswa_grafik', $data, TRUE);
        $this->load->view('template/layout', $data);
    }
}
