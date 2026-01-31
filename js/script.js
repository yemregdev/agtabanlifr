console.log("Sayfa yüklendi, JS dosyası aktif.");

// Modalı açan fonksiyon
function openModal(element) {
    var modal = document.getElementById("myModal");
    var modalImg = document.getElementById("img01");
    var captionText = document.getElementById("caption");
    
    modal.style.display = "block";
    modalImg.src = element.src; // Tıklanan resmin kaynağını al
    captionText.innerHTML = element.alt; // Alt yazısını al
}

// Modalı kapatan fonksiyon
function closeModal() {
    var modal = document.getElementById("myModal");
    modal.style.display = "none";
}

// ESC tuşuna basınca da kapansın (Kullanıcı dostu özellik)
document.addEventListener('keydown', function(event) {
    if (event.key === "Escape") {
        closeModal();
    }
});

function mesajGonder(event) {
    event.preventDefault(); // Sayfanın yenilenmesini engelle
    
    // Formu gizle veya temizle (isteğe bağlı)
    document.getElementById("contactForm").reset();
    
    // Başarı mesajını göster
    var mesajKutusu = document.getElementById("basariMesaji");
    mesajKutusu.style.display = "block";
    
    // Hocanın istediği alert (isteğe bağlı, div daha şık durur ama hoca alert sever belki)
    alert("Mesajınız başarıyla iletildi!");
}