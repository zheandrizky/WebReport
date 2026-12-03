<?php

class Model_category extends CI_Model
{
    public $table = 'category';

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

    function tampil_data()
    {
        $this->db->where('status', '1');
        return $this->db->get('tb_sekolah', 3, 0);
    }

    function tampil_data2()
    {
        return $this->db->get('tb_sekolah');
    }

    function profilsekolah($where, $table)
    {
        return $this->db->get_where($table, $where);
    }
    public function ambil_id_category($id)
    {
        $hasil = $this->db->where('id_siswa', $id)->get('category');
        if ($hasil->num_rows() > 0) {
            return $hasil->result();
        } else {
            return false;
        }
    }
    function join2table($id)
    {
        $this->db->select('*');
        $this->db->from('tb_kegiatan a');
        $this->db->join('category b', 'b.id = a.id_category');
        //$this->db->join('users c', 'c.id = a.id_siswa','LEFT');
        $hasil = $this->db->where('id', $id)->get();
        if ($hasil->num_rows() > 0) {
            return $hasil->result();
        } else {
            return false;
        }
        // $this->db->where($where);
        // $hasil = $this->db->where('id', $id)->get('tb_kegiatan');
        // if ($hasil->num_rows() > 0) {
        //     return $hasil->result();
        // } else {
        //     return false;
        // }
        // $query = $this->db->get();
        // return $query;
    }
    public function detailgan($id, $users)
    {
        // $this->db->select('*');
        // $this->db->from('tb_kegiatan a');
        // $this->db->join('users b', 'a.id_siswa = b.id');
        // $this->db->join('category c', ' a.id_category = c.id ');
        // $this->db->where('a.id_category', $id);
        // $this->db->where('a.id_siswa', $users);
        // return $this->db->get()->result();

        $this->db->select_avg('nilai');
        $this->db->join('users b', 'a.id_siswa = b.id');
        $this->db->join('category c', ' a.id_category = c.id ');
        $this->db->where('a.id_category', $id);
        $this->db->where('a.id_siswa', $users);
        $query = $this->db->get('tb_kegiatan a');
        if ($query->num_rows() > 0) {
            return $query->row()->nilai;
        } else {
            return 0;
        }
    }
    public function ambil_id($id, $users)
    {
        $this->db->select('*');
        $this->db->from('category');
        $this->db->where('id', $id);
        $this->db->where('id_siswa', $users);
        return $this->db->get()->result();
    }
}
