<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('partials/head.php') ?>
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
                        <h1 class="h3 m-0 text-gray-800">Detail Pendistribusian</h1>
                    </div>
                    <div class="float-right">
                        <a href="<?= base_url('pengeluaran/export_detail/' . $pengeluaran->no_keluar) ?>" class="btn btn-danger btn-sm"><i class="fa fa-file-pdf"></i>&nbsp;&nbsp;Export</a>
                        <a href="<?= base_url('pengeluaran') ?>" class="btn btn-secondary btn-sm"><i class="fa fa-reply"></i>&nbsp;&nbsp;Kembali</a>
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
                    <div class="card-header"><strong><?= $title ?> - <?= $pengeluaran->no_keluar ?></strong></div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>No Faktur</strong></td>
                                        <td>:</td>
                                        <td><?= $pengeluaran->no_keluar ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Nama Customer</strong></td>
                                        <td>:</td>
                                        <td><?= $pengeluaran->nama_customer ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Alamat Customer</strong></td>
                                        <td>:</td>
                                        <td>
                                            <div id="alamat_customer"><?= $pengeluaran->alamat_customer ?></div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <table class="table table-borderless">
                                    <tr>
                                        <td><strong>Nama Petugas</strong></td>
                                        <td>:</td>
                                        <td><?= $pengeluaran->nama_petugas ?></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Waktu Keluar</strong></td>
                                        <td>:</td>
                                        <td><?= $pengeluaran->tgl_keluar ?> </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-bordered">
                                    <thead>
                                    <tr>
                                            <td><strong>No</strong></td>
                                            <td><strong>Nama Barang</strong></td>
                                            <td><strong>Harga Barang</strong></td>
                                            <td><strong>Jumlah</strong></td>
                                            <td><strong>Sub Total</strong></td>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($all_detail_keluar as $detail_keluar): ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= $detail_keluar->nama_barang ?></td>
                                                <td>Rp <?= number_format($detail_keluar->harga_jual, 0, ',', '.') ?></td>
                                                <td><?= $detail_keluar->jumlah ?> </td>
                                                <td>Rp <?= number_format($detail_keluar->sub_total, 0, ',', '.') ?></td>
                                            </tr>
                                        <?php endforeach ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" align="right"><strong>Total : </strong></td>
                                            <td>Rp <?= number_format($total, 0, ',', '.') ?></td> <!-- Menampilkan total -->
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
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

    <script>
        $(document).ready(function () {
            $('#nama_customer').change(function () {
                const nama_customer = $(this).val();
                if (nama_customer) {
                    $.ajax({
                        url: "<?= base_url('customer/get_alamat_customer') ?>", // Endpoint untuk mengambil alamat
                        type: "POST",
                        data: {nama_customer: nama_customer}, // Kirim data nama customer ke server
                        dataType: "JSON",
                        success: function (data) {
                            if (data) {
                                $('#alamat_customer').val(data.alamat); // Tampilkan alamat di input
                            } else {
                                $('#alamat_customer').val(''); // Reset jika data tidak ditemukan
                            }
                        },
                        error: function () {
                            alert('Gagal mengambil data alamat!');
                        }
                    });
                } else {
                    $('#alamat_customer').val(''); // Reset jika nama customer tidak dipilih
                }
            });
        });
    </script>
</body>
</html>
