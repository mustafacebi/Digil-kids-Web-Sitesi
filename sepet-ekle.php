<?php
// --- sepet-ekle.php ---
session_start();
require_once 'includes/db.php';
require_once 'includes/functions.php'; // Yeni fonksiyon dosyamızı çağırdık

// URL'den ürün ID'sini al
if (isset($_GET['id'])) {
    $urun_id = $_GET['id'];

    // Veritabanından ürünü bul
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$urun_id]);
    $urun = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($urun) {
        // Sepet dizisini oluştur (yoksa)
        if (!isset($_SESSION['sepet'])) {
            $_SESSION['sepet'] = [];
        }

        // *** KRİTİK NOKTA: Fiyatı hesaplayıp sepete atıyoruz ***
        $satisFiyati = urunFiyatiHesapla($urun['price']);

        // Ürünü sepete at
        $_SESSION['sepet'][] = [
            'id' => $urun['id'],
            'name' => $urun['name'],
            'price' => $satisFiyati, // Veritabanındaki ham fiyatı DEĞİL, hesaplanmış fiyatı kaydettik
            'image' => $urun['image']
        ];
        
        header("Location: sepet.php");
        exit;
    }
}
header("Location: index.php");
exit;
?>