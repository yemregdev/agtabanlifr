<?php
session_start();
require 'db.php';
include 'includes/header.php';

$hata = "";

// Form gönderildi mi kontrol et
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kadi = $_POST['kullanici_adi'];
    $sifre = $_POST['sifre'];

    // SQL sorgusu: Kullanıcıyı, şifreyi, rolü ve SINIF SEVİYESİNİ çekiyoruz
    $sql = "SELECT id, kullanici_adi, sifre, rol, sinif_seviyesi FROM kullanicilar WHERE kullanici_adi = ?";
    
    if ($stmt = $baglanti->prepare($sql)) {
        $stmt->bind_param("s", $kadi);
        $stmt->execute();
        $stmt->store_result();

        // Eğer kullanıcı bulunduysa
        if ($stmt->num_rows == 1) {
            // Değişkenleri bağla (sinif_seviyesi burada önemli)
            $stmt->bind_result($id, $kullanici_adi, $hashli_sifre, $rol, $sinif_seviyesi);
            $stmt->fetch();

            // Şifreyi kontrol et
            if (password_verify($sifre, $hashli_sifre)) {
                // --- GİRİŞ BAŞARILI ---
                
                // Oturum değişkenlerini ata
                $_SESSION['loggedin'] = true;
                $_SESSION['id'] = $id;
                $_SESSION['kullanici_adi'] = $kullanici_adi;
                $_SESSION['rol'] = $rol;
                $_SESSION['sinif_seviyesi'] = $sinif_seviyesi; // Sınıfı hafızaya aldık!

                // Ana sayfaya yönlendir
                header("location: index.php");
                exit;
            } else {
                $hata = "Hatalı şifre girdiniz.";
            }
        } else {
            $hata = "Böyle bir kullanıcı bulunamadı.";
        }
        $stmt->close();
    }
}
?>

<div class="container">
    <div style="max-width:400px; margin:auto; background:#fff; padding:20px; border:1px solid #ddd; border-radius: 5px;">
        <h2>Giriş Yap</h2>
        <?php if($hata) echo "<div style='color:red; margin-bottom:10px;'>$hata</div>"; ?>
        
        <form method="post" action="">
            <label>Kullanıcı Adı:</label><br>
            <input type="text" name="kullanici_adi" required style="width:100%; padding:8px; margin-bottom:15px;"><br>
            
            <label>Şifre:</label><br>
            <input type="password" name="sifre" required style="width:100%; padding:8px; margin-bottom:15px;"><br>
            
            <button type="submit" style="background:#0056b3; color:white; padding:10px; width:100%; border:none; cursor:pointer;">Giriş Yap</button>
        </form>
        <p style="margin-top:10px; font-size: 14px;">Hesabın yok mu? <a href="register.php">Kayıt Ol</a></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>