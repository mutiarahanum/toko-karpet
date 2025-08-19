<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pendistribusian</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .table-container {
            display: flex;
            justify-content: center; /* Membuat tabel rata tengah secara horizontal */
            margin-top: 20px;
        }

        form {
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            gap: 15px;
            align-items: center;
        }

        label {
            font-size: 16px;
        }

        input[type="date"] {
            padding: 8px;
            font-size: 16px;
        }

        table {
            width: auto; /* Agar tabel hanya selebar kontennya */
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            padding: 8px;
            text-align: center;
            border: 1px solid  rgb(144, 146, 149);
            font-size: 12px;
        }

        th {
            background-color: #e9ecef;
            color: black;
            font-size: 12px;
        }

        .no-data {
            text-align: center;
            font-size: 18px;
            color: #999;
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
            margin: 15px 0; /* Jarak atas dan bawah untuk judul */
            font-size: 1em; /* Ukuran font untuk judul */
            font-weight: bold; /* Menebalkan font judul */
        }
        .tanda-tangan {
            text-align: right; /* Rata kanan untuk tanda tangan */
            padding-top: 20px; /* Jarak atas untuk tanda tangan */
        }

        tfoot td {
            border: none; /* Hilangkan border untuk elemen td di dalam tfoot */
            font-size: 14px;
            text-align: right; /* Posisi teks di kanan */
        }

    </style>
</head>
<body>
<div class="row">
    <div class="col text-center kop-surat">
        <h3 class="h2 text-dark">Raja Karpet</h3>
        <p class="alamat">Jalan Gerilya No.72, Tembilahan Hulu, Kecamatan Indragiri Inhil, Riau</p>
    </div>
</div>
<hr>
<div class="row">
    <p class="judul">Laporan Pendistribusian Barang</p> <!-- Judul ditambahkan di sini -->
    
    <!-- Form untuk memilih rentang tanggal -->
    <form action="<?= site_url('laporankeluar/export') ?>" method="get">
        <label for="tanggal_range">Tanggal:</label>
        <span>
            <?= isset($tanggal_mulai) && isset($tanggal_selesai) ? 
                htmlspecialchars(date('d-m-Y', strtotime($tanggal_mulai))) . ' sampai ' . htmlspecialchars(date('d-m-Y', strtotime($tanggal_selesai))) : 
                '-' ?>
        </span>
        <input type="hidden" name="tanggal_mulai" value="<?= isset($tanggal_mulai) ? htmlspecialchars($tanggal_mulai) : '' ?>">
        <input type="hidden" name="tanggal_selesai" value="<?= isset($tanggal_selesai) ? htmlspecialchars($tanggal_selesai) : '' ?>">
    </form>

<?php 
    $total_all = 0; // Variabel untuk menghitung total keseluruhan
?>

<!-- Tabel laporan penerimaan -->
<div class="table-container">
    <table>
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
            <?php if (!empty($pengeluaran) && is_array($pengeluaran)): ?>
                <?php $index = 1; ?>
                <?php foreach ($pengeluaran as $data): ?>
                    <?php $detail = isset($data->no_keluar) ? $this->M_laporankeluar->get_detail_keluar($data->no_keluar) : []; ?>
                    <?php if (!empty($detail)): ?>
                        <?php foreach ($detail as $d): ?>
                            <tr>
                                <td><?= $index++ ?></td>
                                <td><?= htmlspecialchars($data->no_keluar) ?></td>
                                <td><?= htmlspecialchars($data->tgl_keluar) ?></td>
                                <td><?= htmlspecialchars($data->nama_customer) ?></td>
                                <td><?= htmlspecialchars($d->nama_barang) ?></td>
                                <td><?= htmlspecialchars($d->jumlah) ?></td>
                                <td><?= number_format($d->harga_jual, 0, ',', '.') ?></td>
                                <td><?= number_format($d->sub_total, 0, ',', '.') ?></td>
                            </tr>
                            <?php $total_all += $d->sub_total; // Menambahkan sub_total ke total keseluruhan ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="no-data">Tidak ada data ditemukan</td>
                </tr>
            <?php endif; ?>
            <tr>
                <td colspan="7" style="text-align: right; font-weight: bold;">Total</td>
                <td style="font-weight: bold;"><?= number_format($total_all, 0, ',', '.') ?></td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="8" class="tanda-tangan">
                    Tembilahan, &nbsp; <?= date("d-m-Y") ?>
                    <br><br><br>
                    <p><u><?= $this->session->login['nama'] ?></u></p>
                </td>
            </tr>
        </tfoot>
    </table>
</div>

</body>
</html>
