<?php

class Model_absenkhusus extends CI_Model
{
    public $table = 'tb_absensi_khusus';

    public function get()
    {

        $query = $this->db->get($this->table);
        return $query;
    }

    public function join_tb()
    {
        $this->db->select('a.*, b.id, b.id_sekolah');
        $this->db->join('users b', 'a.id_siswa = b.id');
        $this->db->join('users b', 'a.id_sekolah = b.id_sekolah');
        $this->db->from('tb_absensi_khusus');
        $query = $this->db->get()->result();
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
