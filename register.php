<?php
include 'includes/header.php';
require 'db.php';

$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kadi = $_POST['kullanici_adi'];
    $email = $_POST['email'];
    $sifre = $_POST['sifre'];
    $sinif = $_POST['sinif_seviyesi']; // Yeni eklenen kısım

    $sifre_hash = password_hash($sifre, PASSWORD_DEFAULT);

    // SQL sorgusuna 'sinif_seviyesi' sütununu da ekledik
    $sql = "INSERT INTO kullanicilar (kullanici_adi, email, sifre, sinif_seviyesi) VALUES (?, ?, ?, ?)";
    
    if ($stmt = $baglanti->prepare($sql)) {
        // ssss -> 4 tane string (kadi, email, sifre, sinif)
        $stmt->bind_param("ssss", $kadi, $email, $sifre_hash, $sinif);
        
        if ($stmt->execute()) {
            $mesaj = "<div style='color:green; padding:10px; background:#dff0d8; border:1px solid green;'>
                        Kayıt başarılı! $sinif. Sınıf olarak kaydedildiniz. <a href='login.php'>Giriş Yap</a>
                      </div>";
        } else {
            $mesaj = "<div style='color:red'>Hata: Kullanıcı adı alınmış olabilir.</div>";
        }
        $stmt->close();
    }
}
?>

<div class="container">
    <div style="max-width:400px; margin:auto; background:#fff; padding:20px; border:1px solid #ddd; border-radius:5px;">
        <h2>Öğrenci Kayıt Formu</h2>
        <?php echo $mesaj; ?>
        <form method="post" action="">
            <label>Kullanıcı Adı:</label><br>
            <input type="text" name="kullanici_adi" required style="width:100%; padding:8px; margin-bottom:10px;"><br>
            
            <label>Email:</label><br>
            <input type="email" name="email" required style="width:100%; padding:8px; margin-bottom:10px;"><br>
            
            <label>Şifre:</label><br>
            <input type="password" name="sifre" required style="width:100%; padding:8px; margin-bottom:10px;"><br>
            
            <label>Sınıf Seviyeniz:</label><br>
            <select name="sinif_seviyesi" required style="width:100%; padding:8px; margin-bottom:20px; background:#fff;">
                <option value="11">11. Sınıf</option>
                <option value="12">12. Sınıf</option>
            </select>
            
            <button type="submit" style="background:#28a745; color:white; padding:10px; width:100%; border:none; cursor:pointer;">Kayıt Ol</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>