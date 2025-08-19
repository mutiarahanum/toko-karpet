<?php

class Dashboard extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if ($this->session->login['role'] != 'admin' && $this->session->login['role'] != 'pimpinan') redirect();

        $this->data['aktif'] = 'dashboard';
        $this->load->model('M_barang', 'm_barang');
        $this->load->model('M_customer', 'm_customer');
        $this->load->model('M_supplier', 'm_supplier');
        $this->load->model('M_pengeluaran', 'm_pengeluaran');
        $this->load->model('M_penerimaan', 'm_penerimaan');
        $this->load->model('M_pengguna', 'm_pengguna');
    }

    public function index() {
        $this->data['title'] = 'Halaman Dashboard';
        $this->data['jumlah_barang'] = $this->m_barang->jumlah();
        $this->data['jumlah_customer'] = $this->m_customer->jumlah();
        $this->data['jumlah_supplier'] = $this->m_supplier->jumlah();
        $this->data['jumlah_pengeluaran'] = $this->m_pengeluaran->jumlah();
        $this->data['jumlah_penerimaan'] = $this->m_penerimaan->jumlah();
        $this->data['jumlah_pengguna'] = $this->m_pengguna->jumlah();

        // Ambil data pendistribusian barang
        $distribution_data = $this->m_pengeluaran->get_distribution_data();

        // Pastikan data tersedia sebelum diproses
        $this->data['labels'] = !empty($distribution_data) ? array_column($distribution_data, 'tgl_keluar') : [];
        $this->data['data'] = !empty($distribution_data) ? array_column($distribution_data, 'total_barang') : [];

        // Load view dengan data yang benar
        $this->load->view('dashboard', $this->data);
    }
}
