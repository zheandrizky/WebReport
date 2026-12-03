<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Nilai extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->cekLogin();
        $this->load->model('Model_nilai');
    }

    public function start($id)
    {
        $data['pageTitle'] = 'Nilai';
        $data['rata_sikap'] = $this->Model_nilai->rata_sikap($id);
        // $data['nilai'] = $this->Model_nilai->joinzz(array('id_users' => $id))->result();
        $data['nilai'] = $this->Model_nilai->joinzj(array('id_users' => $id))->result();
        $data['pageContent'] = $this->load->view('nilai/daftarnilai', $data, TRUE);
        $this->load->view('template/layout', $data);
    }



    public function edit($id = null)
    {
        if ($this->input->post('update')) {

            $this->form_validation->set_rules('nilai', 'Nilai Siswa', 'required');

            $this->form_validation->set_message('required', '%s tidak boleh kosong!');

            if ($this->form_validation->run() === TRUE) {

                $data = array(
                    'nilai' => $this->input->post('nilai')
                );

                $id = $this->input->post('id');

                $query = $this->Model_nilai->update($id, $data);

                if ($query) {
                    $message = array('status' => true, 'message' => 'Berhasil memperbarui Nilai');
                } else {
                    $message = array('status' => false, 'message' => 'Gagal memperbarui Nilai');
                }

                $this->session->set_flashdata('message', $message);
                redirect('nilai/edit/' . $id, 'refresh');
            }
        }

        $program = $this->Model_nilai->get_where(array('id' => $id))->row();

        if (!$program) show_404();

        $data['pageTitle'] = 'Edit';
        // $data['join'] = $this->Model_nilai->join2table(array('id_sikap' => $id))->result();
        $data['program'] = $program;
        $data['pageContent'] = $this->load->view('nilai/nilaiedit.php', $data, TRUE);

        $this->load->view('template/layout', $data);
    }

    public function delete($id)
    {
        $program = $this->model_program->get_where(array('id' => $id))->row();

        if (!$program) show_404();

        $query = $this->model_program->delete($id);

        if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus program');
        else $message = array('status' => true, 'message' => 'Gagal menghapus program');

        $this->session->set_flashdata('message', $message);

        redirect('program', 'refresh');
    }
}
