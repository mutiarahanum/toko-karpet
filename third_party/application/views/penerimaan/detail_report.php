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
            margin: 10px 0;
            font-size: 16px;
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
                <h4 class="judul">Penerimaan Barang Masuk</h4>
            </div>
        </div>

        <!-- Informasi Pengeluaran -->
        <div class="row">
            <div class="col-md-4">
                <div class="info"><strong>No Faktur:</strong> <?= $penerimaan->no_terima ?></div>
                <div class="info"><strong>Nama Supplier:</strong> <?= $penerimaan->nama_supplier ?></div>
            </div>
        </div>

        <!-- Tabel Penerimaan Barang -->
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
                <?php if (!empty($all_detail_terima)): ?>
                    <tbody>
                        <?php 
                        $no = 1; // Pastikan variabel $no diinisialisasi
                        $total = 0; // Inisialisasi variabel total
                        foreach ($all_detail_terima as $detail_terima): 
                            $total += $detail_terima->sub_total; // Menambahkan sub_total ke total
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $penerimaan->tgl_terima ?></td>
                                <td><?= $detail_terima->nama_barang ?></td>
                                <td><?= number_format($detail_terima->harga_beli, 2) ?></td>
                                <td><?= $detail_terima->jumlah ?></td>
                                <td><?= number_format($detail_terima->sub_total, 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                <?php else: ?>
                    <tbody>
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data tersedia</td>
                        </tr>
                    </tbody>
                <?php endif; ?>
                <tfoot>
                    <tr>
                        <td colspan="5"><strong>Total</strong></td>
                        <td><strong><?= number_format($total, 2) ?></strong></td> <!-- Menampilkan total -->
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Tanda Tangan -->
        <div class="text-right tanda-tangan">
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
