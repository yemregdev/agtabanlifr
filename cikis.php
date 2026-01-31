<?php
session_start();
// oturum değişkeni sil
$_SESSION = array();
// oturumu kapat
session_destroy();
// Ana sayfaya geri at
header("location: index.php");
exit;
?>