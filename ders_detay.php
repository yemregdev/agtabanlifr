<?php
session_start();
require 'db.php';
include 'includes/header.php';

// URL'den ID'yi al (ders_detay.php?id=1 gibi)
if (isset($_GET['id'])) {
    $ders_id = $_GET['id'];
} else {
    // ID yoksa anasayfaya at
    header("Location: index.php");
    exit;
}

// ders adını çek
$sql_ders = "SELECT baslik, sinif_seviyesi FROM dersler WHERE id = ?";
$stmt = $baglanti->prepare($sql_ders);
$stmt->bind_param("i", $ders_id);
$stmt->execute();
$sonuc_ders = $stmt->get_result();
$ders = $sonuc_ders->fetch_assoc();

// o derse ait konuları çek
$sql_konular = "SELECT konu_adi, youtube_link FROM ders_konulari WHERE ders_id = ?";
$stmt2 = $baglanti->prepare($sql_konular);
$stmt2->bind_param("i", $ders_id);
$stmt2->execute();
$sonuc_konular = $stmt2->get_result();
?>

<div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h2><?php echo htmlspecialchars($ders['baslik']); ?> - Konu Listesi</h2>
        <a href="dersler.php?sinif=<?php echo htmlspecialchars($ders['sinif_seviyesi'] ?? '11'); ?>" class="btn-geri">&larr; Geri Dön</a>
    </div>

    <table class="ders-tablosu">
        <thead>
            <tr>
                <th style="width: 10%;">#</th>
                <th style="width: 60%;">Konu Adı</th>
                <th style="width: 30%;">Video Linki</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $sira = 1;
            if ($sonuc_konular->num_rows > 0): 
                while($konu = $sonuc_konular->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $sira++; ?></td>
                    <td><?php echo htmlspecialchars($konu['konu_adi']); ?></td>
                    <td>
                        <a href="<?php echo htmlspecialchars($konu['youtube_link']); ?>" target="_blank" class="youtube-btn">
                            ▶ İzle
                        </a>
                    </td>
                </tr>
                <?php endwhile; 
            else: ?>
                <tr>
                    <td colspan="3" style="text-align:center;">Bu derse henüz konu eklenmemiş.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>