<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= isset($title) ? htmlspecialchars($title) : 'Cek Stok' ?></title>
    <?php $this->load->view('partials/head.php'); ?>
</head>
<body id="page-top">
    <div id="wrapper">
        <?php $this->load->view('partials/sidebar.php'); ?>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php $this->load->view('partials/topbar.php'); ?>
                <div class="float-right">
						<a href="<?= base_url('barang') ?>" class="btn btn-secondary btn-sm"><i class="fa fa-reply"></i>&nbsp;&nbsp;Kembali</a>
					</div>
                <div class="container-fluid">
                    <h1 class="h3 m-0 text-gray-800"><?= isset($title) ? htmlspecialchars($title) : 'Cek Stok' ?></h1>
                    <hr>
                    
                    <div class="card shadow">
                        <div class="card-header"><strong>Daftar Barang dengan Stok Rendah</strong></div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Kode Barang</th>
                                            <th>Nama Barang</th>
                                            <th>Stok</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($barang_stok_rendah)): ?>
                                            <?php foreach ($barang_stok_rendah as $barang): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($barang->kode_barang) ?></td>
                                                    <td><?= htmlspecialchars($barang->nama_barang) ?></td>
                                                    <td><?= htmlspecialchars($barang->stok) ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="3" class="text-center">Tidak ada barang dengan stok rendah.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php $this->load->view('partials/footer.php'); ?>
        </div>
    </div>
    <?php $this->load->view('partials/js.php'); ?>
</body>
</html>