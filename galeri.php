<?php
session_start();
include 'includes/header.php';
?>

<div class="container">
    <h2>Resim Galerisi</h2>
    <p>Okulumuzdan ve etkinliklerimizden kareler. (Büyütmek için resimlere tıklayın)</p>

    <div class="gallery-grid">
        <img src="https://picsum.photos/id/1/300/200" alt="Resim 1" class="gallery-img" onclick="openModal(this)">
        <img src="https://picsum.photos/id/10/300/200" alt="Resim 2" class="gallery-img" onclick="openModal(this)">
        <img src="https://picsum.photos/id/20/300/200" alt="Resim 3" class="gallery-img" onclick="openModal(this)">
        <img src="https://picsum.photos/id/30/300/200" alt="Resim 4" class="gallery-img" onclick="openModal(this)">
    </div>
</div>

<div id="myModal" class="modal">
  <span class="close" onclick="closeModal()">&times;</span>
  <img class="modal-content" id="img01">
  <div id="caption"></div>
</div>

<?php include 'includes/footer.php'; ?>