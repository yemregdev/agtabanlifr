<?php
$servername = "localhost";
$username = "root";
$password = ""; // varsayılan şifre
$dbname = "okul_projesi";

// bağanltıyı oluştur
$baglanti = new mysqli($servername, $username, $password, $dbname);

// bağlantıda hata varsa error bas
if ($baglanti->connect_error) {
    die("Bağlantı hatası: " . $baglanti->connect_error);
}

// türkçe karakter seti
$baglanti->set_charset("utf8mb4");

?>