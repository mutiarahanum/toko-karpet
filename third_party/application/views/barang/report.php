<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title><?= $title ?></title>
	<link href="<?= base_url('sb-admin') ?>/css/sb-admin-2.min.css" rel="stylesheet">
	<style>
		/* Tambahkan CSS untuk memperjelas garis tabel */
		body {
			font-family: Arial, sans-serif;
		}
		table {
			width: 100%;
			border-collapse: collapse; /* Menghilangkan jarak antara garis */
		}
		th, td {
			border: 1px solid rgb(144, 146, 149); /* Garis batas untuk header dan sel */
			padding: 8px; /* Ruang dalam sel */
			text-align: center; /* Rata tengah untuk teks */
            font-size: 12px;
		}
		th {
			background-color: #f8f9fa; /* Warna latar belakang untuk header */
			font-weight: bold; /* Membuat teks header menjadi tebal */
		}
		thead tr {
			background-color: #e9ecef; /* Warna abu muda untuk baris header */
		}
		.kop-surat {
			text-align: center; /* Rata tengah untuk kop surat */
			margin-bottom: 20px; /* Jarak bawah untuk memisahkan dari tabel */
		}
		.alamat {
			margin: 0; /* Menghilangkan margin untuk alamat */
		}
		.judul {
			text-align: center; /* Rata tengah untuk judul tabel */
			margin: 15px 0; /* Jarak atas dan bawah untuk judul */
			font-size: 1em; /* Ukuran font untuk judul */
			font-weight: bold; /* Menebalkan font judul */
		}
		.tanda-tangan {
			text-align: right; /* Rata kanan untuk tanda tangan */
			margin-top: 20px; /* Jarak atas untuk tanda tangan */
		}
		.tanda-tangan p {
			margin: 0; /* Menghilangkan margin untuk paragraf */
		}
	</style>
</head>
<body>
	<div class="row">
		<div class="col text-center kop-surat">
			<h3 class="h2 text-dark">Raja Karpet</h3>
			<p class="alamat">Jalan Gerilya No.72, Tembilahan Hulu, Kecamatan Indragiri Inhil, Riau</p>
		</div>
	</div>
	<hr>
	<div class="row">
		<p class="judul">Laporan Data Barang</p> <!-- Judul ditambahkan di sini -->
		<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
			<thead>
				<tr>
					<td><strong>No</strong></td>
					<td><strong>Tanggal</strong></td>
					<td><strong>Kode Barang</strong></td>
					<td><strong>Nama Barang</strong></td>
					<td><strong>Stok</strong></td>
					<td><strong>Harga Beli</strong></td>
					<td><strong>Harga Jual</strong></td>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($all_barang as $barang): ?>
					<tr>
						<td><?= $no++ ?></td>
						<td><?= $barang->tanggal ?></td>
						<td><?= $barang->kode_barang ?></td>
						<td><?= $barang->nama_barang ?></td>
						<td><?= $barang->stok ?> </td>
						<td><?= $barang->harga_beli ?> </td>
						<td><?= $barang->harga_jual ?> </td>
					</tr>
				<?php endforeach ?>
			</tbody>
		</table>
	</div>

	<div class="tanda-tangan">
		<p>Tembilahan, &nbsp; <?= date("d-m-Y") ?></p>
		<br><br><br>
		<p><u><?= $this->session->login['nama'] ?></u></p>
	</div>
</body>
</html>
