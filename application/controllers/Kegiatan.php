<?php
defined('BASEPATH') or exit('No direct script access allowed');

// Load library phpspreadsheet
require('./excell/vendor/autoload.php');

use PhpOffice\PhpSpreadsheet\Helper\Sample;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
// End load library phpspreadsheet

class Kegiatan extends MY_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->cekLogin();
    $this->load->model('Model_kegiatan');
    $this->load->model('Model_sekolah');
    $this->load->model('Model_periode');
    $this->load->model('Model_category');
    $this->load->model('M_grafik');
    // $this->load->model('model_tahunajaran');

  }

  public function index()
  {
    $data['pageTitle'] = 'Kegiatan';
    // $data['grafik'] = $this->M_grafik->get_data();
    // $data['total'] = $this->M_grafik->rata_rata_siswa();
    // $data['kegiatan'] = $this->Model_kegiatan->get()->result();
    // $data['join'] = $this->Model_kegiatan->join_tb();
    // $data['join_id'] = $this->Model_sekolah->join_id();
    $data['join'] = $this->Model_periode->join_periode();
    if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
    $data['pageContent'] = $this->load->view('kegiatan/view_sekolah.php', $data, TRUE);
    $this->load->view('template/layout', $data);
  }

  public function view_sekolah($id = null)
  {
    $data['pageTitle'] = 'Kegiatan | Sekolah';
    $data['join'] = $this->Model_sekolah->join_id($id);
    // $data['join'] = $this->Model_periode->join_periode();
    if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
    $data['pageContent'] = $this->load->view('kegiatan/main.php', $data, TRUE);
    $this->load->view('template/layout', $data);
  }

  //Rata-rata kegiatan per sekolah
  public function detail_kegiatan_sekolah($id, $periode)
  {
    $data['pageTitle'] = 'Detail Kegiatan | Sekolah';
    //menampilkan nama lengkap berdasarkan id yang di klik
    $data['join'] = $this->Model_kegiatan->get_excel($id, $periode);
    $data['nama'] = $this->Model_kegiatan->join_sekolah($id);
    $data['kegiatan'] = $this->Model_kegiatan->nilaijoin($id, $periode);
    if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
    $data['pageContent'] = $this->load->view('kegiatan/rata_rata_sekolah.php', $data, TRUE);
    $this->load->view('template/layout', $data);
  }

  // Export ke excel kegiatan per sekolh
  public function export($id, $periode)
  {
    $exc = $this->Model_kegiatan->get_excel($id, $periode);
    $kegiatan = $this->Model_kegiatan->nilaijoin($id, $periode);
    $nama = $this->Model_kegiatan->join_sekolah($id);
    // Create new Spreadsheet object
    $spreadsheet = new Spreadsheet();

    // Set document properties
    $spreadsheet->getProperties()->setCreator('Admin - Purnama Kreatifa')
      ->setLastModifiedBy('Admin - Purnama Kreatifa')
      ->setTitle('Office 2007 XLSX Test Document')
      ->setSubject('Office 2007 XLSX Test Document')
      ->setDescription('Test document for Office 2007 XLSX, generated using PHP classes.')
      ->setKeywords('office 2007 openxml php')
      ->setCategory('Test result file');

    // Add some data
    foreach ($exc as $key) {
      $spreadsheet->setActiveSheetIndex(0)
        ->setCellValue('A1', "NILAI RATA-RATA KEGIATAN | " . $key->nama_sekolah . " | PERIODE " . $key->tahun)
        ->setCellValue('A2', "TGL KEGIATAN")
        ->setCellValue('C2', "NILAI RATA-RATA");
    }

    // Miscellaneous glyphs, UTF-8
    $i = 3;
    foreach ($kegiatan as $kegiatan) {

      $spreadsheet->setActiveSheetIndex(0)
        ->setCellValue('A' . $i, $kegiatan->tgl_kegiatan)
        ->setCellValue('C' . $i, $kegiatan->nilai);
      $i++;
    }

    // Rename worksheet
    // $spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(13.29);
    $spreadsheet->getActiveSheet()->mergeCells('A1:C1');
    $spreadsheet->getActiveSheet()->getStyle('A1')
      ->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_WHITE);
    $spreadsheet->getActiveSheet()->getStyle('A1')->applyFromArray($this->cellColor('ED3833'));
    $spreadsheet->getActiveSheet()->getStyle('C2')->applyFromArray($this->cellColor('FCD307'));
    $spreadsheet->getActiveSheet()->getStyle('A2')->applyFromArray($this->cellColor('A7D129'));
    $spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(27);
    $spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(0);
    $spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(45);
    //border
    $border = [
      'borders' => [
        'allBorders' => [
          'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
          'color' => ['rgb' => '000000'],
        ],
      ],
    ];
    $spreadsheet->getActiveSheet()->getStyle('A1:C1')->applyFromArray($border);
    // $spreadsheet->getActiveSheet()->getStyle('A2:C2')->applyFromArray($border);
    $x = 2;
    // $l = 2;
    $spreadsheet->getActiveSheet()->getStyle('A' . $x . ':C' . ($i - 1))->applyFromArray($border);
    //horizontal center
    $horizontalCenter = [
      'alignment' => [
        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
      ]
    ];
    $a = 1;
    $spreadsheet->getActiveSheet()->getStyle('A' . $a . ':C' . $i)->applyFromArray($horizontalCenter);
    foreach ($nama as $key) {
      $spreadsheet->getActiveSheet()->setTitle('' . $key->nama_sekolah . ' | ' . date('d-m-Y'));
    }

    // Set active sheet index to the first sheet, so Excel opens this as the first sheet
    $spreadsheet->setActiveSheetIndex(0);

    // Redirect output to a client’s web browser (Xlsx)
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    foreach ($nama as $key) {
      header('Content-Disposition: attachment;filename="kegiatan - ' . $key->nama_sekolah . '.xlsx"');
    }
    header('Cache-Control: max-age=0');
    // If you're serving to IE 9, then the following may be needed
    header('Cache-Control: max-age=1');

    // If you're serving to IE over SSL, then the following may be needed
    header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
    header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
    header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
    header('Pragma: public'); // HTTP/1.0

    $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
    $writer->save('php://output');
    exit;
  }

  public function cellColor($color)
  {
    $cellColor = [
      'fill' => [
        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
        'color' => ['rgb' => $color]
      ]
    ];

    return $cellColor;
  }

  // Export ke excel kegiatan per sekolh
  public function export_siswa($id, $periode)
  {
    $detail = $this->Model_kegiatan->get_where(array('id_siswa' => $id))->result();
    $nama = $this->Model_kegiatan->join_nama($id);
    $rata = $this->Model_kegiatan->rata_rata_siswa($id);
    $join = $this->Model_kegiatan->fetch_excel($id, $periode);
    // $kegiatan = $this->Model_kegiatan->nilaijoin($id);
    // Create new Spreadsheet object
    $spreadsheet = new Spreadsheet();

    // Set document properties
    $spreadsheet->getProperties()->setCreator('Admin - Purnama Kreatifa')
      ->setLastModifiedBy('Admin - Purnama Kreatifa')
      ->setTitle('Office 2007 XLSX Test Document')
      ->setSubject('Office 2007 XLSX Test Document')
      ->setDescription('Test document for Office 2007 XLSX, generated using PHP classes.')
      ->setKeywords('office 2007 openxml php')
      ->setCategory('Test result file');

    // Add some data
    foreach ($join as $key) {
      $spreadsheet->setActiveSheetIndex(0)
        ->setCellValue('A1', "NILAI  KEGIATAN | " . $key->nama_lengkap . " | PERIODE " . $key->tahun)
        ->setCellValue('A2', "KEGIATAN")
        ->setCellValue('C2', "TGL KEGIATAN")
        ->setCellValue('D2', "URAIAN")
        ->setCellValue('E2', "NILAI");
    }

    // Miscellaneous glyphs, UTF-8
    $i = 3;
    foreach ($detail as $detail) {

      $spreadsheet->setActiveSheetIndex(0)
        ->setCellValue('A' . $i, $detail->kegiatan)
        ->setCellValue('C' . $i, $detail->tgl_kegiatan)
        ->setCellValue('D' . $i, $detail->uraian)
        ->setCellValue('E' . $i, $detail->nilai);
      $i++;
    }

    // Rename worksheet
    // $spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(13.29);
    $spreadsheet->getActiveSheet()->mergeCells('A1:E1');
    $spreadsheet->getActiveSheet()->mergeCells('A' . $i . ':D' . $i);
    $spreadsheet->getActiveSheet()->getStyle('A1')
      ->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_WHITE);
    $spreadsheet->getActiveSheet()->getStyle('A' . $i . ':D' . $i)
      ->getFont()->getColor()->setARGB(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_WHITE);
    $spreadsheet->getActiveSheet()->getStyle('A1')->applyFromArray($this->cellColor('ED3833'));
    $spreadsheet->getActiveSheet()->getStyle('A2')->applyFromArray($this->cellColor('A7D129'));
    $spreadsheet->getActiveSheet()->getStyle('C2')->applyFromArray($this->cellColor('FCD307'));
    $spreadsheet->getActiveSheet()->getStyle('D2')->applyFromArray($this->cellColor('51DACF'));
    $spreadsheet->getActiveSheet()->getStyle('E2')->applyFromArray($this->cellColor('F3A953'));
    $spreadsheet->getActiveSheet()->getStyle('A' . $i . ':D' . $i)->applyFromArray($this->cellColor('AAAAAA'));
    $spreadsheet->getActiveSheet()->getStyle('E' . $i)->applyFromArray($this->cellColor('FFD700'));
    $spreadsheet->getActiveSheet()->getColumnDimension('A')->setWidth(58.43);
    $spreadsheet->getActiveSheet()->getColumnDimension('B')->setWidth(0);
    $spreadsheet->getActiveSheet()->getColumnDimension('C')->setWidth(17);
    $spreadsheet->getActiveSheet()->getColumnDimension('D')->setWidth(58.43);
    $spreadsheet->getActiveSheet()->getColumnDimension('E')->setWidth(7);

    $spreadsheet->setActiveSheetIndex(0)
      ->setCellValue('A' . $i, 'RATA-RATA');
    foreach ($rata as $key) {
      $spreadsheet->setActiveSheetIndex(0)
        ->setCellValue('E' . $i, $key->rata);
    }
    //border
    $border = [
      'borders' => [
        'allBorders' => [
          'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
          'color' => ['rgb' => '000000'],
        ],
      ],
    ];
    $spreadsheet->getActiveSheet()->getStyle('A1:E1')->applyFromArray($border);
    // $spreadsheet->getActiveSheet()->getStyle('A2:C2')->applyFromArray($border);
    $x = 2;
    $spreadsheet->getActiveSheet()->getStyle('A' . $x . ':E' . $i)->applyFromArray($border);
    //horizontal center
    $horizontalCenter = [
      'alignment' => [
        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
      ]
    ];
    $a = 1;
    $spreadsheet->getActiveSheet()->getStyle('A' . $a . ':E' . $i)->applyFromArray($horizontalCenter);
    foreach ($nama as $key) {
      $spreadsheet->getActiveSheet()->setTitle('' . $key->nama_lengkap . ' | ' . date('d-m-Y'));
    }

    // Set active sheet index to the first sheet, so Excel opens this as the first sheet
    $spreadsheet->setActiveSheetIndex(0);

    // Redirect output to a client’s web browser (Xlsx)
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    foreach ($nama as $key) {
      header('Content-Disposition: attachment;filename="kegiatan - ' . $key->nama_lengkap . '.xlsx"');
    }
    header('Cache-Control: max-age=0');
    // If you're serving to IE 9, then the following may be needed
    header('Cache-Control: max-age=1');

    // If you're serving to IE over SSL, then the following may be needed
    header('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
    header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT'); // always modified
    header('Cache-Control: cache, must-revalidate'); // HTTP/1.1
    header('Pragma: public'); // HTTP/1.0

    $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
    $writer->save('php://output');
    exit;
  }

  // per siswa
  public function list_siswa($id = null, $periode = null)
  {
    $data['pageTitle'] = 'Detail Kegiatan | Siswa';
    $data['siswa'] = $this->Model_kegiatan->siswajoin($id, $periode);
    if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
    $data['pageContent'] = $this->load->view('kegiatan/nilai_siswa.php', $data, TRUE);
    $this->load->view('template/layout', $data);
  }

  public function edit($id)
  {
    if ($this->input->post('update')) {

      // $this->form_validation->set_rules('kegiatan', 'Kegiatan', 'required');
      $this->form_validation->set_rules('tgl_kegiatan', 'Tgl Kegiatan', 'required');
      $this->form_validation->set_rules('uraian', 'Uraian', 'required');

      $this->form_validation->set_message('required', '%s tidak boleh kosong!');

      if ($this->form_validation->run() === TRUE) {

        $data = array(
          // 'kegiatan' => $this->input->post('kegiatan'),
          'tgl_kegiatan' => $this->input->post('tgl_kegiatan'),
          'uraian' => $this->input->post('uraian'),
          'nilai' => $this->input->post('nilai')
        );

        $id = $this->input->post('id');

        $query = $this->Model_kegiatan->update($id, $data);

        if ($query) {
          $message = array('status' => true, 'message' => 'Berhasil memperbarui data');
        } else {
          $message = array('status' => false, 'message' => 'Gagal memperbarui data');
        }

        $this->session->set_flashdata('message', $message);
        redirect('kegiatan/edit/' . $id, 'refresh');
      }
    }

    $program = $this->Model_kegiatan->get_where(array('id' => $id))->row();

    if (!$program) show_404();

    $data['pageTitle'] = 'View Kegiatan';
    $data['program'] = $program;
    // $data['tahunajaran'] = $this->model_tahunajaran->get()->result();
    if ($this->session->userdata('level') == 'siswa') redirect('auth/blocked');
    $data['pageContent'] = $this->load->view('kegiatan/kegiatanedit.php', $data, TRUE);

    $this->load->view('template/layout', $data);
  }

  public function delete($id)
  {
    $program = $this->Model_kegiatan->get_where(array('id' => $id))->row();

    if (!$program) show_404();

    $query = $this->Model_kegiatan->delete($id);

    if ($query) $message = array('status' => true, 'message' => 'Berhasil menghapus kegiatan');
    else $message = array('status' => true, 'message' => 'Gagal menghapus kegiatan');

    $this->session->set_flashdata('message', $message);

    redirect('kegiatan', 'refresh');
  }

  //Kegiatan | level = siswa / khusus siswa
  public function list_kegiatan()
  {
    $data['pageTitle'] = 'Kegiatan';
    $data['grafik'] = $this->M_grafik->get_data_id();
    $data['total'] = $this->M_grafik->rata_rata_siswa_s();
    $data['kegiatan'] = $this->Model_kegiatan->get()->result();
    //Hak akses untuk level siswa
    if ($this->session->userdata('level') != 'siswa') redirect('auth/blocked');
    $data['pageContent'] = $this->load->view('kegiatan/kegiatanlist.php', $data, TRUE);
    $this->load->view('template/layout', $data);
  }

  //Detail kegiatan siswa berdasarkan ID
  public function detail_kegiatan($id, $periode)
  {
    $data['pageTitle'] = 'Detail Kegiatan Siswa';
    //menampilkan nama lengkap berdasarkan id yang di klik
    $data['nama'] = $this->Model_kegiatan->join_nama($id);
    $data['tb_kegiatan'] = $this->Model_kegiatan->data_kegiatan()->result();
    $data['category'] = $this->Model_kegiatan->data_category()->result();
    $data['join_category_kegiatan'] = $this->Model_kegiatan->join2table(array('id_siswa' => $id))->result();
    // $data['siswa'] = $this->Model_kegiatan->siswajoin($id);
    //End nama lengkap
    //rata-rata
    $data['join'] = $this->Model_kegiatan->fetch_excel($id, $periode);
    $data['rata_rata'] = $this->Model_kegiatan->rata_rata_siswa($id);

    $data['detail'] = $this->Model_kegiatan->get_where(array('id_siswa' => $id))->result();
    if ($this->session->userdata('level') != 'administrator') redirect('auth/blocked');
    $data['pageContent'] = $this->load->view('kegiatan/list_kegiatan', $data, TRUE);
    $this->load->view('template/layout', $data);
  }

  //Detail kegiatan siswa berdasarkan ID
  public function detail_siswa($id = null)
  {
    $data['pageTitle'] = 'Detail Kegiatan Siswa';
    //menampilkan nama lengkap berdasarkan id yang di klik
    $data['nama'] = $this->Model_kegiatan->join_nama($id);
    // $data['siswa'] = $this->Model_kegiatan->siswajoin($id);
    //End nama lengkap
    //rata-rata
    // $data['join'] = $this->Model_kegiatan->fetch_excel($id);
    $data['rata_rata'] = $this->Model_kegiatan->rata_rata_siswa($id);
    $data['join_category_kegiatan'] = $this->Model_kegiatan->join2table(array('id_siswa' => $id))->result();

    $data['detail'] = $this->Model_kegiatan->get_where(array('id_siswa' => $id))->result();
    //Hak akses untuk level siswa
    // if ($this->session->userdata('level') == 'sekolah') redirect('auth/blocked');
    $data['pageContent'] = $this->load->view('kegiatan/list_kegiatan', $data, TRUE);
    $this->load->view('template/layout', $data);
  }
  public function detail_murid($id = null)
  {
    $data['pageTitle'] = 'Detail Kegiatan Siswa';
    //menampilkan nama lengkap berdasarkan id yang di klik
    $data['nama'] = $this->Model_kegiatan->join_nama($id);
    // $data['siswa'] = $this->Model_kegiatan->siswajoin($id);
    //End nama lengkap
    //rata-rata
    // $data['join'] = $this->Model_kegiatan->fetch_excel($id);
    $data['rata_rata'] = $this->Model_kegiatan->rata_rata_siswa($id);
    $data['join_category_kegiatan'] = $this->Model_kegiatan->join2tb(array('id_siswa' => $id))->result();

    $data['detail'] = $this->Model_kegiatan->get_where(array('id_siswa' => $id))->result();
    //Hak akses untuk level siswa
    // if ($this->session->userdata('level') == 'sekolah') redirect('auth/blocked');
    $data['pageContent'] = $this->load->view('kegiatan/list_kegiatan', $data, TRUE);
    $this->load->view('template/layout', $data);
  }

  public function list_list($id = null,$users = null)
  {
    $data['pageTitle'] = 'Detail Kegiatan Siswa';
    //menampilkan nama lengkap berdasarkan id yang di klik
    $data['nama'] = $this->Model_kegiatan->join_nama($id);
    $data['tb_kegiatan'] = $this->Model_kegiatan->data_kegiatan()->result();
    $data['category'] = $this->Model_kegiatan->data_category()->result();
    // $data['join_category_kegiatan'] = $this->Model_kegiatan->join2table(array('id_category' => $id))->result();
    // $data['join_category_kegiatan'] = $this->Model_category->detailgan($id, $users);
    // $data['siswa'] = $this->Model_kegiatan->siswajoin($id);
    //End nama lengkap
    //rata-rata
    // $data['join'] = $this->Model_kegiatan->fetch_excel($id);
    $data['rata_rata'] = $this->Model_kegiatan->rata_rata_siswa($id);

    $data['detail'] = $this->Model_kegiatan->get_where(array('id_siswa' => $id))->result();
    //Hak akses untuk level siswa
    // if ($this->session->userdata('level') != 'guru');
    // else if ($this->session->userdata('level') != 'sekolah') redirect('auth/blocked');
    $data['pageContent'] = $this->load->view('kegiatan/list_kegiatan', $data, TRUE);
    $this->load->view('template/layout', $data);
  }
}
