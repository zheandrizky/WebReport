<?php

class Model_periode extends CI_Model
{
    public $table = 'tb_periode';

    public function get()
    {

        $query = $this->db->get($this->table);
        return $query;
    }

    //Ambil data sekolah berdasarkan tb_sekolah.id = tb_kegiatan.id_sekolah
    public function join_periode()
    {
        $this->db->select('a.tahun, a.kode, a.active, b.id_sekolah, b.id_periode, a.id');
        $this->db->from('tb_periode a');
        $this->db->join('tb_kegiatan b', 'a.id = b.id_periode', 'left', false);
        $this->db->group_by('tahun, kode, id_periode');
        $query = $this->db->get($this->table);
        return $query->result();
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

    // public function view_data($id)
    // {
    //     $this->db->join('tb_periode', "tb_periode.id=users.id_periode");
    //     $this->db->where('users.level', 'guru');
    //     return $this->db->get_where('users', "users.id_periode='$id'");
    // }

    public function view_data2($id)
    {
        $this->db->join('tb_periode', "tb_periode.id=users.id_periode");
        $this->db->where('users.level', 'siswa');
        return $this->db->get_where('users', "users.id_periode='$id'");
    }
    public function periode()
    {
        $query = $this->db->get('tb_periode');
        return $query;
    }
    public function get_sub_category($id)
    {
        $query = $this->db->get_where('users', array(
            'id_periode' => $id,
            'level' => 'guru',
            'id_sekolah' => $this->session->userdata('id_sekolah'),
        ));
        return $query;
    }
    public function get_sub_category2($id)
    {
        $query = $this->db->get_where('users', array(
            'id_periode' => $id,
            'level' => 'siswa',
            'id_guru' => 'siswa',
            'id_sekolah' => $this->session->userdata('id_sekolah'),
        ));
        return $query;
    }
    //  public function view_kota(){
    //     $query = $this->db->get($this->table);
    //     return $query;
    // }

    public function view_data($id)
    {
        $this->db->join('tb_periode', "tb_periode.id=users.id_periode");
        $this->db->where('users.level', 'siswa');
        return $this->db->get_where('users', array(
            'id_periode' => $id,
            'id_sekolah' => $this->session->userdata('id_sekolah'),

            // 'level' => 'guru',
            // 'id_sekolah' => $this->session->userdata('id_sekolah'),
        ));
    }
}
