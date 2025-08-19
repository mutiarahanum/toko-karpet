<!DOCTYPE html>
<html lang="en">
<head>
	<?php $this->load->view('partials/head.php') ?>
    <style>
        /* Mengubah ukuran font di dalam tabel */
        .table td, .table th {
            font-size: 0.875rem; /* Ukuran font 1 kali lebih kecil */
        }
    </style>
</head>

<body id="page-top">
	<div id="wrapper">
		<!-- load sidebar -->
		<?php $this->load->view('partials/sidebar.php') ?>

		<div id="content-wrapper" class="d-flex flex-column">
			<div id="content" data-url="<?= base_url('pengeluaran') ?>">
				<!-- load Topbar -->
				<?php $this->load->view('partials/topbar.php') ?>

				<div class="container-fluid">
				<div class="clearfix">
					<div class="float-left">
						<h1 class="h3 m-0 text-gray-800"><?= $title ?></h1>
					</div>
					<div class="float-right">
						<a href="<?= base_url('pengeluaran/tambah') ?>" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i>&nbsp;&nbsp;Tambah</a>
					</div>
				</div>
				<hr>
				<?php if ($this->session->flashdata('success')) : ?>
					<div class="alert alert-success alert-dismissible fade show" role="alert">
						<?= $this->session->flashdata('success') ?>
						<button type="button" class="close" data-dismiss="alert" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
				<?php elseif($this->session->flashdata('error')) : ?>
					<div class="alert alert-danger alert-dismissible fade show" role="alert">
						<?= $this->session->flashdata('error') ?>
						<button type="button" class="close" data-dismiss="alert" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
				<?php endif ?>
				<div class="card shadow">
					<div class="card-header"><strong>Daftar Pendistribusian</strong></div>
					<div class="card-body">
						<div class="table-responsive">
							<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
								<thead>
									<tr>
										<td>No</td>
										<td>No Faktur</td>
										<td>Tanggal</td>
										<td>Driver</td>
										<td>No Plat</td>
										<td>Nama Customer</td>
										<td>Total</td>
										<td>Aksi</td>
									</tr>
								</thead>
								<tbody>
								<?php 
                                        $total_all = 0; // Inisialisasi total keseluruhan
                                        foreach ($all_pengeluaran as $pengeluaran): 
                                            $total_all += $pengeluaran->total; // Tambahkan total untuk setiap pengeluaran
                                        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $pengeluaran->no_keluar ?></td>
            <td><?= $pengeluaran->tgl_keluar ?></td>
            <td><?= $pengeluaran->nama_sopir ?> (<?= $pengeluaran->no_hp ?>)</td>
            <td><?= $pengeluaran->no_plat ?></td>
            <td><?= $pengeluaran->nama_customer ?></td>
            <td>Rp <?= number_format($pengeluaran->total, 0, ',', '.') ?></td> <!-- Menampilkan total -->
            <td>
                <a href="<?= base_url('pengeluaran/detail/' . $pengeluaran->no_keluar) ?>" class="btn btn-success btn-sm"><i class="fa fa-eye"></i></a>
                <a onclick="return confirm('apakah anda yakin?')" href="<?= base_url('pengeluaran/hapus/' . $pengeluaran->no_keluar) ?>" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
            </td>
        </tr>
    <?php endforeach ?>
</tbody>
<tfoot>
                                        <tr>
                                            <th colspan="6">Total </th>
                                            <th>Rp <?= number_format($total_all, 0, ',', '.') ?>,-</th> <!-- Menampilkan total keseluruhan -->
                                            <th></th> <!-- Kolom aksi kosong -->
                                        </tr>
                                    </tfoot>
							</table>
						</div>
					</div>				
				</div>
				</div>
			</div>
			<!-- load footer -->
			<?php $this->load->view('partials/footer.php') ?>
		</div>
	</div>
	<?php $this->load->view('partials/js.php') ?>
	<script src="<?= base_url('sb-admin/js/demo/datatables-demo.js') ?>"></script>
	<script src="<?= base_url('sb-admin') ?>/vendor/datatables/jquery.dataTables.min.js"></script>
	<script src="<?= base_url('sb-admin') ?>/vendor/datatables/dataTables.bootstrap4.min.js"></script>
</body>
</html>
