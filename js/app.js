/* =================================================================
   Dıgıl Kids - Genel JavaScript Dosyası
   (Sepet işlemleri artık PHP Session ile yönetiliyor)
   ================================================================= */

document.addEventListener('DOMContentLoaded', () => {

    /* -----------------------------------------------------------
       1. MOBİL MENÜ (HAMBURGER) KONTROLÜ
    ----------------------------------------------------------- */
    const menuToggleButton = document.querySelector('.menu-toggle');
    const navWrapper = document.querySelector('.nav-wrapper');
    
    if (menuToggleButton && navWrapper) {
        menuToggleButton.addEventListener('click', () => {
            // Menüye tıklandığında aç/kapat
            navWrapper.classList.toggle('active');
        });
    }

    /* -----------------------------------------------------------
       2. ÜRÜN DETAY SAYFASI - RESİM GALERİSİ
    ----------------------------------------------------------- */
    const mainImage = document.querySelector('.main-product-image');
    const thumbnails = document.querySelectorAll('.thumbnail-images img');

    // Sadece ürün detay sayfasındaysak çalışır
    if (mainImage && thumbnails.length > 0) {
        
        // Sayfa yüklendiğinde ilk resmi aktif yap
        thumbnails[0].classList.add('active-thumbnail');
        
        // Küçük resimlere tıklama olayı
        thumbnails.forEach(thumbnail => {
            thumbnail.addEventListener('click', () => {
                
                // Tıklanan resmin büyük halini al (data-large-src yoksa src kullan)
                const newImageSrc = thumbnail.getAttribute('data-large-src') || thumbnail.src;
                
                // Ana resmi değiştir
                mainImage.src = newImageSrc;
                
                // Aktif sınıfını güncelle (Çerçeve rengi vb. için)
                thumbnails.forEach(t => t.classList.remove('active-thumbnail'));
                thumbnail.classList.add('active-thumbnail');
            });
        });
    }

});