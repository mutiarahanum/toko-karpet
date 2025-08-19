<?php
// Contoh menggunakan Composer autoload
require_once 'third_party/application/libraries/dompdf/autoload.inc.php';
use Dompdf\Dompdf;
use Dompdf\Options;



class Penerimaan extends CI_Controller {
    public function __construct() {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->data['aktif'] = 'penerimaan';
        $this->load->model('M_barang', 'm_barang');
        $this->load->model('M_supplier', 'm_supplier');
        $this->load->model('M_penerimaan', 'm_penerimaan');
        $this->load->model('M_detail_terima', 'm_detail_terima');
    }

    public function index() {
        $this->data['title'] = 'Transaksi Penerimaan';
        $this->data['all_penerimaan'] = $this->m_penerimaan->lihat(); // Mengambil semua penerimaan
        $this->data['no'] = 1;

        // Menghitung total untuk setiap penerimaan
        foreach ($this->data['all_penerimaan'] as $penerimaan) {
            $penerimaan->total = $this->m_penerimaan->hitung_total_penerimaan($penerimaan->no_terima); // Menghitung total berdasarkan no_terima
        }

        $this->load->view('penerimaan/lihat', $this->data); // Memuat tampilan
    }

    public function tambah() {
        $this->data['title'] = 'Tambah Transaksi';
        $this->data['all_barang'] = $this->m_barang->lihat_stok();
        $this->data['all_supplier'] = $this->m_supplier->lihat_spl();

        $this->load->view('penerimaan/tambah', $this->data);
    }

    public function proses_tambah() {
        $jumlah_barang_diterima = count($this->input->post('nama_barang_hidden'));

        $data_terima = [
            'no_terima' => $this->input->post('no_terima'),
            'tgl_terima' => $this->input->post('tgl_terima'),
            'nama_supplier' => $this->input->post('nama_supplier'),
            'nama_petugas' => $this->input->post('nama_petugas'),
            'total' => $this->input->post('total_hidden'),
        ];

        $data_detail_terima = [];

        for ($i = 0; $i < $jumlah_barang_diterima; $i++) {
            $data_detail_terima[] = [
                'no_terima' => $this->input->post('no_terima'),
                'nama_barang' => $this->input->post('nama_barang_hidden')[$i],
                'harga_beli' => $this->input->post('harga_beli_hidden')[$i],
                'jumlah' => $this->input->post('jumlah_hidden')[$i],
                'sub_total' => $this->input->post('sub_total_hidden')[$i],
            ];
        }

        if ($this->m_penerimaan->tambah($data_terima) && $this->m_detail_terima->saveItems($data_detail_terima)) {
            // Update stok barang
            foreach ($data_detail_terima as $detail) {
                $this->m_barang->plus_stok($detail['jumlah'], $detail['nama_barang']);
            }
            $this->session->set_flashdata('success', 'Invoice <strong>Penerimaan</strong> Berhasil Dibuat!');
            redirect('penerimaan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menyimpan data penerimaan!');
            redirect('penerimaan/tambah');
        }
    }

    public function detail($no_terima) {
        $this->data['title'] = 'Detail Penerimaan';
        $this->data['penerimaan'] = $this->m_penerimaan->lihat_no_terima($no_terima);
        $this->data['all_detail_terima'] = $this->m_detail_terima->lihat_no_terima($no_terima);
        $this->data['total'] = $this->m_penerimaan->hitung_total_penerimaan($no_terima); // Menghitung total berdasarkan no_ terima

        $this->data['no'] = 1; // Inisialisasi nomor urut

        // Memuat tampilan dengan data yang telah disiapkan
        $this->load->view('penerimaan/detail', $this->data);
    }

    public function hapus($no_terima) {
        if ($this->m_penerimaan->hapus($no_terima) && $this->m_detail_terima->hapus($no_terima)) {
            $this->session->set_flashdata('success', 'Invoice Penerimaan <strong>Berhasil</strong> Dihapus!');
            redirect('penerimaan');
        } else {
            $this->session->set_flashdata('error', 'Invoice Penerimaan <strong>Gagal</strong> Dihapus!');
            redirect('penerimaan');
        }
    }

    public function get_all_barang() {
        $data = $this->m_barang->lihat_nama_barang($_POST['nama_barang']);
        echo json_encode($data);
    }

    public function keranjang_barang() {
        $this->load->view('penerimaan/keranjang');
    }

    public function export() {
        $dompdf = new Dompdf();
        $this->data['all_penerimaan'] = $this->m_penerimaan->lihat();
        $this->data['title'] = 'Laporan Data Penerimaan';
        $this->data['no'] = 1;

        $dompdf->setPaper('A4', 'potrait');
        $html = $this->load->view('penerimaan/report', $this->data, true);
        $dompdf->load_html($html);
        $dompdf->render();
        $dompdf->stream('Laporan Data Penerimaan Tanggal ' . date('d F Y'), array("Attachment" => false));
    }

    public function export_detail($no_terima) {
        $dompdf = new Dompdf();
        $this->data['penerimaan'] = $this->m_penerimaan->lihat_no_terima($no_terima);
        $this->data['all_detail_terima'] = $this->m_detail_terima->lihat_no_terima($no_terima);
        $this->data['title'] = 'Laporan Detail Penerimaan';
        $this->data['no'] = 1;

        $dompdf->setPaper('A4', 'potrait');
        $html = $this->load->view('penerimaan/detail_report', $this->data, true);
        $dompdf->load_html($html);
        $dompdf->render();
        $dompdf->stream('Laporan Detail Penerimaan Tanggal ' . date('d F Y'), array("Attachment" => false));
    }
}