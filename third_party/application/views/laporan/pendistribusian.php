<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pendistribusian</title> <!-- Menambahkan title halaman -->
    <?php $this->load->view('partials/head.php') ?>
</head>

<body id="page-top">
    <div id="wrapper">
        <!-- Load sidebar -->
        <?php $this->load->view('partials/sidebar.php') ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content" data-url="<?= base_url('laporan') ?>">
                <?php $this->load->view('partials/topbar.php') ?>

                <div class="container-fluid">
                    <h1 class="h3 m-0 text-gray-800">Laporan Data Pendistribusian</h1>
                    <form method="post" action="<?= base_url('laporankeluar/cari') ?>">
                        <div class="form-row">
                            <div class="form-group col-md-5">
                                <label for="tanggal_mulai">Tanggal Mulai</label>
                                <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required>
                            </div>
                            <div class="form-group col-md-5">
                                <label for="tanggal_selesai">Tanggal Selesai</label>
                                <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" required>
                            </div>
                            <div class="form-group col-md-2">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-primary btn-block">Cari</button>
                            </div>
                        </div>
                    </form>

                    <div class="card shadow mt-4">
                        <div class="card-header"><strong>Hasil Pencarian</strong></div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>No Faktur</th>
                                            <th>Tanggal</th>
                                            <th>Nama Customer</th>
                                            <th>Nama Barang</th>
                                            <th>Jumlah</th>
                                            <th>Harga Barang (Rp)</th>
                                            <th>Total (Rp)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $totalSubTotal = 0;
                                        ?>
                                        <?php if (!empty($pengeluaran)): ?>
                                            <?php foreach ($pengeluaran as $index => $data): ?>
                                                <?php 
                                                    $detail = $this->M_laporankeluar->get_detail_keluar($data->no_keluar);
                                                    if (!empty($detail)): 
                                                ?>
                                                    <?php foreach ($detail as $d): ?>
                                                        <tr>
                                                            <?php if ($d === reset($detail)): ?>
                                                                <td rowspan="<?= count($detail) ?>"><?= $index + 1 ?></td>
                                                                <td rowspan="<?= count($detail) ?>"><?= htmlspecialchars($data->no_keluar, ENT_QUOTES, 'UTF-8') ?></td>
                                                                <td rowspan="<?= count($detail) ?>"><?= htmlspecialchars($data->tgl_keluar, ENT_QUOTES, 'UTF-8') ?></td>
                                                                <td rowspan="<?= count($detail) ?>"><?= htmlspecialchars($data->nama_customer, ENT_QUOTES, 'UTF-8') ?></td>
                                                            <?php endif; ?>
                                                            <td><?= htmlspecialchars($d->nama_barang, ENT_QUOTES, 'UTF-8') ?></td>
                                                            <td><?= (int)$d->jumlah ?></td>
                                                            <td><?= number_format((float)$d->harga_jual, 0, ',', '.') ?></td>
                                                            <td><?= number_format((float)$d->sub_total, 0, ',', '.') ?></td>
                                                        </tr>
                                                        <?php $totalSubTotal += (float)$d->sub_total; ?>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="8" class="text-center">Tidak ada data ditemukan</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="7" class="text-right"><strong>Total:</strong></td>
                                            <td><strong><?= number_format($totalSubTotal, 0, ',', '.') ?></strong></td>
                                        </tr>
                                    </tfoot>
                                </table>

                                <div class="row">
                                    <div class="col-12 text-left mt-4">
                                        <?php if (isset($tanggal_mulai, $tanggal_selesai)): ?>
                                            <a href="<?= base_url('laporankeluar/export?tanggal_mulai=' . htmlspecialchars($tanggal_mulai, ENT_QUOTES, 'UTF-8') . '&tanggal_selesai=' . htmlspecialchars($tanggal_selesai, ENT_QUOTES, 'UTF-8')) ?>" 
                                               target="_blank" class="btn btn-danger btn-sm">
                                                <i class="fa fa-file-pdf"></i>&nbsp;&nbsp;Export
                                            </a>
                                        <?php else: ?>
                                            <p>Tanggal belum ditentukan. Silakan lakukan pencarian terlebih dahulu.</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
