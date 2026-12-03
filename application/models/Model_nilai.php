<?php

class Model_nilai extends CI_Model
{
    public $table = 'nilai';

    public function get()
    {

        $query = $this->db->get($this->table);
        return $query;
    }

    public function get_where($where)
    {
        // Jalankan query
        $query = $this->db
            ->where($where)
            ->get($this->table);

        // Return hasil query
        return $query;
    }

    //Ambil data sekolah berdasarkan tb_sekolah.id = tb_kegiatan.id_sekolah
    public function join_id($id)
    {
        $this->db->select('a.nama_sekolah, a.alamat_sekolah, b.id_periode, b.id_sekolah, a.id');
        $this->db->from('tb_sekolah a');
        $this->db->join('tb_kegiatan b', 'a.id = b.id_sekolah', 'left', false);
        $this->db->where('b.id_periode', $id);
        $this->db->group_by('nama_sekolah, alamat_sekolah, id_sekolah');
        $query = $this->db->get();
        return $query->result();
    }

    public function insert($data)
    {
        $query = $this->db->insert($this->table, $data);
        return $query;
    }

    public function update($id, $data)
    {
        // Jalankan query
        $query = $this->db
            ->where('id', $id)
            ->update($this->table, $data);

        // Return hasil query
        return $query;
    }

    public function delete($id)
    {
        // Jalankan query
        $query = $this->db
            ->where('id', $id)
            ->delete($this->table);

        // Return hasil query
        return $query;
    }
    public function ambil_id_nilai($id)
    {
        $hasil = $this->db->where('id', $id)->get('nilai');
        if ($hasil->num_rows() > 0) {
            return $hasil->result();
        } else {
            return false;
        }
    }

    function joinzz($where)
    {
        $this->db->select('*');
        $this->db->from('nilai a');
        $this->db->join('users b', 'b.id = a.id_users');
        $this->db->join('sikap c', 'c.id = a.id_sikap');
        $this->db->where($where);
        $query = $this->db->get();
        return $query;
    }

    function joinzj($where)
    {
        $this->db->select('c.sikap,a.nilai,b.id,a.id');
        $this->db->from('nilai a');
        $this->db->join('users b', 'b.id = a.id_users');
        $this->db->join('sikap c', 'c.id = a.id_sikap');
        $this->db->where($where);
        $query = $this->db->get();
        return $query;
    }

    public function rata_sikap($id)
    {
        // $this->db->select('ROUND(AVG(nilai)) AS rata');
        $this->db->select('(AVG(nilai)) AS rata');
        $this->db->from('nilai');
        $this->db->where('id_users', $id);
        return $this->db->get()->row();
    }
    public function rata_kegiatan($id)
    {
        // $this->db->select('ROUND(AVG(nilai)) AS rata');
        $this->db->select('(AVG(nilai)) AS rata');
        $this->db->from('tb_kegiatan');
        $this->db->where('id_siswa', $id);
        return $this->db->get()->row();
    }

    public function jumlah_sikap($id)
    {
        $this->db->select_sum('nilai');
        $this->db->where('id_users', $id);
        $query = $this->db->get('nilai');
        if ($query->num_rows() > 0) {
            return $query->row()->nilai;
        } else {
            return 0;
        }
    }

    public function jumlah_kegiatan($id)
    {
        $this->db->select_sum('rata_rata');
        $this->db->where('id_siswa', $id);
        $query = $this->db->get('category');
        if ($query->num_rows() > 0) {
            return $query->row()->rata_rata;
        } else {
            return 0;
        }
    }

    function getId_pimpinan($id)
    {
        $this->db->select('*');
        $this->db->from('users a');
        $this->db->join('tb_sekolah c', 'c.id = a.id_sekolah');
        $this->db->join('pimpinan b', 'b.id = a.id_pimpinan');
        $this->db->where('a.id', $id);
        $query = $this->db->get();
        return $query;
    }

    public function rata_kegiatan_sertifikat($id)
    {
        // $this->db->select('ROUND(AVG(nilai)) AS rata');
        $this->db->select('(AVG(rata_rata)) AS rata');
        $this->db->from('category');
        $this->db->where('id_siswa', $id);
        return $this->db->get()->row();
    }
    public function ambil_id_siswa($id)
    {
        $this->db->select('*');
        $this->db->from('nilai a');
        $this->db->join('sikap b','b.id = a.id_sikap');
        $this->db->join('users c','c.id = a.id_users');
        $this->db->where('id_users', $id);
        $query = $this->db->get();
        return $query;
        // $hasil = $this->db->where('id_users', $id)->get('nilai');
        // if ($hasil->num_rows() > 0) {
        //     return $hasil->result();
        // } else {
        //     return false;
        // }
    }
}
