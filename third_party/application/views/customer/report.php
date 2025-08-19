<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title><?= $title ?></title>
	<link href="<?= base_url('sb-admin') ?>/css/sb-admin-2.min.css" rel="stylesheet">
	<style>
		/* Menambahkan font Arial, sans-serif ke seluruh halaman */
		body {
			font-family: Arial, sans-serif;
		}

		/* Tambahkan CSS untuk memperjelas garis tabel */
		table {
			width: 100%;
			border-collapse: collapse; /* Menghilangkan jarak antara garis */
		}
		th, td {
			border: 1px solid rgb(144, 146, 149); /* Garis batas untuk header dan sel */
			padding: 8px; /* Ruang dalam sel */
			text-align: center; /* Rata kiri untuk teks */
            font-size: 12px;
		}
		th {
			background-color: #e9ecef; /* Warna latar belakang untuk header */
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
			margin: 20px 0; /* Jarak atas dan bawah untuk judul */
			font-size: 1em; /* Ukuran font untuk judul */
			font-weight: bold; /* Menebalkan font judul */
		}
		.tanda-tangan {
			text-align: right; /* Rata kanan untuk tanda tangan */
			padding-top: 20px; /* Jarak atas untuk tanda tangan */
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
			<h3 class="h3 text-dark">Raja Karpet</h3>
			<p class="alamat">Jalan Gerilya No.72, Tembilahan Hulu, Kecamatan Indragiri Inhil, Riau</p>
		</div>
	</div>
	<hr>
	<div class="row">
		<p class="judul">Daftar Data Customer</p> <!-- Judul ditambahkan di sini -->
		<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
			<thead>
				<tr>
					<th>No</th>
					<th>Kode Customer</th>
					<th>Nama Customer</th>
					<th>Telepon</th>
					<th>Email</th>
					<th>Alamat</th>
				</tr>
			</thead>
			<tbody>
			<?php foreach ($all_customer as $customer): ?>
				<tr>
					<td><?= $no++ ?></td>
					<td><?= $customer->kode ?></td>
					<td><?= $customer->nama ?></td>
					<td><?= $customer->telepon ?></td>
					<td><?= $customer->email ?></td>
					<td><?= $customer->alamat ?></td>
				</tr>	
			<?php endforeach ?>
			</tbody>
		</table>
	</div>

	<!-- Tanda tangan dikeluarkan dari tabel -->
	<div class="tanda-tangan">
		<p>Tembilahan, &nbsp; <?= date("d-m-Y") ?></p>
		<br><br><br>
		<p><u><?= $this->session->login['nama'] ?></u></p>
	</div>
</body>
</html>
