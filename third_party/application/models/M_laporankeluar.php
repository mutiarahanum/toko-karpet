<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_laporankeluar extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Mendapatkan data pengeluaran berdasarkan rentang tanggal
     *
     * @param string $tanggal_mulai Tanggal mulai (format YYYY-MM-DD)
     * @param string $tanggal_selesai Tanggal selesai (format YYYY-MM-DD)
     * @return array Daftar data pengeluaran
     */
    public function get_pengeluaran_by_date($tanggal_mulai, $tanggal_selesai) {
        try {
            // Validasi input tanggal
            if (empty($tanggal_mulai) || empty($tanggal_selesai) || !strtotime($tanggal_mulai) || !strtotime($tanggal_selesai)) {
                return []; // Jika tanggal tidak valid, kembalikan array kosong
            }

            // Query untuk mengambil data pengeluaran dengan rentang tanggal
            $this->db->select('
                pengeluaran.no_keluar, 
                pengeluaran.tgl_keluar, 
                pengeluaran.nama_customer
            ');
            $this->db->from('pengeluaran'); // Tabel pengeluaran
            $this->db->where('pengeluaran.tgl_keluar >=', $tanggal_mulai);
            $this->db->where('pengeluaran.tgl_keluar <=', $tanggal_selesai);
            $this->db->order_by('pengeluaran.tgl_keluar', 'ASC'); // Urutkan berdasarkan tanggal keluar

            // Eksekusi query dan ambil hasilnya
            $query = $this->db->get();

            // Kembalikan data jika ada hasil, atau array kosong jika tidak ada data
            return $query->num_rows() > 0 ? $query->result() : [];
        } catch (Exception $e) {
            // Log error dan kembalikan array kosong jika query gagal
            log_message('error', $e->getMessage());
            return [];
        }
    }

    /**
     * Mendapatkan detail pengeluaran berdasarkan nomor keluar
     *
     * @param string $no_keluar Nomor keluar
     * @return array Daftar detail pengeluaran
     */
    public function get_detail_keluar($no_keluar) {
        try {
            // Validasi parameter nomor keluar
            if (empty($no_keluar)) {
                return []; // Jika $no_keluar kosong, kembalikan array kosong
            }

            // Query untuk mengambil detail pengeluaran
            $this->db->select('nama_barang, jumlah, harga_jual, sub_total');
            $this->db->from('detail_keluar');
            $this->db->where('no_keluar', $no_keluar);

            // Eksekusi query dan ambil hasilnya
            $query = $this->db->get();

            // Kembalikan data jika ada hasil, atau array kosong jika tidak ada data
            return $query->num_rows() > 0 ? $query->result() : [];
        } catch (Exception $e) {
            // Log error dan kembalikan array kosong jika query gagal
            log_message('error', $e->getMessage());
            return [];
        }
    }
}
