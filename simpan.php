<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "123", "barbershopr4");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$nama = $_POST['nama'] ?? '';
$phone = $_POST['phone'] ?? '';
$layanan = $_POST['layanan'] ?? '';

if (!$nama || !$phone || !$layanan) {
    die("Data tidak lengkap!");
}

$stmt = $conn->prepare("INSERT INTO booking (nama, phone, layanan) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $nama, $phone, $layanan);

if ($stmt->execute()) {

    $pesan = "Halo Admin Barbershop \n";
    $pesan .= "Nama: $nama\n";
    $pesan .= "No HP: $phone\n";
    $pesan .= "Layanan: $layanan\n";
    $pesan .= "DI HARAPKAN SERTAKAN BUKTI TRANSFER";

    $url = "https://wa.me/62895358364354?text=" . urlencode($pesan);

    header("Location: $url");
    exit();

} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
