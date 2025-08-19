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
                            <h1 class="h5 m-0 text-gray-800"><?= $title ?></h1>
                        </div>
                        <div class="float-right">
                            <a href="<?= base_url('pengeluaran') ?>" class="btn btn-secondary btn-sm"><i class="fa fa-reply"></i>&nbsp;&nbsp;Kembali</a>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col">
                            <div class="card shadow">
                                <div class="card-header"><strong>Isi Form Dibawah Ini!</strong></div>
                                <div class="card-body">
                                    <form action="<?= base_url('pengeluaran/proses_tambah') ?>" id="form-tambah" method="POST">
                                        <div class="form-row">
                                            <div class="form-group col-2">
                                                <label>No Faktur</label>
                                                <input type="text" name="no_keluar" value="TR<?= time() ?>" readonly class="form-control">
                                            </div>
                                            <div class="form-group col-2">
                                                <label>Nama Petugas</label>
                                                <input type="text" name="nama_petugas" value="<?= $this->session->login['nama'] ?>" readonly class="form-control">
                                            </div>
                                            <div class="form-group col-2">
                                                <label>Tanggal Keluar</label>
                                                <input type="date" name="tgl_keluar" value="<?= date('Y-m-d') ?>"  class="form-control">
                                            </div>
                                            <div class="form-group col-2">
                                                <label>Nama Sopir</label>
                                                <input type="text" name="nama_sopir" value="" class="form-control">
                                            </div>
                                            <div class="form-group col-2">
                                                <label>No Plat</label>
                                                <input type="text" name="no_plat" value="" class="form-control">
                                            </div>
                                            <div class="form-group col-2">
                                                <label>No HP</label>
                                                <input type="text" name="no_hp" value="" class="form-control">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <h5>Data Customer</h5>
                                                <hr>
                                                <div class="form-row">
                                                    <div class="form-group col-10">
                                                    <label for="nama_customer">Nama Customer</label>
                                                        <input type="text" id="input_nama_customer" class="form-control" placeholder="Masukkan nama customer">
                                                        <div id="customer-suggestions" class="list-group" style="display: none; position: absolute; z-index: 1000;"></div>
                                                    </div>
                                                    
                                                    <input type="hidden" name="nama_customer" value="">
                                                    <div class="form-group col-10">
                                                        <label>Alamat</label>
                                                        <input type="text" id="alamat_customer" name="alamat" value="" readonly class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h5>Data Barang</h5>
                                                <hr>
                                                <div class="form-row">
                                                    <div class="form-group col-4">
                                                        <label for="input_nama_barang">Nama Barang</label>
                                                        <input type="text" id="input_nama_barang" class="form-control" placeholder="Masukkan nama barang">
                                                        <div id="suggestions" class="list-group" style="display: none; position: absolute; z-index: 1000;"></div>
                                                    </div>
                                                    <div class="form-group col-3">
                                                        <label>Kode Barang</label>
                                                        <input type="text" name="kode_barang" value="" readonly class="form-control">
                                                    </div>
                                                    <div class="form-group col-3">
                                                        <label>Harga Barang</label>
                                                        <input type="text" name="harga_jual" value="" readonly class="form-control">
                                                    </div>
                                                    <div class="form-group col-2">
                                                        <label>Jumlah</label>
                                                        <input type="number" name="jumlah" value="" class="form-control" readonly min='1'>
                                                    </div>
                                                    <div class="form-group col-3">
                                                        <label>Sub Total</label>
                                                        <input type="number" name="sub_total" value="" class="form-control" readonly>
                                                    </div>
                                                    <div class="form-group col-1">
                                                        <label for="">&nbsp;</label>
                                                        <button disabled type="button" class="btn btn-primary btn-block" id="tambah"><i class="fa fa-plus"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="keranjang">
                                            <h5>Detail Pengeluaran</h5>
                                            <hr>
                                            <table class="table table-bordered" id="keranjang">
                                                <thead>
                                                    <tr>
                                                        <td width="20%">Nama Barang</td>
                                                        <td width="12%">Kode Barang</td>
                                                        <td width="15%">Harga Barang</td>
                                                        <td width="15%">Jumlah</td>
                                                        <td width="15%">Sub Total</td>
                                                        <td width="10%">Aksi</td>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td colspan="5" align="center">
                                                            <input type="hidden" name="max_hidden" value="">
                                                            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i>&nbsp;&nbsp;Simpan</button>
                                                        </td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </form>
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
    <script>
        $(document).ready(function() {
            $('tfoot').hide();

            $(document).keypress(function(event) {
                if (event.which == '13') {
                    event.preventDefault();
                }
            });

             // Data for customer suggestions
             const allCustomers = <?= json_encode(array_column($all_customer, 'nama')) ?>;
            const customerData = <?= json_encode($all_customer) ?>; // Data lengkap customer

            // Handle input nama customer
            $('#input_nama_customer').on('input', function() {
                const query = $(this).val().toLowerCase();
                $('#customer-suggestions').empty(); // Clear previous suggestions

                if (query.length > 0) {
                    const filteredCustomers = allCustomers.filter(function(customer) {
                        return customer.toLowerCase().includes(query);
                    });

                    if (filteredCustomers.length > 0) {
                        filteredCustomers.forEach(function(customer) {
                            $('#customer-suggestions').append(`<a href="#" class="list-group-item list-group-item-action">${customer}</a>`);
                        });
                        $('#customer-suggestions').show(); // Show suggestions
                    } else {
                        $('#customer-suggestions').hide(); // Hide if no matches
                    }
                } else {
                    $('#customer-suggestions').hide(); // Hide if input is empty
                }
            });

            // Select customer from suggestions
            $(document).on('click', '#customer-suggestions a', function(e) {
                e.preventDefault();
                const selectedCustomer = $(this).text();
                $('#input_nama_customer').val(selectedCustomer);
                $('#customer-suggestions').hide(); // Hide suggestions after selection

                // Set the hidden input for customer name
                $('input[name="nama_customer"]').val(selectedCustomer);

                // Get the customer data and fill the address
                const customer = customerData.find(c => c.nama === selectedCustomer);
                if (customer) {
                    $('#alamat_customer').val(customer.alamat);
                }
            });

            // Reset customer input
            $(document).on('click', '#reset-customer', function() {
                $('#input_nama_customer').val('');
                $('#customer-suggestions').hide();
                $('#alamat_customer').val('');
                $('input[name="nama_customer"]').val('');
            });
            $(document).on('click', '#reset', function() {
                $('#nama_customer').val('');
                $('#nama_customer').prop('disabled', false);
                $(this).prop('disabled', true);
                $('input[name="nama_customer"]').val('');
            });

            
            // Menangani input nama barang
            $('#input_nama_barang').on('input', function() {
                const query = $(this).val().toLowerCase();
                $('#suggestions').empty(); // Kosongkan daftar sebelumnya

                if (query.length > 0) {
                    const filteredBarang = <?= json_encode(array_column($all_barang, 'nama_barang')) ?>.filter(function(barang) {
                        return barang.toLowerCase().includes(query);
                    });

                    if (filteredBarang.length > 0) {
                        filteredBarang.forEach(function(barang) {
                            $('#suggestions').append(`<a href="#" class="list-group-item list-group-item-action">${barang}</a>`);
                        });
                        $('#suggestions').show(); // Tampilkan daftar
                    } else {
                        $('#suggestions').hide(); // Sembunyikan jika tidak ada hasil
                    }
                } else {
                    $('#suggestions').hide(); // Sembunyikan jika input kosong
                }
            });

            // Event listener untuk memilih barang dari daftar
            $(document).on('click', '#suggestions a', function(e) {
                e.preventDefault();
                const selectedBarang = $(this).text();
                $('#input_nama_barang').val(selectedBarang);
                $('#suggestions').hide(); // Sembunyikan daftar setelah memilih

                // Lakukan pemanggilan AJAX untuk mendapatkan detail barang
                $.ajax({
                    url: '<?= base_url("pengeluaran/get_all_barang") ?>', // Ganti dengan URL yang sesuai
                    type: 'POST',
                    data: { nama_barang: selectedBarang },
                    dataType: 'json',
                    success: function(data) {
                        if (data) {
                            $('input[name="kode_barang"]').val(data.kode_barang);
                            $('input[name="harga_jual"]').val(data.harga_jual);
                            $('input[name="jumlah"]').val(1);
                            $('input[name="max_hidden"]').val(data.stok);
                            $('input[name="jumlah"]').prop('readonly', false);
                            $('button#tambah').prop('disabled', false);
                            $('input[name="sub_total"]').val($('input[name="jumlah"]').val() * $('input[name="harga_jual"]').val());
                        } else {
                            alert('Data barang tidak ditemukan!');
                        }
                    },
                    error: function() {
                        alert('Gagal mengambil data barang!');
                    }
                });
            });

            // Sembunyikan daftar saat mengklik di luar
            $(document).on('click', function(e) {
                if (!$(e.target).closest('#input_nama_barang').length) {
                    $('#suggestions').hide();
                }
            });

            // Event listener untuk perubahan jumlah barang
            $(document).on('input', 'input[name="jumlah"]', function() {
                var jumlah = $(this).val();
                var harga_jual = $('input[name="harga_jual"]').val();
                
                // Hitung sub_total berdasarkan jumlah dan harga_jual
                var sub_total = jumlah * harga_jual;
                
                // Update nilai sub_total
                $('input[name="sub_total"]').val(sub_total);
            });

            $(document).on('click', '#tambah', function(e) {
                const url_keranjang_barang = $('#content').data('url') + '/keranjang_barang';
                const data_keranjang = {
                    nama_barang: $('#input_nama_barang').val(),
                    kode_barang: $('input[name="kode_barang"]').val(),
                    harga_jual: $('input[name="harga_jual"]').val(),
                    jumlah: $('input[name="jumlah"]').val(),
                    sub_total: $('input[name="sub_total"]').val(),
                };

                if (parseInt($('input[name="max_hidden"]').val()) <= 5) {
        alert('Stok tidak tersedia!');
    } else if (parseInt($('input[name="max_hidden"]').val()) <= parseInt(data_keranjang.jumlah)) {
        alert('Stok tidak tersedia!');
    } else {
                    $.ajax({
                        url: url_keranjang_barang,
                        type: 'POST',
                        data: data_keranjang,
                        success: function(data) {
                            if ($('#input_nama_barang').val() == data_keranjang.nama_barang) {
                                $('option[value="' + data_keranjang.nama_barang + '"]').hide();
                            }
                            reset();

                            $('table#keranjang tbody').append(data);
                            $('tfoot').show();

                            $('#total').html('<strong>' + hitung_total() + '</strong>');
                            $('input[name="total_hidden"]').val(hitung_total());
                        }
                    });
                }
            });

            $(document).on('click', '#tombol-hapus', function() {
                $(this).closest('.row-keranjang').remove();
                $('option[value="' + $(this).data('nama-barang') + '"]').show();

                if ($('tbody').children().length == 0) $('tfoot').hide();
            });

            $('button[type="submit"]').on('click', function() {
                $('input[name="kode_barang"]').prop('disabled', true);
                $('input[name="harga_jual"]').prop('disabled', true);
                $('input[name="jumlah"]').prop('disabled', true);
                $('input[name="sub_total"]').prop('disabled', true);
            });

            function hitung_total() {
                let total = 0;
                $('.sub_total').each(function() {
                    total += parseInt($(this).text());
                });
                return total;
            }

            function reset() {
                $('#input_nama_barang').val('');
                $('input[name="kode_barang"]').val('');
                $('input[name="harga_jual"]').val('');
                $('input[name="jumlah"]').val('');
                $('input[name="sub_total"]').val('');
                $('input[name="jumlah"]').prop('readonly', true);
                $('button#tambah').prop('disabled', true);
            }
        });
    </script>
</body>
</html>
