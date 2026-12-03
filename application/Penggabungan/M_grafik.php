<?php

class M_grafik extends CI_Model
{
    //Get data dari tb_kegiatan lalu di SUM(rata-rata)
    function get_data()
    {

        $query = $this->db->query("SELECT tgl_kegiatan,ROUND(AVG(nilai)) AS nilai FROM tb_kegiatan WHERE tgl_kegiatan BETWEEN '2019-11-12' AND '2019-11-17' GROUP BY tgl_kegiatan");

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    //Menampilkan nilai rata-rata per siswa
    function rata_rata_siswa()
    {
        $query = $this->db->query("SELECT tgl_kegiatan,SUM(nilai) AS nilai FROM tb_kegiatan WHERE tgl_kegiatan BETWEEN '2019-11-12' AND '2019-11-17' GROUP BY tgl_kegiatan");

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function rata_rata_siswa_s()
    {
        $query = $this->db->query("SELECT tgl_kegiatan, SUM(nilai) AS nilai FROM `tb_kegiatan` WHERE id_siswa = " . $this->session->userdata('id') . " GROUP BY tgl_kegiatan");

        if ($query->num_rows() < 0) {
            echo "Null";
        } else {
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

        if ($query->num_rows() < 0) {
            echo "Null";
        } else {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    function rata_rata_siswa_sk($id)
    {
        $query = $this->db->query("SELECT tgl_kegiatan, ROUND(AVG(nilai)) AS nilai FROM tb_kegiatan WHERE id_sekolah = '$id' GROUP BY tgl_kegiatan");

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    //Get data dari tb_kegiatan lalu di SUM(rata-rata) per ID
    function get_data_sk()
    {
        $query = $this->db->query("SELECT tgl_kegiatan, ROUND(AVG(nilai)) AS nilai FROM `tb_kegiatan` WHERE id_sekolah = " . $this->session->userdata('id') . " GROUP BY tgl_kegiatan");

        if ($query->num_rows() > 0) {
            foreach ($query->result() as $data) {
                $hasil[] = $data;
            }
            return $hasil;
        }
    }

    //Menampilkan nilai rata-rata per siswa per ID
    function rata_rata_siswa_id()
    {
        // $tgl = 'tgl_kegiatan';
        // MONTHNAME() = date('m', strtotime($tgl));
        // $this->db->query("SELECT tgl_kegiatan AS tgl_kegiatan,SUM(nilai) AS nilai FROM tb_kegiatan WHERE id_sekolah = 1");
        $this->db->select('a.tgl_kegiatan')
            ->select_sum('a.nilai')
            ->from('tb_kegiatan a')
            ->join('tb_sekolah b', 'b.id = a.id_sekolah', 'left', false);

        return $this->db->get()->result();
    }

    //fetch data sekolah
    function lihat_sekolah($id)
    {
        $this->db->select('a.id_sekolah, b.nama_sekolah');
        $this->db->join('tb_sekolah b', 'a.id_sekolah = b.id', 'left', false);
        $this->db->from('tb_kegiatan a');
        $this->db->where('a.id_periode', $id);
        $this->db->group_by('a.id_sekolah');
        $this->db->order_by('a.id_sekolah', 'ASC');
        return $this->db->get();
    }

    //fetch data sekolah
    function fetch_sekolah()
    {
        $this->db->select('a.id_sekolah, b.nama_sekolah');
        $this->db->join('tb_sekolah b', 'a.id_sekolah = b.id', 'left', false);
        $this->db->from('tb_kegiatan a');
        $this->db->group_by('a.id_sekolah');
        $this->db->order_by('a.id_sekolah', 'ASC');
        return $this->db->get();
    }
    //fetch data sekolah
    function fetch_periode()
    {
        $this->db->select('a.id_periode, b.tahun');
        $this->db->join('tb_periode b', 'a.id_periode = b.id', 'right', false);
        $this->db->from('users a');
        $this->db->group_by('a.id_periode');
        $this->db->order_by('a.id_periode', 'DESC');
        return $this->db->get();
    }

    //Khusus Guru
    function filter_sekolah()
    {
        $this->db->select('a.id_sekolah, b.nama_sekolah');
        $this->db->join('tb_sekolah b', 'a.id_sekolah = b.id', 'left', false);
        $this->db->from('tb_kegiatan a');
        $this->db->where('a.id_sekolah', $this->session->userdata('id_sekolah'));
        $this->db->group_by('a.id_sekolah');
        return $this->db->get();
    }

    //fetch data siswa
    // function fetch_siswa()
    // {
    //     $this->db->select('a.id_siswa, b.nama_lengkap');
    //     $this->db->join('users b', 'a.id_siswa = b.id', 'left', false);
    //     $this->db->from('tb_kegiatan a');
    //     $this->db->group_by('a.id_siswa');
    //     $this->db->order_by('a.id_siswa', 'ASC');
    //     return $this->db->get();
    // }

    //fetch tgl awal
    function fetch_tgl_awal()
    {
        $this->db->select('*');
        $this->db->from('tb_kegiatan');
        $this->db->group_by('tgl_kegiatan');
        return $this->db->get();
    }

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

    function fetch_chart_data($id_sekolah, $awal, $akhir)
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
