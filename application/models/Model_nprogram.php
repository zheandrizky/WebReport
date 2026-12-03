<?php

class Model_nprogram extends CI_Model
{
  public $table = 'nprogram';

  // public function get()
  // {

  //   $query = $this->db->get($this->table);
  //   return $query;
  // }

  public function get_where($where)
  {
    // Jalankan query
    $query = $this->db
      ->where($where)
      ->get($this->table);

    // Return hasil query
    return $query;
  }

  // public function insert($data)
  // {
  //   $query = $this->db->insert($this->table, $data);
  //   return $query;
  // }

  public function update($id, $data)
  {
    // Jalankan query
    $query = $this->db
      ->where('id', $id)
      ->update($this->table, $data);

    // Return hasil query
    return $query;
  }

  // public function delete($id)
  // {
  //   // Jalankan query
  //   $query = $this->db
  //     ->where('id', $id)
  //     ->delete($this->table);

  //   // Return hasil query
  //   return $query;
  // }

  function tampil_data()
  {
    return $this->db->get('program', 3, 0);
  }

  function pilih1()
  {
    $this->db->select('*');
    $this->db->from('nprogram');
    $this->db->join('program', 'program.id = nprogram.id_program');
    $query = $this->db->get();
    return $query;
  }
}
