<?php

class M_grafik extends CI_Model
{

    //Get data dari tb_kegiatan lalu di SUM(rata-rata)
    function get_data()
    {
        $query = $this->db->query("SELECT tgl_kegiatan,ROUND(AVG(nilai)) AS nilai FROM tb_kegiatan GROUP BY tgl_kegiatan");

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    //Get data dari tb_kegiatan lalu di SUM(rata-rata) per ID
    function get_data_id()
    {
        $query = $this->db->query("SELECT tgl_kegiatan, ROUND(AVG(nilai)) AS nilai FROM `tb_kegiatan` WHERE id_siswa = " . $this->session->userdata('id') . " GROUP BY tgl_kegiatan");

        if ($query->num_rows() < 1) {
            echo "";
        } else {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    //Menampilkan nilai rata-rata per siswa
    function rata_rata_siswa()
    {
        $query = $this->db->query("SELECT tgl_kegiatan,SUM(nilai) AS nilai FROM tb_kegiatan GROUP BY tgl_kegiatan");

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    //Khusus User: Siswa
    function rata_rata_siswa_s()
    {
        $query = $this->db->query("SELECT tgl_kegiatan, SUM(nilai) AS nilai FROM `tb_kegiatan` WHERE id_siswa = " . $this->session->userdata('id') . " GROUP BY tgl_kegiatan");

        if ($query->num_rows() < 1) {
            echo "";
        } else {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function get_absensi()
    {
        $query = $this->db->query("SELECT tgl,COUNT(status) AS status FROM tb_absensi WHERE status = 1  GROUP BY tgl");
        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    //fetch data
    //fetch data sekolah
    function fetch_data_sekolah($id)
    {
        $this->db->select('a.id_sekolah, b.nama_sekolah');
        $this->db->join('tb_sekolah b', 'a.id_sekolah = b.id', 'left', false);
        $this->db->join('users x', 'a.id_sekolah = x.id_sekolah', 'left', false);
        $this->db->from('tb_kegiatan a');
        $this->db->where('x.id_periode', $id);
        $this->db->group_by('a.id_sekolah');
        $this->db->order_by('a.id_sekolah', 'DESC');
        return $this->db->get()->result();
    }

    //fetch data sekolah
    function fetch_periode()
    {
        $this->db->select('a.id_periode, b.tahun');
        $this->db->join('tb_periode b', 'a.id_periode = b.id', 'right', false);
        $this->db->from('users a');
        $this->db->group_by('a.id_periode, b.tahun');
        $this->db->order_by('a.id_periode', 'DESC');
        return $this->db->get();
    }

    function fetch_tanggal_kegiatan()
    {
        $this->db->select('tgl_kegiatan');
        $this->db->from('tb_kegiatan');
        $this->db->group_by('tgl_kegiatan');
        return $this->db->get();
    }

    function fetch_sekolah_kegiatan()
    {
        $this->db->select('a.id_sekolah, b.nama_sekolah');
        $this->db->join('tb_sekolah b', 'a.id_sekolah = b.id', 'left', false);
        $this->db->from('tb_kegiatan a');
        $this->db->group_by('a.id_sekolah');
        $this->db->order_by('a.id_sekolah', 'ASC');
        return $this->db->get();
    }
    //fet

    function fetch_sekolah()
    {
        $this->db->select('a.id_sekolah, b.nama_sekolah');
        $this->db->join('tb_sekolah b', 'a.id_sekolah = b.id');
        $this->db->from('users a');
        $this->db->group_by('a.id_sekolah');
        $this->db->order_by('a.id_sekolah', 'ASC');
        return $this->db->get();
    }

    function fetch_sekolah_periode()
    {
        $this->db->select('a.id_periode, b.tahun');
        $this->db->join('tb_periode b', 'a.id_periode = b.id');
        $this->db->from('users a');
        $this->db->group_by('a.id_periode, b.tahun');
        $this->db->order_by('a.id_periode', 'ASC');
        return $this->db->get();
    }

    function fetch_chart_data($id_sekolah, $id_periode, $tgl_awal, $tgl_akhir)
    {
        $this->db->select('COUNT(tb_absensi.status) AS status, tb_absensi.id_sekolah, tb_absensi.tgl');
        $this->db->from('tb_absensi');
        $this->db->group_by('tgl');
        $this->db->where('status', '1');
        $this->db->where('tgl >=', $tgl_awal);
        $this->db->where('tgl <=', $tgl_akhir);
        $this->db->where('id_periode', $id_periode);
        $this->db->where('id_sekolah', $id_sekolah);
        $this->db->order_by('id_sekolah', 'ASC');
        return $this->db->get();
    }

    //Menampilkan data per siswa
    function get_pertanggal($id_sekolah)
    {
        $hasil = $this->db->query("SELECT tgl FROM tb_absensi WHERE id_sekolah='$id_sekolah'");
        return $hasil->result();
    }


    function fetch_chart_data_siswa_absensi($id_siswa, $tgl_awal, $tgl_akhir)
    {
        // $this->db->query("SELECT AVG(nilai) AS nilai");
        $this->db->select('count(status) as status, tgl, id_siswa');
        $this->db->from('tb_absensi');
        $this->db->group_by('tgl');
        $this->db->where('status', '1');
        $this->db->where('id_siswa', $id_siswa);
        $this->db->where('tgl >=', $tgl_awal);
        $this->db->where('tgl <=', $tgl_akhir);
        return $this->db->get();
    }


    function get_id($id, $x)
    {
        $x = $this->input->post('id_periode');
        $this->db->select('a.id_siswa, b.nama_lengkap');
        $this->db->join('users b', 'a.id_siswa = b.id', 'left', false);
        $this->db->from('tb_kegiatan a');
        $this->db->where('a.id_periode', $x);
        $this->db->where('a.id_sekolah', $id);
        $this->db->group_by('a.id_siswa');
        return $this->db->get()->result();
    }

    function filter_sekolah()
    {
        $this->db->select('a.id_sekolah, b.nama_sekolah');
        $this->db->join('tb_sekolah b', 'a.id_sekolah = b.id', 'left', false);
        $this->db->from('tb_kegiatan a');
        $this->db->where('a.id_sekolah', $this->session->userdata('id_sekolah'));
        $this->db->group_by('a.id_sekolah');
        return $this->db->get();
    }

    function filter_sekolah_absensi()
    {
        $this->db->select('a.id_sekolah, b.nama_sekolah');
        $this->db->join('tb_sekolah b', 'a.id_sekolah = b.id', 'left', false);
        $this->db->from('tb_absensi a');
        $this->db->where('a.id_sekolah', $this->session->userdata('id_sekolah'));
        $this->db->group_by('a.id_sekolah');
        return $this->db->get();
    }

    function get_id_absensi($id_sekolah, $id_periode)
    {
        $this->db->select('a.id_siswa, b.nama_lengkap');
        $this->db->join('users b', 'a.id_siswa = b.id', 'left', false);
        $this->db->from('tb_absensi a');
        $this->db->where('a.id_sekolah', $id_sekolah);
        $this->db->where('a.id_periode', $id_periode);
        $this->db->group_by('a.id_siswa');
        return $this->db->get()->result();
    }

    function sekolah_periode1($id_periode)
    {


        $this->db->select('a.id_sekolah, b.nama_sekolah');
        $this->db->join('tb_sekolah b', 'a.id_sekolah = b.id');
        $this->db->from('users a');
        $this->db->where('id_periode', $id_periode);
        $this->db->group_by('a.id_sekolah');
        $this->db->order_by('a.id_sekolah', 'ASC');
        return $this->db->get()->result_array();
    }

    function jumlah_siswa($id_sekolah, $id_periode)
    {

        $jumlahsiswa = "";

        $hasil = $this->db->query("SELECT count(id) as jumlahsiswa FROM users WHERE id_sekolah='$id_sekolah' AND id_periode='$id_periode' AND level='siswa'");

        foreach ($hasil->result_array() as $data) {
            $jumlahsiswa .= "<h4>Jumlah Siswa Ada $data[jumlahsiswa]</h4>
                            <input type='hidden' name='jumlahsiswa' id='jumlahsiswa' value='$data[jumlahsiswa]'>";
        }

        return $jumlahsiswa;
    }

    function sekolah_periode($id_periode)
    {

        $sekolah_periode = "<option value='0'>Pilih Sekolah</pilih>";

        $this->db->select('a.id_sekolah, b.nama_sekolah');
        $this->db->join('tb_sekolah b', 'a.id_sekolah = b.id');
        $this->db->from('users a');
        $this->db->where('id_periode', $id_periode);
        $this->db->group_by('a.id_sekolah');
        $this->db->order_by('a.id_sekolah', 'ASC');
        $hasil = $this->db->get();

        foreach ($hasil->result_array() as $data) {
            $sekolah_periode .= "<option value='$data[id_sekolah]'>$data[nama_sekolah]</option>";
        }

        return $sekolah_periode;
    }

    function get_grafik_siswa($id)
    {
        // $x = $this->input->post('id_periode');
        $this->db->select('a.id_siswa, b.nama_lengkap');
        $this->db->join('users b', 'a.id_siswa = b.id', 'left', false);
        $this->db->from('tb_kegiatan a');
        $this->db->where('a.id_sekolah', $id);
        $this->db->group_by('a.id_siswa');
        return $this->db->get()->result();
    }

    function get_grafik_siswa_absensi($id)
    {
        // $x = $this->input->post('id_periode');
        $this->db->select('a.id_siswa, b.nama_lengkap');
        $this->db->join('users b', 'a.id_siswa = b.id', 'left', false);
        $this->db->from('tb_absensi a');
        $this->db->where('a.id_sekolah', $id);
        $this->db->group_by('a.id_siswa');
        return $this->db->get()->result();
    }

    function fetch_chart_data_sekolah($id_sekolah, $awal, $akhir)
    {
        // $this->db->query("SELECT AVG(nilai) AS nilai");
        // $this->db->select_sum('nilai', 'total');
        $this->db->select_avg('nilai');
        $this->db->select('tgl_kegiatan, id_sekolah, COUNT(id_siswa) AS total');
        $this->db->from('tb_kegiatan');
        $this->db->group_by('tgl_kegiatan');
        $this->db->where('id_periode', $this->input->post('id_periode'));
        $this->db->where('id_sekolah', $this->input->post('id_sekolah'));
        $this->db->where('tgl_kegiatan >=', $this->input->post('tgl_awal'));
        $this->db->where('tgl_kegiatan <=', $this->input->post('tgl_akhir'));
        return $this->db->get();
    }

    function fetch_chart_data_siswa($id_siswa)
    {
        // $this->db->query("SELECT AVG(nilai) AS nilai");
        $this->db->select('nilai, tgl_kegiatan, id_siswa');
        $this->db->from('tb_kegiatan');
        $this->db->group_by('tgl_kegiatan');
        $this->db->where('id_siswa', $this->input->post('id_siswa'));
        $this->db->where('tgl_kegiatan >=', $this->input->post('tgl_awal'));
        $this->db->where('tgl_kegiatan <=', $this->input->post('tgl_akhir'));
        return $this->db->get();
    }
}
