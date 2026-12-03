<?php

class Model_sikap extends CI_Model
{
    public $table = 'sikap';

    public function get()
    {

        $query = $this->db->get($this->table);
        return $query;
    }
}