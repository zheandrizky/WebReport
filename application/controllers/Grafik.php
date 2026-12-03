<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Grafik extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_users');
        $this->load->model('M_grafik');
    }

    public function index()
    {
        $data['pageTitle'] = 'Absensi';
        $data['year_list'] = $this->M_grafik->fetch_sekolah_periode();
        $data['users'] = $this->Model_users->get()->result();
        if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('grafik/grafik_absensi.php', $data, TRUE);

        $this->load->view('template/layout', $data);
    }

    public function siswa_absensi()
    {
        $data['pageTitle'] = 'Absensi';
        $data['year_list'] = $this->M_grafik->fetch_sekolah_periode();
        $data['users'] = $this->Model_users->get()->result();
        if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('grafik/grafik_absensi_siswa.php', $data, TRUE);

        $this->load->view('template/layout', $data);
    }

    public function sekolah()
    {
        $data['pageTitle'] = 'Grafik Sekolah';
        $data['year_list'] = $this->M_grafik->fetch_sekolah_kegiatan();
        $data['id_periode'] = $this->M_grafik->fetch_periode();
        $data['tanggal'] = $this->M_grafik->fetch_tanggal_kegiatan();
        $data['users'] = $this->Model_users->get()->result();
        if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('grafik/grafik_sekolah.php', $data, TRUE);

        $this->load->view('template/layout', $data);
    }

    public function siswa()
    {
        $data['pageTitle'] = 'Grafik Siswa';
        $data['year_list'] = $this->M_grafik->fetch_sekolah_kegiatan();
        $data['id_periode'] = $this->M_grafik->fetch_periode();
        $data['tanggal'] = $this->M_grafik->fetch_tanggal_kegiatan();
        $data['users'] = $this->Model_users->get()->result();
        if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('grafik/grafik_siswa.php', $data, TRUE);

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

    function ambil_siswa_absensi()
    {
        $x = $this->M_grafik->get_grafik_siswa_absensi($this->input->post('id'));
        echo json_encode($x);
    }

    public function get_siswa_absensi()
    {
        $x = $this->M_grafik->get_id_absensi($this->input->post('id_sekolah'), $this->input->post('id_periode'));
        echo json_encode($x);
    }


    public function fetch_data()
    {
        if ($this->input->post('id_sekolah')) {
            $chartdata = $this->M_grafik->fetch_chart_data($this->input->post('id_sekolah'), $this->input->post('id_periode'), $this->input->post('tgl_awal'), $this->input->post('tgl_akhir'));
            //  $hasil=$this->db->query("SELECT count(id) as jumlahsiswa FROM users WHERE id_sekolah='$id_sekolah'");
            $number = 0;
            //nilai rata-rata per sekolah
            //looping didalam foreach

            foreach ($chartdata->result_array() as $row) {

                $output[] = array(
                    'tgl'  => $row["tgl"],
                    'siswa' => $this->input->post('jumlahsiswa'),
                    'status' => $row["status"]
                );
            }
            echo json_encode($output);
        }
    }

    public function fetch_jumlah_siswa()
    {
        if ($this->input->post('id_sekolah')) {
            $chart_data = $this->M_grafik->fetch_chart_data($this->input->post('id_sekolah'), $this->input->post('tgl_awal'), $this->input->post('tgl_akhir'));
            $number = 0;
            //nilai rata-rata per sekolah
            //looping didalam foreach

            foreach ($chart_data->result_array() as $row) {

                $output[] = array(
                    'tgl'  => $row["tgl"],
                    'status' => $row["status"]
                );
            }
            echo json_encode($output);
        }
    }

    function fetch_data_sekolah()
    {
        // $id_sekolah = $this->input->post('id_sekolah');
        // $awal = $this->input->post('tgl_awal');
        // $akhir = $this->input->post('tgl_akhir');
        $chart_data = $this->M_grafik->fetch_chart_data_sekolah($this->input->post('id_periode'), $this->input->post('id_sekolah'), $this->input->post('tgl_awal'), $this->input->post('tgl_akhir'));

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



    public function fetch_data_siswa_absensi()
    {
        $chart_data = $this->M_grafik->fetch_chart_data_siswa_absensi($this->input->post('id_siswa'), $this->input->post('tgl_awal'), $this->input->post('tgl_akhir'));

        foreach ($chart_data->result_array() as $row) {
            $output[] = array(
                'id_siswa'  => $row["id_siswa"],
                'tgl'  => $row["tgl"],
                'status' => $row['status']
            );
        }
        echo json_encode($output);
    }


    public function get_pertanggal()
    {
        //Mengambil data siswa untuk select
        $id_sekolah = $this->input->post('id_sekolah');
        $data = $this->M_grafik->get_pertanggal($id_sekolah);
        echo json_encode($data);
    }

    function jumlahsiswa()
    {
        $siswa = $this->input->post('id_sekolah');
        $periode = $this->input->post('id_periode');
        $data = $this->M_grafik->jumlah_siswa($siswa, $periode);
        echo json_encode($data);
    }

    function sekolah_periode()
    {
        // $sekolah=$this->input->post('id_sekolah');
        $periode = $this->input->post('id_periode');
        $data = $this->M_grafik->sekolah_periode1($periode);
        echo json_encode($data);
    }

    // AMBIL DATA

    function ambil_data()
    {

        $modul = $this->input->post('modul');
        $id = $this->input->post('id');
        $periode = $this->input->post('id_periode');

        if ($modul == "id_sekolah") {
            echo $this->M_grafik->sekolah_periode($id);
        } else if ($modul == "id_jumlah") {
            echo $this->M_grafik->jumlah_siswa($id, $periode);
        }
    }

    function data_siswa()
    {
        $data['pageTitle'] = 'Grafik Kegiatan Siswa';
        $data['id_sekolah'] = $this->M_grafik->filter_sekolah();
        //Hak akses untuk level siswa
        // if ($this->session->userdata('level') != 'sekolah') redirect('auth/blocked');

        $data['pageContent'] = $this->load->view('guru/siswa_grafik', $data, TRUE);
        $this->load->view('template/layout', $data);
    }

    function data_siswa_absensi()
    {
        $data['pageTitle'] = 'Grafik Absensi Siswa';
        $data['id_sekolah'] = $this->M_grafik->filter_sekolah_absensi();
        //Hak akses untuk level siswa
        // if ($this->session->userdata('level') != 'sekolah') redirect('auth/blocked');
        $data['pageContent'] = $this->load->view('guru/siswa_grafik_absensi', $data, TRUE);
        $this->load->view('template/layout', $data);
    }
}
