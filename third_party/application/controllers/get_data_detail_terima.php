<?php
// Koneksi ke database
$host = 'localhost'; // Host database Anda
$dbname = 'your_database_name'; // Nama database Anda
$username = 'your_username'; // Username database Anda
$password = 'your_password'; // Password database Anda

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Cek apakah no_terima ada di $_POST
    if (isset($_POST['no_terima'])) {
        $no_terima = $_POST['no_terima'];

        // Debug: Cek nilai no_terima
        if (empty($no_terima)) {
            echo json_encode(['error' => 'no_terima tidak boleh kosong']);
            exit; // Hentikan eksekusi jika no_terima kosong
        } else {
            // Debug: Tampilkan nilai no_terima
            echo json_encode(['no_terima' => $no_terima]);
            // Lanjutkan dengan query jika no_terima valid
        }

        // Query untuk mengambil data dari kedua tabel
        $stmt = $pdo->prepare("
            SELECT b.kode_barang, b.nama_barang, b.harga_jual, d.jumlah
            FROM detail_terima d
            JOIN barang b ON d.kode_barang = b.kode_barang
            WHERE d.no_terima = :no_terima
            LIMIT 0, 25
        ");
        
        // Mengikat parameter
        $stmt->bindParam(':no_terima', $no_terima);
        
        // Menjalankan query
        $stmt->execute();

        // Mengambil hasil
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if ($result) {
            echo json_encode($result);
        } else {
            echo json_encode([]);
        }
    } else {
        echo json_encode(['error' => 'no_terima tidak ditemukan di POST']);
    }
} catch (PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
}
?>