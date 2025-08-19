<?php
require 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;

class Customer extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if ($this->session->login['role'] != 'pimpinan' && $this->session->login['role'] != 'admin') redirect();
        $this->load->model('M_customer', 'm_customer');
        $this->data['aktif'] = 'customer';
    }

    public function index() {
        $this->data['title'] = 'Data Customer';
        $this->data['all_customer'] = $this->m_customer->lihat();
        $this->data['no'] = 1;

        $this->load->view('customer/lihat', $this->data);
    }

    public function tambah() {
        if ($this->session->login['role'] == 'petugas') {
            $this->session->set_flashdata('error', 'Tambah data hanya untuk admin!');
            redirect('dashboard');
        }

        $this->data['title'] = 'Tambah Customer';
        $this->load->view('customer/tambah', $this->data);
    }

    public function proses_tambah() {
        if ($this->session->login['role'] == 'petugas') {
            $this->session->set_flashdata('error', 'Tambah data hanya untuk admin!');
            redirect('dashboard');
        }

        $data = [
            'kode' => $this->input->post('kode'),
            'nama' => $this->input->post('nama'),
            'email' => $this->input->post('email'),
            'telepon' => $this->input->post('telepon'),
            'alamat' => $this->input->post('alamat'),
        ];

        if ($this->m_customer->tambah($data)) {
            $this->session->set_flashdata('success', 'Data Customer <strong>Berhasil</strong> Ditambahkan!');
            redirect('customer');
        } else {
            $this->session->set_flashdata('error', 'Data Customer <strong>Gagal</strong> Ditambahkan!');
            redirect('customer');
        }
    }


    public function ubah($kode) {
        if ($this->session->login['role'] == 'petugas') {
            $this->session->set_flashdata('error', 'Ubah data hanya untuk admin!');
            redirect('dashboard');
        }

        $this->data['title'] = 'Ubah Customer';
        $this->data['customer'] = $this->m_customer->lihat_id($kode);

        $this->load->view('customer/ubah', $this->data);
    }

    public function proses_ubah($kode) {
        if ($this->session->login['role'] == 'petugas') {
            $this->session->set_flashdata('error', 'Ubah data hanya untuk admin!');
            redirect('dashboard');
        }

        $data = [
            'kode' => $this->input->post('kode'),
            'nama' => $this->input->post('nama'),
            'email' => $this->input->post('email'),
            'telepon' => $this->input->post('telepon'),
            'alamat' => $this->input->post('alamat'),
        ];

        if ($this->m_customer->ubah($data, $kode)) {
            $this->session->set_flashdata('success', 'Data Customer <strong>Berhasil</strong> Diubah!');
            redirect('customer');
        } else {
            $this->session->set_flashdata('error', 'Data Customer <strong>Gagal</strong> Diubah!');
            redirect('customer');
        }
    }

    public function hapus($kode) {
        if ($this->session->login['role'] == 'petugas') {
            $this->session->set_flashdata('error', 'Hapus data hanya untuk admin!');
            redirect('dashboard');
        }

        if ($this->m_customer->hapus($kode)) {
            $this->session->set_flashdata('success', 'Data Customer <strong>Berhasil</strong> Dihapus!');
            redirect('customer');
        } else {
            $this->session->set_flashdata('error', 'Data Customer <strong>Gagal</strong> Dihapus!');
            redirect('customer');
        }
    }

    // FUNGSI TAMBAHAN UNTUK LANGKAH 1
    public function get_alamat_customer() {
        // Ambil nama customer dari request
        $nama_customer = $this->input->post('nama_customer');

        // Panggil model untuk mengambil data alamat customer
        $data = $this->m_customer->get_alamat_by_nama($nama_customer);

        // Kirim data dalam format JSON
        echo json_encode($data);
    }

    public function export() {
        // Instansiasi Dompdf
        $dompdf = new Dompdf();

        // Ambil data customer untuk laporan
        $this->data['all_customer'] = $this->m_customer->lihat();
        $this->data['title'] = 'Laporan Data Customer';
        $this->data['no'] = 1;

        // Muat tampilan report.php
        $html = $this->load->view('customer/report', $this->data, true); // TRUE untuk mengembalikan output sebagai string

        // Set ukuran kertas dan orientasi
        $dompdf->setPaper('A4', 'potrait'); // Mengatur kertas ke A4 dan orientasi landscape

        // Muat HTML ke Dompdf
        $dompdf->loadHtml($html);

        // Render HTML sebagai PDF
        $dompdf->render();

        // Output PDF ke browser
        $dompdf->stream('Laporan Data Customer Tanggal ' . date('d F Y'), array("Attachment" => false)); // "Attachment" => false untuk membuka di browser
    }
}
