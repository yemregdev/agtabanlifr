<?php
session_start();
require 'db.php';
include 'includes/header.php';

// önce urlden sınıf bilgisini al
$sinif = isset($_GET['sinif']) ? $_GET['sinif'] : '11';

// sadece 11 ve 12 sınıflara izin ver 
if($sinif != '11' && $sinif != '12') {
    $sinif = '11';
}

// güvenlik : admin hariç sadece kendi sınıfına girebilir
if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    

    if($_SESSION['rol'] != 'admin' && $_SESSION['sinif_seviyesi'] != $sinif) {
        
        
        echo "<div class='container' style='margin-top:50px;'>";
        echo "<div style='background-color: #f8d7da; color: #721c24; padding: 20px; border: 1px solid #f5c6cb; border-radius: 5px; text-align: center;'>";
        echo "<h2>⛔ Yetkisiz Erişim!</h2>";
        echo "<p>Siz <strong>" . $_SESSION['sinif_seviyesi'] . ". Sınıf</strong> öğrencisisiniz.</p>";
        echo "<p>Sadece kendi sınıf seviyenize ait içerikleri görebilirsiniz.</p>";
        
        // kendi sınıfına yönlendirme butonu
        echo "<a href='dersler.php?sinif=" . $_SESSION['sinif_seviyesi'] . "' class='btn-geri' style='background:#721c24; color:white; padding:10px 20px; text-decoration:none; border-radius:5px; display:inline-block; margin-top:10px;'>Kendi Sınıfıma Dön</a>";
        
        echo "</div></div>";
        
        include 'includes/footer.php';
        exit; // Sayfanın geri kalanını yükleme
    }
}
?>

<div class="container">
    <h2><?php echo $sinif; ?>. Sınıf Ders İçerikleri</h2>
    
    <?php if(!isset($_SESSION['loggedin'])): ?>
        <div style="background-color: #fcf8e3; padding: 15px; border: 1px solid #faebcc; color: #8a6d3b;">
            ⚠️ <strong>Uyarı:</strong> Derslerin detaylarını görmek için lütfen <a href="login.php">Giriş Yapın</a>.
        </div>
    <?php endif; ?>

    <div class="ders-listesi">
        <?php
        // Veritabanından o sınıfın derslerini çek (ID EKLENMİŞ HALİ)
        $sql = "SELECT id, baslik, icerik, resim_url FROM dersler WHERE sinif_seviyesi = ?";
        
        if($stmt = $baglanti->prepare($sql)) {
            $stmt->bind_param("s", $sinif);
            $stmt->execute();
            $sonuc = $stmt->get_result();

            if($sonuc->num_rows > 0) {
                while($satir = $sonuc->fetch_assoc()) {
                    echo '<div class="ders-karti">';
                    echo '<img src="' . htmlspecialchars($satir['resim_url']) . '" alt="Ders Resmi">';
                    echo '<h3>' . htmlspecialchars($satir['baslik']) . '</h3>';
                    
                    if(isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
                        echo '<p>' . htmlspecialchars($satir['icerik']) . '</p>';
                        // İncele butonu (Doğru ID ile)
                        echo '<a href="ders_detay.php?id=' . $satir['id'] . '" class="btn-incele">İncele</a>';
                    } else {
                        echo '<p style="filter: blur(4px);">Bu içerik sadece üyelere özeldir. Lütfen giriş yapınız...</p>';
                    }
                    
                    echo '</div>';
                }
            } else {
                echo "<p>Henüz bu seviye için ders eklenmemiş.</p>";
            }
        }
        ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>