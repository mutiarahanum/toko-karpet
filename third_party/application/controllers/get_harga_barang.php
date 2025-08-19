<?php
// Koneksi ke database
$host = 'localhost'; // Host database Anda
$dbname = 'your_database_name'; // Nama database Anda
$username = 'your_username'; // Username database Anda
$password = 'your_password'; // Password database Anda

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Memeriksa apakah 'kode_barang' dikirim melalui AJAX
    if (isset($_POST['kode_barang'])) {
        $kode_barang = $_POST['kode_barang'];

        // Menyiapkan dan mengeksekusi pernyataan SQL
        $stmt = $pdo->prepare("SELECT harga_jual FROM detail_terima WHERE kode_barang = :kode_barang");
        $stmt->bindParam(':kode_barang', $kode_barang);
        $stmt->execute();

        // Mengambil hasil
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result) {
            // Mengembalikan harga_jual dalam format JSON
            echo json_encode(['harga_jual' => $result['harga_jual']]);
        } else {
            echo json_encode(['harga_jual' => null]); // Tidak ada hasil ditemukan
        }
    }
} catch (PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
}
?>