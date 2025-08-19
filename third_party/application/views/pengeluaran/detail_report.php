<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
    <link href="<?= base_url('sb-admin') ?>/css/sb-admin-2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .kop-surat {
            text-align: center;
            margin: 20px 0;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .kop-surat h3 {
            margin: 0;
        }
        .alamat {
            font-size: 14px;
            color: black;
        }
        .judul {
            margin-top: 10px;
            margin-bottom: 20px;
            font-size: 1.2em;
            font-weight: bold;
            text-align: center;
        }
        .table-container {
            margin-top: 20px;
            display: flex;
            justify-content: center;
        }
        table {
            border: 1px solid black;
            border-collapse: collapse;
            width: 80%;
            margin: auto;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
            font-size: 12px;
        }
        tfoot {
            text-align: right;
        }
        .info {
            font-size: 16px;
            margin-bottom: 5px;
        }
        .content-container {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .tanda-tangan {
            text-align: right;
            margin-top: 20px;
            font-size: 14px;
        }

        /* Flexbox untuk info horizontal */
        .info-container {
            display: flex;
            flex-wrap: wrap; /* Membuat elemen tidak terpotong jika ada terlalu banyak */
            justify-content: space-between;
        }

        .info {
            width: 48%; /* Setiap info mengambil 48% dari lebar untuk memastikan dua elemen dalam satu baris */
            margin-bottom: 10px;
        }

        .info strong {
            width: 150px; /* Lebar kolom untuk label tetap konsisten */
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Kop Surat -->
        <div class="row">
            <div class="col-md-12 kop-surat">
                <h3 class="h3 text-dark">Raja Karpet</h3>
                <p class="alamat">Jalan Gerilya No.72, Tembilahan Hulu, Kecamatan Indragiri Inhil, Riau</p>
            </div>
        </div>
        <hr>

        <!-- Judul Tabel -->
        <div class="row">
            <div class="col-md-12 text-center">
                <h4 class="judul">Pendistribusian Barang</h4>
            </div>
        </div>

        <!-- Informasi Pengeluaran -->
        <div class="row">
            <div class="col-md-12">
                <div class="info-container">
                    <div class="info">
                        <strong>No Faktur:</strong> <?= $pengeluaran->no_keluar ?>
                    </div>
                    <div class="info">
                        <strong>Nama Customer:</strong> <?= $pengeluaran->nama_customer ?>
                    </div>
                    <div class="info">
                        <strong>Nama Sopir:</strong> <?= $pengeluaran->nama_sopir ?> (<?= $pengeluaran->no_hp ?>)
                    </div>
                    <div class="info">
                        <strong>No Plat:</strong> <?= $pengeluaran->no_plat ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Pendistribusian Barang -->
        <div class="table-container">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th><strong>No</strong></th>
                        <th><strong>Tanggal</strong></th>
                        <th><strong>Nama Barang</strong></th>
                        <th><strong>Harga Barang</strong></th>
                        <th><strong>Jumlah</strong></th>
                        <th><strong>Sub Total</strong></th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($all_detail_keluar as $detail_keluar): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= $pengeluaran->tgl_keluar ?></td>
                            <td><?= $detail_keluar->nama_barang ?></td>
                            <td><?= number_format($detail_keluar->harga_jual, 2, ',', '.') ?> </td>
                            <td><?= $detail_keluar->jumlah ?> </td>
                            <td><?= number_format($detail_keluar->sub_total, 2, ',', '.') ?> </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5"><strong>Total:</strong></td>
                        <td><?= number_format(array_sum(array_column($all_detail_keluar, 'sub_total')), 2, ',', '.') ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Tanda Tangan -->
        <div class="tanda-tangan">
            Tembilahan, &nbsp; <?= date("d-m-Y") ?>
            <br><br><br>
            <p><u><?= $this->session->login['nama'] ?></u></p>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
