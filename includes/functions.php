<?php
// includes/functions.php

function urunFiyatiHesapla($hamFiyat) {
    // Eğer oturum açılmışsa ve rolü 'toptan' ise
    if (isset($_SESSION['role']) && $_SESSION['role'] == 'toptan') {
        // %20 İndirim uygula (0.80 ile çarpmak %20 indirim demektir)
        // Buradaki oranı isteğinize göre değiştirebilirsiniz.
        return $hamFiyat * 0.80; 
    }
    
    // Değilse normal fiyatı döndür
    return $hamFiyat;
}
?>