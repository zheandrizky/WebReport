<?php

class Model_pendaftar extends CI_Model
{
	public $table = 'pendaftaran';

	public function get()
	{
		$query = $this->db->get($this->table);
		return $query;
	}
	public function insert($data)
	{
		$query = $this->db->insert($this->table, $data);
		return $query;
	}

	public function ambil_id_pendaftar($id)
	{
		$hasil = $this->db->where('id', $id)->get('pendaftaran');
		if ($hasil->num_rows() > 0) {
			return $hasil->result();
		} else {
			return false;
		}
	}
	public function download($id)
	{
		$query = $this->db->get_where('pendaftaran', array('id' => $id));
		return $query->row_array();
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
