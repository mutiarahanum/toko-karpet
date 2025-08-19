<!DOCTYPE html>
<html lang="en">
<head>
    <?php $this->load->view('partials/head.php') ?>
</head>

<body id="page-top">
    <div id="wrapper">
        <!-- Load sidebar -->
        <?php $this->load->view('partials/sidebar.php') ?>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content" data-url="<?= base_url('barang') ?>">
                <!-- Load Topbar -->
                <?php $this->load->view('partials/topbar.php') ?>

                <div class="container-fluid">
                    <div class="clearfix">
                        <div class="float-left">
                            <h1 class="h3 m-0 text-gray-800"><?= $title ?></h1>
                        </div>
                        
                        <div class="float-right">
                            <a href="<?= base_url('barang') ?>" class="btn btn-secondary btn-sm"><i class="fa fa-reply"></i>&nbsp;&nbsp;Kembali</a>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card shadow">
                                <div class="card-header"><strong>Isi Form Dibawah Ini!</strong></div>
                                <div class="card-body">
                                    <form action="<?= base_url('barang/proses_tambah') ?>" method="POST" enctype="multipart/form-data">
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="kode_barang"><strong>Kode Barang</strong></label>
                                                <input type="text" name="kode_barang" placeholder="Masukkan Kode Barang" autocomplete="off" class="form-control" required value="<?= mt_rand(10000000, 99999999) ?>" maxlength="8" readonly>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="nama_barang"><strong>Nama Barang</strong></label>
                                                <input type="text" name="nama_barang" placeholder="Masukkan Nama Barang" autocomplete="off" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="stok"><strong>Stok</strong></label>
                                                <input type="number" name="stok" placeholder="Masukkan Stok" autocomplete="off" class="form-control" required>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="tanggal">Tanggal</label>
                                                <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                                            </div>
                                            <div class="form-group col-md-6">
											<label for="stok"><strong>Harga Beli</strong></label>
											<input type="number" name="harga_beli" placeholder="Masukkan Harga Beli" autocomplete="off"  class="form-control" required>
										</div>
                                            <div class="form-group col-md-6">
                                                <label for="harga_jual"><strong>Harga Jual</strong></label>
                                                <input type="number" name="harga_jual" placeholder="Masukkan Harga Jual" autocomplete="off" class="form-control" required>
                                            </div>
                                            
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="foto"><strong>Foto Barang</strong></label>
                                                <input type="file" name="foto" class="form-control" id="foto" required>
                                            </div>
                                        </div>
                                        

                                        <hr>
                                        <div class="form-group">
                                            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>
                                            <button type="reset" class="btn btn-danger"><i class="fa fa-times"></i>&nbsp;&nbsp;Hapus</button>
                                        </div>
                                    </form>

                                    <script>
                                        document.addEventListener("DOMContentLoaded", function() {
                                            var today = new Date();
                                            var dd = String(today.getDate()).padStart(2, '0');
                                            var mm = String(today.getMonth() + 1).padStart(2, '0'); // Januari adalah 0!
                                            var yyyy = today.getFullYear();

                                            today = yyyy + '-' + mm + '-' + dd; // Format YYYY-MM-DD
                                            document.getElementById("tanggal").value = today; // Set nilai ke input tanggal
                                        });
                                    </script>

                                </div>                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Load footer -->
            <?php $this->load->view('partials/footer.php') ?>
        </div>
    </div>
    <?php $this->load->view('partials/js.php') ?>
</body>
</html>