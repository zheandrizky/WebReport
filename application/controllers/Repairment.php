<?php defined('BASEPATH') || exit('No direct script access allowed');

class Repairment extends MY_Controller
{

    /**
     * Setup the required libraries etc.
     *
     * @retun void
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_users');
        $this->load->model('Model_category');
        $this->load->model('Model_kegiatan');
        $this->load->model('Model_sekolah');
        $this->load->model('Model_nilai');
        $this->load->helper('tgl_indo');
    }

    public function print_doc($id)
    {
        $data['record'] = $this->db->get_where('users', ['id' => $id])->row();
        // $data['service'] = [];
        // $data['total'] = 0;

        $this->load->library('Artisan');
        $data['doc_url'] = $data['record']->nama_lengkap;
        $data['nilai'] = $this->Model_nilai->joinzz(array('id_users' => $id))->result();
        $data['users'] = $this->Model_users->ambil_id_users($id);
        // $data['sekolah'] = $this->Model_users->ambil_id_sekolah($id,$users);
        $data['category'] = $this->Model_category->ambil_id_category($id);
        $data['rata_sikap'] = $this->Model_nilai->rata_sikap($id);
        $data['rata_kegiatan'] = $this->Model_nilai->rata_kegiatan($id);
        $data['jumlah_sikap'] = $this->Model_nilai->jumlah_sikap($id);
        $data['jumlah_kegiatan'] = $this->Model_nilai->jumlah_kegiatan($id);
        $data['getId_pimpinan'] = $this->Model_nilai->getId_pimpinan($id);
        $data['rata_kegiatan2'] = $this->Model_nilai->rata_kegiatan_sertifikat($id);
        $report = 'invoice';
        $sertifikat = 'sertifikat';
        $this->artisan->preview($data, $report, $sertifikat);
    }
}
