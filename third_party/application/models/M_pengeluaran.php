<?php

class M_pengeluaran extends CI_Model {
	protected $_table = 'pengeluaran';

	public function lihat(){
		return $this->db->get($this->_table)->result();
	} 

	public function jumlah(){
		$query = $this->db->get($this->_table);
		return $query->num_rows();
	}

	public function lihat_no_keluar($no_keluar){
		return $this->db->get_where($this->_table, ['no_keluar' => $no_keluar])->row();
	}

	public function tambah($data){
		return $this->db->insert($this->_table, $data);
	}

	public function hapus($no_keluar){
		return $this->db->delete($this->_table, ['no_keluar' => $no_keluar]);
	}

	public function hitung_total_pengeluaran($no_keluar) {
		$this->db->select('SUM(dl.sub_total) AS total'); // Menghitung total dari kolom sub_total
		$this->db->from('detail_keluar dl'); // Mengambil data dari tabel detail_keluar
		$this->db->where('dl.no_keluar', $no_keluar); // Menambahkan kondisi untuk no_keluar
		$query = $this->db->get();
		return $query->row()->total ? $query->row()->total : 0; // Mengembalikan total, atau 0 jika tidak ada
	}

	public function get_distribution_data() {
        $this->db->select('pengeluaran.tgl_keluar, SUM(detail_keluar.jumlah) as total_barang');
        $this->db->from('pengeluaran');
        $this->db->join('detail_keluar', 'pengeluaran.no_keluar = detail_keluar.no_keluar');
        $this->db->group_by('pengeluaran.tgl_keluar');
        $this->db->order_by('pengeluaran.tgl_keluar', 'ASC');

        $query = $this->db->get();
        return $query->result_array();
    }
}