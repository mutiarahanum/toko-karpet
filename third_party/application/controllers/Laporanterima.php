<?php
require_once APPPATH . 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporanterima extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_laporanterima');
        $this->load->library('dompdf_gen'); // Pastikan library dompdf sudah ada
    }

    // Halaman utama laporan penerimaan
    public function index() {
        $data['aktif'] = 'laporan_penerimaan'; // Menandai menu aktif

        // Ambil parameter `no_terima` dari URL
        $no_terima = $this->input->get('no_terima');

        if (!empty($no_terima)) {
            // Ambil detail penerimaan berdasarkan no_terima
            $data['detail_terima'] = $this->M_laporanterima->get_detail_terima($no_terima);

            // Jika data tidak ditemukan, tambahkan pesan
            if (empty($data['detail_terima'])) {
                $data['message'] = 'Data tidak ditemukan untuk nomor penerimaan yang diberikan.';
            }
        } else {
            $data['detail_terima'] = []; // Jika no_terima tidak ada
            $data['message'] = 'Parameter nomor penerimaan (no_terima) tidak ditemukan.';
        }

        // Tampilkan halaman laporan penerimaan
        $this->load->view('laporan/penerimaan', $data);
    }

    // Fungsi untuk mencari data berdasarkan rentang tanggal
    public function cari() {
        // Ambil tanggal dari input POST
        $tanggal_mulai = $this->input->post('tanggal_mulai');
        $tanggal_selesai = $this->input->post('tanggal_selesai');

        // Validasi input tanggal
        if (empty($tanggal_mulai) || empty($tanggal_selesai)) {
            $this->session->set_flashdata('error', 'Harap mengisi kedua tanggal.');
            redirect('laporanterima');
        }

        if (strtotime($tanggal_mulai) > strtotime($tanggal_selesai)) {
            $this->session->set_flashdata('error', 'Tanggal mulai tidak boleh lebih besar dari tanggal selesai.');
            redirect('laporanterima');
        }

        // Ambil data penerimaan berdasarkan rentang tanggal
        $data['penerimaan'] = $this->M_laporanterima->get_penerimaan($tanggal_mulai, $tanggal_selesai);
        $data['tanggal_mulai'] = $tanggal_mulai;
        $data['tanggal_selesai'] = $tanggal_selesai;
        $data['aktif'] = 'laporan_penerimaan'; // Menandai menu aktif

        // Jika data kosong, tambahkan pesan
        if (empty($data['penerimaan'])) {
            $data['message'] = 'Tidak ada data penerimaan ditemukan dalam rentang tanggal yang dipilih.';
        }

        // Tampilkan halaman laporan penerimaan
        $this->load->view('laporan/penerimaan', $data);
    }

    // Export laporan ke PDF
    public function export() {
        $tanggal_mulai = $this->input->get('tanggal_mulai');
        $tanggal_selesai = $this->input->get('tanggal_selesai');

        // Jika tanggal tidak ditemukan, coba ambil dari session
        if (empty($tanggal_mulai)) {
            $tanggal_mulai = $this->session->userdata('tanggal_mulai');
        }
        if (empty($tanggal_selesai)) {
            $tanggal_selesai = $this->session->userdata('tanggal_selesai');
        }

        // Validasi tanggal
        if (empty($tanggal_mulai) || empty($tanggal_selesai)) {
            $this->session->set_flashdata('error', 'Harap mengisi kedua tanggal untuk melakukan ekspor.');
            redirect('laporanterima');
            return;
        }

        if (strtotime($tanggal_mulai) > strtotime($tanggal_selesai)) {
            $this->session->set_flashdata('error', 'Tanggal mulai tidak boleh lebih besar dari tanggal selesai.');
            redirect('laporanterima');
            return;
        }

        // Ambil data penerimaan berdasarkan tanggal
        $penerimaan = $this->M_laporanterima->get_penerimaan_by_date($tanggal_mulai, $tanggal_selesai);

        if (empty($penerimaan)) {
            $this->session->set_flashdata('error', 'Tidak ada data untuk diekspor dalam rentang tanggal yang dipilih.');
            redirect('laporanterima');
            return;
        }

        $data = [
            'penerimaan' => $penerimaan,
            'tanggal_mulai' => $tanggal_mulai,
            'tanggal_selesai' => $tanggal_selesai,
        ];

        // Render HTML untuk PDF
        $html = $this->load->view('laporan/reportterima', $data, TRUE);

        // Inisialisasi Dompdf
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $filename = "Laporan_Penerimaan_" . date('Ymd') . ".pdf";
        
        // Ubah parameter "Attachment" menjadi 0 agar PDF ditampilkan di browser
        $dompdf->stream($filename, ["Attachment" => 0]);

        // Setelah ekspor selesai, arahkan kembali ke halaman laporan penerimaan (cari)
        redirect('laporanterima/cari?tanggal_mulai=' . $tanggal_mulai . '&tanggal_selesai=' . $tanggal_selesai);
    }
}
