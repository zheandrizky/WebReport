<?php

class Model_users extends CI_Model
{
  public $table = 'users';

  public function cekAkun($username, $password)
  {
    // Get data user yang mempunyai username == $username dan active == 1
    $this->db->select($this->table . '.*, b.nama_kelas');
    $this->db->join('kelas b', 'b.id = users.id_kelas', 'left', FALSE);
    $this->db->where('username', $username);
    $this->db->where('active', '1');
    // Jalankan query
    $query = $this->db->get($this->table)->row();

    // Jika query gagal atau tidak menemukan username yang sesuai
    // maka return false
    if (!$query) return false;

    // Ambil data password dari database
    $hash = $query->password;

    // Jika $hash tidak sama dengan $password maka return false
    if (!password_verify($password, $hash)) return false;

    $last_login = $this->update($query->id, array('last_login' => date('Y-m-d H:i:s')));

    // Jika username dan password benar maka return data user
    return $query;
  }



  public function get()
  {
    $this->db->where('level', "administrator");
    $this->db->or_where('level', "operator");
    $this->db->or_where('tahun_ajaran', $this->session->userdata('tahun_ajaran'));
    $query = $this->db->get($this->table);
    return $query;
  }

  //Khusus Guru
  public function __join()
  {
    $this->db->select('a.*, b.tahun, c.nama_sekolah, d.nama_kelas, e.detail');
    $this->db->from('users a');
    $this->db->join('tb_periode b', 'a.id_periode = b.id', 'left', false);
    $this->db->join('tb_sekolah c', 'a.id_sekolah = c.id', 'left', false);
    $this->db->join('kelas d', 'a.id_kelas = d.id', 'left', false);
    $this->db->join('jurusan e', 'a.id_jurusan = e.id', 'left', false);
    $this->db->where('a.id_sekolah', $this->session->userdata('id_sekolah'));
    // $this->db->where('a.id_guru', $this->session->userdata('id'));
    $this->db->where('a.level', 'siswa');
    $query = $this->db->get();
    return $query->result();
  }
  //khusus Sekolah
  public function __join2()
  {
    $this->db->select('a.*, b.tahun, c.nama_sekolah, d.nama_kelas, e.detail');
    $this->db->from('users a');
    $this->db->join('tb_periode b', 'a.id_periode = b.id', 'left', false);
    $this->db->join('tb_sekolah c', 'a.id_sekolah = c.id', 'left', false);
    $this->db->join('kelas d', 'a.id_kelas = d.id', 'left', false);
    $this->db->join('jurusan e', 'a.id_jurusan = e.id', 'left', false);
    $this->db->where('a.id_sekolah', $this->session->userdata('id_sekolah'));
    $this->db->where('a.id_guru', $this->session->userdata('id'));
    $this->db->where('a.level', 'siswa');
    $query = $this->db->get();
    return $query->result();
  }

  public function tb_join()
  {
    $this->db->select('a.*, b.tahun, c.nama_sekolah, d.nama_kelas, e.detail');
    $this->db->join('tb_periode b', 'a.id_periode = b.id', 'left', false);
    $this->db->join('tb_sekolah c', 'a.id_sekolah = c.id', 'left', false);
    $this->db->join('kelas d', 'a.id_kelas = d.id', 'left', false);
    $this->db->join('jurusan e', 'a.id_jurusan = e.id', 'left', false);
    $this->db->from('users a');
    $query = $this->db->get();
    return $query->result();
  }

  public function tb_join2()
  {
    $this->db->select('a.*, b.tahun, c.nama_sekolah, d.nama_kelas, e.detail');
    $this->db->join('tb_periode b', 'a.id_periode = b.id', 'left', false);
    $this->db->join('tb_sekolah c', 'a.id_sekolah = c.id', 'left', false);
    $this->db->join('kelas d', 'a.id_kelas = d.id', 'left', false);
    $this->db->join('jurusan e', 'a.id_jurusan = e.id', 'left', false);
    $this->db->from('users a');
    $this->db->where('a.id_sekolah', $this->session->userdata('id_sekolah'));
    $query = $this->db->get();
    return $query->result();
  }

  public function absensi_join()
  {
    $this->db->select('a.nama_lengkap, a.id, a.nis , b.*');
    $this->db->join('tb_absensi b', 'a.id = b.id_siswa', 'left', false);
    $this->db->from('users a');
    $query = $this->db->get();
    return $query->result();
  }

  //Ambil siswa per sekolah(guruView)
  public function siswajoin()
  {
    $this->db->select('a.nama_lengkap, b.detail, c.id_siswa');
    $this->db->from('users a');
    $this->db->join('jurusan b', 'a.id_jurusan = b.id', 'left', false);
    $this->db->join('tb_kegiatan c', 'a.id = c.id_siswa', 'left', false);
    $this->db->where('a.id_sekolah', $this->session->userdata('id_sekolah'));
    $this->db->where('a.level', 'siswa');
    $this->db->where('a.id_periode', $this->session->userdata('id_periode'));
    $this->db->group_by('nama_lengkap, detail, id_siswa');
    return $this->db->get()->result();
  }

  //Ambil siswa per sekolah(SekolahView)
  public function siswajoin2()
  {
    $this->db->select('a.nama_lengkap, b.detail, c.id_siswa');
    $this->db->from('users a');
    $this->db->join('jurusan b', 'a.id_jurusan = b.id', 'left', false);
    $this->db->join('tb_kegiatan c', 'a.id = c.id_siswa', 'left', false);
    $this->db->where('a.id_sekolah', $this->session->userdata('id_sekolah'));
    $this->db->where('a.level', 'siswa');
    // $this->db->where('a.id_periode', $this->session->userdata('id_periode'));
    $this->db->group_by('nama_lengkap, detail, id_siswa');
    return $this->db->get()->result();
  }

  public function siswajoin_absensi()
  {
    $this->db->select('a.nama_lengkap, b.detail, c.id_siswa');
    $this->db->from('users a');
    $this->db->join('jurusan b', 'a.id_jurusan = b.id', 'left', false);
    $this->db->join('tb_absensi c', 'a.id = c.id_siswa', 'left', false);
    $this->db->where('a.id_sekolah', $this->session->userdata('id_sekolah'));
    $this->db->where('a.level', 'siswa');
    $this->db->group_by('nama_lengkap, detail, id_siswa');
    return $this->db->get()->result();
  }

  function tampil_data($id)
  {
    $this->db->where('id', $id);
    $query = $this->db->get($this->table);
    $query->row();
  }

  public function hitung_siswa()
  {
    if ($this->session->userdata['logged_in']) {
      $this->db->select('COUNT(id) AS id_siswa');
      $this->db->from('users');
      $this->db->where('level', 'siswa');
      $this->db->or_where_in("id_sekolah = " . $this->session->userdata('id_sekolah') . "");
      $this->db->group_by('id_sekolah');
      return $this->db->get()->row_array();
    }
  }

  public function getSiswa()
  {
    // $id = $this->input->post('id');
    // $id_sekolah =  $this->db->select('id_sekolah')
    //   ->where('id', $id);

    $this->db->where('level', "siswa");
    $this->db->or_where('id_sekolah', $this->session->userdata('id_sekolah'));
    $query = $this->db->get($this->table);
    return $query;
  }

  public function get_users()
  {
    $this->db->where('level', 'users');
    $this->db->or_where('tahun_ajaran', $this->session->userdata('tahun_ajaran'));
    $query = $this->db->get($this->table);
    return $query;
  }

  public function getUsers()
  {

    $this->db->where('level', "siswa");
    $query = $this->db->get($this->table);
    return $query;
  }

  public function getGuru()
  {

    $this->db->where('level', "guru");
    $query = $this->db->get($this->table);
    return $query;
  }
  // public function getSekolah()
  // {
  //   $this->db->where('level', "sekolah");
  //   $query = $this->db->get($this->table);
  //   return $query;
  // }

  public function siswaPersekolah()
  {
    $this->db->where('level', "siswa");
    $this->db->where('id_sekolah', $this->session->userdata('id_sekolah'));
    $query = $this->db->get($this->table);
    return $query;
  }

  public function siswaPerguru()
  {
    $this->db->where('level', "siswa");
    $this->db->where('id_sekolah', $this->session->userdata('id_sekolah'));
    $this->db->where('id_guru', $this->session->userdata('id'));
    $query = $this->db->get($this->table);
    return $query;
  }

  public function guruPersekolah()
  {
    $this->db->where('level', "guru");
    $this->db->where('id_sekolah', $this->session->userdata('id_sekolah'));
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

  public function cekPasswordLama($id, $password)
  {
    // Get data user yang mempunyai id == $id dan active == 1
    $this->db->where('id', $id);
    $this->db->where('active', '1');

    // Jalankan query
    $query = $this->db->get($this->table)->row();

    // Jika query gagal atau tidak menemukan data yang sesuai
    // maka return false
    if (!$query) return false;

    // Ambil data password dari database
    $hash = $query->password;

    // Jika $hash tidak sama dengan $password maka return false
    if (!password_verify($password, $hash)) return false;

    // Jika username dan password benar maka return data user
    return $query;
  }
  public function ambil_id_users($id)
  {
    $hasil =
      $this->db
      // ->select('jurusan.nama_jurusan, jurusan.detail, users.id')
      ->where('users.id', $id)
      ->join('jurusan', 'jurusan.id=users.id_jurusan')
      ->join('tb_sekolah', 'tb_sekolah.id=users.id_sekolah')
      ->join('tb_periode', 'tb_periode.id=users.id_periode')
      // ->join('pimpinan', 'pimpinan.id=users.id_pimpinan')
      ->get('users');
    if ($hasil->num_rows() > 0) {
      return $hasil->result();
    } else {
      return false;
    }
    // $this->db->select('*');
    // $this->db->from('users a');
    // $this->db->join('jurusan b', 'a.id_jurusan=b.id');
    // $this->db->where('id', $id);
    // return $this->db->get()->result();
  }
  public function ambil_id_sekolah($id, $users)
  {
    $this->db->select('*');
    $this->db->from('users a');
    $this->db->where('id', $id);
    $this->db->where('id_sekolah', $users);
    return $this->db->get()->result();
  }
}
