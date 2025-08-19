
<?php
require 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;

class Barang extends CI_Controller{
	public function __construct(){
		parent::__construct();
		if($this->session->login['role'] != 'pimpinan' && $this->session->login['role'] != 'admin') redirect();
		$this->data['aktif'] = 'barang';
		$this->load->model('M_barang', 'm_barang');
	}

	
	public function index(){
		$this->data['title'] = 'Data Barang';
		$this->data['all_barang'] = $this->m_barang->lihat();
		$this->data['no'] = 1;

		$this->data['all_barang'] = $this->m_barang->lihat(); // Ambil semua barang
    $this->data['barang_stok_rendah'] = $this->m_barang->get_barang_stok_rendah(); // Ambil barang dengan stok rendah
    

		$this->load->view('barang/lihat', $this->data);
	}

	public function tambah(){
		if ($this->session->login['role'] == 'petugas'){
			$this->session->set_flashdata('error', 'Tambah data hanya untuk admin!');
			redirect('dashboard');
		}

		$this->data['title'] = 'Tambah Barang';

		$this->load->view('barang/tambah', $this->data);
	}

	public function proses_tambah(){
		if ($this->session->login['role'] == 'petugas'){
			$this->session->set_flashdata('error', 'Tambah data hanya untuk admin!');
			redirect('dashboard');
		}

		$config['upload_path'] = './uploads/'; 
		$config['allowed_types'] = 'jpg|jpeg|png|gif'; 
		$config['file_name'] = uniqid();

		$this->load->library('upload', $config);

		if (!$this->upload->do_upload('foto')) {
			$this->session->set_flashdata('error', $this->upload->display_errors());
        	redirect('barang/tambah'); 
		} else {
			$upload_data = $this->upload->data(); 
			$foto = $upload_data['file_name']; 

			$data = [
				'kode_barang' => $this->input->post('kode_barang'),
				'nama_barang' => $this->input->post('nama_barang'),
				'stok' => $this->input->post('stok'),
				'harga_beli' => $this->input->post('harga_beli'),
				'harga_jual' => $this->input->post('harga_jual'),
				'tanggal' => $this->input->post('tanggal'), // Pastikan ini ada
				'foto' => $foto,
			];

			if($this->m_barang->tambah($data)){
				$this->session->set_flashdata('success', 'Data Barang <strong>Berhasil</strong> Ditambahkan!');
				redirect('barang');
			} else {
				$this->session->set_flashdata('error', 'Data Barang <strong>Gagal</strong> Ditambahkan!');
				redirect('barang');
			}
		}
	}

	public function ubah($kode_barang){
		if ($this->session->login['role'] == 'petugas'){
			$this->session->set_flashdata('error', 'Ubah data hanya untuk admin!');
			redirect('dashboard');
		}

		$this->data['title'] = 'Ubah Barang';
		$this->data['barang'] = $this->m_barang->lihat_id($kode_barang);

		$this->load->view('barang/ubah', $this->data);
	}

	public function proses_ubah($kode_barang){
		if ($this->session->login['role'] == 'petugas'){
			$this->session->set_flashdata('error', 'Ubah data hanya untuk admin!');
			redirect('dashboard');
		}

		$data = [
			'kode_barang' => $this->input->post('kode_barang'),
			'nama_barang' => $this->input->post('nama_barang'),
			'stok' => $this->input->post('stok'),
			'harga_jual' => $this->input->post('harga_jual'),
			'harga_beli' => $this->input->post('harga_beli'),
		];

		if (!empty($_FILES['foto']['name'])) {
			$config['upload_path'] = './uploads/';
			$config['allowed_types'] = 'jpg|jpeg|png|gif';
			$config['file_name'] = uniqid(); // Nama unik untuk file baru
	
			$this->load->library('upload', $config);
	
			if ($this->upload->do_upload('foto')) {
				$upload_data = $this->upload->data();
				$data['foto'] = $upload_data['file_name'];
	
				
			} else {
				$this->session->set_flashdata('error', $this->upload->display_errors());
				redirect('barang/ubah/' . $kode_barang);
			}
		}

		if($this->m_barang->ubah($data, $kode_barang)){
			$this->session->set_flashdata('success', 'Data Barang <strong>Berhasil</strong> Diubah!');
			redirect('barang');
		} else {
			$this->session->set_flashdata('error', 'Data Barang <strong>Gagal</strong> Diubah!');
			redirect('barang');
		}
	}

	public function hapus($kode_barang){
		if ($this->session->login['role'] == 'petugas'){
			$this->session->set_flashdata('error', 'Hapus data hanya untuk admin!');
			redirect('dashboard');
		}
		
		if($this->m_barang->hapus($kode_barang)){
			$this->session->set_flashdata('success', 'Data Barang <strong>Berhasil</strong> Dihapus!');
			redirect('barang');
		} else {
			$this->session->set_flashdata('error', 'Data Barang <strong>Gagal</strong> Dihapus!');
			redirect('barang');
		}
	}

	public function export() {
        // Instansiasi Dompdf
        $dompdf = new Dompdf();

        // Ambil data barang untuk laporan
        $this->data['all_barang'] = $this->m_barang->lihat();
        $this->data['title'] = 'Laporan Data Barang';
        $this->data['no'] = 1;

        // Muat tampilan report.php
        $html = $this->load->view('barang/report', $this->data, true); // TRUE untuk mengembalikan output sebagai string

        // Set ukuran kertas dan orientasi
        $dompdf->setPaper('A4', 'potrait'); // Mengatur kertas ke A4 dan orientasi landscape

        // Muat HTML ke Dompdf
        $dompdf->loadHtml($html);

        // Render HTML sebagai PDF
        $dompdf->render();

        // Output PDF ke browser
        $dompdf->stream('Laporan Data Barang Tanggal ' . date('d F Y'), array("Attachment" => false)); // "Attachment" => false untuk membuka di browser
    }


	public function view($id) {
		$data['detail_terima'] = $this->m_barang->get_detail($id); // Ambil data detail
		if (empty($data['detail_terima'])) {
			// Jika tidak ada data, bisa redirect atau set pesan error
			$this->session->set_flashdata('error', 'Data tidak ditemukan.');
			redirect('barang'); // Redirect ke halaman lain
		}
		$this->load->view('barang/lihat', $data); // Pass data ke view
	}

	public function cek_stok() {
		$data['title'] = 'Cek Stok';
		$data['barang_stok_rendah'] = $this->m_barang->get_barang_stok_rendah(); // Ambil barang dengan stok rendah
		$data['aktif'] = 'cek_stok'; // Menetapkan variabel aktif
	
		$this->load->view('barang/cek_stok', $data); // Memanggil view
	}

}