<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_laporanterima extends CI_Model {

    // Mendapatkan data penerimaan berdasarkan tanggal
    public function get_penerimaan($tanggal_mulai, $tanggal_selesai) {
        // Validasi format tanggal jika diperlukan
        $tanggal_mulai = date('Y-m-d', strtotime($tanggal_mulai)); // Ubah format tanggal
        $tanggal_selesai = date('Y-m-d', strtotime($tanggal_selesai)); // Ubah format tanggal

        // Query untuk mengambil data penerimaan berdasarkan tanggal
        $this->db->select('p.no_terima, p.tgl_terima, p.nama_supplier');
        $this->db->from('penerimaan p');
        $this->db->where('p.tgl_terima >=', $tanggal_mulai); // Tanggal mulai
        $this->db->where('p.tgl_terima <=', $tanggal_selesai); // Tanggal selesai
        $query = $this->db->get();

        // Mengembalikan data penerimaan dalam bentuk array
        return $query->result(); 
    }

    // Mendapatkan detail penerimaan berdasarkan no_terima
    public function get_detail_terima($no_terima) {
        // Query untuk mengambil detail penerimaan berdasarkan no_terima
        $this->db->select('dt.nama_barang, dt.jumlah, dt.harga_beli, (dt.jumlah * dt.harga_beli) AS sub_total');
        $this->db->from('detail_terima dt');
        $this->db->where('dt.no_terima', $no_terima);
        $query = $this->db->get();

        // Mengembalikan detail penerimaan dalam bentuk array
        return $query->result();
    }

    public function get_penerimaan_by_date($tanggal_mulai, $tanggal_selesai) {
        try {
            // Validasi input tanggal
            if (empty($tanggal_mulai) || empty($tanggal_selesai) || !strtotime($tanggal_mulai) || !strtotime($tanggal_selesai)) {
                return []; // Jika tanggal tidak valid, kembalikan array kosong
            }

            // Query untuk mengambil data pengeluaran dengan rentang tanggal
            $this->db->select('
                penerimaan.no_terima, 
                penerimaan.tgl_terima, 
                penerimaan.nama_supplier
            ');
            $this->db->from('penerimaan'); // Tabel pengeluaran
            $this->db->where('penerimaan.tgl_terima >=', $tanggal_mulai);
            $this->db->where('penerimaan.tgl_terima <=', $tanggal_selesai);
            $this->db->order_by('penerimaan.tgl_terima', 'ASC'); // Urutkan berdasarkan tanggal keluar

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
    
}
