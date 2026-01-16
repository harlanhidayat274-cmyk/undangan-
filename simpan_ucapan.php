<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $pesan = $_POST['pesan'];

    $sql = "INSERT INTO ucapan (nama, pesan) VALUES ('$nama', '$pesan')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php"); // Kembali ke halaman utama setelah simpan
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>