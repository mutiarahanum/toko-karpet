<?php

class M_barang extends CI_Model {
    protected $_table = 'barang';

    public function lihat() {
        $query = $this->db->get($this->_table);
        return $query->result(); // Mengembalikan semua data barang
    }

    public function jumlah() {
        return $this->db->count_all($this->_table); // Menghitung jumlah data barang
    }

    public function lihat_stok() {
        // Mengambil semua data barang tanpa filter stok
        return $this->lihat(); // Menggunakan metode lihat untuk menghindari duplikasi kode
    }

    public function lihat_id($kode_barang) {
        $query = $this->db->get_where($this->_table, ['kode_barang' => $kode_barang]);
        return $query->row(); // Mengembalikan satu baris data
    }

    public function lihat_nama_barang($nama_barang) {
        $query = $this->db->get_where($this->_table, ['nama_barang' => $nama_barang]);
        return $query->row(); // Mengembalikan satu baris data
    }

    public function tambah($data) {
        return $this->db->insert($this->_table, $data); // Menambahkan data barang
    }

    public function plus_stok($stok, $nama_barang) {
        $this->db->set('stok', 'stok + ' . (int)$stok, false); // Menambah stok
        $this->db->where('nama_barang', $nama_barang);
        return $this->db->update($this->_table); // Mengupdate data barang
    }

    public function min_stok($stok, $nama_barang) {
        $this->db->set('stok', 'stok - ' . (int)$stok, false); // Mengurangi stok
        $this->db->where('nama_barang', $nama_barang);
        return $this->db->update($this->_table); // Mengupdate data barang
    }

    public function ubah($data, $kode_barang) {
        $this->db->set($data);
        $this->db->where('kode_barang', $kode_barang);
        return $this->db->update($this->_table); // Mengupdate data barang
    }

    public function hapus($kode_barang) {
        return $this->db->delete($this->_table, ['kode_barang' => $kode_barang]); // Menghapus data barang
    }

    public function get_barang_with_harga() {
        $this->db->select('b.id, b.kode_barang, b.nama_barang, dt.harga_beli, dt.harga_jual, dt.jumlah');
        $this->db->from('barang b');
        $this->db->join('detail_terima dt', 'b.kode_barang = dt.kode_barang', 'left');
        $query = $this->db->get();
        return $query->result(); // Mengembalikan hasil join
    }

    public function get_barang_stok_rendah($limit = 15) {
        $this->db->where('stok <', $limit);
        return $this->db->get($this->_table)->result(); // Mengambil data barang dengan stok rendah
    }
}