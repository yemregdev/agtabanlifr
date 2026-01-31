<?php
// Oturumu başlat (Giriş kontrolü için)
session_start();

// Veritabanı bağlantısı
require 'db.php';

// Header'ı çağır
include 'includes/header.php';
?>

<div class="container">
    <div class="main-content">
        <h2>Hoşgeldiniz</h2>
        <p>Bu platform 11. ve 12. sınıf öğrencileri için geliştirilmiş bir ders materyali paylaşım sistemidir.</p>
        
        <?php if(isset($_SESSION['kullanici_adi'])): ?>
            <div style="background-color: #dff0d8; padding: 10px; border: 1px solid #d6e9c6;">
                Merhaba, <strong><?php echo $_SESSION['kullanici_adi']; ?></strong>! Derslerine menüden ulaşabilirsin.
            </div>
        <?php else: ?>
            <div style="background-color: #f2dede; padding: 10px; border: 1px solid #ebccd1;">
                İçerikleri görmek için lütfen <a href="login.php">Giriş Yapın</a> veya <a href="register.php">Kayıt Olun</a>.
            </div>
        <?php endif; ?>

        <br>
        <div class="hero-image-container">
    <img src="img/kapak.jpg" alt="Okul Görseli" class="hero-img">
    <div class="hero-text">Hayalini İnşa Et</div>
</div>
        <p style="margin-top:10px;">Ağ Tabanlı Programlama dersi kapsamında geliştirilmiştir.</p>
    </div>
</div>

<?php
// Footer'ı çağır
include 'includes/footer.php';
?>