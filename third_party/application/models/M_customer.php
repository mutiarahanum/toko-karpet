<?php

class M_customer extends CI_Model{
	protected $_table = 'customer';

	public function lihat(){
		$query = $this->db->get($this->_table);
		return $query->result();
	}

	public function jumlah(){
		$query = $this->db->get($this->_table);
		return $query->num_rows();
	}

	public function lihat_cst(){
		$query = $this->db->select('nama, alamat');
		$query = $this->db->get($this->_table);
		return $query->result();
	}

	public function lihat_id($kode){
		$query = $this->db->get_where($this->_table, ['kode' => $kode]);
		return $query->row();
	}

	public function tambah($data){
		return $this->db->insert($this->_table, $data);
	}

	public function ubah($data, $kode){
		$query = $this->db->set($data);
		$query = $this->db->where(['kode' => $kode]);
		$query = $this->db->update($this->_table);
		return $query;
	}

	public function hapus($kode){
		return $this->db->delete($this->_table, ['kode' => $kode]);
	}

	public function get_alamat_by_nama($nama_customer) {
		return $this->db->get_where('customer', ['nama' => $nama_customer])->row_array();
	}	
	public function get_by_name($nama_customer) {
        $this->db->where('nama', $nama_customer); // Cari berdasarkan nama
        return $this->db->get('customer')->row(); // Ambil satu data customer
    }
	
	
}