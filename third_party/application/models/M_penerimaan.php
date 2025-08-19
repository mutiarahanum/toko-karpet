<?php

class M_penerimaan extends CI_Model {
    protected $_table = 'penerimaan';
    protected $_detail_table = 'detail_terima'; // Nama tabel untuk detail penerimaan

    public function lihat() {
        return $this->db->get($this->_table)->result();
    } 

    public function jumlah() {
        $query = $this->db->get($this->_table);
        return $query->num_rows();
    }

    public function lihat_no_terima($no_terima) {
        return $this->db->get_where($this->_table, ['no_terima' => $no_terima])->row();
    }

    public function tambah($data) {
        return $this->db->insert($this->_table, $data);
    }

    public function hapus($no_terima) {
        return $this->db->delete($this->_table, ['no_terima' => $no_terima]);
    }

    public function hitung_total_penerimaan($no_terima) {
        $this->db->select('SUM(dt.sub_total) AS total'); // Menghitung total dari kolom sub_total
        $this->db->from('detail_terima dt'); // Mengambil data dari tabel detail_terima
        $this->db->where('dt.no_terima', $no_terima); // Menambahkan kondisi untuk no_terima
        $query = $this->db->get();
        return $query->row() ? $query->row()->total : 0; // Mengembalikan total, atau 0 jika tidak ada
    }

    public function saveItems($data) {
        return $this->db->insert_batch($this->_detail_table, $data); // Simpan semua item sekaligus
    }

    public function lihat_detail($no_terima) {
        return $this->db->get_where($this->_detail_table, ['no_terima' => $no_terima])->result();
    }
}