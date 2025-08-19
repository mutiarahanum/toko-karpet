<?php
require_once APPPATH . 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;

class Laporankeluar extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_laporankeluar');
    }

    // Menampilkan halaman laporan keluar
    public function index() {
        $data['aktif'] = 'laporan_pengeluaran';

        // Ambil no_keluar dari URL
        $no_keluar = $this->input->get('no_keluar');

        if (!empty($no_keluar)) {
            $data['detail_keluar'] = $this->M_laporankeluar->get_detail_keluar($no_keluar);
            if (empty($data['detail_keluar'])) {
                $data['message'] = 'Data tidak ditemukan.';
            }
        } else {
            $data['detail_keluar'] = [];
            $data['message'] = 'Parameter no_keluar tidak ditemukan.';
        }

        $this->load->view('laporan/pendistribusian', $data);
    }
    
    // Menangani pencarian data berdasarkan tanggal
    public function cari() {
        $tanggal_mulai = $this->input->post('tanggal_mulai');
        $tanggal_selesai = $this->input->post('tanggal_selesai');

        if (!empty($tanggal_mulai) && !empty($tanggal_selesai)) {
            // Validasi tanggal
            if (strtotime($tanggal_mulai) > strtotime($tanggal_selesai)) {
                $this->session->set_flashdata('error', 'Tanggal mulai tidak boleh lebih besar dari tanggal selesai.');
                redirect('laporankeluar');
                return;
            }

            // Simpan tanggal ke SESSION
            $this->session->set_userdata('tanggal_mulai', $tanggal_mulai);
            $this->session->set_userdata('tanggal_selesai', $tanggal_selesai);

            // Ambil data pengeluaran berdasarkan rentang tanggal
            $data['pengeluaran'] = $this->M_laporankeluar->get_pengeluaran_by_date($tanggal_mulai, $tanggal_selesai);
        } else {
            $data['pengeluaran'] = [];
            $this->session->set_flashdata('error', 'Harap masukkan tanggal mulai dan tanggal selesai yang valid.');
            redirect('laporankeluar');
            return;
        }

        $data['aktif'] = 'laporan_pengeluaran';
        $data['tanggal_mulai'] = $tanggal_mulai;
        $data['tanggal_selesai'] = $tanggal_selesai;

        $this->load->view('laporan/pendistribusian', $data);
        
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
            redirect('laporankeluar');
            return;
        }

        if (strtotime($tanggal_mulai) > strtotime($tanggal_selesai)) {
            $this->session->set_flashdata('error', 'Tanggal mulai tidak boleh lebih besar dari tanggal selesai.');
            redirect('laporankeluar');
            return;
        }

        // Ambil data pengeluaran berdasarkan tanggal
        $pengeluaran = $this->M_laporankeluar->get_pengeluaran_by_date($tanggal_mulai, $tanggal_selesai);

        if (empty($pengeluaran)) {
            $this->session->set_flashdata('error', 'Tidak ada data untuk diekspor dalam rentang tanggal yang dipilih.');
            redirect('laporankeluar');
            return;
        }

        $data = [
            'pengeluaran' => $pengeluaran,
            'tanggal_mulai' => $tanggal_mulai,
            'tanggal_selesai' => $tanggal_selesai,
        ];

        // Render HTML untuk PDF
        $html = $this->load->view('laporan/reportkeluar', $data, TRUE);

        // Inisialisasi Dompdf
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'potrait');
        $dompdf->render();

        $filename = "Laporan_Pendistribusian_" . date('Ymd') . ".pdf";
        
        // Ubah parameter "Attachment" menjadi 0 agar PDF ditampilkan di browser
        $dompdf->stream($filename, ["Attachment" => 0]);
        // Redirect kembali ke halaman laporan pendistribusian dengan parameter tanggal
        redirect('laporankeluar/cari?tanggal_mulai=' . $tanggal_mulai . '&tanggal_selesai=' . $tanggal_selesai);
 
    }
}
