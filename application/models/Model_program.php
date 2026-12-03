<?php

class Model_program extends CI_Model
{
  public $table = 'program';

  public function get()
  {

    $query = $this->db->get($this->table);
    return $query;
  }
  public function ambil_id_program($id)
  {
    $hasil = $this->db->where('id', $id)->get('program');
    if ($hasil->num_rows() > 0) {
      return $hasil->result();
    } else {
      return false;
    }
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

  function tampil_data()
  {
    return $this->db->get('program', 3, 0);
  }

  function head_program()
  {
    return $this->db->get('program', 1, 0);
  }

  // function pilih1()
  // {
  //   $this->db->select('*');
  //   $this->db->from('nprogram');
  //   $this->db->join('program', 'program.id = nprogram.id_program');
  //   $query = $this->db->get();
  //   return $query;
  // }
}
