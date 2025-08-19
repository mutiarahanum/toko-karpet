<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Barang_model'); // Memuat model
        $this->load->library('dompdf_gen'); // Memuat library DOMPDF
    }

    public function barang() {
        // Ambil data barang dari model
        $data['barang'] = $this->Barang_model->get_all_barang();
        
        // Definisikan variabel aktif
        $data['aktif'] = 'laporan'; // Atur sesuai dengan menu yang ingin Anda aktifkan

        // Load view untuk laporan
        $this->load->view('laporan/barang', $data);
    }

    public function cari() {
        // Ambil data dari form
        $tanggal_mulai = $this->input->post('tanggal_mulai');
        $tanggal_selesai = $this->input->post('tanggal_selesai');
    
        // Ambil data barang berdasarkan rentang tanggal
        $data['barang'] = $this->Barang_model->get_barang_by_date_range($tanggal_mulai, $tanggal_selesai);
    
        // Definisikan variabel aktif
        $data['aktif'] = 'laporan'; // Atur sesuai dengan menu yang ingin Anda aktifkan
    
        // Load view dengan hasil pencarian
        $this->load->view('laporan/barang', $data);
    }

    public function export_pdf() {
        // Ambil data barang dari model
        $data['barang'] = $this->Barang_model->get_all_barang(); // Atau ambil berdasarkan rentang tanggal jika diperlukan
    
        // Load view untuk PDF
        $html = $this->load->view('laporan/pdf_view', $data, true);
    
        // Set options for DOMPDF
        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', 'landscape');
        $this->dompdf->render();
    
        // Output the generated PDF to Browser
        $this->dompdf->stream("laporan_barang.pdf", array("Attachment" => false));
    }
}