<?php

use Dompdf\Dompdf;

class Pimpinan extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if ($this->session->login['role'] != 'admin') redirect(); // Hanya admin yang bisa mengakses
        $this->data['aktif'] = 'pimpinan'; // Menandai menu aktif
        $this->load->model('M_pimpinan', 'm_pimpinan'); // Memuat model Pimpinan
    }

    public function index() {
        $this->data['title'] = 'Data Pimpinan';
        $this->data['all_pimpinan'] = $this->m_pimpinan->lihat(); // Mengambil semua data pimpinan
        $this->data['no'] = 1;

        $this->load->view('pimpinan/lihat', $this->data); // Memuat view untuk melihat data pimpinan
    }

    public function tambah() {
        $this->data['title'] = 'Tambah Pimpinan';
        $this->load->view('pimpinan/tambah', $this->data); // Memuat view untuk menambah pimpinan
    }

    public function proses_tambah() {
        $data = [
            'kode' => $this->input->post('kode'),
            'nama' => $this->input->post('nama'),
            'username' => $this->input->post('username'),
            'password' => $this->input->post('password'), // Simpan password langsung tanpa hashing
        ];
    
        if ($this->m_pimpinan->tambah($data)) {
            $this->session->set_flashdata('success', 'Data Pimpinan <strong>Berhasil</strong> Ditambahkan!');
            redirect('pimpinan');
        } else {
            $this->session->set_flashdata('error', 'Data Pimpinan <strong>Gagal</strong> Ditambahkan!');
            redirect('pimpinan/tambah');
        }
    
    }

    public function ubah($id) {
        $this->data['title'] = 'Ubah Pimpinan';
        $this->data['pimpinan'] = $this->m_pimpinan->lihat_id($id); // Mengambil data pimpinan berdasarkan ID

        $this->load->view('pimpinan/ubah', $this->data); // Memuat view untuk mengubah data pimpinan
    }

    public function proses_ubah($id) {
        $data = [
            'kode' => $this->input->post('kode'),
            'nama' => $this->input->post('nama'),
            'username' => $this->input->post('username'),
            'password' => $this->input->post('password'), // Simpan password langsung tanpa hashing
        ];
    
        if ($this->m_pimpinan->ubah($data, $id)) {
            $this->session->set_flashdata('success', 'Data Pimpinan <strong>Berhasil</strong> Diubah!');
            redirect('pimpinan');
        } else {
            $this->session->set_flashdata('error', 'Data Pimpinan <strong>Gagal</strong> Diubah!');
            redirect('pimpinan/ubah/' . $id);
        }
    }

    public function hapus($id) {
        if ($this->m_pimpinan->hapus($id)) {
            $this->session->set_flashdata('success', 'Data Pimpinan <strong>Berhasil</strong> Dihapus!');
            redirect('pimpinan');
        } else {
            $this->session->set_flashdata('error', 'Data Pimpinan <strong>Gagal</strong> Dihapus!');
            redirect('pimpinan');
        }
    }

    public function export() {
        $dompdf = new Dompdf();
        $this->data['all_pimpinan'] = $this->m_pimpinan->lihat(); // Mengambil semua data pimpinan
        $this->data['title'] = 'Laporan Data Pimpinan';
        $this->data['no'] = 1;

        $dompdf->setPaper('A4', 'Landscape');
        $html = $this->load->view('pimpinan/report', $this->data, true);
        $dompdf->load_html($html);
        $dompdf->render();
        $dompdf->stream('Laporan Data Pimpinan Tanggal ' . date('d F Y'), array("Attachment" => false ));
    }
}