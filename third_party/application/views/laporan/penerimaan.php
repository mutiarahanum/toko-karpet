<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penerimaan</title> <!-- Menambahkan title halaman -->
    <?php $this->load->view('partials/head.php') ?>
</head>

<body id="page-top">
    <div id="wrapper">
    <!-- load sidebar -->
        <?php $this->load->view('partials/sidebar.php') ?>
        <div id="content-wrapper" class="d-flex flex-column">
        <div id="content" data-url="<?= base_url('laporan') ?>">
                <?php $this->load->view('partials/topbar.php') ?>

                <div class="container-fluid">
                    <h1 class="h3 m-0 text-gray-800">Laporan Data Penerimaan</h1>
                    <form method="post" action="<?= base_url('laporanterima/cari') ?>">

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
                                            <td>No.</td>
                                            <td>No Faktur</td>
                                            <td>Tanggal</td>
                                            <td>Nama Supplier</td>
                                            <td>Nama Barang</td>
                                            <td>Jumlah</td>
                                            <td>Harga Beli (Rp)</td>
                                            <td>Total (Rp)</td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php 
                                        $totalSubTotal = 0; // Inisialisasi variabel totalSubTotal
                                    ?>
                                    <?php if (isset($penerimaan) && !empty($penerimaan)): ?>
                                    <?php foreach ($penerimaan as $index => $data): ?>
                                    <?php
                                        $detail = $this->M_laporanterima->get_detail_terima($data->no_terima); // Ambil detail berdasarkan no_terima
                                    ?>
                                    <?php foreach ($detail as $d): ?>
                                        <tr>
                                            <?php if ($d === reset($detail)): ?>
                                                <td rowspan="<?= count($detail) ?>"><?= $index + 1 ?></td>
                                                <td rowspan="<?= count($detail) ?>"><?= $data->no_terima ?></td>
                                                <td rowspan="<?= count($detail) ?>"><?= $data->tgl_terima ?></td>
                                                <td rowspan="<?= count($detail) ?>"><?= $data->nama_supplier ?></td>
                                            <?php endif; ?>
                                            <td><?= $d->nama_barang ?></td>
                                            <td><?= $d->jumlah ?></td>
                                            <td><?= number_format($d->harga_beli, 0, ',', '.') ?></td>
                                            <td><?= number_format($d->sub_total, 0, ',', '.') ?></td>
                                        </tr>
                                        <?php
                                                        // Menambahkan ke total
                                                        $totalSubTotal += $d->sub_total;
                                                    ?>
                                    <?php endforeach; ?>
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
                                            <a href="<?= base_url('laporanterima/export?tanggal_mulai=' . htmlspecialchars($tanggal_mulai, ENT_QUOTES, 'UTF-8') . '&tanggal_selesai=' . htmlspecialchars($tanggal_selesai, ENT_QUOTES, 'UTF-8')) ?>" 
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
</body>
</html>
