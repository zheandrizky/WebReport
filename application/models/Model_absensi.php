<?php

class Model_absensi extends CI_Model
{
    public $table = 'tb_absensi';

    public function get()
    {

        $query = $this->db->get($this->table);
        return $query;
    }

    public function join_tb()
    {
        $this->db->select('a.nis, a.level, a.nama_lengkap, c.nama_sekolah, e.detail, a.id_periode, g.tahun');
        $this->db->join('tb_sekolah c', 'a.id_sekolah = c.id', 'left', false);
        $this->db->join('jurusan e', 'a.id_jurusan = e.id', 'left', false);
        $this->db->join('tb_absensi f', 'f.id_siswa = a.id', 'left', false);
        $this->db->join('tb_periode g', 'g.id = a.id_periode', 'left', false);
        $this->db->from('users a');
        $this->db->group_by('a.id_periode');
        $query = $this->db->get();
        return $query->result();
    }

    public function join_nama($id)
    {
        $this->db->select('*');
        $this->db->from('users a');
        $this->db->join('tb_absensi b', 'b.id_siswa = a.id', 'left', false);
        $this->db->where('b.id_siswa', $id);
        $this->db->group_by('id_siswa');
        return $this->db->get()->result();
    }

    public function join_sekolah($id)
    {
        $this->db->select('b.tahun, a.id, c.nama_sekolah, a.level, a.nis, a.nama_lengkap, d.detail, d.nama_jurusan');
        $this->db->from('users a');
        $this->db->join('tb_periode b', 'b.id = a.id_periode', 'left', false);
        $this->db->join('tb_sekolah c', 'c.id = a.id_sekolah', 'left', false);
        $this->db->join('jurusan d', 'd.id = a.id_jurusan', 'left', false);
        $this->db->where('b.id', $id);
        // $this->db->group_by('id_periode');
        return $this->db->get()->result();
    }

    // Listing
    public function listing($id)
    {
        $this->db->select('users.nama_lengkap, tb_absensi.status, tb_absensi.tgl');
        $this->db->from('tb_absensi');
        $this->db->join('users', 'users.id = tb_absensi.id_siswa', 'left', false);
        $this->db->where('tb_absensi.id_siswa', $id);
        $query = $this->db->get();
        return $query->result();
    }

    public function get_excel($id)
    {
        $this->db->select('a.id_siswa, a.status, a.keterangan, a.tgl, c.nama_sekolah');
        $this->db->from('tb_absensi a');
        $this->db->join('users b', 'b.id = a.id_siswa', 'left', false);
        $this->db->join('tb_sekolah c', 'c.id = a.id_sekolah', 'left', false);
        $this->db->where('id_siswa', $id);
        return $this->db->get()->result();
    }

    public function get_excell($id)
    {
        $this->db->select('a.id_siswa, a.status, a.keterangan, a.tgl, c.nama_sekolah');
        $this->db->from('tb_absensi a');
        $this->db->join('users b', 'b.id = a.id_siswa', 'left', false);
        $this->db->join('tb_sekolah c', 'c.id = a.id_sekolah', 'left', false);
        $this->db->where('id_siswa', $id);
        $this->db->group_by('id_siswa');
        return $this->db->get()->result();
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
}
