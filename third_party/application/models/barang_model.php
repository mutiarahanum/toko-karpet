<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Metode untuk mengambil semua data barang
    public function get_all_barang() {
        $query = $this->db->get('barang'); // Ganti 'barang' dengan nama tabel yang sesuai
        return $query->result(); // Mengembalikan hasil sebagai array objek
    }

    // Metode untuk mengambil data barang berdasarkan rentang tanggal
    public function get_barang_by_date_range($tanggal_mulai, $tanggal_selesai) {
        // Mengonversi format tanggal dari YYYY-MM-DD ke YYYY-DD-MM
        $tanggal_mulai = date('Y-d-m', strtotime($tanggal_mulai));
        $tanggal_selesai = date('Y-d-m', strtotime($tanggal_selesai));
    
        // Gunakan kolom 'tanggal' untuk pencarian
        $this->db->where('tanggal >=', $tanggal_mulai);
        $this->db->where('tanggal <=', $tanggal_selesai);
        $query = $this->db->get('barang'); // Pastikan 'barang' adalah nama tabel yang benar
        return $query->result();
    }
}