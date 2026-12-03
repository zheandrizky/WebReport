<?php

class Model_kegiatan extends CI_Model
{
    public $table = 'tb_kegiatan';

    public function get()
    {

        $query = $this->db->get($this->table);
        return $query;
    }

    //JOIN 4 TABLE
    public function join_tb()
    {
        $this->db->select('a.nis, a.level, a.nama_lengkap, c.nama_sekolah, e.detail, a.id');
        $this->db->join('tb_sekolah c', 'a.id_sekolah = c.id', 'left', false);
        $this->db->join('jurusan e', 'a.id_jurusan = e.id', 'left', false);
        $this->db->join('tb_kegiatan f', 'f.id_siswa = a.id', 'left', false);
        $this->db->from('users a');
        $this->db->group_by('nis, level, nama_lengkap, nama_sekolah, detail, id_siswa');
        $query = $this->db->get();
        return $query->result();
    }

    //Rata-rata nilai kegiatan siswa
    public function rata_rata_siswa($id)
    {
        $this->db->select('ROUND(AVG(nilai)) AS rata');
        $this->db->from('tb_kegiatan');
        $this->db->where('id_siswa', $id);
        return $this->db->get()->result();
    }

    public function join_nama($id)
    {
        $this->db->select('*');
        $this->db->from('users a');
        $this->db->join('tb_kegiatan b', 'b.id_siswa = a.id', 'left', false);
        $this->db->where('b.id_siswa', $id);
        $this->db->group_by('id_siswa');
        return $this->db->get()->result();
    }
    public function join_sekolah($id)
    {
        $this->db->select('*');
        $this->db->from('tb_sekolah a');
        $this->db->join('tb_kegiatan b', 'b.id_sekolah = a.id', 'left', false);
        $this->db->where('b.id_sekolah', $id);
        $this->db->group_by('id_sekolah');
        return $this->db->get()->result();
    }

    public function siswa()
    {
        $this->db->select('tgl_kegiatan, nilai');
        $this->db->from('tb_kegiatan');
        $this->db->where('id_sekolah', $this->input->post('id_sekolah'));
        $this->db->group_by('tgl_kegiatan');
        return $this->db->get()->result();
    }

    //Ambil rata-rata kegiatan per sekolah
    public function nilaijoin($id)
    {
        $this->db->select('AVG(nilai) AS nilai, tgl_kegiatan, id_sekolah');
        $this->db->from('tb_kegiatan');
        $this->db->join('tb_sekolah', 'tb_sekolah.id = tb_kegiatan.id_sekolah', 'left');
        $this->db->where('tb_kegiatan.id_sekolah', $id);
        $this->db->group_by('tgl_kegiatan, id_sekolah');
        return $this->db->get()->result();
    }

    //Ambil siswa per sekolah
    public function siswajoin($id)
    {
        $this->db->select('a.nama_lengkap, b.detail, c.id_siswa');
        $this->db->from('users a');
        $this->db->join('jurusan b', 'a.id_jurusan = b.id', 'left', false);
        $this->db->join('tb_kegiatan c', 'a.id = c.id_siswa', 'left', false);
        $this->db->where('a.id_sekolah', $id);
        $this->db->where('a.level', 'siswa');
        $this->db->group_by('nama_lengkap, detail, id_siswa');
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
