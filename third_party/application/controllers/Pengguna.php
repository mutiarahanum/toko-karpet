<?php

use Dompdf\Dompdf;

class Pengguna extends CI_Controller {
    public function __construct() {
        parent::__construct();
        // Memastikan hanya 'petugas' dan 'admin' yang dapat mengakses controller ini
        if ($this->session->login['role'] != 'petugas' && $this->session->login['role'] != 'admin') {
            redirect('dashboard'); // Alihkan ke dashboard jika tidak memiliki akses
        }
        $this->data['aktif'] = 'pengguna';
        $this->load->model('M_pengguna', 'm_pengguna');
    }

    public function index() {
        // Hanya admin yang dapat mengakses halaman ini
        if ($this->session->login['role'] == 'petugas') {
            $this->session->set_flashdata('error', 'Manajemen Pengguna hanya untuk admin!');
            redirect('dashboard');
        }

        $this->data['title'] = 'Data Pengguna';
        $this->data['all_pengguna'] = $this->m_pengguna->lihat();
        $this->data['no'] = 1;

        $this->load->view('pengguna/lihat', $this->data);
    }


	public function indext() {
        // Hanya admin yang dapat mengakses halaman ini
        if ($this->session->login['role'] == 'pimpinan') {
            $this->session->set_flashdata('error', 'Manajemen Pengguna hanya untuk admin!');
            redirect('dashboard');
        }

        $this->data['title'] = 'Data Pengguna';
        $this->data['all_impinan'] = $this->m_pimpinan->lihat();
        $this->data['no'] = 1;

        $this->load->view('pimpinan/lihat', $this->data);
    }



    public function tambah() {
        // Hanya admin yang dapat menambah data
        if ($this->session->login['role'] == 'petugas') {
            $this->session->set_flashdata('error', 'Tambah data hanya untuk admin!');
            redirect('dashboard');
        }

        $this->data['title'] = 'Tambah Pengguna';
        $this->load->view('pengguna/tambah', $this->data);
    }

    public function proses_tambah() {
        // Hanya admin yang dapat menambah data
        if ($this->session->login['role'] == 'petugas') {
            $this->session->set_flashdata('error', 'Tambah data hanya untuk admin!');
            redirect('dashboard');
        }

        $data = [
            'kode' => $this->input->post('kode'),
            'nama' => $this->input->post('nama'),
            'username' => $this->input->post('username'),
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT), // Hash password
        ];

        if ($this->m_pengguna->tambah($data)) {
            $this->session->set_flashdata('success', 'Data Pengguna <strong>Berhasil</strong> Ditambahkan!');
            redirect('pengguna');
        } else {
            $this->session->set_flashdata('error', 'Data Pengguna <strong>Gagal</strong> Ditambahkan!');
            redirect('pengguna');
        }
    }

    public function ubah($id) {
        // Hanya admin yang dapat mengubah data
        if ($this->session->login['role'] == 'petugas') {
            $this->session->set_flashdata('error', 'Ubah data hanya untuk admin!');
            redirect('dashboard');
        }

        $this->data['title'] = 'Ubah Pengguna';
        $this->data['pengguna'] = $this->m_pengguna->lihat_id($id);

        $this->load->view('pengguna/ubah', $this->data);
    }

    public function proses_ubah($id) {
        // Hanya admin yang dapat mengubah data
        if ($this->session->login['role'] == 'petugas') {
            $this->session->set_flashdata('error', 'Ubah data hanya untuk admin!');
            redirect('dashboard');
        }

        $data = [
            'kode' => $this->input->post('kode'),
            'nama' => $this->input->post('nama'),
            'username' => $this->input->post('username'),
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT), // Hash password
        ];

        if ($this->m_pengguna->ubah($data, $id)) {
            $this->session->set_flashdata('success', 'Data Pengguna <strong>Berhasil</strong> Diubah!');
            redirect('pengguna');
        } else {
            $this->session->set_flashdata('error', 'Data Pengguna <strong>Gagal</strong> Diubah!');
            redirect('pengguna');
        }
    }

    public function hapus($id) {
        // Hanya admin yang dapat menghapus data
        if ($this->session->login['role'] == 'petugas') {
            $this->session->set_flashdata('error', 'Hapus data hanya untuk admin!');
            redirect('dashboard');
        }

        if ($this->m_pengguna->hapus($id)) {
            $this->session->set_flashdata('success', 'Data Pengguna <strong>Berhasil</strong> Dihapus!');
            redirect('pengguna');
        } else {
            $this->session->set_flashdata('error', 'Data Pengguna <strong>Gagal</strong> Dihapus!');
            redirect('pengguna');
        }
    }

    public function export() {
        $dompdf = new Dompdf();
        $this->data['all_pengguna'] = $this->m_pengguna->lihat();
        $this->data['title'] = 'Laporan Data Pengguna';
        $this->data['no'] = 1;

        $dompdf->setPaper('A4', 'Landscape');
        $html = $this->load->view('pengguna/report', $this->data, true);
        $dompdf->load_html($html);
        $dompdf->render();
        $dompdf->stream('Laporan Data Pengguna Tanggal ' . date('d F Y'), array("Attachment" => false));
    }
}