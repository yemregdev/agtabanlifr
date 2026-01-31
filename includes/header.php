<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>11. ve 12. Sınıf Ders Portalı</title>
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <header>
        <div class="container">
            <div id="branding">
                <h1><span class="highlight">Okul</span>Portal</h1>
            </div>
            <nav>
                <ul>
                    <li><a href="index.php">Ana Sayfa</a></li>
                    
                    <li class="dropdown-li">
                        <a href="#">Dersler ▼</a>
                        <ul class="dropdown">
                            <li><a href="dersler.php?sinif=11">11. Sınıf</a></li>
                            <li><a href="dersler.php?sinif=12">12. Sınıf</a></li>
                        </ul>
                    </li>

                    <li><a href="galeri.php">Galeri</a></li> <li><a href="iletisim.php">İletişim</a></li> <?php if(isset($_SESSION['kullanici_adi'])): ?>
                         <li><a href="cikis.php" style="color:red;">Çıkış Yap</a></li>
                    <?php else: ?>
                         <li><a href="login.php">Giriş</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>