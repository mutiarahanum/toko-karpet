<?php

class M_pendistribusian extends CI_Model {
    protected $_table = 'pendistribusian';
    protected $_table_detail = 'detail_pendistribusian';

    // Mengambil semua data pendistribusian
    public function lihat() {
        return $this->db->get($this->_table)->result();
    }
    public function jumlah() {
        return $this->db->count_all($this->_table); // Menghitung total data di tabel
    }
    
    // Mengambil data pendistribusian berdasarkan no_keluar
    public function lihat_no_keluar($no_keluar) {
        $query = $this->db->get_where($this->_table, ['no_keluar' => $no_keluar]);
        return $query->row(); // Mengembalikan satu baris data
    }

    // Mengambil detail pendistribusian berdasarkan no_keluar
    public function lihat_detail_no_keluar($no_keluar) {
        $query = $this->db->get_where($this->_table_detail, ['no_keluar' => $no_keluar]);
        return $query->result(); // Mengembalikan semua detail untuk no_keluar tertentu
    }

    // Menambahkan data pendistribusian
    public function tambah($data_pendistribusian) {
        $insert = $this->db->insert($this->_table, $data_pendistribusian);
        return $insert ? $this->db->insert_id() : false; // Mengembalikan ID yang baru ditambahkan atau false
    }

    // Menambahkan detail pendistribusian
    public function tambah_detail($data_detail_pendistribusian) {
        return $this->db->insert($this->_table_detail, $data_detail_pendistribusian);
    }

    // Menghapus data pendistribusian dan detailnya
    public function hapus($no_keluar) {
        $this->db->trans_start(); // Mulai transaksi

        // Hapus data detail pendistribusian
        $this->db->delete($this->_table_detail, ['no_keluar' => $no_keluar]);

        // Hapus data pendistribusian utama
        $this->db->delete($this->_table, ['no_keluar' => $no_keluar]);

        $this->db->trans_complete(); // Selesaikan transaksi

        return $this->db->trans_status(); // Mengembalikan status transaksi
    }

    // Menghitung total pendistribusian berdasarkan no_keluar
    public function hitung_total_pendistribusian($no_keluar) {
        $this->db->select_sum('sub_total'); // Menghitung total sub_total
        $this->db->where('no_keluar', $no_keluar);
        $query = $this->db->get($this->_table_detail);
        return $query->row()->sub_total ?? 0; // Mengembalikan total atau 0 jika tidak ada hasil
    }
}
