<?php
session_start();
include 'includes/header.php';
?>

<div class="container">
    <h2>İletişim</h2>
    <p>Sorularınız ve önerileriniz için aşağıdaki formu doldurabilirsiniz.</p>
    
    <div style="max-width: 600px; margin: auto; background: #eee; padding: 20px; border-radius: 10px;">
        <form id="contactForm" onsubmit="mesajGonder(event)">
            <label for="ad">Adınız Soyadınız:</label><br>
            <input type="text" id="ad" name="ad" style="width: 100%; padding: 8px; margin-bottom: 10px;" required>
            
            <label for="email">E-posta Adresiniz:</label><br>
            <input type="email" id="email" name="email" style="width: 100%; padding: 8px; margin-bottom: 10px;" required>
            
            <label for="mesaj">Mesajınız:</label><br>
            <textarea id="mesaj" name="mesaj" rows="5" style="width: 100%; padding: 8px; margin-bottom: 10px;" required></textarea>
            
            <button type="submit" style="background: #0056b3; color: white; padding: 10px 20px; border: none; cursor: pointer;">Gönder</button>
        </form>
        
        <div id="basariMesaji" style="display:none; margin-top:10px; padding:10px; background-color: #dff0d8; color: #3c763d; border: 1px solid #d6e9c6;">
            Mesajınız başarıyla gönderildi! Teşekkürler.
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>